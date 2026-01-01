@extends('layouts.app')

@section('title', 'Hasil Quiz')

@section('content')
<div class="max-w-3xl mx-auto py-10">

    {{-- Header --}}
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-bold mb-2">
            Hasil Quiz
        </h1>
        <p class="text-gray-600">
            {{ $quiz->title }}
        </p>
    </div>

    {{-- Result Card --}}
    <div class="bg-white shadow rounded-lg p-6 text-center">

        <p class="text-lg mb-2">
            Skor Anda
        </p>

        <p class="text-4xl font-bold text-blue-600 mb-4">
            {{ $score }} / {{ $quiz->questions->count() }}
        </p>

        @php
            $percentage = round(($score / $quiz->questions->count()) * 100);
        @endphp

        <p class="text-gray-700 mb-6">
            Nilai: <span class="font-semibold">{{ $percentage }}%</span>
        </p>

        {{-- Status --}}
        @if ($percentage >= 70)
            <div class="mb-6 text-green-600 font-semibold">
                Lulus
            </div>
        @else
            <div class="mb-6 text-red-600 font-semibold">
                Belum Lulus
            </div>
        @endif

        {{-- Actions --}}
        <div class="flex justify-center gap-4">
            <a
                href="{{ route('tutor.modules.quizzes.index', $module->id) }}"
                class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
            >
                Kembali ke Daftar Kuis
            </a>

            <a
                href="{{ route('tutor.modules.show', $module->id) }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
            >
                Kembali ke Modul
            </a>
        </div>
    </div>

</div>
@endsection
