<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function myCourses(){
        $user = Auth::user();
        $courses = $user->enrollments()->with('course')->get();
        return view('courses.mycourses', compact('courses'));
    }
}
