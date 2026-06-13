<header class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200 z-30 sticky top-0">
    <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        
        <!-- DITAMBAHKAN gap-2 AGAR ADA JARAK ANTARA TOMBOL DAN TEKS -->
        <div class="flex items-center gap-2">
            <!-- Hamburger Button untuk Mobile (Membuka Sidebar) -->
            <button @click.stop="sidebarOpen = true" type="button" class="lg:hidden p-2 -ml-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg focus:outline-none transition-colors cursor-pointer">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <!-- Hamburger Button untuk Desktop (Hide/Show Sidebar) -->
            <button @click.stop="desktopSidebarOpen = !desktopSidebarOpen" type="button" class="hidden lg:block p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg focus:outline-none transition-colors cursor-pointer">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <!-- NAMA APLIKASI KHUSUS MODE MOBILE (Akan hilang di layar besar/Desktop) -->
            <h1 class="text-lg font-extrabold text-gray-800 tracking-tight lg:hidden ml-1">E-Learning</h1>
        </div>

        <!-- Profile Dropdown -->
        <div class="flex items-center" x-data="{ profileOpen: false }">
            <div class="relative">
                <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center gap-3 text-sm font-medium text-gray-700 hover:text-blue-600 focus:outline-none transition-colors p-1.5 pr-2 rounded-xl hover:bg-gray-50 border border-transparent hover:border-gray-200 cursor-pointer">
                    
                    <!-- Nama & Role (Desktop) -->
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-semibold text-gray-700 leading-tight">{{ Auth::user()->siswa->nama ?? Auth::user()->username ?? 'Siswa' }}</p>
                        <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-0.5">{{ Auth::user()->role->nama_role ?? 'Siswa' }}</p>
                    </div>

                    <!-- Foto Profil / Inisial Avatar -->
                    @if(Auth::user() && Auth::user()->foto)
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profile" class="w-9 h-9 rounded-full object-cover border border-gray-200 shadow-sm">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold shadow-sm">
                            {{ strtoupper(substr(Auth::user()->username ?? 'S', 0, 1)) }}
                        </div>
                    @endif
                    
                    <!-- Chevron Icon -->
                    <svg :class="profileOpen ? 'rotate-180' : ''" class="hidden md:block fill-current h-4 w-4 text-gray-400 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div 
                    x-cloak
                    x-show="profileOpen" 
                    x-transition.opacity.duration.200ms
                    class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                    
                    <!-- Info Nama & Role di dalam dropdown khusus Mode Mobile/HP -->
                    <div class="px-4 py-3 border-b border-gray-100 mb-1 bg-gray-50/50 md:hidden">
                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->siswa->nama ?? Auth::user()->username ?? 'Siswa' }}</p>
                        <p class="text-[10px] text-blue-600 font-bold uppercase tracking-widest mt-0.5">{{ Auth::user()->role->nama_role ?? 'Siswa' }}</p>
                    </div>
                    
                    <a href="{{ route('profile.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profil Saya
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left cursor-pointer">
                            <svg class="w-4 h-4 mr-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Keluar Aplikasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>