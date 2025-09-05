<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;

class ExamPolicy
{
    /**
     * Allow only lecturers to view exams.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Allow only lecturers to view a specific exam.
     */
    public function view(User $user, Exam $exam): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Allow only lecturers to create exams.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Allow only lecturers to update exams.
     */
    public function update(User $user, Exam $exam): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Allow only lecturers to delete exams.
     */
    public function delete(User $user, Exam $exam): bool
    {
        return $user->hasRole('lecturer');
    }
}
