<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Contracts\StudentExamRepositoryInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;

class StudentExamController extends Controller
{
    use AuthorizesRequests;

    protected StudentExamRepositoryInterface $exams;

    public function __construct(StudentExamRepositoryInterface $exams)
    {
        $this->exams = $exams;
    }

    /**
     * Display a listing of exams available for the student.
     */
    public function index(Request $request): View
    {
        $classes = $this->exams->getExamsForStudent($request->user());

        return view('student.exams.index', compact('classes'));
    }
}
