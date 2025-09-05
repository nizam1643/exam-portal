<?php

namespace App\Repositories\Contracts;

use App\Models\StudyClass;
use Illuminate\Support\Collection;

interface StudyClassRepositoryInterface
{
    public function getAllForLecturer(string $lecturerId): Collection;

    public function findById(string $id): ?StudyClass;

    public function create(array $data): StudyClass;

    public function update(StudyClass $class, array $data): bool;

    public function delete(StudyClass $class): bool;

    public function assignStudent(StudyClass $class, string $studentId): void;

    public function unassignStudent(StudyClass $class, string $studentId): void;

    public function assignSubject(StudyClass $class, string $subjectId): void;

    public function unassignSubject(StudyClass $class, string $subjectId): void;
}
