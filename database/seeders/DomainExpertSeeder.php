<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DomainExpert;

class DomainExpertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $experts = [
            // Domaine 1 : Infrastructures et Construction
            ['domain_id' => 1, 'name' => 'Ingénieurs'],
            ['domain_id' => 1, 'name' => 'Urbanistes'],
            ['domain_id' => 1, 'name' => 'Architectes'],
            ['domain_id' => 1, 'name' => 'Spécialistes en gestion de chantiers'],

            // Domaine 2 : Énergies Renouvelables et Transition Énergétique
            ['domain_id' => 2, 'name' => 'Ingénieurs en énergie'],
            ['domain_id' => 2, 'name' => 'Financiers spécialisés'],
            ['domain_id' => 2, 'name' => 'Experts en politiques énergétiques'],

            // Domaine 3 : Agriculture et Agro-industrie
            ['domain_id' => 3, 'name' => 'Agronomes'],
            ['domain_id' => 3, 'name' => 'Logisticiens'],
            ['domain_id' => 3, 'name' => 'Spécialistes en agro-industrie'],
            ['domain_id' => 3, 'name' => 'Experts en finance agricole'],

            // Domaine 4 : Digitalisation et IT
            ['domain_id' => 4, 'name' => 'Développeurs'],
            ['domain_id' => 4, 'name' => 'Consultants en digitalisation'],
            ['domain_id' => 4, 'name' => 'Spécialistes en cybersécurité'],

            // Domaine 5 : Santé et Biotechnologies
            ['domain_id' => 5, 'name' => 'Médecins spécialisés'],
            ['domain_id' => 5, 'name' => 'Biologistes'],
            ['domain_id' => 5, 'name' => 'Experts en santé publique'],
            ['domain_id' => 5, 'name' => 'Gestionnaires hospitaliers'],

            // Domaine 6 : Éducation et Formation
            ['domain_id' => 6, 'name' => 'Pédagogues'],
            ['domain_id' => 6, 'name' => 'Experts en e-learning'],
            ['domain_id' => 6, 'name' => 'Concepteurs de programmes éducatifs'],

            // Domaine 7 : Environnement et Développement Durable
            ['domain_id' => 7, 'name' => 'Spécialistes en environnement'],
            ['domain_id' => 7, 'name' => 'Consultants en ESG'],
            ['domain_id' => 7, 'name' => 'Experts en biodiversité'],

            // Domaine 8 : Finance et Investissements
            ['domain_id' => 8, 'name' => 'Consultants financiers'],
            ['domain_id' => 8, 'name' => 'Spécialistes en levée de fonds'],
            ['domain_id' => 8, 'name' => 'Experts en fintech'],

            // Domaine 9 : Logistique et Commerce
            ['domain_id' => 9, 'name' => 'Logisticiens'],
            ['domain_id' => 9, 'name' => 'Spécialistes en commerce international'],
            ['domain_id' => 9, 'name' => 'Analystes en supply chain'],

            // Domaine 10 : Tourisme et Culture
            ['domain_id' => 10, 'name' => 'Spécialistes en marketing touristique'],
            ['domain_id' => 10, 'name' => 'Gestionnaires de projets culturels'],
            ['domain_id' => 10, 'name' => 'Consultants en écotourisme'],
        ];
        // Insertion des experts dans la base de données
        DomainExpert::insert($experts);


    }
}
