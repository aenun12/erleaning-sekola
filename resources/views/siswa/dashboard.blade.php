@extends('siswa.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-6 sm:py-8 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        {{-- ==========================================
             BANNER WELCOME (Dengan efek organik)
             ========================================== --}}
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-600 via-indigo-600 to-indigo-800 shadow-[0_8px_30px_rgb(37,99,235,0.2)]">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-64 h-64 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 -ml-12 -mb-12 w-40 h-40 rounded-full bg-blue-400/20 blur-2xl pointer-events-none"></div>
            <div class="absolute top-1/2 right-1/4 w-32 h-32 rounded-full bg-indigo-300/20 blur-xl pointer-events-none transform -translate-y-1/2"></div>

            <div class="relative z-10 px-6 py-10 sm:px-12 sm:py-14 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left flex-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 backdrop-blur-md mb-4">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <span class="text-xs font-medium text-blue-50 tracking-wide uppercase">Tahun Ajaran Aktif</span>
                    </div>
                    
                    @php
                        $fullName = optional($siswa->user)->name ?? optional(Auth::user())->name ?? optional(Auth::user())->username ?? 'Siswa';
                        $firstName = trim(explode(' ', $fullName)[0]);
                    @endphp
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-3">
                        Halo, {{ $firstName }}!
                    </h1>

                    <div id="banner-messages" x-data="bannerMessages({{ (int) $tugasBelumSelesai }})" x-init="start()" class="text-blue-100/90 text-base sm:text-lg max-w-2xl leading-relaxed">
                        <p x-text="currentMessage" class="transition-opacity duration-500"></p>
                        <noscript>
                            <p class="text-blue-100/90 text-base sm:text-lg max-w-2xl leading-relaxed">
                                Siap untuk belajar hari ini? Saat ini kamu memiliki
                                <span class="font-bold text-white bg-white/20 px-2 py-0.5 rounded-md">{{ $tugasBelumSelesai }} tugas</span>
                                yang belum dikumpulkan. Mari selesaikan satu per satu!
                            </p>
                        </noscript>
                    </div>
                </div>
                
                <div class="hidden md:flex flex-shrink-0">
                    <div class="p-4 bg-white/10 rounded-3xl border border-white/20 backdrop-blur-md shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500">
                        <img src="{{ asset('images/logo-smk.png') }}" alt="Logo" class="w-24 h-24 object-contain filter drop-shadow-lg">
                    </div>
                </div>
            </div>
        </div>

        {{-- ==========================================
             STATISTIK SINGKAT (KPI Cards)
             ========================================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center flex-shrink-0 border border-red-100/50">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500 mb-1">Tugas Tertunda</p>
                    <div class="flex items-end gap-2">
                        <h3 class="text-2xl font-black text-slate-800 leading-none">{{ $tugasBelumSelesai }}</h3>
                        <span class="text-sm text-slate-400 font-medium mb-0.5">tugas</span>
                    </div>
                </div>
            </div>

            {{-- Kartu Peringkat (Menggantikan Kartu Jumlah Mapel) --}}
            @php
                $rankColor = 'bg-slate-50 text-slate-600 border-slate-200'; // Default
                $rankIconColor = 'text-slate-500';
                
                if($rankingSiswa == 1) {
                    $rankColor = 'bg-amber-100 text-amber-700 border-amber-300 shadow-[0_0_15px_rgba(251,191,36,0.3)]';
                    $rankIconColor = 'text-amber-500';
                } elseif($rankingSiswa == 2) {
                    $rankColor = 'bg-gray-100 text-gray-700 border-gray-300 shadow-[0_0_15px_rgba(156,163,175,0.3)]';
                    $rankIconColor = 'text-gray-500';
                } elseif($rankingSiswa == 3) {
                    $rankColor = 'bg-orange-100 text-orange-800 border-orange-300 shadow-[0_0_15px_rgba(249,115,22,0.3)]';
                    $rankIconColor = 'text-orange-500';
                } elseif($rankingSiswa > 3 && $rankingSiswa > 0) {
                    $rankColor = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                    $rankIconColor = 'text-indigo-500';
                }
            @endphp

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-20 h-20 {{ $rankColor }} opacity-20 rounded-full blur-2xl group-hover:scale-150 transition-transform"></div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 border relative z-10 {{ $rankColor }}">
                    <svg class="w-7 h-7 {{ $rankIconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <div class="relative z-10">
                    <p class="text-sm font-semibold text-slate-500 mb-1">Peringkat Kelas</p>
                    <div class="flex items-baseline gap-1">
                        @if($rankingSiswa > 0)
                            <h3 class="text-2xl font-black text-slate-800 leading-none">#{{ $rankingSiswa }}</h3>
                            <span class="text-xs text-slate-400 font-medium">dari {{ $totalSiswaDiKelas }}</span>
                        @else
                            <h3 class="text-lg font-bold text-slate-400 leading-none">N/A</h3>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center flex-shrink-0 border border-emerald-100/50">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-500 mb-1">Rata-rata Nilai</p>
                    <div class="flex items-end gap-2">
                        <h3 class="text-2xl font-black text-slate-800 leading-none">{{ $rataRataNilai }}</h3>
                        <span class="text-sm text-emerald-500 font-bold mb-0.5 ml-1">/ 100</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==========================================
             MENU AKSI CEPAT (Interactive Grid)
             ========================================== --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-slate-800 tracking-tight">Akses Cepat</h3>
            </div>
            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('siswa.materi.index') }}" class="group relative flex flex-col p-5 bg-white rounded-[1.5rem] border border-slate-100 shadow-[0_2px_10px_rgb(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgb(37,99,235,0.1)] hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-full blur-xl -mr-10 -mt-10 transition-transform group-hover:scale-150"></div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-4 relative z-10 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1 relative z-10">Materi Kelas</h4>
                    <p class="text-xs text-slate-500 relative z-10 line-clamp-1">Pelajari modul terbaru</p>
                </a>
                
                <a href="{{ route('siswa.tugas.index') }}" class="group relative flex flex-col p-5 bg-white rounded-[1.5rem] border border-slate-100 shadow-[0_2px_10px_rgb(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgb(249,115,22,0.1)] hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-50 rounded-full blur-xl -mr-10 -mt-10 transition-transform group-hover:scale-150"></div>
                    <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center mb-4 relative z-10 group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1 relative z-10">Pengumpulan</h4>
                    <p class="text-xs text-slate-500 relative z-10 line-clamp-1">Kirim tugasmu di sini</p>
                </a>

                <a href="{{ route('siswa.nilai.index') }}" class="group relative flex flex-col p-5 bg-white rounded-[1.5rem] border border-slate-100 shadow-[0_2px_10px_rgb(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgb(16,185,129,0.1)] hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-full blur-xl -mr-10 -mt-10 transition-transform group-hover:scale-150"></div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4 relative z-10 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1 relative z-10">Rekap Nilai</h4>
                    <p class="text-xs text-slate-500 relative z-10 line-clamp-1">Pantau hasil belajarmu</p>
                </a>

                <a href="{{ route('siswa.presensi.index') }}" class="group relative flex flex-col p-5 bg-white rounded-[1.5rem] border border-slate-100 shadow-[0_2px_10px_rgb(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgb(139,92,246,0.1)] hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-violet-50 rounded-full blur-xl -mr-10 -mt-10 transition-transform group-hover:scale-150"></div>
                    <div class="w-12 h-12 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center mb-4 relative z-10 group-hover:bg-violet-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1 relative z-10">Kehadiran</h4>
                    <p class="text-xs text-slate-500 relative z-10 line-clamp-1">Cek rekap absensi</p>
                </a>
            </div>
        </div>

        {{-- ==========================================
             JADWAL & CHART (Main Content Section)
             ========================================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-10">
            
            <div class="lg:col-span-2 flex flex-col bg-white rounded-3xl shadow-[0_2px_20px_rgb(0,0,0,0.02)] border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-800 leading-tight">Jadwal Hari Ini</h2>
                            <p class="text-xs font-medium text-slate-500">{{ $hariIni }}, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 flex-1 bg-slate-50/30">
                    @if($jadwalHariIni->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($jadwalHariIni as $jadwal)
                            <div class="group flex items-start p-4 bg-white border border-slate-100 rounded-2xl hover:border-blue-300 hover:shadow-[0_8px_20px_rgb(37,99,235,0.08)] transition-all duration-300 cursor-default">
                                <div class="flex flex-col items-center justify-center w-[70px] py-2 rounded-xl bg-slate-50 text-slate-600 border border-slate-100 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-colors duration-300 flex-shrink-0">
                                    <span class="text-sm font-black">{{ \Carbon\Carbon::parse($jadwal->periode_start)->format('H:i') }}</span>
                                    <span class="text-[10px] font-semibold opacity-70 my-0.5">s/d</span>
                                    <span class="text-sm font-black">{{ \Carbon\Carbon::parse($jadwal->periode_end)->format('H:i') }}</span>
                                </div>
                                
                                <div class="ml-4 flex-1 min-w-0">
                                    <h3 class="text-base font-bold text-slate-800 group-hover:text-blue-600 transition-colors duration-300 truncate">
                                        {{ $jadwal->mapel->nama_mapel }}
                                    </h3>
                                    <div class="mt-1 flex items-center text-xs font-medium text-slate-500">
                                        <svg class="w-4 h-4 mr-1.5 text-slate-400 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span class="truncate">{{ $jadwal->guru->user->name ?? 'Belum Diatur' }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-10 h-full text-center">
                            <div class="w-24 h-24 mb-4 rounded-full bg-blue-50 flex items-center justify-center">
                                <svg class="w-12 h-12 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-1">Tidak Ada Jadwal Kelas</h3>
                            <p class="text-sm text-slate-500 max-w-xs">Asyik, hari ini kosong! Gunakan waktu luangmu untuk mengulang materi atau istirahat.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-1 flex flex-col bg-white rounded-3xl shadow-[0_2px_20px_rgb(0,0,0,0.02)] border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-800 leading-tight">Grafik Nilai</h2>
                    <div class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <div class="p-5 flex-1 relative w-full h-[300px] lg:h-auto min-h-[250px]">
                    <canvas id="nilaiChart" class="absolute inset-0 w-full h-full p-2"></canvas>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('nilaiChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const dataNilai = {!! json_encode($chartData) !!};

        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.8)'); 
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.2)'); 

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Rata-rata',
                    data: dataNilai,
                    backgroundColor: gradient,
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 0,
                    borderRadius: 6, 
                    borderSkipped: false, 
                    barThickness: 'flex',
                    maxBarThickness: 35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(226, 232, 240, 0.6)', 
                            drawBorder: false,
                            borderDash: [5, 5] 
                        },
                        ticks: {
                            color: '#94a3b8', 
                            font: { size: 11, family: "'Figtree', sans-serif" }
                        }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            color: '#64748b', 
                            font: { size: 12, family: "'Figtree', sans-serif", weight: '600' }
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)', 
                        titleFont: { size: 13, family: "'Figtree', sans-serif" },
                        bodyFont: { size: 14, family: "'Figtree', sans-serif", weight: 'bold' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Nilai: ' + context.parsed.y;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
    <script>
        function bannerMessages(pendingCount) {
            return {
                messages: pendingCount > 0 ? [
                    `Kamu punya ${pendingCount} tugas — ayo selesaikan satu demi satu, kamu pasti bisa! 💪`,
                    `Fokus 25 menit, istirahat 5 menit. Coba teknik Pomodoro untuk menyelesaikan tugasmu! ⏱️`,
                    `Pilih satu tugas, mulai sekarang. Langkah kecil hari ini, hasil besar nanti.`
                ] : [
                    'Hari ini bebas tugas — nikmati waktu untuk istirahat atau baca ulang materi 📚',
                    'Coba periksa materi terbaru atau kerjakan latihan tambahan untuk memperkuat pemahamanmu ✨',
                    'Waktu yang tepat untuk mengecek catatan dan merencanakan minggu depan. Santai, tapi produktif! ☕'
                ],
                idx: 0,
                currentMessage: pendingCount > 0 ? `Kamu punya ${pendingCount} tugas — ayo selesaikan satu demi satu, kamu pasti bisa! 💪` : 'Hari ini bebas tugas — nikmati waktu untuk istirahat atau baca ulang materi 📚',
                interval: null,
                _listenersAttached: false,
                start() {
                    const el = document.querySelector('#banner-messages p');
                    const hasAlpine = typeof window.Alpine !== 'undefined';

                    if (!hasAlpine && el) el.textContent = this.currentMessage;

                    if (!this._listenersAttached && el) {
                        el.addEventListener('mouseenter', () => this.stop());
                        el.addEventListener('mouseleave', () => this.start());
                        this._listenersAttached = true;
                    }

                    this.interval = setInterval(() => {
                        this.idx = (this.idx + 1) % this.messages.length;
                        this.currentMessage = this.messages[this.idx];
                        if (!hasAlpine && el) el.textContent = this.currentMessage;
                    }, 4000);
                },
                stop() {
                    clearInterval(this.interval);
                }
            };
        }
    </script>
@endsection