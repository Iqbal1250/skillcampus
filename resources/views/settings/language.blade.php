@extends('layouts.app')

@section('title', 'Pengaturan Bahasa')

@section('content')
<div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow transition-colors duration-300 max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Pengaturan Bahasa</h1>
    <p class="text-gray-700 dark:text-gray-300 mt-2">Pilih bahasa aplikasi:</p>

    <form action="{{ route('settings.language.update') }}" method="POST" class="mt-4">
        @csrf

        <div class="flex gap-4">
            <label class="flex items-center gap-2">
                <input type="radio" name="language" value="id" class="form-radio" {{ session('locale', 'id') == 'id' ? 'checked' : '' }}>
                Bahasa Indonesia
            </label>

            <label class="flex items-center gap-2">
                <input type="radio" name="language" value="en" class="form-radio" {{ session('locale') == 'en' ? 'checked' : '' }}>
                English
            </label>
        </div>

        <button type="submit" 
                class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Simpan
        </button>
    </form>
</div>
@endsection
