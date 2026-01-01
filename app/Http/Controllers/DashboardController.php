<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('dashboard.admin', [
            'totalCourses' => Course::count(),
            'totalModules' => Module::count(),
            'totalTutors'  => User::where('role', 'tutor')->count(),
            'totalStudents' => User::where('role', 'student')->count(),
        ]);
    }
    public function tutor()
    {
        $tutorId = auth()->id();

        $modules = Module::whereHas('course', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })->count();

        $quizzes = Quiz::whereHas('module.course', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })->count();

        $students = User::where('role', 'student')->whereHas('courses', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })->count();

        $chartLabels = ['Modules', 'Quizzes', 'Students'];
        $chartData   = [$modules, $quizzes, $students];

        return view('dashboard.tutor', compact(
            'modules',
            'quizzes',
            'students',
            'chartLabels',
            'chartData'
        ));
    }

    public function student()
    {
        $user = Auth::user();
        $studentId = $user->id;

        // Ambil semua kursus yang diikuti mahasiswa beserta modul dan kuis
        $courses = $user->courses()->with('modules.quizzes')->get();
        $totalCourses = $courses->count();

        // Semua modul dari kursus yang diikuti
        $modules = $courses->flatMap(fn($course) => $course->modules);
        $totalModules = $modules->count();

        // Modul yang sudah diselesaikan mahasiswa (is_completed = true)
        $completedModules = \DB::table('module_user')
            ->where('user_id', $studentId)
            ->where('is_completed', true)
            ->whereIn('module_id', $modules->pluck('id'))
            ->count();

        $progressModules = $totalModules > 0 ? ($completedModules / $totalModules) * 100 : 0;

        // Semua kuis dari modul
        $quizzes = $modules->flatMap(fn($module) => $module->quizzes);
        $totalQuizzesAvailable = $quizzes->count();

        // Ambil jumlah kuis yang dikerjakan mahasiswa, cukup 1 kuis dihitung 1 kali dengan skor terbaik
        $completedQuizzes = QuizAttempt::where('user_id', $studentId)
            ->whereIn('quiz_id', $quizzes->pluck('id'))
            ->groupBy('quiz_id')           // grup berdasarkan kuis
            ->selectRaw('quiz_id, MAX(score) as best_score') // ambil skor terbaik
            ->get()
            ->count(); // hitung jumlah kuis yang sudah dikerjakan setidaknya sekali

        $progressQuizzes = $totalQuizzesAvailable > 0 ? ($completedQuizzes / $totalQuizzesAvailable) * 100 : 0;

        // Progress rata-rata
        $progressAvg = round(($progressModules + $progressQuizzes) / 2, 0);

        return view('dashboard.student', [
            'totalCourses'          => $totalCourses,
            'totalModules'          => $totalModules,
            'completedModules'      => $completedModules,
            'progressModules'       => round($progressModules, 0),
            'totalQuizzesAvailable' => $totalQuizzesAvailable,
            'completedQuizzes'      => $completedQuizzes,
            'progressQuizzes'       => round($progressQuizzes, 0),
            'progressAvg'           => $progressAvg
        ]);
    }




}
