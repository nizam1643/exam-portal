<?php

namespace App\Http\Controllers;

use App\Models\StudyClass;
use App\Models\StudySubject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\StudySubjectRepositoryInterface;

class StudySubjectController extends Controller
{
    use AuthorizesRequests;

    protected StudySubjectRepositoryInterface $subjects;

    public function __construct(StudySubjectRepositoryInterface $subjects)
    {
        $this->subjects = $subjects;
    }

    /**
     * Show form to create subject for a class.
     */
    public function create(StudyClass $class): View
    {
        $this->authorize('create', StudySubject::class);

        $lecturers = User::role('lecturer')->get();

        return view('subjects.create', compact('class', 'lecturers'));
    }

    /**
     * Store new subject and assign it to class.
     */
    public function store(Request $request, StudyClass $class): RedirectResponse
    {
        $this->authorize('create', StudySubject::class);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:study_subjects,code'],
            'description' => ['nullable', 'string'],
            'lecturer_id' => ['required', 'uuid', 'exists:users,id'],
        ]);

        DB::beginTransaction();

        try {
            $this->subjects->createForClass($class, $validated);

            DB::commit();

            return redirect()
                ->route('classes.show', $class->id)
                ->with('success', 'Subject added to class successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with(['error' => 'Failed to create subject: ' . $e->getMessage()]);
        }
    }

    /**
     * Show form to edit subject.
     */
    public function edit(StudyClass $class, StudySubject $subject): View
    {
        $this->authorize('update', $subject);

        $lecturers = User::role('lecturer')->get();

        return view('subjects.edit', compact('class', 'subject', 'lecturers'));
    }

    /**
     * Update subject.
     */
    public function update(Request $request, StudyClass $class, StudySubject $subject): RedirectResponse
    {
        $this->authorize('update', $subject);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:study_subjects,code,' . $subject->id],
            'description' => ['nullable', 'string'],
            'lecturer_id' => ['required', 'uuid', 'exists:users,id'],
        ]);

        DB::beginTransaction();

        try {
            $this->subjects->update($subject, $validated);

            DB::commit();

            return redirect()
                ->route('classes.show', $class->id)
                ->with('success', 'Subject updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with(['error' => 'Failed to update subject: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete subject from class.
     */
    public function destroy(StudyClass $class, StudySubject $subject): RedirectResponse
    {
        $this->authorize('delete', $subject);

        DB::beginTransaction();

        try {
            $this->subjects->deleteFromClass($class, $subject);

            DB::commit();

            return redirect()
                ->route('classes.show', $class->id)
                ->with('success', 'Subject removed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with(['error' => 'Failed to delete subject: ' . $e->getMessage()]);
        }
    }
}
