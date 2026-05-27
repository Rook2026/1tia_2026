<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $faker = Faker::create();

        // Crée 10 articles
        foreach (range(1, 10) as $index) {
            Article::create([
                'expert_id' => rand(1, 10), // Assurez-vous que les experts existent
                'title' => $faker->sentence,
                'content' => $faker->paragraphs(3, true),
                'slug' => $faker->slug,
                'published_at' => $faker->dateTimeBetween('-1 year', 'now'),
                'image' => $faker->imageUrl(),
                'category_id' => rand(1, 4), // Assurez-vous que les catégories existent
                'status' => $faker->randomElement([0, 1, 2]), // en attente ou publié ou rejeté
            ]);
        }

    }
}
