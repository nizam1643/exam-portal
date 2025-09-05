<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StudySubject;

class StudySubjectPolicy
{
    /**
     * Only lecturers can create a subject.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Only lecturers can update a subject.
     */
    public function update(User $user, StudySubject $subject): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Only lecturers can delete a subject.
     */
    public function delete(User $user, StudySubject $subject): bool
    {
        return $user->hasRole('lecturer');
    }
}
