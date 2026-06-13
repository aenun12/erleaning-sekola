@extends('siswa.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto" x-data="materiFilter()">
    
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Mata Pelajaran & Materi</h1>
            <p class="mt-2 text-sm text-gray-500">Jelajahi dan pelajari materi yang telah diunggah oleh guru Anda.</p>
        </div>
    </div>

    @if($materis->count() > 0)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <div class="flex flex-col md:flex-row gap-4">
                
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" x-model="search" placeholder="Cari judul atau deskripsi materi..." class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-gray-50 text-gray-900 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium">
                </div>

                <div class="w-full md:w-64">
                    <select x-model="selectedMapel" class="block w-full py-3 px-4 border border-gray-200 rounded-xl bg-gray-50 text-gray-700 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium cursor-pointer">
                        <option value="">Semua Mata Pelajaran</option>
                        <template x-for="mapel in uniqueMapels" :key="mapel">
                            <option :value="mapel" x-text="mapel"></option>
                        </template>
                    </select>
                </div>

                <div class="w-full md:w-64">
                    <select x-model="selectedGuru" class="block w-full py-3 px-4 border border-gray-200 rounded-xl bg-gray-50 text-gray-700 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm font-medium cursor-pointer">
                        <option value="">Semua Guru</option>
                        <template x-for="guru in uniqueGurus" :key="guru">
                            <option :value="guru" x-text="guru"></option>
                        </template>
                    </select>
                </div>
                
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="materi in filteredMateris" :key="materi.id">
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 border border-gray-100 flex flex-col h-full overflow-hidden group">
                    <div class="p-6 flex flex-col h-full relative">
                        
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 bg-blue-50 text-blue-700 border border-blue-100 text-xs font-bold rounded-full tracking-wide" x-text="materi.mapel?.nama_mapel || 'Umum'"></span>
                            <span class="text-[11px] text-gray-400 font-semibold" x-text="formatDate(materi.created_at)"></span>
                        </div>
                        
                        <h3 class="text-lg font-extrabold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-2 leading-tight" x-text="materi.judul"></h3>
                        
                        <p class="text-gray-500 text-sm mb-6 line-clamp-3 flex-grow" x-text="stripTags(materi.deskripsi || '')"></p>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-50 mt-auto">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shadow-sm" x-text="(materi.guru?.nama || 'G').charAt(0).toUpperCase()"></div>
                                <div>
                                    <p class="text-xs font-bold text-gray-700 leading-none" x-text="materi.guru?.nama || 'Nama Guru'"></p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">Pengajar</p>
                                </div>
                            </div>
                            
                            <a :href="getShowUrl(materi.id)" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-100 text-white text-sm font-semibold rounded-xl shadow-sm transition-all flex items-center gap-1">
                                Buka
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div x-cloak x-show="filteredMateris.length === 0" class="text-center bg-white rounded-3xl py-16 px-6 border border-gray-100 shadow-sm mt-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-50 text-red-500 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Materi Tidak Ditemukan</h3>
            <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">Coba gunakan kata kunci pencarian lain atau ubah filter mata pelajaran dan guru.</p>
            <button @click="search = ''; selectedMapel = ''; selectedGuru = ''" class="mt-4 px-4 py-2 text-sm font-semibold text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">Reset Filter</button>
        </div>

    @else
        <div class="text-center bg-white rounded-3xl py-16 px-6 border border-gray-100 shadow-sm mt-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-500 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Belum Ada Materi</h3>
            <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">Guru belum mengunggah materi pembelajaran untuk kelas Anda saat ini.</p>
        </div>
    @endif

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('materiFilter', () => ({
            search: '',
            selectedMapel: '',
            selectedGuru: '',
            
            // Data materi dari backend ke frontend
            materis: @json($materis),
            
            // Mapel Unik
            get uniqueMapels() {
                const mapels = this.materis.map(m => m.mapel?.nama_mapel).filter(Boolean);
                return [...new Set(mapels)];
            },
            
            // Guru Unik
            get uniqueGurus() {
                const gurus = this.materis.map(m => m.guru?.nama).filter(Boolean);
                return [...new Set(gurus)];
            },
            
            // Filtering Logic
            get filteredMateris() {
                return this.materis.filter(m => {
                    const titleMatch = (m.judul || '').toLowerCase().includes(this.search.toLowerCase());
                    const descMatch = (m.deskripsi || '').toLowerCase().includes(this.search.toLowerCase());
                    const matchSearch = titleMatch || descMatch;
                    
                    const matchMapel = this.selectedMapel === '' || (m.mapel?.nama_mapel === this.selectedMapel);
                    const matchGuru = this.selectedGuru === '' || (m.guru?.nama === this.selectedGuru);
                    
                    return matchSearch && matchMapel && matchGuru;
                });
            },
            
            formatDate(dateString) {
                if(!dateString) return '';
                const options = { year: 'numeric', month: 'short', day: 'numeric' };
                return new Date(dateString).toLocaleDateString('id-ID', options);
            },
            
            getShowUrl(id) {
                return `{{ url('siswa/materi') }}/${id}`;
            },
            
            stripTags(html) {
                if(!html) return '';
                let tmp = document.createElement("DIV");
                tmp.innerHTML = html;
                return tmp.textContent || tmp.innerText || "";
            }
        }));
    });
</script>
@endsection