@extends('admin.layouts.app', ['activeMenu' => 'akun'])
@section('title', 'Kelola Guru')
@section('header_title', 'Manajemen Data Guru')

@section('content')
{{-- ============================================================
     Alpine.js Component: Guru Management Page
     ============================================================ --}}
<div
    x-data="guruPage()"
    x-init="init()"
    @keydown.escape.window="closeAllModals()"
>

    {{-- ===================== TOAST NOTIFICATION ===================== --}}
    <div
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium max-w-sm"
        :class="toast.type === 'success'
            ? 'bg-emerald-600 text-white'
            : 'bg-red-600 text-white'"
        style="display: none;"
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
        <span x-text="toast.message"></span>
        <button @click="toast.show = false" class="ml-2 opacity-70 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- ===================== MAIN CARD ===================== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        {{-- Card Header --}}
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-50/50">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Daftar Tenaga Pengajar</h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    <span x-text="rowCount"></span> guru terdaftar
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Search Input --}}
                <div class="relative">
                    <input
                        type="text"
                        id="search-input"
                        placeholder="Cari nama atau NIP..."
                        value="{{ $search ?? '' }}"
                        @input.debounce.400ms="searchGuru($event.target.value)"
                        class="w-full sm:w-64 pl-10 pr-9 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    >
                    <svg class="w-4 h-4 absolute left-3.5 top-2.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    {{-- Loading spinner --}}
                    <svg x-show="searching" class="w-4 h-4 absolute right-3 top-2.5 text-blue-500 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                    </svg>
                    {{-- Clear button --}}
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

                {{-- Add Button --}}
                <button
                    @click="modalAdd = true"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium text-sm rounded-xl shadow-sm transition-colors whitespace-nowrap"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Guru
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold border-b border-slate-200 tracking-wide">
                        <th class="px-6 py-3.5 w-12">No</th>
                        <th class="px-6 py-3.5">NIP</th>
                        <th class="px-6 py-3.5">Nama Lengkap</th>
                        <th class="px-6 py-3.5">Username</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="guru-table-body" class="divide-y divide-slate-100">
                    @include('admin.guru.partials.table-body', ['gurus' => $gurus])
                </tbody>
            </table>
        </div>

    </div>

    {{-- ===================== MODAL: TAMBAH GURU ===================== --}}
    <div
        x-show="modalAdd"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
    >
        <div
            @click.away="modalAdd = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden"
        >
            {{-- Modal Header --}}
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-blue-600 to-indigo-600">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-white">Tambah Guru Baru</h3>
                </div>
                <button @click="modalAdd = false" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form action="{{ route('admin.guru.store') }}" method="POST" class="p-6 space-y-4" @submit="submitting = true">
                @csrf

                {{-- Validation Errors --}}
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

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">NIP <span class="text-red-500">*</span></label>
                        <input type="text" name="nip" value="{{ old('nip') }}" required maxlength="20" inputmode="numeric" pattern="[0-9]+"
                            class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition"
                            placeholder="Contoh: 198501012010011001">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="255"
                            class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition"
                            placeholder="Contoh: Budi Santoso, S.Pd">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Username Akun <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username') }}" required maxlength="50" autocomplete="off"
                            class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition"
                            placeholder="Hanya huruf, angka, underscore">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input :type="showPassAdd ? 'text' : 'password'" name="password" required minlength="8" autocomplete="new-password"
                                class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm pr-10 transition"
                                placeholder="Minimal 8 karakter">
                            <button type="button" @click="showPassAdd = !showPassAdd" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                                <svg x-show="!showPassAdd" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassAdd" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="modalAdd = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white rounded-xl font-medium text-sm shadow-sm transition-colors flex items-center gap-2">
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

    {{-- ===================== MODAL: EDIT GURU ===================== --}}
    <div
        x-show="modalEdit"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
    >
        <div
            @click.away="modalEdit = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden"
        >
            {{-- Modal Header --}}
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-amber-500 to-orange-500">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-sm">Edit Data Guru</h3>
                        <p class="text-white/70 text-xs" x-text="editData.nama"></p>
                    </div>
                </div>
                <button @click="modalEdit = false" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form :action="'{{ url('admin/guru') }}/' + editData.id" method="POST" class="p-6 space-y-4" @submit="submitting = true">
                @csrf
                @method('PUT')
                <input type="hidden" name="_edit_mode" value="1">
                <input type="hidden" name="_guru_id" :value="editData.id">

                {{-- Validation Errors (edit mode) --}}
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

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">NIP <span class="text-red-500">*</span></label>
                        <input type="text" name="nip" x-model="editData.nip" required maxlength="20" inputmode="numeric" pattern="[0-9]+"
                            class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" x-model="editData.nama" required maxlength="255"
                            class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Username Akun <span class="text-red-500">*</span></label>
                        <input type="text" name="username" x-model="editData.username" required maxlength="50" autocomplete="off"
                            class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1.5">Password Baru</label>
                        <div class="relative">
                            <input :type="showPassEdit ? 'text' : 'password'" name="password" minlength="8" autocomplete="new-password"
                                class="w-full rounded-xl border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 text-sm pr-10 transition"
                                placeholder="Kosongkan jika tidak diubah">
                            <button type="button" @click="showPassEdit = !showPassEdit" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                                <svg x-show="!showPassEdit" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassEdit" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengubah password.</p>
                    </div>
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

    {{-- ===================== MODAL: DETAIL GURU ===================== --}}
    <div
        x-show="modalDetail"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
    >
        <div
            @click.away="modalDetail = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden"
        >
            <div class="px-6 py-8 bg-gradient-to-br from-blue-600 to-indigo-700 text-center relative">
                <button @click="modalDetail = false" class="absolute top-4 right-4 text-blue-200 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <div class="w-20 h-20 bg-white rounded-full mx-auto flex items-center justify-center text-2xl font-bold text-blue-600 shadow-lg border-4 border-white/30 mb-4"
                    x-text="detailData.nama ? detailData.nama.substring(0, 2).toUpperCase() : '?'">
                </div>
                <h3 class="font-bold text-white text-lg leading-tight" x-text="detailData.nama"></h3>
                <span class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 bg-white/20 rounded-full text-xs text-white font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Tenaga Pengajar Aktif
                </span>
            </div>

            <div class="p-6 space-y-3">
                <div class="flex justify-between items-center py-3 border-b border-slate-100">
                    <span class="text-sm text-slate-500 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                        </svg>
                        NIP
                    </span>
                    <span class="text-sm font-bold text-slate-800 font-mono" x-text="detailData.nip"></span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-100">
                    <span class="text-sm text-slate-500 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Username
                    </span>
                    <span class="text-sm font-bold text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-lg font-mono" x-text="detailData.username"></span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="text-sm text-slate-500 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Status
                    </span>
                    <span class="text-sm font-bold text-emerald-600 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Aktif
                    </span>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                <button @click="modalDetail = false" class="w-full py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-medium text-sm shadow-sm hover:bg-slate-100 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL: KONFIRMASI HAPUS ===================== --}}
    <div
        x-show="modalDelete"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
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
                <h3 class="font-bold text-slate-800 text-lg">Hapus Data Guru?</h3>
                <p class="text-slate-500 text-sm mt-2">
                    Anda akan menghapus data guru
                    <strong class="text-slate-700" x-text="deleteData.nama"></strong>
                    beserta akun loginnya. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="px-6 pb-6 flex gap-3">
                <button @click="modalDelete = false" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-medium text-sm transition-colors">
                    Batal
                </button>
                <form :action="'{{ url('admin/guru') }}/' + deleteData.id" method="POST" class="flex-1" @submit="submitting = true">
                    @csrf
                    @method('DELETE')
                    <button type="submit" :disabled="submitting" class="w-full py-2.5 bg-red-600 hover:bg-red-700 disabled:opacity-60 text-white rounded-xl font-medium text-sm transition-colors flex items-center justify-center gap-2">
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
function guruPage() {
    return {
        // --- State ---
        modalAdd:    {{ $errors->any() && !old('_edit_mode') ? 'true' : 'false' }},
        modalEdit:   {{ $errors->any() && old('_edit_mode') ? 'true' : 'false' }},
        modalDetail: false,
        modalDelete: false,
        submitting:  false,
        searching:   false,
        showPassAdd:  false,
        showPassEdit: false,
        searchQuery: '{{ $search ?? '' }}',
        rowCount:    document.querySelectorAll('#guru-table-body tr:not(#empty-state-row)').length,

        editData:   { id: '', nip: '', nama: '', username: '' },
        detailData: { nip: '', nama: '', username: '' },
        deleteData: { id: '', nama: '' },

        toast: {
            show: false,
            type: 'success',
            message: '',
            timer: null,
        },

        // --- Lifecycle ---
        init() {
            @if (session('toast'))
                this.showToast(
                    '{{ session('toast.type') }}',
                    '{{ session('toast.message') }}'
                );
            @endif

            // Re-open edit modal with old values if validation failed
            @if ($errors->any() && old('_edit_mode'))
                this.editData = {
                    id:       '{{ old('_guru_id', '') }}',
                    nip:      '{{ old('nip', '') }}',
                    nama:     '{{ old('nama', '') }}',
                    username: '{{ old('username', '') }}',
                };
            @endif
        },

        // --- Methods ---
        showToast(type, message) {
            clearTimeout(this.toast.timer);
            this.toast = { show: true, type, message, timer: null };
            this.toast.timer = setTimeout(() => { this.toast.show = false; }, 4000);
        },

        closeAllModals() {
            this.modalAdd    = false;
            this.modalEdit   = false;
            this.modalDetail = false;
            this.modalDelete = false;
        },

        openDetail(data) {
            this.detailData  = data;
            this.modalDetail = true;
        },

        openEdit(data) {
            this.editData  = data;
            this.modalEdit = true;
        },

        confirmDelete(id, nama) {
            this.deleteData  = { id, nama };
            this.modalDelete = true;
        },

        async searchGuru(query) {
            this.searchQuery = query;
            this.searching   = true;

            try {
                const url      = new URL('{{ route('admin.guru.index') }}');
                url.searchParams.set('search', query);

                const response = await fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) throw new Error('Network error');

                const data = await response.json();
                document.getElementById('guru-table-body').innerHTML = data.html;
                this.rowCount = data.count;

            } catch (err) {
                this.showToast('error', 'Pencarian gagal. Periksa koneksi Anda.');
            } finally {
                this.searching = false;
            }
        },

        clearSearch() {
            this.searchQuery = '';
            document.getElementById('search-input').value = '';
            this.searchGuru('');
        },
    };
}
</script>
@endpush

@endsection
