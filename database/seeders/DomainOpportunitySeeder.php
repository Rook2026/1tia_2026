<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DomainOpportunity;
use App\Models\Domain;

class DomainOpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $opportunities = [
            // Domaine 1 : Infrastructures et Construction
            ['domain_id' => 1, 'opportunity' => 'Investissements massifs dans routes, ports, aéroports et bâtiments.'],

            // Domaine 2 : Énergies Renouvelables et Transition Énergétique
            ['domain_id' => 2, 'opportunity' => 'Projets solaires, éoliens, hydroélectriques, soutenus par des bailleurs.'],

            // Domaine 3 : Agriculture et Agro-industrie
            ['domain_id' => 3, 'opportunity' => 'Modernisation des chaînes de valeur, sécurité alimentaire, exportations.'],

            // Domaine 4 : Digitalisation et IT
            ['domain_id' => 4, 'opportunity' => 'Explosion des start-ups, e-gouvernance, fintech, cybersécurité.'],

            // Domaine 5 : Santé et Biotechnologies
            ['domain_id' => 5, 'opportunity' => 'Développement des infrastructures de santé, biotechnologies pour la recherche.'],

            // Domaine 6 : Éducation et Formation
            ['domain_id' => 6, 'opportunity' => 'Besoin de programmes éducatifs et innovants adaptés aux réalités locales.'],

            // Domaine 7 : Environnement et Développement Durable
            ['domain_id' => 7, 'opportunity' => 'Projets liés au climat, recyclage, biodiversité, gestion des ressources.'],

            // Domaine 8 : Finance et Investissements
            ['domain_id' => 8, 'opportunity' => 'Financements innovants, levées de fonds, croissance des fintechs.'],

            // Domaine 9 : Logistique et Commerce
            ['domain_id' => 9, 'opportunity' => 'Optimisation des chaînes d’approvisionnement, fluidification des échanges.'],

            // Domaine 10 : Tourisme et Culture
            ['domain_id' => 10, 'opportunity' => 'Valorisation du potentiel touristique et préservation du patrimoine.'],
        ];

        // Insérer les opportunités dans la base de données
        foreach ($opportunities as $opportunityData) {
            DomainOpportunity::create([
                'domain_id' => $opportunityData['domain_id'],
                'opportunity' => $opportunityData['opportunity'],
            ]);
        }
    }

}
