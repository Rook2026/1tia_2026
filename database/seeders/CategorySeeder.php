<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $categories = [
            ['name' => 'Développement Web', 'description' => 'Catégorie pour les cours de développement web', 'status' => 1],
            ['name' => 'Cybersécurité', 'description' => 'Catégorie pour la sécurité informatique', 'status' => 1],
            ['name' => 'Intelligence Artificielle', 'description' => 'Catégorie pour les IA et le Machine Learning', 'status' => 1],
            ['name' => 'Cloud Computing', 'description' => 'Catégorie pour le cloud et les serveurs', 'status' => 1],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

    }
}
