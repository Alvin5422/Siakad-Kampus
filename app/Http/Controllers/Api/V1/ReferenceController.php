<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReferenceController extends Controller
{
    use ApiResponse;

    public function publicOverview(): JsonResponse
    {
        return $this->success([
            'campus_name' => config('app.name'),
            'api_version' => 'v1',
            'modules' => [
                'public',
                'auth',
                'mahasiswa',
                'dosen',
                'baak',
                'superadmin',
                'operator_informasi',
            ],
        ]);
    }

    public function programStudi(): JsonResponse
    {
        $programStudi = ProgramStudi::query()
            ->orderBy('jenjang')
            ->orderBy('nama_prodi')
            ->get(['id', 'kode_prodi', 'nama_prodi', 'jenjang', 'is_active']);

        return $this->success([
            'items' => $programStudi,
        ]);
    }

    public function activeTerm(): JsonResponse
    {
        $tahunAkademik = TahunAkademik::query()
            ->where('is_active', true)
            ->latest('id')
            ->first();

        return $this->success([
            'active_term' => $tahunAkademik ? [
                'id' => $tahunAkademik->id,
                'nama' => $tahunAkademik->nama,
                'semester' => $tahunAkademik->semester,
                'tanggal_mulai' => $tahunAkademik->tanggal_mulai,
                'tanggal_selesai' => $tahunAkademik->tanggal_selesai,
            ] : null,
        ]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->systemNotifications()
            ->limit(20)
            ->get()
            ->map(fn ($notification) => [
                'id' => $notification->id,
                'title' => $notification->title,
                'message' => $notification->message,
                'type' => $notification->type,
                'read_at' => $notification->read_at?->toIso8601String(),
                'created_at' => $notification->created_at?->toIso8601String(),
            ]);

        return $this->success([
            'items' => $notifications,
        ]);
    }
}
