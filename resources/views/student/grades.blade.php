@extends('layouts.app')

@section('title', 'Nilai Kuis')

@section('content')
<h1 class="text-3xl font-bold text-blue-700 mb-6">Nilai Kuis</h1>

<div class="space-y-6 w-full max-w-7xl mx-auto">

@foreach($modules as $module)
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-2xl font-semibold mb-4">
            Modul: {{ $module->title }}
        </h2>

        @forelse($module->quizzes as $quiz)

            @php
                $attempts = $quiz->attempts;
                $bestScore = $attempts->max('score');
                $passMark = 70;
                $isPassed = $bestScore !== null && $bestScore >= $passMark;
            @endphp

            <div class="flex justify-between items-center border-b py-4">
                <div>
                    <p class="font-semibold text-lg">{{ $quiz->title }}</p>

                    @if($bestScore !== null)
                        <p class="text-sm text-gray-600">
                            Nilai terbaik: 
                            <span class="font-bold">{{ $bestScore }}</span>
                            / 100
                        </p>
                    @else
                        <p class="text-sm text-gray-500">
                            Belum pernah dikerjakan
                        </p>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    {{-- STATUS --}}
                    @if($isPassed)
                        <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                            LULUS
                        </span>
                    @else
                        <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700">
                            BELUM LULUS
                        </span>
                    @endif

                    {{-- SERTIFIKAT --}}
                    @if($isPassed)
                        <a href="{{ route('student.certificates', $quiz->id) }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Sertifikat
                        </a>
                    @else
                        <button
                            class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed opacity-60"
                            disabled>
                            Sertifikat
                        </button>
                    @endif
                </div>
            </div>

        @empty
            <p class="text-gray-500">Tidak ada kuis pada modul ini.</p>
        @endforelse

    </div>
@endforeach

</div>
@endsection
