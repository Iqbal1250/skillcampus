<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Student\StudentQuizController;
use App\Http\Controllers\Student\StudentModuleController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Tutor\ModuleController;
use App\Http\Controllers\Tutor\QuizController;
use App\Http\Controllers\Tutor\GradesController;
use App\Http\Controllers\Tutor\StudentController;
use App\Http\Controllers\Tutor\ExploreController;


// Forgot password
use App\Http\Controllers\Auth\ForgotPasswordController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PASSWORD RESET
|--------------------------------------------------------------------------
*/
Route::get('/lupa-kata-sandi', [ForgotPasswordController::class, 'showForgotPasswordForm'])
    ->name('password.request');
Route::post('/lupa-kata-sandi', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
    ->name('password.update');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');

    /*
    |----------------------------------------------------------
    | PROFILE
    |----------------------------------------------------------
    */
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/activity', [ProfileController::class, 'activity'])->name('profile.activity');
        Route::get('settings/language', [SettingsController::class, 'language'])->name('settings.language');
        Route::post('settings/language', [SettingsController::class, 'updateLanguage'])->name('settings.language.update');
        Route::delete('/account/delete', [AccountController::class, 'destroy'])->name('account.delete');
    });
    /*
    |----------------------------------------------------------
    | ADMIN ROUTES
    |----------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard.admin');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Courses
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::patch('/courses/{course}/status', [CourseController::class, 'updateStatus'])->name('courses.updateStatus');
    });

    /*
    |----------------------------------------------------------
    | TUTOR ROUTES
    |----------------------------------------------------------
    */
    Route::middleware(['auth','role:tutor'])
                ->prefix('tutor')
                ->name('tutor.')
                ->group(function ()
    {      
        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'tutor'])->name('dashboard');

        // Explorer (lihat semua modul & quiz)
        Route::get('explore', [ExploreController::class, 'index'])->name('explore');

        // Konten → Module
        Route::resource('modules', ModuleController::class);

        // Konten → Quiz (CRUD per module)
        Route::get(
            'modules/{module}/quizzes',
            [QuizController::class, 'index']
        )->name('modules.quizzes.index');

        Route::get(
            'modules/{module}/quizzes/create',
            [QuizController::class, 'create']
        )->name('modules.quizzes.create');

        Route::post(
            'modules/{module}/quizzes',
            [QuizController::class, 'store']
        )->name('modules.quizzes.store');

        Route::get(
            'modules/{module}/quizzes/{quiz}',
            [QuizController::class, 'show']
        )->name('modules.quizzes.show');

        Route::get(
            'modules/{module}/quizzes/{quiz}/edit',
            [QuizController::class, 'edit']
        )->name('modules.quizzes.edit');

        Route::put(
            'modules/{module}/quizzes/{quiz}',
            [QuizController::class, 'update']
        )->name('modules.quizzes.update');

        Route::delete(
            'modules/{module}/quizzes/{quiz}',
            [QuizController::class, 'destroy']
        )->name('modules.quizzes.destroy');

        // Penilaian
        Route::get('grades', [GradesController::class, 'index'])->name('grades.index');

        // Mahasiswa yang mengikuti course/module milik tutor
        Route::get(
            'students',
            [StudentController::class, 'index']
        )->name('students.index');

        Route::get(
            'students/{student}',
            [StudentController::class, 'showStudent']
        )->name('students.showStudent');

        Route::get(
            'students/{student}/progress',
            [StudentController::class, 'progress']
        )->name('students.progress');
    });

    /*
    |----------------------------------------------------------
    | STUDENT ROUTES
    |----------------------------------------------------------
    */
    Route::middleware(['auth', 'role:student'])
        ->prefix('student')
        ->name('student.')
        ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'student'])
            ->name('dashboard');

        Route::get('/explore', [StudentController::class, 'explore'])
            ->name('explore');

        Route::get('/courses', [StudentController::class, 'myCourses'])
            ->name('courses.my');

        Route::get('/courses/{course}', [StudentController::class, 'showCourse'])
            ->name('courses.show');

        Route::post('/courses/{course}/enroll', [StudentController::class, 'enroll'])
            ->name('courses.enroll');

        Route::post('/courses/{course}/cancel', [StudentController::class, 'cancel'])
            ->name('courses.cancel');

        Route::get('/courses/{course}/modules', [StudentController::class, 'modules'])
            ->name('courses.modules');

        Route::get('/modules', [StudentController::class, 'modulesIndex'])
            ->name('modules');

        Route::get('/modules/{module}/learn', [StudentController::class, 'learn'])
            ->name('modules.learn');
                   
        Route::post('/modules/{module}/start',[StudentModuleController::class, 'start'])
            ->name('modules.start');

        // ======================
        // QUIZ PER MODULE
        // ======================
        Route::get('/quizzes', [StudentQuizController::class, 'index'])
            ->name('quizzes');

        Route::get('/modules/{module}/quizzes', [StudentQuizController::class, 'show'])
            ->name('modules.quizzes');

        Route::get('/modules/{module}/quizzes/answer', [StudentQuizController::class, 'answer'])
            ->name('modules.quizzes.answer');

        Route::post('/modules/{module}/quizzes/submit', [StudentQuizController::class, 'submit'])
            ->name('modules.quizzes.submit');

        Route::get('student/modules/{module}/quizzes/{quiz}/result',[StudentQuizController::class, 'result']) 
            ->name('modules.quizzes.result');

        Route::get('/progress', [StudentController::class, 'progress'])
            ->name('progress');

        Route::get('/student/grades', [StudentController::class, 'grades'])
            ->name('grades');

        Route::get('/certificates', [CertificateController::class, 'certificates'])
            ->name('certificates');
        
        Route::get('/certificates/{quiz}', [CertificateController::class, 'show'])
            ->name('certificates.show');

        Route::get('/certificates/{quiz}/download', [CertificateController::class, 'download'])
            ->name('certificates.download');

        Route::get('/certificates/{quiz}/preview',[CertificateController::class, 'preview']) 
           ->name('certificates.preview');


    });

});
