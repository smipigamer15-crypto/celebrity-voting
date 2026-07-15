<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Celebrity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CelebrityController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $celebrities = Celebrity::where('name', 'like', "%{$query}%")
            ->select('id', 'name', 'photo_url', 'elo_rating')
            ->take(10)
            ->get();

        return response()->json($celebrities);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:celebrities',
            'photo_url' => 'nullable|url',
            'elo_rating' => 'nullable|integer|min:100|max:3000'
        ]);

        $celebrity = Celebrity::create([
            'name' => $request->name,
            'photo_url' => $request->photo_url,
            'elo_rating' => $request->elo_rating ?? 1200,
        ]);

        Cache::forget('rating_top_100');

        return response()->json([
            'success' => true,
            'message' => 'Знаменитість додано!',
            'celebrity' => $celebrity
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $celebrity = Celebrity::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:celebrities,name,' . $id,
            'photo_url' => 'nullable|url',
            'elo_rating' => 'nullable|integer|min:100|max:3000'
        ]);

        $celebrity->update($request->only(['name', 'photo_url', 'elo_rating']));

        Cache::forget('rating_top_100');
        Cache::forget("celebrity_rating_{$id}");

        return response()->json([
            'success' => true,
            'message' => 'Знаменитість оновлено!',
            'celebrity' => $celebrity
        ]);
    }

    public function destroy($id)
    {
        $celebrity = Celebrity::findOrFail($id);
        $celebrity->delete();

        Cache::forget('rating_top_100');

        return response()->json([
            'success' => true,
            'message' => 'Знаменитість видалено!'
        ]);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'celebrities' => 'required|array|min:1',
            'celebrities.*.name' => 'required|string|max:255',
            'celebrities.*.photo_url' => 'nullable|url',
        ]);

        $created = [];
        foreach ($request->celebrities as $data) {
            $celebrity = Celebrity::create([
                'name' => $data['name'],
                'photo_url' => $data['photo_url'] ?? null,
                'elo_rating' => 1200,
            ]);
            $created[] = $celebrity;
        }

        Cache::forget('rating_top_100');

        return response()->json([
            'success' => true,
            'message' => "Додано {$created} знаменитостей!",
            'celebrities' => $created
        ]);
    }
}