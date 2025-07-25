<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                //For Developer Mode
                'name' => 'Husnain',
                'email' => 'ranahusnain490@gmail.com',
                'password' => 'Husnain1?',
            ],
            [
                //For Admin Mode 
                'name' => 'Majid Ali Khan',
                'email' => 'majidalikhanmb40@gmail.com',
                'password' => 'Majid1?',
            ]
        ];
    
        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make($admin['password']),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}



// [
//     'Hostinger' => 'Hostinger',
//     'email' => 'hostinger@gmail.com',
//     'password' => 'Hostinger1?',
// ]