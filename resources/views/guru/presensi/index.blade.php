@extends('guru.layouts.app')
@section('title', 'Kelola Presensi')
@section('header_title', 'Absensi Harian Siswa')

@section('content')
<div class="space-y-6">

    {{-- Toast Notification --}}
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

    {{-- Filter Data Area --}}
    <div class="bg-white p-6 rounded-3xl border border-slate-200/60 shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-6">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Jurnal Kehadiran
            </h2>
            <p class="text-sm text-slate-500 mt-1">Pilih kelas, mata pelajaran, dan atur tanggal untuk mengisi absensi harian.</p>
        </div>
        
        <form action="{{ route('guru.presensi.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full xl:w-auto">
            
            {{-- Filter Kelas --}}
            <div class="relative w-full sm:w-48">
                <select name="kelas_id" required class="w-full pl-4 pr-10 border-slate-200 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-3 font-medium text-slate-700 bg-slate-50/50 appearance-none">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ $kelas_id == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                </div>
            </div>

            {{-- Filter Mata Pelajaran (Baru ditambahkan) --}}
            <div class="relative w-full sm:w-48">
                <select name="mapel_id" required class="w-full pl-4 pr-10 border-slate-200 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-3 font-medium text-slate-700 bg-slate-50/50 appearance-none">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" {{ $mapel_id == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                </div>
            </div>
            
            {{-- Filter Tanggal --}}
            <div class="relative w-full sm:w-44">
                <input type="date" name="tanggal" value="{{ $tanggal }}" required class="w-full border-slate-200 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 text-sm py-3 font-medium text-slate-700 bg-slate-50/50">
            </div>

            <button type="submit" class="w-full sm:w-auto bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-slate-900/20 active:scale-95 whitespace-nowrap">
                Tampilkan Data
            </button>
        </form>
    </div>

    {{-- KONDISI 1: JIKA JADWAL TIDAK VALID (GURU TIDAK MENGAJAR KELAS/MAPEL TERSEBUT) --}}
    @if($kelas_id && $mapel_id && !$validJadwal)
        <div class="bg-red-50 p-12 rounded-3xl border border-red-200/60 shadow-sm text-center mt-6">
            <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <h3 class="text-lg font-bold text-red-700">Akses Ditolak</h3>
            <p class="text-sm text-red-500 mt-2">Anda tidak memiliki jadwal untuk mengajar Mata Pelajaran ini di Kelas tersebut.</p>
        </div>

    {{-- KONDISI 2: DATA ADA & JADWAL VALID --}}
    @elseif($kelas_id && $mapel_id && $validJadwal && count($siswas) > 0)
        
        {{-- Form Input Presensi Massal --}}
        <form action="{{ route('guru.presensi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            <input type="hidden" name="kelas_id" value="{{ $kelas_id }}">
            <input type="hidden" name="mapel_id" value="{{ $mapel_id }}"> {{-- WAJIB ADA AGAR MASUK KE DB --}}

            <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden flex flex-col mt-6">
                
                {{-- Toolbar Tabel --}}
                <div class="p-5 bg-emerald-50/50 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-sm">Lembar Absensi Siswa</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">
                            Tanggal: <span class="text-emerald-600 font-bold">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</span> | 
                            Kelas: <span class="text-emerald-600 font-bold">{{ $kelasList->firstWhere('id', $kelas_id)->nama_kelas ?? '' }}</span> |
                            Mapel: <span class="text-emerald-600 font-bold">{{ $mapelList->firstWhere('id', $mapel_id)->nama_mapel ?? '' }}</span>
                        </p>
                    </div>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-all shadow-md shadow-emerald-500/20 active:scale-95 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan Semua Presensi
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-max">
                        <thead>
                            <tr class="bg-white border-b border-slate-200 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                                <th class="py-4 px-6 text-center w-16">No</th>
                                <th class="py-4 px-6">Nama Lengkap & NISN</th>
                                <th class="py-4 px-6 text-center w-[300px]">Status Kehadiran</th>
                                <th class="py-4 px-6 w-64">Catatan / Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($siswas as $idx => $siswa)
                                @php
                                    $data = $presensiHariIni[$siswa->id] ?? null;
                                    $status = $data ? $data->status : 'hadir'; // Default Hadir
                                    $keterangan = $data ? $data->keterangan : '';
                                @endphp
                                
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="py-4 px-6 text-center text-sm font-semibold text-slate-400">
                                        {{ $idx + 1 }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="text-sm font-bold text-slate-800">{{ $siswa->nama }}</p>
                                        <p class="text-[11px] text-slate-500 font-medium">{{ $siswa->nisn ?? '-' }}</p>
                                    </td>
                                    
                                    {{-- Radio Button Status (UI Modern) --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-center gap-1 bg-slate-100/80 p-1 rounded-xl w-fit mx-auto border border-slate-200/60">
                                            
                                            {{-- Hadir --}}
                                            <label class="cursor-pointer relative">
                                                <input type="radio" name="presensi[{{ $siswa->id }}][status]" value="hadir" class="peer sr-only" {{ $status == 'hadir' ? 'checked' : '' }}>
                                                <div class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-500 transition-all peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:shadow-sm hover:text-slate-700">Hadir</div>
                                            </label>

                                            {{-- Izin --}}
                                            <label class="cursor-pointer relative">
                                                <input type="radio" name="presensi[{{ $siswa->id }}][status]" value="izin" class="peer sr-only" {{ $status == 'izin' ? 'checked' : '' }}>
                                                <div class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-500 transition-all peer-checked:bg-blue-500 peer-checked:text-white peer-checked:shadow-sm hover:text-slate-700">Izin</div>
                                            </label>

                                            {{-- Sakit --}}
                                            <label class="cursor-pointer relative">
                                                <input type="radio" name="presensi[{{ $siswa->id }}][status]" value="sakit" class="peer sr-only" {{ $status == 'sakit' ? 'checked' : '' }}>
                                                <div class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-500 transition-all peer-checked:bg-amber-500 peer-checked:text-white peer-checked:shadow-sm hover:text-slate-700">Sakit</div>
                                            </label>

                                            {{-- Alfa --}}
                                            <label class="cursor-pointer relative">
                                                <input type="radio" name="presensi[{{ $siswa->id }}][status]" value="alfa" class="peer sr-only" {{ $status == 'alfa' ? 'checked' : '' }}>
                                                <div class="px-3 py-1.5 rounded-lg text-xs font-bold text-slate-500 transition-all peer-checked:bg-red-500 peer-checked:text-white peer-checked:shadow-sm hover:text-slate-700">Alfa</div>
                                            </label>

                                        </div>
                                    </td>
                                    
                                    {{-- Input Keterangan --}}
                                    <td class="py-4 px-6">
                                        <input type="text" name="presensi[{{ $siswa->id }}][keterangan]" value="{{ $keterangan }}" 
                                               class="w-full text-xs font-medium rounded-xl border-slate-200 focus:ring-emerald-500 focus:border-emerald-500 bg-white placeholder:text-slate-400 py-2.5"
                                               placeholder="Catatan tambahan (Opsional)...">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

    {{-- KONDISI 3: JIKA KELAS DAN MAPEL DIPILIH TAPI TIDAK ADA SISWA --}}
    @elseif($kelas_id && $mapel_id)
        <div class="bg-white p-12 rounded-3xl border border-slate-200/60 shadow-sm text-center mt-6">
            <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 114 0v2m-4 0h4m-4 0H5m12 0h2"/></svg>
            <h3 class="text-lg font-bold text-slate-700">Tidak Ada Siswa</h3>
            <p class="text-sm text-slate-500 mt-2">Belum ada data siswa yang terdaftar di kelas ini.</p>
        </div>

    {{-- KONDISI 4: KONDISI AWAL (BELUM MEMILIH) --}}
    @else
        <div class="bg-emerald-900 rounded-[2rem] p-12 shadow-2xl relative overflow-hidden text-center mt-6 border border-emerald-800">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
            <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-emerald-500 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
            <div class="relative z-10">
                <div class="w-20 h-20 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-md border border-emerald-400/30 shadow-inner">
                    <svg class="w-10 h-10 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-2xl font-extrabold text-white mb-3 tracking-tight">Mulai Mengabsen Siswa</h3>
                <p class="text-sm text-emerald-100 max-w-md mx-auto leading-relaxed font-medium">Pilih kelas dan mata pelajaran yang Anda ajar pada menu di atas untuk menampilkan daftar hadir. Secara bawaan, seluruh siswa akan diisi berstatus "Hadir".</p>
            </div>
        </div>
    @endif

</div>
@endsection