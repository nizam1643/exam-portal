<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Repositories\Contracts\ExamQuestionRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ExamQuestionController extends Controller
{
    use AuthorizesRequests;
    
    protected ExamQuestionRepositoryInterface $questions;

    public function __construct(ExamQuestionRepositoryInterface $questions)
    {
        $this->questions = $questions;
    }

    /**
     * Display the exam questions management view.
     */
    public function index(Exam $exam): View
    {
        $this->authorize('manage', ExamQuestion::class);

        return view('exam-questions.index', compact('exam'));
    }

    /**
     * Return JSON list of questions for the exam.
     */
    public function list(Exam $exam): JsonResponse
    {
        $this->authorize('manage', ExamQuestion::class);

        $questions = $this->questions->allByExam($exam);
        return response()->json($questions);
    }

    /**
     * Store a newly created exam question.
     */
    public function store(Request $request, Exam $exam): JsonResponse
    {
        $this->authorize('manage', ExamQuestion::class);

        $validated = $request->validate([
            'text' => 'required|string',
            'type' => 'required|string|in:mcq_single,mcq_multi,open',
            'options' => 'nullable|array',
            'correct_answer' => 'nullable',
            'marks' => 'required|numeric|min:1',
        ]);

        $validated['correct_answer'] = $this->normalizeCorrectAnswer($request->input('correct_answer'));
        $validated['exam_id'] = $exam->id;

        $question = $this->questions->create($validated);

        return response()->json($question, 201);
    }

    /**
     * Update the specified exam question.
     */
    public function update(Request $request, Exam $exam, ExamQuestion $question): JsonResponse
    {
        $this->authorize('manage', ExamQuestion::class);

        $validated = $request->validate([
            'text' => 'required|string',
            'type' => 'required|string|in:mcq_single,mcq_multi,open',
            'options' => 'nullable|array',
            'correct_answer' => 'nullable',
            'marks' => 'required|numeric|min:1',
        ]);

        $validated['correct_answer'] = $this->normalizeCorrectAnswer($request->input('correct_answer'));

        $updated = $this->questions->update($question, $validated);

        return response()->json($updated);
    }

    /**
     * Remove the specified exam question.
     */
    public function destroy(Exam $exam, ExamQuestion $question): JsonResponse
    {
        $this->authorize('manage', ExamQuestion::class);

        $this->questions->delete($question);

        return response()->json(['success' => true]);
    }

    /**
     * Normalise correct_answer into an array.
     */
    private function normalizeCorrectAnswer($correct): array
    {
        if (is_null($correct)) {
            return [];
        }

        return is_array($correct) ? $correct : [$correct];
    }
}
