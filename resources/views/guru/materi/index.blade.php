@extends('guru.layouts.app')
@section('title', 'Manajemen Materi')
@section('header_title', 'Daftar Materi Pembelajaran')

@section('content')
{{-- Bungkus seluruh konten dengan x-data untuk state Modal Delete --}}
<div class="space-y-6" x-data="{ showDeleteModal: false, deleteActionUrl: '', materiTitle: '' }">

    {{-- Notifikasi Mengambang Kanan Atas (Toast Modern dengan Loading Bar) --}}
    @if(session('success'))
        <div x-data="{ 
                show: true, 
                startLoading() {
                    setTimeout(() => { if(this.$refs.loader) this.$refs.loader.style.width = '100%'; }, 50);
                    setTimeout(() => { this.show = false; }, 5000);
                } 
             }" 
             x-show="show" x-init="startLoading()" 
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-4"
             class="fixed top-20 right-6 z-[100] w-full max-w-sm bg-white rounded-2xl shadow-2xl shadow-emerald-200/20 border border-slate-100 overflow-hidden"
             role="alert">
            <div class="relative flex items-center p-4 pr-12">
                <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 text-emerald-600 bg-emerald-50 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-bold text-slate-800">Berhasil!</h4>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="absolute top-1/2 -translate-y-1/2 right-3 w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-slate-100">
                    <span class="sr-only">Tutup</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="h-1 w-full bg-slate-50">
                <div x-ref="loader" class="h-full bg-emerald-500 rounded-r-full" style="width: 0%; transition: width 5000ms linear;"></div>
            </div>
        </div>
    @endif

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/60 shadow-sm">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Materi Terunggah</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola dan pantau semua materi yang telah Anda bagikan ke siswa.</p>
        </div>
        <a href="{{ route('guru.materi.create') }}" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-2xl font-semibold text-sm transition-all hover:-translate-y-0.5 shadow-lg shadow-slate-900/20 active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Unggah Materi Baru
        </a>
    </div>

    {{-- Tabel Materi Modern --}}
    <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200/60">
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Judul Materi & File</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Mata Pelajaran</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Kelas</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tgl Diunggah</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($materis as $materi)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-4 px-6">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">{{ $materi->judul }}</p>
                                @if($materi->file_path)
                                    <div class="flex items-center gap-2 mt-1.5">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-[10px] font-bold tracking-wide uppercase bg-slate-100 text-slate-500 border border-slate-200">
                                            {{ pathinfo($materi->file_path, PATHINFO_EXTENSION) }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-sm text-slate-600 font-medium">{{ $materi->mapel->nama_mapel ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-100">
                                    {{ $materi->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-sm text-slate-500">{{ $materi->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                
                                {{-- KONTROL AKSI (Dibuat sejajar sempurna dengan Flexbox) --}}
                                <div class="flex items-center justify-end gap-2">
                                    
                                    {{-- Tombol Lihat Detail --}}
                                    <a href="{{ route('guru.materi.show', $materi->id) }}" 
                                       class="flex items-center justify-center w-9 h-9 rounded-xl text-blue-500 bg-blue-50 hover:bg-blue-500 hover:text-white transition-all duration-200" 
                                       title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('guru.materi.edit', $materi->id) }}" 
                                       class="flex items-center justify-center w-9 h-9 rounded-xl text-amber-500 bg-amber-50 hover:bg-amber-500 hover:text-white transition-all duration-200" 
                                       title="Edit Materi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>

                                    {{-- Tombol Delete --}}
                                    <button type="button" 
                                            @click="showDeleteModal = true; deleteActionUrl = '{{ route('guru.materi.destroy', $materi->id) }}'; materiTitle = '{{ htmlspecialchars($materi->judul, ENT_QUOTES) }}'" 
                                            class="flex items-center justify-center w-9 h-9 rounded-xl text-red-500 bg-red-50 hover:bg-red-500 hover:text-white transition-all duration-200" 
                                            title="Hapus Materi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Materi</h3>
                                    <p class="text-xs text-slate-400 mt-1 max-w-xs">Materi yang Anda unggah akan muncul di sini. Silakan klik tombol "Unggah Materi Baru" untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS MODERN --}}
    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-[99] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            
            {{-- Latar Gelap Blur --}}
            <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity bg-slate-900/40 backdrop-blur-sm" @click="showDeleteModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            {{-- Kotak Modal --}}
            <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block px-4 pt-5 pb-6 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-8 border border-slate-100">
                
                <div class="sm:flex sm:items-start">
                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-50 rounded-2xl sm:mx-0 sm:h-12 sm:w-12">
                        <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="mt-4 text-center sm:mt-0 sm:ml-5 sm:text-left">
                        <h3 class="text-lg font-extrabold leading-6 text-slate-800">Hapus Materi</h3>
                        <div class="mt-2">
                            <p class="text-sm text-slate-500 leading-relaxed">Apakah Anda yakin ingin menghapus <span class="font-bold text-slate-800" x-text="materiTitle"></span>? File ini tidak dapat dikembalikan lagi setelah dihapus.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 flex flex-col sm:flex-row-reverse gap-3">
                    <form :action="deleteActionUrl" method="POST" class="w-full sm:w-auto">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 text-sm font-bold text-white bg-red-500 rounded-2xl shadow-sm hover:bg-red-600 transition-all active:scale-95">Ya, Hapus Saja</button>
                    </form>
                    <button type="button" @click="showDeleteModal = false" class="w-full inline-flex justify-center items-center px-6 py-3 text-sm font-bold text-slate-600 bg-slate-50 border border-slate-200 rounded-2xl shadow-sm hover:bg-slate-100 sm:w-auto transition-all active:scale-95">Batalkan</button>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection