@extends('layouts.app')
@section('title','Tambah Quiz - '.$module->title)

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Quiz untuk Modul: {{ $module->title }}</h1>

<div class="mb-4">
    <a href="{{ route('modules.quizzes.index', $module->id) }}"
       class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
       Kembali ke Daftar Quiz
    </a>
</div>

@if ($errors->any())
    <div class="mb-4 p-3 bg-red-200 text-red-800 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('modules.quizzes.store', $module->id) }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block mb-1 font-medium" for="title">Judul Quiz</label>
        <input type="text" name="title" id="title"
               class="w-full border px-3 py-2 rounded"
               value="{{ old('title') }}" required>
    </div>

    <div>
        <label class="block mb-1 font-medium" for="type">Tipe Quiz</label>
        <select name="type" id="type" class="w-full border px-3 py-2 rounded" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="multiple" {{ old('type') == 'multiple' ? 'selected' : '' }}>Multiple Choice</option>
            <option value="essay" {{ old('type') == 'essay' ? 'selected' : '' }}>Essay</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium" for="description">Deskripsi (Opsional)</label>
        <textarea name="description" id="description" class="w-full border px-3 py-2 rounded">{{ old('description') }}</textarea>
    </div>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Simpan Quiz
    </button>
</form>
@endsection
