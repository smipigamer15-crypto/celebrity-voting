<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Celebrity;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function getPair(Request $request)
    {
        $ip = $request->ip();
        $votesToday = Vote::where('ip', $ip)
            ->whereDate('created_at', today())
            ->count();

        if ($votesToday >= 100) {
            return response()->json([
                'error' => 'Досягнуто ліміту голосів (100 за день)',
                'votes_today' => $votesToday
            ], 429);
        }

        $celebrities = Celebrity::inRandomOrder()
            ->take(2)
            ->get();

        if ($celebrities->count() < 2) {
            return response()->json([
                'error' => 'Недостатньо знаменитостей в базі'
            ], 400);
        }

        return response()->json([
            'celebrity1' => $celebrities[0],
            'celebrity2' => $celebrities[1],
        ]);
    }

    public function vote(Request $request)
    {
        $request->validate([
            'winner_id' => 'required|exists:celebrities,id',
            'loser_id' => 'required|exists:celebrities,id|different:winner_id',
        ]);

        $ip = $request->ip();
        
        $recentVote = Vote::where('ip', $ip)
            ->where(function($query) use ($request) {
                $query->where('winner_id', $request->winner_id)
                    ->where('loser_id', $request->loser_id);
            })
            ->orWhere(function($query) use ($request) {
                $query->where('winner_id', $request->loser_id)
                    ->where('loser_id', $request->winner_id);
            })
            ->where('created_at', '>=', now()->subSeconds(5))
            ->exists();

        if ($recentVote) {
            return response()->json([
                'error' => 'Зачекайте 5 секунд перед наступним голосуванням'
            ], 429);
        }

        DB::beginTransaction();

        try {
            $winner = Celebrity::findOrFail($request->winner_id);
            $loser = Celebrity::findOrFail($request->loser_id);

            $elo = Celebrity::calculateElo($winner->elo_rating, $loser->elo_rating);

            Vote::create([
                'winner_id' => $winner->id,
                'loser_id' => $loser->id,
                'ip' => $ip,
                'session_id' => $request->session()->getId(),
            ]);

            $winner->update([
                'elo_rating' => $elo['winner'],
                'wins' => $winner->wins + 1,
            ]);

            $loser->update([
                'elo_rating' => $elo['loser'],
                'losses' => $loser->losses + 1,
            ]);

            Cache::forget('rating_top_100');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Голос зараховано!',
                'winner' => [
                    'id' => $winner->id,
                    'name' => $winner->name,
                    'elo_rating' => $winner->elo_rating,
                    'wins' => $winner->wins
                ],
                'loser' => [
                    'id' => $loser->id,
                    'name' => $loser->name,
                    'elo_rating' => $loser->elo_rating,
                    'losses' => $loser->losses
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Помилка при голосуванні: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getRating(Request $request)
    {
        $limit = $request->get('limit', 100);
        
        $rating = Cache::remember("rating_top_{$limit}", 300, function() use ($limit) {
            return Celebrity::select('id', 'name', 'photo_url', 'elo_rating', 'wins', 'losses')
                ->orderBy('elo_rating', 'desc')
                ->take($limit)
                ->get()
                ->map(function($celebrity, $index) {
                    return [
                        'position' => $index + 1,
                        'id' => $celebrity->id,
                        'name' => $celebrity->name,
                        'photo_url' => $celebrity->photo_url,
                        'elo_rating' => $celebrity->elo_rating,
                        'wins' => $celebrity->wins,
                        'losses' => $celebrity->losses,
                        'win_rate' => $celebrity->win_rate,
                    ];
                });
        });

        return response()->json($rating);
    }

    public function getCelebrity($id)
    {
        $celebrity = Cache::remember("celebrity_rating_{$id}", 3600, function() use ($id) {
            return Celebrity::withCount(['wonVotes', 'lostVotes'])
                ->findOrFail($id);
        });

        $position = Celebrity::where('elo_rating', '>', $celebrity->elo_rating)->count() + 1;

        return response()->json([
            'id' => $celebrity->id,
            'name' => $celebrity->name,
            'photo_url' => $celebrity->photo_url,
            'elo_rating' => $celebrity->elo_rating,
            'wins' => $celebrity->wins,
            'losses' => $celebrity->losses,
            'win_rate' => $celebrity->win_rate,
            'position' => $position,
            'total_votes' => $celebrity->wins + $celebrity->losses,
        ]);
    }
}