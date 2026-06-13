@extends('admin.layouts.app', ['activeMenu' => 'laporan'])
@section('title', 'Laporan Akademik')
@section('header_title', 'Laporan & Rekapitulasi Akademik')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-10">
    
    {{-- Main Filter Card --}}
    <div class="bg-white rounded-3xl shadow-[0_2px_20px_rgba(0,0,0,0.02)] border border-slate-200 overflow-hidden mt-6">
        
        {{-- Header Card --}}
        <div class="px-8 py-6 bg-gradient-to-r from-blue-700 to-indigo-800 flex flex-col md:flex-row md:items-center justify-between gap-4 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
            <div class="relative z-10">
                <h3 class="text-xl font-extrabold text-white mb-1 tracking-tight">Kriteria Laporan Akademik</h3>
                <p class="text-blue-100 text-sm font-medium">
                    Tentukan Tahun Ajaran dan Kelas untuk memuat rekapitulasi data.
                </p>
            </div>
            <div class="hidden md:flex w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl items-center justify-center rotate-3 border border-white/20 relative z-10">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        {{-- Form Content --}}
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="p-8">
            @if ($errors->any())
                <div class="p-4 mb-6 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                    <p class="font-bold mb-1 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Peringatan Validasi
                    </p>
                    <ul class="list-disc list-inside space-y-0.5 ml-2 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                {{-- Filter Tahun Ajaran --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">
                        Tahun Ajaran & Semester <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="tahun_ajaran_id" required class="w-full pl-4 pr-10 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-sm font-semibold text-slate-700 transition-all appearance-none cursor-pointer">
                            <option value="" disabled {{ !isset($selectedTA) ? 'selected' : '' }}>-- Pilih Tahun Ajaran --</option>
                            @foreach($tahunAjaranList as $ta)
                                <option value="{{ $ta->id }}" {{ (isset($selectedTA) && $selectedTA->id == $ta->id) ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajaran }} - Semester {{ ucfirst($ta->semester) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>

                {{-- Filter Kelas --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">
                        Pilih Kelas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="kelas_id" required class="w-full pl-4 pr-10 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-sm font-semibold text-slate-700 transition-all appearance-none cursor-pointer">
                            <option value="" disabled {{ !isset($selectedKelasId) ? 'selected' : '' }}>-- Pilih Kelas Akademik --</option>
                            
                            {{-- OPSI CETAK SEMUA KELAS --}}
                            <option value="semua" class="font-bold text-blue-600" {{ (isset($selectedKelasId) && $selectedKelasId == 'semua') ? 'selected' : '' }}>✓ CETAK SEMUA KELAS</option>
                            
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ (isset($selectedKelasId) && $selectedKelasId == $kelas->id) ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-bold text-sm shadow-[0_4px_15px_rgba(0,0,0,0.1)] transition-all flex items-center justify-center gap-2 hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Muat Pratinjau Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel Preview Laporan --}}
    @if(isset($dataLaporan) && isset($selectedKelasId) && isset($selectedTA))
    <div class="bg-white rounded-3xl shadow-[0_2px_20px_rgba(0,0,0,0.02)] border border-slate-200 overflow-hidden mb-12">
        
        {{-- Header Tabel & Tombol Ekspor --}}
        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-5 bg-slate-50/50">
            <div>
                <h3 class="text-xl font-extrabold text-slate-800 tracking-tight">Dokumen Rekapitulasi: {{ $namaKelasLabel }}</h3>
                <p class="text-sm font-medium text-slate-500 mt-1">
                    T.A {{ $selectedTA->tahun_ajaran }} ({{ ucfirst($selectedTA->semester) }}) &bull; {{ $dataLaporan->count() }} Siswa Ditemukan
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                {{-- EXPORT EXCEL --}}
                <form action="{{ route('admin.laporan.unduh') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $selectedTA->id }}">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#107c41] hover:bg-[#0c6334] text-white rounded-xl font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Ekspor Excel
                    </button>
                </form>

                {{-- EXPORT PDF --}}
                <form action="{{ route('admin.laporan.cetak-pdf') }}" method="GET" target="_blank">
                    <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $selectedTA->id }}">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak PDF
                    </button>
                </form>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[11px] font-extrabold border-b border-slate-200 tracking-widest">
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4 text-center">Total Hadir</th>
                        <th class="px-6 py-4 text-center">Rata-Rata Nilai</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dataLaporan as $index => $row)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-500 text-center font-medium">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-800">{{ $row->nama }}</p>
                                <p class="text-xs text-slate-500 font-mono mt-0.5">NIS: {{ $row->nis }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200">
                                    {{ $row->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold border {{ $row->total_hadir > 0 ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-50 text-slate-500 border-slate-200' }}">
                                    {{ $row->total_hadir }} Hari
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-extrabold {{ $row->rata_nilai >= 75 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ number_format($row->rata_nilai, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($row->rata_nilai >= 75)
                                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md">TUNTAS</span>
                                @else
                                    <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-md">REMEDIAL</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <p class="text-sm font-bold text-slate-600">Siswa Tidak Ditemukan</p>
                                    <p class="text-xs mt-1">Belum ada aktivitas akademik yang tercatat.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection