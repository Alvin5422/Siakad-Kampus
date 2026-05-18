<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BaakKrsApprovalResource;
use App\Http\Resources\Api\V1\BaakProgramStudiSummaryResource;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use App\Models\PresensiMahasiswa;
use App\Models\ProgramStudi;
use App\Support\Api\ApiResponse;
use App\Support\AcademicWorkflow;
use App\Support\SystemNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BaakController extends Controller
{
    use ApiResponse;

    public function dashboard(): JsonResponse
    {
        return $this->success([
            'summary' => [
                'mahasiswa_aktif' => Mahasiswa::query()->where('status', 'aktif')->count(),
                'program_studi' => ProgramStudi::query()->count(),
                'krs_pending' => Krs::query()->where('status', 'diajukan')->count(),
                'krs_disetujui' => Krs::query()->where('status', 'disetujui')->count(),
            ],
        ]);
    }

    public function reportSummary(): JsonResponse
    {
        $request = request();
        $keyword = $request->string('search')->value();

        $paginator = ProgramStudi::query()
            ->withCount('mahasiswas')
            ->when($keyword, fn ($query, $term) => $query
                ->where('nama_prodi', 'like', '%' . $term . '%')
                ->orWhere('kode_prodi', 'like', '%' . $term . '%'))
            ->orderBy('nama_prodi')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($programStudi) => (new BaakProgramStudiSummaryResource($programStudi))->resolve(), $request);
    }

    public function krsApprovals(Request $request): JsonResponse
    {
        $status = (string) $request->input('status', 'semua');

        $tahunAkademikId = $request->integer('tahun_akademik_id');
        $keyword = $request->string('search')->value();

        $paginator = Krs::query()
            ->with(['mahasiswa.programStudi', 'tahunAkademik', 'reviewer', 'details'])
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($tahunAkademikId, fn ($query) => $query->where('tahun_akademik_id', $tahunAkademikId))
            ->when($keyword, fn ($query, $term) => $query->whereHas('mahasiswa', fn ($subQuery) => $subQuery
                ->where('nama', 'like', '%' . $term . '%')
                ->orWhere('nim', 'like', '%' . $term . '%')))
            ->latest('created_at')
            ->paginate($this->perPage($request))
            ->withQueryString();

        $response = $this->paginated($paginator, fn ($krs) => (new BaakKrsApprovalResource($krs))->resolve(), $request);

        $data = $response->getData(true);
        $data['data']['summary'] = [
            'approval_open' => AcademicWorkflow::userCanApproveKrs(),
        ];

        return response()->json($data, $response->status());
    }

    public function approveKrs(Request $request, Krs $krs): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! AcademicWorkflow::userCanApproveKrs()) {
            throw ValidationException::withMessages([
                'status' => 'Role BAAK saat ini tidak diizinkan melakukan approval KRS sesuai pengaturan sistem.',
            ]);
        }

        if ($krs->status !== 'diajukan') {
            throw ValidationException::withMessages([
                'status' => 'Hanya KRS berstatus diajukan yang dapat diproses.',
            ]);
        }

        $krs->update([
            'status' => $validated['status'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'approval_note' => $validated['approval_note'] ?? null,
        ]);

        if ($krs->mahasiswa?->user_id) {
            SystemNotifier::notifyUser(
                $krs->mahasiswa->user_id,
                'Status KRS Diperbarui',
                'KRS Anda untuk ' . ($krs->tahunAkademik->nama ?? 'tahun akademik aktif') . ' telah ' . $validated['status'] . ' oleh BAAK.',
                $validated['status'] === 'disetujui' ? 'success' : 'warning',
                null,
                ['krs_id' => $krs->id, 'source' => 'api']
            );
        }

        return $this->success([
            'item' => [
                'id' => $krs->id,
                'status' => $krs->status,
                'reviewed_by' => $krs->reviewed_by,
                'reviewed_at' => $krs->reviewed_at?->toIso8601String(),
            ],
        ], 'Status KRS berhasil diperbarui.');
    }

    public function batchApproveKrs(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'krs_ids' => ['required', 'array', 'min:1'],
            'krs_ids.*' => ['integer', 'exists:krs,id'],
            'status' => ['required', 'in:disetujui,ditolak'],
            'approval_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! AcademicWorkflow::userCanApproveKrs()) {
            throw ValidationException::withMessages([
                'status' => 'Role BAAK saat ini tidak diizinkan melakukan approval KRS sesuai pengaturan sistem.',
            ]);
        }

        $processed = [];
        $skipped = [];

        Krs::query()
            ->with(['mahasiswa', 'tahunAkademik'])
            ->whereIn('id', $validated['krs_ids'])
            ->get()
            ->each(function (Krs $krs) use (&$processed, &$skipped, $validated, $request) {
                if ($krs->status !== 'diajukan') {
                    $skipped[] = [
                        'id' => $krs->id,
                        'status' => $krs->status,
                        'reason' => 'Hanya KRS berstatus diajukan yang dapat diproses.',
                    ];
                    return;
                }

                $krs->update([
                    'status' => $validated['status'],
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                    'approval_note' => $validated['approval_note'] ?? null,
                ]);

                if ($krs->mahasiswa?->user_id) {
                    SystemNotifier::notifyUser(
                        $krs->mahasiswa->user_id,
                        'Status KRS Diperbarui',
                        'KRS Anda untuk ' . ($krs->tahunAkademik->nama ?? 'tahun akademik aktif') . ' telah ' . $validated['status'] . ' oleh BAAK.',
                        $validated['status'] === 'disetujui' ? 'success' : 'warning',
                        null,
                        ['krs_id' => $krs->id, 'source' => 'api_batch']
                    );
                }

                $processed[] = [
                    'id' => $krs->id,
                    'status' => $krs->status,
                ];
            });

        return $this->success([
            'processed' => $processed,
            'skipped' => $skipped,
        ], 'Approval batch KRS selesai diproses.');
    }

    public function detailedReports(Request $request): JsonResponse
    {
        $tahunId = $request->integer('tahun_akademik_id');
        $programStudiId = $request->integer('program_studi_id');

        $krsBase = Krs::query();
        $nilaiBase = Nilai::query()->whereHas('krsDetail.krs');
        $presensiBase = PresensiMahasiswa::query()->whereHas('pertemuan.kelasKuliah');

        if ($tahunId) {
            $krsBase->where('tahun_akademik_id', $tahunId);
            $nilaiBase->whereHas('krsDetail.krs', fn ($query) => $query->where('tahun_akademik_id', $tahunId));
            $presensiBase->whereHas('pertemuan.kelasKuliah', fn ($query) => $query->where('tahun_akademik_id', $tahunId));
        }

        if ($programStudiId) {
            $krsBase->whereHas('mahasiswa', fn ($query) => $query->where('program_studi_id', $programStudiId));
            $nilaiBase->whereHas('krsDetail.krs.mahasiswa', fn ($query) => $query->where('program_studi_id', $programStudiId));
            $presensiBase->whereHas('mahasiswa', fn ($query) => $query->where('program_studi_id', $programStudiId));
        }

        $type = $request->string('type')->value() ?: 'krs';

        $paginator = match ($type) {
            'nilai' => (clone $nilaiBase)
                ->with(['krsDetail.krs.mahasiswa.programStudi', 'krsDetail.kelasKuliah.mataKuliah'])
                ->latest('id')
                ->paginate($this->perPage($request))
                ->withQueryString(),
            'presensi' => (clone $presensiBase)
                ->with(['mahasiswa.programStudi', 'pertemuan.kelasKuliah.mataKuliah'])
                ->latest('id')
                ->paginate($this->perPage($request))
                ->withQueryString(),
            default => (clone $krsBase)
                ->with(['mahasiswa.programStudi', 'tahunAkademik', 'details'])
                ->latest('id')
                ->paginate($this->perPage($request))
                ->withQueryString(),
        };

        $transformer = match ($type) {
            'nilai' => fn ($row) => [
                'id' => $row->id,
                'mahasiswa' => $row->krsDetail?->krs?->mahasiswa?->nama,
                'nim' => $row->krsDetail?->krs?->mahasiswa?->nim,
                'program_studi' => $row->krsDetail?->krs?->mahasiswa?->programStudi?->nama_prodi,
                'kelas' => $row->krsDetail?->kelasKuliah?->nama_kelas,
                'mata_kuliah' => $row->krsDetail?->kelasKuliah?->mataKuliah?->nama_mk,
                'nilai_akhir' => $row->nilai_akhir,
                'nilai_huruf' => $row->nilai_huruf,
            ],
            'presensi' => fn ($row) => [
                'id' => $row->id,
                'mahasiswa' => $row->mahasiswa?->nama,
                'nim' => $row->mahasiswa?->nim,
                'program_studi' => $row->mahasiswa?->programStudi?->nama_prodi,
                'kelas' => $row->pertemuan?->kelasKuliah?->nama_kelas,
                'mata_kuliah' => $row->pertemuan?->kelasKuliah?->mataKuliah?->nama_mk,
                'pertemuan' => $row->pertemuan?->pertemuan,
                'tanggal' => $row->pertemuan?->tanggal?->toDateString(),
                'status' => $row->status,
            ],
            default => fn ($row) => [
                'id' => $row->id,
                'mahasiswa' => $row->mahasiswa?->nama,
                'nim' => $row->mahasiswa?->nim,
                'program_studi' => $row->mahasiswa?->programStudi?->nama_prodi,
                'tahun_akademik' => $row->tahunAkademik?->nama,
                'status' => $row->status,
                'total_sks' => $row->details->sum('sks'),
            ],
        };

        $response = $this->paginated($paginator, $transformer, $request);
        $data = $response->getData(true);
        $data['data']['summary'] = [
            'type' => $type,
        ];

        return response()->json($data, $response->status());
    }
}
