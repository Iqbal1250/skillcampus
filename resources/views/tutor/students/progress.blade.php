@extends('layouts.app')

@section('title', 'Progress Mahasiswa')

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">

    <!-- HEADER + BUTTON KEMBALI -->
    <div class="flex items-center justify-between">
        <h1 class="text-4xl italic font-bold text-blue-600">
           Progress Belajar {{ $student->full_name }}
        </h1>
    </div>

    <div class="bg-white rounded-lg shadow">

    <!-- TABLE WRAPPER -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-blue-100">
                <tr>
                    <th class="p-3 text-left font-semibold text-gray-700">
                        Waktu
                    </th>
                    <th class="p-3 text-left font-semibold text-gray-700">
                        Skor Rata-rata
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($progress as $row)
                    <tr class="border-t">
                        <td class="p-3 text-gray-600">
                            {{ $row->date }}
                        </td>
                        <td class="p-3 text-gray-600">
                            {{ number_format($row->avg_score, 1) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2"
                            class="p-4 text-center text-gray-500 italic">
                            tidak ada data progress belajar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ACTION FOOTER (PASTI TERLIHAT) -->
    <div class="border-t bg-gray-50 p-4 flex justify-center">
        <a href="{{ route('tutor.students.showStudent', $student->id) }}"
           class="px-6 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition">
            kembali
        </a>
    </div>
</div>

@endsection
