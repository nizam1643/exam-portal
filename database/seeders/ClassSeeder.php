<?php

namespace Database\Seeders;

use App\Models\StudyClass;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Fundamental Programming',
                'code' => 'SUB101',
                'description' => 'Introduction to programming concepts.',
            ],
            [
                'name' => 'System Design',
                'code' => 'SUB201',
                'description' => 'Principles of system architecture and design.',
            ],
            [
                'name' => 'Software Management',
                'code' => 'SUB301',
                'description' => 'Managing software projects and teams.',
            ],
        ];

        foreach ($subjects as $subject) {
            $subject = StudyClass::firstOrCreate(
                [
                    'code' => $subject['code'],
                ],
                [
                    'name' => $subject['name'],
                    'description' => $subject['description'],
                ]
            );

            if ($subject->code === 'SUB101') {
                foreach ([1, 3, 5] as $studentId) {
                    $student = User::where('email', "student{$studentId}@example.com")->first();
                    if ($student) {
                        $subject->addStudent($student);
                    }
                }
            } elseif ($subject->code === 'SUB201') {
                foreach ([2, 4] as $studentId) {
                    $student = User::where('email', "student{$studentId}@example.com")->first();
                    if ($student) {
                        $subject->addStudent($student);
                    }
                }
            } elseif ($subject->code === 'SUB301') {
                foreach ([5, 6, 7, 8, 9, 10] as $studentId) {
                    $student = User::where('email', "student{$studentId}@example.com")->first();
                    if ($student) {
                        $subject->addStudent($student);
                    }
                }
            }
        }
    }
}
