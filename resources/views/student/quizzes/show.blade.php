@extends('layouts.app')

@section('content')
<div class="space-y-12">

    <h1 class="text-4xl font-bold text-blue-700 mb-6">
        Quiz Modul: {{ $module->title }}
    </h1>

    <p class="text-xl text-gray-500 mb-8">
        Pilih dan kerjakan quiz untuk menguji pemahaman Anda.
    </p>

    {{-- LIST QUIZ --}}
    @forelse ($quizzes as $quiz)

        <div class="mb-10 p-6 border rounded-xl bg-white">

            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                {{ $quiz->title }}
            </h2>

            @if ($quiz->questions->isEmpty())
                <p class="text-red-500">
                    Soal belum tersedia.
                </p>
            @else
                <form action="{{ route('student.modules.quizzes.submit', $module->id) }}" method="POST">
                    @csrf

                    {{-- PENTING --}}
                    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

                    @foreach ($quiz->questions as $question)
                        <div class="mb-6 p-4 border rounded-lg">

                            <p class="font-semibold mb-2">
                                {{ $loop->iteration }}. {{ $question->question_text }}
                            </p>

                            <ul class="ml-4 space-y-1">
                                @foreach (['A','B','C','D'] as $opt)
                                    <li>
                                        <label>
                                            <input type="radio"
                                                   name="answers[{{ $question->id }}]"
                                                   value="{{ $opt }}"
                                                   required>
                                            {{ $question->{'option_'.strtolower($opt)} }}
                                        </label>
                                    </li>
                                @endforeach
                            </ul>

                        </div>
                    @endforeach

                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold">
                            Submit Kuis
                        </button>
                    </div>

                </form>
            @endif

        </div>

    @empty
        <p class="text-gray-500">
            Belum ada quiz tersedia untuk modul ini.
        </p>
    @endforelse

</div>
@endsection
