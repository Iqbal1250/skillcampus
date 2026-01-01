<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Quiz;

class ExploreController extends Controller
{
      public function index()
    {
        $modules = Module::with('course')->get();
        $quizzes = Quiz::with('module.course')->get();

        return view('tutor.explore.index', compact('modules', 'quizzes'));
    }
}
