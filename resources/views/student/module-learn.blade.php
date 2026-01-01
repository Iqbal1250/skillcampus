@extends('layouts.app')

@section('content')
<div class=" space-y-12">

    <!-- Judul Modul -->
    <div>
        <h1 class="text-3xl font-bold text-blue-700 mb-2">
            {{ $module->title }}
        </h1>

        @if(!empty($module->description))
            <p class="text-gray-500">
                {{ $module->description }}
            </p>
        @endif
    </div>

    <!-- Konten Pembelajaran -->
    @if(!empty($module->type))
        <div class="flex justify-center mt-6">

            <!-- Wrapper mengikuti ukuran video -->
            <div class="w-full md:w-1/2 space-y-5">

                {{-- VIDEO --}}
                @if($module->type === 'video')
                    <div class="aspect-video bg-black rounded-xl overflow-hidden shadow-lg">
                        <video controls class="w-full h-full object-contain">
                            <source src="{{ asset('storage/modules/'.$module->content_url) }}" type="video/mp4">
                            Browser Anda tidak mendukung video.
                        </video>
                    </div>

                {{-- PDF --}}
                @elseif($module->type === 'pdf')
                    <iframe
                        src="{{ asset('storage/modules/'.$module->content_url) }}"
                        class="w-full h-130 rounded-xl border shadow"
                    ></iframe>

                {{-- LAINNYA --}}
                @else
                    <div class="p-4 bg-gray-100 rounded-lg">
                        <p class="text-gray-600 break-all">
                            {{ $module->content_url }}
                        </p>
                    </div>
                @endif

                <!-- Action Button -->
                <div class="flex justify-end gap-4 pt-2">
                    @php
                        $pivot = $module->users->first()?->pivot;
                        $isCompleted = $pivot?->is_completed ?? false;
                    @endphp

                    @if(!$isCompleted)
                        <form method="POST" action="{{ route('student.modules.start', $module->id) }}">
                            @csrf
                            <button class="px-6 py-3 bg-green-600 text-white rounded">
                                Selesai Belajar Modul
                            </button>
                        </form>
                    @else
                        <a href="{{ route('student.modules.quizzes', $module->id) }}"
                        class="px-6 py-3 text-lg bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Kerjakan Kuis
                        </a>
                    @endif

                    <a href="{{ route('student.modules') }}"
                    class="px-6 py-3 rounded-lg border text-lg font-bold border-gray-400
                            text-gray-600 hover:bg-gray-100 transition">
                        Kembali
                    </a>
                </div>

                {{-- Tampilkan flash message --}}
                @if(session('success'))
                    <div class="mt-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
