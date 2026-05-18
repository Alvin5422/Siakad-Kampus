<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use App\Support\AcademicWorkflow;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KrsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = Krs::with([
            'mahasiswa.programStudi',
            'tahunAkademik',
            'details.kelasKuliah.mataKuliah',
            'details.kelasKuliah.dosen',
            'reviewer',
        ]);

        if ($search) {
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nim', 'like', '%' . $search . '%');
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $krsList = $query->latest()->paginate(10)->withQueryString();

        $mahasiswas = Mahasiswa::with('programStudi')
            ->orderBy('nama')
            ->get();

        $tahunAkademiks = TahunAkademik::orderByDesc('is_active')
            ->latest()
            ->get();

        $kelasKuliahs = KelasKuliah::with(['mataKuliah', 'dosen', 'tahunAkademik'])
            ->where('is_active', true)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $totalKrs = Krs::count();
        $krsDraft = Krs::where('status', 'draft')->count();
        $krsDiajukan = Krs::where('status', 'diajukan')->count();
        $krsDisetujui = Krs::where('status', 'disetujui')->count();
        $approvalRole = AcademicWorkflow::krsApprovalRole();

        return view('superadmin.krs.index', compact(
            'krsList',
            'mahasiswas',
            'tahunAkademiks',
            'kelasKuliahs',
            'totalKrs',
            'krsDraft',
            'krsDiajukan',
            'krsDisetujui',
            'approvalRole',
            'search',
            'status'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademiks,id',
            'kelas_kuliah_ids' => 'required|array|min:1',
            'kelas_kuliah_ids.*' => 'exists:kelas_kuliahs,id',
        ]);

        DB::transaction(function () use ($validated) {
            $mahasiswa = Mahasiswa::findOrFail($validated['mahasiswa_id']);
            $kelasKuliahIds = collect($validated['kelas_kuliah_ids'])
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($kelasKuliahIds->count() !== count($validated['kelas_kuliah_ids'])) {
                throw ValidationException::withMessages([
                    'kelas_kuliah_ids' => 'Daftar kelas tidak boleh duplikat.',
                ]);
            }

            $existingKrs = Krs::where('mahasiswa_id', $mahasiswa->id)
                ->where('tahun_akademik_id', $validated['tahun_akademik_id'])
                ->exists();

            if ($existingKrs) {
                throw ValidationException::withMessages([
                    'mahasiswa_id' => 'Mahasiswa sudah memiliki KRS pada tahun akademik ini.',
                ]);
            }

            $krs = Krs::create([
                'mahasiswa_id' => $validated['mahasiswa_id'],
                'tahun_akademik_id' => $validated['tahun_akademik_id'],
                'status' => 'draft',
            ]);

            $kelasKuliahs = KelasKuliah::with('mataKuliah')
                ->withCount('details')
                ->whereIn('id', $kelasKuliahIds)
                ->get();

            if ($kelasKuliahs->count() !== $kelasKuliahIds->count()) {
                throw ValidationException::withMessages([
                    'kelas_kuliah_ids' => 'Ada kelas kuliah yang tidak ditemukan.',
                ]);
            }

            foreach ($kelasKuliahs as $kelasKuliah) {
                if ((int) $kelasKuliah->tahun_akademik_id !== (int) $validated['tahun_akademik_id']) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => 'Semua kelas harus berada pada tahun akademik yang sama dengan KRS.',
                    ]);
                }

                if ((int) $kelasKuliah->program_studi_id !== (int) $mahasiswa->program_studi_id) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => 'Kelas yang dipilih harus sesuai dengan program studi mahasiswa.',
                    ]);
                }

                if (! $kelasKuliah->is_active) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => 'Hanya kelas aktif yang dapat dimasukkan ke KRS.',
                    ]);
                }

                if ($kelasKuliah->details_count >= $kelasKuliah->kuota) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => "Kuota kelas {$kelasKuliah->nama_kelas} sudah penuh.",
                    ]);
                }

                KrsDetail::create([
                    'krs_id' => $krs->id,
                    'kelas_kuliah_id' => $kelasKuliah->id,
                    'sks' => $kelasKuliah->mataKuliah->sks ?? 0,
                ]);
            }

            activityLog(
                'krs-add',
                'KRS dibuat',
                'KRS mahasiswa berhasil dibuat oleh ' . Auth::user()?->name,
                'success'
            );
        });

        return back()->with('success', 'KRS berhasil dibuat.');
    }

    public function updateStatus(Request $request, Krs $krs)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,diajukan,disetujui,ditolak',
            'approval_note' => 'nullable|string|max:1000',
        ]);

        $targetStatus = $validated['status'];
        $isApprovalAction = in_array($targetStatus, ['disetujui', 'ditolak'], true);

        if ($isApprovalAction && ! AcademicWorkflow::userCanApproveKrs()) {
            throw ValidationException::withMessages([
                'status' => 'Role Anda tidak diizinkan melakukan approval KRS sesuai pengaturan sistem saat ini.',
            ]);
        }

        if ($isApprovalAction && $krs->status !== 'diajukan') {
            throw ValidationException::withMessages([
                'status' => 'Hanya KRS berstatus diajukan yang dapat disetujui atau ditolak.',
            ]);
        }

        if ($krs->status === 'disetujui' && $targetStatus !== 'disetujui') {
            throw ValidationException::withMessages([
                'status' => 'KRS yang sudah disetujui tidak dapat diturunkan statusnya dari panel ini.',
            ]);
        }

        $krs->update([
            'status' => $targetStatus,
            'submitted_at' => $targetStatus === 'diajukan' ? ($krs->submitted_at ?: now()) : $krs->submitted_at,
            'reviewed_by' => $isApprovalAction ? Auth::id() : null,
            'reviewed_at' => $isApprovalAction ? now() : null,
            'approval_note' => $isApprovalAction ? ($validated['approval_note'] ?? null) : null,
        ]);

        if ($isApprovalAction && $krs->mahasiswa?->user_id) {
            SystemNotifier::notifyUser(
                $krs->mahasiswa->user_id,
                'Status KRS Diperbarui',
                'KRS Anda untuk ' . ($krs->tahunAkademik->nama ?? 'tahun akademik aktif') . ' telah ' . $targetStatus . '.',
                $targetStatus === 'disetujui' ? 'success' : 'warning',
                route('mahasiswa.krs.index'),
                ['krs_id' => $krs->id]
            );
        }

        activityLog(
            'krs-status',
            'Status KRS diperbarui',
            'Status KRS diubah menjadi ' . $targetStatus . ' oleh ' . Auth::user()?->name,
            'info'
        );

        return back()->with('success', 'Status KRS berhasil diperbarui.');
    }

    public function destroy(Krs $krs)
    {
        $nama = $krs->mahasiswa->nama ?? 'Mahasiswa';

        $krs->delete();

        activityLog(
            'krs-delete',
            'KRS dihapus',
            'KRS milik ' . $nama . ' dihapus oleh ' . Auth::user()?->name,
            'warning'
        );

        return back()->with('success', 'KRS berhasil dihapus.');
    }
}
