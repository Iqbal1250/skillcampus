@extends('layouts.app')

@section('title', $course->title)

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-blue-700">
        {{ $course->title }}
    </h1>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('modules.index', $course->id) }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            Kelola Modules
        </a>
    @else
        <a href="{{ route('modules.index', $course->id) }}"
           class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
            Lihat Modules
        </a>
    @endif
</div>

<p class="text-gray-700 mb-4">
    {{ $course->description }}
</p>

@endsection
