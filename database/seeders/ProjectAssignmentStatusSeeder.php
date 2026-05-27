<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Client;
use App\Models\Expert;
use App\Models\Team;
use Faker\Factory as Faker;

class ProjectAssignmentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{

        $faker = Faker::create();
        // Créer 10 projets
        for ($i = 0; $i < 10; $i++) {
            // Créer un projet
            $project = Project::create([
                'client_id' => Client::inRandomOrder()->first()->id,
                'category_id' => rand(1, 4),
                'title' => $faker->sentence(3),
                'priority' => $faker->randomElement(['low', 'medium', 'high']),
                'description' => $faker->paragraph(),
                'budget' => $faker->randomFloat(2, 1000, 10000), // Budget entre 1000 et 10000
                'deadline' => $faker->dateTimeBetween('now', '+1 year'), // Date limite dans un an
            ]);
            // Affectation de l'expert à ce projet
            $assignToTeam = $faker->boolean; // 50% de chance d'assigner à une équipe ou à un expert
            $project->assignments()->create([
                'project_id' => $project->id,
                'expert_id'  => $assignToTeam ? null : optional(Expert::inRandomOrder()->first())->id,
                'team_id'    => $assignToTeam ? optional(Team::inRandomOrder()->first())->id : null,
                'deadline' => $project->deadline,

            ]);

            // Ajouter un statut pour le projet
            $project->statuses()->create([
                'project_id' => $project->id,
                'status' => $faker->randomElement([0, 1, 2, 3]),
                'comment' => $faker->sentence(),
            ]);
        }

    }
}
