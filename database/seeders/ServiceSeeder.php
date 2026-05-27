<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Domain;


class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Services pour les experts
        $expertServices = [
            ['name' => 'Accès aux Opportunités', 'description' => 'Identification et mise en relation avec des projets à forte valeur ajoutée.', 'type' => 'Experts'],
            ['name' => 'Développement de Carrière', 'description' => 'Formation continue et accès à des certifications reconnues pour rester compétitif.', 'type' => 'Experts'],
            ['name' => 'Communauté Professionnelle', 'description' => 'Réseautage avec d’autres experts et leaders d’opinion.', 'type' => 'Experts'],
            ['name' => 'Services de Représentation', 'description' => 'Gestion administrative des contrats et des paiements.', 'type' => 'Experts'],
        ];

        // Services pour les commanditaires de projets
        $projectSponsorServices = [
            ['name' => 'Sourcing d’Experts', 'description' => 'Mise à disposition rapide d’experts spécialisés pour répondre à des besoins spécifiques.', 'type' => 'Commanditaires de projet'],
            ['name' => 'Gestion de Projets', 'description' => 'Assistance dans la planification, l’exécution et le suivi-évaluation.', 'type' => 'Commanditaires de projet'],
            ['name' => 'Accompagnement Stratégique', 'description' => 'Conseil en stratégie, montage financier et renforcement institutionnel.', 'type' => 'Commanditaires de projet'],
            ['name' => 'Accès au Réseau', 'description' => 'Connexion avec des partenaires financiers, institutionnels ou techniques.', 'type' => 'Commanditaires de projet'],
        ];

        // Insertion des services dans la table 'services'
        foreach ($expertServices as $service) {
            $serviceModel = Service::create($service);
            // Associer chaque service avec les domaines appropriés
            $domains = Domain::whereIn('name', ['Infrastructures et Construction', 'Énergies Renouvelables et Transition Énergétique', 'Digitalisation et IT'])->get();
            foreach ($domains as $domain) {
                $serviceModel->domains()->attach($domain->id);
            }
        }

        foreach ($projectSponsorServices as $service) {
            $serviceModel = Service::create($service);
            // Associer chaque service avec les domaines appropriés
            $domains = Domain::whereIn('name', ['Finance et Investissements', 'Logistique et Commerce', 'Tourisme et Culture'])->get();
            foreach ($domains as $domain) {
                $serviceModel->domains()->attach($domain->id);
            }
        }
    }
}
