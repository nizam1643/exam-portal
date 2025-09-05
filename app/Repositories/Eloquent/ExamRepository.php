<?php

namespace App\Repositories\Eloquent;

use App\Models\Exam;
use App\Models\StudySubject;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\ExamRepositoryInterface;

class ExamRepository implements ExamRepositoryInterface
{
    public function getBySubject(StudySubject $subject): Collection
    {
        return Exam::where('subject_id', $subject->id)->get();
    }

    public function createForSubject(StudySubject $subject, array $data): Exam
    {
        $data['subject_id'] = $subject->id;
        return Exam::create($data);
    }

    public function update(Exam $exam, array $data): bool
    {
        return $exam->update($data);
    }

    public function delete(Exam $exam): bool
    {
        return $exam->delete();
    }
}
