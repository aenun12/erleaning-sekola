@extends('admin.layouts.app', ['activeMenu' => 'profil'])
@section('title', 'Edit Profil')
@section('header_title', 'Pengaturan Akun')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-in fade-in duration-500">

    {{-- Tombol Kembali --}}
    <div>
        <a href="{{ route('profile.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors group">
            <svg class="w-4 h-4 mr-1.5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Profil Saya
        </a>
    </div>
    
    {{-- KARTU 1: FORM EDIT DATA DIRI & FOTO --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <header class="px-8 pt-8 pb-4">
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Informasi Data Diri</h2>
            <p class="text-sm text-slate-500 mt-1.5">Perbarui profil Anda untuk menjaga identitas akun tetap akurat.</p>
        </header>

        <form method="post" action="{{ route('profile.update') }}" class="px-8 pb-8" enctype="multipart/form-data" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            @method('patch')

            {{-- Input Foto --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-6 p-5 bg-slate-50 rounded-2xl border border-slate-100 mb-8">
                <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white border border-slate-200 flex items-center justify-center flex-shrink-0 shadow-sm relative group">
                    @if($user->foto)
                        <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="w-full h-full object-cover">
                    @else
                        <span class="text-2xl font-black text-blue-600">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                    @endif
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
                <div class="flex-1">
                    <label for="foto" class="block text-sm font-bold text-slate-700 mb-2">Ubah Foto Profil</label>
                    <input id="foto" name="foto" type="file" accept="image/png, image/jpeg, image/jpg" 
                           class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-all cursor-pointer" />
                    <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="nama" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $user->admin->nama ?? $user->guru->nama ?? $user->siswa->nama ?? '') }}" required class="w-full rounded-xl border-slate-200 py-3 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('nama')" />
                </div>
                <div>
                    <label for="username" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-2">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required class="w-full rounded-xl border-slate-200 py-3 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('username')" />
                </div>
            </div>

            {{-- NIP (untuk Admin / Guru) --}}
            <div class="mt-6">
                <label for="nip" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-2">NIP</label>
                <input id="nip" name="nip" type="text" value="{{ old('nip', $user->admin->nip ?? $user->guru->nip ?? '') }}" class="w-full rounded-xl border-slate-200 py-3 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all" />
                <x-input-error class="mt-1.5" :messages="$errors->get('nip')" />
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-slate-100 mt-8">
                <button type="submit" :disabled="submitting" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm transition-all shadow-[0_4px_12px_rgba(37,99,235,0.2)] disabled:opacity-70 flex items-center gap-2">
                    <span x-show="!submitting">Simpan Perubahan</span>
                    <span x-show="submitting" style="display:none">Memproses...</span>
                </button>

                @if (session('status') === 'profile-updated')
                    <span x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-emerald-600 flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-50 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tersimpan!
                    </span>
                @endif
            </div>
        </form>
    </div>

    {{-- KARTU 2: FORM UBAH PASSWORD --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <header class="border-b border-slate-100 pb-5 mb-6">
            <h2 class="text-lg font-bold text-slate-800">Perbarui Kata Sandi</h2>
            <p class="text-sm text-slate-500 mt-1">Gunakan kombinasi huruf, angka, dan simbol untuk keamanan maksimal.</p>
        </header>

        <form method="post" action="{{ route('password.update') }}" class="space-y-6 max-w-xl" x-data="{ sub: false }" @submit="sub = true">
            @csrf @method('put')

            <div>
                <label for="current_password" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-2">Kata Sandi Saat Ini</label>
                <input id="current_password" name="current_password" type="password" class="w-full rounded-xl border-slate-200 py-3 text-sm focus:ring-4 focus:ring-slate-200 focus:border-slate-400 transition-all" autocomplete="current-password" />
                <x-input-error class="mt-1.5" :messages="$errors->updatePassword->get('current_password')" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-2">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" class="w-full rounded-xl border-slate-200 py-3 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all" autocomplete="new-password" />
                    <x-input-error class="mt-1.5" :messages="$errors->updatePassword->get('password')" />
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-2">Konfirmasi Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-xl border-slate-200 py-3 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all" autocomplete="new-password" />
                    <x-input-error class="mt-1.5" :messages="$errors->updatePassword->get('password_confirmation')" />
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-slate-100 mt-6">
                <button type="submit" :disabled="sub" class="px-8 py-3 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-bold text-sm transition-all shadow-sm disabled:opacity-70">
                    <span x-show="!sub">Ubah Kata Sandi</span>
                    <span x-show="sub" style="display:none">Memproses...</span>
                </button>

                @if (session('status') === 'password-updated')
                    <span x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-emerald-600 flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-50 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Kata sandi diperbarui
                    </span>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection