<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('groupes')->insert([
            [
                'id' => 1,
                'prof_id' => 1,
                'numero' => 1
            ],
            [
                'id' => 2,
                'prof_id' => 1,
                'numero' => 2
            ]
        ]);
    }
}
