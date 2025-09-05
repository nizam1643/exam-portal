<?php

namespace App\Repositories\Eloquent;

use App\Models\StudyClass;
use App\Models\StudySubject;
use App\Repositories\Contracts\StudySubjectRepositoryInterface;

class StudySubjectRepository implements StudySubjectRepositoryInterface
{
    public function createForClass(StudyClass $class, array $data): StudySubject
    {
        $subject = StudySubject::create($data);
        $class->subjects()->attach($subject->id);

        return $subject;
    }

    public function update(StudySubject $subject, array $data): bool
    {
        return $subject->update($data);
    }

    public function deleteFromClass(StudyClass $class, StudySubject $subject): bool
    {
        $class->subjects()->detach($subject->id);
        return $subject->delete();
    }
}
