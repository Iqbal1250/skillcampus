@extends('layouts.app')

@section('content')
<div class="flex justify-center min-h-screen items-start bg-gray-100 p-6 pt-12">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-lg">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">Edit Profil Pengguna</h1>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <!-- Nama -->
            <div>
                <label class="block text-gray-700 text-2xl font-semibold mb-1">Nama Akun</label>
                <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                       class="w-full border border-gray-300 text-2xl rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                @error('full_name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 text-2xl font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border border-gray-300 text-2xl italic rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none">
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto Profil -->
            <div>
                <label class="block text-gray-700 text-2xl font-semibold mb-1">
                    Foto Profil
                </label>

                <input type="file"
                    name="profile_image"
                    accept="image/*"
                    class="w-full border border-gray-300 text-xl rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none">

                @error('profile_image')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-700 text-2xl font-semibold mb-1">Password</label>
                <input type="password" name="password" placeholder="xxxxxxxx"
                    class="w-full border border-gray-300 text-2xl rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none">
            </div>

            <!-- Konfirmasi Password (Opsional) -->
            <div>
                <label class="block text-gray-700 text-2xl font-semibold mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="xxxxxxxx"
                    class="w-full border border-gray-300 text-2xl rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none">
            </div>

            <!-- Submit -->
            <div class="flex justify-between mt-4">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white text-xl rounded-xl hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('profile.show') }}" 
                   class="px-6 py-2 bg-gray-300 text-gray-800 text-xl rounded-xl hover:bg-gray-400 transition">
                   Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
