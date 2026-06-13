@extends('siswa.layouts.app')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">
    
    {{-- Header Banner --}}
    <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-3xl shadow-lg border border-indigo-900 overflow-hidden relative">
        <div class="absolute -right-10 -top-24 w-72 h-72 bg-white rounded-full blur-3xl opacity-10 pointer-events-none"></div>
        <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-blue-400 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
        
        <div class="p-6 sm:p-8 relative z-10 text-white flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-left">
                <span class="inline-flex items-center px-3 py-1 bg-white/20 text-blue-100 text-xs font-bold rounded-lg border border-white/20 mb-3 uppercase tracking-widest backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Sistem Pendukung Keputusan
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Laporan Evaluasi Siswa</h2>
                <p class="mt-2 text-blue-100 text-sm max-w-xl leading-relaxed">Pilih mata pelajaran di bawah ini untuk melihat detail rincian perhitungan skor evaluasi Anda beserta riwayat tugas.</p>
            </div>
            
            <div class="hidden md:block p-4 bg-white/10 rounded-3xl border border-white/20 backdrop-blur-md transform rotate-3">
                <svg class="w-16 h-16 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>
    </div>

    {{-- Grid Mata Pelajaran --}}
    @if(!empty($rekapMapel))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @foreach($rekapMapel as $mapel)
                @php
                    // Logika Warna Berdasarkan Peringkat
                    $rank = $mapel['rank'] ?? 0;
                    if ($rank == 1) {
                        $rankBadge = 'bg-amber-100 text-amber-700 border-amber-300';
                        $scoreColor = 'text-amber-600';
                    } elseif ($rank == 2) {
                        $rankBadge = 'bg-slate-100 text-slate-700 border-slate-300';
                        $scoreColor = 'text-slate-600';
                    } elseif ($rank == 3) {
                        $rankBadge = 'bg-orange-100 text-orange-800 border-orange-300';
                        $scoreColor = 'text-orange-600';
                    } else {
                        $rankBadge = 'bg-indigo-50 text-indigo-600 border-indigo-100';
                        $scoreColor = 'text-blue-600';
                    }
                @endphp

                <a href="{{ route('siswa.nilai.show', $mapel['id']) }}" class="group bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_15px_30px_rgba(37,99,235,0.08)] hover:-translate-y-1.5 hover:border-blue-300 transition-all duration-300 flex flex-col relative overflow-hidden">
                    
                    {{-- Aksen Dekoratif --}}
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>

                    <div class="flex items-center gap-4 mb-5 relative z-10">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-700 transition-colors leading-tight truncate" title="{{ $mapel['nama_mapel'] }}">
                                {{ $mapel['nama_mapel'] }}
                            </h3>
                            <p class="text-[11px] font-bold text-blue-500 mt-1 uppercase tracking-wide">Lihat Detail &rarr;</p>
                        </div>
                    </div>

                    <div class="mb-5 space-y-3 p-4 bg-gray-50/80 rounded-2xl border border-gray-100 relative z-10">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-gray-500 font-medium">
                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Kode Mapel
                            </div>
                            <span class="text-xs font-bold text-gray-800 bg-white px-2 py-0.5 rounded-lg shadow-sm border border-gray-100">{{ $mapel['kode_mapel'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-gray-500 font-medium">
                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Pengajar
                            </div>
                            <span class="text-xs font-bold text-gray-800 truncate max-w-[130px]" title="{{ $mapel['nama_guru'] }}">{{ $mapel['nama_guru'] }}</span>
                        </div>
                    </div>

                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-100 relative z-10">
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1.5">Peringkat Kelas</p>
                            <p class="text-sm font-black border {{ $rankBadge }} px-3 py-1 rounded-full inline-block shadow-sm">
                                #{{ $rank }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Skor Akhir (V)</p>
                            <p class="text-3xl font-black {{ $scoreColor }} drop-shadow-sm">{{ $mapel['skor_akhir'] }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-blue-50 text-blue-500 mb-6 border border-blue-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Belum Ada Evaluasi</h3>
            <p class="mt-2 text-base text-gray-500 max-w-md mx-auto">Anda belum memiliki riwayat tugas atau nilai yang dapat dievaluasi oleh sistem.</p>
        </div>
    @endif
</div>
@endsection