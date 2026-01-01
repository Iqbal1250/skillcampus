@extends('layouts.app')

@section('content')
<div class="space-y-12">

    <h1 class="text-4xl italic text-center font-bold text-blue-700 mb-8">
        Kursus yang Saya Ikuti
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
        @forelse($courses as $course)
            <div class="bg-white rounded-2xl shadow p-6">
            <!-- Thumbnail -->
                <div class="h-40 w-full flex items-center justify-center bg-gray-50">
                    <img
                        src="{{ asset('Logo.png') }}"
                        alt="Logo SkillCampus"
                        class="h-52 w-92 object-contain">
                </div>

                <h2 class="text-2xl italic font-semibold mb-2">
                    {{ $course->title }}
                </h2>
                <p class="text-xl text-gray-500 mb-4">
                    {{ Str::limit($course->description, 100) }}
                </p>

                <div class="text-xl text-gray-600">
                    <i class="fa fa-user-tie mr-1"></i>
                    Tutor: <span class="font-medium">{{ $course->tutor->full_name }}</span>
                </div>
                <!-- ACTION -->
                <div class="mt-6 pt-3 border-t-4 border-black flex justify-between items-center">
                    <a href="{{ route('student.courses.modules', $course->id) }}"
                    class="inline-block px-4 py-2 text-xl bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Modul Pembelajaran    
                    </a>

                    <form action="{{ route('student.courses.cancel', $course->id) }}" method="POST" 
                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan kursus ini?')">
                        @csrf
                        <button type="submit" 
                                class="inline-block px-4 py-2 text-red-600 bg-white border border-red-600 rounded-lg hover:bg-red-600 hover:text-white">
                            Batalkan Kursus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500">
                Anda belum mengikuti kursus apa pun.
            </p>
        @endforelse

    </div>
</div>
@endsection
