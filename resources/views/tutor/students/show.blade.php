@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">

    <!-- HEADER + BUTTON KEMBALI -->
    <div class="flex items-center justify-between">
        <h1 class="text-4xl italic font-bold text-blue-600">
            Detail Aktivitas {{ $student->full_name }}
        </h1>

        <a href="{{ route('tutor.students.index') }}"
           class="px-5 py-2 border border-blue-600 text-blue-600 rounded-lg
                  hover:bg-blue-50 transition">
            Kembali
        </a>
    </div>

    <!-- CARD UTAMA -->
    <div class="bg-white rounded-xl shadow p-6 space-y-6">

        <!-- NAMA MAHASISWA -->
        <div class="text-center">
            <p class="text-gray-600 text-lg">
                Nama Mahasiswa
            </p>
            <h2 class="text-2xl font-bold text-blue-700">
                {{ $student->full_name }}
            </h2>
        </div>

        <h3 class="text-center text-2xl font-semibold text-gray-800">
            Aktivitas Belajar
        </h3>

        <!-- GRID KONTEN -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- QUIZ -->
            <div>
                <h4 class="text-xl font-semibold text-gray-700 mb-3">
                    Progress Kuis
                </h4>

                @if($quizResults->isEmpty())
                    <p class="text-gray-500 italic">
                        Belum ada kuis yang dikerjakan.
                    </p>
                @else
                    <ul class="space-y-3">
                        @foreach($quizResults as $quiz)
                            <li class="flex justify-between items-center bg-gray-100 rounded-lg px-4 py-2">
                                <div>
                                    <p class="font-medium text-gray-700">
                                        {{ $quiz['quiz_title'] }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $quiz['module_title'] }}
                                    </p>
                                </div>

                                <span class="px-4 py-1 rounded-full text-sm font-semibold
                                    {{ $quiz['score'] >= 75 ? 'bg-green-600 text-white' : 'bg-yellow-400 text-gray-800' }}">
                                    {{ $quiz['score'] }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- MODULE -->
            <div>
                <h4 class="text-xl font-semibold text-gray-700 mb-3">
                    Progres Modul
                </h4>

                @if($moduleProgress->isEmpty())
                    <p class="text-gray-500 italic">
                        Belum ada modul.
                    </p>
                @else
                    <div class="space-y-4">
                        @foreach($moduleProgress as $module)
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="font-medium text-gray-700">
                                        {{ $module['module_title'] }}
                                    </span>
                                    <span class="text-gray-500">
                                        {{ $module['completed'] }}%
                                    </span>
                                </div>

                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full"
                                         style="width: {{ $module['completed'] }}%">
                                    </div>
                                </div>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $module['done_quiz'] }} / {{ $module['total_quiz'] }} Kuis Diselesaikan
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- BUTTON PROGRESS (CENTER & DI BAWAH CARD) -->
        <div class="pt-6 border-t flex justify-center">
            <a href="{{ route('tutor.students.progress', $student->id) }}"
               class="px-6 py-2 bg-blue-600 text-white rounded-lg
                      hover:bg-blue-700 transition">
                Detail Progress
            </a>
        </div>

    </div>
</div>
@endsection
