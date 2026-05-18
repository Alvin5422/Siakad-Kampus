<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Support\AcademicWorkflow;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class KrsController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $status = (string) $request->input('status', 'semua');

        $query = Krs::query()
            ->with([
                'mahasiswa.programStudi',
                'tahunAkademik',
                'reviewer',
            ])
            ->latest('created_at');

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $krsList = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'semua' => DB::table('krs')->count('id'),
            'diajukan' => DB::table('krs')->where('status', 'diajukan')->count('id'),
            'disetujui' => DB::table('krs')->where('status', 'disetujui')->count('id'),
            'ditolak' => DB::table('krs')->where('status', 'ditolak')->count('id'),
        ];

        return view('baak.krs.index', compact(
            'krsList',
            'tahunAktif',
            'status',
            'statusCounts'
        ));
    }

    public function show(Krs $krs)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $krs->load([
            'mahasiswa.programStudi',
            'tahunAkademik',
            'details.kelasKuliah.mataKuliah',
        ]);

        return view('baak.krs.show', compact(
            'krs',
            'tahunAktif'
        ));
    }

    public function updateStatus(Request $request, Krs $krs)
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
                'status' => 'Hanya KRS berstatus diajukan yang dapat diproses dari panel BAAK.',
            ]);
        }

        $krs->update([
            'status' => $validated['status'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'approval_note' => $validated['approval_note'] ?? null,
        ]);

        if ($krs->mahasiswa?->user_id) {
            SystemNotifier::notifyUser(
                $krs->mahasiswa->user_id,
                'Status KRS Diperbarui',
                'KRS Anda untuk ' . ($krs->tahunAkademik->nama ?? 'tahun akademik aktif') . ' telah ' . $validated['status'] . ' oleh BAAK.',
                $validated['status'] === 'disetujui' ? 'success' : 'warning',
                route('mahasiswa.krs.index'),
                ['krs_id' => $krs->id]
            );
        }

        return redirect()
            ->route('baak.krs.index')
            ->with('success', 'Status KRS berhasil diperbarui.');
    }
}
