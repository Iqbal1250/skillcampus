@extends('layouts.app')

@section('title', 'Daftar Modul')

@section('content')
<div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-4xl italic text-center font-bold">Daftar Modul {{ auth()->user()->full_name }} </h1>

            <a href="{{ route('tutor.modules.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                + Tambah Modul
            </a>
        </div>


    @if($modules->isEmpty())
        <p>Belum ada modul yang tersedia.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($modules as $module)
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="font-bold text-lg mb-1">{{ $module->title }}</h2>
                    <p class="text-gray-500 mb-2">Course: {{ $module->course->title }}</p>
                    <p class="text-gray-600 text-sm">{{ Str::limit($module->content_url, 80) }}</p>

                   <div class="flex flex-wrap gap-x-4 gap-y-2 mt-4">

                    {{-- Kelola Quiz --}}
                    <a href="{{ route('tutor.modules.show', $module->id) }}"
                    class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition">
                        Lihat Kuis
                    </a>
                    
                    {{-- Edit Modul --}}
                    <a href="{{ route('tutor.modules.edit', $module->id) }}"
                    class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                        Edit
                    </a>

                    {{-- Hapus Modul --}}
                    <form action="{{ route('tutor.modules.destroy', $module->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus modul ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                            Hapus
                        </button>
                    </form>

                </div>

                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
