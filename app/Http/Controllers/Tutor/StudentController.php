<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use App\Models\QuizResult;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;




class StudentController extends Controller
{

    public function index()
    {
        // Ambil semua course tutor ini
        $courses = Course::whereHas('users', function($q){
            $q->where('users.id', Auth::id()); // <-- pastikan prefix users.id
        })->with(['users' => function($q){
            $q->where('role', 'student'); // jika masih pakai role di pivot
        }])->get();

        // Ambil semua student dari course-course tersebut
        $students = collect();
        foreach($courses as $course){
            $students = $students->merge($course->users);
        }
        $students = $students->unique('id'); // agar tidak ada duplikat

        return view('tutor.students.index', compact('students'));
    }
 
    public function explore()
    {
        $courses = Course::with('tutor')
            ->get();

        return view('student.explore', compact('courses'));
    }

    public function showCourse(Course $course)
    {
        $course->load(['modules']);
        return view('student.courses.show', compact('course'));
    }

    public function enroll(Course $course)
    {
        $user = auth()->user();

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('info', 'Anda sudah mengikuti kursus ini');
        }

        $user->courses()->attach($course->id);

        return redirect()->back()->with('success', 'Berhasil mengikuti kursus');
    }

    public function cancel(Course $course)
    {
        $user = auth()->user();

        // Lepaskan relasi mahasiswa dengan kursus
        $user->courses()->detach($course->id);

        return redirect()->route('student.courses.my')
        ->with('success', 'Kursus berhasil dibatalkan.');
    }

    public function myCourses()
    {
        $courses = auth()->user()
            ->courses() // relasi many-to-many
            ->with('tutor')
            ->get();

        return view('student.courses', compact('courses'));
    }

    public function modules(Course $course)
    {
        $course->load('modules');

        return view('student.course-modules', compact('course'));
    }
    
    public function modulesIndex()
    {
        $modules = auth()->user()
            ->courses()
            ->with('modules.course')
            ->get()
            ->pluck('modules')
            ->flatten();

        return view('student.modules', compact('modules'));
    }

    public function learn(Module $module)
    {
         // Pastikan pivot is_completed di-load
        $module->load(['users' => function($q) {
            $q->where('user_id', auth()->id());
        }]);
        return view('student.module-learn', compact('module'));
    }

    public function quizzesIndex()
    {
        $quizzes = Quiz::with('module.course')
            ->whereHas('module.course.users', function ($q) {
                $q->where('users.id', auth()->id());
            })
            ->latest()
            ->get();

        return view('student.quizzes.index', compact('quizzes'));
    }

    public function showQuizzes(Module $module)
    {
        // Proteksi: pastikan student punya course ini
        abort_unless(
            $module->course->users->contains(auth()->id()),
            403
        );

        $quizzes = $module->quizzes()
            ->with('options')
            ->latest()
            ->get();

        return view('student.quizzes.show', compact('module', 'quizzes'));
    }

    public function showStudent(User $student)
    {
        // ===============================
        // 1. Quiz + Score per siswa
        // ===============================
        $quizResults = QuizResult::with(['quiz.module'])
            ->where('user_id', $student->id)
            ->whereHas('quiz.module.course', function ($q) {
                $q->where('tutor_id', auth()->id());
            })
            ->get()
            ->map(function ($result) {
                return [
                    'quiz_title'   => $result->quiz->title,
                    'module_title'=> $result->quiz->module->title,
                    'score'        => $result->score,
                ];
            });

        // ===============================
        // 2. Progress per Module (BERBASIS QUIZ)
        // ===============================
        $moduleProgress = Module::whereHas('course', function ($q) {
                $q->where('tutor_id', auth()->id());
            })
            ->withCount('quizzes')
            ->withCount([
                'quizzes as completed_quizzes' => function ($q) use ($student) {
                    $q->whereHas('quizResults', function ($qq) use ($student) {
                        $qq->where('user_id', $student->id);
                    });
                }
            ])
            ->get()
            ->map(function ($module) {
                $percentage = $module->quizzes_count > 0
                    ? round(($module->completed_quizzes / $module->quizzes_count) * 100)
                    : 0;

                return [
                    'module_title' => $module->title,
                    'completed'    => $percentage, // persen
                    'total_quiz'   => $module->quizzes_count,
                    'done_quiz'    => $module->completed_quizzes,
                ];
            });

        // ===============================
        // 3. Ringkasan Statistik
        // ===============================
        $totalModules = $moduleProgress->count();

        $completedModules = $moduleProgress->where(
            fn ($m) => $m['completed'] === 100
        )->count();

        $averageScore = round($quizResults->avg('score'), 2);

        return view('tutor.students.show', compact(
            'student',
            'quizResults',
            'moduleProgress',
            'totalModules',
            'completedModules',
            'averageScore'
        ));
    }

    public function progress()
    {
        $user = auth()->user();

        // Ambil SEMUA modul
        $modules = Module::with([
            'quizzes.attempts' => function ($q) use ($user) {
                $q->where('user_id', $user->id)
                ->orderBy('attempt_date', 'asc');
            },
            'users' => function ($q) use ($user) {
                $q->where('user_id', $user->id);
            }
        ])->get();

        // ================= RINGKASAN =================

        $totalModules = $modules->count();

        $completedModules = $modules->filter(function ($module) {
            return optional($module->users->first())->pivot?->is_completed;
        })->count();

        $totalQuizzes = $modules->sum(fn ($m) => $m->quizzes->count());

        $completedQuizzes = QuizAttempt::where('user_id', $user->id)
            ->distinct('quiz_id')
            ->count('quiz_id');

        $moduleProgressPercent = $totalModules > 0
            ? round(($completedModules / $totalModules) * 100)
            : 0;

        $quizProgressPercent = $totalQuizzes > 0
            ? round(($completedQuizzes / $totalQuizzes) * 100)
            : 0;

        return view('student.progress', compact(
            'modules',
            'totalModules',
            'completedModules',
            'totalQuizzes',
            'completedQuizzes',
            'moduleProgressPercent',
            'quizProgressPercent'
        ));
    }


    public function grades()
    {
        $modules = Module::with([
            'quizzes.attempts' => function ($q) {
                $q->where('user_id', auth()->id());
            }
        ])->get();

        return view('student.grades', compact('modules'));
    }



}
