@extends('layouts.app')
@section('title','Edit Quiz - '.$module->title)

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Quiz: {{ $quiz->title }}</h1>

<div class="mb-4">
    <a href="{{ route('tutor.modules.quizzes.index', $module->id) }}"
       class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
       Kembali ke Daftar Kuis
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

<form action="{{ route('tutor.modules.quizzes.update', [$module->id, $quiz->id]) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1 font-medium" for="title">Judul</label>
        <input type="text" name="title" id="title"
               class="w-full border px-3 py-2 rounded"
               value="{{ old('title', $quiz->title) }}" required>
    </div>

    <div>
        <label class="block mb-1 font-medium" for="type">Tipe</label>
        <select name="type" id="type" class="w-full border px-3 py-2 rounded" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="multiple" {{ old('type', $quiz->type) == 'multiple' ? 'selected' : '' }}>Multiple Choice</option>
            <option value="essay" {{ old('type', $quiz->type) == 'essay' ? 'selected' : '' }}>Essay</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium" for="description">Deskripsi</label>
        <textarea name="description" id="description" class="w-full border px-3 py-2 rounded">{{ old('description', $quiz->description) }}</textarea>
    </div>

    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
        Perbarui Kuis
    </button>
</form>
@endsection
