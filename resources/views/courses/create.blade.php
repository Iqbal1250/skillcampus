@extends('layouts.app')

@section('title', 'Tambah Kursus')

@section('content')
<div class="p-6 max-w-xl mx-auto bg-white shadow rounded-lg">

    <h1 class="text-2xl font-bold mb-4">Tambah Kursus Baru</h1>

    <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold mb-1">Judul Kursus:</label>
            <input type="text" name="title" class="w-full border border-gray-300 px-3 py-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Kategori:</label>
            <select name="category_id" class="w-full border border-gray-300 px-3 py-2 rounded" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-1">Tutor ID:</label>
            <input type="number" name="tutor_id" class="w-full border border-gray-300 px-3 py-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Deskripsi:</label>
            <textarea name="description" class="w-full border border-gray-300 px-3 py-2 rounded" rows="4"></textarea>
        </div>

        <div>
            <label class="block font-semibold mb-1">Status:</label>
            <select name="status" class="w-full border border-gray-300 px-3 py-2 rounded">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>

        <input type="hidden" name="thumbnail_url" value="{{ asset('assets/logo.png') }}">

        <div class="flex justify-between mt-4">
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
                Simpan Kursus
            </button>
            <a href="{{ route('courses.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
