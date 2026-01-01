@extends('layouts.app')

@section('title', 'Explore Kursus')

@section('content')
<div class="space-y-12">

    <!-- JUDUL -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-blue-700 italic mb-2">
            Ayo {{ Auth::user()->full_name }} cari kursusmu!
        </h1>
        <p class="text-2xl text-gray-500">
            Temukan kursus yang ingin kamu pelajari dan mulai belajar sekarang.
        </p>
    </div>

    <!-- LIST KURSUS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">

        @forelse($courses as $course)
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

            <!-- Thumbnail -->
            <div class="h-40 w-full flex items-center justify-center bg-gray-50">
                <img
                    src="{{ asset('Logo.png') }}"
                    alt="Logo SkillCampus"
                    class="h-64 w-92 object-contain">
            </div>

            <!-- Content -->
            <div class="p-6 space-y-4">

                <h2 class="text-2xl italic font-bold text-gray-800">
                    {{ $course->title }}
                </h2>

                <p class="text-xl text-gray-500 line-clamp-3">
                    {{ $course->description }}
                </p>

                <div class="text-xl text-gray-600">
                    <i class="fa fa-user-tie mr-1"></i>
                    Tutor: <span class="font-medium">{{ $course->tutor->full_name }}</span>
                </div>

              <!-- ACTION -->
                <div class="mt-6 pt-6 border-t-4 border-black flex gap-4 justify-between">
                    <a href="{{ route('student.courses.show', $course->id) }}"
                    class="flex-1 text-xl text-center px-4 py-2 rounded-xl border border-blue-600
                            text-blue-600 hover:bg-blue-50 transition">
                        Detail
                    </a>

                    <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full text-xl px-4 py-2 rounded-xl bg-blue-600 text-white
                                    hover:bg-blue-700 transition">
                            Ikuti
                        </button>
                    </form>
                </div>

            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-500 py-20">
            <i class="fa fa-book-open text-4xl mb-4"></i>
            <p>Belum ada kursus tersedia.</p>
        </div>
        @endforelse

    </div>
</div>
@endsection
