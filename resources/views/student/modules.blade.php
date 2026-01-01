@extends('layouts.app')

@section('content')
<div class="space-y-12">

    <h1 class="text-4xl italic text-center font-bold text-blue-700 mb-8">
        Materi Pembelajaran {{ Auth::user()->full_name }}
    </h1>

    @forelse($modules as $module)
        <div class="bg-white rounded-2xl shadow p-6 mt-4">

            <!-- HEADER -->
            <h2 class="text-3xl italic font-semibold text-gray-800 mb-2">
                {{ $module->title }}
            </h2>

            <!-- META INFO -->
            <div class="space-y-1 text-xl text-gray-600 mb-4">
                <p>
                    <span class="font-medium">Tipe Materi:</span>
                    {{ ucfirst($module->type) }}
                </p>

                <p>
                    <span class="font-medium">Durasi:</span>
                    {{ formatDuration($module->duration) }}
                </p>

                <p>
                    <span class="font-medium">Kursus:</span>
                    {{ $module->course->title }}
                </p>
            </div>

            <!-- ACTION -->
            <div class="mt-6 pt-6 border-t-4 border-black flex justify-between">
                <a href="{{ route('student.modules.learn', $module->id) }}"
                   class="inline-block px-5 py-2 bg-blue-600 text-white 
                    rounded-xl hover:bg-blue-700 transition text-xl font-semibold">
                    Mulai Belajar Materi
                </a>
            </div>

        </div>
    @empty
        <p class="text-gray-500">
            Belum ada modul yang bisa dipelajari.
        </p>
    @endforelse

</div>
@endsection
