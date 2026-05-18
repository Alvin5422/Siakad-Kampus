<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Wisuda</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .header { margin-bottom: 18px; }
        .title { font-size: 22px; font-weight: bold; margin: 0; }
        .subtitle { margin: 4px 0 0; color: #475569; }
        .meta { margin-top: 12px; }
        .meta td { padding: 4px 8px 4px 0; vertical-align: top; }
        .summary { margin: 18px 0; }
        .summary-box { display: inline-block; width: 30%; margin-right: 2%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; }
        .summary-label { font-size: 11px; color: #64748b; }
        .summary-value { font-size: 20px; font-weight: bold; margin-top: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f8fafc; font-size: 11px; text-transform: uppercase; color: #475569; }
        .muted { color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">Rekap Lulusan Wisuda</p>
        <p class="subtitle">SIAKAD STIKS Tamalanrea Makassar</p>
    </div>

    <table class="meta">
        <tr>
            <td width="170"><strong>Periode Wisuda</strong></td>
            <td>{{ $period?->nama ?? 'Semua Periode Wisuda' }}</td>
        </tr>
        <tr>
            <td><strong>Tahun Akademik</strong></td>
            <td>{{ $period?->tahunAkademik ? $period->tahunAkademik->nama . ' - ' . ucfirst($period->tahunAkademik->semester) : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Wisuda</strong></td>
            <td>{{ $period?->tanggal_wisuda?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Lokasi</strong></td>
            <td>{{ $period?->lokasi ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Dicetak Pada</strong></td>
            <td>{{ $printedAt->translatedFormat('d F Y, H:i') }}</td>
        </tr>
    </table>

    <div class="summary">
        <div class="summary-box">
            <div class="summary-label">Total Peserta</div>
            <div class="summary-value">{{ $summary['total'] }}</div>
        </div>
        <div class="summary-box">
            <div class="summary-label">Program Studi</div>
            <div class="summary-value">{{ $summary['program_studi'] }}</div>
        </div>
        <div class="summary-box">
            <div class="summary-label">Tanggal Acara</div>
            <div class="summary-value" style="font-size: 16px;">
                {{ $summary['tanggal'] ? $summary['tanggal']->translatedFormat('d M Y') : '-' }}
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="35">No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
                <th>IPK Snapshot</th>
                <th>Tanggal Wisuda</th>
                <th>Penetap</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->mahasiswa?->nim }}</td>
                    <td>{{ $record->mahasiswa?->nama }}</td>
                    <td>{{ $record->mahasiswa?->programStudi?->nama_prodi ?? '-' }}</td>
                    <td>{{ number_format((float) data_get($record->eligibility_snapshot, 'ipk', 0), 2) }}</td>
                    <td>{{ $record->wisuda_at?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td>{{ $record->approver?->name ?? 'Sistem' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="muted">Belum ada peserta wisuda untuk dicetak.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
