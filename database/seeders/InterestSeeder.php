<?php

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InterestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $interests = [
            ['name' => 'Musique', 'icon' => 'music'],
            ['name' => 'Lecture', 'icon' => 'book'],
            ['name' => 'Voyages', 'icon' => 'world'],
            ['name' => 'Photographie', 'icon' => 'camera'],
            ['name' => 'Peinture', 'icon' => 'brush'],
            ['name' => 'Technologie', 'icon' => 'cpu'],
            ['name' => 'Cinéma', 'icon' => 'movie'],
            ['name' => 'Cuisine', 'icon' => 'chef-hat'],
            ['name' => 'Sport', 'icon' => 'trophy'],
            ['name' => 'Nature', 'icon' => 'leaf'],
            ['name' => 'Écriture', 'icon' => 'pencil'],
            ['name' => 'Mode', 'icon' => 'shirt'],
            ['name' => 'Science', 'icon' => 'atom'],
            ['name' => 'Jeux vidéo', 'icon' => 'device-gamepad'],
            ['name' => 'Développement personnel', 'icon' => 'brain'],
            ['name' => 'Artisanat', 'icon' => 'scissors'],
            ['name' => 'Finance', 'icon' => 'currency-dollar'],
            ['name' => 'Danse', 'icon' => 'shoe'],
            ['name' => 'Politique', 'icon' => 'scale'],
            ['name' => 'Animaux', 'icon' => 'paw'],
            ['name' => 'Environnement', 'icon' => 'recycle'],
            ['name' => 'Astronomie', 'icon' => 'planet'],
            // ['name' => 'Volontariat', 'icon' => 'hand-heart'],
            ['name' => 'Histoire', 'icon' => 'timeline'],
            ['name' => 'Langues étrangères', 'icon' => 'language'],
        ];

        foreach ($interests as $interest) {
            Interest::firstOrCreate(['name' => $interest['name']], ['icon' => $interest['icon']]);
        }
    }
}
