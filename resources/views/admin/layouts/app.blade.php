<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - E-Learning</title>
    {{-- Favicon / tab icon (multiple link types + cache-bust query to help browsers refresh) --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smk.png') }}?v=2" />
    <link rel="shortcut icon" href="{{ asset('images/logo-smk.png') }}?v=2" />
    <link rel="icon" sizes="32x32" href="{{ asset('images/logo-smk.png') }}?v=2" />
    <link rel="apple-touch-icon" href="{{ asset('images/logo-smk.png') }}?v=2" />
    {{-- Fallback to root favicon.ico if browser prefers it (optional file: public/favicon.ico) --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Body locked to viewport height; sidebar and header are fixed. Only <main> scrolls. --}}
<body class="h-screen bg-slate-100 font-sans antialiased overflow-hidden" x-data="{ sidebarOpen: window.innerWidth >= 1024, profileDropdown: false, openMenu: '{{ $activeMenu ?? null }}' }">

    {{-- ===== SIDEBAR (fixed left) ===== --}}
    @include('admin.layouts.sidebar')

    {{-- ===== BACKDROP UNTUK MOBILE (when sidebar is open) ===== --}}
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"
        @click="sidebarOpen = false"
        style="display: none;"
    ></div>

    {{-- ===== HEADER (fixed top) ===== --}}
    @include('admin.layouts.header')

    {{-- ===== MAIN: only scrollable area ===== --}}
    <main :class="sidebarOpen ? 'lg:left-[260px]' : 'lg:left-0'" class="fixed top-16 left-0 right-0 bottom-0 overflow-y-auto overflow-x-hidden p-6 outline-none">
        <div class="max-w-7xl w-full mx-auto space-y-6">
            @yield('content')
        </div>
    </main>

    {{-- Global logout modal (listens for open-logout-modal event) --}}
    <div x-data="{ showLogout: false }"
         x-on:open-logout-modal.window="showLogout = true"
         x-show="showLogout"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display:none">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showLogout = false"></div>
        <div class="bg-white rounded-2xl shadow-2xl p-5 z-10 w-full max-w-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-2">Konfirmasi Keluar</h3>
            <p class="text-sm text-slate-500 mb-4">Apakah Anda yakin ingin keluar dari aplikasi?</p>
            <div class="flex gap-3">
                <button @click="showLogout = false" class="flex-1 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl text-sm font-semibold">Batal</button>
                <form id="globalLogoutForm" method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>