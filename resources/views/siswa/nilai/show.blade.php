@extends('siswa.layouts.app')

@section('content')
@php
    // Query untuk mengambil identitas guru berdasarkan jadwal kelas siswa saat ini
    $siswaLog = \App\Models\Siswa::where('user_id', Auth::id())->first();
    $jadwal = \App\Models\Jadwal::with('guru.user')
                ->where('kelas_id', $siswaLog->kelas_id)
                ->where('mapel_id', $mapel->id)
                ->first();
    
    $guru = $jadwal?->guru;
    $kodeMapel = $mapel->kode_mapel ?? 'MP' . str_pad($mapel->id, 3, '0', STR_PAD_LEFT);
    
    // Cek foto profil guru, gunakan avatar UI generator jika kosong
    $fotoGuru = $guru?->user?->foto 
        ? asset('storage/' . $guru->user->foto) 
        : 'https://ui-avatars.com/api/?name=' . urlencode($guru?->nama ?? 'Guru') . '&background=eff6ff&color=2563eb&size=128&bold=true';
@endphp

<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto space-y-6">
    
    <div>
        <a href="{{ route('siswa.nilai.index') }}" class="group inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:text-blue-600 hover:border-blue-300 hover:shadow-sm transition-all duration-200">
            <svg class="w-5 h-5 mr-2 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Mapel
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden flex flex-col md:flex-row">
        <div class="p-6 md:p-8 md:w-1/2 border-b md:border-b-0 md:border-r border-gray-100 flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-blue-500 uppercase tracking-widest mb-1.5">{{ $kodeMapel }}</p>
                <h2 class="text-2xl font-bold text-gray-900 leading-tight">{{ $mapel->nama_mapel }}</h2>
            </div>
        </div>
        
        <div class="p-6 md:p-8 md:w-1/2 flex items-center gap-5 bg-gray-50/50">
            <div class="relative flex-shrink-0">
                <img src="{{ $fotoGuru }}" alt="Foto Guru" class="w-16 h-16 rounded-full object-cover border-4 border-white shadow-md">
                <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-400 border-2 border-white rounded-full"></div>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1.5">Pengajar Kelas</p>
                <h3 class="text-lg font-bold text-gray-900 leading-tight">{{ $guru?->nama ?? 'Belum Diatur' }}</h3>
                <p class="text-sm font-medium text-gray-500 mt-0.5">NIP: {{ $guru?->nip ?? '-' }}</p>
            </div>
        </div>
    </div>

    @if($sawDetail)
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Perhitungan Skor Akhir (SAW)</h3>
                    <p class="text-sm font-medium text-gray-500 mt-1">Peringkat Anda: <strong class="text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">#{{ $sawDetail['rank'] }}</strong> dari {{ $sawDetail['total_siswa'] }} Siswa di Kelas</p>
                </div>
                <div class="text-left sm:text-right bg-white px-5 py-3 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Total Nilai (V)</p>
                    <span class="text-3xl font-black text-blue-600">{{ $sawDetail['skor_akhir'] }}</span>
                </div>
            </div>

            <div class="p-6 overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead>
                        <tr class="border-b-2 border-gray-100">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase">Kriteria & Bobot</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase text-center">Nilai Asli (X)</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase text-center bg-gray-50 rounded-t-lg">Nilai Max Kelas</th>
                            <th class="py-3 px-4 text-xs font-bold text-indigo-500 uppercase text-center">Normalisasi (R)</th>
                            <th class="py-3 px-4 text-xs font-bold text-blue-500 uppercase text-center">Sumbangan Poin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <p class="text-sm font-bold text-gray-800">C1: Nilai Akademik</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded">Maksimal: {{ $sawDetail['w_c1'] * 100 }} Poin</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center font-semibold text-gray-700">{{ $sawDetail['c1_nilai'] }}</td>
                            <td class="py-4 px-4 text-center font-semibold text-gray-500 bg-gray-50">{{ $sawDetail['max_c1'] }}</td>
                            <td class="py-4 px-4 text-center font-bold text-indigo-600 bg-indigo-50/30">
                                {{ $sawDetail['norm_c1'] }}
                                <span class="text-[10px] text-gray-400 block font-normal">({{ $sawDetail['c1_nilai'] }} / {{ $sawDetail['max_c1'] }})</span>
                            </td>
                            <td class="py-4 px-4 text-center font-bold text-blue-600 bg-blue-50/30">
                                <span class="text-[10px] text-gray-400 block font-normal">{{ $sawDetail['norm_c1'] }} × {{ $sawDetail['w_c1'] * 100 }}</span>
                                <span class="text-lg">{{ round($sawDetail['norm_c1'] * $sawDetail['w_c1'] * 100, 1) }}</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <p class="text-sm font-bold text-gray-800">C2: Kedisiplinan</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded">Maksimal: {{ $sawDetail['w_c2'] * 100 }} Poin</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center font-semibold text-gray-700">{{ $sawDetail['c2_nilai'] }}%</td>
                            <td class="py-4 px-4 text-center font-semibold text-gray-500 bg-gray-50">{{ $sawDetail['max_c2'] }}%</td>
                            <td class="py-4 px-4 text-center font-bold text-indigo-600 bg-indigo-50/30">
                                {{ $sawDetail['norm_c2'] }}
                                <span class="text-[10px] text-gray-400 block font-normal">({{ $sawDetail['c2_nilai'] }} / {{ $sawDetail['max_c2'] }})</span>
                            </td>
                            <td class="py-4 px-4 text-center font-bold text-blue-600 bg-blue-50/30">
                                <span class="text-[10px] text-gray-400 block font-normal">{{ $sawDetail['norm_c2'] }} × {{ $sawDetail['w_c2'] * 100 }}</span>
                                <span class="text-lg">{{ round($sawDetail['norm_c2'] * $sawDetail['w_c2'] * 100, 1) }}</span>
                            </td>
                        </tr>
                        <tr class="border-t-2 border-gray-100">
                            <td colspan="4" class="py-5 px-4 text-right text-sm font-bold text-gray-600 uppercase tracking-widest">Total Skor Akhir =</td>
                            <td class="py-5 px-4 text-center font-black text-2xl text-blue-700 bg-blue-50">
                                {{ $sawDetail['skor_akhir'] }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mt-6">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Riwayat Tugas</h3>
            <p class="text-xs text-gray-500">Daftar tugas yang mempengaruhi nilai evaluasi Anda di atas.</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-gray-100">
                        <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Judul Tugas</th>
                        <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Waktu Pengumpulan</th>
                        <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Status Waktu</th>
                        <th class="py-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Nilai Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengumpulans as $p)
                        @php
                            $isLate = \Carbon\Carbon::parse($p->created_at)->greaterThan($p->tugas->batas_waktu);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6">
                                <h3 class="text-sm font-bold text-gray-900">{{ $p->tugas->judul }}</h3>
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-500 font-medium">
                                {{ \Carbon\Carbon::parse($p->created_at)->locale('id')->isoFormat('D MMM Y - HH:mm') }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($isLate)
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg bg-red-50 text-red-600 text-[10px] font-bold uppercase tracking-wide border border-red-100">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase tracking-wide border border-emerald-100">
                                        Tepat Waktu
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($p->nilai)
                                    <span class="inline-flex items-center justify-center min-w-[3rem] px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 font-black text-lg shadow-sm">
                                        {{ $p->nilai->nilai }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wide">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-500">Belum ada riwayat tugas untuk mata pelajaran ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection