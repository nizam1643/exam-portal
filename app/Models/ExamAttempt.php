<?php

namespace App\Models;

use App\Enums\ExamAttemptStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExamAttempt extends Model
{
    use HasUuids;

    protected $table = 'exam_attempts';

    protected $fillable = [
        'exam_id',
        'student_id',
        'started_at',
        'ended_at',
        'score',
        'status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'score' => 'decimal:2',
        'status' => ExamAttemptStatus::class,
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'id');
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id', 'id');
    }
}
