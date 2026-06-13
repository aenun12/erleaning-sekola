@extends('siswa.layouts.app')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('siswa.tugas.index') }}" class="group inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:text-orange-600 hover:border-orange-300 hover:shadow-sm transition-all duration-200">
            <svg class="w-5 h-5 mr-2 text-gray-400 group-hover:text-orange-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Tugas
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-2xl p-4 flex items-start shadow-sm animate-fade-in-down">
            <div class="flex-shrink-0 p-1.5 bg-green-100 rounded-lg">
                <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </div>
            <div class="ml-3 pt-1">
                <p class="text-sm font-bold text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4 flex items-start shadow-sm animate-fade-in-down">
            <div class="flex-shrink-0 p-1.5 bg-red-100 rounded-lg">
                <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            </div>
            <div class="ml-3 pt-1">
                <p class="text-sm font-bold text-red-800">{{ session('error') ?? 'Terdapat kesalahan pada input Anda.' }}</p>
                @if($errors->any())
                    <ul class="mt-1 list-disc list-inside text-xs text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row">
        
        <div class="p-6 sm:p-8 flex-1 border-b md:border-b-0 md:border-r border-gray-100 flex flex-col">
            <div class="flex flex-wrap gap-2 items-center mb-4">
                <span class="text-xs font-bold px-3 py-1 bg-indigo-50 text-indigo-700 rounded-lg uppercase tracking-wide">
                    {{ $tugas->mapel->nama_mapel ?? 'Mata Pelajaran' }}
                </span>
                
                @php
                    $isLate = now()->startOfDay() > \Carbon\Carbon::parse($tugas->batas_waktu)->endOfDay();
                @endphp
                
                <span class="text-xs font-bold px-3 py-1 rounded-lg flex items-center border {{ $isLate ? 'bg-red-50 text-red-700 border-red-200' : 'bg-gray-50 text-gray-600 border-gray-200' }}">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Tenggat: {{ \Carbon\Carbon::parse($tugas->batas_waktu)->locale('id')->isoFormat('D MMMM Y - HH:mm') }} WIB
                </span>
            </div>
            
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-4">{{ $tugas->judul }}</h1>
            
            <div class="prose prose-sm sm:prose-base max-w-none text-gray-600 mt-2 flex-1">
                <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-2">Instruksi Tugas:</h4>
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                    {!! $tugas->deskripsi ?? '<p class="italic text-gray-400">Tidak ada deskripsi tambahan untuk tugas ini.</p>' !!}
                </div>

                {{-- PERBAIKAN: MENAMPILKAN FILE PENDUKUNG DARI GURU --}}
                @if($tugas->file_path)
                    <div class="mt-6 border-t border-gray-100 pt-5">
                        <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">Lampiran File dari Guru:</h4>
                        <a href="{{ Storage::url($tugas->file_path) }}" target="_blank" class="inline-flex items-center p-3 bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 rounded-xl transition-colors w-full sm:w-auto group">
                            <div class="p-2 bg-white rounded-lg shadow-sm text-indigo-600 mr-3 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </div>
                            <span class="text-sm font-bold text-indigo-900 truncate max-w-[200px] sm:max-w-xs">
                                {{ basename($tugas->file_path) }}
                            </span>
                            <span class="ml-3 text-xs font-bold text-indigo-500 bg-white px-2 py-1 rounded-md shadow-sm hidden sm:block">Unduh</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="p-6 sm:p-8 w-full md:w-[400px] lg:w-[450px] bg-gray-50/50 flex flex-col justify-center">
            
            @if($pengumpulan)
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-600 mb-4 ring-4 ring-green-50 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Tugas Diserahkan!</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::parse($pengumpulan->created_at)->locale('id')->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm mb-4">
                    <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-3">
                        <span class="text-sm font-semibold text-gray-500">Nilai Anda:</span>
                        @if($pengumpulan->nilai)
                            <div class="flex items-baseline">
                                <span class="text-3xl font-black text-blue-600">{{ $pengumpulan->nilai->nilai }}</span>
                                <span class="text-sm font-bold text-gray-400 ml-1">/100</span>
                            </div>
                        @else
                            <span class="px-3 py-1 bg-yellow-50 border border-yellow-200 text-yellow-700 text-xs font-bold rounded-lg uppercase tracking-wide">Belum Dinilai</span>
                        @endif
                    </div>
                    
                    <div>
                        <span class="text-xs font-semibold text-gray-500 block mb-2">File yang dikirim:</span>
                        <a href="{{ Storage::url($pengumpulan->file_tugas) }}" target="_blank" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 border border-blue-100 rounded-xl transition-colors group">
                            <div class="p-2 bg-white rounded-lg shadow-sm text-blue-600 mr-3 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </div>
                            <span class="text-sm font-semibold text-blue-900 truncate flex-1">{{ basename($pengumpulan->file_tugas) }}</span>
                        </a>
                    </div>
                </div>
                
            @else
                @if($isLate)
                    <div class="text-center py-8 bg-red-50 border border-red-100 rounded-3xl shadow-inner">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 text-red-600 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-red-900 mb-1">Batas Waktu Berakhir</h3>
                        <p class="text-sm text-red-600 px-4">Maaf, Anda sudah tidak dapat mengumpulkan tugas ini karena melewati tenggat waktu.</p>
                    </div>
                @else
                    <div class="mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Kumpulkan Tugas</h3>
                        <p class="text-sm text-gray-500">Unggah file hasil pekerjaan Anda di bawah ini.</p>
                    </div>

                    <form action="{{ route('siswa.tugas.store', $tugas->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col h-full">
                        @csrf
                        
                        <div id="drop-zone" class="relative mt-2 flex justify-center px-6 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-2xl bg-white hover:bg-orange-50 hover:border-orange-400 transition-all duration-200 group cursor-pointer">
                            <div class="space-y-2 text-center relative z-10">
                                <div class="mx-auto h-14 w-14 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300 shadow-sm">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                </div>
                                <div class="flex flex-col text-sm text-gray-600 justify-center items-center gap-1">
                                    <span class="relative font-bold text-orange-600 group-hover:text-orange-700">
                                        Pilih File
                                    </span>
                                    <span class="text-gray-500">atau seret file ke sini</span>
                                </div>
                                <p class="text-[11px] text-gray-400 font-medium pt-2">
                                    PDF, DOCX, ZIP, RAR, JPG (Max. 5MB)
                                </p>
                            </div>
                            
                            <input id="file-upload" name="file_tugas" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" required>
                        </div>
                        
                        <div id="file-display" class="hidden mt-4 p-3 bg-white border border-gray-200 rounded-xl shadow-sm flex items-center justify-between animate-fade-in-down">
                            <div class="flex items-center overflow-hidden">
                                <svg class="w-6 h-6 text-orange-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span id="file-name" class="text-sm font-semibold text-gray-700 truncate"></span>
                            </div>
                            <button type="button" id="remove-file" class="ml-2 text-red-500 hover:text-red-700 p-1 rounded-md hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="mt-6 mt-auto">
                            <button type="submit" id="submit-btn" class="w-full flex justify-center items-center px-4 py-3.5 bg-orange-600 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-orange-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Serahkan Tugas
                            </button>
                        </div>
                    </form>
                @endif
            @endif

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const fileInput = document.getElementById('file-upload');
        const dropZone = document.getElementById('drop-zone');
        const fileDisplay = document.getElementById('file-display');
        const fileName = document.getElementById('file-name');
        const removeFileBtn = document.getElementById('remove-file');

        if(fileInput) {
            // Animasi saat drag file ke area drop zone
            ['dragenter', 'dragover'].forEach(eventName => {
                fileInput.addEventListener(eventName, () => {
                    dropZone.classList.add('border-orange-500', 'bg-orange-50');
                    dropZone.classList.remove('border-gray-300', 'bg-white');
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                fileInput.addEventListener(eventName, () => {
                    dropZone.classList.remove('border-orange-500', 'bg-orange-50');
                    dropZone.classList.add('border-gray-300', 'bg-white');
                });
            });

            // Menangani perubahan file (saat file dipilih)
            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const name = this.files[0].name;
                    fileName.textContent = name;
                    
                    // Tampilkan kotak file yang dipilih
                    fileDisplay.classList.remove('hidden');
                    dropZone.classList.add('hidden'); // Sembunyikan area drag & drop
                }
            });

            // Menangani tombol hapus file
            removeFileBtn.addEventListener('click', function() {
                fileInput.value = ''; // Kosongkan input
                fileDisplay.classList.add('hidden'); // Sembunyikan kotak nama file
                dropZone.classList.remove('hidden'); // Tampilkan kembali drag & drop
            });
        }
    });
</script>

<style>
    /* Custom Keyframe untuk animasi lembut */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-down {
        animation: fadeInDown 0.4s ease-out forwards;
    }
</style>
@endsection