@extends('admin.layouts.app', ['activeMenu' => 'profil'])
@section('title', 'Profil Saya')
@section('header_title', 'Informasi Profil')

@section('content')
<div class="max-w-4xl mx-auto">
    
    {{-- Card Profil Utama --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        {{-- Cover Banner --}}
        <div class="h-32 sm:h-40 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 relative">
            <div class="absolute inset-0 bg-white/10 pattern-grid-lg opacity-20"></div>
        </div>

        {{-- Profil Header --}}
        <div class="px-6 sm:px-10 pb-8 relative">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-12 sm:-mt-16 mb-4">
                
                {{-- Foto & Nama --}}
                <div class="flex items-end gap-5">
                    <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full border-4 border-white bg-slate-50 shadow-md flex items-center justify-center overflow-hidden flex-shrink-0 z-10">
                        @if($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl sm:text-4xl font-bold text-blue-600">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                        @endif
                    </div>
                    <div class="pb-2">
                        <h2 class="text-2xl font-bold text-slate-800 leading-tight">
                            {{ $user->admin->nama ?? $user->guru->nama ?? $user->siswa->nama ?? 'Pengguna Sistem' }}
                        </h2>
                        <p class="text-sm font-medium text-blue-600 mt-1">@<span>{{ $user->username }}</span></p>
                    </div>
                </div>

                {{-- Tombol Edit --}}
                <div class="pb-2">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-xl transition-colors shadow-sm focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Edit Profil
                    </a>
                </div>
            </div>

            {{-- Detail Informasi Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 pt-8 border-t border-slate-100">
                
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Informasi Akun</h3>
                    
                    <div class="flex flex-col">
                        <span class="text-sm text-slate-500 mb-1">Peran Akses</span>
                        <span class="font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Administrator
                        </span>
                    </div>

                    <div class="flex flex-col">
                        <span class="text-sm text-slate-500 mb-1">Status Keaktifan</span>
                        <span class="font-semibold text-slate-800 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Aktif
                        </span>
                    </div>
                    
                    <div class="flex flex-col">
                        <span class="text-sm text-slate-500 mb-1">NIP</span>
                        <span class="font-semibold text-slate-800">{{ $user->admin->nip ?? $user->guru->nip ?? '-' }}</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Keamanan Sistem</h3>
                    
                    <div class="flex flex-col">
                        <span class="text-sm text-slate-500 mb-1">Bergabung Sejak</span>
                        <span class="font-semibold text-slate-800">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                    </div>

                    <div class="flex flex-col">
                        <span class="text-sm text-slate-500 mb-1">Pembaruan Terakhir</span>
                        <span class="font-semibold text-slate-800">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection