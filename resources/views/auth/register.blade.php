<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillCampus - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-blue-100 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white rounded-3xl shadow-2xl p-10 w-full max-w-lg transform transition-all duration-500 hover:scale-105 relative">
        
        <!-- Logo Animasi Pulse -->
        <div class="absolute -top-12 left-1/2 transform -translate-x-1/2">
            <img src="{{ asset('Logo.png') }}" alt="SkillCampus" class="w-24 h-24 animate-pulse rounded-full shadow-lg bg-white p-2">
        </div>

        <!-- Form -->
        <div class="mt-16 text-center">
            <h1 class="text-3xl font-bold text-blue-600 mb-2">Daftar SkillCampus</h1>
            <p class="text-gray-500 mb-6">Buat akun untuk mulai belajar</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-5 text-left">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="full_name" class="block text-gray-700 font-semibold mb-1">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fa fa-user"></i></span>
                        <input type="text" name="full_name" id="full_name" required
                               class="pl-10 w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                               placeholder="Nama Lengkap">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fa fa-envelope"></i></span>
                        <input type="email" name="email" id="email" required
                               class="pl-10 w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                               placeholder="email@domain.com">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fa fa-lock"></i></span>
                        <input type="password" name="password" id="password" required
                               class="pl-10 w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                               placeholder="********">
                        <button type="button" onclick="togglePassword('password','eyeIcon1')"
                                class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                            <i class="fa fa-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fa fa-lock"></i></span>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="pl-10 w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                               placeholder="********">
                        <button type="button" onclick="togglePassword('password_confirmation','eyeIcon2')"
                                class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                            <i class="fa fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <div>
                    <button type="submit"
                            class="w-full bg-green-500 text-white font-bold py-3 rounded-xl shadow-md hover:bg-green-600 transition">
                        Register
                    </button>
                </div>

                <!-- Link Login -->
                <p class="text-center text-gray-500 mt-3">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Login</a>
                </p>
            </form>
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const pass = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            if(pass.type === "password"){
                pass.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                pass.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>
