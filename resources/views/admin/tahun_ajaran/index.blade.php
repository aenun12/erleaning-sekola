@extends('admin.layouts.app', ['activeMenu' => 'akademik'])
@section('title', 'Kelola Tahun Ajaran')
@section('header_title', 'Manajemen Tahun Ajaran')

@section('content')
<div x-data="tahunAjaranPage()" x-init="init()" @keydown.escape.window="closeAllModals()">

    {{-- ===== TOAST ===== --}}
    <div
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium max-w-sm pointer-events-auto"
        :class="toast.type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'"
        style="display:none"
    >
        <template x-if="toast.type === 'success'">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </template>
        <template x-if="toast.type === 'error'">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </template>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="opacity-70 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- ===== MAIN CARD ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        {{-- Card Header --}}
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-50/50">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Daftar Tahun Ajaran</h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Total {{ $tahunAjaranList->count() }} data tahun ajaran
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-2.5">
                {{-- Tambah --}}
                <button
                    @click="modalAdd = true"
                    class="inline-flex items-center justify-center px-4 py-2 bg-violet-600 hover:bg-violet-700 active:bg-violet-800 text-white font-medium text-sm rounded-xl shadow-sm transition-colors whitespace-nowrap"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Data
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold border-b border-slate-200 tracking-wide">
                        <th class="px-5 py-3.5 w-12">No</th>
                        <th class="px-5 py-3.5">Tahun Ajaran</th>
                        <th class="px-5 py-3.5">Semester</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tahunAjaranList as $index => $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-5 py-3.5 text-sm text-slate-600">{{ $index + 1 }}</td>
                            <td class="px-5 py-3.5 text-sm font-medium text-slate-800">{{ $item->tahun_ajaran }}</td>
                            <td class="px-5 py-3.5 text-sm text-slate-600 capitalize">{{ $item->semester }}</td>
                            <td class="px-5 py-3.5 text-center">
                                @if($item->is_aktif)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 bg-slate-400 rounded-full mr-1.5"></span>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-2">
                                    @if(!$item->is_aktif)
                                        <button 
                                            @click="confirmAktifkan({{ $item->id }}, '{{ $item->tahun_ajaran }}', '{{ $item->semester }}')" 
                                            class="p-1.5 text-emerald-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition-colors"
                                            title="Aktifkan Semester"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                        <button 
                                            @click="confirmDelete({{ $item->id }}, '{{ $item->tahun_ajaran }}', '{{ $item->semester }}')" 
                                            class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Sedang Berjalan</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400 text-sm">
                                Belum ada data tahun ajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <div
        x-show="modalAdd"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display:none"
    >
        <div @click.away="modalAdd = false" class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden">
            <div class="px-6 py-4 flex justify-between items-center bg-gradient-to-r from-violet-600 to-purple-600">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-white">Tambah Tahun Ajaran</h3>
                </div>
                <button @click="modalAdd = false" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.tahun-ajaran.store') }}" method="POST" class="p-6 space-y-4" @submit="submitting = true">
                @csrf
                
                {{-- Menampilkan Error Validasi (jika kombinasi duplikat) --}}
                @if ($errors->any())
                    <div class="p-3 bg-red-50 text-red-600 text-xs font-semibold rounded-lg border border-red-100 flex items-start gap-2">
                        <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">
                        Tahun Ajaran <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran') }}" required class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm transition" placeholder="Contoh: 2025/2026">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">
                        Semester <span class="text-red-500">*</span>
                    </label>
                    <select name="semester" required class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm transition">
                        <option value="ganjil" {{ old('semester') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="genap" {{ old('semester') == 'genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100 mt-2">
                    <button type="button" @click="modalAdd = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">Batal</button>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white rounded-xl font-medium text-sm transition-colors">
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Data'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL AKTIFKAN ===== --}}
    <div x-show="modalAktifkan" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none">
        <div @click.away="modalAktifkan = false" class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden text-center p-6">
            <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Aktifkan Semester?</h3>
            <p class="text-slate-500 text-sm mt-2">
                Tahun ajaran <strong class="text-slate-700" x-text="aktifData.tahun + ' (' + aktifData.semester + ')'"></strong> akan diaktifkan dan semester yang lama akan dinonaktifkan.
            </p>
            <div class="mt-6 flex gap-3">
                <button @click="modalAktifkan = false" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">Batal</button>
                <form :action="'{{ url('admin/tahun-ajaran') }}/' + aktifData.id + '/aktifkan'" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-medium text-sm transition-colors">Ya, Aktifkan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div x-show="modalDelete" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none">
        <div @click.away="modalDelete = false" class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden text-center p-6">
            <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">Hapus Data?</h3>
            <p class="text-slate-500 text-sm mt-2">
                Yakin ingin menghapus tahun ajaran <strong class="text-slate-700" x-text="deleteData.tahun + ' (' + deleteData.semester + ')'"></strong>?
            </p>
            <div class="mt-6 flex gap-3">
                <button @click="modalDelete = false" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">Batal</button>
                <form :action="'{{ url('admin/tahun-ajaran') }}/' + deleteData.id" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium text-sm transition-colors">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function tahunAjaranPage() {
    return {
        // Jika ada pesan error validasi (dari request sebelumnya), otomatis buka modal Tambah kembali
        modalAdd: {{ $errors->any() ? 'true' : 'false' }},
        modalDelete: false,
        modalAktifkan: false,
        submitting: false,
        deleteData: { id: '', tahun: '', semester: '' },
        aktifData: { id: '', tahun: '', semester: '' },
        toast: { show: false, type: 'success', message: '', timer: null },

        init() {
            @if (session('toast'))
                this.showToast('{{ session('toast.type') }}', '{{ session('toast.message') }}');
            @endif
        },
        showToast(type, message) {
            clearTimeout(this.toast.timer);
            this.toast = { show: true, type, message, timer: null };
            this.toast.timer = setTimeout(() => { this.toast.show = false; }, 4000);
        },
        closeAllModals() {
            this.modalAdd = this.modalDelete = this.modalAktifkan = false;
        },
        confirmDelete(id, tahun, semester) {
            this.deleteData = { id, tahun, semester };
            this.modalDelete = true;
        },
        confirmAktifkan(id, tahun, semester) {
            this.aktifData = { id, tahun, semester };
            this.modalAktifkan = true;
        }
    };
}
</script>
@endpush
@endsection