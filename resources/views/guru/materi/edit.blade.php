@extends('guru.layouts.app')
@section('title', 'Edit Materi')
@section('header_title', 'Perbarui Materi Pembelajaran')

@section('content')
<div class="max-w-3xl mx-auto">

    @if($errors->any())
        <div class="mb-4 p-4 text-red-700 bg-red-100 rounded-lg">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
        
        <div class="mb-8 border-b border-slate-100 pb-5">
            <h2 class="text-xl font-bold text-slate-800">Edit Informasi Materi</h2>
            <p class="text-sm text-slate-500 mt-1">Perbarui judul, kelas, atau ganti file materi jika diperlukan.</p>
        </div>

        <form action="{{ route('guru.materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Target Kelas & Mapel --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Kelas & Mata Pelajaran <span class="text-red-500">*</span></label>
                <select name="jadwal_info" required class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-2.5 bg-slate-50/50">
                    <option value="">-- Pilih Target Pembelajaran --</option>
                    @foreach($jadwals as $jadwal)
                        <option value="{{ $jadwal->kelas_id }}|{{ $jadwal->mapel_id }}" 
                            {{ ($materi->kelas_id == $jadwal->kelas_id && $materi->mapel_id == $jadwal->mapel_id) ? 'selected' : '' }}>
                            Kelas: {{ $jadwal->kelas->nama_kelas }} — {{ $jadwal->mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Judul Materi --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Judul Materi <span class="text-red-500">*</span></label>
                <input type="text" name="judul" required value="{{ old('judul', $materi->judul) }}"
                       class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-2.5">
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi / Instruksi Tambahan</label>
                <textarea name="deskripsi" rows="3" 
                          class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
            </div>

            {{-- File Upload --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Ganti Lampiran File (Opsional)</label>
                <p class="text-xs text-slate-500 mb-2">Kosongkan jika tidak ingin mengubah file materi saat ini.</p>
                
                <div x-data="{ fileName: '' }" 
                     class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-xl transition-all"
                     :class="fileName ? 'border-amber-400 bg-amber-50/30' : 'border-slate-300 hover:bg-slate-50'">
                    
                    <div class="space-y-2 text-center">
                        <svg x-show="!fileName" class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg x-show="fileName" style="display: none;" class="mx-auto h-12 w-12 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>

                        <div class="text-sm text-slate-600">
                            <label for="file-upload" class="relative cursor-pointer rounded-md font-medium text-amber-600 hover:text-amber-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-amber-500">
                                <span x-text="fileName ? fileName : 'Pilih file pengganti'"></span>
                                <input id="file-upload" name="file_materi" type="file" class="sr-only" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" @change="fileName = $event.target.files[0].name">
                            </label>
                        </div>
                        <p x-show="!fileName" class="text-xs text-slate-500">
                            File saat ini: <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="text-blue-500 hover:underline">Lihat File</a>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('guru.materi.index') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-xl transition-all shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection