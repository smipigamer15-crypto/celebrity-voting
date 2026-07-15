<?php

namespace Database\Seeders;

use App\Models\Celebrity;
use Illuminate\Database\Seeder;

class CelebritySeeder extends Seeder
{
    public function run(): void
    {
        $celebrities = [
            ['name' => 'Leonardo DiCaprio', 'elo_rating' => 1200],
            ['name' => 'Scarlett Johansson', 'elo_rating' => 1200],
            ['name' => 'Dwayne Johnson', 'elo_rating' => 1200],
            ['name' => 'Tom Cruise', 'elo_rating' => 1200],
            ['name' => 'Angelina Jolie', 'elo_rating' => 1200],
            ['name' => 'Brad Pitt', 'elo_rating' => 1200],
            ['name' => 'Jennifer Lawrence', 'elo_rating' => 1200],
            ['name' => 'Will Smith', 'elo_rating' => 1200],
            ['name' => 'Emma Watson', 'elo_rating' => 1200],
            ['name' => 'Robert Downey Jr.', 'elo_rating' => 1200],
            ['name' => 'Chris Hemsworth', 'elo_rating' => 1200],
            ['name' => 'Gal Gadot', 'elo_rating' => 1200],
            ['name' => 'Ryan Reynolds', 'elo_rating' => 1200],
            ['name' => 'Natalie Portman', 'elo_rating' => 1200],
            ['name' => 'Christian Bale', 'elo_rating' => 1200],
            ['name' => 'Tom Holland', 'elo_rating' => 1200],
            ['name' => 'Zendaya', 'elo_rating' => 1200],
            ['name' => 'Keanu Reeves', 'elo_rating' => 1200],
            ['name' => 'Johnny Depp', 'elo_rating' => 1200],
            ['name' => 'Margot Robbie', 'elo_rating' => 1200],
        ];

        foreach ($celebrities as $celebrity) {
            Celebrity::create($celebrity);
        }
    }
}