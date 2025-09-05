<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;

class ExamAttemptPolicy
{
    /**
     * Determine if the given exam can be taken by the user.
     * Only students are allowed.
     */
    public function take(User $user, Exam $exam): bool
    {
        return $user->hasRole('student');
    }

    /**
     * Determine if the user can autosave answers for the given exam.
     * Only students are allowed.
     */
    public function autosave(User $user, Exam $exam): bool
    {
        return $user->hasRole('student');
    }

    /**
     * Determine if the user can submit the given exam.
     * Only students are allowed.
     */
    public function submit(User $user, Exam $exam): bool
    {
        return $user->hasRole('student');
    }
}
