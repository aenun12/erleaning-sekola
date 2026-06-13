@extends('siswa.layouts.app')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">
    
    {{-- FILTER MATA PELAJARAN --}}
    <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Laporan Kehadiran
            </h3>
            <p class="text-xs text-gray-500 mt-1">Pilih mata pelajaran untuk melihat rekapan absensi Anda.</p>
        </div>
        <form action="{{ route('siswa.presensi.index') }}" method="GET" class="w-full sm:w-72 relative">
            <select name="mapel_id" onchange="this.form.submit()" class="block w-full pl-4 pr-10 py-3 border border-gray-200 rounded-2xl leading-5 bg-gray-50 focus:outline-none focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-sm font-bold text-gray-700 cursor-pointer appearance-none">
                @if(count($mapelList) == 0)
                    <option value="">Belum Ada Jadwal Mapel</option>
                @endif
                @foreach($mapelList as $mapel)
                    <option value="{{ $mapel->id }}" {{ $mapel_id == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </form>
    </div>

    @if($mapel_id)
        {{-- STATISTIK (DESAIN ASLI ANDA) --}}
        <div class="bg-gradient-to-r from-teal-600 to-emerald-700 rounded-3xl shadow-sm border border-emerald-800 overflow-hidden relative">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-white rounded-full blur-3xl opacity-10 pointer-events-none"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-teal-400 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
            
            <div class="p-6 sm:p-8 relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="text-center lg:text-left text-white">
                    <span class="inline-flex items-center px-3 py-1 bg-white/20 text-teal-100 text-xs font-bold rounded-lg border border-white/20 mb-3 uppercase tracking-widest">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Mapel: {{ $mapelList->firstWhere('id', $mapel_id)->nama_mapel ?? 'Tidak Diketahui' }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Rekapitulasi Kehadiran</h2>
                    <p class="mt-2 text-teal-100 text-sm max-w-xl">Pantau tingkat partisipasi dan persentase kehadiran Anda pada mata pelajaran ini.</p>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 w-full lg:w-auto">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center flex flex-col justify-center">
                        <p class="text-[10px] sm:text-xs text-teal-100 uppercase font-bold tracking-wider mb-1">Persentase</p>
                        <p class="text-2xl sm:text-3xl font-black text-white">{{ $persentase }}%</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center">
                        <p class="text-[10px] sm:text-xs text-teal-100 uppercase font-bold tracking-wider mb-1">Hadir</p>
                        <p class="text-2xl sm:text-3xl font-black text-emerald-300">{{ $hadir }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center">
                        <p class="text-[10px] sm:text-xs text-teal-100 uppercase font-bold tracking-wider mb-1">Izin/Sakit</p>
                        <p class="text-2xl sm:text-3xl font-black text-amber-300">{{ $izin + $sakit }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center">
                        <p class="text-[10px] sm:text-xs text-teal-100 uppercase font-bold tracking-wider mb-1">Alfa</p>
                        {{-- PERBAIKAN TYPO $alpa menjadi $alfa --}}
                        <p class="text-2xl sm:text-3xl font-black text-red-300">{{ $alfa }}</p> 
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-700 hidden sm:block px-2">Filter Riwayat:</h3>
            <div class="w-full sm:w-64 relative">
                <select id="statusFilter" class="block w-full pl-4 pr-10 py-2.5 border border-gray-200 rounded-xl leading-5 bg-gray-50 focus:outline-none focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-sm font-medium text-gray-700 cursor-pointer appearance-none">
                    <option value="all">Semua Status Presensi</option>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alfa">Alfa</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        <div>
            @if($presensis->count() > 0)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-gray-100">
                                    <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest w-16">No</th>
                                    <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Tanggal Pertemuan</th>
                                    <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Status</th>
                                    <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100" id="desktopTableBody">
                                @foreach($presensis as $index => $p)
                                    @php
                                        $statusLower = strtolower($p->status);
                                        if(in_array($statusLower, ['hadir'])) {
                                            $statusClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                                        } elseif(in_array($statusLower, ['izin', 'sakit'])) {
                                            $statusClass = 'bg-amber-100 text-amber-700 border-amber-200';
                                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>';
                                        } else {
                                            $statusClass = 'bg-red-100 text-red-700 border-red-200';
                                            $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                                        }
                                    @endphp
                                    <tr class="presensi-item hover:bg-teal-50/30 transition-colors" data-status="{{ $statusLower }}">
                                        <td class="py-4 px-6 text-sm font-semibold text-gray-400">{{ $index + 1 }}</td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center text-sm font-bold text-gray-800">
                                                <svg class="w-5 h-5 mr-3 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg border text-xs font-bold uppercase tracking-wide {{ $statusClass }}">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon !!}</svg>
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-sm text-gray-500">
                                            {{ $p->keterangan ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="sm:hidden flex flex-col divide-y divide-gray-100" id="mobileCardBody">
                        @foreach($presensis as $p)
                            @php
                                $statusLower = strtolower($p->status);
                                if(in_array($statusLower, ['hadir'])) {
                                    $statusClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                } elseif(in_array($statusLower, ['izin', 'sakit'])) {
                                    $statusClass = 'bg-amber-100 text-amber-700 border-amber-200';
                                } else {
                                    $statusClass = 'bg-red-100 text-red-700 border-red-200';
                                }
                            @endphp
                            <div class="presensi-item p-4 flex flex-col gap-3" data-status="{{ $statusLower }}">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center text-sm font-bold text-gray-800">
                                        <svg class="w-4 h-4 mr-2 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('D MMM Y') }}
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md border text-[10px] font-bold uppercase tracking-wide {{ $statusClass }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </div>
                                @if($p->keterangan)
                                    <div class="text-xs text-gray-500 bg-gray-50 p-2 rounded-lg border border-gray-100">
                                        <strong class="text-gray-700">Ket:</strong> {{ $p->keterangan }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="emptyFilterState" class="hidden text-center py-16 bg-white rounded-3xl border border-gray-100 border-dashed mt-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Data tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-gray-500">Tidak ada riwayat presensi dengan status yang Anda pilih.</p>
                </div>
                
            @else
                <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm mt-4">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-teal-50 text-teal-500 mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Belum Ada Riwayat Presensi</h3>
                    <p class="mt-2 text-base text-gray-500 max-w-md mx-auto">Guru Anda belum mencatat kehadiran untuk Mata Pelajaran ini. Riwayat absensi akan muncul di sini secara otomatis.</p>
                </div>
            @endif
        </div>
    @else
        {{-- KONDISI JIKA BELUM ADA MAPEL SAMA SEKALI (JADWAL KOSONG) --}}
        <div class="text-center py-24 bg-white rounded-3xl border border-gray-100 shadow-sm mt-6">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-50 text-slate-400 mb-6 border border-slate-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h3 class="text-xl font-extrabold text-gray-800">Jadwal Anda Kosong</h3>
            <p class="mt-2 text-gray-500 max-w-sm mx-auto">Anda belum memiliki jadwal mata pelajaran di kelas ini, sehingga laporan absensi belum tersedia.</p>
        </div>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const statusFilter = document.getElementById('statusFilter');
        const presensiItems = document.querySelectorAll('.presensi-item');
        const emptyState = document.getElementById('emptyFilterState');

        function filterPresensi() {
            const statusValue = statusFilter.value;
            let visibleCount = 0;

            presensiItems.forEach(item => {
                const status = item.getAttribute('data-status');

                if (statusValue === 'all' || status === statusValue) {
                    item.style.display = item.tagName === 'TR' ? "table-row" : "flex";
                    visibleCount++;
                } else {
                    item.style.display = "none";
                }
            });

            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? "block" : "none";
            }
        }

        if(statusFilter) {
            statusFilter.addEventListener('change', filterPresensi);
        }
    });
</script>
@endsection