<?php

namespace App\Repositories\Contracts;

use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Database\Eloquent\Collection;

interface ExamQuestionRepositoryInterface
{
    public function allByExam(Exam $exam): Collection;

    public function create(array $data): ExamQuestion;

    public function update(ExamQuestion $question, array $data): ExamQuestion;

    public function delete(ExamQuestion $question): bool;
}
