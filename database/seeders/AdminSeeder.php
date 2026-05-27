<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder{
    /**
     * Run the database seeds.
     */
    public function run(): void{


        $admins = [
            [
                'lastname' => 'Main',
                'firstname' => 'Admin',
                'username' => 'Main Admin',
                'email' => 'admin@first-tia.com',
                'password' => Hash::make('u4esgfw4588@#scwcwDE'),
                'status' => 1,
            ],
            // [
            //     'lastname' => 'Main',
            //     'firstname' => 'Dev',
            //     'username' => 'Mr. Dev',
            //     'email' => 'ever21321@gmail.com',
            //     'password' => Hash::make('password1#'),
            //     'status' => 1,
            // ],
        ];
        foreach ($admins as $admin) {
            Admin::create($admin);
        }

    }
}
