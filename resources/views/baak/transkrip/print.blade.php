<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transkrip {{ $mahasiswa->nim }}</title>

    <style>
        @page {
            margin: 32px 36px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #111827;
        }

        .frame-blue {
            position: fixed;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 3px solid #1d4ed8;
            z-index: -2;
        }

        .frame-gold {
            position: fixed;
            top: 16px;
            left: 16px;
            right: 16px;
            bottom: 16px;
            border: 1px solid #d4af37;
            z-index: -2;
        }

        .watermark {
            position: fixed;
            top: 32%;
            left: 22%;
            opacity: 0.045;
            z-index: -1;
        }

        .watermark img {
            width: 310px;
        }

        .kop {
            border-bottom: 3px double #111827;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-box {
            width: 78px;
            text-align: center;
        }

        .logo {
            width: 62px;
            height: 62px;
            object-fit: contain;
        }

        .kampus {
            text-align: center;
        }

        .kampus h1 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .kampus h2 {
            margin: 2px 0;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .kampus p {
            margin: 1px 0;
            font-size: 8.5px;
        }

        .title {
            text-align: center;
            margin: 10px 0 12px;
        }

        .title h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            text-decoration: underline;
            letter-spacing: .3px;
        }

        .bio {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .bio td {
            padding: 2px 3px;
            vertical-align: top;
            font-size: 9px;
        }

        .label {
            width: 86px;
            font-weight: 700;
        }

        .colon {
            width: 8px;
        }

        .nilai-table {
            width: 100%;
            border-collapse: collapse;
        }

        .nilai-table th,
        .nilai-table td {
            border: 1px solid #111827;
            padding: 3px 4px;
            font-size: 8px;
        }

        .nilai-table th {
            background: #f3f4f6;
            text-align: center;
            font-weight: 800;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: 800;
        }

        .summary {
            margin-top: 12px;
            width: 100%;
            border-collapse: collapse;
        }

        .summary td {
            padding: 3px 2px;
            font-size: 9px;
            vertical-align: top;
        }

        .formula {
            margin-top: 6px;
            font-size: 9px;
            font-weight: 700;
        }

        .qr-row {
            margin-top: 10px;
            width: 100%;
            border-collapse: collapse;
        }

        .qr-row td {
            vertical-align: top;
            font-size: 8.5px;
        }

        .signature {
            margin-top: 22px;
            width: 100%;
            border-collapse: collapse;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 9px;
        }

        .sign-area {
            position: relative;
            height: 88px;
            margin-top: 8px;
        }

        .ttd-box {
            width: 145px;
            height: 45px;
            border: 1px dashed #6b7280;
            margin: 0 auto;
            line-height: 45px;
            font-size: 8px;
            color: #6b7280;
            background: #fff;
            position: relative;
            z-index: 2;
        }

        .stamp {
            width: 70px;
            height: 70px;
            border: 2px dashed #9ca3af;
            border-radius: 50%;
            text-align: center;
            line-height: 70px;
            font-size: 8px;
            color: #9ca3af;
            position: absolute;
            right: 60px;
            top: 8px;
            z-index: 1;
            transform: rotate(-12deg);
        }
    </style>
</head>

<body>

<div class="frame-blue"></div>
<div class="frame-gold"></div>

<div class="watermark">
    <img src="{{ public_path('assets/logo/logo-kampus.png') }}">
</div>

{{-- KOP --}}
<div class="kop">
    <table class="kop-table">
        <tr>
            <td class="logo-box">
                <img src="{{ public_path('assets/logo/logo-kampus.png') }}" class="logo">
            </td>

            <td class="kampus">
                <h1>STIKS Tamalanrea Makassar</h1>
                <h2>Transkrip Nilai Akademik</h2>
                <p>Jl. Tamalanrea, Makassar</p>
                <p>Website: www.stikstamalanrea.ac.id | Email: akademik@stikstamalanrea.ac.id</p>
            </td>

            <td class="logo-box"></td>
        </tr>
    </table>
</div>

{{-- TITLE --}}
<div class="title">
    <h3>TRANSKRIP NILAI</h3>
</div>

{{-- BIODATA --}}
<table class="bio">
    <tr>
        <td class="label">Nama</td>
        <td class="colon">:</td>
        <td>{{ $mahasiswa->nama }}</td>

        <td class="label">NIM</td>
        <td class="colon">:</td>
        <td>{{ $mahasiswa->nim }}</td>
    </tr>

    <tr>
        <td class="label">Program Studi</td>
        <td class="colon">:</td>
        <td>{{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</td>

        <td class="label">Jenjang</td>
        <td class="colon">:</td>
        <td>{{ $mahasiswa->programStudi->jenjang ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label">Angkatan</td>
        <td class="colon">:</td>
        <td>{{ $mahasiswa->angkatan ?? '-' }}</td>

        <td class="label">Status</td>
        <td class="colon">:</td>
        <td>{{ ucfirst($mahasiswa->status ?? 'Aktif') }}</td>
    </tr>
</table>

{{-- TABEL NILAI --}}
<table class="nilai-table">
    <thead>
        <tr>
            <th style="width:24px;">No</th>
            <th style="width:72px;">Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th style="width:35px;">SKS</th>
            <th style="width:42px;">Angka</th>
            <th style="width:42px;">Huruf</th>
            <th style="width:55px;">SKS x Nilai</th>
            <th style="width:48px;">Ket</th>
        </tr>
    </thead>

    <tbody>
        @php
            $jumlahSksKaliNilai = 0;

            $bobotMap = [
                'A' => 4,
                'B' => 3,
                'C' => 2,
                'D' => 1,
                'E' => 0,
            ];
        @endphp

        @forelse($details as $detail)
            @php
                $huruf = $detail->nilai->nilai_huruf ?? '-';
                $bobot = $bobotMap[$huruf] ?? 0;
                $sks = $detail->sks ?? 0;
                $sksKaliNilai = $sks * $bobot;
                $jumlahSksKaliNilai += $sksKaliNilai;
            @endphp

            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td class="center">{{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}</td>
                <td>{{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                <td class="center">{{ $sks }}</td>
                <td class="center">{{ $bobot }}</td>
                <td class="center">{{ $huruf }}</td>
                <td class="center">{{ $sksKaliNilai }}</td>
                <td class="center">
                    {{ in_array($huruf, ['A','B','C','D']) ? 'Lulus' : ($huruf === 'E' ? 'Tidak' : '-') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="center">Belum ada data nilai.</td>
            </tr>
        @endforelse

        <tr>
            <td colspan="3" class="center bold">Jumlah</td>
            <td class="center bold">{{ $totalSks }}</td>
            <td></td>
            <td></td>
            <td class="center bold">{{ $jumlahSksKaliNilai }}</td>
            <td></td>
        </tr>
    </tbody>
</table>

{{-- SUMMARY --}}
<table class="summary">
    <tr>
        <td style="width:55%;">
            <div class="formula">
                IPK =
                Σ(SKS x NILAI) / ΣSKS =
                {{ $jumlahSksKaliNilai }} / {{ $totalSks ?: 1 }}
                =
                {{ number_format($ipk, 2) }}
            </div>

            <div style="margin-top:6px;">
                <strong>Total SKS Lulus:</strong> {{ $totalSks }}<br>
                <strong>Indeks Prestasi Kumulatif:</strong> {{ number_format($ipk, 2) }}
            </div>
        </td>

        <td style="width:45%; text-align:right;">
            <strong>Kode Verifikasi:</strong><br>
            {{ $verificationCode ?? 'TRANSKRIP-' . $mahasiswa->nim }}
        </td>
    </tr>
</table>

{{-- QR --}}
<table class="qr-row">
    <tr>
        <td style="width:70%;">
            Dokumen ini diterbitkan melalui Sistem Informasi Akademik STIKS Tamalanrea Makassar.
            Keabsahan dokumen dapat diverifikasi melalui kode QR.
        </td>

        <td style="width:30%; text-align:right;">
            @if(!empty($qrCode))
                <img src="data:image/svg+xml;base64,{{ $qrCode }}" style="width:70px; height:70px;">
                <br>
                Scan Verifikasi
            @else
                <div style="width:70px; height:70px; border:1px dashed #6b7280; display:inline-block; text-align:center; line-height:70px;">
                    QR
                </div>
            @endif
        </td>
    </tr>
</table>

{{-- TANDA TANGAN --}}
<table class="signature">
    <tr>
        <td>
            Kepala BAAK

            <div class="sign-area">
                <div class="ttd-box">TEMPAT TTD</div>
            </div>

            <strong>________________________</strong><br>
            NIP. __________________
        </td>

        <td>
            Makassar, {{ now()->translatedFormat('d F Y') }}<br>
            Ketua Program Studi

            <div class="sign-area">
                <div class="ttd-box">TEMPAT TTD</div>
                <div class="stamp">STEMPEL</div>
            </div>

            <strong>________________________</strong><br>
            NIDN. __________________
        </td>
    </tr>
</table>

</body>
</html>