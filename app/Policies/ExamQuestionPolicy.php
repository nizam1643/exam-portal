<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ExamQuestion;

class ExamQuestionPolicy
{
    /**
     * Determine whether the user can manage exam questions.
     */
    public function manage(User $user): bool
    {
        return $user->hasRole('lecturer');
    }
}
