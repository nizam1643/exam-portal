<?php

namespace App\Repositories\Eloquent;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use App\Enums\ExamAttemptStatus;
use App\Repositories\Contracts\ExamAttemptRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ExamAttemptRepository implements ExamAttemptRepositoryInterface
{
    public function findOrCreateAttempt(Exam $exam, string $studentId): ExamAttempt
    {
        return ExamAttempt::firstOrCreate(
            [
                'exam_id'    => $exam->id,
                'student_id' => $studentId,
            ],
            [
                'started_at' => now(),
                'status'     => ExamAttemptStatus::IN_PROGRESS,
            ]
        );
    }

    public function autosaveAnswers(ExamAttempt $attempt, Exam $exam, array $input): void
    {
        foreach ($exam->questions as $q) {
            $answer = $input["question_{$q->id}"] ?? [];
            if (! is_array($answer)) {
                $answer = [$answer];
            }

            ExamAnswer::updateOrCreate(
                [
                    'attempt_id'  => $attempt->id,
                    'question_id' => $q->id,
                ],
                [
                    'answer'        => $answer,
                    'is_correct'    => false,
                    'marks_awarded' => 0,
                ]
            );
        }
    }

    public function submitAttempt(ExamAttempt $attempt, Exam $exam): void
    {
        DB::transaction(function () use ($attempt, $exam) {
            $score = 0;

            foreach ($exam->questions as $q) {
                $ans = $attempt->answers()->where('question_id', $q->id)->first();

                $isCorrect = false;
                $marksAwarded = 0;

                if ($q->type->value !== 'open' && $ans) {
                    $correct = array_map('strval', $q->correct_answer ?? []);
                    $given   = array_map('strval', $ans->answer ?? []);
                    sort($correct);
                    sort($given);
                    $isCorrect = $correct == $given;
                    $marksAwarded = $isCorrect ? $q->marks : 0;

                    $ans->update([
                        'is_correct'    => $isCorrect,
                        'marks_awarded' => $marksAwarded,
                    ]);
                }

                if ($isCorrect) {
                    $score += $q->marks;
                }
            }

            $attempt->update([
                'ended_at' => now(),
                'score'    => $score,
                'status'   => ExamAttemptStatus::SUBMITTED,
            ]);
        });
    }
}
