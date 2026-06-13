@extends('guru.layouts.app')
@section('title', 'Edit Tugas')
@section('header_title', 'Perbarui Penugasan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/80 p-6 md:p-8">
        
        <div class="mb-8 border-b border-slate-100 pb-5">
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Tugas Evaluasi</h2>
            <p class="text-sm text-slate-500 mt-2">Perbarui instruksi, sasaran kelas, atau perpanjang batas waktu pengumpulan tugas.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-6 text-sm flex gap-3">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <span class="font-bold text-red-700 block mb-1">Gagal memperbarui tugas!</span>
                    <ul class="list-disc list-inside text-red-600 space-y-0.5 text-xs font-medium">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('guru.tugas.update', $tuga->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Target Kelas & Mapel --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Sasaran Kelas & Mapel <span class="text-red-500">*</span></label>
                <div class="relative">
                    <select name="jadwal_info" required class="w-full pl-10 border-slate-200 rounded-2xl focus:ring-amber-500 focus:border-amber-500 text-sm py-3 bg-slate-50/50 appearance-none font-medium text-slate-700">
                        <option value="">-- Pilih dari Jadwal Mengajar Anda --</option>
                        @foreach($jadwals as $jadwal)
                            <option value="{{ $jadwal->kelas_id }}|{{ $jadwal->mapel_id }}" {{ (old('jadwal_info') ?? ($tuga->kelas_id.'|'.$tuga->mapel_id)) == ($jadwal->kelas_id.'|'.$jadwal->mapel_id) ? 'selected' : '' }}>
                                Kelas: {{ $jadwal->kelas->nama_kelas }} — Mapel: {{ $jadwal->mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 114 0v2m-4 0h4m-4 0H5m12 0h2"/></svg>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Judul Tugas --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Judul Tugas <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" required placeholder="Contoh: Latihan Fungsi PHP" value="{{ old('judul') ?? $tuga->judul }}" class="w-full border-slate-200 rounded-2xl focus:ring-amber-500 focus:border-amber-500 text-sm py-3 font-medium text-slate-700 placeholder:font-normal">
                </div>

                {{-- Batas Waktu / Deadline --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Batas Waktu (Deadline) <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="batas_waktu" required value="{{ old('batas_waktu') ?? $tuga->batas_waktu->format('Y-m-d\TH:i') }}" class="w-full border-slate-200 rounded-2xl focus:ring-amber-500 focus:border-amber-500 text-sm py-3 font-medium text-slate-700">
                </div>
            </div>

            {{-- Deskripsi / Instruksi Tambahan --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Instruksi Tugas</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan kriteria dan langkah pengerjaan tugas secara rinci di sini..." class="w-full border-slate-200 rounded-2xl focus:ring-amber-500 focus:border-amber-500 text-sm p-4 font-medium text-slate-700 placeholder:font-normal leading-relaxed">{{ old('deskripsi') ?? $tuga->deskripsi }}</textarea>
            </div>

            {{-- File Upload Interaktif --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Ganti Lampiran File <span class="text-slate-400 font-normal text-xs ml-1">(Kosongkan jika tidak ingin mengubah file lama)</span></label>
                <div x-data="{ fileName: '' }" class="mt-1 flex justify-center px-6 pt-7 pb-8 border-2 border-dashed rounded-3xl transition-all" :class="fileName ? 'border-amber-400 bg-amber-50/40' : 'border-slate-300 hover:bg-slate-50'">
                    <div class="space-y-3 text-center">
                        <svg x-show="!fileName" class="mx-auto h-12 w-12 text-slate-300" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        <svg x-show="fileName" style="display: none;" class="mx-auto h-12 w-12 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>

                        <div class="text-sm text-slate-600">
                            <label for="file-upload" class="relative cursor-pointer rounded-md font-bold text-amber-600 hover:text-amber-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-amber-500">
                                <span x-text="fileName ? fileName : 'Pilih file lampiran baru'"></span>
                                <input id="file-upload" name="file_tugas" type="file" class="sr-only" accept=".pdf,.doc,.docx,.zip" @change="fileName = $event.target.files[0].name">
                            </label>
                        </div>
                        
                        @if($tuga->file_path)
                            <p x-show="!fileName" class="text-[11px] font-medium text-slate-500">
                                File saat ini: <a href="{{ asset('storage/' . $tuga->file_path) }}" target="_blank" class="text-amber-600 underline">Lihat File</a>
                            </p>
                        @endif
                        
                        <p x-show="fileName" style="display: none;" class="text-[11px] text-amber-600 font-bold bg-amber-100 px-3 py-1 rounded-full inline-block">File baru siap diunggah</p>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('guru.tugas.index') }}" class="px-6 py-3 text-sm font-bold text-slate-600 hover:bg-slate-100 rounded-2xl transition-all">Batal</a>
                <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-2xl transition-all shadow-lg shadow-amber-500/30 active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection