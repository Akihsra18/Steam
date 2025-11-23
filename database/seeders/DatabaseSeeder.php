<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsagersSeeder::class);
        $this->call(GenresSeeder::class);
        $this->call(JeuxSeeder::class);
        $this->call(ProfsSeeder::class);
        $this->call(GroupesSeeder::class);
        $this->call(EtudiantsSeeder::class);
        $this->call(JeuUsagerSeeder::class);
        $this->call(CommentsSeeder::class);
    }
}
