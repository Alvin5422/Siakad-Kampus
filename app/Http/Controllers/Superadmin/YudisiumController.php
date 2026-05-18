<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\WisudaPeriod;
use App\Models\YudisiumRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class YudisiumController extends Controller
{
    public function index(Request $request)
    {
        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();
        $tahunAktif = TahunAkademik::query()->where('is_active', true)->first();
        $selectedProgramStudiId = $request->integer('program_studi_id');
        $eligibilityFilter = (string) $request->get('eligibility', 'semua');
        $processFilter = (string) $request->get('process', 'semua');
        $selectedWisudaPeriodId = $request->integer('wisuda_period_id');

        $minimumSks = (int) AppSetting::value('graduation_min_sks', 144);
        $minimumIpk = (float) AppSetting::value('graduation_min_ipk', 2.00);
        $wisudaPeriods = WisudaPeriod::query()
            ->with(['tahunAkademik', 'yudisiumRecords'])
            ->orderByRaw("CASE status WHEN 'aktif' THEN 0 WHEN 'draft' THEN 1 ELSE 2 END")
            ->orderByDesc('tanggal_wisuda')
            ->get();
        $activeWisudaPeriod = $wisudaPeriods->firstWhere('status', 'aktif');

        $mahasiswaList = $this->baseMahasiswaQuery($selectedProgramStudiId)
            ->get()
            ->map(fn (Mahasiswa $mahasiswa) => $this->transformCandidate($mahasiswa, $minimumSks, $minimumIpk, $tahunAktif))
            ->filter(function (array $item) use ($eligibilityFilter, $processFilter) {
                if ($eligibilityFilter === 'layak' && ! $item['eligible']) {
                    return false;
                }

                if ($eligibilityFilter === 'tidak_layak' && $item['eligible']) {
                    return false;
                }

                if ($processFilter === 'belum' && $item['record_status'] !== null) {
                    return false;
                }

                if (in_array($processFilter, ['draft', 'yudisium', 'wisuda'], true) && $item['record_status'] !== $processFilter) {
                    return false;
                }

                return true;
            })
            ->values();

        $summary = [
            'eligible' => $mahasiswaList->where('eligible', true)->count(),
            'yudisium' => $mahasiswaList->where('record_status', 'yudisium')->count(),
            'wisuda' => $mahasiswaList->where('record_status', 'wisuda')->count(),
            'not_eligible' => $mahasiswaList->where('eligible', false)->count(),
        ];

        $wisudaParticipants = YudisiumRecord::query()
            ->with(['mahasiswa.programStudi', 'approver', 'wisudaPeriod.tahunAkademik'])
            ->where('status', 'wisuda')
            ->when($selectedProgramStudiId, fn ($query) => $query->whereHas('mahasiswa', fn ($subQuery) => $subQuery->where('program_studi_id', $selectedProgramStudiId)))
            ->when($selectedWisudaPeriodId, fn ($query) => $query->where('wisuda_period_id', $selectedWisudaPeriodId))
            ->orderByDesc('wisuda_at')
            ->get();

        $unassignedWisudaCount = YudisiumRecord::query()
            ->where('status', 'wisuda')
            ->whereNull('wisuda_period_id')
            ->count();

        return view('superadmin.yudisium.index', compact(
            'programStudis',
            'selectedProgramStudiId',
            'eligibilityFilter',
            'processFilter',
            'selectedWisudaPeriodId',
            'minimumSks',
            'minimumIpk',
            'mahasiswaList',
            'summary',
            'tahunAktif',
            'wisudaPeriods',
            'activeWisudaPeriod',
            'wisudaParticipants',
            'unassignedWisudaCount'
        ));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,yudisium,wisuda'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $minimumSks = (int) AppSetting::value('graduation_min_sks', 144);
        $minimumIpk = (float) AppSetting::value('graduation_min_ipk', 2.00);
        $tahunAktif = TahunAkademik::query()->where('is_active', true)->first();
        $activeWisudaPeriod = WisudaPeriod::query()->where('status', 'aktif')->latest('tanggal_wisuda')->first();

        $candidate = $this->transformCandidate(
            $this->baseMahasiswaQuery()->whereKey($mahasiswa->id)->firstOrFail(),
            $minimumSks,
            $minimumIpk,
            $tahunAktif
        );

        if (in_array($validated['status'], ['yudisium', 'wisuda'], true) && ! $candidate['eligible']) {
            return back()->with('error', 'Mahasiswa ini belum memenuhi syarat minimum yudisium/wisuda.');
        }

        $record = YudisiumRecord::query()->firstOrNew([
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        $record->fill([
            'tahun_akademik_id' => $tahunAktif?->id,
            'wisuda_period_id' => $validated['status'] === 'wisuda' ? ($record->wisuda_period_id ?? $activeWisudaPeriod?->id) : null,
            'status' => $validated['status'],
            'eligibility_snapshot' => [
                'minimum_sks' => $minimumSks,
                'minimum_ipk' => $minimumIpk,
                'total_sks' => $candidate['total_sks'],
                'ipk' => $candidate['ipk'],
                'status_mahasiswa' => $candidate['status_mahasiswa'],
            ],
            'approved_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($validated['status'] === 'yudisium' && ! $record->yudisium_at) {
            $record->yudisium_at = now();
        }

        if ($validated['status'] === 'wisuda') {
            $record->yudisium_at = $record->yudisium_at ?? now();
            $record->wisuda_at = now();
            $mahasiswa->update(['status' => 'lulus']);
        }

        if ($validated['status'] === 'yudisium') {
            $record->wisuda_at = null;
            $record->wisuda_period_id = null;
        }

        if ($validated['status'] === 'draft') {
            $record->wisuda_at = null;
            $record->wisuda_period_id = null;
            if ($mahasiswa->status === 'lulus') {
                $mahasiswa->update(['status' => 'aktif']);
            }
        }

        $record->save();

        activityLog(
            'graduation-update',
            'Status yudisium diperbarui',
            'Mahasiswa ' . $mahasiswa->nama . ' ditetapkan ke status ' . $validated['status'] . '.',
            'success'
        );

        return back()->with('success', 'Status yudisium/wisuda mahasiswa berhasil diperbarui.');
    }

    public function storePeriod(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun_akademik_id' => ['nullable', 'exists:tahun_akademiks,id'],
            'tanggal_wisuda' => ['nullable', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,aktif,selesai'],
            'kuota' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        if ($validated['status'] === 'aktif') {
            WisudaPeriod::query()->where('status', 'aktif')->update(['status' => 'draft']);
        }

        WisudaPeriod::create($validated);

        activityLog(
            'wisuda-period-create',
            'Periode wisuda dibuat',
            'Superadmin membuat periode wisuda baru: ' . $validated['nama'] . '.',
            'success'
        );

        return back()->with('success', 'Periode wisuda berhasil ditambahkan.');
    }

    public function updatePeriod(Request $request, WisudaPeriod $period)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tahun_akademik_id' => ['nullable', 'exists:tahun_akademiks,id'],
            'tanggal_wisuda' => ['nullable', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,aktif,selesai'],
            'kuota' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        if ($validated['status'] === 'aktif') {
            WisudaPeriod::query()
                ->where('status', 'aktif')
                ->whereKeyNot($period->id)
                ->update(['status' => 'draft']);
        }

        $period->update($validated);

        activityLog(
            'wisuda-period-update',
            'Periode wisuda diperbarui',
            'Periode wisuda ' . $period->nama . ' berhasil diperbarui.',
            'success'
        );

        return back()->with('success', 'Periode wisuda berhasil diperbarui.');
    }

    public function assignPeriod(Request $request, YudisiumRecord $record)
    {
        $validated = $request->validate([
            'wisuda_period_id' => ['nullable', 'exists:wisuda_periods,id'],
        ]);

        if ($record->status !== 'wisuda') {
            return back()->with('error', 'Hanya peserta berstatus wisuda yang bisa dimasukkan ke periode wisuda.');
        }

        $record->update([
            'wisuda_period_id' => $validated['wisuda_period_id'] ?? null,
        ]);

        activityLog(
            'wisuda-period-assign',
            'Peserta wisuda dipindahkan',
            'Peserta ' . $record->mahasiswa?->nama . ' diperbarui ke periode wisuda baru.',
            'success'
        );

        return back()->with('success', 'Periode wisuda peserta berhasil diperbarui.');
    }

    public function print(Request $request)
    {
        $selectedWisudaPeriodId = $request->integer('wisuda_period_id');
        $period = $selectedWisudaPeriodId ? WisudaPeriod::query()->with('tahunAkademik')->findOrFail($selectedWisudaPeriodId) : null;

        $records = YudisiumRecord::query()
            ->with(['mahasiswa.programStudi', 'wisudaPeriod.tahunAkademik', 'approver'])
            ->where('status', 'wisuda')
            ->when($selectedWisudaPeriodId, fn ($query) => $query->where('wisuda_period_id', $selectedWisudaPeriodId))
            ->orderBy('wisuda_at')
            ->get();

        $summary = [
            'total' => $records->count(),
            'program_studi' => $records->pluck('mahasiswa.programStudi.nama_prodi')->filter()->unique()->count(),
            'tanggal' => $period?->tanggal_wisuda,
        ];

        $pdf = Pdf::loadView('superadmin.yudisium.print', [
            'records' => $records,
            'period' => $period,
            'summary' => $summary,
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = 'Rekap-Wisuda' . ($period ? '-' . str($period->nama)->slug() : '-semua') . '.pdf';

        return $pdf->stream($filename);
    }

    protected function baseMahasiswaQuery(?int $programStudiId = null)
    {
        $gradePointExpression = "CASE nilais.nilai_huruf
            WHEN 'A' THEN 4
            WHEN 'B' THEN 3
            WHEN 'C' THEN 2
            WHEN 'D' THEN 1
            ELSE 0
        END";

        return Mahasiswa::query()
            ->with(['programStudi', 'yudisiumRecord.approver', 'yudisiumRecord.wisudaPeriod'])
            ->when($programStudiId, fn ($query) => $query->where('program_studi_id', $programStudiId))
            ->select('mahasiswas.*')
            ->selectSub(function ($query) {
                $query->from('krs_details')
                    ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                    ->join('nilais', 'nilais.krs_detail_id', '=', 'krs_details.id')
                    ->selectRaw('COALESCE(SUM(krs_details.sks), 0)')
                    ->whereColumn('krs.mahasiswa_id', 'mahasiswas.id')
                    ->where('krs.status', 'disetujui')
                    ->whereIn('nilais.nilai_huruf', ['A', 'B', 'C', 'D']);
            }, 'total_sks_lulus')
            ->selectSub(function ($query) use ($gradePointExpression) {
                $query->from('krs_details')
                    ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                    ->join('nilais', 'nilais.krs_detail_id', '=', 'krs_details.id')
                    ->selectRaw('COALESCE(SUM((' . $gradePointExpression . ') * krs_details.sks), 0)')
                    ->whereColumn('krs.mahasiswa_id', 'mahasiswas.id')
                    ->where('krs.status', 'disetujui');
            }, 'total_bobot')
            ->selectSub(function ($query) {
                $query->from('krs_details')
                    ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                    ->join('nilais', 'nilais.krs_detail_id', '=', 'krs_details.id')
                    ->selectRaw('COUNT(nilais.id)')
                    ->whereColumn('krs.mahasiswa_id', 'mahasiswas.id')
                    ->where('krs.status', 'disetujui');
            }, 'jumlah_nilai')
            ->orderBy('nama');
    }

    protected function transformCandidate(Mahasiswa $mahasiswa, int $minimumSks, float $minimumIpk, ?TahunAkademik $tahunAktif): array
    {
        $totalSks = (int) ($mahasiswa->total_sks_lulus ?? 0);
        $totalBobot = (float) ($mahasiswa->total_bobot ?? 0);
        $ipk = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.0;
        $eligible = $totalSks >= $minimumSks
            && $ipk >= $minimumIpk
            && in_array($mahasiswa->status, ['aktif', 'lulus'], true);

        return [
            'model' => $mahasiswa,
            'eligible' => $eligible,
            'total_sks' => $totalSks,
            'ipk' => $ipk,
            'jumlah_nilai' => (int) ($mahasiswa->jumlah_nilai ?? 0),
            'minimum_sks' => $minimumSks,
            'minimum_ipk' => $minimumIpk,
            'record_status' => $mahasiswa->yudisiumRecord?->status,
            'record' => $mahasiswa->yudisiumRecord,
            'status_mahasiswa' => $mahasiswa->status,
            'tahun_aktif' => $tahunAktif,
        ];
    }
}
