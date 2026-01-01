@extends('layouts.app')

@section('title', 'Detail Kursus')

@section('content')
<div class="flex justify-center min-h-screen items-start bg-gray-100 p-6 pt-12 space-y-12">

    <div class="bg-white rounded-2xl shadow-2xl p-10 w-full max-w-3xl">

        <!-- JUDUL KURSUS -->
        <h1 class="text-4xl font-bold text-blue-700 text-center mb-6">
            {{ $course->title }}
        </h1>

        <!-- DESKRIPSI -->
        <p class="text-gray-600 text-2xl text-center mb-10">
            {{ $course->description }}
        </p>

        <!-- DAFTAR MODUL -->
        <div class="mb-10 mt-4">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">
                Daftar Modul
            </h2>

            @if($course->modules->count())
                <ul class="space-y-3">
                    @foreach($course->modules as $module)
                        <li class="p-4 border rounded-xl hover:bg-gray-50 transition">
                            <i class="fa fa-folder-open text-blue-600 mr-2"></i>
                            <span class="italic font-medium">{{ $module->title }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 italic">
                    Belum ada modul pada kursus ini.
                </p>
            @endif
        </div>

        <!-- ACTION -->
        <div class="flex justify-between items-center gap-4 mt-8">
            
                <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="px-14 py-3 bg-blue-600 text-white rounded-xl
                           hover:bg-blue-700 transition font-semibold">
                    Daftar & Ikuti
                </button>
            </form>

            <a href="{{ route('student.explore') }}"
               class="px-6 py-3 bg-gray-500 text-white rounded-xl
                      hover:bg-gray-600 transition font-semibold">
                Kembali
            </a>



        </div>

    </div>
</div>
@endsection
