@extends('siswa.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto pb-12" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
    
    <nav class="flex mb-6 text-sm font-medium text-gray-500 overflow-x-auto whitespace-nowrap pb-2 hide-scrollbar" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li class="inline-flex items-center">
                <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center hover:text-blue-600 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Beranda
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <a href="{{ route('siswa.materi.index') }}" class="ml-1 md:ml-2 hover:text-blue-600 transition-colors">Mata Pelajaran</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="ml-1 md:ml-2 text-gray-400 truncate max-w-[150px] sm:max-w-xs">{{ $materi->judul }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 transition-all duration-700 ease-out transform"
         :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'">
        
        <div class="xl:col-span-8 space-y-6">
            <article class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-8 md:p-10 border-b border-gray-100 relative">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
                    <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

                    <div class="relative z-10">
                        <span class="inline-flex items-center px-3 py-1 mb-4 rounded-full text-xs font-bold bg-white text-indigo-600 border border-indigo-100 uppercase tracking-widest shadow-sm">
                            {{ $materi->mapel->nama_mapel ?? 'Mata Pelajaran' }}
                        </span>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight mb-2">
                            {{ $materi->judul }}
                        </h1>
                        <p class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Dipublikasikan pada {{ $materi->created_at->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                </div>
                
                <div class="p-6 md:p-10">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2 border-b border-gray-100 pb-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Deskripsi Materi
                    </h3>
                    <div class="prose prose-blue prose-p:text-gray-600 prose-headings:text-gray-900 max-w-none text-sm md:text-base leading-relaxed">
                        {!! nl2br(e($materi->deskripsi)) !!} 
                    </div>
                </div>

            </article>
        </div>

        <div class="xl:col-span-4">
            <div class="sticky top-24 space-y-6">
                
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-7 shadow-lg shadow-blue-900/20 text-white relative overflow-hidden group">
                    <svg class="absolute top-0 right-0 transform translate-x-4 -translate-y-4 text-white/10 w-48 h-48 group-hover:rotate-12 transition-transform duration-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                    
                    <div class="relative z-10 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4 border border-white/30">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-1">Materi Tersedia</h3>
                        <p class="text-blue-100 text-sm mb-6">Unduh file pendukung di bawah ini untuk mulai belajar.</p>

                        @if($materi->file_path)
                            <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" download class="w-full flex items-center justify-center gap-2 bg-white text-blue-700 font-extrabold py-3.5 px-4 rounded-xl shadow-md hover:bg-blue-50 hover:scale-[1.02] active:scale-95 transition-all focus:ring-4 focus:ring-blue-400">
                                <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh File Sekarang
                            </a>
                        @else
                            <div class="w-full bg-white/20 backdrop-blur-sm border border-white/30 text-white text-sm font-medium py-3.5 px-4 rounded-xl text-center">
                                Guru tidak melampirkan file
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-4">Informasi Pengajar</h3>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-blue-100 to-indigo-100 text-blue-700 flex items-center justify-center text-xl font-bold border-2 border-white shadow-md relative">
                            {{ strtoupper(substr($materi->guru->nama ?? 'G', 0, 1)) }}
                            <span class="absolute bottom-0 right-0 block w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full"></span>
                        </div>
                        <div>
                            <p class="font-extrabold text-gray-900 text-lg leading-tight">{{ $materi->guru->nama ?? 'Nama Guru' }}</p>
                            <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider mt-1">Guru Kelas</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
    /* Menyembunyikan scrollbar pada breadcrumb saat di scroll di mode HP */
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection