@extends('siswa.layouts.app')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto min-h-screen space-y-8">
    
    {{-- Header Section --}}
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl shadow-lg border border-indigo-800 overflow-hidden relative">
        <div class="absolute -right-10 -top-24 w-72 h-72 bg-white rounded-full blur-3xl opacity-10 pointer-events-none"></div>
        <div class="p-6 sm:p-8 relative z-10 text-white flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-left">
                <span class="inline-flex items-center px-3 py-1 bg-white/20 text-blue-100 text-xs font-bold rounded-lg border border-white/20 mb-3 uppercase tracking-widest">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Jadwal Reguler
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Jadwal Pembelajaran</h1>
                <p class="mt-2 text-blue-100 text-sm max-w-xl">Daftar mata pelajaran reguler yang telah ditetapkan untuk kelas <span class="font-bold text-white bg-white/20 px-2 py-0.5 rounded-md">{{ $namaKelas }}</span>.</p>
            </div>
            <div class="hidden md:flex flex-shrink-0">
                <div class="p-4 bg-white/10 rounded-3xl border border-white/20 backdrop-blur-md shadow-2xl transform rotate-3">
                    <svg class="w-16 h-16 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content: Timeline Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php 
            $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; 
            $hariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('dddd');
        @endphp
        
        @foreach($urutanHari as $hari)
            @php
                $adaJadwal = isset($jadwals[$hari]) && $jadwals[$hari]->count() > 0;
                $isHariIni = ($hari === $hariIni);
            @endphp

            <div class="flex flex-col bg-white rounded-3xl border {{ $isHariIni ? 'border-blue-300 shadow-md ring-4 ring-blue-50' : 'border-gray-100 shadow-sm' }} overflow-hidden hover:shadow-lg transition-shadow duration-300">
                
                {{-- Card Header: Nama Hari --}}
                <div class="p-5 {{ $isHariIni ? 'bg-blue-600' : 'bg-gray-50/80 border-b border-gray-100' }} flex items-center justify-between">
                    <h3 class="text-lg font-extrabold {{ $isHariIni ? 'text-white' : 'text-gray-800' }} tracking-tight">
                        {{ $hari }}
                    </h3>
                    @if($isHariIni)
                        <span class="px-2.5 py-1 bg-white/20 border border-white/30 text-white text-[10px] font-bold rounded-full uppercase tracking-wider">
                            Hari Ini
                        </span>
                    @endif
                </div>

                {{-- Card Body: Daftar Pelajaran --}}
                <div class="p-5 flex-1 flex flex-col gap-4">
                    @if($adaJadwal)
                        @php
                            $jadwalHariIni = $jadwals[$hari]->sortBy('periode_start')->values();
                        @endphp

                        @foreach($jadwalHariIni as $index => $item)
                            <div class="relative pl-6 {{ !$loop->last ? 'pb-4 border-l-2 border-gray-100' : '' }}">
                                {{-- Timeline Dot --}}
                                <div class="absolute left-[-5px] top-1.5 w-2 h-2 rounded-full {{ $isHariIni ? 'bg-blue-500 ring-4 ring-blue-100' : 'bg-gray-300' }}"></div>
                                
                                <div class="bg-gray-50/50 rounded-2xl p-4 border border-gray-100 hover:border-blue-200 hover:bg-blue-50/30 transition-colors">
                                    {{-- Waktu --}}
                                    <div class="flex items-center text-xs font-bold text-gray-400 mb-1.5 uppercase tracking-wide">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        @if($item->periode_start && $item->periode_end)
                                            {{ \Carbon\Carbon::parse($item->periode_start)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->periode_end)->format('H:i') }}
                                        @else
                                            {{ $item->periode_text ?? '-' }}
                                        @endif
                                    </div>
                                    
                                    {{-- Mata Pelajaran --}}
                                    <h4 class="text-base font-extrabold text-gray-900 leading-snug mb-2">
                                        {{ $item->mapel->nama_mapel ?? 'Mata Pelajaran' }}
                                    </h4>
                                    
                                    {{-- Guru --}}
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center mr-2 flex-shrink-0 border border-blue-200">
                                            <span class="font-bold text-[10px] text-blue-700">
                                                {{ strtoupper(substr($item->guru->nama_guru ?? 'G', 0, 1)) }}
                                            </span>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-600 truncate" title="{{ $item->guru->nama_guru ?? ($item->guru->user->username ?? '-') }}">
                                            {{ $item->guru->nama_guru ?? ($item->guru->user->username ?? '-') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        {{-- State Jika Kosong --}}
                        <div class="h-full flex flex-col items-center justify-center py-6 text-center opacity-70">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Tidak ada jadwal</p>
                            <p class="text-xs text-gray-400 mt-1">Gunakan waktu untuk istirahat.</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection