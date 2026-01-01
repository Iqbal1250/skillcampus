@extends('layouts.app')

@section('title', 'Preview Sertifikat')

@section('content')
<div class="max-w-4xl mx-auto p-10 space-y-12 bg-white rounded-xl shadow text-center">

    <h1 class="text-3xl font-bold text-blue-700 mb-6">
        Sertifikat Kelulusan
    </h1>

    <p class="text-xl mb-4">Diberikan kepada</p>

    <p class="text-2xl font-bold mb-6">
        {{ auth()->user()->full_name }}
    </p>

    <p class="text-xl mb-4">Atas keberhasilan menyelesaikan kuis</p>

    <p class="text-xl font-semibold mb-6">
        {{ $quiz->title }}
    </p>

    <p class="text-2xl font-bold text-green-600 mb-8">
        Nilai: {{ $bestScore }} / 100
    </p>

    <div class="gap-3 mt-4 flex justify-center">
        <a href="{{ route('student.certificates.preview', $quiz->id) }}"
        target="_blank"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Preview
        </a>

        <a href="{{ route('student.certificates.download', $quiz->id) }}"
        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Download PDF
        </a>
    </div>



</div>
@endsection
