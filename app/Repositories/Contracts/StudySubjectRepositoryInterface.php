<?php

namespace App\Repositories\Contracts;

use App\Models\StudyClass;
use App\Models\StudySubject;

interface StudySubjectRepositoryInterface
{
    public function createForClass(StudyClass $class, array $data): StudySubject;

    public function update(StudySubject $subject, array $data): bool;

    public function deleteFromClass(StudyClass $class, StudySubject $subject): bool;
}
