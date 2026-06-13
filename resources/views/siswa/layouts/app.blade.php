<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Learning SMK Mathla\'ul Anwar') }} - Siswa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Mencegah kedipan saat loading AlpineJS -->
    <style> [x-cloak] { display: none !important; } </style>
</head>
<!-- Inisialisasi Alpine ditaruh langsung di body -->
<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: false, desktopSidebarOpen: true }">
    
    <!-- Wrapper Utama -->
    <div class="flex h-screen overflow-hidden bg-gray-100">
        
        <!-- Sidebar Layout -->
        @include('siswa.layouts.sidebar')

        <!-- Main Content Wrapper -->
        <div class="flex flex-col flex-1 w-full overflow-hidden transition-all duration-300 ease-in-out">
            
            <!-- Header Layout -->
            @include('siswa.layouts.header')

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>

    </div>
</body>
</html>