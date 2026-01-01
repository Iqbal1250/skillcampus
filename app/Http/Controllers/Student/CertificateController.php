<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    /**
     * Daftar sertifikat (LIST)
     * route: student.certificates
     */
    public function certificates()
    {
        $user = auth()->user();

        $quizzes = Quiz::whereHas('attempts', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['module', 'attempts' => function ($q) use ($user) {
                $q->where('user_id', $user->id);
            }])
            ->get();

        return view('student.certificates.certificates', compact('quizzes'));
    }

    /**
     * Preview sertifikat
     * route: student.certificates.show
     */
    public function show(Quiz $quiz)
    {
        $user = auth()->user();

        $bestScore = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->max('score');

        abort_if($bestScore === null, 403);

        return view('student.certificates.show', compact(
            'quiz',
            'bestScore'
        ));
    }

    /**
     * Download PDF
     * route: student.certificates.download
     */
    public function download(Quiz $quiz)
    {
        $user = auth()->user();

        $bestScore = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->max('score');

        abort_if(!$bestScore, 403);

        // DATA SERTIFIKAT
        $adminName = 'Alex Barbor';
        $tutorName = $quiz->module->tutor->name ?? 'Iqbal Iskandar';
        $courseName = $quiz->module->course->title ?? '-';
        $moduleName = $quiz->module->title ?? '-';

        $pdf = Pdf::loadView('student.certificates.pdf', [
            'quiz'       => $quiz,
            'bestScore'  => $bestScore,
            'user'       => $user,
            'adminName'  => $adminName,
            'tutorName'  => $tutorName,
            'courseName' => $courseName,
            'moduleName' => $moduleName,
        ])->setPaper('f4', 'landscape');

        return $pdf->download(
            'sertifikat-' . str()->slug($quiz->title) . '.pdf'
        );
    }


    public function preview(Quiz $quiz)
    {
        $user = auth()->user();

        $bestScore = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->max('score');

        abort_if(!$bestScore, 403);

        // DATA SERTIFIKAT
        $adminName = 'Alex Barbor';
        $tutorName = $quiz->module->tutor->name ?? 'Iqbal Iskandar';
        $courseName = $quiz->module->course->title ?? '-';
        $moduleName = $quiz->module->title ?? '-';
        

        return view('student.certificates.pdf', [
            'quiz'       => $quiz,
            'bestScore'  => $bestScore,
            'user'       => $user,
            'adminName'  => $adminName,
            'tutorName'  => $tutorName,
            'courseName' => $courseName,
            'moduleName' => $moduleName,
        ]);
        
    }



}
