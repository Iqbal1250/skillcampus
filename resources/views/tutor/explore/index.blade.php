@extends('layouts.app')
@section('title','Explore')

@section('content')
<div class="w-full max-w-none p-8 space-y-16">

    {{-- ================= HEADER ================= --}}
    <div>
        <h1 class="text-6xl font-bold text-gray-800 mb-1">
            Jelajahi  Konten
        </h1>
        <p class="text-gray-500 text-sm italic font-bold">
            Lihat seluruh modul dan quiz yang tersedia, dan tambahkan modul atau quiz ke dalam kursus Anda
        </p>
        <p class="text-gray-500 text-sm italic font-bold">
            Tutor: {{ auth()->user()->full_name }}
    </div>

    {{-- ================= MODULES ================= --}}
    <section class="space-y-6">
        <h2 class="text-2xl font-semibold text-blue-700 flex items-center gap-2">
            <i class="fa fa-folder-open text-lg leading-none"></i>
            Daftar Modul
        </h2>

        @if($modules->isEmpty())
            <p class="text-gray-500 italic">Belum ada modul.</p>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($modules as $module)
                <div
                    class="bg-white rounded-2xl border border-blue-100
                           shadow-sm hover:shadow-xl transition
                           p-6 flex flex-col justify-between">

                    {{-- Header --}}
                    <div class="flex items-start gap-4">
                        <div
                            class="w-14 h-14 shrink-0 rounded-xl bg-blue-100
                                   flex items-center justify-center">
                            <i class="fa fa-folder text-blue-600 text-xl leading-none"></i>
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-bold text-lg text-gray-800 truncate">
                                {{ $module->title }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1 italic truncate">
                                {{ $module->course->title }}
                            </p>
                        </div>
                    </div>

                    {{-- Action --}}
                    <a href="{{ route('tutor.modules.quizzes.index', $module->id) }}"
                       class="mt-8 block text-center rounded-xl
                              bg-blue-600 text-white py-2.5
                              hover:bg-blue-700 transition">
                        Lihat Kuis
                    </a>
                </div>
            @endforeach
        </div>
        @endif
    </section>

    {{-- ================= QUIZZES ================= --}}
    <section class="space-y-6">
        <h2 class="text-2xl font-semibold text-indigo-700 flex items-center gap-2">
            <i class="fa fa-question-circle text-lg leading-none"></i>
            Daftar Kuis
        </h2>

        @if($quizzes->isEmpty())
            <p class="text-gray-500 italic">Belum ada quiz.</p>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($quizzes as $quiz)
                <div
                    class="bg-white rounded-2xl border border-indigo-100
                           shadow-sm hover:shadow-xl transition p-6">

                    <div class="flex items-start gap-4">
                        <div
                            class="w-14 h-14 shrink-0 rounded-full bg-indigo-100
                                   flex items-center justify-center">
                            <i class="fa fa-question text-indigo-600 text-xl leading-none"></i>
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-bold text-lg text-gray-800 truncate">
                                {{ $quiz->title }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1 italic truncate">
                                {{ $quiz->module->title }}
                            </p>
                            <p class="text-sm text-gray-500 mt-1 italic truncate">
                                {{ $quiz->description}}
                            </p>
                            <p class="text-sm text-gray-500 mt-1 italic truncate">
                                {{ $quiz->total_questions}} Soal
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <span
                            class="inline-block text-xs font-semibold
                                   px-3 py-1 rounded-full
                                   bg-gray-100 text-gray-700 uppercase">
                                {{ Str::limit($quiz->module->content_url, 80) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </section>

</div>
@endsection
