<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExamAnswer extends Model
{
    use HasUuids;

    protected $table = 'exam_answers';

    protected $fillable = [
        'attempt_id',
        'question_id',
        'answer',
        'is_correct',
        'marks_awarded',
    ];

    protected $casts = [
        'answer' => 'array',
        'is_correct' => 'boolean',
        'marks_awarded' => 'decimal:2',
    ];

    public function attempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id', 'id');
    }

    public function question()
    {
        return $this->belongsTo(ExamQuestion::class, 'question_id', 'id');
    }
}
