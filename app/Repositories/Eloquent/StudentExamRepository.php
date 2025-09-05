<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\StudentExamRepositoryInterface;

class StudentExamRepository implements StudentExamRepositoryInterface
{
    public function getExamsForStudent(User $student): Collection
    {
        return $student->classes()->with([
            'subjects.exams' => function ($q) {
                $q->orderBy('start_at', 'asc');
            }
        ])->get();
    }
}
