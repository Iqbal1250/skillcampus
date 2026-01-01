<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillCampus - Selamat Datang</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Background RGB light animated */
        body {
            background: linear-gradient(
                270deg,
                rgb(240, 249, 255),
                rgb(236, 253, 245),
                rgb(254, 249, 195),
                rgb(245, 243, 255)
            );
            background-size: 600% 600%;
            animation: gradientBG 18s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .btn-animate {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-animate:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen font-sans px-6">

<div class="bg-white rounded-3xl shadow-2xl max-w-7xl w-full p-16 flex flex-col md:flex-row items-center gap-16">

    <!-- KIRI -->
    <div class="flex-1 text-center md:text-left space-y-8">
        <h1 class="text-6xl italic font-extrabold text-blue-800 tracking-tight">
            SkillCampus
        </h1>

        <p class="text-lg text-gray-600 leading-relaxed max-w-xl">
            Platform pembelajaran online untuk mahasiswa yang ingin meningkatkan
            keterampilan akademik dan profesional secara terstruktur dan terukur.
        </p>

        <div class="flex flex-col sm:flex-row gap-6 justify-center md:justify-start">
            <a href="{{ route('login') }}"
               class="btn-animate px-10 py-4 bg-blue-600 text-white text-lg font-semibold rounded-xl hover:bg-blue-700">
                Masuk
            </a>
            <a href="{{ route('register') }}"
               class="btn-animate px-10 py-4 bg-green-500 text-white text-lg font-semibold rounded-xl hover:bg-green-600">
                Daftar
            </a>
        </div>

        <div class="pt-6 text-sm text-gray-500 space-y-2">
            <p>Belum punya akun? Daftar sekarang dan mulai belajar.</p>
             <p>Jangan lewatkan kesempatan untuk mengembangkan keterampilan Kamu!</p>
            <p>version 1.0</p>
            <p class="mt-2">&copy; SITE'22 Computer Science.</p>
            <p class="text-xs italic">developed by Aikyu.</p>
        </div>
    </div>

    <!-- KANAN -->
    <div class="flex-1 flex flex-col items-center gap-10">

        <!-- Logo -->
        <img src="{{ asset('Logo.png') }}" 
             alt="SkillCampus"
             class="w-48 h-48 animate-soft-pulse">

        <!-- Feature Slider -->
        <div class="bg-blue-50 rounded-2xl p-10 shadow-lg w-80 text-center space-y-6">
            <h2 class="text-xl font-bold text-blue-700">
                Fitur Unggulan
            </h2>
            <p id="feature" class="text-gray-700 text-base">
                Belajar interaktif dengan modul lengkap
            </p>
        </div>

    </div>
</div>

<script>
    const features = [
        'Belajar interaktif dengan modul lengkap',
        'Tugas dan kuis online untuk evaluasi',
        'Pantau progres dan capaian belajar',
        'Sertifikat resmi setelah menyelesaikan kursus'
    ];

    let current = 0;
    const featureEl = document.getElementById('feature');

    setInterval(() => {
        current = (current + 1) % features.length;
        featureEl.textContent = features[current];
    }, 3500);
</script>

</body>
</html>
