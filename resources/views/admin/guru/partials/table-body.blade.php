@forelse($gurus as $index => $guru)
    <tr class="hover:bg-slate-50/80 transition-colors group">
        <td class="px-6 py-4 text-slate-400 text-sm">{{ $index + 1 }}</td>
        <td class="px-6 py-4 font-mono font-medium text-slate-700 text-sm">{{ $guru->nip }}</td>
        <td class="px-6 py-4 text-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr($guru->nama, 0, 2)) }}
                </div>
                <span class="font-semibold text-slate-800">{{ $guru->nama }}</span>
            </div>
        </td>
        <td class="px-6 py-4 text-sm">
            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md font-mono text-xs">
                {{ $guru->user->username }}
            </span>
        </td>
        <td class="px-6 py-4">
            <div class="flex items-center justify-center gap-1">

                {{-- Tombol Detail --}}
                <button
                    @click="openDetail({
                        nip: '{{ e($guru->nip) }}',
                        nama: '{{ e($guru->nama) }}',
                        username: '{{ e($guru->user->username) }}'
                    })"
                    class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                    title="Lihat Detail">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>

                {{-- Tombol Edit --}}
                <button
                    @click="openEdit({
                        id: '{{ $guru->id }}',
                        nip: '{{ e($guru->nip) }}',
                        nama: '{{ e($guru->nama) }}',
                        username: '{{ e($guru->user->username) }}'
                    })"
                    class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-colors"
                    title="Edit Data">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>

                {{-- Tombol Hapus --}}
                <button
                    @click="confirmDelete('{{ $guru->id }}', '{{ e($guru->nama) }}')"
                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                    title="Hapus Data">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>

            </div>
        </td>
    </tr>
@empty
    <tr id="empty-state-row">
        <td colspan="5" class="px-6 py-16 text-center">
            <div class="flex flex-col items-center gap-3">
                <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-700">Belum ada data guru</p>
                    <p class="text-sm text-slate-400 mt-0.5">Tambahkan guru pertama dengan menekan tombol di atas.</p>
                </div>
            </div>
        </td>
    </tr>
@endforelse
