<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudyClassController;
use App\Http\Controllers\StudySubjectController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamQuestionController;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\StudentExamTakeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::resource('classes', StudyClassController::class);

Route::middleware(['auth'])->group(function () {

    Route::prefix('classes/{class}')->group(function () {
        Route::get('subjects/create', [StudySubjectController::class, 'create'])->name('subjects.create');
        Route::post('subjects', [StudySubjectController::class, 'store'])->name('subjects.store');
        Route::get('subjects/{subject}/edit', [StudySubjectController::class, 'edit'])->name('subjects.edit');
        Route::put('subjects/{subject}', [StudySubjectController::class, 'update'])->name('subjects.update');
        Route::delete('subjects/{subject}', [StudySubjectController::class, 'destroy'])->name('subjects.destroy');

        Route::get('students', [StudyClassController::class, 'manageStudents'])->name('classes.students');
        Route::post('students', [StudyClassController::class, 'assignStudent'])->name('classes.assign-student');
        Route::delete('students/{student}', [StudyClassController::class, 'unassignStudent'])->name('classes.unassign-student');

        Route::get('/subjects', [StudyClassController::class, 'manageSubjects'])->name('classes.subjects');
        Route::post('/subjects/assign-subject', [StudyClassController::class, 'assignSubject'])->name('classes.assign-subject');
        Route::delete('/subjects/{subject}/unassign-subject', [StudyClassController::class, 'unassignSubject'])->name('classes.unassign-subject');
    });

    Route::prefix('subjects/{subject}')->group(function () {
        Route::get('exams', [ExamController::class, 'index'])->name('exams.index');
        Route::get('exams/create', [ExamController::class, 'create'])->name('exams.create');
        Route::post('exams', [ExamController::class, 'store'])->name('exams.store');
        Route::get('exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
        Route::get('exams/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
        Route::put('exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
        Route::delete('exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
    });

    Route::prefix('exams/{exam}')->group(function () {
        Route::get('questions', [ExamQuestionController::class, 'index'])->name('exam-questions.index');
        Route::get('questions/list', [ExamQuestionController::class, 'list'])->name('exam-questions.list');
        Route::post('questions', [ExamQuestionController::class, 'store'])->name('exam-questions.store');
        Route::put('questions/{question}', [ExamQuestionController::class, 'update'])->name('exam-questions.update');
        Route::delete('questions/{question}', [ExamQuestionController::class, 'destroy'])->name('exam-questions.destroy');
    });

    Route::get('/student/exams', [StudentExamController::class, 'index'])->name('student.exams.index');

    Route::get('/student/exams/{exam}/take', [StudentExamTakeController::class, 'start'])->name('student.exams.take');
    Route::post('/student/exams/{exam}/autosave', [StudentExamTakeController::class, 'autosave'])->name('student.exams.autosave');
    Route::post('/student/exams/{exam}/submit', [StudentExamTakeController::class, 'submit'])->name('student.exams.submit');
});
