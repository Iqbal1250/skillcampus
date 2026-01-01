@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded p-6">

    <h1 class="text-2xl font-bold mb-3">{{ $quiz->title }}</h1>

    <p class="text-gray-700 mb-4">
        {{ $quiz->description ?? 'Tidak ada deskripsi.' }}
    </p>

    <p class="text-sm text-gray-500 mb-6">
        Total soal: {{ $quiz->total_questions }}
    </p>

    <div class="flex gap-3 mb-6">
        <a href="{{ route('tutor.modules.quizzes.edit', [$module->id, $quiz->id]) }}"
           class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
            Edit
        </a>

        <form action="{{ route('tutor.modules.quizzes.destroy', [$module->id, $quiz->id]) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus kuis ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-4 py-2 bg-gray-300 text-white rounded hover:bg-gray-400">
                Hapus
            </button>
        </form>

        <a href="{{ route('tutor.modules.quizzes.index', $module->id) }}"
           class="ml-auto px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Kembali
        </a>
    </div>

    <hr class="my-4">

    <h2 class="font-semibold mb-3 mt-3">Daftar Soal</h2>

    @if($quiz->questions->isEmpty())
        <p class="text-gray-500 italic">Belum ada soal.</p>
    @else
        <ol class="list-decimal pl-5 space-y-2">
            @foreach($quiz->questions as $question)
                <li>{{ $question->question_text }}</li>
            @endforeach
        </ol>
    @endif
</div>
@endsection
