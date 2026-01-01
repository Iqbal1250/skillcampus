@extends('layouts.app')
@section('title', 'Grades - Tutor Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Nilai Quiz</h1>

<div class="mb-4">
    <a href="{{ route('tutor.modules.index') }}"
       class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
       Kembali ke Modul
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

@if($results->isEmpty())
    <p>Belum ada hasil quiz yang tersedia.</p>
@else
    <table class="min-w-full bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">Student</th>
                <th class="px-4 py-2">Quiz</th>
                <th class="px-4 py-2">Nilai</th>
                <th class="px-4 py-2">Waktu Pengerjaan</th>
                <th class="px-4 py-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $result)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $result->user->name }}</td>
                <td class="px-4 py-2">{{ $result->quiz->title }}</td>
                <td class="px-4 py-2">{{ $result->score ?? '-' }}</td>
                <td class="px-4 py-2">{{ $result->submitted_at ? $result->submitted_at->format('d M Y H:i') : '-' }}</td>
                <td class="px-4 py-2 capitalize">{{ $result->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
