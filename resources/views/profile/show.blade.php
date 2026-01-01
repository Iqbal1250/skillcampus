@extends('layouts.app')

@section('content')
<div class="flex justify-center min-h-screen items-start bg-gray-100 p-6 pt-12">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-lg">
        <h1 class="text-4xl font-bold text-blue-600 text-center mb-6">Profil {{ auth()->user()->full_name }}</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <img
        src="{{ auth()->user()->profile_image
            ? asset('storage/' . auth()->user()->profile_image)
            : asset('images/default-avatar.png') }}"
        class="w-48 h-48 rounded-full object-cover items-center mx-auto mb-6"
        alt="Foto Profil">


        <div class="mb-4">
            <h2 class="text-gray-700 text-3xl font-semibold">Nama : </h2>
            <p class="text-gray-900 italic text-3xl">{{ $user->full_name }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-700 text-3xl font-semibold">Email : </h2>
            <p class="text-gray-900 italic text-3xl">{{ $user->email }}</p>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('profile.edit') }}" 
               class="px-6 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition">
               Edit Profil
            </a>
            @php
                switch(auth()->user()->role) {
                    case 'admin':
                        $dashboardRoute = route('dashboard.admin');
                        break;
                    case 'tutor':
                        $dashboardRoute = route('tutor.dashboard');
                        break;
                    case 'student':
                        $dashboardRoute = route('student.dashboard');
                        break;
                    default:
                        $dashboardRoute = route('home'); // fallback
                }
            @endphp

            <a href="{{ $dashboardRoute }}" 
            class="px-6 py-2 bg-gray-500 text-white rounded-xl hover:bg-gray-600 transition">
            Kembali
            </a>
        </div>
    </div>
</div>
@endsection
