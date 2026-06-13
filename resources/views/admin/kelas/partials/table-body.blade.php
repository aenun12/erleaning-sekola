@forelse($kelasList as $index => $kelas)
    <tr class="hover:bg-slate-50/80 transition-colors group">
        <td class="px-5 py-3.5 text-slate-400 text-sm">{{ $index + 1 }}</td>
        <td class="px-5 py-3.5 text-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr($kelas->nama_kelas, 0, 2)) }}
                </div>
                <span class="font-semibold text-slate-800">{{ $kelas->nama_kelas }}</span>
            </div>
        </td>
        <td class="px-5 py-3.5 text-sm">
            @if(($kelas->siswa_count ?? 0) > 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    {{ $kelas->siswa_count }} siswa
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-400 rounded-lg text-xs font-medium">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Kosong
                </span>
            @endif
        </td>
        <td class="px-5 py-3.5">
            <div class="flex items-center justify-center gap-1">
                <button
                    @click="openEdit({ id: '{{ $kelas->id }}', nama_kelas: '{{ e($kelas->nama_kelas) }}' })"
                    class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-colors"
                    title="Edit Kelas">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                <button
                    @click="confirmDelete('{{ $kelas->id }}', '{{ e($kelas->nama_kelas) }}', {{ $kelas->siswa_count ?? 0 }})"
                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                    title="Hapus Kelas">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </td>
    </tr>
@empty
    <tr id="empty-state-row">
        <td colspan="4" class="px-6 py-16 text-center">
            <div class="flex flex-col items-center gap-3">
                <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-700">Belum ada data kelas</p>
                    <p class="text-sm text-slate-400 mt-0.5">Tambahkan kelas pertama dengan menekan tombol di atas.</p>
                </div>
            </div>
        </td>
    </tr>
@endforelse
