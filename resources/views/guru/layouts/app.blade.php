<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - E-Learning</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased overflow-x-hidden" 
      x-data="{ sidebarOpen: window.innerWidth >= 768 }" 
      @resize.window="sidebarOpen = window.innerWidth >= 768">

    {{-- Latar Gelap Overlay untuk Layar HP (Mobile) --}}
    <div x-show="sidebarOpen" 
         style="display: none;"
         x-transition.opacity.duration.300ms
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 md:hidden cursor-pointer">
    </div>

    {{-- Sidebar Khusus Guru --}}
    @include('guru.layouts.sidebar')

    {{-- Wrapper Konten Utama (Otomatis menyesuaikan margin jika sidebar ditutup/dibuka) --}}
    <div class="transition-all duration-300 ease-in-out flex flex-col min-h-screen" 
         :class="sidebarOpen ? 'md:ml-[260px]' : 'ml-0'">
        
        {{-- Header Khusus Guru --}}
        @include('guru.layouts.header')
        
        <main class="p-6 md:p-8 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>