@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<div class="p-6">

    <!-- Heading & Tambah Kursus -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-700">Daftar Kursus</h1>
        <a href="{{ route('courses.create') }}" class="bg-blue-500 text-2xl italic font-bold text-white px-5 py-2 rounded-lg hover:bg-green-500 transition">
            Tambah Kursus
        </a>
    </div>

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($courses->isEmpty())
        <p class="text-gray-500">Belum ada kursus yang tersedia.</p>
    @else
        <!-- Grid Card dengan jarak lebih besar -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($courses as $course)
            <div
                class="bg-white rounded-xl border border-purple-100 shadow
                    hover:shadow-xl transition
                    flex flex-col h-full overflow-hidden">

                {{-- IMAGE --}}
                <img
                    src="{{ asset('Logo.png') }}" 
                    class="w-full h-48 object-cover shrink-0" alt="Logo">

                {{-- CONTENT --}}
                <div class="p-4 flex flex-col flex-1">

                    <h2 class="font-bold text-lg text-gray-700 mb-1">
                        {{ $course->title }}
                    </h2>

                    <p class="text-sm text-gray-500 mb-2">
                        <span class="font-semibold">Kategori:</span>
                        {{ $course->category->category_name ?? '-' }}
                    </p>

                    {{-- DESKRIPSI (DIBATASI) --}}
                    <p class="text-sm text-gray-600 line-clamp-3 mb-4">
                        {{ $course->description }}
                    </p>

                    {{-- FOOTER (SELALU DI BAWAH) --}}
                    <div class="mt-auto flex items-center justify-between gap-2">

                        {{-- ACTION --}}
                        <div class="flex gap-2">
                            <a
                                href="{{ route('courses.edit', $course->id) }}"
                                class="bg-green-500 text-white text-sm px-3 py-1.5 rounded-lg
                                    hover:bg-green-600 transition">
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course->id) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="bg-red-500 text-white text-sm px-3 py-1.5 rounded-lg
                                        hover:bg-red-600 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>

                        {{-- STATUS --}}
                        <form
                            action="{{ route('courses.updateStatus', $course->id) }}"
                            method="POST">
                            @csrf
                            @method('PATCH')
                            <select
                                name="status"
                                onchange="this.form.submit()"
                                class="text-sm border border-emerald-300 rounded-lg px-2 py-1 focus:outline-none">
                                <option value="draft" @selected($course->status === 'draft')>
                                    Draft
                                </option>
                                <option value="published" @selected($course->status === 'published')>
                                    Published
                                </option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
        </div>
    @endif
</div>
@endsection
