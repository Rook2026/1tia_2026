<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Expert;

class TeamExpertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{

        // Ajouter des équipes manuellement
        $team1 = Team::create([
            'name' => 'Team Alpha',
            'leader_id' => 1, // Leader est l'expert avec l'ID 1
            'status' => 1,
        ]);

        $team2 = Team::create([
            'name' => 'Team Beta',
            'leader_id' => 2, // Leader est l'expert avec l'ID 2
            'status' => 1,
        ]);
        
            // Assigner des experts à ces équipes
            $team1->experts()->attach(1, ['role' => 'Leader']); // Expert 1 en leader
            $team1->experts()->attach(2, ['role' => 'Senior']); // Expert 2 en senior
            $team2->experts()->attach(2, ['role' => 'Leader']); // Expert 2 en leader
            $team2->experts()->attach(3, ['role' => 'Junior']); // Expert 3 en junior
        }
}
