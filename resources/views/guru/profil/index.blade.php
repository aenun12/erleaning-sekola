@extends('guru.layouts.app')
@section('title', 'Profil Saya')
@section('header_title', 'Informasi Profil')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-10">

    {{-- Notifikasi Sukses (Toast Modern AlpineJS) --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
             x-transition:enter="transform ease-out duration-300 transition" 
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4" 
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" 
             x-transition:leave="transition ease-in duration-300" 
             x-transition:leave-start="opacity-100 translate-x-0" 
             x-transition:leave-end="opacity-0 translate-x-4"
             class="fixed top-20 right-6 z-[100] flex w-full max-w-sm p-4 space-x-3 text-emerald-700 bg-white border-l-4 border-emerald-500 rounded-2xl shadow-2xl shadow-emerald-200/20 items-center">
            <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="ml-3 flex-1 text-sm font-bold">{{ session('success') }}</div>
        </div>
    @endif

    {{-- KARTU UTAMA PROFIL --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/60 overflow-hidden relative">
        
        {{-- Cover / Header dengan Gradient & Pattern --}}
        <div class="h-40 bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-500 relative">
            {{-- Pola background SVG tipis agar tidak sepi --}}
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 2px, transparent 2px); background-size: 24px 24px;"></div>
        </div>
        
        <div class="px-6 sm:px-10 pb-10">
            {{-- Bagian Avatar & Tombol Edit --}}
            <div class="relative flex flex-col sm:flex-row sm:justify-between sm:items-end -mt-16 sm:-mt-16 mb-8 gap-4">
                
                {{-- Foto Profil dengan efek Glow/Shadow --}}
                <div class="relative inline-block">
                    @if($user->foto)
                        <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="w-32 h-32 rounded-full border-[6px] border-white object-cover shadow-xl bg-white relative z-10">
                    @else
                        <div class="w-32 h-32 rounded-full border-[6px] border-white bg-slate-50 flex items-center justify-center shadow-xl relative z-10">
                            <svg class="w-14 h-14 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    @endif
                    {{-- Status Dot Online --}}
                    <div class="absolute bottom-3 right-3 w-5 h-5 bg-emerald-500 border-4 border-white rounded-full z-20" title="Aktif"></div>
                </div>

                {{-- Tombol Edit --}}
                <div class="flex-shrink-0">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-slate-900/20 active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Edit Profil
                    </a>
                </div>
            </div>

            {{-- Info Nama & Role --}}
            <div class="space-y-1 mb-10">
                <div class="flex items-center gap-3">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">{{ $user->guru->nama ?? 'Nama Belum Diatur' }}</h2>
                    <span class="inline-flex items-center justify-center bg-emerald-100 text-emerald-700 p-1 rounded-full" title="Akun Terverifikasi">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </span>
                </div>
                <div class="flex items-center gap-2 text-emerald-600 font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Tenaga Pendidik / Guru
                </div>
            </div>

            {{-- Grid Mini Cards untuk Data Personal agar terlihat padat & modern --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                {{-- Card NIP --}}
                <div class="p-5 rounded-2xl border border-slate-100 bg-slate-50 flex items-start gap-4 hover:border-emerald-200 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-emerald-500 shadow-sm flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Nomor Induk Pegawai</p>
                        <p class="text-base font-extrabold text-slate-800">{{ $user->guru->nip ?? 'Belum diatur' }}</p>
                    </div>
                </div>

                {{-- Card Username --}}
                <div class="p-5 rounded-2xl border border-slate-100 bg-slate-50 flex items-start gap-4 hover:border-emerald-200 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-blue-500 shadow-sm flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Username Login</p>
                        <p class="text-base font-extrabold text-slate-800">{{ $user->username }}</p>
                    </div>
                </div>

                {{-- Card Status Akun (Tambahan Visual agar proporsional) --}}
                <div class="p-5 rounded-2xl border border-slate-100 bg-slate-50 flex items-start gap-4 hover:border-emerald-200 transition-colors md:col-span-2">
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-amber-500 shadow-sm flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Keamanan</p>
                            <p class="text-sm font-semibold text-slate-600">Akun ini dilindungi dengan sistem autentikasi.</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-4 py-2 rounded-lg transition-colors text-center">Ubah Password</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection