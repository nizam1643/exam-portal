# Laravel Exam Portal

A comprehensive web application built with Laravel 11 for managing and conducting online exams. It supports different user roles (Lecturer, Student), various question types, and provides features for class and subject management.

## Core Features

1.  **Roles & Access Control:**
    *   Implemented using the Spatie Laravel Permission package.
    *   Two primary roles: `Lecturer` and `Student`.
    *   Access control is enforced primarily through **Policy classes** (e.g., `ExamPolicy`, `StudentExamPolicy`, `StudyClassPolicy`, `StudySubjectPolicy`) and **middleware** (e.g., `auth`, `verified`, and potentially custom role-based middleware on routes).
    *   Permissions are granularly assigned to roles in `database/seeders/RolePermissionSeeder.php`.

2.  **Authentication:**
    *   Leverages **Laravel Breeze** for user authentication, including login, registration, password reset, email verification, and password confirmation.
    *   Standard Laravel `web` guard and `users` provider are used, pointing to the `App\Models\User` model.

3.  **Exam Creation:**
    *   Handled by `ExamController` and `ExamQuestionController`.
    *   `Exam` and `ExamQuestion` models manage exam data and questions.
    *   The `ExamRepository` handles data persistence for exams.
    *   Authorization is managed by `ExamPolicy` and `ExamQuestionPolicy`.
    *   Question types are defined by the `App\Enums\QuestionType` enum, supporting:
        *   `MCQ_SINGLE`: Multiple Choice Question (single correct answer)
        *   `MCQ_MULTI`: Multiple Choice Question (multiple correct answers)
        *   `OPEN_TEXT`: Open-ended text answer

4.  **Class Management:**
    *   CRUD operations for `StudyClass` are managed by `StudyClassController`.
    *   The **Repository + Interface + Policy pattern** is used:
        *   `app/Repositories/Contracts/StudyClassRepositoryInterface.php` defines the contract.
        *   `app/Repositories/Eloquent/StudyClassRepository.php` provides the Eloquent implementation.
        *   `app/Policies/StudyClassPolicy.php` handles authorization.

5.  **Subject Management:**
    *   CRUD operations for `StudySubject` are managed by `StudySubjectController`.
    *   The **Repository + Interface + Policy pattern** is also applied here, similar to Class Management.
    *   Relationships:
        *   `StudySubject` has a many-to-many relationship with `StudyClass` (via `class_subject` pivot table).
        *   Lecturers are likely associated with subjects or classes through their roles and potentially direct relationships in the database (e.g., a lecturer teaching a specific class/subject).

6.  **Access Control Logic (Student Exam Access):**
    *   Students are limited to exams for their registered classes.
    *   This logic is primarily enforced by `StudentExamPolicy.php`, which likely checks the student's associated classes against the exam's associated classes.
    *   The `StudentExamController` orchestrates the student's interaction with exams, fetching only relevant exams.
    *   `ExamAttemptRepository` might also play a role in filtering exams based on student enrollment.

7.  **Time Limit Functionality:**
    *   Exams have a `duration` field in the `Exam` model.
    *   While explicit frontend "timer" or "countdown" JavaScript was not found in a direct search, the time limit is likely managed on the backend by comparing the `ExamAttempt` start time with the `Exam` duration, and potentially enforced via a combination of backend logic in `StudentExamController` and frontend JavaScript (possibly using different naming conventions or a more complex component).

8.  **Additional Features:**
    *   **Dashboard:** A `DashboardController` provides a central overview, likely tailored to the user's role.
    *   **User Profile Management:** Standard Breeze profile management is available.
    *   **Database Seeding:** Comprehensive seeders (`RolePermissionSeeder`, `ClassSeeder`, `SubjectSeeder`, `UserSeeder`) for quick setup and testing. The `UserSeeder.php` creates 3 lecturer accounts and 10 student accounts.

## Installation & Setup Instructions

1.  **Clone the repository:**
    ```bash
    git clone <repository_url>
    cd exam-portal
    ```
2.  **Install PHP dependencies:**
    ```bash
    composer install
    ```
3.  **Install Node.js dependencies:**
    ```bash
    npm install
    ```
4.  **Create `.env` file:**
    ```bash
    cp .env.example .env
    ```
5.  **Generate application key:**
    ```bash
    php artisan key:generate
    ```
6.  **Configure database:**
    *   Edit `.env` file with your database credentials (e.g., `DB_CONNECTION=sqlite`, `DB_DATABASE=/path/to/database.sqlite`).
7.  **Run migrations and seeders:**
    ```bash
    php artisan migrate --seed
    ```
    *   This will create tables and populate initial data, including roles, permissions, and default users.

8.  **Build frontend assets:**
    ```bash
    npm run dev # For development
    # or
    npm run build # For production
    ```
9.  **Start the development server:**
    ```bash
    php artisan serve
    ```
    *   The application will be accessible at `http://127.0.0.1:8000` (or similar).

## Demo Login Credentials

After running the seeders, you can log in with the following demo accounts:

| Role      | Email                      | Password   |
| :-------- | :------------------------- | :--------- |
| Lecturer  | `lecturer1@example.com`    | `password` |
| Lecturer  | `lecturer2@example.com`    | `password` |
| Lecturer  | `lecturer3@example.com`    | `password` |
| Student   | `student1@example.com`     | `password` |
| Student   | `student2@example.com`     | `password` |
| Student   | `student3@example.com`     | `password` |
| Student   | `student4@example.com`     | `password` |
| Student   | `student5@example.com`     | `password` |
| Student   | `student6@example.com`     | `password` |
| Student   | `student7@example.com`     | `password` |
| Student   | `student8@example.com`     | `password` |
| Student   | `student9@example.com`     | `password` |
| Student   | `student10@example.com`    | `password` |

## Project Structure

*   `app/Http/Controllers`: Handles incoming requests and returns responses.
*   `app/Models`: Eloquent models representing database tables.
*   `app/Enums`: PHP Enums for defining fixed sets of constants (e.g., `QuestionType`).
*   `app/Policies`: Defines authorization logic for models and actions.
*   `app/Repositories/Contracts`: Interfaces defining repository contracts.
*   `app/Repositories/Eloquent`: Eloquent implementations of repository contracts.
*   `database/migrations`: Database schema definitions.
*   `database/seeders`: Populates the database with initial data.
*   `routes`: Defines web and API routes.
*   `resources/views`: Blade templates for the frontend.
*   `resources/js`: JavaScript assets (likely Vue/React components or plain JS).
*   `resources/css`: CSS assets (likely Tailwind CSS).

## Development Notes

*   **Coding Standard:** The project adheres to Laravel's conventions and utilizes the **Interface + Repository pattern** for data abstraction and the **Policy pattern** for robust authorization.
*   **Testing:** PHPUnit is configured for backend testing (see `phpunit.xml` and `tests/` directory).
*   **Role and Permission Management:** Roles (`Lecturer`, `Student`) and their associated permissions are managed via the Spatie Laravel Permission package. New roles/permissions should be defined in `database/seeders/RolePermissionSeeder.php` and assigned as needed.
*   **Frontend:** The frontend uses Vite for asset compilation and likely a JavaScript framework (e.g., Vue.js or React.js) or plain JavaScript with Blade templates.
