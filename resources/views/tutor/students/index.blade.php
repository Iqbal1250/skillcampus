@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">

    <h1 class="text-4xl italic font-bold text-blue-700 mb-6">
        Daftar Mahasiswa
    </h1>

    @if($students->isEmpty())
        <p class="text-gray-500">
            Belum ada mahasiswa yang mengikuti kursus Anda.
        </p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($students as $student)
                <div class="bg-white rounded-xl shadow p-5
                            hover:shadow-lg transition">

                    <!-- IDENTITAS -->
                    <h2 class="text-2xl font-semibold text-gray-800">
                        {{ $student->full_name }}
                    </h2>

                    <p class="text-xl text-gray-500 mb-4">
                        {{ $student->email }}
                    </p>

                    <!-- ACTION -->
                    <div class="bg-gray-100 p-4 rounded-lg shadow flex justify-center">
                        <div class="flex gap-4">
                            <a href="{{ route('tutor.students.showStudent', $student->id) }}"
                            class="px-5 py-2 border border-blue-600 text-blue-600 rounded-lg
                                    hover:bg-blue-50 transition">
                                Detail
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    @endif

</div>
@endsection
