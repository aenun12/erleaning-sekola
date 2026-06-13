<header :class="sidebarOpen ? 'lg:left-[260px]' : 'lg:left-0'" class="fixed top-0 left-0 right-0 h-16 px-5 md:px-7 bg-white border-b border-slate-200 flex items-center justify-between z-30 lg:right-0">

    {{-- Kiri: hamburger + breadcrumb --}}
    <div class="flex items-center gap-3 min-w-0">

        {{-- Hamburger Menu --}}
        <button
            @click="sidebarOpen = !sidebarOpen"
            class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition-colors flex-shrink-0 focus:outline-none"
            title="Toggle Sidebar"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        {{-- Page title + breadcrumb --}}
        <div class="min-w-0">
            <h1 class="text-base font-bold text-slate-800 truncate leading-tight">
                @yield('header_title', 'Panel Administrator')
            </h1>
            <p class="text-xs text-slate-400 hidden sm:block">
                @yield('breadcrumb', 'Administrator' . ucfirst(request()->segment(2,)))
            </p>
        </div>
    </div>

    {{-- Kanan: notif + profil --}}
    <div class="flex items-center gap-2 flex-shrink-0">

        {{-- Divider vertikal --}}
        <div class="w-px h-6 bg-slate-200 mx-1"></div>

        {{-- Profile dropdown --}}
        <div class="relative">
            <button
                @click="profileDropdown = !profileDropdown"
                class="flex items-center gap-2.5 pl-1 pr-2 py-1.5 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none"
            >
                {{-- FOTO PROFIL DINAMIS --}}
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 overflow-hidden">
                    @if(Auth::user()->foto)
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(Auth::user()->username, 0, 2)) }}
                    @endif
                </div>

                <div class="hidden md:block text-left leading-tight">
                    <p class="text-sm font-semibold text-slate-700">{{ Auth::user()->username }}</p>
                    <p class="text-xs text-slate-400">Administrator • NIP: {{ Auth::user()->admin->nip ?? Auth::user()->guru->nip ?? '-' }}</p>
                </div>
                <svg
                    class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 hidden md:block"
                    :class="profileDropdown ? 'rotate-180' : ''"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Dropdown panel --}}
            <div
                x-show="profileDropdown"
                @click.away="profileDropdown = false"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                class="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden z-50"
                style="display:none"
            >
                {{-- User info di dalam dropdown --}}
                <div class="px-4 py-3 border-b border-slate-100 bg-slate-50">
                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->username }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Role: Administrator</p>
                    <p class="text-xs text-slate-500 mt-0.5">NIP: {{ Auth::user()->admin->nip ?? Auth::user()->guru->nip ?? '-' }}</p>
                </div>

                {{-- Menu items --}}
                <div class="py-1.5">
                    <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profil Saya
                    </a>
                </div>

                {{-- Aksi Keluar --}}
                <div class="border-t border-slate-100 py-1.5">
                    <button
                        type="button"
                        @click="$dispatch('open-logout-modal')"
                        class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors focus:outline-none"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar Aplikasi
                    </button>
                </div>
            </div>
        </div>

    </div>
</header>