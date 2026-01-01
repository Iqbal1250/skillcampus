<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizResult;


class GradesController extends Controller
{
    public function index()
    {
        // Ambil semua hasil quiz beserta relasi quiz
        $results = QuizResult::with('quiz')
            ->get();

        return view('tutor.grades.index', compact('results'));
    }
}
