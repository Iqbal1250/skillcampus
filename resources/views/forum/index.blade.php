@extends('layouts.app')

@section('title', 'Forum')

@section('content')
<h1 class="text-4xl font-bold mb-6">Forum</h1>

<div class="space-y-4">
    @forelse($forums as $forum)
        <div class="p-4 bg-white rounded-xl shadow hover:bg-blue-50 transition">
            <p class="text-gray-700">{{ $forum->message }}</p>
            <p class="text-gray-400 text-sm mt-2">
                Oleh {{ $forum->user->full_name ?? 'Anonim' }} | {{ $forum->timestamp->diffForHumans() }}
            </p>
        </div>
    @empty
        <p class="text-gray-500">Belum ada pesan di forum.</p>
    @endforelse
</div>
@endsection
