@extends('guru.layouts.app')
@section('title', 'Manajemen Tugas')
@section('header_title', 'Daftar Penugasan Siswa')

@section('content')
{{-- Bungkus seluruh konten dengan x-data untuk state Modal Delete --}}
<div class="space-y-6" x-data="{ showDeleteModal: false, deleteActionUrl: '', tugasTitle: '' }">

    {{-- Toast Notification --}}
    @if(session('success'))
        <div x-data="{ show: true, start() { setTimeout(() => { if(this.$refs.loader) this.$refs.loader.style.width = '100%'; }, 50); setTimeout(() => { this.show = false; }, 5000); } }" x-show="show" x-init="start()" x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-4" class="fixed top-20 right-6 z-[100] w-full max-w-sm bg-white rounded-2xl shadow-2xl shadow-emerald-200/20 border border-slate-100 overflow-hidden" role="alert">
            <div class="relative flex items-center p-4 pr-12">
                <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 text-emerald-600 bg-emerald-50 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-bold text-slate-800">Berhasil!</h4>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="absolute top-1/2 -translate-y-1/2 right-3 w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="h-1 w-full bg-slate-50"><div x-ref="loader" class="h-full bg-emerald-500 rounded-r-full" style="width: 0%; transition: width 5000ms linear;"></div></div>
        </div>
    @endif

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/60 shadow-sm">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Tugas Evaluasi</h2>
            <p class="text-sm text-slate-500 mt-1">Berikan tugas terukur dan pantau pengumpulan dari siswa secara real-time.</p>
        </div>
        <a href="{{ route('guru.tugas.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-semibold text-sm transition-all hover:-translate-y-0.5 shadow-lg shadow-indigo-600/30 active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Buat Tugas Baru
        </a>
    </div>

    {{-- Tabel Modern --}}
    <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200/60">
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Judul & Mapel</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Kelas</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Batas Waktu (Deadline)</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Terkumpul</th>
                        <th class="py-5 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tugas as $t)
                        @php $isExpired = now()->greaterThan($t->batas_waktu); @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-4 px-6">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $t->judul }}</p>
                                <p class="text-[11px] text-slate-500 font-medium mt-1">{{ $t->mapel->nama_mapel ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-lg border border-slate-200/60">
                                    {{ $t->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    <span class="text-sm font-bold {{ $isExpired ? 'text-red-600' : 'text-slate-700' }}">
                                        {{ $t->batas_waktu->format('d M Y') }}
                                    </span>
                                    <div class="flex items-center gap-1.5 text-[11px] font-semibold {{ $isExpired ? 'text-red-500' : 'text-emerald-600' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            @if($isExpired)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            @endif
                                        </svg>
                                        {{ $isExpired ? 'Berakhir pada ' . $t->batas_waktu->format('H:i') : 'Pukul ' . $t->batas_waktu->format('H:i') . ' WIB' }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex flex-col items-center justify-center w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100">
                                    <span class="text-sm font-extrabold text-indigo-700">{{ $t->pengumpulan_count }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-2">
                                    
                                    {{-- Tombol Periksa Tugas --}}
                                    <a href="{{ route('guru.tugas.show', $t->id) }}" class="flex items-center justify-center w-9 h-9 rounded-xl text-indigo-500 bg-indigo-50 hover:bg-indigo-500 hover:text-white transition-all duration-200" title="Periksa Tugas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </a>

                                    {{-- Tombol Edit Tugas (BARU) --}}
                                    <a href="{{ route('guru.tugas.edit', $t->id) }}" class="flex items-center justify-center w-9 h-9 rounded-xl text-amber-500 bg-amber-50 hover:bg-amber-500 hover:text-white transition-all duration-200" title="Edit Tugas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                                    </a>

                                    {{-- Tombol Delete Tugas --}}
                                    <button type="button" @click="showDeleteModal = true; deleteActionUrl = '{{ route('guru.tugas.destroy', $t->id) }}'; tugasTitle = '{{ htmlspecialchars($t->judul, ENT_QUOTES) }}'" class="flex items-center justify-center w-9 h-9 rounded-xl text-red-500 bg-red-50 hover:bg-red-500 hover:text-white transition-all duration-200" title="Hapus Tugas">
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
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"/></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Belum Ada Tugas</h3>
                                    <p class="text-xs text-slate-400 mt-1 max-w-xs">Tugas yang Anda buat akan muncul di sini. Silakan buat tugas baru untuk dikerjakan siswa.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL HAPUS --}}
    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-[99] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showDeleteModal" x-transition.opacity.duration.300ms class="fixed inset-0 transition-opacity bg-slate-900/40 backdrop-blur-sm" @click="showDeleteModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showDeleteModal" x-transition.opacity.scale.95.duration.300ms class="inline-block px-4 pt-5 pb-6 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-8 border border-slate-100">
                <div class="sm:flex sm:items-start">
                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-50 rounded-2xl sm:mx-0 sm:h-12 sm:w-12"><svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
                    <div class="mt-4 text-center sm:mt-0 sm:ml-5 sm:text-left">
                        <h3 class="text-lg font-extrabold text-slate-800">Hapus Tugas</h3>
                        <p class="text-sm text-slate-500 mt-2">Apakah Anda yakin ingin menghapus <span class="font-bold text-slate-800" x-text="tugasTitle"></span>? Data pengumpulan nilai siswa untuk tugas ini juga akan terhapus.</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-col sm:flex-row-reverse gap-3">
                    <form :action="deleteActionUrl" method="POST" class="w-full sm:w-auto">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-6 py-3 text-sm font-bold text-white bg-red-500 rounded-2xl hover:bg-red-600 transition-all active:scale-95">Ya, Hapus</button>
                    </form>
                    <button type="button" @click="showDeleteModal = false" class="w-full px-6 py-3 text-sm font-bold text-slate-600 bg-slate-50 border border-slate-200 rounded-2xl hover:bg-slate-100 transition-all active:scale-95 sm:w-auto">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection