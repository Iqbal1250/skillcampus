<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StudentQuizController extends Controller
{

    public function index()
    {
        $quizzes = Quiz::with(['module'])
            ->whereHas('module.course.users', function ($q) {
                $q->where('users.id', auth()->id());
            })
            ->orderBy('module_id') // urut berdasarkan modul
            ->orderBy('created_at')
            ->get();

        return view('student.quizzes.index', compact('quizzes'));
    }

    public function show(Module $module)
    {
        abort_unless(
            $module->course->users->contains(auth()->id()),
            403
        );

        $quizzes = $module->quizzes()
            ->with('questions')
            ->latest()
            ->get();

        return view('student.quizzes.show', compact('module', 'quizzes'));
    }

    public function answer(Module $module)
    {
        abort_unless(
            $module->course->users->contains(auth()->id()),
            403
        );

        $quizzes = $module->quizzes()
            ->with('options')
            ->get();

        return view('student.quizzes.answer', compact('module', 'quizzes'));
    }

    public function submit(Request $request, Module $module)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'answers' => 'required|array'
        ]);

        $answers = $request->answers;

        // Ambil quiz + soal
        $quiz = Quiz::with('questions')
            ->where('id', $request->quiz_id)
            ->where('module_id', $module->id)
            ->firstOrFail();

        $correct = 0;
        $total = $quiz->questions->count();

        foreach ($quiz->questions as $question) {
            if (
                isset($answers[$question->id]) &&
                $answers[$question->id] === $question->correct_answer
            ) {
                $correct++;
            }
        }

        $score = $total > 0 ? round(($correct / $total) * 100) : 0;

        // SIMPAN ATTEMPT
        QuizAttempt::create([
            'quiz_id'      => $quiz->id,
            'user_id'      => Auth::id(),
            'score'        => $score,
            'time_spent'   => $request->input('time_spent', null),
            'attempt_date' => now(),
        ]);

        return redirect()
            ->route('student.modules.quizzes.result', [$module->id, $quiz->id])
            ->with('success', "Quiz selesai. Skor Anda: {$score}");
    }

    public function result(Module $module, Quiz $quiz)
    {
        // attempt terakhir
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', auth()->id())
            ->latest()
            ->firstOrFail();

        // semua attempt user (riwayat)
        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', auth()->id())
            ->orderBy('attempt_date', 'desc')
            ->get();

        $passMark = 70; // bisa Anda pindahkan ke config / db

        return view('student.quizzes.result', compact(
            'module',
            'quiz',
            'attempt',
            'attempts',
            'passMark'
        ));
    }

}
