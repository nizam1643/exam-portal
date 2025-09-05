<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    use HasUuids;

    protected $table = 'exam_questions';

    protected $fillable = [
        'text',
        'type',
        'options',
        'correct_answer',
        'marks',
        'exam_id',
    ];

    protected $casts = [
        'type' => QuestionType::class,
        'options' => 'array',
        'correct_answer' => 'array',
        'marks' => 'decimal:2',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'question_id', 'id');
    }
}
