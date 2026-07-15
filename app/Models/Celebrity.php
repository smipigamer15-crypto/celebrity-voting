<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Celebrity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'photo_url',
        'elo_rating',
        'wins',
        'losses'
    ];

    protected $casts = [
        'elo_rating' => 'integer',
        'wins' => 'integer',
        'losses' => 'integer'
    ];

    public function wonVotes()
    {
        return $this->hasMany(Vote::class, 'winner_id');
    }

    public function lostVotes()
    {
        return $this->hasMany(Vote::class, 'loser_id');
    }

    public function getWinRateAttribute()
    {
        $total = $this->wins + $this->losses;
        return $total > 0 ? round(($this->wins / $total) * 100, 1) : 0;
    }

    public static function calculateElo($winnerElo, $loserElo, $k = 32)
    {
        $expectedWinner = 1 / (1 + pow(10, ($loserElo - $winnerElo) / 400));
        $expectedLoser = 1 / (1 + pow(10, ($winnerElo - $loserElo) / 400));
        
        return [
            'winner' => round($winnerElo + $k * (1 - $expectedWinner)),
            'loser' => round($loserElo + $k * (0 - $expectedLoser))
        ];
    }
}