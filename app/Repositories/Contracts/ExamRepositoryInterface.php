<?php

namespace App\Repositories\Contracts;

use App\Models\Exam;
use App\Models\StudySubject;
use Illuminate\Support\Collection;

interface ExamRepositoryInterface
{
    public function getBySubject(StudySubject $subject): Collection;

    public function createForSubject(StudySubject $subject, array $data): Exam;

    public function update(Exam $exam, array $data): bool;

    public function delete(Exam $exam): bool;
}
