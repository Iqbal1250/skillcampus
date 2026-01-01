@php
    $currentRoute = Route::currentRouteName();
    $role = auth()->user()->role;
@endphp

<aside
    class="w- shrink-0 h-screen bg-lime border-r border-gray-200
           flex flex-col shadow-lg">

    <!-- Logo -->
    <div class="flex items-center gap-3 px-4 py-6 border-b">
        <img src="{{ asset('Logo.png') }}" class="w-12 h-12 object-contain">
        <span class="font-bold text-blue-600 italic text-2xl">
            SkillCampus
        </span>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-4 py-6 space-y-2 text-2xl font-medium">

        {{-- Home --}}
            <a href="
                @if($role === 'admin')
                    {{ route('dashboard.admin') }}
                @elseif($role === 'tutor')
                    {{ route('tutor.dashboard') }}
                @else
                    {{ route('student.dashboard') }}
                @endif
            "
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-teal-100
                {{ str_contains($currentRoute, 'dashboard') ? 'bg-blue-50 text-blue-700' : 'text-blue-700' }}">
                <i class="fa fa-home w-4"></i>
                Dashboard
            </a>

        {{-- ADMIN --}}
        @if($role === 'admin')
            <a href="{{ route('courses.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-purple-100
                      {{ str_contains($currentRoute, 'courses') ? 'bg-blue-50 text-blue-700' : 'text-purple-700' }}">
                <i class="fa fa-book-open w-4"></i>
                Kursus
            </a>

            <a href="{{ route('users.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-green-100
                      {{ str_contains($currentRoute, 'users') ? 'bg-blue-50 text-blue-700' : 'text-purple-700' }}">
                <i class="fa fa-users w-4"></i>
                Pengguna
            </a>
        @endif

        {{-- TUTOR --}}
        @if($role === 'tutor')

            <a href="{{ route('tutor.explore') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg
                      hover:bg-indigo-50
                      {{ str_contains($currentRoute, 'explore') ? 'bg-indigo-50 text-purple-700' : 'text-purple-700' }}">
                <i class="fa fa-search w-4"></i>
                Explore
            </a>

            {{-- Konten Saya --}}
            <div x-data="{ open: {{ str_contains($currentRoute,'modules') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-yellow-50">
                    <span class="flex items-center gap-3">
                        <i class="fa fa-folder-open w-4"></i>
                        Konten Saya
                    </span>
                    <i class="fa fa-chevron-down text-xs"></i>
                </button>

                <div x-show="open" x-transition class="ml-6 mt-2 space-y-1">
                    <a href="{{ route('tutor.modules.index') }}"
                       class="block px-3 py-1 rounded hover:bg-blue-50">
                        Modul
                    </a>
                </div>
            </div>

            <a href="{{ route('tutor.grades.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-pink-50">
                <i class="fa fa-clipboard-check w-4"></i>
                Penilaian
            </a>

            <a href="{{ route('tutor.students.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-teal-50">
                <i class="fa fa-user-graduate w-4"></i>
                Mahasiswa
            </a>

        @endif

        {{-- STUDENT --}}
        @if($role === 'student')

            <a href="{{ route('student.explore') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-100
                    {{ str_contains($currentRoute, 'explore') ? 'bg-blue-50 text-blue-700' : 'text-indigo-700' }}">
                <i class="fa fa-search w-4"></i>
                Explore Kursus
            </a>

            <a href="{{ route('student.courses.my') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-green-100
                    {{ str_contains($currentRoute, 'courses') ? 'bg-blue-50 text-blue-700' : 'text-green-700' }}">
                <i class="fa fa-book w-4"></i>
                Kursus Saya
            </a>

            <a href="{{ route('student.modules') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-orange-100
                    {{ str_contains($currentRoute, 'modules') ? 'bg-blue-50 text-blue-700' : 'text-green-700' }}">
                <i class="fa fa-folder-open w-4"></i>
                Modul & Materi
            </a>

           <a href="{{ route('student.quizzes') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-teal-100
                    {{ str_contains($currentRoute, 'quizzes') ? 'bg-blue-50 text-blue-700' : 'text-teal-700' }}">
                <i class="fa fa-clipboard-list w-4"></i>
                Kuis & Tugas
            </a>


            <a href="{{ route('student.progress') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-yellow-100
                    {{ str_contains($currentRoute, 'progress') ? 'bg-blue-50 text-blue-700' : 'text-teal-700' }}">
                <i class="fa fa-chart-line w-4"></i>
                Progres Belajar
            </a>

            <a href="{{ route('student.grades') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-purple-100
                    {{ str_contains($currentRoute, 'grades') ? 'bg-blue-50 text-blue-700' : 'text-black' }}">
                <i class="fa fa-award w-4"></i>
                Nilai
            </a>

            <a href="{{ route('student.certificates') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-blue-100
                    {{ request()->routeIs('student.certificates*') ? 'bg-blue-50 text-blue-700' : 'text-black' }}">
                <i class="fa fa-certificate w-4"></i>
                Sertifikat
            </a>


        @endif

    </nav>

    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}" class="p-4 border-t">
        @csrf
        <button
            class="w-full flex items-center gap-3 px-3 py-2 rounded-lg
                   bg-blue-600 text-white text-2xl hover:bg-blue-700 transition">
            <i class="fa fa-right-from-bracket w-4"></i>
            Keluar
        </button>
    </form>
</aside>
