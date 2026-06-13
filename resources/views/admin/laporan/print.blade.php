<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - {{ $namaKelasLabel }}</title>
    <style>
        /* CSS Khusus Print (Hitam Putih Formal) */
        @page { size: A4 portrait; margin: 2cm; }
        body { font-family: 'Times New Roman', Times, serif; color: #000; line-height: 1.5; font-size: 11pt; }
        .kop-surat { display: flex; align-items: center; justify-content: center; border-bottom: 4px solid #000; padding-bottom: 10px; margin-bottom: 25px; position: relative; }
        .kop-logo { position: absolute; left: 0; top: 0; width: 90px; height: auto; }
        .kop-text { text-align: center; width: 100%; }
        .kop-text h1 { font-size: 16pt; margin: 0; font-weight: bold; }
        .kop-text h2 { font-size: 20pt; margin: 2px 0; font-weight: bold; letter-spacing: 1px; }
        .kop-text p { font-size: 10pt; margin: 0; }
        
        .title { text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 20px; text-decoration: underline; }
        
        .info-table { width: 100%; margin-bottom: 20px; font-size: 11pt; }
        .info-table td { padding: 2px 5px; vertical-align: top; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 10pt; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px; text-align: left; }
        .data-table th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center !important; }
        
        .ttd-container { width: 100%; margin-top: 50px; display: table; }
        .ttd-box { display: table-cell; width: 50%; text-align: center; vertical-align: top; }
        .ttd-space { height: 80px; }
        .ttd-name { font-weight: bold; text-decoration: underline; text-transform: uppercase; }
        
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="text-align: center; margin-bottom: 20px; padding: 10px; background: #e2e8f0;">
        <p style="margin: 0 0 10px 0; font-family: sans-serif; font-size: 14px;">Jika dialog cetak tidak muncul otomatis, klik tombol di bawah ini.</p>
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; font-weight: bold;">Simpan / Cetak PDF</button>
    </div>

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <img src="{{ asset('images/logo-smk.png') }}" class="kop-logo" alt="Logo Sekolah">
        <div class="kop-text">
            <h1>YAYASAN PENDIDIKAN DAN SOSIAL</h1>
            <h2>SMK MATHLA'UL ANWAR</h2>
            <p>Terakreditasi "A" - NPSN: 20227471</p>
            <p>JL. TERS. KOPO NO. 302 MARGAHAYU Bandung</p>
        </div>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="title">LAPORAN REKAPITULASI HASIL BELAJAR SISWA</div>

    {{-- IDENTITAS LAPORAN --}}
    <table class="info-table">
        <tr>
            <td style="width: 15%;">Tahun Ajaran</td>
            <td style="width: 2%;">:</td>
            <td style="width: 43%;"><strong>{{ $ta->tahun_ajaran }}</strong></td>
            
            <td style="width: 15%;">Kelas</td>
            <td style="width: 2%;">:</td>
            <td style="width: 23%;"><strong>{{ $namaKelasLabel }}</strong></td>
        </tr>
        <tr>
            <td>Semester</td>
            <td>:</td>
            <td>{{ ucfirst($ta->semester) }}</td>
            
            <td>Tanggal Cetak</td>
            <td>:</td>
            <td>{{ date('d F Y') }}</td>
        </tr>
    </table>

    {{-- ISI TABEL --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No.</th>
                <th style="width: 12%;">NIS</th>
                <th style="width: 28%;">Nama Lengkap Siswa</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 12%;">Kehadiran</th>
                <th style="width: 13%;">Rata-rata Nilai</th>
                <th style="width: 15%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataLaporan as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $row->nis }}</td>
                    <td>{{ $row->nama }}</td>
                    <td class="text-center">{{ $row->nama_kelas }}</td>
                    <td class="text-center">{{ $row->total_hadir }} Hari</td>
                    <td class="text-center"><strong>{{ number_format($row->rata_nilai, 2) }}</strong></td>
                    <td class="text-center">{{ $row->rata_nilai >= 75 ? 'TUNTAS' : 'REMEDIAL' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">Siswa belum memiliki rekam jejak akademik pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN (Diperbarui untuk Admin) --}}
    <div class="ttd-container">
        <div class="ttd-box">
            <p>Mengetahui,<br>Kepala Sekolah</p>
            <div class="ttd-space"></div>
            <p class="ttd-name">.....................................................</p>
            <p>NIP. -</p>
        </div>
        <div class="ttd-box">
            <p>Bandung, {{ date('d F Y') }}<br>Administrator</p>
            <div class="ttd-space"></div>
            <p class="ttd-name">{{ Auth::user()->name ?? Auth::user()->username ?? 'ADMINISTRATOR' }}</p>
            <p>NIP. -</p>
        </div>
    </div>

</body>
</html>