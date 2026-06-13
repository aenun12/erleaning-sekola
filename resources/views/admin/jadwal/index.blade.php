@extends('admin.layouts.app', ['activeMenu' => 'jadwal'])
@section('title', 'Jadwal Mengajar')
@section('header_title', 'Manajemen Penugasan Guru')

@section('content')
<div x-data="jadwalPage()" x-init="init()" @keydown.escape.window="closeAllModals()" class="space-y-6">

    {{-- ===== TOAST NOTIFICATION ===== --}}
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl text-sm font-semibold tracking-wide border"
         :class="toast.type === 'success' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100'" 
         style="display:none">
        
        <svg x-show="toast.type === 'success'" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <svg x-show="toast.type !== 'success'" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>

        <span x-text="toast.message" class="flex-1"></span>
        
        <button @click="toast.show = false" class="p-1 hover:bg-black/5 rounded-lg transition-colors focus:outline-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- ===== BANNER PERINGATAN (JIKA TIDAK ADA TAHUN AJARAN AKTIF) ===== --}}
    @if(!$hasActiveTahunAjaran)
    <div class="p-4 md:p-5 rounded-2xl bg-red-50 border border-red-100 shadow-sm flex items-start gap-4 animate-pulse">
        <div class="p-2.5 bg-red-100 rounded-xl text-red-600 flex-shrink-0 mt-0.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div>
            <h3 class="text-red-800 font-bold text-base md:text-lg">Tahun Ajaran Aktif Belum Diatur!</h3>
            <p class="text-sm text-red-600 mt-1 mb-3">Anda tidak dapat melakukan plotting (tambah/edit) Jadwal Mengajar sebelum mengatur dan mengaktifkan setidaknya satu Tahun Ajaran di sistem.</p>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition-colors shadow-sm">
                Ke Halaman Tahun Ajaran
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
    @endif

    {{-- ===== HEADER: TITLE & ACTIONS ===== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-xl font-bold text-slate-800 tracking-tight">Kalender Akademik</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola jadwal mengajar, mata pelajaran, dan penugasan guru.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 relative z-10">
            {{-- Filter Kelas --}}
            <div class="relative w-full sm:w-auto">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                </div>
                <select x-model="filterKelas" class="w-full sm:w-48 pl-9 pr-10 py-2.5 bg-slate-50 border-slate-200 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 text-slate-700 font-medium transition-colors cursor-pointer appearance-none hover:bg-slate-100">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Button Tambah --}}
            @if($hasActiveTahunAjaran)
            <button @click="openAddModal()" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium text-sm rounded-xl shadow-sm shadow-blue-600/20 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Jadwal
            </button>
            @else
            <button @click="showToast('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!')" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-slate-300 text-slate-500 font-medium text-sm rounded-xl shadow-sm cursor-not-allowed">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Jadwal
            </button>
            @endif
        </div>
    </div>

    {{-- ===== TABLE VIEW ===== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-widest border-b border-slate-200/80">
                        <th class="px-6 py-4 whitespace-nowrap">Hari & Jam</th>
                        <th class="px-6 py-4">Guru Pengajar</th>
                        <th class="px-6 py-4">Mata Pelajaran</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" x-cloak>
                    <template x-for="ev in filteredJadwals()" :key="ev.id">
                        <tr class="group hover:bg-blue-50/30 transition-colors">
                            {{-- Waktu --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-600 shadow-sm">
                                        <span class="text-[10px] font-bold uppercase leading-none" x-text="formatHariSingkat(ev.hari)"></span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800" x-text="formatHari(ev.hari)"></p>
                                        <p class="text-xs text-blue-600 font-medium mt-0.5" x-text="ev.periode_text || ev.periode"></p>
                                    </div>
                                </div>
                            </td>

                            {{-- Guru --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold shadow-sm flex-shrink-0">
                                        <span x-text="ev.guru_name.substring(0, 2).toUpperCase()"></span>
                                    </div>
                                    <span class="font-semibold text-slate-700" x-text="ev.guru_name"></span>
                                </div>
                            </td>

                            {{-- Mata Pelajaran --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-semibold shadow-sm bg-white" :style="{borderColor: colorFor(ev.mapel_id) + '40', color: colorFor(ev.mapel_id)}">
                                    <span class="w-1.5 h-1.5 rounded-full" :style="{backgroundColor: colorFor(ev.mapel_id)}"></span>
                                    <span x-text="ev.mapel_name"></span>
                                </span>
                            </td>

                            {{-- Kelas --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200" x-text="ev.kelas_name"></span>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button @click="openEdit(ev)" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="Edit">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none" />
                                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                <path d="M7 7H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-1" />
                                                <path d="M20.385 6.585a2.1 2.1 0 0 0-2.97-2.97L9 12v3h3zM16 5l3 3" />
                                            </g>
                                        </svg>
                                    </button>
                                    <button @click="confirmDelete(ev.id)" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    
                    {{-- Empty State --}}
                    <tr x-show="filteredJadwals().length === 0">
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-500">Tidak ada jadwal ditemukan</p>
                                <p class="text-xs mt-1">Coba sesuaikan filter kelas atau tambah jadwal baru.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <div x-show="modalAdd" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display:none">
        <div x-show="modalAdd" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeAddModal()"></div>
        
        <div x-show="modalAdd" x-transition class="relative bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden z-10">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                <h3 class="font-bold text-slate-800 text-lg">Plotting Jadwal Baru</h3>
                <button @click="closeAddModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>

            <form id="formAdd" action="{{ route('admin.jadwal.store') }}" method="POST" class="p-6 space-y-5 bg-slate-50/50" @submit.prevent="handleAddSubmit()">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Pilih Guru</label>
                    <select x-model="form.guru_id" required name="guru_id" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Pilih Mata Pelajaran</label>
                    <select x-model="form.mapel_id" required name="mapel_id" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Pilih Kelas</label>
                    <select x-model="form.kelas_id" required name="kelas_id" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Hari</label>
                        <select x-model="form.hari" required name="hari" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                            <template x-for="d in days" :key="d.value">
                                <option :value="d.value" x-text="d.label"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Jam Pelajaran</label>
                        <div class="flex gap-2">
                            <input type="time" x-model="form.periode_start" name="periode_start" required class="w-1/2 bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5 px-3">
                            <input type="time" x-model="form.periode_end" name="periode_end" required class="w-1/2 bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5 px-3">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-sm shadow-blue-600/20 transition-all">
                        Simpan Jadwal
                    </button>
                </div>
                <input type="hidden" name="periode_text" x-model="form.periode_text">
                <input type="hidden" name="periode" x-model="form.periode">
            </form>
        </div>
    </div>

    {{-- ===== MODAL EDIT ===== --}}
    <div x-show="modalEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display:none">
        <div x-show="modalEdit" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeEditModal()"></div>
        
        <div x-show="modalEdit" x-transition class="relative bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden z-10">
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                <h3 class="font-bold text-slate-800 text-lg">Edit Plotting Jadwal</h3>
                <button @click="closeEditModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>

            <form id="formEdit" :action="updateUrl" method="POST" class="p-6 space-y-5 bg-slate-50/50" @submit.prevent="handleEditSubmit()">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Pilih Guru</label>
                    <select x-model="form.guru_id" required name="guru_id" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Pilih Mata Pelajaran</label>
                    <select x-model="form.mapel_id" required name="mapel_id" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Pilih Kelas</label>
                    <select x-model="form.kelas_id" required name="kelas_id" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Hari</label>
                        <select x-model="form.hari" required name="hari" class="w-full bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5">
                            <template x-for="d in days" :key="d.value">
                                <option :value="d.value" x-text="d.label"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">Jam Pelajaran</label>
                        <div class="flex gap-2">
                            <input type="time" x-model="form.periode_start" name="periode_start" required class="w-1/2 bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5 px-3">
                            <input type="time" x-model="form.periode_end" name="periode_end" required class="w-1/2 bg-white rounded-xl border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2.5 px-3">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-sm shadow-blue-600/20 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
                <input type="hidden" name="periode_text" x-model="form.periode_text">
                <input type="hidden" name="periode" x-model="form.periode">
            </form>
        </div>
    </div>

    {{-- ===== CONFLICT MODAL ===== --}}
    <div x-show="conflictModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none" x-transition>
        <div @click.away="conflictModal = false" class="bg-white rounded-3xl w-full max-w-sm shadow-2xl p-6 text-center">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-2">Konflik Jadwal</h3>
            <p class="text-slate-500 text-sm mb-6 leading-relaxed" x-text="conflictMessage"></p>
            <button @click="conflictModal = false" class="w-full py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-bold transition-colors">Tutup & Perbaiki</button>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div x-show="modalDelete" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display:none" x-transition>
        <div @click.away="modalDelete = false" class="bg-white rounded-3xl w-full max-w-sm shadow-2xl p-6 text-center">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-2">Hapus Plotting?</h3>
            <p class="text-slate-500 text-sm mb-6">Tindakan ini tidak dapat dibatalkan. Penugasan guru pada kelas ini akan dihapus.</p>
            <div class="flex gap-3">
                <button @click="modalDelete = false" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-bold transition-colors">Batal</button>
                <form :action="'{{ url('admin/jadwal') }}/' + deleteId" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold shadow-sm shadow-red-600/20 transition-colors">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

</div>

@php
$jadwals_for_js = $jadwals->map(function($j) {
    return [
        'id' => $j->id,
        'guru_id' => $j->guru_id,
        'guru_name' => $j->guru ? $j->guru->nama : 'Tanpa Nama',
        'mapel_id' => $j->mapel_id,
        'mapel_name' => $j->mapel ? $j->mapel->nama_mapel : '-',
        'kelas_id' => $j->kelas_id,
        'kelas_name' => $j->kelas ? $j->kelas->nama_kelas : '-',
        'hari' => $j->hari ?? '',
        'periode' => $j->periode ?? '', // legacy numeric periode
        'periode_text' => $j->periode_text ?? ($j->periode ? (string)$j->periode : ''),
        'periode_start' => null,
        'periode_end' => null,
    ];
})->values();
@endphp

@push('scripts')
<script>
function jadwalPage() {
    return {
        // UI state
        hasActiveTahunAjaran: {{ $hasActiveTahunAjaran ? 'true' : 'false' }},
        modalAdd: false,
        modalEdit: false,
        modalDelete: false,
        deleteId: '',
        editId: null,
        updateUrl: '',
        conflictModal: false,
        conflictMessage: '',
        toast: { show: false, type: '', message: '', timer: null },

        // filters & data
        filterKelas: '',
        days: [
            { value: 'senin', label: 'Senin' },
            { value: 'selasa', label: 'Selasa' },
            { value: 'rabu', label: 'Rabu' },
            { value: 'kamis', label: 'Kamis' },
            { value: 'jumat', label: 'Jumat' }
        ],

        // form model
        form: { guru_id: '', mapel_id: '', kelas_id: '', hari: 'senin', periode: '', periode_text: '', periode_start: '', periode_end: '' },

        // data dari PHP
        jadwals: @json($jadwals_for_js),

        init() {
            @if (session('toast'))
                this.showToast('{{ session('toast.type') }}', '{{ session('toast.message') }}');
            @endif
        },

        palette: ['#6366f1','#06b6d4','#ef4444','#10b981','#f59e0b','#8b5cf6','#f97316','#14b8a6'],

        colorFor(id) {
            if(!id) return '#94a3b8';
            const idx = Math.abs(String(id).split('').reduce((s,c)=>s+c.charCodeAt(0),0)) % this.palette.length;
            return this.palette[idx];
        },

        filteredJadwals() {
            const mapHari = { senin:1, selasa:2, rabu:3, kamis:4, jumat:5 };
            return this.jadwals
                .filter(e => {
                    if(this.filterKelas && String(e.kelas_id) !== String(this.filterKelas)) return false;
                    return true;
                })
                .sort((a,b) => {
                    const ha = mapHari[a.hari] || 99;
                    const hb = mapHari[b.hari] || 99;
                    if(ha !== hb) return ha - hb;
                    return String(a.periode).localeCompare(String(b.periode));
                });
        },

        formatHari(key) {
            const found = this.days.find(d => d.value === key);
            return found ? found.label : key;
        },

        formatHariSingkat(key) {
            return String(key).substring(0, 3);
        },

        openAddModal() {
            if(!this.hasActiveTahunAjaran){
                this.showToast('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!');
                return;
            }
            this.form = { guru_id: '', mapel_id: '', kelas_id: '', hari: 'senin', periode: '' };
            this.modalAdd = true;
        },
        closeAddModal() {
            this.modalAdd = false;
        },

        detectConflict(guru_id, kelas_id, hari, periodeText, numericPeriode = null, excludeId = null) {
            const dayLabel = this.formatHari(hari);
            const inputText = String(periodeText || numericPeriode || '').trim().toLowerCase();

            const sameGuru = this.jadwals.find(e => String(e.guru_id) === String(guru_id) && e.hari === hari && (String(e.periode_text||e.periode).trim().toLowerCase() === inputText) && (excludeId === null || Number(e.id) !== Number(excludeId)));
            if(sameGuru) return { type: 'guru', message: `Bapak/Ibu ${sameGuru.guru_name} sudah memiliki jadwal mengajar di kelas lain pada hari ${dayLabel} jam ${periodeText || numericPeriode}.` };

            const sameKelas = this.jadwals.find(e => String(e.kelas_id) === String(kelas_id) && e.hari === hari && (String(e.periode_text||e.periode).trim().toLowerCase() === inputText) && (excludeId === null || Number(e.id) !== Number(excludeId)));
            if(sameKelas) return { type: 'kelas', message: `Kelas ${sameKelas.kelas_name} sudah memiliki mata pelajaran lain pada hari ${dayLabel} jam ${periodeText || numericPeriode}.` };

            return null;
        },

        handleAddSubmit() {
            const periodeText = (this.form.periode_start && this.form.periode_end) ? (this.form.periode_start + ' - ' + this.form.periode_end) : (this.form.periode || '');
            const numeric = this.form.periode ? this.form.periode : null;
            const c = this.detectConflict(this.form.guru_id, this.form.kelas_id, this.form.hari, periodeText, numeric);
            if(c) {
                this.conflictMessage = c.message;
                this.conflictModal = true;
                return;
            }
            this.form.periode_text = periodeText;
            document.getElementById('formAdd').submit();
        },

        openEdit(ev) {
            if(!this.hasActiveTahunAjaran){
                this.showToast('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!');
                return;
            }
            this.editId = ev.id;
            let ps = '', pe = '';
            if (ev.periode_text && ev.periode_text.includes(' - ')) {
                [ps, pe] = ev.periode_text.split(' - ').map(s => s.trim());
            } else if (ev.periode_text) {
                ps = ''; pe = '';
            }
            this.form = { guru_id: ev.guru_id, mapel_id: ev.mapel_id, kelas_id: ev.kelas_id, hari: ev.hari || 'senin', periode: ev.periode || '', periode_text: ev.periode_text || '', periode_start: ps, periode_end: pe };
            this.updateUrl = '{{ url('admin/jadwal') }}/' + ev.id;
            this.modalEdit = true;
        },

        closeEditModal() {
            this.modalEdit = false;
            this.editId = null;
            this.updateUrl = '';
        },

        handleEditSubmit() {
            const periodeText = (this.form.periode_start && this.form.periode_end) ? (this.form.periode_start + ' - ' + this.form.periode_end) : (this.form.periode || '');
            const numeric = this.form.periode ? this.form.periode : null;
            const c = this.detectConflict(this.form.guru_id, this.form.kelas_id, this.form.hari, periodeText, numeric, this.editId);
            if(c) {
                this.conflictMessage = c.message;
                this.conflictModal = true;
                return;
            }
            this.form.periode_text = periodeText;
            document.getElementById('formEdit').submit();
        },

        showToast(type, message) {
            clearTimeout(this.toast.timer);
            this.toast = { show: true, type, message, timer: null };
            this.toast.timer = setTimeout(() => { this.toast.show = false; }, 4000);
        },

        closeAllModals() {
            this.modalAdd = false;
            this.modalEdit = false; 
            this.modalDelete = false; 
            this.conflictModal = false;
        },

        confirmDelete(id) {
            this.deleteId = id;
            this.modalDelete = true;
        }
    };
}
</script>
@endpush
@endsection