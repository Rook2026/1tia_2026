<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;


class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Créer 10 clients
        for ($i = 0; $i < 10; $i++) {
            Client::create([
                'lastname' => $faker->lastName,
                'firstname' => $faker->firstName,
                'username' => $faker->userName,
                'email' => $faker->unique()->email,
                'password' => Hash::make('password'), // Mot de passe par défaut (utilisez bcrypt ou Hash)
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'status' => $faker->randomElement([0, 1]), // 0: inactif, 1: actif
            ]);
        }

    }
}
