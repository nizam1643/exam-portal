<?php

namespace App\Providers;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\StudyClass;
use App\Models\StudySubject;
use App\Policies\ExamAttemptPolicy;
use App\Policies\ExamPolicy;
use App\Policies\ExamQuestionPolicy;
use App\Policies\StudentExamPolicy;
use App\Policies\StudySubjectPolicy;
use App\Policies\StudyClassPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach (glob(app_path('Repositories/Contracts/*RepositoryInterface.php')) as $file) {
            $name = basename($file, 'RepositoryInterface.php');
            $interface = "App\\Repositories\\Contracts\\{$name}RepositoryInterface";
            $implementation = $name === 'ExamQuestion'
            ? "App\\Repositories\\Eloquent\\EloquentExamQuestionRepository"
            : "App\\Repositories\\Eloquent\\{$name}Repository";
            if (class_exists($implementation)) {
            $this->app->bind($interface, $implementation);
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(StudyClass::class, StudyClassPolicy::class);
        Gate::policy(StudySubject::class, StudySubjectPolicy::class);
        Gate::policy(Exam::class, ExamAttemptPolicy::class);
        Gate::policy(Exam::class, StudentExamPolicy::class);
        Gate::policy(Exam::class, ExamPolicy::class);
        Gate::policy(ExamQuestion::class, ExamQuestionPolicy::class);
    }
}
