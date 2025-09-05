<?php

namespace App\Http\Controllers;

use App\Models\StudyClass;
use App\Models\StudySubject;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Repositories\Contracts\StudyClassRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudyClassController extends Controller
{
    use AuthorizesRequests;

    protected StudyClassRepositoryInterface $classes;

    public function __construct(StudyClassRepositoryInterface $classes)
    {
        $this->classes = $classes;
    }

    /**
     * Display a listing of the study classes for the authenticated lecturer.
     */
    public function index(): View
    {
        $this->authorize('viewAny', StudyClass::class);

        $classes = $this->classes->getAllForLecturer(Auth::id());

        $totalClasses   = $classes->count();
        $totalSubjects  = StudySubject::count();
        $totalStudents  = User::role('student')->count();
        $totalLecturers = User::role('lecturer')->count();

        return view('classes.index', compact(
            'classes',
            'totalClasses',
            'totalSubjects',
            'totalStudents',
            'totalLecturers'
        ));
    }

    /**
     * Display the specified study class.
     */
    public function show(string $id): View
    {
        $class = $this->classes->findById($id);

        $this->authorize('view', $class);

        return view('classes.show', compact('class'));
    }

    /**
     * Show the form for creating a new study class.
     */
    public function create(): View
    {
        $this->authorize('create', StudyClass::class);

        return view('classes.create');
    }

    /**
     * Store a newly created study class in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', StudyClass::class);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:study_classes,code'],
            'description' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();
        try {
            $class = $this->classes->create($validated);

            DB::commit();

            return redirect()
                ->route('classes.show', $class)
                ->with('success', 'Class created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create class: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified study class.
     */
    public function edit(StudyClass $class): View
    {
        $this->authorize('update', $class);

        return view('classes.edit', compact('class'));
    }

    /**
     * Update the specified study class in storage.
     */
    public function update(Request $request, StudyClass $class): RedirectResponse
    {
        $this->authorize('update', $class);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:study_classes,code,' . $class->id],
            'description' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();
        try {
            $this->classes->update($class, $validated);

            DB::commit();

            return redirect()
                ->route('classes.show', $class)
                ->with('success', 'Class updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update class: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified study class from storage.
     */
    public function destroy(StudyClass $class): RedirectResponse
    {
        $this->authorize('delete', $class);

        DB::beginTransaction();
        try {
            $this->classes->delete($class);

            DB::commit();

            return redirect()
                ->route('classes.index')
                ->with('success', 'Class deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Failed to delete class: ' . $e->getMessage());
        }
    }

    /**
     * Display and manage students assigned to a study class.
     */
    public function manageStudents(StudyClass $class): View
    {
        $this->authorize('manage', $class);

        $class->load('students');
        $allStudents = User::role('student')->get();

        return view('classes.students', compact('class', 'allStudents'));
    }

    /**
     * Assign a student to a study class.
     */
    public function assignStudent(Request $request, StudyClass $class): RedirectResponse
    {
        $this->authorize('manage', $class);

        $validated = $request->validate([
            'student_id' => ['required', 'uuid', 'exists:users,id'],
        ]);

        DB::beginTransaction();
        try {
            $this->classes->assignStudent($class, $validated['student_id']);

            DB::commit();

            return redirect()
                ->route('classes.students', $class)
                ->with('success', 'Student assigned successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Failed to assign student: ' . $e->getMessage());
        }
    }

    /**
     * Unassign a student from a study class.
     */
    public function unassignStudent(StudyClass $class, User $student): RedirectResponse
    {
        $this->authorize('manage', $class);

        DB::beginTransaction();
        try {
            $this->classes->unassignStudent($class, $student->id);

            DB::commit();

            return redirect()
                ->route('classes.students', $class)
                ->with('success', 'Student removed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Failed to remove student: ' . $e->getMessage());
        }
    }

    /**
     * Display and manage subjects assigned to a study class.
     */
    public function manageSubjects(StudyClass $class): View
    {
        $this->authorize('manage', $class);

        $class->load('subjects');
        $allSubjects = StudySubject::with('lecturer')->get();

        return view('classes.subjects', compact('class', 'allSubjects'));
    }

    /**
     * Assign a subject to a study class.
     */
    public function assignSubject(Request $request, StudyClass $class): RedirectResponse
    {
        $this->authorize('manage', $class);

        $validated = $request->validate([
            'subject_id' => ['required', 'uuid', 'exists:study_subjects,id'],
        ]);

        DB::beginTransaction();
        try {
            $this->classes->assignSubject($class, $validated['subject_id']);

            DB::commit();

            return redirect()
                ->route('classes.subjects', $class)
                ->with('success', 'Subject assigned successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Failed to assign subject: ' . $e->getMessage());
        }
    }

    /**
     * Unassign a subject from a study class.
     */
    public function unassignSubject(StudyClass $class, StudySubject $subject): RedirectResponse
    {
        $this->authorize('manage', $class);

        DB::beginTransaction();
        try {
            $this->classes->unassignSubject($class, $subject->id);

            DB::commit();

            return redirect()
                ->route('classes.subjects', $class)
                ->with('success', 'Subject unassigned successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Failed to unassign subject: ' . $e->getMessage());
        }
    }
}
