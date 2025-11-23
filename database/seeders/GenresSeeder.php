<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genres')->insert([
            [
                'id' => 1,
                'mainGenre' => 'Shooter'
            ],
            [
                'id' => 2,
                'mainGenre' => 'Adventure'
            ],
            [
                'id' => 3,
                'mainGenre' => 'RPG'
            ],
            [
                'id' => 4,
                'mainGenre' => 'Battle Royale'
            ],
            [
                'id' => 5,
                'mainGenre' => 'Strategy'
            ],
            [
                'id' => 6,
                'mainGenre' => 'Sports'
            ],
            [
                'id' => 7,
                'mainGenre' => 'Puzzle'
            ],
            [
                'id' => 8,
                'mainGenre' => 'Idle'
            ],
            [
                'id' => 9,
                'mainGenre' => 'Racing'
            ],
            [
                'id' => 10,
                'mainGenre' => 'Simulation'
            ],
            [
                'id' => 11,
                'mainGenre' => 'Fighting'
            ],
            [
                'id' => 12,
                'mainGenre' => 'Horror'
            ],
            [
                'id' => 13,
                'mainGenre' => 'Survival'
            ],
            [
                'id' => 14,
                'mainGenre' => 'MOBA'
            ],
            [
                'id' => 15,
                'mainGenre' => 'Card game'
            ]
        ]);
    }
}
