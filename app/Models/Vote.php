<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'winner_id',
        'loser_id',
        'ip',
        'session_id'
    ];

    public function winner()
    {
        return $this->belongsTo(Celebrity::class, 'winner_id');
    }

    public function loser()
    {
        return $this->belongsTo(Celebrity::class, 'loser_id');
    }
}