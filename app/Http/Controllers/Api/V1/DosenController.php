<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\DosenAttendanceSessionResource;
use App\Http\Resources\Api\V1\DosenClassResource;
use App\Http\Resources\Api\V1\DosenGradeResource;
use App\Http\Resources\Api\V1\DosenMaterialResource;
use App\Http\Resources\Api\V1\DosenTaskResource;
use App\Http\Resources\Api\V1\DosenTaskSubmissionResource;
use App\Models\KelasKuliah;
use App\Models\KrsDetail;
use App\Models\MateriKuliah;
use App\Models\Nilai;
use App\Models\PengumpulanTugas;
use App\Models\PresensiPertemuan;
use App\Models\TugasKuliah;
use App\Support\AcademicWorkflow;
use App\Support\Api\ApiResponse;
use App\Support\SystemNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DosenController extends Controller
{
    use ApiResponse;

    public function dashboard(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        return $this->success([
            'profile' => [
                'nidn' => $dosen?->nidn,
                'kode_dosen' => $dosen?->kode_dosen,
                'nama' => $dosen?->nama,
                'program_studi' => $dosen?->programStudi?->nama_prodi,
            ],
            'summary' => [
                'kelas_diampu' => $dosen ? KelasKuliah::query()->where('dosen_id', $dosen->id)->count() : 0,
            ],
        ]);
    }

    public function classes(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $keyword = $request->string('search')->value();

        $paginator = KelasKuliah::query()
            ->with(['mataKuliah', 'programStudi', 'tahunAkademik'])
            ->when($dosen, fn ($query) => $query->where('dosen_id', $dosen->id))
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

        return $this->paginated($paginator, fn ($kelas) => (new DosenClassResource($kelas))->resolve(), $request);
    }

    public function materials(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $keyword = $request->string('search')->value();

        $paginator = MateriKuliah::with(['kelasKuliah.mataKuliah'])
            ->where('dosen_id', $dosen?->id)
            ->where('is_published', true)
            ->when($keyword, fn ($query, $term) => $query->where('judul', 'like', '%' . $term . '%'))
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($materi) => (new DosenMaterialResource($materi))->resolve(), $request);
    }

    public function storeMaterial(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $validated = $request->validate([
            'kelas_kuliah_id' => ['required', 'exists:kelas_kuliahs,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'video_materi' => ['nullable', 'string', 'max:255'],
            'link_video' => ['nullable', 'url', 'max:255'],
            'link_referensi' => ['nullable', 'url', 'max:255'],
            'file_materi' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip,rar,jpg,jpeg,png,mp4', 'max:15360'],
        ]);

        $kelas = KelasKuliah::query()
            ->where('id', $validated['kelas_kuliah_id'])
            ->where('dosen_id', $dosen?->id)
            ->firstOrFail();

        $filePath = $request->hasFile('file_materi')
            ? $request->file('file_materi')->store('materi/file', 'public')
            : null;

        $materi = MateriKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $dosen->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_materi' => $filePath,
            'video_materi' => $validated['video_materi'] ?? null,
            'link_video' => $validated['link_video'] ?? null,
            'link_referensi' => $validated['link_referensi'] ?? null,
            'is_published' => true,
        ]);

        SystemNotifier::notifyClassParticipants(
            $kelas,
            'Materi Baru Tersedia',
            'Dosen menambahkan materi baru "' . $materi->judul . '" pada kelas ' . $kelas->nama_kelas . '.',
            'info',
            null,
            [
                'kelas_kuliah_id' => $kelas->id,
                'materi_kuliah_id' => $materi->id,
                'source' => 'api',
            ]
        );

        return $this->success([
            'item' => [
                'id' => $materi->id,
                'judul' => $materi->judul,
                'kelas_kuliah_id' => $materi->kelas_kuliah_id,
            ],
        ], 'Materi berhasil dibuat.', 201);
    }

    public function tasks(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $keyword = $request->string('search')->value();
        $kelasKuliahId = $request->integer('kelas_kuliah_id');

        $paginator = TugasKuliah::with(['kelasKuliah.mataKuliah', 'pengumpulanTugas.mahasiswa'])
            ->where('dosen_id', $dosen?->id)
            ->when($kelasKuliahId, fn ($query) => $query->where('kelas_kuliah_id', $kelasKuliahId))
            ->when($keyword, fn ($query, $term) => $query->where('judul', 'like', '%' . $term . '%'))
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($tugas) => (new DosenTaskResource($tugas))->resolve(), $request);
    }

    public function storeTask(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $validated = $request->validate([
            'kelas_kuliah_id' => ['required', 'exists:kelas_kuliahs,id'],
            'pertemuan' => ['nullable', 'integer', 'min:1'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'file_tugas' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip,rar', 'max:10240'],
        ]);

        $kelas = KelasKuliah::query()
            ->where('id', $validated['kelas_kuliah_id'])
            ->where('dosen_id', $dosen?->id)
            ->firstOrFail();

        $filePath = $request->hasFile('file_tugas')
            ? $request->file('file_tugas')->store('tugas/file', 'public')
            : null;

        $tugas = TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $dosen->id,
            'pertemuan' => $validated['pertemuan'] ?? null,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_tugas' => $filePath,
            'deadline' => $validated['deadline'] ?? null,
            'is_published' => true,
        ]);

        SystemNotifier::notifyClassParticipants(
            $kelas,
            'Tugas Baru Tersedia',
            'Dosen menambahkan tugas baru "' . $tugas->judul . '" pada kelas ' . $kelas->nama_kelas . '.',
            'warning',
            null,
            [
                'kelas_kuliah_id' => $kelas->id,
                'tugas_kuliah_id' => $tugas->id,
                'source' => 'api',
            ]
        );

        return $this->success([
            'item' => [
                'id' => $tugas->id,
                'judul' => $tugas->judul,
                'kelas_kuliah_id' => $tugas->kelas_kuliah_id,
            ],
        ], 'Tugas berhasil dibuat.', 201);
    }

    public function taskSubmissions(Request $request, TugasKuliah $tugas): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $keyword = $request->string('search')->value();
        $tugas->load([
            'kelasKuliah.mataKuliah',
            'pengumpulanTugas' => fn ($query) => $query->with('mahasiswa')
                ->when($keyword, fn ($subQuery, $term) => $subQuery->whereHas('mahasiswa', fn ($mhsQuery) => $mhsQuery
                    ->where('nama', 'like', '%' . $term . '%')
                    ->orWhere('nim', 'like', '%' . $term . '%'))),
        ]);

        abort_unless($dosen && (int) $tugas->dosen_id === (int) $dosen->id, 403);

        return $this->success([
            'task' => [
                'id' => $tugas->id,
                'judul' => $tugas->judul,
                'kelas' => $tugas->kelasKuliah?->nama_kelas,
                'mata_kuliah' => $tugas->kelasKuliah?->mataKuliah?->nama_mk,
                'deadline' => $tugas->deadline?->toIso8601String(),
            ],
            'items' => $tugas->pengumpulanTugas->map(fn ($pengumpulan) => (new DosenTaskSubmissionResource($pengumpulan))->resolve()),
        ]);
    }

    public function gradeTaskSubmission(Request $request, TugasKuliah $tugas, PengumpulanTugas $pengumpulan): JsonResponse
    {
        $dosen = $request->user()->dosen;

        abort_unless($dosen && (int) $tugas->dosen_id === (int) $dosen->id, 403);
        abort_unless((int) $pengumpulan->tugas_kuliah_id === (int) $tugas->id, 404);

        $validated = $request->validate([
            'nilai' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
        ]);

        $pengumpulan->update([
            'nilai' => $validated['nilai'] ?? null,
            'feedback' => $validated['feedback'] ?? null,
        ]);

        $pengumpulan->loadMissing('mahasiswa', 'tugasKuliah.kelasKuliah');

        if ($pengumpulan->mahasiswa) {
            SystemNotifier::notifyMahasiswa(
                $pengumpulan->mahasiswa,
                'Tugas Sudah Dinilai',
                'Tugas "' . $tugas->judul . '" sudah diberi nilai atau feedback oleh dosen.',
                'success',
                null,
                [
                    'tugas_kuliah_id' => $tugas->id,
                    'pengumpulan_tugas_id' => $pengumpulan->id,
                    'source' => 'api',
                ]
            );
        }

        return $this->success([
            'item' => [
                'id' => $pengumpulan->id,
                'nilai' => $pengumpulan->nilai,
                'feedback' => $pengumpulan->feedback,
            ],
        ], 'Nilai pengumpulan berhasil disimpan.');
    }

    public function attendanceSessions(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $kelasKuliahId = $request->integer('kelas_kuliah_id');
        $status = $request->string('status')->value();

        $paginator = PresensiPertemuan::with(['kelasKuliah.mataKuliah', 'presensiMahasiswas'])
            ->whereHas('kelasKuliah', fn ($query) => $query->where('dosen_id', $dosen?->id))
            ->when($kelasKuliahId, fn ($query) => $query->where('kelas_kuliah_id', $kelasKuliahId))
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->latest('tanggal')
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($pertemuan) => (new DosenAttendanceSessionResource($pertemuan))->resolve(), $request);
    }

    public function openAttendanceSession(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $validated = $request->validate([
            'kelas_kuliah_id' => ['required', 'exists:kelas_kuliahs,id'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'topik' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        $kelas = KelasKuliah::query()
            ->where('id', $validated['kelas_kuliah_id'])
            ->where('dosen_id', $dosen?->id)
            ->firstOrFail();

        $session = PresensiPertemuan::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'pertemuan' => $validated['pertemuan'],
            ],
            [
                'tanggal' => $validated['tanggal'],
                'topik' => $validated['topik'],
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'dibuka',
            ]
        );

        SystemNotifier::notifyClassParticipants(
            $kelas,
            'Presensi Dibuka',
            'Presensi pertemuan ' . $session->pertemuan . ' untuk kelas ' . $kelas->nama_kelas . ' sudah dibuka oleh dosen.',
            'info',
            null,
            [
                'kelas_kuliah_id' => $kelas->id,
                'presensi_pertemuan_id' => $session->id,
                'source' => 'api',
            ]
        );

        return $this->success([
            'item' => [
                'id' => $session->id,
                'kelas_kuliah_id' => $session->kelas_kuliah_id,
                'pertemuan' => $session->pertemuan,
                'status' => $session->status,
            ],
        ], 'Sesi presensi berhasil dibuka.');
    }

    public function grades(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $kelasKuliahId = $request->integer('kelas_kuliah_id');
        $keyword = $request->string('search')->value();

        $paginator = KrsDetail::with(['krs.mahasiswa', 'kelasKuliah.mataKuliah', 'nilai'])
            ->whereHas('kelasKuliah', fn ($query) => $query->where('dosen_id', $dosen?->id))
            ->whereHas('krs', fn ($query) => $query->where('status', 'disetujui'))
            ->when($kelasKuliahId, fn ($query) => $query->where('kelas_kuliah_id', $kelasKuliahId))
            ->when($keyword, fn ($query, $term) => $query->whereHas('krs.mahasiswa', fn ($subQuery) => $subQuery
                ->where('nama', 'like', '%' . $term . '%')
                ->orWhere('nim', 'like', '%' . $term . '%')))
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        $response = $this->paginated($paginator, fn ($detail) => (new DosenGradeResource($detail))->resolve(), $request);

        $data = $response->getData(true);
        $data['data']['summary'] = [
            'grade_input_open' => AcademicWorkflow::gradeInputWindowOpen(),
            'grade_input_message' => AcademicWorkflow::gradeInputMessage(),
        ];

        return response()->json($data, $response->status());
    }

    public function storeGrades(Request $request): JsonResponse
    {
        $dosen = $request->user()->dosen;

        $validated = $request->validate([
            'nilai' => ['required', 'array'],
            'nilai.*.krs_detail_id' => ['required', 'exists:krs_details,id'],
            'nilai.*.nilai_tugas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uts' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uas' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        if (! AcademicWorkflow::gradeInputWindowOpen()) {
            throw ValidationException::withMessages([
                'nilai' => AcademicWorkflow::gradeInputMessage(),
            ]);
        }

        $updated = 0;

        foreach ($validated['nilai'] as $row) {
            $detail = KrsDetail::with(['kelasKuliah', 'krs.mahasiswa'])
                ->where('id', $row['krs_detail_id'])
                ->whereHas('kelasKuliah', fn ($query) => $query->where('dosen_id', $dosen?->id))
                ->first();

            if (! $detail) {
                continue;
            }

            $nilaiTugas = $row['nilai_tugas'] ?? 0;
            $nilaiUts = $row['nilai_uts'] ?? 0;
            $nilaiUas = $row['nilai_uas'] ?? 0;
            $nilaiAkhir = round(($nilaiTugas * 0.30) + ($nilaiUts * 0.30) + ($nilaiUas * 0.40), 2);
            $nilaiHuruf = $this->convertGrade($nilaiAkhir);

            Nilai::updateOrCreate(
                ['krs_detail_id' => $detail->id],
                [
                    'nilai_tugas' => $nilaiTugas,
                    'nilai_uts' => $nilaiUts,
                    'nilai_uas' => $nilaiUas,
                    'nilai_akhir' => $nilaiAkhir,
                    'nilai_huruf' => $nilaiHuruf,
                ]
            );

            if ($detail->krs?->mahasiswa) {
                SystemNotifier::notifyMahasiswa(
                    $detail->krs->mahasiswa,
                    'Nilai Diperbarui',
                    'Nilai untuk mata kuliah ' . $detail->kelasKuliah?->mataKuliah?->nama_mk . ' pada kelas ' . $detail->kelasKuliah?->nama_kelas . ' sudah diperbarui.',
                    'success',
                    null,
                    [
                        'kelas_kuliah_id' => $detail->kelas_kuliah_id,
                        'krs_detail_id' => $detail->id,
                        'source' => 'api',
                    ]
                );
            }

            $updated++;
        }

        return $this->success([
            'updated' => $updated,
        ], 'Nilai berhasil disimpan.');
    }

    private function convertGrade(float $nilai): string
    {
        return match (true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'A-',
            $nilai >= 75 => 'B+',
            $nilai >= 70 => 'B',
            $nilai >= 65 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 55 => 'C',
            $nilai >= 45 => 'D',
            default => 'E',
        };
    }
}
