@extends('layouts.app')

@section('title', 'Quiz Modul: ' . $module->title)

@section('content')
<h1 class="text-2xl font-bold mb-6">
    Kuis untuk Modul: <span class="italic">{{ $module->title }}</span>
</h1>

<div class="flex gap-3 mb-6">
    <a href="{{ route('tutor.modules.quizzes.create', $module->id) }}"
       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        + Tambah Kuis
    </a>

    <a href="{{ route('tutor.modules.show', $module->id) }}"
       class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
        Kembali
    </a>
</div>

@if($quizzes->isEmpty())
    <div class="p-6 bg-yellow-100 text-yellow-800 rounded">
        Belum ada kuis untuk modul ini.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($quizzes as $quiz)
            <div class="bg-white shadow rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-semibold mb-2">
                        {{ $quiz->title }}
                    </h2>

                    <p class="text-lg text-gray-600 mb-4 line-clamp-3">
                        {{ $quiz->description ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <p class="text-lg text-gray-500">
                        Total Pertanyaan : {{ $quiz->total_questions }} 
                    </p>
                </div>

                <div class="mt-4">
                    <a href="{{ route('tutor.modules.quizzes.show', [$module->id, $quiz->id]) }}"
                       class="inline-block w-full text-center px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Lihat Kuis
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
