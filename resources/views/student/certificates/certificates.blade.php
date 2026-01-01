 @extends('layouts.app')

@section('title', 'Sertifikat Saya')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <h1 class="text-2xl font-bold">
        Sertifikat – {{ auth()->user()->name }}
    </h1>

    @forelse ($quizzes as $quiz)
        @php
            $bestScore = $quiz->attempts->max('score');
            $passingScore = $quiz->passing_score ?? 70;
            $passed = $bestScore !== null && $bestScore >= $passingScore;
        @endphp

        <div class="p-5 bg-white rounded-xl shadow flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-lg">
                    {{ $quiz->title }}
                </h2>

                <p class="text-sm text-gray-500">
                    Modul: {{ $quiz->module->title ?? '-' }}
                </p>

                @if ($bestScore !== null)
                    <p class="text-sm">
                        Nilai Terbaik:
                        <strong>{{ $bestScore }}</strong> / 100
                    </p>
                @else
                    <p class="text-sm text-red-500">
                        Belum pernah mengerjakan
                    </p>
                @endif
            </div>

            <div>
                @if ($passed)
                    <a href="{{ route('student.certificates.show', $quiz->id) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Lihat Sertifikat
                    </a>
                @else
                    <button disabled
                        class="px-4 py-2 bg-gray-300 text-gray-600 rounded-lg cursor-not-allowed">
                        Belum Lulus
                    </button>
                @endif
            </div>
        </div>
    @empty
        <p class="text-gray-500">
            Belum ada sertifikat tersedia.
        </p>
    @endforelse

</div>
@endsection
