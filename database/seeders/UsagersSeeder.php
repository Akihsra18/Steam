<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsagersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usagers')->insert([
            [
                'id' => 1,
                'email' => 'henryroberts@gmail.com',
                'password' => Hash::make('prof1'),
                'nomUsager' => 'Professeur_1',
                'nom' => 'Henry',
                'prenom' => 'Roberts',
                'role' => 'professeur'
            ],
            [
                'id' => 2,
                'email' => 'isaakwallace@gmail.com',
                'password' => Hash::make('etu1'),
                'nomUsager' => 'Etudiant_1',
                'nom' => 'Isaak',
                'prenom' => 'Wallace',
                'role' => 'etudiant'
            ],
            [
                'id' => 3,
                'email' => 'roisinleroy@gmail.com',
                'password' => Hash::make('etuinfo1'),
                'nomUsager' => 'Etudiant_Info_1',
                'nom' => 'Roisin',
                'prenom' => 'Leroy',
                'role' => 'etudiantinfo'
            ]
        ]);
    }
}
