<?php

namespace Database\Seeders;

use App\Models\StudyClass;
use App\Models\StudySubject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lecturer1 = User::where('email', 'lecturer1@example.com')->firstOrFail();
        $lecturer2 = User::where('email', 'lecturer2@example.com')->firstOrFail();
        $lecturer3 = User::where('email', 'lecturer3@example.com')->firstOrFail();

        $subjects = [
            [
                'name' => 'Fundamental Programming',
                'code' => 'CSUB101',
                'description' => 'Introduction to programming concepts.',
                'lecturer_id' => $lecturer1->id,
            ],
            [
                'name' => 'Database Systems',
                'code' => 'CSUB102',
                'description' => 'Introduction to database concepts and SQL.',
                'lecturer_id' => $lecturer1->id,
            ],
            [
                'name' => 'Web Development',
                'code' => 'CSUB103',
                'description' => 'Building dynamic websites and web applications.',
                'lecturer_id' => $lecturer1->id,
            ],
            [
                'name' => 'Cloud Computing',
                'code' => 'CSUB104',
                'description' => 'Introduction to cloud services and architecture.',
                'lecturer_id' => $lecturer1->id,
            ],
            [
                'name' => 'System Design',
                'code' => 'CSUB201',
                'description' => 'Principles of system architecture and design.',
                'lecturer_id' => $lecturer2->id,
            ],
            [
                'name' => 'Object-Oriented Programming',
                'code' => 'CSUB202',
                'description' => 'Concepts of OOP and software design patterns.',
                'lecturer_id' => $lecturer3->id,
            ],
            [
                'name' => 'Software Management',
                'code' => 'CSUB301',
                'description' => 'Managing software projects and teams.',
                'lecturer_id' => $lecturer3->id,
            ],
            [
                'name' => 'Mobile Application Development',
                'code' => 'CSUB302',
                'description' => 'Developing applications for mobile devices.',
                'lecturer_id' => $lecturer3->id,
            ],
            [
                'name' => 'Network Security',
                'code' => 'CSUB303',
                'description' => 'Fundamentals of securing computer networks.',
                'lecturer_id' => $lecturer3->id,
            ],
            [
                'name' => 'Human Computer Interaction',
                'code' => 'CSUB304',
                'description' => 'Designing user-friendly interfaces and experiences.',
                'lecturer_id' => $lecturer3->id,
            ]
        ];

        foreach ($subjects as $subject) {
            StudySubject::firstOrCreate(
                [
                    'code' => $subject['code'],
                ],
                [
                    'name' => $subject['name'],
                    'description' => $subject['description'],
                    'lecturer_id' => $subject['lecturer_id'],
                ]
            );
        }

        $classSubjectMap = [
            'SUB101' => ['CSUB101', 'CSUB102', 'CSUB103', 'CSUB104'],
            'SUB201' => ['CSUB201', 'CSUB202'],
            'SUB301' => ['CSUB301', 'CSUB302', 'CSUB303', 'CSUB304']
        ];

        $studyClasses = StudyClass::all();

        foreach ($studyClasses as $studyClass) {
            $subjectCodes = $classSubjectMap[$studyClass->code] ?? [];
            $subjectIds = StudySubject::whereIn('code', $subjectCodes)->pluck('id')->toArray();
            $studyClass->subjects()->attach($subjectIds);
        }
    }
}
