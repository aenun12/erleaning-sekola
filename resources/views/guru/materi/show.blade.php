@extends('guru.layouts.app')
@section('title', 'Detail Materi - ' . $materi->judul)
@section('header_title', 'Ruang Baca Materi')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    {{-- Top Bar: Tombol Kembali & Breadcrumb --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('guru.materi.index') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-emerald-600 transition-colors bg-white px-4 py-2 rounded-full border border-slate-200 hover:border-emerald-200 shadow-sm">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>
        <div class="hidden sm:flex items-center gap-2 text-xs font-medium text-slate-400">
            <span>Manajemen Materi</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-600">Detail Pembelajaran</span>
        </div>
    </div>

    {{-- Kartu Info Utama (Header Materi) --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/80 overflow-hidden relative">
        {{-- Dekorasi Latar Belakang --}}
        <div class="absolute top-0 right-0 -mt-16 -mr-16 text-emerald-50 opacity-[0.03] pointer-events-none">
            <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>

        <div class="p-8 md:p-10 relative z-10">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-8">
                
                {{-- Bagian Kiri: Judul & Metadata --}}
                <div class="flex-1 space-y-5">
                    {{-- Badges Kategori --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100/50 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            {{ $materi->mapel->nama_mapel ?? 'Mata Pelajaran Umum' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100/50 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Kelas {{ $materi->kelas->nama_kelas ?? 'Umum' }}
                        </span>
                    </div>

                    {{-- Judul --}}
                    <div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight leading-tight">
                            {{ $materi->judul }}
                        </h1>
                        <p class="text-sm font-medium text-slate-500 mt-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Diunggah pada {{ $materi->created_at->translatedFormat('d F Y • H:i') }} WIB
                        </p>
                    </div>

                    {{-- Deskripsi (Jika Ada) --}}
                    @if($materi->deskripsi)
                        <div class="pt-2">
                            <div class="bg-slate-50/50 rounded-2xl p-5 border border-slate-100">
                                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Instruksi / Catatan
                                </h3>
                                <p class="text-sm text-slate-700 leading-relaxed font-medium">
                                    {{ $materi->deskripsi }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
                
                {{-- Bagian Kanan: Aksi Cepat --}}
                <div class="flex-shrink-0 flex flex-col gap-3 w-full md:w-auto">
                    <a href="{{ asset('storage/' . $materi->file_path) }}" download class="group flex items-center justify-center gap-3 bg-slate-900 hover:bg-slate-800 text-white px-6 py-3.5 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-slate-900/20 active:scale-95">
                        <svg class="w-5 h-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh Berkas
                    </a>
                    
                    @php $ext = strtoupper(pathinfo($materi->file_path, PATHINFO_EXTENSION)); @endphp
                    <div class="flex items-center justify-center gap-2 text-xs font-semibold text-slate-400 bg-slate-50 px-4 py-2 rounded-xl border border-slate-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Format: <span class="text-slate-700">{{ $ext ?: 'Tidak Diketahui' }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- VIEWER FILE (E-LIBRARY AESTHETIC)          --}}
    {{-- ========================================== --}}
    @php 
        $extension = strtolower(pathinfo($materi->file_path, PATHINFO_EXTENSION)); 
    @endphp

    @if($materi->file_path && in_array($extension, ['pdf']))
        
        {{-- PDF READER UI --}}
        <div class="bg-slate-900 rounded-[2rem] p-2 sm:p-4 shadow-2xl border border-slate-800 relative ring-4 ring-slate-900/50">
            
            {{-- Header Ala MacOS / Web Browser --}}
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-800/60 mb-2">
                {{-- Mac Dots --}}
                <div class="flex gap-2">
                    <div class="w-3 h-3 rounded-full bg-red-500/80 shadow-inner"></div>
                    <div class="w-3 h-3 rounded-full bg-amber-500/80 shadow-inner"></div>
                    <div class="w-3 h-3 rounded-full bg-emerald-500/80 shadow-inner"></div>
                </div>
                
                {{-- Title Bar --}}
                <div class="flex items-center gap-2 px-4 py-1.5 bg-slate-800 rounded-full border border-slate-700">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="text-xs font-semibold tracking-wider text-slate-300">SMK E-Library Reader</span>
                </div>
                
                {{-- Spacer (Untuk keseimbangan flex) --}}
                <div class="w-12"></div>
            </div>

            {{-- Inner Frame (Kertas PDF) --}}
            <div class="w-full bg-[#323639] rounded-2xl overflow-hidden shadow-inner relative group">
                {{-- Animasi loading tipis saat render awal (Opsional visual) --}}
                <div class="absolute inset-0 bg-slate-800 animate-pulse pointer-events-none" style="animation-duration: 2s; animation-fill-mode: forwards; animation-iteration-count: 1;"></div>
                
                <iframe 
                    src="{{ asset('storage/' . $materi->file_path) }}#toolbar=0" 
                    class="w-full h-[70vh] min-h-[600px] border-none relative z-10"
                    title="PDF Viewer"
                ></iframe>
            </div>
        </div>

    @elseif($materi->file_path)
        
        {{-- FALLBACK UI (Untuk DOCX, PPTX, XLS, ZIP dll) --}}
        <div class="bg-gradient-to-b from-slate-800 to-slate-900 rounded-[2rem] p-12 shadow-2xl border border-slate-800 text-center flex flex-col items-center justify-center relative overflow-hidden">
            
            {{-- Aksen Latar --}}
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-indigo-500/10 blur-[100px] rounded-full pointer-events-none"></div>

            <div class="w-24 h-24 bg-slate-800/80 rounded-3xl flex items-center justify-center border border-slate-700 shadow-xl mb-6 relative z-10">
                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <div class="absolute -bottom-2 -right-2 bg-indigo-500 text-white text-[10px] font-extrabold px-2 py-1 rounded-lg border-2 border-slate-900 uppercase">
                    {{ $extension }}
                </div>
            </div>

            <h3 class="text-2xl font-extrabold text-white mb-3 relative z-10">Pratinjau Tidak Didukung</h3>
            <p class="text-sm text-slate-400 max-w-md mx-auto mb-8 relative z-10 leading-relaxed">
                Berkas dengan format <span class="font-bold text-white uppercase">{{ $extension }}</span> tidak dapat ditampilkan langsung di browser. Silakan unduh berkas untuk membuka dan membaca isinya.
            </p>
            
            <a href="{{ asset('storage/' . $materi->file_path) }}" download class="relative z-10 flex items-center gap-3 bg-emerald-500 hover:bg-emerald-400 text-slate-900 px-8 py-4 rounded-2xl font-bold text-sm transition-all shadow-[0_0_40px_rgba(16,185,129,0.3)] hover:shadow-[0_0_60px_rgba(16,185,129,0.4)] hover:-translate-y-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Berkas Sekarang
            </a>
        </div>

    @endif

</div>
@endsection