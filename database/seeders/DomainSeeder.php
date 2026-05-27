<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Domain;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $domains = [
            ['name' => 'Infrastructures et Construction', 'description' => 'Secteur en pleine expansion'],
            ['name' => 'Énergies Renouvelables et Transition Énergétique', 'description' => 'Projets soutenus par des bailleurs'],
            ['name' => 'Agriculture et Agro-industrie', 'description' => 'Modernisation des chaînes de valeur'],
            ['name' => 'Digitalisation et IT', 'description' => 'Explosion des start-ups et gouvernance digitale'],
            ['name' => 'Santé et Biotechnologies', 'description' => 'Développement des infrastructures de santé'],
            ['name' => 'Éducation et Formation', 'description' => 'Programmes éducatifs adaptés'],
            ['name' => 'Environnement et Développement Durable', 'description' => 'Projets liés au climat et biodiversité'],
            ['name' => 'Finance et Investissements', 'description' => 'Financements innovants et levées de fonds'],
            ['name' => 'Logistique et Commerce', 'description' => 'Optimisation des chaînes d’approvisionnement'],
            ['name' => 'Tourisme et Culture', 'description' => 'Valorisation du potentiel touristique'],
        ];

        foreach ($domains as $data) {
            Domain::create($data);
        }
    }
}
