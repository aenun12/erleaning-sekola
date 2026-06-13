@extends('guru.layouts.app')
@section('title', 'Dashboard Guru')
@section('header_title', 'Beranda Pengajar')

@section('content')
<div class="space-y-8">

    {{-- Banner Selamat Datang Ringan & Elegan --}}
    <div class="bg-indigo-900 rounded-[2rem] p-8 md:p-10 text-white shadow-2xl relative overflow-hidden border border-indigo-800">
        {{-- Efek Latar Belakang --}}
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-indigo-500 rounded-full blur-3xl opacity-30 pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-800/60 backdrop-blur text-indigo-200 rounded-lg text-[10px] font-extrabold tracking-widest uppercase border border-indigo-700 shadow-sm mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Sistem Informasi Akademik
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight leading-tight">
                Selamat Datang, {{ $guru ? $guru->nama : Auth::user()->username }}!
            </h2>
            <p class="text-indigo-100 text-sm mt-3 leading-relaxed font-medium">
                Pantau jadwal mengajar, kelola materi, periksa pengumpulan tugas, hingga berikan penilaian terbaik untuk siswa SMK Mathla'ul Anwar melalui panel terintegrasi ini.
            </p>
        </div>
    </div>

    {{-- Grid Kotak Statistik Dinamis --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Card: Total Kelas --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/60 flex items-center justify-between hover:-translate-y-1 transition-transform duration-300">
            <div class="space-y-1">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Total Kelas Diajar</p>
                <h3 class="text-3xl font-black text-slate-800">{{ str_pad($totalKelas, 2, '0', STR_PAD_LEFT) }}</h3>
                <p class="text-xs text-emerald-600 font-bold mt-1">Sesuai jadwal aktif</p>
            </div>
            <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 border border-emerald-100 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 114 0v2m-4 0h4m-4 0H5m12 0h2"/>
                </svg>
            </div>
        </div>

        {{-- Card: Total Siswa --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/60 flex items-center justify-between hover:-translate-y-1 transition-transform duration-300">
            <div class="space-y-1">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Siswa Diampu</p>
                <h3 class="text-3xl font-black text-slate-800">{{ $totalSiswa }}</h3>
                <p class="text-xs text-indigo-600 font-bold mt-1">Total peserta didik</p>
            </div>
            <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 border border-indigo-100 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        {{-- Card: Murid Nilai Tertinggi --}}
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/60 flex items-center justify-between hover:-translate-y-1 transition-transform duration-300">
            <div class="space-y-1 max-w-[65%]">
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Pencapaian Tertinggi</p>
                @if($muridPrestasi && $muridPrestasi->skor_tertinggi > 0)
                    <h3 class="text-lg font-black text-slate-800 truncate" title="{{ $muridPrestasi->nama }}">
                        {{ $muridPrestasi->nama }}
                    </h3>
                    <p class="text-xs text-amber-600 font-bold truncate">Skor Max: {{ round($muridPrestasi->skor_tertinggi) }}</p>
                @else
                    <h3 class="text-lg font-black text-slate-400">Belum Ada</h3>
                    <p class="text-xs text-slate-400 font-bold">Nilai belum diinput</p>
                @endif
            </div>
            <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-500 border border-amber-100 shadow-inner flex-shrink-0">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- Blok Utama: Jadwal Mengajar & Akses Cepat --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        {{-- Panel Kiri: Jadwal Mengajar Terdekat --}}
        <div class="xl:col-span-2 bg-white rounded-[2rem] shadow-sm border border-slate-200/60 p-6 md:p-8 flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800">Jadwal Mengajar Anda</h3>
                    <p class="text-xs text-slate-500 font-medium mt-1">Daftar agenda pembelajaran mingguan yang aktif.</p>
                </div>
                <span class="text-xs font-bold bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-xl border border-indigo-100">
                    {{ count($jadwalMengajar) }} Sesi Terjadwal
                </span>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse min-w-max">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-200/60">
                            <th class="py-4 px-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest rounded-tl-xl">Mata Pelajaran</th>
                            <th class="py-4 px-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Kelas</th>
                            <th class="py-4 px-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest rounded-tr-xl">Hari & Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($jadwalMengajar as $jadwal)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-2.5 h-2.5 rounded-full bg-indigo-500 shadow-sm group-hover:scale-125 transition-transform"></div>
                                        <span class="text-sm font-bold text-slate-800">{{ $jadwal->mapel->nama_mapel ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-flex px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-lg border border-slate-200/60">
                                        {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="text-sm font-bold text-slate-700">
                                        {{ $jadwal->hari ?? 'Senin' }} 
                                        <span class="text-[11px] text-slate-500 block font-medium mt-0.5">Periode Jam ke-{{ $jadwal->periode ?? '1' }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-600">Jadwal Masih Kosong</p>
                                        <p class="text-xs text-slate-400 mt-1">Belum ada agenda mengajar dari Administrator.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Panel Kanan: Menu Aksi Cepat (Diubah menjadi Link Langsung) --}}
        <div class="space-y-6">
            
            {{-- Shortcut: Upload Materi --}}
            <a href="{{ route('guru.materi.create') }}" class="block bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200/60 hover:border-emerald-300 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-black text-emerald-600 bg-emerald-100/50 px-2.5 py-1 rounded-lg uppercase tracking-wider border border-emerald-200/50">Jalan Pintas</span>
                </div>
                <h4 class="text-base font-extrabold text-slate-800 group-hover:text-emerald-700 transition-colors">Bagikan Materi Baru</h4>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed font-medium">Unggah file dokumen, PPT, atau referensi bahan ajar untuk kelas yang Anda ampu.</p>
                
                <div class="mt-5 flex items-center text-xs font-bold text-emerald-600 group-hover:gap-2 transition-all">
                    Buka Form Materi <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </div>
            </a>

            {{-- Shortcut: Buat Tugas --}}
            <a href="{{ route('guru.tugas.create') }}" class="block bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200/60 hover:border-indigo-300 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-500 group-hover:text-white transition-colors shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-black text-indigo-600 bg-indigo-100/50 px-2.5 py-1 rounded-lg uppercase tracking-wider border border-indigo-200/50">Jalan Pintas</span>
                </div>
                <h4 class="text-base font-extrabold text-slate-800 group-hover:text-indigo-700 transition-colors">Buat Penugasan Siswa</h4>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed font-medium">Kirim instruksi tugas atau lembar kerja lengkap dengan tenggat batas waktu (deadline).</p>
                
                <div class="mt-5 flex items-center text-xs font-bold text-indigo-600 group-hover:gap-2 transition-all">
                    Buka Form Tugas <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </div>
            </a>

        </div>

    </div>
</div>
@endsection