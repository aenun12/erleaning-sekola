@extends('admin.layouts.app', ['activeMenu' => 'akademik'])
@section('title', 'Kelola Kelas')
@section('header_title', 'Manajemen Data Kelas')

@section('content')
<div x-data="kelasPage()" x-init="init()" @keydown.escape.window="closeAllModals()">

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
                <h3 class="text-lg font-bold text-slate-800">Daftar Kelas</h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    <span x-text="rowCount"></span> kelas terdaftar
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-2.5">
                {{-- Search --}}
                <div class="relative">
                    <input
                        type="text"
                        id="search-input"
                        placeholder="Cari nama kelas..."
                        value="{{ $search ?? '' }}"
                        @input.debounce.400ms="searchKelas($event.target.value)"
                        class="w-full sm:w-60 pl-10 pr-9 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 outline-none transition"
                    >
                    <svg class="w-4 h-4 absolute left-3.5 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <svg x-show="searching" class="w-4 h-4 absolute right-3 top-2.5 text-violet-500 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                    </svg>
                    <button
                        x-show="searchQuery.length > 0 && !searching"
                        @click="clearSearch()"
                        class="absolute right-3 top-2.5 text-slate-400 hover:text-red-500 transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Tambah --}}
                <button
                    @click="modalAdd = true"
                    class="inline-flex items-center justify-center px-4 py-2 bg-violet-600 hover:bg-violet-700 active:bg-violet-800 text-white font-medium text-sm rounded-xl shadow-sm transition-colors whitespace-nowrap"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Kelas
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold border-b border-slate-200 tracking-wide">
                        <th class="px-5 py-3.5 w-12">No</th>
                        <th class="px-5 py-3.5">Nama Kelas</th>
                        <th class="px-5 py-3.5">Jumlah Siswa</th>
                        <th class="px-5 py-3.5 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kelas-table-body" class="divide-y divide-slate-100">
                    @include('admin.kelas.partials.table-body', ['kelasList' => $kelasList])
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <div
        x-show="modalAdd"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display:none"
    >
        <div
            @click.away="modalAdd = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden"
        >
            <div class="px-6 py-4 flex justify-between items-center bg-gradient-to-r from-violet-600 to-purple-600">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-white">Tambah Kelas Baru</h3>
                </div>
                <button @click="modalAdd = false" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.kelas.store') }}" method="POST" class="p-6 space-y-4" @submit="submitting = true">
                @csrf

                @if ($errors->any() && !old('_edit_mode'))
                    <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                        <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">
                        Nama Kelas <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama_kelas"
                        value="{{ old('nama_kelas') }}"
                        required
                        maxlength="50"
                        class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm transition"
                        placeholder="Contoh: X Akuntansi"
                    >
                    <p class="text-xs text-slate-400 mt-1.5">Format: Tingkat + Jurusan (misal: XI DKV)</p>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="modalAdd = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white rounded-xl font-medium text-sm shadow-sm transition-colors flex items-center gap-2">
                        <svg x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                        </svg>
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Data'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL EDIT ===== --}}
    <div
        x-show="modalEdit"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display:none"
    >
        <div
            @click.away="modalEdit = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden"
        >
            <div class="px-6 py-4 flex justify-between items-center bg-gradient-to-r from-amber-500 to-orange-500">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-sm">Edit Kelas</h3>
                        <p class="text-white/70 text-xs" x-text="editData.nama_kelas"></p>
                    </div>
                </div>
                <button @click="modalEdit = false" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form :action="'{{ url('admin/kelas') }}/' + editData.id" method="POST" class="p-6 space-y-4" @submit="submitting = true">
                @csrf
                @method('PUT')
                <input type="hidden" name="_edit_mode" value="1">

                @if ($errors->any() && old('_edit_mode'))
                    <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                        <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">
                        Nama Kelas <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama_kelas"
                        x-model="editData.nama_kelas"
                        required
                        maxlength="50"
                        class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm transition"
                    >
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="modalEdit = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 disabled:opacity-60 text-white rounded-xl font-medium text-sm shadow-sm transition-colors flex items-center gap-2">
                        <svg x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                        </svg>
                        <span x-text="submitting ? 'Menyimpan...' : 'Perbarui Data'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div
        x-show="modalDelete"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display:none"
    >
        <div
            @click.away="modalDelete = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden"
        >
            <div class="p-6 text-center">
                <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-800 text-lg">Hapus Kelas?</h3>
                <p class="text-slate-500 text-sm mt-2">
                    Anda akan menghapus kelas
                    <strong class="text-slate-700" x-text="deleteData.nama_kelas"></strong>.
                </p>
                {{-- Peringatan jika ada siswa --}}
                <div x-show="deleteData.count > 0" class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-xl text-left">
                    <p class="text-amber-700 text-xs font-semibold flex items-center gap-1.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Peringatan
                    </p>
                    <p class="text-amber-600 text-xs mt-1">
                        Kelas ini masih memiliki <strong x-text="deleteData.count"></strong> siswa terdaftar. Sistem akan menolak penghapusan.
                    </p>
                </div>
            </div>
            <div class="px-6 pb-6 flex gap-3">
                <button @click="modalDelete = false" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">
                    Batal
                </button>
                <form :action="'{{ url('admin/kelas') }}/' + deleteData.id" method="POST" class="flex-1" @submit="submitting = true">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        :disabled="submitting || deleteData.count > 0"
                        class="w-full py-2.5 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-xl font-medium text-sm transition-colors flex items-center justify-center gap-2"
                    >
                        <svg x-show="submitting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                        </svg>
                        <span x-text="submitting ? 'Menghapus...' : 'Ya, Hapus'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function kelasPage() {
    return {
        modalAdd:    {{ $errors->any() && !old('_edit_mode') ? 'true' : 'false' }},
        modalEdit:   {{ $errors->any() && old('_edit_mode') ? 'true' : 'false' }},
        modalDelete: false,
        submitting:  false,
        searching:   false,
        searchQuery: '{{ $search ?? '' }}',
        rowCount:    document.querySelectorAll('#kelas-table-body tr:not(#empty-state-row)').length,

        editData:   { id: '', nama_kelas: '' },
        deleteData: { id: '', nama_kelas: '', count: 0 },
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
            this.modalAdd = this.modalEdit = this.modalDelete = false;
        },

        openEdit(data)   { this.editData   = data; this.modalEdit   = true; },
        confirmDelete(id, nama_kelas, count) {
            this.deleteData = { id, nama_kelas, count };
            this.modalDelete = true;
        },

        async searchKelas(query) {
            this.searchQuery = query;
            this.searching   = true;
            try {
                const url = new URL('{{ route('admin.kelas.index') }}');
                if (query) url.searchParams.set('search', query);

                const res  = await fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error();

                const data = await res.json();
                document.getElementById('kelas-table-body').innerHTML = data.html;
                this.rowCount = data.count;
            } catch {
                this.showToast('error', 'Pencarian gagal. Periksa koneksi Anda.');
            } finally {
                this.searching = false;
            }
        },

        clearSearch() {
            this.searchQuery = '';
            document.getElementById('search-input').value = '';
            this.searchKelas('');
        },
    };
}
</script>
@endpush

@endsection
