@extends('guru.layouts.app')
@section('title', 'Buku Rekap Nilai Manual')
@section('header_title', 'Rekapitulasi & Input Nilai')

@section('content')
<div class="space-y-6">

    {{-- Toast Notification (Success & Error) --}}
    @if(session('success') || session('error'))
        <div x-data="{ show: true, start() { setTimeout(() => { if(this.$refs.loader) this.$refs.loader.style.width = '100%'; }, 50); setTimeout(() => { this.show = false; }, 4000); } }" x-show="show" x-init="start()" x-transition:enter="transform ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-4" class="fixed top-20 right-6 z-[100] w-full max-w-sm bg-white rounded-2xl shadow-2xl {{ session('success') ? 'shadow-emerald-200/20' : 'shadow-red-200/20' }} border border-slate-100 overflow-hidden" role="alert">
            <div class="relative flex items-center p-4 pr-12">
                <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 {{ session('success') ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50' }} rounded-full">
                    @if(session('success'))
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    @endif
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-bold text-slate-800">{{ session('success') ? 'Tersimpan!' : 'Gagal' }}</h4>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">{{ session('success') ?? session('error') }}</p>
                </div>
                <button type="button" @click="show = false" class="absolute top-1/2 -translate-y-1/2 right-3 w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="h-1 w-full bg-slate-50"><div x-ref="loader" class="h-full {{ session('success') ? 'bg-emerald-500' : 'bg-red-500' }} rounded-r-full" style="width: 0%; transition: width 4000ms linear;"></div></div>
        </div>
    @endif

    {{-- Filter Data --}}
    <div class="bg-white p-6 rounded-3xl border border-slate-200/60 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Buku Rekap & Input Manual</h2>
                <a href="{{ route('guru.nilai.index') }}" class="px-3 py-1 bg-slate-100 text-slate-600 hover:text-indigo-600 text-xs font-bold rounded-lg hover:bg-indigo-50 transition-colors border border-slate-200">&larr; Kembali ke Ranking SAW</a>
            </div>
            <p class="text-sm text-slate-500">Isi atau perbarui nilai tugas siswa secara massal dalam satu tampilan tabel (Spreadsheet).</p>
        </div>
        
        <form action="{{ route('guru.nilai.rekap') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <select name="kelas_id" required class="w-full sm:w-40 border-slate-200 rounded-2xl focus:ring-amber-500 focus:border-amber-500 text-sm py-2.5 font-medium text-slate-700">
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" {{ $kelas_id == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="mapel_id" required class="w-full sm:w-40 border-slate-200 rounded-2xl focus:ring-amber-500 focus:border-amber-500 text-sm py-2.5 font-medium text-slate-700">
                <option value="">-- Pilih Mapel --</option>
                @foreach($mapelList as $mapel)
                    <option value="{{ $mapel->id }}" {{ $mapel_id == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full sm:w-auto bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-slate-900/20 active:scale-95 whitespace-nowrap">Buka Buku</button>
        </form>
    </div>

    @if($kelas_id && $mapel_id && !$validJadwal)
        <div class="bg-red-50 p-12 rounded-3xl border border-red-200/60 shadow-sm text-center mt-4">
            <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <h3 class="text-lg font-bold text-red-700">Akses Ditolak</h3>
            <p class="text-sm text-red-500 mt-2">Anda tidak ditugaskan oleh Admin untuk mengajar di kelas ini.</p>
        </div>

    @elseif($kelas_id && $mapel_id && count($siswas) > 0)
        
        <form action="{{ route('guru.nilai.storeManual') }}" method="POST">
            @csrf
            
            {{-- DATA PENTING UNTUK VALIDASI BACKEND (JANGAN DIHAPUS) --}}
            <input type="hidden" name="kelas_id" value="{{ $kelas_id }}">
            <input type="hidden" name="mapel_id" value="{{ $mapel_id }}">
            
            <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden flex flex-col mt-4">
                <div class="p-4 bg-amber-50/50 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-amber-700 font-bold text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Matriks Nilai Tugas
                    </div>
                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-xl font-bold text-sm transition-all shadow-md shadow-emerald-500/20 active:scale-95">Simpan Semua Nilai</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-max">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-widest">
                                <th class="py-4 px-6 w-10 text-center sticky left-0 bg-slate-50 z-10 border-r border-slate-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)]">No</th>
                                <th class="py-4 px-6 w-64 sticky left-10 bg-slate-50 z-10 border-r border-slate-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)]">Nama Siswa</th>
                                @forelse($tugas_list as $index => $tugas)
                                    <th class="py-4 px-4 text-center min-w-[120px]" title="{{ $tugas->judul }}">Tugas {{ $index + 1 }}<div class="text-[9px] text-slate-400 font-medium truncate w-24 mx-auto mt-0.5">{{ $tugas->judul }}</div></th>
                                @empty
                                    <th class="py-4 px-6 text-center text-red-400">Belum Ada Tugas Dibuat</th>
                                @endforelse
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($siswas as $idx => $siswa)
                                <tr class="hover:bg-amber-50/30 transition-colors">
                                    <td class="py-3 px-6 text-center text-slate-400 text-xs font-semibold sticky left-0 bg-white border-r border-slate-100 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.02)]">{{ $idx + 1 }}</td>
                                    <td class="py-3 px-6 sticky left-10 bg-white border-r border-slate-100 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.02)]">
                                        <p class="text-sm font-bold text-slate-800 truncate w-48">{{ $siswa->nama }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $siswa->nisn }}</p>
                                    </td>
                                    @forelse($tugas_list as $tugas)
                                        <td class="py-3 px-4 text-center">
                                            @php $nilaiSaatIni = $matriks_nilai[$siswa->id][$tugas->id] ?? ''; @endphp
                                            <input type="number" name="nilai[{{ $siswa->id }}][{{ $tugas->id }}]" min="0" max="100" value="{{ $nilaiSaatIni }}" class="w-20 text-center text-sm font-bold rounded-lg border-slate-200 focus:ring-amber-500 focus:border-amber-500 {{ $nilaiSaatIni !== '' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-white text-slate-700' }}" placeholder="-">
                                        </td>
                                    @empty
                                        <td class="py-3 px-4 text-center text-slate-300">-</td>
                                    @endforelse
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

    @elseif($kelas_id && $mapel_id)
        <div class="bg-white p-12 rounded-3xl border border-slate-200/60 shadow-sm text-center mt-4">
            <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 114 0v2m-4 0h4m-4 0H5m12 0h2"/></svg>
            <h3 class="text-lg font-bold text-slate-700">Tidak Ada Siswa</h3>
            <p class="text-sm text-slate-500 mt-2">Belum ada siswa yang terdaftar di kelas ini.</p>
        </div>
    @endif

</div>
@endsection