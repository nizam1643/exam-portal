<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\StudySubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\ExamRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ExamController extends Controller
{
    use AuthorizesRequests;

    protected ExamRepositoryInterface $exams;

    public function __construct(ExamRepositoryInterface $exams)
    {
        $this->exams = $exams;
    }

    /**
     * Display a listing of exams for a subject.
     */
    public function index(StudySubject $subject): View
    {
        $this->authorize('viewAny', Exam::class);

        $exams = $this->exams->getBySubject($subject);

        return view('exams.index', compact('subject', 'exams'));
    }

    /**
     * Show the form for creating a new exam.
     */
    public function create(StudySubject $subject): View
    {
        $this->authorize('create', Exam::class);

        return view('exams.create', compact('subject'));
    }

    /**
     * Store a newly created exam in storage.
     */
    public function store(Request $request, StudySubject $subject): RedirectResponse
    {
        $this->authorize('create', Exam::class);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'code'           => 'required|string|max:50|unique:exams,code',
            'description'    => 'nullable|string',
            'time_limit'     => 'required|integer|min:1',
            'start_at'       => 'required|date',
            'end_at'         => 'required|date|after:start_at',
            'is_synchronous' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $this->exams->createForSubject($subject, $validated);

            DB::commit();
            return redirect()->route('exams.index', $subject->id)
                ->with('success', 'Exam created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Failed to create exam: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified exam.
     */
    public function show(StudySubject $subject, Exam $exam): View
    {
        $this->authorize('view', $exam);

        return view('exams.show', compact('subject', 'exam'));
    }

    /**
     * Show the form for editing the specified exam.
     */
    public function edit(StudySubject $subject, Exam $exam): View
    {
        $this->authorize('update', $exam);

        return view('exams.edit', compact('subject', 'exam'));
    }

    /**
     * Update the specified exam in storage.
     */
    public function update(Request $request, StudySubject $subject, Exam $exam): RedirectResponse
    {
        $this->authorize('update', $exam);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'code'           => 'required|string|max:50|unique:exams,code,' . $exam->id,
            'description'    => 'nullable|string',
            'time_limit'     => 'required|integer|min:1',
            'start_at'       => 'required|date',
            'end_at'         => 'required|date|after:start_at',
            'is_synchronous' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $this->exams->update($exam, $validated);

            DB::commit();
            return redirect()->route('exams.index', $subject->id)
                ->with('success', 'Exam updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Failed to update exam: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified exam from storage.
     */
    public function destroy(StudySubject $subject, Exam $exam): RedirectResponse
    {
        $this->authorize('delete', $exam);

        DB::beginTransaction();
        try {
            $this->exams->delete($exam);

            DB::commit();
            return redirect()->route('exams.index', $subject->id)
                ->with('success', 'Exam deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to delete exam: ' . $e->getMessage());
        }
    }
}
