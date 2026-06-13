@extends('guru.layouts.app')
@section('title', 'Kelola Nilai (SAW)')
@section('header_title', 'Sistem Rekomendasi Nilai SAW')

@section('content')
<div class="space-y-6">

    {{-- Filter Kelas, Mapel & Header --}}
    <div class="bg-white p-6 rounded-3xl border border-slate-200/60 shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-6">
        <div class="flex-1">
            <div class="flex flex-wrap items-center gap-3 mb-2">
                <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Kalkulasi Algoritma SAW</h2>
                
                <a href="{{ route('guru.nilai.rekap') }}" class="inline-flex items-center px-3.5 py-1.5 bg-amber-100 text-amber-700 text-xs font-bold rounded-xl hover:bg-amber-200 transition-colors border border-amber-200 shadow-sm active:scale-95">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Buka Buku Rekap Manual &rarr;
                </a>
            </div>
            <p class="text-sm text-slate-500">Sistem Pendukung Keputusan (SPK) untuk menentukan peringkat siswa secara otomatis berdasarkan performa kriteria.</p>
        </div>
        
        <form action="{{ route('guru.nilai.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full xl:w-auto">
            
            <div class="relative w-full sm:w-48">
                <select name="kelas_id" required class="w-full pl-4 pr-10 border-slate-200 rounded-2xl focus:ring-indigo-500 focus:border-indigo-500 text-sm py-3 font-medium text-slate-700 bg-slate-50/50 appearance-none">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ $kelas_id == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                </div>
            </div>

            <div class="relative w-full sm:w-48">
                <select name="mapel_id" required class="w-full pl-4 pr-10 border-slate-200 rounded-2xl focus:ring-indigo-500 focus:border-indigo-500 text-sm py-3 font-medium text-slate-700 bg-slate-50/50 appearance-none">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" {{ $mapel_id == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                </div>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-indigo-600/30 active:scale-95 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Kalkulasi
            </button>
        </form>
    </div>

    {{-- KONDISI 1: JIKA GURU MEMILIH KOMBINASI YANG SALAH / TIDAK ADA DI JADWAL --}}
    @if($kelas_id && $mapel_id && !$validJadwal)
        <div class="bg-red-50 p-12 rounded-3xl border border-red-200/60 shadow-sm text-center mt-4">
            <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <h3 class="text-lg font-bold text-red-700">Akses Ditolak</h3>
            <p class="text-sm text-red-500 mt-2">Anda tidak ditugaskan oleh Admin untuk mengajar Mata Pelajaran ini di Kelas yang dipilih.</p>
        </div>

    {{-- KONDISI 2: DATA ADA & JADWAL VALID --}}
    @elseif($kelas_id && $mapel_id && count($rankingData) > 0)
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 pb-2">
            @foreach(collect($rankingData)->take(3) as $index => $rank)
                @php
                    $colors = [
                        0 => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'border' => 'border-amber-300', 'badge' => 'bg-amber-500', 'shadow' => 'shadow-amber-500/30', 'title' => 'Peringkat 1 (Emas)'],
                        1 => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-300', 'badge' => 'bg-slate-400', 'shadow' => 'shadow-slate-400/30', 'title' => 'Peringkat 2 (Perak)'],
                        2 => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'border' => 'border-orange-300', 'badge' => 'bg-orange-500', 'shadow' => 'shadow-orange-500/30', 'title' => 'Peringkat 3 (Perunggu)'],
                    ];
                    $theme = $colors[$index];
                @endphp

                <div class="relative {{ $theme['bg'] }} rounded-3xl p-6 border {{ $theme['border'] }} shadow-lg {{ $theme['shadow'] }} overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                    <div class="absolute -right-4 -top-4 w-24 h-24 {{ $theme['badge'] }} opacity-10 rounded-full blur-2xl"></div>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="w-14 h-14 flex items-center justify-center rounded-2xl {{ $theme['badge'] }} text-white font-black text-2xl shadow-inner">#{{ $rank['rank'] }}</div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-widest {{ $theme['text'] }} opacity-80">{{ $theme['title'] }}</p>
                            <h3 class="text-lg font-extrabold {{ $theme['text'] }} leading-tight mt-0.5 truncate" title="{{ $rank['siswa']->nama }}">{{ $rank['siswa']->nama }}</h3>
                            <div class="inline-block mt-2 px-2.5 py-1 bg-white/60 rounded-lg text-xs font-black {{ $theme['text'] }}">Skor SAW: {{ $rank['skor_akhir'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 flex flex-col md:flex-row gap-4 justify-center text-xs font-medium text-indigo-800 shadow-sm">
            <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-indigo-500 shadow-sm"></div> <b>C1 (70%):</b> Rata-rata Nilai Tugas</div>
            <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full bg-indigo-500 shadow-sm"></div> <b>C2 (30%):</b> Kedisiplinan Waktu (Kumpul Tepat Waktu)</div>
        </div>

        <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden mt-4">
            <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h3 class="font-extrabold text-slate-800 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Matriks Keputusan & Ranking
                </h3>
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-100 text-indigo-700">
                    {{ $kelasList->firstWhere('id', $kelas_id)->nama_kelas ?? 'Kelas Terpilih' }} - 
                    {{ $mapelList->firstWhere('id', $mapel_id)->nama_mapel ?? 'Mapel Terpilih' }}
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="border-b border-slate-200/60 bg-white">
                            <th class="py-4 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center w-16">Rank</th>
                            <th class="py-4 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nama Siswa</th>
                            <th class="py-4 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">C1 (Nilai)</th>
                            <th class="py-4 px-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">C2 (Disiplin)</th>
                            <th class="py-4 px-6 text-[10px] font-extrabold text-indigo-600 uppercase tracking-widest text-right">Skor SAW</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($rankingData as $index => $rank)
                            <tr class="hover:bg-indigo-50/30 transition-colors">
                                <td class="py-3 px-6 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-xs font-bold shadow-sm {{ $index < 3 ? 'bg-indigo-100 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">{{ $rank['rank'] }}</span>
                                </td>
                                <td class="py-3 px-6">
                                    <p class="text-sm font-bold text-slate-800">{{ $rank['siswa']->nama }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $rank['siswa']->nisn ?? '-' }}</p>
                                </td>
                                <td class="py-3 px-6 text-center text-sm font-semibold text-slate-600">{{ $rank['c1_asli'] }}</td>
                                <td class="py-3 px-6 text-center text-sm font-semibold text-slate-600">{{ $rank['c2_asli'] }}%</td>
                                <td class="py-3 px-6 text-right">
                                    <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-xl text-sm font-black {{ $index < 3 ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'bg-slate-100 text-slate-700' }}">{{ $rank['skor_akhir'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    {{-- KONDISI 3: JIKA KELAS/MAPEL VALID, TAPI TIDAK ADA TUGAS SAMA SEKALI --}}
    @elseif($kelas_id && $mapel_id)
        <div class="bg-white p-12 rounded-3xl border border-slate-200/60 shadow-sm text-center mt-4">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 114 0v2m-4 0h4m-4 0H5m12 0h2"/></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-700">Data Tidak Ditemukan</h3>
            <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">Belum ada data pengumpulan tugas pada kelas dan mata pelajaran ini. SPK memerlukan setidaknya satu data tugas untuk dapat melakukan kalkulasi ranking.</p>
        </div>
    @else
        {{-- Kondisi Awal --}}
        <div class="bg-indigo-900 rounded-[2rem] p-12 shadow-2xl relative overflow-hidden text-center mt-4 border border-indigo-800">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500 rounded-full blur-3xl opacity-30 pointer-events-none"></div>
            <div class="relative z-10">
                <div class="w-20 h-20 bg-indigo-500/20 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-md border border-indigo-400/30 shadow-inner">
                    <svg class="w-10 h-10 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-2xl font-extrabold text-white mb-3 tracking-tight">Siap Menentukan Peringkat?</h3>
                <p class="text-sm text-indigo-200 max-w-md mx-auto leading-relaxed font-medium">Silakan pilih <b>Kelas</b> dan <b>Mata Pelajaran</b> yang Anda ajar untuk memulai kalkulasi otomatis.</p>
            </div>
        </div>
    @endif

</div>
@endsection