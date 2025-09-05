<?php

namespace App\Http\Controllers;

use App\Enums\ExamAttemptStatus;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use App\Repositories\Contracts\ExamAttemptRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class StudentExamTakeController extends Controller
{
    use AuthorizesRequests;

    protected ExamAttemptRepositoryInterface $attempts;

    public function __construct(ExamAttemptRepositoryInterface $attempts)
    {
        $this->attempts = $attempts;
    }

    /**
     * Start the exam for a student.
     */
    public function start($examId, Request $request): View|RedirectResponse
    {
        $exam = Exam::with('questions')->findOrFail($examId);

        $this->authorize('take', [\App\Models\ExamAttempt::class, $exam]);

        if ($exam->start_at && now()->lt($exam->start_at)) {
            return redirect()->route('student.exams.index')
                ->with('error', 'This exam has not started yet.');
        }

        if ($exam->end_at && now()->gt($exam->end_at)) {
            return redirect()->route('student.exams.index')
                ->with('error', 'This exam has already ended.');
        }

        $attempt = $this->attempts->findOrCreateAttempt($exam, $request->user()->id);

        $examLimitSeconds = $exam->time_limit * 60;
        $attemptEnd = $attempt->started_at->copy()->addSeconds($examLimitSeconds);
        $globalEnd  = $exam->end_at ?: $attemptEnd;
        $finalEnd   = $attemptEnd->lt($globalEnd) ? $attemptEnd : $globalEnd;

        $remaining = now()->diffInSeconds($finalEnd, false);

        if ($remaining <= 0) {
            $attempt->update([
                'status'   => 'timed_out',
                'ended_at' => now(),
            ]);

            return redirect()->route('student.exams.index')
                ->with('error', 'Exam time has expired.');
        }

        return view('student.exams.take', compact('exam', 'attempt', 'remaining'));
    }

    /**
     * Autosave answers for an exam attempt.
     */
    public function autosave($examId, Request $request): JsonResponse
    {
        $exam = Exam::with('questions')->findOrFail($examId);

        $this->authorize('autosave', [\App\Policies\ExamAttemptPolicy::class, $exam]);

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $request->user()->id)
            ->firstOrFail();

        $this->attempts->autosaveAnswers($attempt, $exam, $request->all());

        return response()->json(['status' => 'saved']);
    }

    /**
     * Submit the exam attempt.
     */
    public function submit($examId, Request $request): RedirectResponse
    {
        $exam = Exam::with('questions')->findOrFail($examId);

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $request->user()->id)
            ->firstOrFail();

        $examSeconds = $exam->time_limit * 60;
        $elapsed = $attempt->started_at->diffInSeconds(now());

        if ($elapsed > $examSeconds) {
            $attempt->update([
                'status'   => 'timed_out',
                'ended_at' => now(),
            ]);
            return redirect()->route('student.exams.index')
                ->with('error', 'Exam time has expired.');
        }

        if ($attempt->status !== ExamAttemptStatus::IN_PROGRESS) {
            return redirect()->route('student.exams.index')
                ->with('error', 'Exam already submitted or not in progress.');
        }

        $this->attempts->submitAttempt($attempt, $exam);

        return redirect()->route('student.exams.index')
            ->with('success', 'Exam submitted successfully.');
    }
}
