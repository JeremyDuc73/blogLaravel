<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Jean Dupont',
                'email' => 'test1@mail.com',
                'password' => Hash::make('fidjie,;'),
            ],
            [
                'name' => 'Marie Martin',
                'email' => 'test2@mail.com',
                'password' => Hash::make('fidjie,;'),
            ],
            [
                'name' => 'Pierre Durand',
                'email' => 'test3@mail.com',
                'password' => Hash::make('fidjie,;'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
