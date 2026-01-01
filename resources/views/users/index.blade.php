@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold text-black mb-6">Daftar Pengguna Aplikasi</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($users->isEmpty())
        <p class="text-gray-500">Belum ada user yang tersedia.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2 text-center">Nomor</th>
                        <th class="px-4 py-2 text-center">Nama Akun</th>
                        <th class="px-4 py-2 text-center">Email</th>
                        <th class="px-4 py-2 text-center">Peran</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-4 py-2 text-center">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 text-center">{{ $user->fullname ?? $user->full_name }}</td>
                        <td class="px-4 py-2 text-center">{{ $user->email }}</td>
                        <td class="px-4 py-2 text-center">{{ $user->role ?? '-' }}</td>
                        <td class="px-4 py-2 flex justify-center items-center">
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition shadow">
                                    Hapus Akun
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
