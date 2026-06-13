<div 
    x-cloak
    x-show="sidebarOpen" 
    x-transition.opacity.duration.300ms
    class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden backdrop-blur-sm" 
    @click.stop="sidebarOpen = false">
</div>

<aside 
    x-cloak
    :class="{
        'translate-x-0': sidebarOpen,
        '-translate-x-full': !sidebarOpen,
        'lg:-ml-64': !desktopSidebarOpen
    }"
    class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 bg-white shadow-2xl transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 lg:shadow-xl border-r border-gray-200">
    
    {{-- ---- LOGO ---- --}}
    <div class="flex items-center justify-between h-16 px-4 border-b border-gray-100 bg-white flex-shrink-0">
        <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Mathla'ul Anwar" class="w-9 h-auto object-contain flex-shrink-0">
            
            <div class="leading-tight">
                <p class="text-sm font-bold text-gray-800 tracking-tight">Portal Siswa</p>
                <p class="text-[10px] text-gray-400 font-medium tracking-wide uppercase">SMK Mathla'ul Anwar</p>
            </div>
        </a>
        
        <button @click.stop="sidebarOpen = false" type="button" class="lg:hidden p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors focus:outline-none cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    
    {{-- ---- NAV MENU ---- --}}
    <nav class="flex-1 px-4 py-6 space-y-8 overflow-y-auto bg-white">
        
        <div>
            <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Utama</p>
            <div class="space-y-1">
                <a href="{{ route('siswa.dashboard') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('siswa.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('siswa.dashboard') ? 'text-white' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium">Beranda</span>
                </a>

                <a href="{{ route('siswa.materi.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('siswa.materi.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('siswa.materi.*') ? 'text-white' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span class="font-medium">Mata Pelajaran</span>
                </a>

                <a href="{{ route('siswa.jadwal.index') }}" 
                     class="flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl transition-all duration-200 group {{ request()->routeIs('siswa.jadwal.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-gray-600 hover:bg-slate-100 hover:text-gray-900' }}">
                        <svg class="w-5 h-5 mr-3 transition-colors duration-200 {{ request()->routeIs('siswa.jadwal.*') ? 'text-white' : 'text-gray-400 group-hover:text-gray-600' }}" 
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Jadwal Pembelajaran</span>
                </a>
            </div>
        </div>

        <div>
            <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Akademik</p>
            <div class="space-y-1">
                <a href="{{ route('siswa.tugas.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('siswa.tugas.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('siswa.tugas.*') ? 'text-white' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span class="font-medium">Pengumpulan Tugas</span>
                </a>

                <a href="{{ route('siswa.nilai.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('siswa.nilai.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('siswa.nilai.*') ? 'text-white' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="font-medium">Lihat Nilai</span>
                </a>

                <a href="{{ route('siswa.presensi.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('siswa.presensi.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('siswa.presensi.*') ? 'text-white' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="font-medium">Lihat Presensi</span>
                </a>
            </div>
        </div>
        
    </nav>
</aside>