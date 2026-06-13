{{-- ============================================================
     SIDEBAR GURU (Pure Tailwind CSS Standard)
     ============================================================ --}}
<aside
    class="fixed top-0 left-0 z-50 h-screen flex flex-col w-[260px] bg-white border-r border-slate-200/60
           transition-transform duration-300 ease-in-out flex-shrink-0 shadow-[4px_0_24px_rgba(0,0,0,0.02)]"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    {{-- ---- LOGO ---- --}}
    <div class="flex items-center justify-between h-16 px-5 border-b border-slate-100 flex-shrink-0">
        <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Mathla'ul Anwar" class="w-9 h-auto object-contain flex-shrink-0">
            
            <div class="leading-tight">
                <p class="text-sm font-bold text-slate-800 tracking-tight">Portal Guru</p>
                <p class="text-[10px] text-slate-400 font-medium tracking-wide uppercase">SMK Mathla'ul Anwar</p>
            </div>
        </a>
        
        {{-- Tombol Close X hanya tampil di Mobile --}}
        <button @click="sidebarOpen = false" class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 md:hidden transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- ---- NAV MENU ---- --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">

        {{-- Overview --}}
        <div>
            <p class="px-3 mb-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Overview</p>
            <a href="{{ route('guru.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 group {{ request()->routeIs('guru.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('guru.dashboard') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <span>Beranda</span>
            </a>
        </div>

        {{-- Pembelajaran --}}
        <div class="pt-4 pb-1">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pembelajaran</p>
            
            {{-- Manajemen Materi --}}
            <a href="{{ route('guru.materi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 group {{ request()->routeIs('guru.materi.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('guru.materi.*') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </span>
                <span>Manajemen Materi</span>
            </a>

            {{-- Manajemen Tugas --}}
            <a href="{{ route('guru.tugas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 group {{ request()->routeIs('guru.tugas.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('guru.tugas.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </span>
                <span>Manajemen Tugas</span>
            </a>
        </div>

        {{-- Evaluasi & Akademik --}}
        <div class="pt-4 pb-1">
            <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Evaluasi & Akademik</p>

            {{-- Kelola Nilai --}}
            <a href="{{ route('guru.nilai.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 group {{ request()->routeIs('guru.nilai.*') ? 'bg-amber-50 text-amber-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('guru.nilai.*') ? 'text-amber-600' : 'text-slate-400 group-hover:text-slate-600' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <span>Kelola Nilai</span>
            </a>

            {{-- Kelola Presensi --}}
            <a href="{{ route('guru.presensi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 group {{ request()->routeIs('guru.presensi.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                <span class="{{ request()->routeIs('guru.presensi.*') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <span>Kelola Presensi</span>
            </a>
        </div>
    </nav>

    {{-- ---- USER CARD (MODIFIKASI LINK PROFIL) ---- --}}
    <div class="flex-shrink-0 border-t border-slate-100 p-3">
        <div class="flex items-center justify-between px-2 py-2 rounded-xl hover:bg-slate-50 transition-colors group/card">
            
            {{-- Wrapper link menuju halaman profil --}}
            <a href="{{ route('profile.index') }}" class="flex items-center gap-3 flex-1 min-w-0 outline-none" title="Lihat Profil Saya">
                @if(Auth::user() && Auth::user()->foto)
                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
                         alt="Foto Profil" 
                         class="w-10 h-10 rounded-xl object-cover border border-slate-200 flex-shrink-0 shadow-sm group-hover/card:border-emerald-300 transition-colors">
                @else
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-sm font-black flex-shrink-0 shadow-sm border border-emerald-100 group-hover/card:border-emerald-300 transition-colors">
                        {{ strtoupper(substr(Auth::user()->username ?? 'G', 0, 2)) }}
                    </div>
                @endif

                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-slate-700 truncate group-hover/card:text-emerald-600 transition-colors">{{ Auth::user()->username ?? 'Guru' }}</p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Pengajar</p>
                </div>
            </a>
            
            {{-- Tombol Logout (Dipisah dari Link Profil) --}}
            <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0 ml-1">
                @csrf
                <button type="submit" title="Keluar Sistem" class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors focus:outline-none focus:ring-2 focus:ring-red-100 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>