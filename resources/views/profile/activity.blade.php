@extends('layouts.app')

@section('title', 'Aktivitas Log')

@section('content')
<h1 class="text-4xl font-bold mb-6">Aktivitas Terbaru</h1>

<div class="space-y-4">
    @forelse($activities as $activity)
        <div class="p-4 bg-white rounded-xl shadow">
            <p class="text-gray-700">
                [{{ ucfirst($activity->activity_type) }}] {{ $activity->description }}
            </p>
            <p class="text-gray-400 text-sm mt-1">{{ $activity->timestamp->diffForHumans() }}</p>
        </div>
    @empty
        <p class="text-gray-500">Belum ada aktivitas.</p>
    @endforelse

    <div class="mt-6">
        {{ $activities->links() }}
    </div>
</div>
@endsection
