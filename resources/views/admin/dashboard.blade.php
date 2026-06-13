@extends('admin.layouts.app', ['activeMenu' => 'overview'])
@section('title', 'Beranda')
@section('header_title', 'Dashboard Administrator')
@section('content')
<div x-data="dashboard()" x-init="init()" class="space-y-6">

    {{-- ===== HERO BANNER ===== --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 rounded-2xl p-6 md:p-8 text-white shadow-sm">
        {{-- Background decoration --}}
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/3 w-40 h-40 bg-white/5 rounded-full translate-y-1/2 pointer-events-none"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-blue-200 text-sm font-medium mb-1">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
                <h2 class="text-2xl md:text-3xl font-bold leading-tight">
                    Selamat Datang, <span class="text-blue-200">{{ Auth::user()->username }}</span>!
                </h2>
                <p class="text-blue-100 mt-1.5 text-sm md:text-base">
                    Sistem E-Learning SMK Mathla'ul Anwar &mdash; Panel Administrator
                </p>
            </div>
            <div class="flex-shrink-0 hidden sm:flex items-center justify-center w-20 h-20 bg-white/10 rounded-2xl border border-white/20 backdrop-blur-sm">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Guru --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-indigo-300 transition-colors group flex flex-col">
            <div class="flex items-start justify-between flex-1">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Guru</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2 tabular-nums" x-text="animatedStats.guru">0</p>
                    <p class="text-xs text-slate-400 mt-1">Tenaga pengajar aktif</p>
                </div>
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl group-hover:bg-indigo-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.guru.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 flex items-center gap-1 transition-colors w-fit">
                    Kelola Guru <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Siswa --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-blue-300 transition-colors group flex flex-col">
            <div class="flex items-start justify-between flex-1">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Siswa</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2 tabular-nums" x-text="animatedStats.siswa">0</p>
                    <p class="text-xs text-slate-400 mt-1">Peserta didik terdaftar</p>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:bg-blue-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.siswa.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors w-fit">
                    Kelola Siswa <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Kelas --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 hover:border-emerald-300 transition-colors group flex flex-col">
            <div class="flex items-start justify-between flex-1">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Kelas</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2 tabular-nums" x-text="animatedStats.kelas">0</p>
                    <p class="text-xs text-slate-400 mt-1">Rombongan belajar</p>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.kelas.index') }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-800 flex items-center gap-1 transition-colors w-fit">
                    Kelola Kelas <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Admin --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 group flex flex-col">
            <div class="flex items-start justify-between flex-1">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Admin</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2 tabular-nums" x-text="animatedStats.admin">0</p>
                    <p class="text-xs text-slate-400 mt-1">Pengelola sistem</p>
                </div>
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <span class="text-xs font-medium text-slate-400 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem berjalan normal
                </span>
            </div>
        </div>

    </div>

    {{-- ===== CHART + COMPOSITION ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- Bar Chart: Pendaftaran 6 Bulan Terakhir --}}
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-slate-800">Pendaftaran Pengguna</h3>
                    <p class="text-xs text-slate-400 mt-0.5">6 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-indigo-500"></span> Guru</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-blue-400"></span> Siswa</span>
                </div>
            </div>

            {{-- Chart bars --}}
            <div class="flex items-end justify-between gap-2 h-40">
                @php
                    // Mencegah error jika array chartData kosong atau maxVal = 0
                    $maxVal = collect($chartData ?? [])->max(fn($m) => max($m['guru'] ?? 0, $m['siswa'] ?? 0));
                    $maxVal = max($maxVal, 1);
                @endphp
                @foreach($chartData ?? [] as $month)
                    @php
                        $guruH  = round((($month['guru'] ?? 0)  / $maxVal) * 100);
                        $siswaH = round((($month['siswa'] ?? 0) / $maxVal) * 100);
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-1 group">
                        <div class="w-full flex items-end justify-center gap-1 h-32">
                            {{-- Guru bar --}}
                            <div class="relative flex-1 flex flex-col items-center justify-end h-full">
                                <div class="w-full bg-indigo-500 rounded-t-md transition-all duration-700 ease-out hover:bg-indigo-600 cursor-default"
                                     style="height: {{ $guruH }}%" title="{{ $month['guru'] ?? 0 }} guru"></div>
                            </div>
                            {{-- Siswa bar --}}
                            <div class="relative flex-1 flex flex-col items-center justify-end h-full">
                                <div class="w-full bg-blue-400 rounded-t-md transition-all duration-700 ease-out hover:bg-blue-500 cursor-default"
                                     style="height: {{ $siswaH }}%" title="{{ $month['siswa'] ?? 0 }} siswa"></div>
                            </div>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">{{ $month['label'] ?? '-' }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between text-xs text-slate-400">
                <span>Total registrasi: <strong class="text-slate-600">{{ ($stats['total_guru'] ?? 0) + ($stats['total_siswa'] ?? 0) }}</strong> pengguna</span>
                <span>Maks/bulan: <strong class="text-slate-600">{{ $maxVal }}</strong></span>
            </div>
        </div>

        {{-- Donut Chart: Komposisi Pengguna --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 flex flex-col">
            <div class="mb-6">
                <h3 class="font-bold text-slate-800">Komposisi Pengguna</h3>
                <p class="text-xs text-slate-400 mt-0.5">Distribusi berdasarkan peran</p>
            </div>

            @php
                $tg = $stats['total_guru'] ?? 0;
                $ts = $stats['total_siswa'] ?? 0;
                $ta = $stats['total_admin'] ?? 0;
                $total     = max($tg + $ts + $ta, 1);
                $guruPct   = round(($tg  / $total) * 100);
                $siswaPct  = round(($ts / $total) * 100);
                $adminPct  = 100 - $guruPct - $siswaPct;

                $circ      = 251.2;
                $guruDash  = round(($tg  / $total) * $circ, 1);
                $siswaDash = round(($ts / $total) * $circ, 1);
                $adminDash = round(($ta / $total) * $circ, 1);
                $guruOff   = 0;
                $siswaOff  = -$guruDash;
                $adminOff  = -$guruDash - $siswaDash;
            @endphp

            <div class="flex-1 flex flex-col items-center justify-center">
                <div class="relative w-36 h-36">
                    <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#f1f5f9" stroke-width="16"/>
                        @if($tg > 0)
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#6366f1" stroke-width="16" stroke-dasharray="{{ $guruDash }} {{ $circ - $guruDash }}" stroke-dashoffset="{{ $guruOff }}" class="transition-all duration-1000"/>
                        @endif
                        @if($ts > 0)
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#60a5fa" stroke-width="16" stroke-dasharray="{{ $siswaDash }} {{ $circ - $siswaDash }}" stroke-dashoffset="{{ $siswaOff }}" class="transition-all duration-1000"/>
                        @endif
                        @if($ta > 0)
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#fbbf24" stroke-width="16" stroke-dasharray="{{ $adminDash }} {{ $circ - $adminDash }}" stroke-dashoffset="{{ $adminOff }}" class="transition-all duration-1000"/>
                        @endif
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-slate-800">{{ $total }}</span>
                        <span class="text-xs text-slate-400">pengguna</span>
                    </div>
                </div>

                <div class="mt-5 w-full space-y-2.5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-slate-600"><span class="w-3 h-3 rounded-full bg-indigo-500 flex-shrink-0"></span> Guru</span>
                        <span class="font-semibold text-slate-800">{{ $tg }} <span class="text-slate-400 font-normal text-xs">({{ $guruPct }}%)</span></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-slate-600"><span class="w-3 h-3 rounded-full bg-blue-400 flex-shrink-0"></span> Siswa</span>
                        <span class="font-semibold text-slate-800">{{ $ts }} <span class="text-slate-400 font-normal text-xs">({{ $siswaPct }}%)</span></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 text-slate-600"><span class="w-3 h-3 rounded-full bg-amber-400 flex-shrink-0"></span> Admin</span>
                        <span class="font-semibold text-slate-800">{{ $ta }} <span class="text-slate-400 font-normal text-xs">({{ $adminPct }}%)</span></span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ===== RECENT GURU + QUICK ACTIONS ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- Guru Terbaru --}}
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">Guru Terbaru</h3>
                    <p class="text-xs text-slate-400 mt-0.5">5 pendaftaran terakhir</p>
                </div>
                <a href="{{ route('admin.guru.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors">
                    Lihat Semua <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if(empty($guruTerbaru) || $guruTerbaru->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center py-12 text-slate-400">
                    <svg class="w-10 h-10 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-sm font-medium">Belum ada guru terdaftar</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100 flex-1">
                    @foreach($guruTerbaru as $guru)
                        <li class="flex items-center gap-4 px-6 py-3.5 hover:bg-slate-50 transition-colors">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($guru->nama, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $guru->nama }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $guru->nip }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="text-xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">
                                    {{ $guru->user->username ?? '-' }}
                                </span>
                                <p class="text-xs text-slate-400 mt-1">{{ $guru->created_at->diffForHumans() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Quick Actions --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-bold text-slate-800 mb-1">Aksi Cepat</h3>
            <p class="text-xs text-slate-400 mb-5">Navigasi ke fitur utama</p>

            <div class="space-y-3">
                <a href="{{ route('admin.guru.index') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 transition-all group">
                    <div class="w-9 h-9 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 group-hover:text-indigo-700 transition-colors">Manajemen Guru</p>
                        <p class="text-xs text-slate-400">Tambah, edit, hapus data guru</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                {{-- Tautan untuk Siswa sudah disambungkan --}}
                <a href="{{ route('admin.siswa.index') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50 transition-all group">
                    <div class="w-9 h-9 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-blue-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 group-hover:text-blue-700 transition-colors">Manajemen Siswa</p>
                        <p class="text-xs text-slate-400">Tambah, edit, hapus data siswa</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                {{-- Tautan untuk Kelas sudah disambungkan --}}
                <a href="{{ route('admin.kelas.index') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50 transition-all group">
                    <div class="w-9 h-9 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 group-hover:text-emerald-700 transition-colors">Manajemen Kelas</p>
                        <p class="text-xs text-slate-400">Atur rombongan belajar</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                {{-- Tautan untuk Mata Pelajaran sudah disambungkan --}}
                <a href="{{ route('admin.mapel.index') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-amber-300 hover:bg-amber-50 transition-all group">
                    <div class="w-9 h-9 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-amber-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 group-hover:text-amber-700 transition-colors">Mata Pelajaran</p>
                        <p class="text-xs text-slate-400">Kelola kurikulum & mapel</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-amber-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
function dashboard() {
    return {
        animatedStats: { guru: 0, siswa: 0, kelas: 0, admin: 0 },

        init() {
            this.animateCounter('guru',  {{ $stats['total_guru'] ?? 0 }});
            this.animateCounter('siswa', {{ $stats['total_siswa'] ?? 0 }});
            this.animateCounter('kelas', {{ $stats['total_kelas'] ?? 0 }});
            this.animateCounter('admin', {{ $stats['total_admin'] ?? 0 }});
        },

        animateCounter(key, target) {
            if (target === 0) return;
            const duration = 1000;
            const steps    = 40;
            const step     = target / steps;
            let current    = 0;
            const interval = setInterval(() => {
                current += step;
                if (current >= target) {
                    this.animatedStats[key] = target;
                    clearInterval(interval);
                } else {
                    this.animatedStats[key] = Math.floor(current);
                }
            }, duration / steps);
        },
    };
}
</script>
@endpush

@endsection