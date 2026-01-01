@extends('layouts.app')

@section('content')
<div class="spcace-y-12">

    <h1 class="text-4xl font-bold text-blue-700 mb-6">
        Daftar Kuis
    </h1>

    <p class="text-xl text-gray-500 mb-8">
        Semua quiz dari modul yang Anda ikuti.
    </p>

    @if ($quizzes->isNotEmpty())

        @php
            $currentModule = null;
        @endphp

        @foreach ($quizzes as $quiz)

            {{-- Header Modul --}}
            @if ($currentModule !== $quiz->module->id)
                <div class="mt-10 mb-4">
                    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">
                        Modul: {{ $quiz->module->title }}
                    </h2>
                </div>

                @php
                    $currentModule = $quiz->module->id;
                @endphp
            @endif

            {{-- Card Quiz --}}
            <div class="mb-4 p-5 bg-white rounded-xl shadow border">
                <div class="flex justify-between items-center">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-700">
                            {{ $quiz->title }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            Jumlah Soal: {{ $quiz->questions->count() }}
                        </p>
                    </div>

                    @php
                        $pivot = $quiz->module->users->first()?->pivot;
                        $isCompleted = $pivot?->is_completed ?? false;
                    @endphp

                    @if($isCompleted)
                        <a href="{{ route('student.modules.quizzes', $quiz->module->id) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Kerjakan
                        </a>
                    @else
                        <a href="{{ url('/student/modules/'.$quiz->module->id.'/learn') }}"
                        class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed">
                            Pelajari Modul Terlebih Dahulu
                        </a>
                    @endif

                </div>
            </div>

        @endforeach

    @else
        <p class="text-gray-500">
            Belum ada quiz tersedia.
        </p>
    @endif

</div>
@endsection
