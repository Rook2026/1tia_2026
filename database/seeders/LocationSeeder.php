<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{

        DB::table('locations')->insert([
            [
                'name' => 'Agence Paris',
                'details' => 'Agence située au cœur de Paris.',
                'address' => '12 Rue de Paris, 75001 Paris, France',
                'phone' => '01 23 45 67 89',
                'email' => 'contact@first-tia.com',
                'map_link' => 'https://goo.gl/maps/xxxxxx',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bureau Lyon',
                'details' => 'Bureau local à Lyon.',
                'address' => '25 Rue de la République, 69002 Lyon, France',
                'phone' => '04 56 78 90 12',
                'email' => 'contact@first-tia.com',
                'map_link' => 'https://goo.gl/maps/yyyyyy',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Agence Marseille',
                'details' => 'Bureau basé à Marseille.',
                'address' => '30 Boulevard de la Canebière, 13001 Marseille, France',
                'phone' => '06 12 34 56 78',
                'email' => 'contact@first-tia.com',
                'map_link' => 'https://goo.gl/maps/zzzzzz',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
