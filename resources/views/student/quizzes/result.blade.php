@extends('layouts.app')

@section('content')
<div class="space-y-12">

    <h1 class="text-3xl font-bold text-blue-700 mb-2">
        Hasil Quiz
    </h1>

    <p class="text-gray-500 mb-8">
        Modul: <strong>{{ $module->title }}</strong><br>
        Quiz: <strong>{{ $quiz->title }}</strong>
    </p>

    {{-- SKOR UTAMA --}}
    <div class="p-6 rounded-xl mb-6
        {{ $attempt->score >= $passMark ? 'bg-green-100' : 'bg-red-100' }}">

        <p class="text-xl font-semibold mb-2">
            Skor Anda
        </p>

        <p class="text-5xl font-bold">
            {{ $attempt->score }}
        </p>

        <p class="mt-2 font-semibold
            {{ $attempt->score >= $passMark ? 'text-green-700' : 'text-red-700' }}">
            {{ $attempt->score >= $passMark ? 'LULUS' : 'BELUM LULUS' }}
        </p>
    </div>

    {{-- RIWAYAT ATTEMPT --}}
    <div class="mb-8">
        <h2 class="text-xl font-bold mb-3">
            Riwayat Percobaan
        </h2>

        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Tanggal</th>
                    <th class="p-2 border">Skor</th>
                    <th class="p-2 border">Durasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attempts as $i => $row)
                    <tr class="text-center">
                        <td class="p-2 border">{{ $i + 1 }}</td>
                        <td class="p-2 border">
                            {{ $row->attempt_date->format('d M Y H:i') }}
                        </td>
                        <td class="p-2 border font-semibold">
                            {{ $row->score }}
                        </td>
                        <td class="p-2 border">
                            {{ $row->time_spent ? $row->time_spent.' detik' : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- AKSI --}}
    <div class="flex justify-end gap-4 pt-4">
        <a href="{{ route('student.progress', $module->id) }}"
        class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
            Lihat Progress
        </a>

        <a href="{{ route('student.modules.learn', $module->id) }}"
        class="px-6 py-3 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 transition">
            Lihat Ulang Materi
        </a>

        <a href="{{ route('student.modules.quizzes', $module->id) }}"
        class="px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
            Kerjakan Ulang
        </a>
    </div>

</div>
@endsection
