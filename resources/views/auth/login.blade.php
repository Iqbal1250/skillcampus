<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillCampus - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-linear-to-br from-blue-400 to-blue-600 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white rounded-3xl shadow-2xl p-10 w-full max-w-md transform transition-all duration-500 hover:scale-105">
        <!-- Header -->
        <div class="text-center mb-8">
            <img src="{{ asset('Logo.png') }}" alt="SkillCampus" class="w-24 h-24 mx-auto rounded-full shadow-md">
            <h1 class="text-4xl font-bold text-blue-600 mt-4">SkillCampus</h1>
            <p class="text-gray-500 mt-2">Masuk untuk melanjutkan belajar</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <!-- Email -->
            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-400"><i class="fa fa-envelope"></i></span>
                <input type="email" name="email" id="email" required
                       class="pl-10 w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                       placeholder="email@domain.com">
            </div>

            <!-- Password -->
            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-400"><i class="fa fa-lock"></i></span>
                <input type="password" name="password" id="password" required
                       class="pl-10 w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                       placeholder="********">
                <button type="button" onclick="togglePassword()"
                        class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                    <i class="fa fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <!-- Forgot Password -->
            <div class="text-right">
                <a href="{{ route('password.request') }}" class="text-blue-600 text-sm hover:underline">
                    Lupa password?
                </a>
            </div>

            <!-- Submit -->
            <div>
                <button type="submit"
                        class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl shadow-md hover:bg-blue-700 transition">
                    Login
                </button>
            </div>

            <!-- Register -->
            <p class="text-center text-gray-500 mt-4">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Register</a>
            </p>
        </form>
    </div>

    <script>
        function togglePassword() {
            const pass = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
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
