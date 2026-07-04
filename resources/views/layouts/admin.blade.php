<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }"
      :class="{ 'dark': darkMode }" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CV-KITA Admin Dashboard — Kelola pengguna dan pantau statistik aplikasi">
    <title>Admin — @yield('title', 'Dashboard') | CV-KITA</title>

    {{-- Tailwind CSS dengan Dark Mode --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f4ff', 100: '#e0e9ff', 200: '#c7d7fe',
                            300: '#a5b9fc', 400: '#818cf8', 500: '#6366f1',
                            600: '#4f46e5', 700: '#4338ca', 800: '#3730a3', 900: '#312e81',
                        }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-brand { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); }
        .sidebar-item { @apply flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200; }
        .sidebar-item:hover { @apply bg-white/10; }
        .sidebar-item.active { @apply bg-white/20 text-white shadow-sm; }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-100 dark:bg-slate-900 text-slate-800 dark:text-slate-100 min-h-screen transition-colors duration-300">

<div class="flex min-h-screen">

    {{-- ===== SIDEBAR ADMIN ===== --}}
    <aside class="gradient-brand w-64 min-h-screen flex flex-col shadow-2xl flex-shrink-0" x-show="sidebarOpen">
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-6 border-b border-white/20">
            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-sm">CV</span>
            </div>
            <div>
                <span class="text-white font-bold text-lg block leading-none">CV-KITA</span>
                <span class="text-white/60 text-xs">Admin Panel</span>
            </div>
        </div>

        {{-- Menu navigasi --}}
        <nav class="flex-1 px-3 py-4 space-y-1">
            <p class="text-white/40 text-xs font-semibold uppercase px-4 mb-2 tracking-wider">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-item text-white/90 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="sidebar-item text-white/90 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Manajemen User
            </a>

            <p class="text-white/40 text-xs font-semibold uppercase px-4 mb-2 mt-4 tracking-wider">Akun</p>

            <a href="{{ route('cv-builder.index') }}" class="sidebar-item text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                CV Builder
            </a>
        </nav>

        {{-- Info user yang login --}}
        <div class="px-4 py-4 border-t border-white/20">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/20 rounded-full flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                    <p class="text-white/50 text-xs truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 bg-white/10 hover:bg-white/20 text-white/90 text-xs font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== KONTEN UTAMA ===== --}}
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">

        {{-- Header atas --}}
        <header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 px-6 py-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-4">
                {{-- Toggle sidebar --}}
                <button @click="sidebarOpen = !sidebarOpen"
                        class="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Judul halaman --}}
                <div>
                    <h1 class="text-lg font-bold text-slate-800 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400">@yield('page-subtitle', 'Selamat datang di panel admin CV-KITA')</p>
                </div>
            </div>

            {{-- Toggle Dark Mode --}}
            <div class="flex items-center gap-3">
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                        class="relative w-12 h-6 rounded-full transition-colors duration-300 focus:outline-none"
                        :class="darkMode ? 'bg-indigo-600' : 'bg-slate-300'"
                        id="dark-mode-toggle"
                        aria-label="Toggle dark mode">
                    <span class="absolute top-1 w-4 h-4 bg-white rounded-full shadow transition-transform duration-300"
                          :class="darkMode ? 'translate-x-7' : 'translate-x-1'"></span>
                </button>
                <span class="text-xs text-slate-500 dark:text-slate-400" x-text="darkMode ? '🌙 Dark' : '☀️ Light'"></span>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="mx-6 mt-4" id="flash-success">
            <div class="bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-300 px-4 py-3 rounded-xl flex items-center gap-3">
                <span>✅</span>
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-emerald-600 hover:text-emerald-800">✕</button>
            </div>
        </div>
        @endif
        @if(session('error'))
        <div class="mx-6 mt-4" id="flash-error">
            <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 px-4 py-3 rounded-xl flex items-center gap-3">
                <span>❌</span>
                <span class="text-sm font-medium">{{ session('error') }}</span>
                <button onclick="document.getElementById('flash-error').remove()" class="ml-auto text-red-600">✕</button>
            </div>
        </div>
        @endif

        {{-- Konten halaman --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- Alpine.js --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    setTimeout(() => {
        document.getElementById('flash-success')?.remove();
        document.getElementById('flash-error')?.remove();
    }, 5000);
</script>

@stack('scripts')
</body>
</html>
