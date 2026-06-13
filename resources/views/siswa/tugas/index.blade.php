@extends('siswa.layouts.app')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8"> {{-- Diubah space-y-8 agar lebih renggang --}}
    
    {{-- Header & Filter Section (Berdiri Sendiri) --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 sm:p-8 bg-gradient-to-r from-orange-500 to-orange-600 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-center md:text-left text-white">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Daftar Tugas Saya</h2>
                <p class="mt-1 text-orange-100 text-sm sm:text-base">Kelola dan selesaikan tugas-tugasmu tepat waktu.</p>
            </div>
            <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm hidden sm:block">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
        </div>

        <div class="p-5 sm:p-6 bg-white border-t border-gray-100">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" id="searchInput" placeholder="Cari judul tugas..." class="block w-full pl-11 pr-4 py-3.5 border border-gray-200 rounded-xl leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors text-sm font-medium">
                </div>

                <div class="md:w-64 relative">
                    <select id="mapelFilter" class="block w-full pl-4 pr-10 py-3.5 border border-gray-200 rounded-xl leading-5 bg-gray-50 focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors text-sm font-bold text-gray-700 cursor-pointer appearance-none">
                        <option value="all">Semua Mata Pelajaran</option>
                        @php
                            $uniqueMapels = $tugas->pluck('mapel.nama_mapel')->unique()->filter();
                        @endphp
                        @foreach($uniqueMapels as $mapelName)
                            <option value="{{ strtolower($mapelName) }}">{{ $mapelName }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>

                <div class="md:w-56 relative">
                    <select id="statusFilter" class="block w-full pl-4 pr-10 py-3.5 border border-gray-200 rounded-xl leading-5 bg-gray-50 focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors text-sm font-bold text-gray-700 cursor-pointer appearance-none">
                        <option value="all">Semua Status</option>
                        <option value="belum">Belum Dikerjakan</option>
                        <option value="diserahkan">Diserahkan</option>
                        <option value="terlambat">Terlambat</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Tugas Section (Terpisah dari Header) --}}
    <div>
        @if($tugas->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" id="taskContainer"> {{-- Diubah gap-nya agar lebih lega --}}
                @foreach($tugas as $t)
                    @php
                        // Menentukan Status Tugas
                        $isSubmitted = $t->pengumpulan->count() > 0;
                        $isLate = now()->startOfDay() > \Carbon\Carbon::parse($t->batas_waktu)->endOfDay();
                        
                        if($isSubmitted) {
                            $status_key = 'diserahkan';
                            $status_label = 'Selesai';
                            $status_color = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                            $status_icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                        } elseif($isLate) {
                            $status_key = 'terlambat';
                            $status_label = 'Terlambat';
                            $status_color = 'bg-red-100 text-red-700 border-red-200';
                            $status_icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                        } else {
                            $status_key = 'belum';
                            $status_label = 'Tugas Aktif';
                            $status_color = 'bg-orange-100 text-orange-700 border-orange-200';
                            $status_icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>';
                        }
                    @endphp

                    <div class="task-card flex flex-col bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 hover:border-orange-300 transition-all duration-300 overflow-hidden"
                         data-judul="{{ strtolower($t->judul) }}"
                         data-mapel="{{ strtolower($t->mapel->nama_mapel ?? '') }}"
                         data-status="{{ $status_key }}">
                        
                        <div class="p-6 md:p-7 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-5">
                                <span class="text-[10px] font-black px-3 py-1.5 bg-gray-100 text-gray-600 rounded-lg uppercase tracking-wider truncate max-w-[130px]">
                                    {{ $t->mapel->nama_mapel ?? 'Mapel' }}
                                </span>
                                
                                <span class="text-[10px] font-extrabold px-3 py-1.5 rounded-lg flex items-center border uppercase tracking-wider {{ $status_color }}">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $status_icon !!}</svg>
                                    {{ $status_label }}
                                </span>
                            </div>
                            
                            <h3 class="text-xl font-extrabold text-gray-900 mb-3 leading-snug line-clamp-2">{{ $t->judul }}</h3>
                            
                            <div class="mt-auto pt-4 flex items-center text-sm font-medium {{ $isLate && !$isSubmitted ? 'text-red-600' : 'text-gray-500' }}">
                                <svg class="w-5 h-5 mr-2.5 {{ $isLate && !$isSubmitted ? 'text-red-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Tenggat: <span class="font-bold ml-1">{{ \Carbon\Carbon::parse($t->batas_waktu)->locale('id')->isoFormat('D MMMM Y') }}</span>
                            </div>
                        </div>
                        
                        <div class="p-4 bg-gray-50/80 border-t border-gray-100">
                            <a href="{{ route('siswa.tugas.show', $t->id) }}" class="flex items-center justify-center w-full px-4 py-3.5 bg-white border-2 border-orange-500 text-orange-600 rounded-xl font-black hover:bg-orange-500 hover:text-white transition-colors duration-200 shadow-sm hover:shadow-orange-500/20 active:scale-[0.98]">
                                <span>Lihat Detail Tugas</span>
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="emptyFilterState" class="hidden text-center py-16 bg-white rounded-3xl border border-gray-100 border-dashed">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Tugas tidak ditemukan</h3>
                <p class="mt-2 text-sm text-gray-500">Coba ubah kata kunci pencarian atau filter yang Anda gunakan.</p>
            </div>
            
        @else
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm">
                <img src="https://illustrations.popsy.co/amber/student-going-to-school.svg" alt="No Tasks" class="mx-auto h-48 w-48 opacity-80 mb-6">
                <h3 class="text-xl font-bold text-gray-900">Yeay! Belum ada tugas</h3>
                <p class="mt-2 text-base text-gray-500 max-w-sm mx-auto">Santai sejenak, tidak ada tugas yang diberikan oleh guru untuk kelasmu saat ini.</p>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('searchInput');
        const mapelFilter = document.getElementById('mapelFilter');
        const statusFilter = document.getElementById('statusFilter');
        const taskCards = document.querySelectorAll('.task-card');
        const emptyState = document.getElementById('emptyFilterState');

        function filterTasks() {
            const searchTerm = searchInput.value.toLowerCase();
            const mapelValue = mapelFilter.value;
            const statusValue = statusFilter.value;
            let visibleCount = 0;

            taskCards.forEach(card => {
                const title = card.getAttribute('data-judul');
                const mapel = card.getAttribute('data-mapel');
                const status = card.getAttribute('data-status');

                // Logika pencocokan
                const matchesSearch = title.includes(searchTerm);
                const matchesMapel = (mapelValue === 'all') || (mapel === mapelValue);
                const matchesStatus = (statusValue === 'all') || (status === statusValue);

                if (matchesSearch && matchesMapel && matchesStatus) {
                    card.style.display = "flex";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            // Tampilkan state kosong jika tidak ada tugas yang lolos filter
            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? "block" : "none";
            }
        }

        // Jalankan filter saat ada interaksi dari user
        if(searchInput) searchInput.addEventListener('input', filterTasks);
        if(mapelFilter) mapelFilter.addEventListener('change', filterTasks);
        if(statusFilter) statusFilter.addEventListener('change', filterTasks);
    });
</script>
@endsection