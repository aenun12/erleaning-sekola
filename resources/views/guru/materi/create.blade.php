@extends('guru.layouts.app')
@section('title', 'Unggah Materi Baru')
@section('header_title', 'Tambah Materi Pembelajaran')

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Notifikasi Error Mengambang (Toast) --}}
    @if($errors->any())
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 6000)" 
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed top-20 right-6 z-50 flex w-full max-w-sm p-4 space-x-3 text-slate-700 bg-white border-l-4 border-red-500 rounded-xl shadow-xl shadow-slate-200/50 items-start"
             role="alert">
            
            {{-- Ikon Warning Error --}}
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-50 rounded-lg">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            
            {{-- Teks Pesan Error --}}
            <div class="ml-3 flex-1 text-sm font-medium">
                <span class="font-bold text-red-600 block mb-1">Gagal menyimpan materi!</span>
                <ul class="list-disc list-inside text-xs text-slate-500 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            
            {{-- Tombol Silang (X) --}}
            <button type="button" @click="show = false" class="ml-auto -mx-1.5 -my-1.5 bg-white text-slate-400 hover:text-red-500 rounded-lg focus:ring-2 focus:ring-slate-300 p-1.5 hover:bg-red-50 inline-flex items-center justify-center h-8 w-8 transition-colors">
                <span class="sr-only">Tutup</span>
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
            </button>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
        
        <div class="mb-8 border-b border-slate-100 pb-5">
            <h2 class="text-xl font-bold text-slate-800">Informasi Materi</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih tujuan kelas dan mata pelajaran, lalu lampirkan file modul/materi.</p>
        </div>

        <form action="{{ route('guru.materi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Target Kelas & Mapel --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Kelas & Mata Pelajaran <span class="text-red-500">*</span></label>
                <select name="jadwal_info" required class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-2.5 bg-slate-50/50">
                    <option value="">-- Pilih Target Pembelajaran --</option>
                    @foreach($jadwals as $jadwal)
                        <option value="{{ $jadwal->kelas_id }}|{{ $jadwal->mapel_id }}">
                            Kelas: {{ $jadwal->kelas->nama_kelas }} — {{ $jadwal->mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Judul Materi --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Judul Materi <span class="text-red-500">*</span></label>
                <input type="text" name="judul" required placeholder="Contoh: Modul 1 - Pengenalan Algoritma" 
                       value="{{ old('judul') }}"
                       class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-2.5">
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi / Instruksi Tambahan</label>
                <textarea name="deskripsi" rows="3" placeholder="Tuliskan pesan atau instruksi untuk dibaca siswa..." 
                          class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm">{{ old('deskripsi') }}</textarea>
            </div>

            {{-- File Upload (Dilengkapi Preview Nama File) --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Lampirkan File <span class="text-red-500">*</span></label>
                
                {{-- State fileName diatur menggunakan Alpine.js --}}
                <div x-data="{ fileName: '' }" 
                     class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-xl transition-all"
                     :class="fileName ? 'border-emerald-400 bg-emerald-50/30' : 'border-slate-300 hover:bg-slate-50'">
                    
                    <div class="space-y-2 text-center">
                        {{-- Icon Berubah jika file sudah dipilih --}}
                        <svg x-show="!fileName" class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg x-show="fileName" style="display: none;" class="mx-auto h-12 w-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>

                        <div class="text-sm text-slate-600">
                            <label for="file-upload" class="relative cursor-pointer rounded-md font-medium text-emerald-600 hover:text-emerald-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-emerald-500">
                                <span x-text="fileName ? fileName : 'Pilih file untuk diunggah'"></span>
                                {{-- @change menangkap nama file --}}
                                <input id="file-upload" name="file_materi" type="file" required class="sr-only" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" @change="fileName = $event.target.files[0].name">
                            </label>
                        </div>
                        <p x-show="!fileName" class="text-xs text-slate-500">PDF, DOC, PPT, ZIP (Maksimal 10MB)</p>
                        <p x-show="fileName" style="display: none;" class="text-xs text-emerald-600 font-medium">File siap diunggah</p>
                    </div>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('guru.materi.index') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-sm">
                    Simpan & Unggah Materi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection