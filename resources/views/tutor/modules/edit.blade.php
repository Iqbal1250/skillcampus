@extends('layouts.app')

@section('title', 'Edit Module')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Modul</h1>

    <form action="{{ route('tutor.modules.update', $module) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- COURSE --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Kursus</label>
            <select name="course_id" class="w-full border rounded p-2" required>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}"
                        {{ old('course_id', $module->course_id) == $course->id ? 'selected' : '' }}>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TITLE --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Judul Modul</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $module->title) }}"
                   class="w-full border rounded p-2"
                   required>
        </div>

        {{-- TYPE --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Tipe Konten</label>
            <select name="type" id="type"
                    class="w-full border rounded p-2"
                    required>
                @foreach (['video','pdf','text'] as $type)
                    <option value="{{ $type }}"
                        {{ old('type', $module->type) == $type ? 'selected' : '' }}>
                        {{ strtoupper($type) }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- CONTENT URL (NAMA FILE) --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">
                Nama File (tanpa ekstensi)
            </label>
            <input type="text"
                   name="content_url"
                   value="{{ old('content_url', pathinfo($module->content_url, PATHINFO_FILENAME)) }}"
                   class="w-full border rounded p-2"
                   placeholder="contoh: Routing_dan_Controller">
            <p class="text-sm text-gray-500 mt-1">
                Digunakan sebagai nama file saat upload baru.
            </p>
        </div>

        {{-- FILE UPLOAD --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">
                Upload File Baru (opsional)
            </label>

            <input type="file"
                   name="content_file"
                   id="content_file"
                   accept="video/mp4,application/pdf"
                   class="w-full border rounded p-2">

            @if($module->content_url)
                <p class="text-sm text-gray-500 mt-2">
                    File saat ini:
                    <strong>{{ $module->content_url }}</strong>
                </p>
            @endif
        </div>

        {{-- PREVIEW FILE LAMA --}}
        @if($module->type === 'video' && $module->content_url)
            <div class="mb-6">
                <p class="font-medium mb-2">Preview Video Saat Ini</p>
                <div class="aspect-video rounded-xl overflow-hidden shadow bg-black">
                    <video controls class="w-full h-full object-contain">
                        <source src="{{ asset('storage/modules/'.$module->content_url) }}"
                                type="video/mp4">
                    </video>
                </div>
            </div>
        @endif

        {{-- PREVIEW FILE BARU --}}
        <div id="videoPreview"
             class="hidden mb-6 aspect-video rounded-xl overflow-hidden shadow bg-black">
            <video controls class="w-full h-full object-contain"></video>
        </div>

        {{-- ORDER --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Order Index</label>
            <input type="number"
                   name="order_index"
                   value="{{ old('order_index', $module->order_index) }}"
                   class="w-full border rounded p-2">
        </div>

        {{-- DURATION --}}
        <div class="mb-4">
            <label class="block font-medium mb-1">Durasi (detik)</label>
            <input type="number"
                   name="duration"
                   value="{{ old('duration', $module->duration) }}"
                   class="w-full border rounded p-2">
        </div>

        {{-- REQUIRED --}}
        <div class="mb-6 flex items-center gap-2">
            <input type="checkbox"
                   name="is_required"
                   value="1"
                   {{ old('is_required', $module->is_required) ? 'checked' : '' }}>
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
                Update Modul
            </button>
        </div>
    </form>

</div>

{{-- PREVIEW SCRIPT --}}
<script>
document.getElementById('content_file').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const preview = document.getElementById('videoPreview');
    const video = preview.querySelector('video');

    if (file && file.type.startsWith('video')) {
        video.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
        video.src = '';
    }
});
</script>
@endsection
