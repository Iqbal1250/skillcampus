@extends('layouts.app')

@section('title', 'Edit Kursus')

@section('content')
<div class="p-10 max-w-xl mx-auto bg-white shadow rounded-lg">

    <h1 class="text-2xl font-bold mb-4">Edit Kursus</h1>

    <form action="{{ route('courses.update', $course->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Judul Kursus:</label>
            <input type="text" name="title" value="{{ $course->title }}" class="w-full border border-gray-300 px-3 py-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Kategori:</label>
            <select name="category_id" class="w-full border border-gray-300 px-3 py-2 rounded" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if($course->category_id == $cat->id) selected @endif>{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-1">Tutor ID:</label>
            <input type="number" name="tutor_id" value="{{ $course->tutor_id }}" class="w-full border border-gray-300 px-3 py-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Deskripsi:</label>
            <textarea name="description" class="w-full border border-gray-300 px-3 py-2 rounded" rows="4">{{ $course->description }}</textarea>
        </div>

        <input type="hidden" name="thumbnail_url" value="{{ $course->thumbnail_url ?? asset('assets/logo.png') }}">

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
            Perbarui Kursus
        </button>
    </form>
</div>
@endsection
