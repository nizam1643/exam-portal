<?php

namespace App\Repositories\Eloquent;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Repositories\Contracts\ExamQuestionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentExamQuestionRepository implements ExamQuestionRepositoryInterface
{
    public function allByExam(Exam $exam): Collection
    {
        return $exam->questions()->get();
    }

    public function create(array $data): ExamQuestion
    {
        return ExamQuestion::create($data);
    }

    public function update(ExamQuestion $question, array $data): ExamQuestion
    {
        $question->update($data);
        return $question;
    }

    public function delete(ExamQuestion $question): bool
    {
        return $question->delete();
    }
}
