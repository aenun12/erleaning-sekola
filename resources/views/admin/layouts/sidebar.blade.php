{{-- ============================================================
     SIDEBAR ADMIN (Pure Tailwind CSS Standard)
     Menu: Dashboard | Kelola Kelas | Kelola Guru | Kelola Siswa | 
           Tahun Ajaran | Mata Pelajaran | Jadwal Mengajar | Laporan Akademik
     ============================================================ --}}
<aside
    class="fixed top-0 left-0 z-50 h-screen flex flex-col w-[260px] bg-white border-r border-slate-200
           transition-transform duration-300 ease-in-out flex-shrink-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>

    {{-- ---- LOGO ---- --}}
    <div class="flex items-center justify-between h-16 px-5 border-b border-slate-100 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Mathla'ul Anwar" class="w-9 h-auto object-contain flex-shrink-0">
            
            <div class="leading-tight">
                <p class="text-sm font-bold text-slate-800 tracking-tight">E-Learning</p>
                <p class="text-[10px] text-slate-400 font-medium tracking-wide uppercase">SMK Mathla'ul Anwar</p>
            </div>
        </a>
        
        <button
            @click="sidebarOpen = false"
            class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- ---- NAV MENU ---- --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">

        {{-- Group: Overview --}}
        <div>
            <p class="px-3 mb-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Overview</p>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>
        </div>

        {{-- Group: Manajemen (management) --}}
        <div class="pt-4 pb-1">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Manajemen</p>

            {{-- Kelola Kelas --}}
            <a href="{{ route('admin.kelas.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.kelas.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.kelas.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </span>
                <span>Kelola Kelas</span>
            </a>

            {{-- Kelola Guru --}}
            <a href="{{ route('admin.guru.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.guru.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.guru.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </span>
                <span>Kelola Guru</span>
            </a>

            {{-- Kelola Siswa --}}
            <a href="{{ route('admin.siswa.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.siswa.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.siswa.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                <span>Kelola Siswa</span>
            </a>
        </div>

        {{-- Group: Akademik (academic-related) --}}
        <div class="pt-4 pb-1">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Akademik</p>

            {{-- Tahun Ajaran --}}
            <a href="{{ route('admin.tahun-ajaran.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.tahun-ajaran.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.tahun-ajaran.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </span>
                <span>Tahun Ajaran</span>
            </a>

            {{-- Mata Pelajaran --}}
            <a href="{{ route('admin.mapel.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.mapel.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.mapel.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </span>
                <span>Mata Pelajaran</span>
            </a>

            {{-- Jadwal Mengajar (Plotting) --}}
            <a href="{{ route('admin.jadwal.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.jadwal.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.jadwal.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                <span>Jadwal Mengajar</span>
            </a>
        </div>

        {{-- Group: Laporan --}}
        <div class="pt-4 pb-1">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Laporan</p>

            {{-- Laporan Akademik --}}
            <a href="{{ route('admin.laporan.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors group {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('admin.laporan.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
                <span>Laporan Akademik</span>
            </a>
        </div>

    </nav>

    {{-- ---- USER CARD (bottom) ---- --}}
    <div class="flex-shrink-0 border-t border-slate-100 p-3">
        <div x-data="{ confirmLogout: false }" class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-slate-50 transition-colors">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 overflow-hidden">
                @if(optional(Auth::user())->foto)
                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil {{ Auth::user()->username }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr(Auth::user()->username ?? 'A', 0, 2)) }}
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-700 truncate">{{ Auth::user()->username ?? 'Admin' }}</p>
                <p class="text-xs text-slate-400">Administrator</p>
                <p class="text-xs text-slate-400">NIP: {{ Auth::user()->admin->nip ?? Auth::user()->guru->nip ?? '-' }}</p>
            </div>
            <button
                type="button"
                title="Keluar"
                @click="$dispatch('open-logout-modal')"
                class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors focus:outline-none"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </div>
    </div>

</aside>