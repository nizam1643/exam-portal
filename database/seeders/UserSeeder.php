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
                'name' => 'Lecturer 1',
                'email' => 'lecturer1@example.com',
                'password' => Hash::make('password'),
                'role' => 'lecturer',
            ],
            [
                'name' => 'Lecturer 2',
                'email' => 'lecturer2@example.com',
                'password' => Hash::make('password'),
                'role' => 'lecturer',
            ],
            [
                'name' => 'Lecturer 3',
                'email' => 'lecturer3@example.com',
                'password' => Hash::make('password'),
                'role' => 'lecturer',
            ],
            [
                'name' => 'Student 1',
                'email' => 'student1@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 2',
                'email' => 'student2@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 3',
                'email' => 'student3@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 4',
                'email' => 'student4@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 5',
                'email' => 'student5@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 6',
                'email' => 'student6@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 7',
                'email' => 'student7@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 8',
                'email' => 'student8@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 9',
                'email' => 'student9@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
            [
                'name' => 'Student 10',
                'email' => 'student10@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate([
                'email' => $userData['email'],
            ], [
                'name' => $userData['name'],
                'password' => $userData['password'],
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
