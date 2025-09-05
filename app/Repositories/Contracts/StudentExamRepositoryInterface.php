<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;
use App\Models\User;

interface StudentExamRepositoryInterface
{
    public function getExamsForStudent(User $student): Collection;
}
