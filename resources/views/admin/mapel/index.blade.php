@extends('admin.layouts.app', ['activeMenu' => 'akademik'])
@section('title', 'Kelola Mata Pelajaran')
@section('header_title', 'Manajemen Data Akademik')

@section('content')
<div x-data="mapelPage()" x-init="init()" @keydown.escape.window="closeAllModals()" class="space-y-6 pb-10">

    {{-- ===== TOAST NOTIFICATION ===== --}}
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0 translate-y-4 scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
         x-transition:leave-end="opacity-0 translate-y-4 scale-95" 
         class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 px-5 py-4 rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.1)] text-sm font-semibold border pointer-events-auto" 
         :class="toast.type === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200'" 
         style="display:none">
        <template x-if="toast.type === 'success'">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </template>
        <template x-if="toast.type === 'error'">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </template>
        <span x-text="toast.message" class="flex-1 tracking-wide"></span>
        <button @click="toast.show = false" class="opacity-60 hover:opacity-100 transition-opacity p-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- ===== BANNER PERINGATAN (JIKA TIDAK ADA TAHUN AJARAN AKTIF) ===== --}}
    @if(!$hasActiveTahunAjaran)
    <div class="relative overflow-hidden p-5 md:p-6 rounded-3xl bg-rose-50 border border-rose-100 shadow-sm flex items-start gap-5">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-rose-200/50 rounded-full blur-2xl pointer-events-none animate-pulse"></div>
        <div class="p-3 bg-white/60 backdrop-blur-sm rounded-2xl text-rose-600 flex-shrink-0 shadow-sm border border-rose-100">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div class="relative z-10">
            <h3 class="text-rose-800 font-extrabold text-lg tracking-tight">Tahun Ajaran Aktif Belum Diatur!</h3>
            <p class="text-sm text-rose-600/90 mt-1 mb-4 max-w-2xl leading-relaxed">Anda tidak dapat menambah atau mengubah Mata Pelajaran sebelum mengatur dan mengaktifkan setidaknya satu Tahun Ajaran di sistem.</p>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 px-5 py-2.5 rounded-xl transition-all shadow-sm hover:shadow-rose-600/20 active:scale-95">
                Atur Tahun Ajaran
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
    @endif

    {{-- ===== HEADER CARD ===== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-[0_2px_20px_rgba(0,0,0,0.02)] p-6 flex flex-col md:flex-row md:items-center justify-between gap-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Katalog Mata Pelajaran</h2>
            <p class="text-sm text-slate-500 mt-1 font-medium">Mengelola <span x-text="rowCount" class="font-bold text-blue-600"></span> mata pelajaran yang diajarkan.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 relative z-10">
            {{-- Search Bar --}}
            <div class="relative w-full sm:w-auto group">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none transition-colors group-focus-within:text-blue-500 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" id="search-input" placeholder="Cari kode atau nama..." value="{{ $search ?? '' }}" @input.debounce.400ms="searchMapel($event.target.value)" 
                       class="w-full sm:w-64 pl-10 pr-10 py-2.5 bg-slate-50 border-slate-200 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-slate-700 font-medium transition-all outline-none placeholder:text-slate-400 hover:bg-slate-100/50 focus:bg-white">
                <svg x-show="searching" class="w-4 h-4 absolute right-3.5 top-3 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
            </div>

            {{-- Action Button --}}
            @if($hasActiveTahunAjaran)
            <button @click="modalAdd = true" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold text-sm rounded-xl shadow-[0_8px_20px_rgba(37,99,235,0.2)] hover:-translate-y-0.5 transition-all whitespace-nowrap">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Tambah Mapel
            </button>
            @else
            <button @click="showToast('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!')" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-slate-200 text-slate-400 font-bold text-sm rounded-xl cursor-not-allowed whitespace-nowrap">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Tambah Mapel
            </button>
            @endif
        </div>
    </div>

    {{-- ===== TABLE SECTION ===== --}}
    <div class="bg-white rounded-3xl shadow-[0_2px_20px_rgba(0,0,0,0.02)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-extrabold tracking-widest border-b border-slate-200/80">
                        <th class="px-6 py-4.5 w-16 text-center">No</th>
                        <th class="px-6 py-4.5">Detail Mata Pelajaran</th>
                        <th class="px-6 py-4.5 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mapel-table-body" class="divide-y divide-slate-100">
                    @include('admin.mapel.partials.table-body', ['mapelList' => $mapelList])
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <div x-show="modalAdd" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display:none">
        <div x-show="modalAdd" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeAllModals()"></div>
        
        <div x-show="modalAdd" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
             class="relative bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden z-10">
            
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 text-lg tracking-tight">Tambah Mapel</h3>
                </div>
                <button @click="closeAllModals()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.mapel.store') }}" method="POST" class="p-6 space-y-5 bg-slate-50/50" @submit="submitting = true">
                @csrf
                
                {{-- Alert Box (Error Validasi / Duplikasi) --}}
                @if ($errors->any() && !old('_edit_mode'))
                    <div class="p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-start gap-3">
                        <div class="bg-rose-100 text-rose-600 rounded-full p-1 mt-0.5 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-rose-800">Gagal Menyimpan</h4>
                            <ul class="text-xs font-medium text-rose-600 mt-1 list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                
                <div>
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-2">Kode Mapel <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}" maxlength="20" required 
                           class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 shadow-sm py-3 px-4 font-medium transition-all" 
                           placeholder="Contoh: MP-001">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-2">Nama Mata Pelajaran <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" maxlength="100" required 
                           class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 shadow-sm py-3 px-4 font-medium transition-all" 
                           placeholder="Contoh: Pemrograman Dasar">
                </div>
                
                <div class="pt-3 border-t border-slate-200/60 flex items-center justify-end gap-3 mt-6">
                    <button type="button" @click="closeAllModals()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-bold transition-colors">Batal</button>
                    <button type="submit" :disabled="submitting" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-sm font-bold shadow-sm shadow-blue-600/20 disabled:opacity-70 transition-all flex items-center">
                        <svg x-show="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" style="display: none;" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Data'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL EDIT ===== --}}
    <div x-show="modalEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display:none">
        <div x-show="modalEdit" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeAllModals()"></div>
        
        <div x-show="modalEdit" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
             class="relative bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden z-10">
            
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 text-lg tracking-tight">Perbarui Mapel</h3>
                </div>
                <button @click="closeAllModals()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('admin/mapel') }}/' + editData.id" method="POST" class="p-6 space-y-5 bg-slate-50/50" @submit="submitting = true">
                @csrf @method('PUT')
                <input type="hidden" name="_edit_mode" value="1">
                
                {{-- Alert Box --}}
                @if ($errors->any() && old('_edit_mode'))
                    <div class="p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-start gap-3">
                        <div class="bg-rose-100 text-rose-600 rounded-full p-1 mt-0.5 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-rose-800">Gagal Memperbarui</h4>
                            <ul class="text-xs font-medium text-rose-600 mt-1 list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-2">Kode Mapel <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_mapel" x-model="editData.kode_mapel" maxlength="20" required 
                           class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 shadow-sm py-3 px-4 font-medium transition-all">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-2">Nama Mata Pelajaran <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_mapel" x-model="editData.nama_mapel" maxlength="100" required 
                           class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 shadow-sm py-3 px-4 font-medium transition-all">
                </div>
                
                <div class="pt-3 border-t border-slate-200/60 flex items-center justify-end gap-3 mt-6">
                    <button type="button" @click="closeAllModals()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-bold transition-colors">Batal</button>
                    <button type="submit" :disabled="submitting" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white rounded-xl text-sm font-bold shadow-sm shadow-amber-500/20 disabled:opacity-70 transition-all flex items-center">
                        <svg x-show="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" style="display: none;" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div x-show="modalDelete" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display:none">
        <div x-show="modalDelete" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeAllModals()"></div>

        <div x-show="modalDelete" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95" 
             class="relative bg-white rounded-3xl w-full max-w-sm shadow-2xl p-6 sm:p-8 text-center z-10">
             
            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-5 border border-rose-100">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            
            <h3 class="font-extrabold text-slate-800 text-xl tracking-tight mb-2">Hapus Mata Pelajaran?</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-8">
                Tindakan ini akan menghapus mapel <strong class="text-slate-700 font-bold" x-text="deleteData.nama_mapel"></strong> dari sistem secara permanen. Lanjutkan?
            </p>
            
            <div class="flex gap-3">
                <button @click="closeAllModals()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-bold transition-colors">Batal</button>
                <form :action="'{{ url('admin/mapel') }}/' + deleteData.id" method="POST" class="flex-1" @submit="submitting = true">
                    @csrf @method('DELETE')
                    <button type="submit" :disabled="submitting" class="w-full py-3 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white rounded-xl text-sm font-bold shadow-sm shadow-rose-600/20 disabled:opacity-70 transition-colors flex justify-center items-center">
                        <span x-text="submitting ? 'Memproses...' : 'Ya, Hapus'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function mapelPage() {
    return {
        hasActiveTahunAjaran: {{ $hasActiveTahunAjaran ? 'true' : 'false' }},
        // Otomatis buka form jika ada error (baik create maupun edit)
        modalAdd: {{ $errors->any() && !old('_edit_mode') ? 'true' : 'false' }},
        modalEdit: {{ $errors->any() && old('_edit_mode') ? 'true' : 'false' }},
        modalDelete: false,
        submitting: false,
        searching: false,
        searchQuery: '{{ $search ?? '' }}',
        rowCount: document.querySelectorAll('#mapel-table-body tr:not(#empty-state-row)').length,

        editData: { 
            id: '{{ old("id") ?? "" }}', 
            kode_mapel: '{{ old("kode_mapel") ?? "" }}', 
            nama_mapel: '{{ old("nama_mapel") ?? "" }}' 
        },
        deleteData: { id: '', nama_mapel: '' },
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

        openEdit(data) { 
            if(!this.hasActiveTahunAjaran){
                this.showToast('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!');
                return;
            }
            this.editData = data; 
            this.modalEdit = true; 
        },
        
        confirmDelete(id, nama_mapel) { 
            this.deleteData = { id, nama_mapel }; 
            this.modalDelete = true; 
        },

        async searchMapel(query) {
            this.searchQuery = query;
            this.searching = true;
            try {
                const res = await fetch(`{{ route('admin.mapel.index') }}?search=${query}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                document.getElementById('mapel-table-body').innerHTML = data.html;
                this.rowCount = data.count;
            } catch {
                this.showToast('error', 'Pencarian gagal.');
            } finally {
                this.searching = false;
            }
        }
    };
}
</script>
@endpush
@endsection