<header class="bg-white border-b border-slate-200/60 sticky top-0 z-30 shadow-sm transition-all duration-300">
    <div class="px-6 py-4 flex items-center justify-between">
        
        {{-- Kiri: Hamburger Menu & Judul Halaman --}}
        <div class="flex items-center gap-4 md:gap-5">
            {{-- Tombol Hamburger (Class 'md:hidden' DIHAPUS agar tampil di Dekstop) --}}
            <button @click="sidebarOpen = !sidebarOpen" 
                    class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/60 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500/20 active:scale-95 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <h1 class="text-xl font-extrabold text-slate-800 tracking-tight hidden sm:block">
                @yield('header_title', 'Dashboard')
            </h1>
        </div>

        {{-- Kanan: User Profile --}}
        <div class="flex items-center gap-4">
            {{-- Dropdown Profile --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-3 p-1.5 rounded-2xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-200/60 focus:outline-none">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-700">{{ Auth::user()->username ?? 'Guru' }}</p>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ Auth::user()->role->nama_role ?? 'Pengajar' }}</p>
                    </div>
                    
                    @if(Auth::user() && Auth::user()->foto)
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
                             alt="Profile" class="w-10 h-10 rounded-xl border border-slate-200 object-cover shadow-sm">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-sm font-black shadow-sm border border-emerald-100">
                            {{ strtoupper(substr(Auth::user()->username ?? 'G', 0, 2)) }}
                        </div>
                    @endif
                    
                    <svg class="w-4 h-4 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>

                {{-- Dropdown Menu Box --}}
                <div x-show="open" @click.away="open = false" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                     class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 overflow-hidden" 
                     style="display: none;">
                    
                    <div class="px-4 py-3 border-b border-slate-50 sm:hidden">
                        <p class="text-sm font-bold text-slate-800">{{ Auth::user()->username ?? 'Guru' }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ Auth::user()->role->nama_role ?? 'Pengajar' }}</p>
                    </div>
                    
                    {{-- PERUBAHAN: Mengubah route('profile.edit') menjadi route('profile.index') --}}
                    <a href="{{ route('profile.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Profil Saya
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 text-left px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Keluar Sistem
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>