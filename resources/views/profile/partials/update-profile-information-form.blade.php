<section>
    <header>
        <h2 class="text-lg font-bold text-slate-800">
            Informasi Profil
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Perbarui data diri, foto profil, dan username akun Anda.
        </p>
    </header>

    {{-- Tambahkan enctype="multipart/form-data" agar bisa upload file foto --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- Foto Profil Section --}}
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 rounded-full overflow-hidden bg-slate-50 border-2 border-slate-200 flex flex-shrink-0 items-center justify-center">
                @if($user->foto)
                    <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="w-full h-full object-cover">
                @else
                    <span class="text-2xl font-bold text-blue-600">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                @endif
            </div>
            <div class="flex-1">
                <label for="foto" class="block text-sm font-semibold text-slate-700 mb-1">Foto Profil Baru (Opsional)</label>
                <input id="foto" name="foto" type="file" accept="image/png, image/jpeg, image/jpg" 
                       class="block w-full text-sm text-slate-500 
                              file:mr-4 file:py-2.5 file:px-4 
                              file:rounded-xl file:border-0 
                              file:text-sm file:font-semibold 
                              file:bg-blue-50 file:text-blue-700 
                              hover:file:bg-blue-100 transition-colors cursor-pointer" />
                <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                <p class="text-xs text-slate-400 mt-1.5">Format yang diizinkan: JPG, JPEG, PNG. Maksimal ukuran 2MB.</p>
            </div>
        </div>

        {{-- Nama Lengkap --}}
        <div>
            <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input id="nama" name="nama" type="text" 
                   {{-- Logika ini otomatis mengambil nama berdasarkan Role yang sedang login (Admin/Guru/Siswa) --}}
                   value="{{ old('nama', $user->admin->nama ?? $user->guru->nama ?? $user->siswa->nama ?? '') }}" 
                   required autofocus autocomplete="name"
                   class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-shadow shadow-sm" />
            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
        </div>

        {{-- Username --}}
        <div>
            <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username Akun</label>
            <input id="username" name="username" type="text" 
                   value="{{ old('username', $user->username) }}" 
                   required autocomplete="username"
                   class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-shadow shadow-sm" />
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors shadow-sm">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition:enter="transition ease-out duration-300"
                   x-transition:enter-start="opacity-0 translate-y-2"
                   x-transition:enter-end="opacity-100 translate-y-0"
                   x-transition:leave="transition ease-in duration-300"
                   x-transition:leave-start="opacity-100 translate-y-0"
                   x-transition:leave-end="opacity-0 translate-y-2"
                   x-init="setTimeout(() => show = false, 3500)"
                   class="text-sm font-medium text-emerald-600 flex items-center bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Berhasil disimpan!
                </p>
            @endif
        </div>
    </form>
</section>