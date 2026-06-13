@extends('guru.layouts.app')
@section('title', 'Pengaturan Akun')
@section('header_title', 'Pengaturan Akun')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 pb-10">

    {{-- Notifikasi Sukses Update Password (Toast Modern) --}}
    @if (session('status') === 'password-updated')
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
             x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-4"
             class="fixed top-20 right-6 z-[100] flex w-full max-w-sm p-4 space-x-3 text-emerald-700 bg-white border-l-4 border-emerald-500 rounded-2xl shadow-2xl shadow-emerald-200/20 items-center">
            <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="ml-3 flex-1 text-sm font-bold">Password berhasil diperbarui!</div>
        </div>
    @endif

    {{-- KARTU 1: INFORMASI PROFIL --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-extrabold text-slate-800 tracking-tight">Informasi Profil</h3>
                <p class="text-xs text-slate-500 mt-1 font-medium">Perbarui foto, nama lengkap, dan username Anda.</p>
            </div>
            <div class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-emerald-100 text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
        </div>
        
        <div class="p-6 md:p-8">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PATCH')

                <div class="flex flex-col md:flex-row gap-8">
                    {{-- Bagian Foto Kiri --}}
                    <div class="flex-shrink-0 flex flex-col items-center">
                        <div class="relative w-32 h-32 mb-4 group cursor-pointer" onclick="document.getElementById('foto-upload').click()">
                            @if($user->foto)
                                <img src="{{ asset('storage/' . $user->foto) }}" id="preview-image" class="w-32 h-32 rounded-[2rem] object-cover border-4 border-slate-50 shadow-md group-hover:opacity-75 transition-opacity">
                            @else
                                <div id="preview-image-fallback" class="w-32 h-32 rounded-[2rem] border-4 border-slate-50 bg-slate-100 flex items-center justify-center shadow-md group-hover:bg-slate-200 transition-colors">
                                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <img src="" id="preview-image" class="w-32 h-32 rounded-[2rem] object-cover border-4 border-slate-50 shadow-md hidden">
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="bg-black/50 text-white text-[10px] font-bold px-3 py-1.5 rounded-full backdrop-blur-sm">Ubah Foto</span>
                            </div>
                        </div>
                        
                        <input id="foto-upload" name="foto" type="file" class="hidden" accept="image/*" onchange="previewFile(this)">
                        @error('foto') <span class="text-xs text-red-500 font-bold text-center">{{ $message }}</span> @enderror
                        <p class="text-[10px] text-slate-400 mt-2 font-medium">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>

                    {{-- Bagian Form Kanan --}}
                    <div class="flex-1 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" required value="{{ old('nama', $user->guru->nama ?? '') }}" class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-3 bg-slate-50/50 hover:bg-white transition-colors">
                            @error('nama') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Induk Pegawai (NIP)</label>
                                <input type="text" name="nip" value="{{ old('nip', $user->guru->nip ?? '') }}" class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-3 bg-slate-50/50 hover:bg-white transition-colors">
                                @error('nip') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Username Login <span class="text-red-500">*</span></label>
                                <input type="text" name="username" required value="{{ old('username', $user->username) }}" class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-3 bg-slate-50/50 hover:bg-white transition-colors">
                                @error('username') <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('profile.index') }}" class="px-6 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition-colors">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-emerald-500/30 active:scale-95">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KARTU 2: UBAH PASSWORD (MENGGUNAKAN BAWAAN BREEZE) --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-extrabold text-slate-800 tracking-tight">Keamanan Akun</h3>
                <p class="text-xs text-slate-500 mt-1 font-medium">Gunakan kombinasi password yang kuat demi keamanan akun Anda.</p>
            </div>
            <div class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <form method="post" action="{{ route('password.update') }}" class="space-y-6 max-w-2xl">
                @csrf
                @method('put')

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full border-slate-200 rounded-xl focus:ring-slate-800 focus:border-slate-800 text-sm py-3 bg-slate-50/50 hover:bg-white transition-colors" placeholder="••••••••">
                    @error('current_password', 'updatePassword')
                        <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Password Baru</label>
                        <input type="password" name="password" required class="w-full border-slate-200 rounded-xl focus:ring-slate-800 focus:border-slate-800 text-sm py-3 bg-slate-50/50 hover:bg-white transition-colors" placeholder="••••••••">
                        @error('password', 'updatePassword')
                            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full border-slate-200 rounded-xl focus:ring-slate-800 focus:border-slate-800 text-sm py-3 bg-slate-50/50 hover:bg-white transition-colors" placeholder="••••••••">
                        @error('password_confirmation', 'updatePassword')
                            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end pt-4">
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-slate-900/20 active:scale-95">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Script Preview Image Realtime --}}
<script>
    function previewFile(input) {
        var file = input.files[0];
        if(file){
            var reader = new FileReader();
            reader.onload = function(){
                var preview = document.getElementById('preview-image');
                var fallback = document.getElementById('preview-image-fallback');
                preview.src = reader.result;
                preview.classList.remove('hidden');
                if(fallback) fallback.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection