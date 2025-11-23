<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JeuUsagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jeu_usager')->insert([
            [
                'id' => 1,
                'usager_id' => 1,
                'jeu_id' => 3,
                'created_at' => now()
            ],
            [
                'id' => 2,
                'usager_id' => 2,
                'jeu_id' => 2,
                'created_at' => now()
            ],
            [
                'id' => 3,
                'usager_id' => 3,
                'jeu_id' => 1,
                'created_at' => now()
            ]
        ]);
    }
}
