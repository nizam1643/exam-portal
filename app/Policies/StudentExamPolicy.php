<?php

namespace App\Policies;

use App\Models\User;

class StudentExamPolicy
{
    /**
     * Allow only students to view their exam list.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('student');
    }
}
