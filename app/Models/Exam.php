<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasUuids;

    protected $table = 'exams';

    protected $fillable = [
        'name',
        'code',
        'description',
        'time_limit',
        'start_at',
        'end_at',
        'is_synchronous',
        'subject_id'
    ];

    protected $casts = [
        'time_limit' => 'integer',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_synchronous' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(StudySubject::class, 'subject_id', 'id');
    }

    public function classes()
    {
        return $this->belongsToMany(
            StudyClass::class,
            'class_exam',
            'exam_id',
            'class_id'
        );
    }

    public function questions()
    {
        return $this->hasMany(ExamQuestion::class, 'exam_id', 'id');
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id', 'id');
    }
}
