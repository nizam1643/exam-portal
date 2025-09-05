<?php

namespace App\Repositories\Contracts;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;

interface ExamAttemptRepositoryInterface
{
    public function findOrCreateAttempt(Exam $exam, string $studentId): ExamAttempt;

    public function autosaveAnswers(ExamAttempt $attempt, Exam $exam, array $input): void;

    public function submitAttempt(ExamAttempt $attempt, Exam $exam): void;
}
