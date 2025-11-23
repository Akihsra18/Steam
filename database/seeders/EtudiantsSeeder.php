<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('etudiants')->insert([
            [
                'id' => 1,
                'groupe_id' => 1,
                'prenom' => 'Isaak',
                'nom' => 'Wallace',
                'courriel' => 'isaakwallace@gmail.com'
            ],
            [
                'id' => 2,
                'groupe_id' => 2,
                'prenom' => 'Roisin',
                'nom' => 'Leroy',
                'courriel' => 'roisinleroy@gmail.com'
            ],
            [
                'id' => 3,
                'groupe_id' => 2,
                'prenom' => 'Oliver',
                'nom' => 'Dam',
                'courriel' => 'oliverdam@gmail.com'
            ],
            [
                'id' => 4,
                'groupe_id' => 1,
                'prenom' => 'Sophie',
                'nom' => 'Ainsley',
                'courriel' => 'sophieainsley@gmail.com'
            ],
            [
                'id' => 5,
                'groupe_id' => 1,
                'prenom' => 'Isla',
                'nom' => 'Kekoa',
                'courriel' => 'islakekoa@gmail.com'
            ],
            [
                'id' => 6,
                'groupe_id' => 1,
                'prenom' => 'Amaira',
                'nom' => 'Nomikos',
                'courriel' => 'amairanomikos@gmail.com'
            ],
            [
                'id' => 7,
                'groupe_id' => 2,
                'prenom' => 'Isla',
                'nom' => 'Peters',
                'courriel' => 'islapeters@gmail.com'
            ],
            [
                'id' => 8,
                'groupe_id' => 1,
                'prenom' => 'Kenneth',
                'nom' => 'Pavlov',
                'courriel' => 'kennethpavlov@gmail.com'
            ],
            [
                'id' => 9,
                'groupe_id' => 2,
                'prenom' => 'Zendaya',
                'nom' => 'Anderson',
                'courriel' => 'zendayaanderson@gmail.com'
            ],
            [
                'id' => 10,
                'groupe_id' => 1,
                'prenom' => 'Ansley',
                'nom' => 'Lenkov',
                'courriel' => 'ansleylenkov@gmail.com'
            ]
        ]);
    }
}
