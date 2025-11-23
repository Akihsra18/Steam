<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profs')->insert([
            [
                'id' => 1,
                'prenom' => 'Henry',
                'nom' => 'Roberts',
                'courriel' => 'henryroberts@gmail.com'
            ]
        ]);
    }
}
