@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<!-- JUDUL -->
<h1 class="text-3xl italic font-bold text-center text-blue-700 mb-8">
    Data Total Yang Dikelola
</h1>

<!-- GRID DASHBOARD -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- TOTAL COURSES -->
    <div class="bg-white rounded-xl shadow-sm p-12">
        <h2 class="text-3xl text-center font-bold text-gray-500">
            Kursus Tersedia
        </h2>

        <p class="text-3xl text-center font-bold text-blue-600 mt-3">
            {{ $totalCourses ?? 0 }}
        </p>
    </div>

    <!-- TOTAL MODULES -->
    <div class="bg-white rounded-xl shadow-sm p-12">
        <h2 class="text-3xl text-center font-bold text-gray-500">
            Modul Tersedia
        </h2>

        <p class="text-3xl text-center font-bold text-green-600 mt-3">
            {{ $totalModules ?? 0 }}
        </p>
    </div>

    <!-- USERS -->
    <div class="bg-white rounded-xl shadow-sm p-12">
        <h2 class="text-3xl text-center font-bold text-gray-500 mb-4">
            Pengguna Terdaftar
        </h2>

        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-purple-500">Tutor</span>
                <span class="text-3xl font-bold text-purple-600">
                    {{ $totalTutors ?? 0 }}
                </span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-orange-500">Mahasiswa</span>
                <span class="text-3xl font-bold text-orange-600">
                    {{ $totalStudents ?? 0 }}
                </span>
            </div>
        </div>
    </div>

</div>

@endsection
