<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\MahasiswaAcademicRecordResource;
use App\Http\Resources\Api\V1\MahasiswaAttendanceResource;
use App\Http\Resources\Api\V1\MahasiswaClassResource;
use App\Http\Resources\Api\V1\MahasiswaKrsResource;
use App\Http\Resources\Api\V1\MahasiswaTaskResource;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\PengumpulanTugas;
use App\Models\PresensiMahasiswa;
use App\Models\PresensiPertemuan;
use App\Models\TahunAkademik;
use App\Models\TugasKuliah;
use App\Support\Api\ApiResponse;
use App\Support\SystemNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MahasiswaController extends Controller
{
    use ApiResponse;

    public function dashboard(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;
        $tahunAktif = TahunAkademik::query()->where('is_active', true)->latest('id')->first();

        return $this->success([
            'profile' => [
                'nim' => $mahasiswa?->nim,
                'nama' => $mahasiswa?->nama,
                'status' => $mahasiswa?->status,
                'angkatan' => $mahasiswa?->angkatan,
            ],
            'academic' => [
                'active_term' => $tahunAktif?->nama,
                'krs_total' => $mahasiswa ? Krs::query()->where('mahasiswa_id', $mahasiswa->id)->count() : 0,
            ],
        ]);
    }

    public function krs(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;

        $paginator = Krs::query()
            ->with('tahunAkademik')
            ->when($mahasiswa, fn ($query) => $query->where('mahasiswa_id', $mahasiswa->id))
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($krs) => (new MahasiswaKrsResource($krs))->resolve(), $request);
    }

    public function khs(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;
        $tahunAkademikId = $request->integer('tahun_akademik_id');

        $detailsQuery = KrsDetail::with(['krs.tahunAkademik', 'kelasKuliah.mataKuliah', 'nilai'])
            ->whereHas('krs', function ($query) use ($mahasiswa, $tahunAkademikId) {
                $query->where('mahasiswa_id', $mahasiswa?->id)
                    ->where('status', 'disetujui');

                if ($tahunAkademikId) {
                    $query->where('tahun_akademik_id', $tahunAkademikId);
                }
            });

        $summaryDetails = (clone $detailsQuery)->get();
        $paginator = $detailsQuery
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        $totalSks = $summaryDetails->sum('sks');
        $ips = $this->calculateIndex($summaryDetails);

        $response = $this->paginated($paginator, fn ($detail) => (new MahasiswaAcademicRecordResource($detail))->resolve(), $request);

        $data = $response->getData(true);
        $data['data']['summary'] = [
            'total_sks' => $totalSks,
            'ips' => $ips,
        ];

        return response()->json($data, $response->status());
    }

    public function transkrip(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;

        $detailsQuery = KrsDetail::with(['krs.tahunAkademik', 'kelasKuliah.mataKuliah', 'nilai'])
            ->whereHas('krs', fn ($query) => $query->where('mahasiswa_id', $mahasiswa?->id)->where('status', 'disetujui'))
            ->whereHas('nilai');

        $summaryDetails = (clone $detailsQuery)->get();
        $paginator = $detailsQuery->latest('id')->paginate($this->perPage($request))->withQueryString();
        $ipk = $this->calculateIndex($summaryDetails);
        $totalSks = $summaryDetails->filter(fn ($detail) => filled($detail->nilai?->nilai_huruf))->sum('sks');

        $response = $this->paginated($paginator, fn ($detail) => (new MahasiswaAcademicRecordResource($detail))->resolve(), $request);

        $data = $response->getData(true);
        $data['data']['summary'] = [
            'total_sks_lulus' => $totalSks,
            'ipk' => $ipk,
        ];

        return response()->json($data, $response->status());
    }

    public function classes(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;

        $keyword = $request->string('search')->value();

        $paginator = KelasKuliah::with(['mataKuliah', 'dosen.user', 'programStudi', 'tahunAkademik'])
            ->whereHas('details.krs', fn ($query) => $query->where('mahasiswa_id', $mahasiswa?->id)->where('status', 'disetujui'))
            ->when($keyword, function ($query, $term) {
                $query->where(function ($wrapper) use ($term) {
                    $wrapper->where('nama_kelas', 'like', '%' . $term . '%')
                        ->orWhereHas('mataKuliah', fn ($subQuery) => $subQuery
                            ->where('nama_mk', 'like', '%' . $term . '%')
                            ->orWhere('kode_mk', 'like', '%' . $term . '%'));
                });
            })
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($kelas) => (new MahasiswaClassResource($kelas))->resolve(), $request);
    }

    public function tasks(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;

        $status = $request->string('submission_status')->value();
        $keyword = $request->string('search')->value();

        $query = TugasKuliah::with(['kelasKuliah.mataKuliah', 'pengumpulanTugas' => fn ($subQuery) => $subQuery->where('mahasiswa_id', $mahasiswa?->id)])
            ->where('is_published', true)
            ->whereHas('kelasKuliah.details.krs', fn ($query) => $query->where('mahasiswa_id', $mahasiswa?->id)->where('status', 'disetujui'))
            ->when($keyword, function ($query, $term) {
                $query->where(function ($wrapper) use ($term) {
                    $wrapper->where('judul', 'like', '%' . $term . '%')
                        ->orWhereHas('kelasKuliah.mataKuliah', fn ($subQuery) => $subQuery->where('nama_mk', 'like', '%' . $term . '%'));
                });
            })
            ->when($status === 'submitted', fn ($query) => $query->whereHas('pengumpulanTugas', fn ($subQuery) => $subQuery->where('mahasiswa_id', $mahasiswa?->id)))
            ->when($status === 'pending', fn ($query) => $query->whereDoesntHave('pengumpulanTugas', fn ($subQuery) => $subQuery->where('mahasiswa_id', $mahasiswa?->id)))
            ->latest('id');

        $paginator = $query->paginate($this->perPage($request))->withQueryString();

        return $this->paginated($paginator, fn ($tugas) => (new MahasiswaTaskResource($tugas))->resolve(), $request);
    }

    public function attendance(Request $request): JsonResponse
    {
        $mahasiswa = $request->user()->mahasiswa;

        $sessionStatus = $request->string('session_status')->value();

        $paginator = PresensiPertemuan::with([
            'kelasKuliah.mataKuliah',
            'presensiMahasiswas' => fn ($query) => $query->where('mahasiswa_id', $mahasiswa?->id),
        ])
            ->whereHas('kelasKuliah.details.krs', fn ($query) => $query->where('mahasiswa_id', $mahasiswa?->id)->where('status', 'disetujui'))
            ->when($sessionStatus, fn ($query, $status) => $query->where('status', $status))
            ->orderByDesc('tanggal')
            ->orderByDesc('pertemuan')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($pertemuan) => (new MahasiswaAttendanceResource($pertemuan))->resolve(), $request);
    }

    public function submitAttendance(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kelas_kuliah_id' => ['required', 'exists:kelas_kuliahs,id'],
            'presensi_pertemuan_id' => ['required', 'exists:presensi_pertemuans,id'],
        ]);

        $mahasiswa = $request->user()->mahasiswa;
        $kelas = KelasKuliah::findOrFail($validated['kelas_kuliah_id']);
        $pertemuan = PresensiPertemuan::findOrFail($validated['presensi_pertemuan_id']);

        if (! $mahasiswa || ! $this->canAccessClass($mahasiswa->id, $kelas->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke kelas ini.',
            ], 403);
        }

        if ((int) $pertemuan->kelas_kuliah_id !== (int) $kelas->id) {
            return response()->json([
                'success' => false,
                'message' => 'Pertemuan presensi tidak cocok dengan kelas yang dipilih.',
            ], 422);
        }

        if ($pertemuan->status !== 'dibuka') {
            throw ValidationException::withMessages([
                'presensi_pertemuan_id' => 'Presensi sudah ditutup.',
            ]);
        }

        $presensi = PresensiMahasiswa::updateOrCreate(
            [
                'presensi_pertemuan_id' => $pertemuan->id,
                'mahasiswa_id' => $mahasiswa->id,
            ],
            [
                'status' => 'hadir',
                'keterangan' => 'Presensi melalui API mahasiswa.',
                'waktu_presensi' => now(),
            ]
        );

        SystemNotifier::notifyClassLecturer(
            $kelas,
            'Mahasiswa Mengisi Presensi',
            $mahasiswa->nama . ' baru saja mengisi presensi pertemuan ' . $pertemuan->pertemuan . ' pada kelas ' . $kelas->nama_kelas . '.',
            'info',
            null,
            [
                'kelas_kuliah_id' => $kelas->id,
                'presensi_pertemuan_id' => $pertemuan->id,
                'presensi_mahasiswa_id' => $presensi->id,
                'mahasiswa_id' => $mahasiswa->id,
                'source' => 'api',
            ]
        );

        return $this->success([
            'item' => [
                'id' => $presensi->id,
                'status' => $presensi->status,
                'waktu_presensi' => $presensi->waktu_presensi?->toIso8601String(),
            ],
        ], 'Presensi berhasil disimpan.');
    }

    public function submitTask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kelas_kuliah_id' => ['required', 'exists:kelas_kuliahs,id'],
            'tugas_kuliah_id' => ['required', 'exists:tugas_kuliahs,id'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip,rar,jpg,jpeg,png', 'max:5120'],
        ]);

        $mahasiswa = $request->user()->mahasiswa;
        $kelas = KelasKuliah::findOrFail($validated['kelas_kuliah_id']);
        $tugas = TugasKuliah::findOrFail($validated['tugas_kuliah_id']);

        if (! $mahasiswa || ! $this->canAccessClass($mahasiswa->id, $kelas->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke kelas ini.',
            ], 403);
        }

        if ((int) $tugas->kelas_kuliah_id !== (int) $kelas->id) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak cocok dengan kelas yang dipilih.',
            ], 422);
        }

        if ($tugas->deadline && now()->greaterThan($tugas->deadline)) {
            throw ValidationException::withMessages([
                'tugas_kuliah_id' => 'Deadline tugas sudah lewat.',
            ]);
        }

        if (blank($validated['catatan'] ?? null) && blank($validated['link_url'] ?? null) && ! $request->hasFile('file')) {
            throw ValidationException::withMessages([
                'file' => 'Isi pengumpulan minimal berupa catatan, link, atau file.',
            ]);
        }

        $pengumpulanLama = PengumpulanTugas::query()
            ->where('tugas_kuliah_id', $tugas->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        $filePath = $pengumpulanLama?->file_path;

        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }

            $filePath = $request->file('file')->store('pengumpulan-tugas', 'public');
        }

        $pengumpulan = PengumpulanTugas::updateOrCreate(
            [
                'tugas_kuliah_id' => $tugas->id,
                'mahasiswa_id' => $mahasiswa->id,
            ],
            [
                'catatan' => $validated['catatan'] ?? null,
                'link_url' => $validated['link_url'] ?? null,
                'file_path' => $filePath,
                'submitted_at' => now(),
            ]
        );

        SystemNotifier::notifyClassLecturer(
            $kelas,
            'Pengumpulan Tugas Baru',
            $mahasiswa->nama . ' mengumpulkan tugas "' . $tugas->judul . '" pada kelas ' . $kelas->nama_kelas . '.',
            'warning',
            null,
            [
                'kelas_kuliah_id' => $kelas->id,
                'tugas_kuliah_id' => $tugas->id,
                'pengumpulan_tugas_id' => $pengumpulan->id,
                'mahasiswa_id' => $mahasiswa->id,
                'source' => 'api',
            ]
        );

        return $this->success([
            'item' => [
                'id' => $pengumpulan->id,
                'submitted_at' => $pengumpulan->submitted_at?->toIso8601String(),
                'file_path' => $pengumpulan->file_path,
                'link_url' => $pengumpulan->link_url,
            ],
        ], 'Tugas berhasil dikumpulkan.');
    }

    private function calculateIndex($details): float
    {
        $bobotMap = [
            'A' => 4.0,
            'A-' => 3.7,
            'B+' => 3.3,
            'B' => 3.0,
            'B-' => 2.7,
            'C+' => 2.3,
            'C' => 2.0,
            'D' => 1.0,
            'E' => 0.0,
        ];

        $totalSks = 0;
        $totalBobot = 0;

        foreach ($details as $detail) {
            $huruf = $detail->nilai?->nilai_huruf;
            $sks = (int) ($detail->sks ?? 0);

            if ($huruf && array_key_exists($huruf, $bobotMap)) {
                $totalSks += $sks;
                $totalBobot += $bobotMap[$huruf] * $sks;
            }
        }

        return $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.0;
    }

    private function canAccessClass(int $mahasiswaId, int $kelasKuliahId): bool
    {
        return Krs::query()
            ->where('mahasiswa_id', $mahasiswaId)
            ->where('status', 'disetujui')
            ->whereHas('details', fn ($query) => $query->where('kelas_kuliah_id', $kelasKuliahId))
            ->exists();
    }
}
