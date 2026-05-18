<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>KHS {{ $mahasiswa->nim }}</title>

    <style>
        @page {
            margin: 28px 34px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        .kop {
            width: 100%;
            border-bottom: 3px double #111827;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-box {
            width: 82px;
            text-align: center;
        }

        .logo {
            width: 68px;
            height: 68px;
            object-fit: contain;
        }

        .kampus {
            text-align: center;
        }

        .kampus h1 {
            font-size: 20px;
            margin: 0;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .kampus h2 {
            font-size: 14px;
            margin: 3px 0 5px;
            font-weight: 700;
        }

        .kampus p {
            margin: 2px 0;
            font-size: 10px;
        }

        .title {
            text-align: center;
            margin: 18px 0 16px;
        }

        .title h3 {
            margin: 0;
            font-size: 15px;
            text-decoration: underline;
            font-weight: 800;
        }

        .title p {
            margin: 4px 0 0;
            font-weight: 700;
        }

        .info-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 3px 2px;
            vertical-align: top;
        }

        .label {
            width: 105px;
            font-weight: 700;
        }

        .colon {
            width: 10px;
        }

        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .nilai-table th {
            border: 1px solid #111827;
            background: #f3f4f6;
            padding: 6px 5px;
            text-align: center;
            font-size: 10px;
            font-weight: 800;
        }

        .nilai-table td {
            border: 1px solid #111827;
            padding: 6px 5px;
            font-size: 10px;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .summary {
            margin-top: 12px;
            width: 45%;
            border-collapse: collapse;
        }

        .summary td {
            padding: 4px 2px;
            font-size: 11px;
            font-weight: 700;
        }

        .signature {
            margin-top: 30px;
            width: 100%;
            border-collapse: collapse;
        }

        .signature td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            font-size: 11px;
        }

        .sign-space {
            height: 64px;
        }

        .muted {
            color: #374151;
        }
    </style>
</head>

<body>

    {{-- KOP --}}
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td class="logo-box">
                    <img src="{{ public_path('assets/logo/logo-kampus.png') }}" class="logo">
                </td>

                <td class="kampus">
                    <h1>STIKS Tamalanrea Makassar</h1>
                    <h2>Sistem Informasi Akademik</h2>
                    <p>Jl. Tamalanrea, Makassar</p>
                    <p>Website: www.stikstamalanrea.ac.id | Email: akademik@stikstamalanrea.ac.id</p>
                </td>

                <td class="logo-box"></td>
            </tr>
        </table>
    </div>

    {{-- TITLE --}}
    <div class="title">
        <h3>KARTU HASIL STUDI (KHS)</h3>
        <p>{{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}</p>
    </div>

{{-- BIODATA + FOTO --}}
<table class="info-table">
    <tr>
        <td style="width:72%;">
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td class="label">NIM</td>
                    <td class="colon">:</td>
                    <td>{{ $mahasiswa->nim }}</td>

                    <td class="label">Program Studi</td>
                    <td class="colon">:</td>
                    <td>{{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label">Nama</td>
                    <td class="colon">:</td>
                    <td>{{ $mahasiswa->nama }}</td>

                    <td class="label">Semester</td>
                    <td class="colon">:</td>
                    <td>{{ ucfirst($tahun->semester) }}</td>
                </tr>

                <tr>
                    <td class="label">Tahun Akademik</td>
                    <td class="colon">:</td>
                    <td>{{ $tahun->nama }}</td>

                    <td class="label">Status</td>
                    <td class="colon">:</td>
                    <td>Aktif</td>
                </tr>
            </table>
        </td>

        <td style="width:28%; text-align:right;">
            <div style="border:1px solid #111827; width:90px; height:115px; display:inline-block; text-align:center; line-height:115px; font-size:10px;">
                @if(!empty($mahasiswa->foto) && file_exists(public_path('storage/'.$mahasiswa->foto)))
                    <img
                        src="{{ public_path('storage/'.$mahasiswa->foto) }}"
                        style="width:90px; height:115px; object-fit:cover;"
                    >
                @else
                    FOTO<br>MAHASISWA
                @endif
            </div>
        </td>
    </tr>
</table>

    {{-- TABEL NILAI --}}
    <table class="nilai-table">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th>Nama Mata Kuliah</th>
                <th style="width: 80px;">Kode</th>
                <th style="width: 42px;">SKS</th>
                <th style="width: 60px;">Nilai Akhir</th>
                <th style="width: 48px;">Huruf</th>
                <th style="width: 65px;">Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($details as $detail)
                @php
                    $nilaiAkhir = $detail->nilai?->nilai_akhir;
                    $huruf = $detail->nilai?->nilai_huruf ?? '-';
                @endphp

                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                    <td class="center">{{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}</td>
                    <td class="center">{{ $detail->sks }}</td>
                    <td class="center">
                        {{ $nilaiAkhir !== null ? number_format($nilaiAkhir, 2) : '-' }}
                    </td>
                    <td class="center">{{ $huruf }}</td>
                    <td class="center">
                        {{ in_array($huruf, ['A', 'B', 'C', 'D']) ? 'LULUS' : ($huruf === 'E' ? 'TIDAK LULUS' : '-') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data nilai.
                    </td>
                </tr>
            @endforelse

            <tr>
                <td colspan="3" class="center"><strong>Jumlah</strong></td>
                <td class="center"><strong>{{ $totalSks }}</strong></td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

    {{-- RINGKASAN --}}
    <table class="summary">
        <tr>
            <td>Indeks Prestasi Semester</td>
            <td class="right">{{ number_format($ips, 2) }}</td>
        </tr>
        <tr>
            <td>Total SKS</td>
            <td class="right">{{ $totalSks }}</td>
        </tr>
        <tr>
            <td>Beban SKS Maks Semester Berikutnya</td>
            <td class="right">
                @if($ips >= 3.00)
                    24
                @elseif($ips >= 2.50)
                    21
                @elseif($ips >= 2.00)
                    18
                @else
                    15
                @endif
            </td>
        </tr>
    </table>

    {{-- QR VERIFIKASI --}}
<table style="width:100%; margin-top:18px; border-collapse:collapse;">
    <tr>
        <td style="width:65%; vertical-align:top;">
            <div style="font-size:10px; color:#374151;">
                Dokumen ini diterbitkan melalui Sistem Informasi Akademik.
                <br>
                Kode Verifikasi:
                <strong>{{ $verificationCode }}</strong>
            </div>
        </td>

        <td style="width:35%; text-align:right;">
            <img
                src="data:image/svg+xml;base64,{{ $qrCode }}"
                style="width:78px; height:78px;"
            >
            <div style="font-size:9px; color:#6b7280;">
                Scan untuk verifikasi
            </div>
        </td>
    </tr>
</table>

    {{-- TANDA TANGAN --}}
<table class="signature">
    <tr>
        <td style="width:50%; text-align:center;">
            Mengetahui,<br>
            BAAK

            <div style="height:90px;"></div>

            <div style="
                width:170px;
                height:55px;
                border:1px dashed #6b7280;
                margin:0 auto 10px;
                text-align:center;
                line-height:55px;
                font-size:10px;
                color:#6b7280;
            ">
                TEMPAT TTD
            </div>

            <strong>____________________</strong><br>
            NIP. __________________
        </td>

        <td style="width:50%; text-align:center;">
            Makassar, {{ now()->translatedFormat('d F Y') }}<br>
            Ketua Program Studi

            <div style="position:relative; height:95px; margin-top:8px;">

                {{-- Kotak TTD --}}
                <div style="
                    width:170px;
                    height:55px;
                    border:1px dashed #6b7280;
                    margin:0 auto;
                    text-align:center;
                    line-height:55px;
                    font-size:10px;
                    color:#6b7280;
                    position:relative;
                    z-index:2;
                    background:#fff;
                ">
                    TEMPAT TTD
                </div>

                {{-- Kotak Stempel --}}
                <div style="
                    width:80px;
                    height:80px;
                    border:2px dashed #9ca3af;
                    border-radius:50%;
                    text-align:center;
                    line-height:80px;
                    font-size:9px;
                    color:#9ca3af;
                    position:absolute;
                    right:55px;
                    top:10px;
                    z-index:1;
                    transform:rotate(-12deg);
                ">
                    STEMPEL
                </div>

            </div>

            <strong>____________________</strong><br>
            NIDN. __________________
        </td>
    </tr>
</table>

</body>
</html>