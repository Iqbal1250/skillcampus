<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SkillCampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-100 flex items-center justify-center min-h-screen font-sans">
    <div class="bg-white rounded-2xl shadow-2xl p-10 w-full max-w-lg text-center">
        <h1 class="text-2xl font-bold text-blue-600 mb-4">Lupa Password</h1>
        <p class="text-gray-500 mb-6">Masukkan email untuk menerima link reset password.</p>

        @if(session('status'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email Anda"
                   class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                   required>
            @error('email')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition">
                Kirim Link Reset
            </button>
        </form>

        <p class="mt-4 text-gray-500">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Kembali ke login</a>
        </p>
    </div>
</body>
</html>
