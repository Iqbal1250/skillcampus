@extends('layouts.app')

@section('title', 'Create Module')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">

    <h1 class="text-2xl font-bold mb-6">Buat Modul</h1>

    <form action="{{ route('tutor.modules.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        {{-- COURSE --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Kursus</label>
            <select name="course_id" class="w-full border rounded p-2" required>
                <option value="">-- Pilih Kursus --</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}"
                        {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- TITLE --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Judul Modul</label>
            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   class="w-full border rounded p-2"
                   required>
            @error('title') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- TYPE --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Tipe Konten</label>
            <select name="type" id="type"
                    class="w-full border rounded p-2"
                    required>
                <option value="video">Video</option>
                <option value="pdf">PDF</option>
                <option value="text">Text</option>
            </select>
        </div>

        {{-- CONTENT URL (NAMA FILE) --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">
                Nama File (tanpa ekstensi)
            </label>
            <input type="text"
                   name="content_url"
                   value="{{ old('content_url') }}"
                   class="w-full border rounded p-2"
                   placeholder="contoh: Routing_dan_Controller">
            <p class="text-sm text-gray-500 mt-1">
                Digunakan sebagai nama file saat upload.
            </p>
            @error('content_url') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- FILE UPLOAD --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">
                Upload File (Video / PDF)
            </label>
            <input type="file"
                   name="content_file"
                   id="content_file"
                   accept="video/mp4,application/pdf"
                   class="w-full border rounded p-2">

            @error('content_file')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            {{-- PREVIEW VIDEO --}}
            <div id="videoPreview"
                 class="hidden mt-4 aspect-video w-full rounded-xl overflow-hidden shadow bg-black">
                <video controls class="w-full h-full object-contain"></video>
            </div>
        </div>

        {{-- ORDER --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Order Index</label>
            <input type="number"
                   name="order_index"
                   value="{{ old('order_index', 0) }}"
                   class="w-full border rounded p-2">
        </div>

        {{-- DURATION --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Durasi (detik)</label>
            <input type="number"
                   name="duration"
                   value="{{ old('duration') }}"
                   class="w-full border rounded p-2">
        </div>

        {{-- REQUIRED --}}
        <div class="mb-6 flex items-center gap-2">
            <input type="checkbox"
                   name="is_required"
                   value="1"
                   {{ old('is_required') ? 'checked' : '' }}>
            <label>Wajib diikuti</label>
        </div>

        {{-- ACTION --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('tutor.modules.index') }}"
               class="px-4 py-2 border rounded">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded">
                Simpan Modul
            </button>
        </div>

    </form>

</div>

{{-- PREVIEW SCRIPT --}}
<script>
document.getElementById('content_file').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const previewWrapper = document.getElementById('videoPreview');
    const video = previewWrapper.querySelector('video');

    if (file && file.type.startsWith('video')) {
        video.src = URL.createObjectURL(file);
        previewWrapper.classList.remove('hidden');
    } else {
        previewWrapper.classList.add('hidden');
        video.src = '';
    }
});
</script>
@endsection
