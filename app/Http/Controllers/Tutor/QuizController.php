<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Module;

class QuizController extends Controller
{
    public function index(Module $module)
    {
        // authorize tutor yang mengelola course
        abort_if(
            $module->course->tutor_id !== auth()->id(),
            403,
            'Unauthorized'
        );

        $quizzes = $module->quizzes;

        return view('tutor.modules.quizzes.index', compact('module', 'quizzes'));
    }



    public function create(Module $module)
    {
        $this->authorize('create', $module);
        return view('tutor.modules.quizzes.create', compact('module'));
    }

    public function store(Request $request, Module $module)
    {
        $this->authorize('create', $module);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $module->quizzes()->create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('tutor.modules.quizzes.index', $module)->with('success', 'Quiz berhasil dibuat.');
    }

    public function edit(Module $module, Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        return view('tutor.modules.quizzes.edit', compact('module', 'quiz'));
    }

    public function update(Request $request, Module $module, Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update($request->only(['title', 'description']));

        return redirect()->route('tutor.modules.quizzes.index', $module)->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Module $module, Quiz $quiz)
    {
        $this->authorize('delete', $quiz);
        $quiz->delete();
        return redirect()->route('tutor.modules.quizzes.index', $module)->with('success', 'Quiz berhasil dihapus.');
    }

    public function show(Module $module, Quiz $quiz)
    {
        if ($quiz->module_id !== $module->id) {
            abort(404);
        }

        $quiz->load('questions');

        return view('tutor.modules.quizzes.show', compact('module', 'quiz'));
    }

    public function submit(Request $request, Module $module, Quiz $quiz)
    {
        // Logic to handle quiz submission by students
        $score = 0;
        foreach ($quiz->questions as $question) {
            $userAnswer = $request->input("answers.{$question->id}");
            if ($userAnswer === $question->correct_option) {
                $score++;
            }
        }

        return view('tutor.modules.quizzes.submit', [
            'quiz'   => $quiz,
            'module' => $module,
            'score'  => $score,
        ]);
    }
}

