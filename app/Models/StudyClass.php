<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StudyClass extends Model
{
    use HasUuids;

    protected $table = 'study_classes';

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    public function subjects()
    {
        return $this->belongsToMany(
            StudySubject::class,
            'class_subject',
            'class_id',
            'subject_id'
        );
    }

    public function students()
    {
        return $this->belongsToMany(
            User::class,
            'student_class',
            'class_id',
            'student_id'
        );
    }

    public function addStudent(User $user)
    {
        if (! $user->hasRole('student')) {
            throw new \InvalidArgumentException("Only users with the student role can be assigned to a class.");
        }

        return $this->students()->attach($user->id);
    }
    
    public function exams()
    {
        return $this->belongsToMany(
            Exam::class,
            'class_exam',
            'class_id',
            'exam_id'
        );
    }
}
