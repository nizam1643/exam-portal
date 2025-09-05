<?php

namespace App\Repositories\Eloquent;

use App\Models\StudyClass;
use App\Models\User;
use App\Models\StudySubject;
use App\Repositories\Contracts\StudyClassRepositoryInterface;
use Illuminate\Support\Collection;

class StudyClassRepository implements StudyClassRepositoryInterface
{
    public function getAllForLecturer(string $lecturerId): Collection
    {
        return StudyClass::whereHas('subjects', function ($query) use ($lecturerId) {
            $query->where('lecturer_id', $lecturerId);
        })
        ->withCount(['subjects', 'students'])
        ->get();
    }

    public function findById(string $id): ?StudyClass
    {
        return StudyClass::with(['subjects.lecturer', 'students'])->find($id);
    }

    public function create(array $data): StudyClass
    {
        return StudyClass::create($data);
    }

    public function update(StudyClass $class, array $data): bool
    {
        return $class->update($data);
    }

    public function delete(StudyClass $class): bool
    {
        return $class->delete();
    }

    public function assignStudent(StudyClass $class, string $studentId): void
    {
        $student = User::findOrFail($studentId);

        if ($student->hasRole('student')) {
            $class->students()->syncWithoutDetaching([$student->id]);
        }
    }

    public function unassignStudent(StudyClass $class, string $studentId): void
    {
        $class->students()->detach($studentId);
    }

    public function assignSubject(StudyClass $class, string $subjectId): void
    {
        $subject = StudySubject::findOrFail($subjectId);
        $class->subjects()->syncWithoutDetaching([$subject->id]);
    }

    public function unassignSubject(StudyClass $class, string $subjectId): void
    {
        $class->subjects()->detach($subjectId);
    }
}
