<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'Développement web', 'icon' => 'code'],
            ['name' => 'Design graphique', 'icon' => 'palette'],
            ['name' => 'Rédaction', 'icon' => 'file-text'],
            ['name' => 'Marketing digital', 'icon' => 'search'],
            ['name' => 'Gestion de projet', 'icon' => 'clipboard-check'],
            ['name' => 'Communication', 'icon' => 'chat-dots'],
            // ['name' => 'Data analysis', 'icon' => 'pie-chart'],
            ['name' => 'UI/UX Design', 'icon' => 'layout'],
            ['name' => 'Réseaux sociaux', 'icon' => 'share'],
            ['name' => 'Programmation', 'icon' => 'terminal'],
            ['name' => 'Sécurité informatique', 'icon' => 'shield-lock'],
            ['name' => 'Photographie', 'icon' => 'camera'],
            // ['name' => 'Montage vidéo', 'icon' => 'camera-reels'],
            ['name' => 'Illustration', 'icon' => 'brush'],
            ['name' => 'Traduction', 'icon' => 'globe'],
            ['name' => 'Réseaux informatiques', 'icon' => 'wifi'],
            ['name' => 'Finance', 'icon' => 'currency-dollar'],
            ['name' => 'Comptabilité', 'icon' => 'file-text'],
            ['name' => 'Consulting', 'icon' => 'briefcase'],
            ['name' => 'Service client', 'icon' => 'headset'],
            ['name' => 'Cloud computing', 'icon' => 'cloud'],
            ['name' => 'DevOps', 'icon' => 'server'],
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(['name' => $skill['name']], ['icon' => $skill['icon']]);
        }
    }
}
