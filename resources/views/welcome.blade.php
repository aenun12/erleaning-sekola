<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Learning | SMK Mathla'ul Anwar</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-slate-50 text-slate-900">

    <nav x-data="{ open: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{'bg-white/90 backdrop-blur-md shadow-sm': scrolled, 'bg-transparent': !scrolled}"
         class="fixed w-full z-50 transition-all duration-300 border-b border-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Mathla'ul Anwar" class="h-10 w-auto object-contain">
                    
                    <span class="font-bold text-xl text-slate-800 tracking-tight">SMK Mathla'ul Anwar</span>
                </div>

                <div class="hidden sm:flex sm:items-center sm:space-x-8">
                    <a href="#fitur" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Fitur</a>
                    <a href="#panduan" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Panduan</a>
                    
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-full text-white bg-blue-600 hover:bg-blue-700 shadow-sm hover:shadow-md transition-all">
                                Ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-full text-white bg-blue-600 hover:bg-blue-700 shadow-sm hover:shadow-md transition-all">
                                Masuk Portal
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80" aria-hidden="true">
            <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]" style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold text-blue-600 ring-1 ring-inset ring-blue-600/20 bg-blue-50 mb-8">
            Sistem Pembelajaran Digital Terpadu
            </div>
            <h1 class="mx-auto max-w-4xl font-extrabold text-5xl tracking-tight text-slate-900 sm:text-7xl">
                Portal E-Learning <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Masa Depan</span>
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Akses materi pelajaran, kerjakan tugas, dan pantau perkembangan akademik Anda dengan mudah dari mana saja dan kapan saja. Khusus untuk siswa/i SMK Mathla'ul Anwar.
            </p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
                <a href="{{ route('login') }}" class="rounded-full bg-blue-600 px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition transform hover:-translate-y-1">
                    Mulai Belajar Sekarang
                </a>
                <a href="#panduan" class="text-sm font-semibold leading-6 text-slate-900 flex items-center gap-2 hover:text-blue-600 transition">
                    Lihat Panduan <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </div>

    <div id="fitur" class="py-24 bg-white sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-base font-semibold leading-7 text-blue-600">Fasilitas Lengkap</h2>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Belajar Lebih Efektif & Interaktif</p>
                <p class="mt-6 text-lg leading-8 text-slate-600">Sistem E-Learning kami dirancang untuk mempermudah kegiatan belajar mengajar antara guru dan siswa secara digital.</p>
            </div>

            <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-none">
                <div class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-4">
                    
                    <div class="flex flex-col items-center text-center p-6 bg-slate-50 rounded-2xl hover:bg-blue-50 hover:shadow-lg transition duration-300">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold leading-7 text-slate-900">Materi Terstruktur</h3>
                        <p class="mt-2 text-base leading-7 text-slate-600">Akses modul, video, dan dokumen pembelajaran yang disusun rapi sesuai jadwal kelas Anda.</p>
                    </div>

                    <div class="flex flex-col items-center text-center p-6 bg-slate-50 rounded-2xl hover:bg-blue-50 hover:shadow-lg transition duration-300">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold leading-7 text-slate-900">Pengumpulan Tugas</h3>
                        <p class="mt-2 text-base leading-7 text-slate-600">Kirim jawaban dan file tugas secara online dengan batasan waktu yang transparan.</p>
                    </div>

                    <div class="flex flex-col items-center text-center p-6 bg-slate-50 rounded-2xl hover:bg-blue-50 hover:shadow-lg transition duration-300">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold leading-7 text-slate-900">Rekap Nilai Real-time</h3>
                        <p class="mt-2 text-base leading-7 text-slate-600">Pantau hasil evaluasi dan nilai ujian secara langsung melalui dashboard siswa.</p>
                    </div>

                    <div class="flex flex-col items-center text-center p-6 bg-slate-50 rounded-2xl hover:bg-blue-50 hover:shadow-lg transition duration-300">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold leading-7 text-slate-900">Presensi Digital</h3>
                        <p class="mt-2 text-base leading-7 text-slate-600">Kehadiran tercatat secara otomatis saat Anda mengakses dan mempelajari materi hari itu.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div id="panduan" class="bg-slate-50 py-24 sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl lg:mx-0">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Panduan Penggunaan</h2>
                <p class="mt-6 text-lg leading-8 text-slate-600">
                    Ikuti langkah-langkah sederhana berikut untuk mulai menggunakan sistem E-Learning SMK Mathla'ul Anwar.
                </p>
            </div>
            
            <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:max-w-none">
                <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-4">
                    
                    <div class="relative pl-16">
                        <dt class="text-base font-semibold leading-7 text-slate-900">
                            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white font-bold">
                                1
                            </div>
                            Login Akun
                        </dt>
                        <dd class="mt-2 text-base leading-7 text-slate-600">Gunakan NIS (Nomor Induk Siswa) dan password yang telah diberikan oleh pihak sekolah atau admin.</dd>
                    </div>

                    <div class="relative pl-16">
                        <dt class="text-base font-semibold leading-7 text-slate-900">
                            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white font-bold">
                                2
                            </div>
                            Cek Jadwal
                        </dt>
                        <dd class="mt-2 text-base leading-7 text-slate-600">Lihat jadwal pelajaran hari ini pada dashboard utama untuk mengetahui materi yang harus dipelajari.</dd>
                    </div>

                    <div class="relative pl-16">
                        <dt class="text-base font-semibold leading-7 text-slate-900">
                            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white font-bold">
                                3
                            </div>
                            Akses Materi
                        </dt>
                        <dd class="mt-2 text-base leading-7 text-slate-600">Buka menu materi, pelajari modul atau video yang diberikan guru. Sistem akan mencatat presensi Anda.</dd>
                    </div>

                    <div class="relative pl-16">
                        <dt class="text-base font-semibold leading-7 text-slate-900">
                            <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-white font-bold">
                                4
                            </div>
                            Kerjakan Tugas
                        </dt>
                        <dd class="mt-2 text-base leading-7 text-slate-600">Jika ada tugas, kerjakan dan unggah dokumen jawaban sebelum batas waktu (deadline) berakhir.</dd>
                    </div>

                </dl>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-slate-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex justify-center md:justify-start items-center gap-3 md:order-1">
                    
                    <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Mathla'ul Anwar" class="h-8 w-auto object-contain">
                    
                    <span class="text-slate-900 font-semibold text-lg">SMK Mathla'ul Anwar</span>
                </div>
                <div class="mt-8 md:mt-0 md:order-2">
                    <p class="text-center text-sm leading-5 text-slate-500">
                        &copy; {{ date('Y') }} SMK Mathla'ul Anwar. All rights reserved. <br class="sm:hidden">
                    </p>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>