<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - SkillCampus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body x-data="dashboard()" x-init="init()" class="min-h-screen transition-colors duration-300 bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-200">

<div class="flex overflow-hidden">

    <!-- SIDEBAR -->
    <aside
        x-show="sidebarOpen"
        x-transition:enter="transition-transform duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        x-cloak
        class="fixed inset-y-0 left-0 w-64 bg-gray-50 dark:bg-gray-800 shadow-lg z-40"
    >
        @include('components.sidebar')
    </aside>

    <!-- OVERLAY (MOBILE) -->
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        x-transition.opacity.duration.300ms
        class="fixed inset-0 bg-black/40 z-30 md:hidden"
    ></div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col overflow-x-hidden transition-all duration-300" :class="sidebarOpen ? 'ml-64' : 'ml-0'">

        <!-- HEADER -->
        <header class="p-6 bg-white dark:bg-gray-800 shadow flex items-center justify-between transition-colors duration-300">

            <!-- KIRI: TOGGLE + TITLE -->
            <div class="flex items-center gap-6">
                <button @click="toggleSidebar()" class="bg-blue-500 text-white text-4xl px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fa fa-bars"></i>
                </button>
                <h1 class="text-4xl font-bold text-gray-700 dark:text-gray-200">Menu</h1>
            </div>

            <!-- KANAN: FORUM + PROFILE -->
            <div class="relative flex items-center gap-4">

                <!-- Menu Forum -->
                <a href="{{ route('forum.index') }}"
                   class="flex items-center gap-3 px-4 py-4 bg-blue-500 text-white rounded-lg hover:bg-blue-700 hover:scale-105 transition transform shadow-lg text-xl">
                    <span class="flex items-center justify-center w-10 h-10 bg-white text-blue-500 rounded-full">
                        <i class="fa fa-comments text-lg"></i>
                    </span>
                    <span class="font-semibold">Forum</span>
                </a>

                <!-- PROFIL -->
                <div class="relative">
                    <button @click="toggleProfile()" class="flex items-center gap-3 bg-blue-500 px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <img src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : asset('images/default-avatar.png') }}"
                             class="w-14 h-14 rounded-full object-cover border-4 border-yellow-400" alt="Foto Profil">
                        <div class="text-left leading-tight">
                            <p class="text-xl font-semibold text-white">{{ auth()->user()->full_name ?? 'User' }}</p>
                            <p class="text-xm text-gray-200">{{ ucfirst(auth()->user()->role ?? 'Role') }}</p>
                        </div>
                        <i class="fa fa-chevron-down text-sm text-white"></i>
                    </button>

                    <!-- Dropdown Menu Profil -->
                    <div
                        x-show="profileOpen"
                        @click.away="profileOpen = false"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        x-cloak
                        class="absolute right-0 mt-2 w-60 bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden z-50"
                    >
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-700 text-2xl">
                            Lihat Profil
                        </a>
                        <a href="{{ route('profile.activity') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-700 text-2xl">
                            Aktivitas Log
                        </a>

                        <!-- Pengaturan -->
                        <button @click="toggleSettings()" class="w-full text-left px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-700 flex justify-between items-center text-2xl">
                            Pengaturan
                            <i class="fa fa-chevron-down text-xs"></i>
                        </button>

                        <div x-show="settingsOpen" x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="pl-4"
                        >
                            <button @click="toggleTheme()" class="w-full text-left px-4 py-2 text-gray-700 dark:text-gray-400 hover:bg-gray-400 dark:hover:bg-gray-700 text-2xl transition-colors duration-300">
                                Tema
                            </button>

                            <a href="{{ route('settings.language') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-400 hover:bg-gray-400 dark:hover:bg-gray-700 text-2xl">
                                Bahasa
                            </a>

                            <form action="{{ route('account.delete') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-200 dark:hover:bg-red-700 text-2xl">
                                    Hapus Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="p-8 flex-1 transition-colors duration-300 bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-200">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 dark:bg-green-800 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('info'))
                <div class="bg-blue-100 text-blue-700 p-4 rounded-lg mb-6 dark:bg-blue-800 dark:text-blue-200">
                    {{ session('info') }}
                </div>
            @endif
            @yield('content')
        </main>

    </div>
</div>

<script>
function dashboard() {
    return {
        isDark: false,
        sidebarOpen: true,
        profileOpen: false,
        settingsOpen: false,

        init() {
            const theme = localStorage.getItem('theme');
            this.isDark = theme === 'dark';
            if(this.isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        },

        toggleSidebar() { this.sidebarOpen = !this.sidebarOpen; },
        toggleProfile() { this.profileOpen = !this.profileOpen; },
        toggleSettings() { this.settingsOpen = !this.settingsOpen; },

        toggleTheme() {
            this.isDark = !this.isDark;
            if(this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        },
    }
}
</script>

</body>
</html>
