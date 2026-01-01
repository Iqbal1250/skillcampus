@extends('layouts.app')

@section('title', $module->title)

@section('content')
<div class="max-w-5xl mx-auto py-8">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            {{ $module->title }}
        </h1>

        <p class="text-gray-500 mt-1">
            Course:
            <a href="{{ route('tutor.modules.show', $module->course->id) }}"
               class="text-blue-600 hover:underline">
                {{ $module->course->title }}
            </a>
        </p>
    </div>

    {{-- Module Actions --}}
    <div class="flex flex-wrap gap-3 mb-8">
        <a href="{{ route('tutor.modules.quizzes.index', $module->id) }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Kelola Kuis
        </a>
    </div>

    {{-- Quiz Section --}}
    <div class="bg-white shadow rounded p-6">
        <h2 class="text-xl font-semibold mb-4">
            Daftar Kuis
        </h2>

        @if ($module->quizzes->count())
            <ul class="divide-y">
                @foreach ($module->quizzes as $quiz)
                    <li class="py-3 flex justify-between items-center">
                        <span class="font-medium">
                            {{ $quiz->title }}
                        </span>
                        <span class="font-medium">
                            {{ $quiz->description}}
                        </span>
                        <span class="font-medium">
                            {{ $quiz->total_questions}} Soal
                        </span>
                        <span class="font-medium">
                            Diupload : {{ $quiz->updated_at}}
                        </span>


                        <div class="flex gap-2">
                            <a href="{{ route('tutor.modules.quizzes.edit', [$module->id, $quiz->id]) }}"
                               class="text-sm px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('tutor.modules.quizzes.destroy', [$module->id, $quiz->id]) }}"
                                  onsubmit="return confirm('Yakin hapus kuis ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-sm px-3 py-1 bg-red-600 text-white rounded">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500">
                Belum ada kuis pada module ini.
            </p>
        @endif
    </div>

    {{-- Back --}}
    <div class="mt-6">
        <a href="{{ route('tutor.modules.index') }}"
           class="text-gray-600 hover:underline">
            ← Kembali ke Daftar Module
        </a>
    </div>

</div>
@endsection
