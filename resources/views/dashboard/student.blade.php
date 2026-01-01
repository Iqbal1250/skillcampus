@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="w-full max-w-none space-y-14">

    <!-- SECTION JUDUL -->
    <div class="text-center pt-6">
        <h1 class="text-4xl italic font-bold text-blue-700">
            Statistik Pembelajaran {{ Auth::user()->full_name }}
        </h1>
    </div>

    <!-- SECTION STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">

        <div class="bg-white rounded-xl shadow-sm p-8 flex items-center gap-6">
            <i class="fa fa-book text-4xl text-indigo-600"></i>
            <div>
                <p class="text-gray-500 text-2xl">Kursus Diikuti</p>
                <p class="text-3xl font-bold">{{ $totalCourses }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-8 flex items-center gap-6">
            <i class="fa fa-folder-open text-4xl text-green-600"></i>
            <div>
                <p class="text-gray-500 text-2xl">Total Modul</p>
                <p class="text-3xl font-bold">{{ $totalModules }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-8 flex items-center gap-6">
            <i class="fa fa-clipboard-list text-4xl text-blue-600"></i>
            <div>
                <p class="text-gray-500 text-2xl">Kuis Dikerjakan</p>
                <p class="text-3xl font-bold">{{ $completedQuizzes }} / {{ $totalQuizzesAvailable }}</p>
            </div>
        </div>

    </div>

    <!-- PROGRESS BAR DETAIL -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

        {{-- PROGRESS MODUL --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-semibold mb-2">Progress Modul</h2>
            <p class="text-sm text-gray-500 mb-3">
                {{ $completedModules }} dari {{ $totalModules }} materi diselesaikan
            </p>
            <div class="w-full h-4 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-4 bg-blue-600" style="width: {{ $progressModules }}%"></div>
            </div>
            <p class="mt-3 font-semibold text-blue-700">{{ $progressModules }}%</p>
        </div>

        {{-- PROGRESS KUIS --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-semibold mb-2">Progress Kuis</h2>
            <p class="text-sm text-gray-500 mb-3">
                {{ $completedQuizzes }} dari {{ $totalQuizzesAvailable }} kuis dikerjakan
            </p>
            <div class="w-full h-4 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-4 bg-green-600" style="width: {{ $progressQuizzes }}%"></div>
            </div>
            <p class="mt-3 font-semibold text-green-700">{{ $progressQuizzes }}%</p>
        </div>

    </div>

    <!-- QUICK ACTION -->
    <div class="bg-white rounded-xl shadow-sm mt-8 p-8">
        <h2 class="text-4xl italic font-semibold mb-8">
            Pintasan Cepat
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <a href="{{ route('student.explore') }}"
               class="block p-8 border rounded-xl hover:bg-blue-50 transition">
                <i class="fa fa-search text-3xl text-blue-600 mb-4"></i>
                <h3 class="font-bold text-2xl mb-2 text-blue-600">Explore Kursus</h3>
                <p class="text-blue-500 text-xl">
                    Cari dan daftar kursus baru
                </p>
            </a>

            <a href="{{ route('student.grades') }}"
               class="block p-8 border rounded-xl hover:bg-green-50 transition">
                <i class="fa fa-award text-3xl text-black mb-4"></i>
                <h3 class="font-bold text-2xl mb-2">Nilai Saya</h3>
                <p class="text-gray-500 text-xl">
                    Lihat nilai {{ Auth::user()->full_name }}
                </p>
            </a>

            <a href="{{ route('student.certificates') }}"
               class="block p-8 border rounded-xl hover:bg-orange-50 transition">
                <i class="fa fa-certificate text-3xl text-black mb-4"></i>
                <h3 class="font-bold text-2xl mb-2">Sertifikat</h3>
                <p class="text-gray-500 text-xl">
                    Unduh sertifikat kelulusan
                </p>
            </a>

        </div>
    </div>

</div>
@endsection
