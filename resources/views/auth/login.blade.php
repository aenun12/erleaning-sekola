<x-guest-layout>
    <div x-data="{ showPassword: false, showForgotModal: false, isSubmitting: false }" 
         class="w-full max-w-5xl mx-auto bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col lg:flex-row transform transition-all duration-300">
        
        <div class="w-full lg:w-1/2 p-8 sm:p-12 lg:p-16 flex flex-col justify-center relative bg-white z-10">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="mb-10">
                <div class="flex items-center gap-3 mb-8">
                    <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Mathla'ul Anwar" class="h-12 w-auto object-contain">
                    <div class="flex flex-col">
                        <span class="font-extrabold text-xl text-slate-900 tracking-tight leading-none">E-Learning</span>
                        <span class="text-xs font-semibold text-blue-600 mt-1 uppercase tracking-wider">SMK Mathla'ul Anwar</span>
                    </div>
                </div>

                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Selamat Datang!!</h2>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Silakan masuk menggunakan kredensial Anda untuk mengakses materi pelajaran, tugas, dan jadwal kelas hari ini.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6" @submit="isSubmitting = true">
                @csrf

                <div>
                    <label for="login" class="block text-sm font-bold text-slate-700 mb-2">Email / Username / NIS</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input id="login" type="text" name="login" :value="old('login')" required autofocus autocomplete="username"
                               class="block w-full pl-12 pr-4 py-3.5 bg-slate-50/50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 text-sm transition-all placeholder-slate-400 hover:bg-slate-50 font-medium text-slate-900" 
                               placeholder="Masukkan ID Pengguna Anda" />
                    </div>
                    <x-input-error :messages="$errors->get('login')" class="mt-2" />
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-sm font-bold text-slate-700">Kata Sandi</label>
                        <button type="button" @click="showForgotModal = true" class="text-sm font-bold text-blue-600 hover:text-blue-700 transition-colors focus:outline-none hover:underline">
                            Lupa sandi?
                        </button>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               class="block w-full pl-12 pr-12 py-3.5 bg-slate-50/50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 text-sm transition-all placeholder-slate-400 hover:bg-slate-50 font-medium text-slate-900"
                               placeholder="••••••••" />
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600 transition-colors focus:outline-none">
                            <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showPassword" style="display: none;" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.4M9.69 9.69a3 3 0 004.134 4.135m1.314-5.134L19.5 19.5" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center pt-2">
                    <input id="remember_me" type="checkbox" class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-slate-300 rounded-md transition duration-150 ease-in-out cursor-pointer" name="remember">
                    <label for="remember_me" class="ml-3 block text-sm font-medium text-slate-600 cursor-pointer select-none">Ingat saya di perangkat ini</label>
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="isSubmitting" 
                            class="w-full flex justify-center items-center py-4 px-4 rounded-2xl shadow-[0_8px_30px_rgb(37,99,235,0.2)] text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition-all transform hover:-translate-y-1 active:translate-y-0 disabled:opacity-70 disabled:cursor-not-allowed">
                        <span x-show="!isSubmitting">Masuk ke Portal</span>
                        <span x-show="isSubmitting" style="display: none;" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Otentikasi...
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 overflow-hidden items-center justify-center p-12">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-700 via-indigo-800 to-slate-900 opacity-90"></div>
            
            <div class="absolute -top-32 -right-32 w-[30rem] h-[30rem] bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
            <div class="absolute -bottom-32 -left-32 w-[30rem] h-[30rem] bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
            
            <div class="relative z-10 w-full max-w-md">
                <div class="backdrop-blur-xl bg-white/10 border border-white/20 p-10 rounded-3xl shadow-2xl">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 text-white mb-6 backdrop-blur-md border border-white/30">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4 leading-snug tracking-tight">Portal Pembelajaran <br>Digital Terpadu</h3>
                    <p class="text-blue-100/90 text-base leading-relaxed mb-8">
                        Akses materi dari guru, kumpulkan tugas dengan mudah, dan pantau perkembangan akademik Anda secara real-time. Sistem dirancang khusus untuk memfasilitasi kebutuhan interaksi sekolah secara digital.
                    </p>
                    
                    <div class="flex items-center gap-4 text-sm font-medium text-white/80">
                        <span>Mathla'ul Anwar Bandung</span>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showForgotModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
            <div x-show="showForgotModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="showForgotModal = false"></div>

            <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0 z-50">
                <div x-show="showForgotModal" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
                     class="relative bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full border border-slate-100 p-8">
                    
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-orange-100 sm:mx-0 sm:h-12 sm:w-12">
                            <svg class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="mt-4 text-center sm:mt-0 sm:ml-5 sm:text-left">
                            <h3 class="text-xl leading-6 font-bold text-slate-900" id="modal-title">
                                Pemulihan Sandi
                            </h3>
                            <div class="mt-3">
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    Demi keamanan akun E-Learning, fitur pengaturan ulang kata sandi secara mandiri telah dinonaktifkan. 
                                    <br><br>
                                    Mohon hubungi <b class="text-slate-900">Administrator Sekolah</b> (Bagian IT/Tata Usaha) untuk meminta pemulihan akun Anda.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 sm:flex sm:flex-row-reverse">
                        <button type="button" @click="showForgotModal = false" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-6 py-3 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition-colors sm:ml-3 sm:w-auto">
                            Baik, Saya Mengerti
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-guest-layout>