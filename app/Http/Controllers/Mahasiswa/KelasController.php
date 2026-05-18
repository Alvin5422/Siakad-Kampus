<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Krs;
use App\Models\TahunAkademik;
use App\Models\KelasKuliah;
use App\Models\StaffProfile;
use App\Models\TugasKuliah;
use App\Models\PengumpulanTugas;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use App\Models\PresensiPertemuan;
use App\Models\PresensiMahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KelasController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        $tahunAktif = TahunAkademik::where('is_active', true)->first();
        $contactCards = $this->buildContactCards($mahasiswa);

        $krsAktif = null;
        $kelas = collect();

        if ($mahasiswa && $tahunAktif) {
            $krsAktif = Krs::with([
                'details.kelasKuliah.mataKuliah',
                'details.kelasKuliah.dosen',
                'tahunAkademik',
            ])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('tahun_akademik_id', $tahunAktif->id)
            ->where('status', 'disetujui')
            ->first();

            if ($krsAktif) {
                $kelas = $krsAktif->details
                    ->filter(fn ($detail) => $detail->kelasKuliah)
                    ->values();
            }
        }

        return view('mahasiswa.kelas.index', compact(
            'mahasiswa',
            'tahunAktif',
            'krsAktif',
            'kelas',
            'contactCards'
        ));
    }

    public function isiPresensi(KelasKuliah $kelas, PresensiPertemuan $pertemuan)
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        abort_unless($this->cekAksesKelas($mahasiswa, $kelas), 403);

        abort_unless($pertemuan->kelas_kuliah_id === $kelas->id, 404);

        if ($pertemuan->status !== 'dibuka') {
            return back()->with('error', 'Presensi sudah ditutup.');
        }

        $presensi = PresensiMahasiswa::updateOrCreate(
            [
                'presensi_pertemuan_id' => $pertemuan->id,
                'mahasiswa_id' => $mahasiswa->id,
            ],
            [
                'status' => 'hadir',
                'keterangan' => 'Presensi mandiri mahasiswa.',
                'waktu_presensi' => now(),
            ]
        );

        SystemNotifier::notifyClassLecturer(
            $kelas,
            'Mahasiswa Mengisi Presensi',
            $mahasiswa->nama . ' baru saja mengisi presensi pertemuan ' . $pertemuan->pertemuan . ' pada kelas ' . $kelas->nama_kelas . '.',
            'info',
            route('dosen.kelas.presensi', $kelas),
            [
                'kelas_kuliah_id' => $kelas->id,
                'presensi_pertemuan_id' => $pertemuan->id,
                'presensi_mahasiswa_id' => $presensi->id,
                'mahasiswa_id' => $mahasiswa->id,
            ]
        );

        return back()->with('success', 'Presensi berhasil disimpan.');
    }

    public function materi(\App\Models\KelasKuliah $kelas)
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        abort_unless($mahasiswa, 403);

        $isPeserta = \App\Models\KrsDetail::where('kelas_kuliah_id', $kelas->id)
            ->whereHas('krs', function ($q) use ($mahasiswa) {
                $q->where('mahasiswa_id', $mahasiswa->id)
                ->where('status', 'disetujui');
            })
            ->exists();

        abort_unless($isPeserta, 403);

        $kelas->load([
            'mataKuliah',
            'programStudi',
            'materiKuliahs.dosen',
        ]);

        return view('mahasiswa.kelas.materi', compact('kelas', 'mahasiswa'));
    }

    public function tugas(KelasKuliah $kelas)
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        $isKelasMahasiswa = $this->cekAksesKelas($mahasiswa, $kelas);

        abort_unless($isKelasMahasiswa, 403);

        $kelas->load([
            'mataKuliah',
            'dosen',
            'tugasKuliahs' => fn ($q) => $q
                ->where('is_published', true)
                ->with(['pengumpulanTugas' => function ($q) use ($mahasiswa) {
                    $q->where('mahasiswa_id', $mahasiswa->id);
                }])
                ->orderBy('deadline')
                ->latest(),
        ]);

        return view('mahasiswa.kelas.tugas', compact(
            'mahasiswa',
            'kelas'
        ));
    }

    public function presensi(KelasKuliah $kelas)
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        abort_unless($this->cekAksesKelas($mahasiswa, $kelas), 403);

        $kelas->load([
            'mataKuliah',
            'dosen',
            'presensiPertemuans' => fn ($q) => $q
                ->with(['presensiMahasiswas' => function ($q) use ($mahasiswa) {
                    $q->where('mahasiswa_id', $mahasiswa->id);
                }])
                ->orderBy('pertemuan'),
        ]);

        return view('mahasiswa.kelas.presensi', compact(
            'mahasiswa',
            'kelas'
        ));
    }

    public function kumpulkanForm(KelasKuliah $kelas, TugasKuliah $tugas)
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        abort_unless($tugas->kelas_kuliah_id === $kelas->id, 404);
        abort_unless($this->cekAksesKelas($mahasiswa, $kelas), 403);

        $kelas->load(['mataKuliah', 'dosen']);

        $pengumpulan = PengumpulanTugas::where('tugas_kuliah_id', $tugas->id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->first();

        return view('mahasiswa.kelas.kumpulkan-tugas', compact(
            'mahasiswa',
            'kelas',
            'tugas',
            'pengumpulan'
        ));
    }

    public function kumpulkanStore(Request $request, KelasKuliah $kelas, TugasKuliah $tugas)
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        abort_unless($tugas->kelas_kuliah_id === $kelas->id, 404);
        abort_unless($this->cekAksesKelas($mahasiswa, $kelas), 403);

        if ($tugas->deadline && now()->greaterThan($tugas->deadline)) {
            return back()->with('error', 'Deadline tugas sudah lewat.');
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip,rar,jpg,jpeg,png', 'max:5120'],
        ]);

        if (
            blank($validated['catatan'] ?? null)
            && blank($validated['link_url'] ?? null)
            && ! $request->hasFile('file')
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'file' => 'Isi pengumpulan minimal berupa catatan, link, atau file.',
            ]);
        }

        $pengumpulanLama = PengumpulanTugas::where('tugas_kuliah_id', $tugas->id)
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
            route('dosen.kelas.tugas.pengumpulan', [$kelas, $tugas]),
            [
                'kelas_kuliah_id' => $kelas->id,
                'tugas_kuliah_id' => $tugas->id,
                'pengumpulan_tugas_id' => $pengumpulan->id,
                'mahasiswa_id' => $mahasiswa->id,
            ]
        );

        return redirect()
            ->route('mahasiswa.kelas.tugas', $kelas->id)
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    private function cekAksesKelas($mahasiswa, KelasKuliah $kelas): bool
    {
        if (!$mahasiswa) {
            return false;
        }

        return Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->whereHas('details', function ($q) use ($kelas) {
                $q->where('kelas_kuliah_id', $kelas->id);
            })
            ->exists();
    }

    private function buildContactCards($mahasiswa): array
    {
        $mahasiswa->loadMissing([
            'dosenWali.user',
            'programStudi.kaprodi.user',
        ]);

        $cards = [];

        if ($mahasiswa->dosenWali) {
            $cards[] = [
                'label' => 'Dosen Wali',
                'name' => $mahasiswa->dosenWali->nama_lengkap_dengan_gelar ?: $mahasiswa->dosenWali->nama,
                'title' => 'Pendamping akademik mahasiswa',
                'email' => $mahasiswa->dosenWali->user?->email,
                'phone' => $mahasiswa->dosenWali->user?->phone,
                'photo' => $mahasiswa->dosenWali->user?->profile_photo,
                'url' => route('directory.dosen.show', $mahasiswa->dosenWali),
                'badge' => 'Akademik',
                'note' => 'Untuk kebutuhan konsultasi akademik umum, dosen wali adalah kontak pertama yang paling tepat.',
            ];
        }

        if ($mahasiswa->programStudi?->kaprodi) {
            $cards[] = [
                'label' => 'Ketua Program Studi',
                'name' => $mahasiswa->programStudi->kaprodi->nama_lengkap_dengan_gelar ?: $mahasiswa->programStudi->kaprodi->nama,
                'title' => $mahasiswa->programStudi->nama_prodi,
                'email' => $mahasiswa->programStudi->kaprodi->user?->email,
                'phone' => $mahasiswa->programStudi->kaprodi->user?->phone,
                'photo' => $mahasiswa->programStudi->kaprodi->user?->profile_photo,
                'url' => route('directory.dosen.show', $mahasiswa->programStudi->kaprodi),
                'badge' => 'Prodi',
                'note' => 'Kaprodi membantu eskalasi persoalan prodi, mata kuliah, dan arah akademik yang lebih luas.',
            ];
        }

        $baak = StaffProfile::with('user')
            ->whereHas('user.roles', fn ($query) => $query->where('name', 'baak'))
            ->where('is_public_contact', true)
            ->orderByDesc('is_primary_contact')
            ->first();

        if ($baak) {
            $cards[] = [
                'label' => 'Kontak BAAK',
                'name' => $baak->display_name ?: $baak->user?->name ?: 'BAAK',
                'title' => $baak->jabatan ?: 'Administrasi Akademik',
                'email' => $baak->contact_email ?: $baak->user?->email,
                'phone' => $baak->contact_phone ?: $baak->user?->phone,
                'photo' => $baak->photo_path ?: $baak->user?->profile_photo,
                'url' => route('directory.staff.show', $baak),
                'badge' => 'Administrasi',
                'note' => 'Hubungi BAAK untuk masalah jadwal, status akademik, dan layanan administrasi kampus.',
            ];
        }

        $superadmin = StaffProfile::with('user')
            ->whereHas('user.roles', fn ($query) => $query->where('name', 'superadmin'))
            ->where('is_public_contact', true)
            ->orderByDesc('is_primary_contact')
            ->first();

        if ($superadmin) {
            $cards[] = [
                'label' => 'Kontak Superadmin',
                'name' => $superadmin->display_name ?: $superadmin->user?->name ?: 'Superadmin',
                'title' => $superadmin->jabatan ?: 'Administrator Sistem',
                'email' => $superadmin->contact_email ?: $superadmin->user?->email,
                'phone' => $superadmin->contact_phone ?: $superadmin->user?->phone,
                'photo' => $superadmin->photo_path ?: $superadmin->user?->profile_photo,
                'url' => route('directory.staff.show', $superadmin),
                'badge' => 'Sistem',
                'note' => 'Jika portal, akun, atau akses modul bermasalah, superadmin adalah titik kontak dukungan sistem.',
            ];
        }

        $campusLeaderName = AppSetting::value('campus_leader_name');
        if ($campusLeaderName) {
            $cards[] = [
                'label' => 'Pimpinan Kampus',
                'name' => $campusLeaderName,
                'title' => AppSetting::value('campus_leader_title') ?: 'Pimpinan Kampus',
                'email' => AppSetting::value('campus_leader_email'),
                'phone' => AppSetting::value('campus_leader_phone'),
                'photo' => null,
                'url' => route('directory.campus-leader.show'),
                'badge' => 'Kampus',
                'note' => 'Struktur pimpinan kampus ditampilkan agar mahasiswa mengetahui penanggung jawab institusi secara transparan.',
            ];
        }

        return $cards;
    }
}
