@forelse($mapelList as $index => $mapel)
    <tr class="group hover:bg-slate-50/70 transition-colors duration-300 relative border-b border-slate-50 last:border-none">
        
        {{-- Nomor Index --}}
        <td class="px-6 py-4 text-center">
            <span class="text-xs font-semibold text-slate-400 group-hover:text-blue-500 transition-colors duration-300">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
            </span>
        </td>
        
        {{-- Detail Mapel (Ikon + Teks) --}}
        <td class="px-6 py-4">
            <div class="flex items-center gap-4">
                {{-- Inisial Avatar (Hanya di tablet/desktop) --}}
                <div class="hidden sm:flex w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100/50 items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <span class="text-blue-600 font-extrabold text-sm">
                        {{ strtoupper(substr($mapel->nama_mapel, 0, 1)) }}
                    </span>
                </div>
                
                <div>
                    {{-- Kode Mapel --}}
                    <div class="mb-1">
                        <span class="inline-flex items-center px-2 py-0.5 bg-slate-100 text-slate-500 font-mono text-[10px] font-bold tracking-widest rounded border border-slate-200/60 shadow-sm">
                            {{ $mapel->kode_mapel }}
                        </span>
                    </div>
                    {{-- Nama Mapel --}}
                    <p class="text-sm font-extrabold text-slate-800 group-hover:text-blue-600 transition-colors duration-300">
                        {{ $mapel->nama_mapel }}
                    </p>
                </div>
            </div>
        </td>

        {{-- Aksi Edit & Hapus --}}
        <td class="px-6 py-4 text-center">
            
            {{-- Tampilan Desktop (Muncul saat hover dengan efek slide) --}}
            <div class="hidden sm:flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 translate-x-3 group-hover:translate-x-0 transition-all duration-300">
                <button @click="openEdit({ id: '{{ $mapel->id }}', kode_mapel: '{{ $mapel->kode_mapel }}', nama_mapel: '{{ $mapel->nama_mapel }}' })" 
                        class="p-2 text-amber-500 hover:text-amber-600 hover:bg-amber-50 rounded-xl transition-all focus:outline-none" title="Edit Mapel">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
                <button @click="confirmDelete('{{ $mapel->id }}', '{{ $mapel->nama_mapel }}')" 
                        class="p-2 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all focus:outline-none" title="Hapus Mapel">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>

            {{-- Tampilan Mobile (Selalu terlihat tanpa efek hover) --}}
            <div class="flex sm:hidden items-center justify-center gap-1.5">
                <button @click="openEdit({ id: '{{ $mapel->id }}', kode_mapel: '{{ $mapel->kode_mapel }}', nama_mapel: '{{ $mapel->nama_mapel }}' })" 
                        class="p-2 text-amber-500 bg-amber-50 rounded-lg active:scale-95 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
                <button @click="confirmDelete('{{ $mapel->id }}', '{{ $mapel->nama_mapel }}')" 
                        class="p-2 text-rose-500 bg-rose-50 rounded-lg active:scale-95 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>

        </td>
    </tr>
@empty
    {{-- Empty State --}}
    <tr id="empty-state-row">
        <td colspan="3" class="px-6 py-16 text-center">
            <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[1.5rem] flex items-center justify-center mb-4 transform -rotate-6 hover:rotate-0 transition-transform duration-300 shadow-sm">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h4 class="text-base font-extrabold text-slate-800 mb-1 tracking-tight">Katalog Mapel Kosong</h4>
                <p class="text-sm text-slate-500 leading-relaxed">Belum ada data mata pelajaran yang tersimpan. Silakan klik tombol <span class="font-semibold text-slate-700">"Tambah Mapel"</span> untuk memulai mengatur kurikulum.</p>
            </div>
        </td>
    </tr>
@endforelse