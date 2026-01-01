@extends('layouts.app')

@section('content')
<div class="spcae-y-12">

    <!-- Judul -->
    <div class="mb-10">
        <h1 class="text-4xl italic font-bold text-blue-700 mb-2">
            {{ $course->title }}
        </h1>
        <p class="text-xl text-gray-500">
            Daftar modul yang tersedia dalam kursus ini.
        </p>
    </div>

    <!-- List Modul -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">

        @forelse($course->modules as $module)
            <div
                class="bg-white rounded-2xl shadow-md p-6
                       hover:shadow-lg transition"
            >
                <h2 class="text-2xl italic font-semibold text-gray-800 mb-2">
                    {{ $module->title }}
                </h2>

                @if($module->type)
                    <p class="text-xl text-gray-500">
                        {{ $module->type ? 'Tipe Pembelajaran : ' . ucfirst($module->type) . '. ' : '' }}
                    </p>
                @endif

                @if($module->duration)
                    <p class="text-xl text-gray-500">
                        {{ $module->duration ? 'Durasi : ' . formatDuration($module->duration) . '.' : '' }}
                    </p>
                @endif
            </div>
        @empty
            <p class="text-gray-500">Belum ada modul.</p>
        @endforelse
    </div>

    <!-- ACTION -->
    <div class="flex flex-col sm:flex-row justify-between gap-4 mt-4">
        <a href="{{ route('student.modules') }}"
           class="px-6 py-3 rounded-lg text-xl bg-blue-600 text-white
                  hover:bg-blue-700 transition text-center">
            Lihat Semua Modul & Materi
        </a>

        <a href="{{ route('student.courses.my') }}"
           class="px-6 py-3 rounded-lg border text-xl font-bold border-gray-400
                  text-gray-600 hover:bg-gray-100 transition text-center">
            Kembali
        </a>
    </div>

</div>
@endsection
