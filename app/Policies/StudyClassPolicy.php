<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StudyClass;

class StudyClassPolicy
{
    /**
     * Determine whether the user can access any study classes.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Determine whether the user can view a specific study class.
     */
    public function view(User $user, StudyClass $class): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Determine whether the user can create a study class.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Determine whether the user can update a study class.
     */
    public function update(User $user, StudyClass $class): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Determine whether the user can delete a study class.
     */
    public function delete(User $user, StudyClass $class): bool
    {
        return $user->hasRole('lecturer');
    }

    /**
     * Extra: assign/unassign students/subjects.
     */
    public function manage(User $user, StudyClass $class): bool
    {
        return $user->hasRole('lecturer');
    }
}
