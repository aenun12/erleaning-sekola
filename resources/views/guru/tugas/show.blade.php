@extends('guru.layouts.app')
@section('title', 'Periksa Tugas - ' . $tuga->judul)
@section('header_title', 'Sistem Penilaian')

@section('content')
<div class="space-y-6">

    {{-- Top Bar Navigasi --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('guru.tugas.index') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors bg-white px-4 py-2 rounded-full border border-slate-200 hover:border-indigo-200 shadow-sm">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Tugas
        </a>
    </div>

    {{-- Toast Notification (Hijau) --}}
    @if(session('success'))
        <div x-data="{ show: true, start() { setTimeout(() => { if(this.$refs.loader) this.$refs.loader.style.width = '100%'; }, 50); setTimeout(() => { this.show = false; }, 3000); } }" x-show="show" x-init="start()" x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-4" class="fixed top-20 right-6 z-[100] w-full max-w-sm bg-white rounded-2xl shadow-2xl shadow-emerald-200/20 border border-slate-100 overflow-hidden" role="alert">
            <div class="relative flex items-center p-4 pr-12">
                <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 text-emerald-600 bg-emerald-50 rounded-full"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
                <div class="ml-3">
                    <h4 class="text-sm font-bold text-slate-800">Tersimpan!</h4>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="absolute top-1/2 -translate-y-1/2 right-3 w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="h-1 w-full bg-slate-50"><div x-ref="loader" class="h-full bg-emerald-500 rounded-r-full" style="width: 0%; transition: width 3000ms linear;"></div></div>
        </div>
    @endif

    {{-- Panel Ringkasan Tugas (Dashboard Style) --}}
    <div class="bg-indigo-900 rounded-3xl shadow-xl overflow-hidden relative border border-indigo-800">
        {{-- Pattern Aksen --}}
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500 rounded-full blur-3xl opacity-30 pointer-events-none"></div>
        
        <div class="p-8 relative z-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-800/60 backdrop-blur text-indigo-100 text-xs font-bold rounded-lg border border-indigo-700 mb-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        {{ $tuga->kelas->nama_kelas ?? 'Kelas Umum' }} - {{ $tuga->mapel->nama_mapel ?? 'Mapel Umum' }}
                    </span>
                    <h1 class="text-3xl font-extrabold tracking-tight">{{ $tuga->judul }}</h1>
                </div>
                
                @if($tuga->deskripsi)
                    <div class="bg-black/20 p-4 rounded-xl border border-white/10 max-w-2xl">
                        <p class="text-sm text-indigo-100 font-medium leading-relaxed">{{ $tuga->deskripsi }}</p>
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-3 min-w-[200px]">
                @php $isExpired = now()->greaterThan($tuga->batas_waktu); @endphp
                <div class="bg-white/10 backdrop-blur rounded-2xl p-4 border border-white/10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-indigo-300 tracking-wider">Deadline</p>
                        <p class="text-sm font-bold mt-0.5 {{ $isExpired ? 'text-red-400' : 'text-white' }}">{{ $tuga->batas_waktu->format('d M Y - H:i') }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full {{ $isExpired ? 'bg-red-500/20 text-red-400' : 'bg-emerald-500/20 text-emerald-400' }} flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                @if($tuga->file_path)
                    <a href="{{ asset('storage/' . $tuga->file_path) }}" download class="w-full flex items-center justify-center gap-2 bg-indigo-500 hover:bg-indigo-400 text-white px-4 py-3 rounded-xl font-bold text-sm transition-all shadow-lg active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh Soal
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Tabel Monitoring & Penilaian --}}
    <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden mt-8">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-800">Daftar Pengumpulan Siswa</h2>
            <div class="flex items-center gap-2">
                <span class="flex items-center gap-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Sudah Kumpul</span>
                <span class="flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-50 px-3 py-1 rounded-full"><span class="w-2 h-2 rounded-full bg-slate-300"></span>Belum Kumpul</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200/60">
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest w-10">No</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Nama Siswa / NIS</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Status / Waktu Kumpul</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">File Jawaban</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($siswas as $index => $siswa)
                        @php
                            $pengumpulan = $pengumpulans->get($siswa->id);
                            $isSubmitted = $pengumpulan ? true : false;
                            $isLate = false;
                            if($isSubmitted) {
                                $isLate = $pengumpulan->created_at->greaterThan($tuga->batas_waktu);
                            }
                            // PERBAIKAN: Mengambil data $pengumpulan->nilai->nilai (bukan angka)
                            $nilaiAngka = $pengumpulan && $pengumpulan->nilai ? $pengumpulan->nilai->nilai : null;
                        @endphp
                        
                        <tr class="hover:bg-slate-50/50 transition-colors {{ $isSubmitted ? 'bg-emerald-50/10' : '' }}">
                            <td class="py-4 px-6 text-sm font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-4 px-6">
                                <p class="text-sm font-bold text-slate-800">{{ $siswa->nama }}</p>
                                <p class="text-xs text-slate-500 font-medium">{{ $siswa->nis ?? 'NIS Tidak ada' }}</p>
                            </td>
                            
                            {{-- Status & Waktu --}}
                            <td class="py-4 px-6">
                                @if($isSubmitted)
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide {{ $isLate ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $isLate ? 'Terlambat' : 'Tepat Waktu' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 font-medium mt-1">
                                        {{ $pengumpulan->created_at->format('d/m/Y - H:i') }} WIB
                                    </p>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold text-slate-400 bg-slate-100">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Belum Mengerjakan
                                    </span>
                                @endif
                            </td>

                            {{-- File Jawaban --}}
                            <td class="py-4 px-6 text-center">
                                @if($isSubmitted && $pengumpulan->file_path)
                                    <a href="{{ asset('storage/' . $pengumpulan->file_path) }}" download class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors border border-indigo-100" title="Unduh Jawaban">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                @elseif($isSubmitted && $pengumpulan->keterangan)
                                    {{-- Jika hanya mengumpulkan teks/link (keterangan) --}}
                                    <button onclick="alert('Jawaban Teks:\n\n{{ addslashes($pengumpulan->keterangan) }}')" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 transition-colors" title="Lihat Teks Jawaban">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                                    </button>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>

                            {{-- Form Input Nilai --}}
                            <td class="py-4 px-6 text-right">
                                @if($isSubmitted)
                                    <form action="{{ route('guru.tugas.nilai', $tuga->id) }}" method="POST" class="flex items-center justify-end gap-2">
                                        @csrf
                                        <input type="hidden" name="pengumpulan_id" value="{{ $pengumpulan->id }}">
                                        
                                        <div class="relative w-20">
                                            {{-- PERBAIKAN: name="angka" diubah menjadi name="nilai" --}}
                                            <input type="number" name="nilai" min="0" max="100" value="{{ $nilaiAngka }}" required 
                                                   class="w-full text-center font-bold text-sm rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 {{ $nilaiAngka ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'bg-white text-slate-700' }}"
                                                   placeholder="0">
                                        </div>
                                        
                                        <button type="submit" class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all border border-emerald-100" title="Simpan Nilai">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-medium text-slate-400 italic">Menunggu...</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">Belum ada siswa di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection