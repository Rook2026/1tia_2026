<?php

namespace Database\Seeders;

use App\Models\Expert;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class ExpertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $experts = [
            [
                'lastname' => 'Dupont',
                'firstname' => 'Jean',
                'username' => 'jeandupont',
                'email' => 'ever21321@gmail.com',
                'password' => Hash::make('password1#'),
                'phone' => '0612345678',
                'status' => 1,
                'bio' => 'Expert en développement web.',
                'profession' => 'Développeur Web',
                'level' => 'Senior',
                'address' => '123 Rue de Paris, France',
                'country' => 'France',
                'gender' => 'Male',
                'religion' => 'Christian',
                'email_code' => Str::random(10),
                'resend_time' => now(),
                'email_code_expires_at' => now()->addMinutes(15),
                'password_reset_token' => null,
                'password_reset_expires_at' => null,
                'emergency_contact' => '0612345679',
                'experience_years' => 10,
                'last_login_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lastname' => 'Leroy',
                'firstname' => 'Sophie',
                'username' => 'sophieleroy',
                'email' => 'sophie.leroy@example.com',
                'password' => Hash::make('password123'),
                'phone' => '0698765432',
                'status' => 1,
                'bio' => 'Consultante en cybersécurité.',
                'profession' => 'Consultante Cybersécurité',
                'level' => 'Expert',
                'address' => '45 Avenue Montaigne, Paris',
                'country' => 'France',
                'gender' => 'Female',
                'religion' => 'Atheist',
                'email_code' => Str::random(10),
                'resend_time' => now(),
                'email_code_expires_at' => now()->addMinutes(15),
                'password_reset_token' => null,
                'password_reset_expires_at' => null,
                'emergency_contact' => '0698123456',
                'experience_years' => 12,
                'last_login_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Générer 8 autres experts avec des données aléatoires
        for ($i = 0; $i < 8; $i++) {
            $experts[] = [
                'lastname' => Str::random(7),
                'firstname' => Str::random(6),
                'username' => Str::lower(Str::random(10)),
                'email' => Str::lower(Str::random(8)) . '@example.com',
                'password' => Hash::make('password123'),
                'phone' => '06' . rand(10000000, 99999999),
                'status' => rand(0, 1),
                'bio' => 'Expert dans son domaine.',
                'profession' => 'Professionnel IT',
                'level' => ['Junior', 'Senior', 'Expert'][array_rand(['Junior', 'Senior', 'Expert'])],
                'address' => Str::random(10) . ' Street, City',
                'country' => 'Unknown',
                'gender' => ['Male', 'Female'][rand(0, 1)],
                'religion' => 'Other',
                'email_code' => Str::random(10),
                'resend_time' => now(),
                'email_code_expires_at' => now()->addMinutes(15),
                'password_reset_token' => null,
                'password_reset_expires_at' => null,
                'emergency_contact' => '06' . rand(10000000, 99999999),
                'experience_years' => rand(1, 20),
                'last_login_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('experts')->insert($experts);
    }
}
