@extends('layouts.app')

@section('title', 'Progress Belajar')

@section('content')
<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Progress Belajar
</h1>

{{-- ================= RINGKASAN PROGRESS ================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

    {{-- PROGRESS MODUL --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-2">Progress Modul</h2>

        <p class="text-sm text-gray-500 mb-3">
            {{ $completedModules }} dari {{ $totalModules }} modul selesai
        </p>

        <div class="w-full h-4 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
            <div class="h-4 bg-blue-600 transition-all duration-700"
                 style="width: {{ $moduleProgressPercent }}%">
            </div>
        </div>

        <p class="mt-3 font-semibold text-blue-700">
            {{ $moduleProgressPercent }}%
        </p>
    </div>

    {{-- PROGRESS KUIS --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-2">Progress Kuis</h2>

        <p class="text-sm text-gray-500 mb-3">
            {{ $completedQuizzes }} dari {{ $totalQuizzes }} kuis dikerjakan
        </p>

        <div class="w-full h-4 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
            <div class="h-4 bg-green-600 transition-all duration-700"
                 style="width: {{ $quizProgressPercent }}%">
            </div>
        </div>

        <p class="mt-3 font-semibold text-green-700">
            {{ $quizProgressPercent }}%
        </p>
    </div>

</div>

{{-- ================= DETAIL PER MODUL ================= --}}
<div class="space-y-8">

@foreach($modules as $module)

    @php
        // AMAN dari pivot null
        $isCompleted = optional($module->users->first())->pivot?->is_completed ?? false;
    @endphp

    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

        {{-- HEADER MODUL --}}
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-2xl font-semibold">
                {{ $module->title }}
            </h2>

            <span class="text-sm font-semibold {{ $isCompleted ? 'text-green-600' : 'text-gray-500' }}">
                {{ $isCompleted ? 'Selesai' : 'Belum Selesai' }}
            </span>
        </div>

        {{-- PROGRESS BAR MODUL --}}
        <div class="w-full h-3 bg-gray-200 dark:bg-gray-700 rounded-full mb-4">
            <div class="h-3 rounded-full transition-all duration-700
                {{ $isCompleted ? 'bg-blue-600 w-full' : 'bg-blue-300 w-1/2' }}">
            </div>
        </div>

        {{-- ================= KUIS ================= --}}
        <div>
            <h3 class="font-semibold mb-3">Daftar Kuis</h3>

            @forelse($module->quizzes as $quiz)

                @php
                    $bestScore = $quiz->attempts->max('score');
                @endphp

                <div class="mb-4 p-4 rounded-lg bg-gray-50 dark:bg-gray-700">

                    <p class="font-medium mb-2">
                        {{ $quiz->title }}
                    </p>

                    {{-- RIWAYAT ATTEMPT --}}
                    <ul class="list-disc ml-5 text-sm mb-2">
                        @forelse($quiz->attempts as $attempt)
                            <li>
                                {{ $attempt->attempt_date->format('d M Y H:i') }}
                                — Nilai: {{ $attempt->score }}/100
                            </li>
                        @empty
                            <li class="text-gray-500">
                                Belum pernah dikerjakan
                            </li>
                        @endforelse
                    </ul>

                    {{-- NILAI TERBAIK --}}
                    @if($bestScore !== null)
                        <p class="text-sm font-semibold text-green-700 mb-3">
                            Nilai Terbaik: {{ $bestScore }}/100
                        </p>
                    @endif

                    {{-- AKSI --}}
                    <div class="flex gap-2">
                        @if($isCompleted && $bestScore !== null)
                            <a href="{{ route('student.modules.quizzes.result', [
                                'module' => $module->id,
                                'quiz' => $quiz->id
                            ]) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Lihat Hasil
                            </a>

                        @elseif(!$isCompleted)
                            <a href="{{ route('student.modules.learn', $module->id) }}"
                               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-700">
                                Selesaikan Modul Dulu
                            </a>
                        @else
                            <span class="text-sm text-gray-500">
                                Belum ada hasil
                            </span>
                        @endif
                    </div>

                </div>

            @empty
                <p class="text-gray-500">
                    Tidak ada kuis pada modul ini
                </p>
            @endforelse
        </div>

    </div>
@endforeach

</div>
@endsection
