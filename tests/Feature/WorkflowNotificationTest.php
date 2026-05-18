<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PresensiPertemuan;
use App\Models\ProgramStudi;
use App\Models\SystemNotification;
use App\Models\TugasKuliah;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class WorkflowNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        AppSetting::ensureDefaults();
    }

    public function test_krs_submission_notifies_baak_approver(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);

        $baak = User::factory()->create(['email' => 'baak-approve@example.com']);
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        AppSetting::query()->where('key', 'krs_approval_role')->update(['value' => 'baak']);

        $response = $this->actingAs($mahasiswa->user)
            ->post(route('mahasiswa.krs.submit'), [
                'kelas_kuliah_ids' => [$kelasKuliah->id],
            ]);

        $response->assertRedirect(route('mahasiswa.krs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $baak->id,
            'title' => 'Pengajuan KRS Baru',
        ]);
    }

    public function test_krs_approval_notifies_mahasiswa(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $krs->details()->create([
            'kelas_kuliah_id' => $kelasKuliah->id,
            'sks' => $kelasKuliah->mataKuliah->sks,
        ]);

        $baak = User::factory()->create(['email' => 'baak-review@example.com']);
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        AppSetting::query()->where('key', 'krs_approval_role')->update(['value' => 'baak']);

        $response = $this->actingAs($baak)
            ->patch(route('baak.krs.update-status', $krs), [
                'status' => 'disetujui',
                'approval_note' => 'Lengkap.',
            ]);

        $response->assertRedirect(route('baak.krs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $mahasiswa->user_id,
            'title' => 'Status KRS Diperbarui',
        ]);

        $notification = SystemNotification::query()
            ->where('user_id', $mahasiswa->user_id)
            ->latest('id')
            ->first();

        $this->assertNotNull($notification);
        $this->assertStringContainsString('disetujui', $notification->message);
    }

    public function test_dosen_can_notify_students_when_creating_task(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);
        $this->enrollApprovedStudent($mahasiswa, $kelasKuliah, $tahunAkademik);

        $response = $this->actingAs($kelasKuliah->dosen->user)
            ->post(route('dosen.kelas.tugas.store', $kelasKuliah), [
                'judul' => 'Tugas Notifikasi',
                'deskripsi' => 'Kerjakan dengan baik.',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $mahasiswa->user_id,
            'title' => 'Tugas Baru Tersedia',
        ]);
    }

    public function test_student_submission_notifies_lecturer(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);
        $this->enrollApprovedStudent($mahasiswa, $kelasKuliah, $tahunAkademik);

        $tugas = TugasKuliah::create([
            'kelas_kuliah_id' => $kelasKuliah->id,
            'dosen_id' => $kelasKuliah->dosen_id,
            'judul' => 'Tugas Uji',
            'deskripsi' => 'Deskripsi tugas',
            'is_published' => true,
        ]);

        $response = $this->actingAs($mahasiswa->user)
            ->post(route('mahasiswa.kelas.tugas.kumpulkan.store', [$kelasKuliah, $tugas]), [
                'catatan' => 'Saya sudah mengumpulkan.',
            ]);

        $response->assertRedirect(route('mahasiswa.kelas.tugas', $kelasKuliah->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $kelasKuliah->dosen->user_id,
            'title' => 'Pengumpulan Tugas Baru',
        ]);
    }

    public function test_opening_attendance_notifies_students(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);
        $this->enrollApprovedStudent($mahasiswa, $kelasKuliah, $tahunAkademik);

        $response = $this->actingAs($kelasKuliah->dosen->user)
            ->post(route('dosen.kelas.presensi.store', $kelasKuliah), [
                'pertemuan' => 1,
                'tanggal' => now()->toDateString(),
                'topik' => 'Pertemuan 1',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $mahasiswa->user_id,
            'title' => 'Presensi Dibuka',
        ]);
    }

    public function test_student_attendance_notifies_lecturer(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);
        $this->enrollApprovedStudent($mahasiswa, $kelasKuliah, $tahunAkademik);

        $pertemuan = PresensiPertemuan::create([
            'kelas_kuliah_id' => $kelasKuliah->id,
            'pertemuan' => 1,
            'tanggal' => now()->toDateString(),
            'status' => 'dibuka',
        ]);

        $response = $this->actingAs($mahasiswa->user)
            ->post(route('mahasiswa.kelas.presensi.isi', [$kelasKuliah, $pertemuan]));

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $kelasKuliah->dosen->user_id,
            'title' => 'Mahasiswa Mengisi Presensi',
        ]);
    }

    public function test_grade_input_update_notifies_student(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);
        $detail = $this->enrollApprovedStudent($mahasiswa, $kelasKuliah, $tahunAkademik);

        AppSetting::query()->where('key', 'allow_grade_input')->update(['value' => '1']);

        $response = $this->actingAs($kelasKuliah->dosen->user)
            ->post(route('dosen.kelas.nilai.store', $kelasKuliah), [
                'nilai' => [
                    $detail->id => [
                        'nilai_tugas' => 80,
                        'nilai_uts' => 85,
                        'nilai_uas' => 90,
                    ],
                ],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $mahasiswa->user_id,
            'title' => 'Nilai Diperbarui',
        ]);
    }

    public function test_activating_term_notifies_roles(): void
    {
        $programStudi = $this->createProgramStudi();
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi);
        $kelasKuliah = $this->createKelasKuliah($programStudi, $tahunAkademik);
        $baak = User::factory()->create(['email' => 'baak-term@example.com']);
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        $superadmin = User::factory()->create(['email' => 'superadmin-term@example.com']);
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $newTerm = TahunAkademik::create([
            'nama' => '2026/2027 Genap',
            'semester' => 'genap',
            'tanggal_mulai' => now()->addMonth()->toDateString(),
            'tanggal_selesai' => now()->addMonths(5)->toDateString(),
            'is_active' => false,
        ]);

        $response = $this->actingAs($superadmin)
            ->patch(route('superadmin.tahun-akademik.activate', $newTerm));

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $mahasiswa->user_id,
            'title' => 'Periode Akademik Aktif Diperbarui',
        ]);

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $kelasKuliah->dosen->user_id,
            'title' => 'Periode Akademik Aktif Diperbarui',
        ]);

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $baak->id,
            'title' => 'Periode Akademik Aktif Diperbarui',
        ]);
    }

    private function createProgramStudi(): ProgramStudi
    {
        return ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);
    }

    private function createTahunAkademik(): TahunAkademik
    {
        return TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => now()->subDays(2)->toDateString(),
            'tanggal_selesai' => now()->addDays(30)->toDateString(),
            'is_active' => true,
        ]);
    }

    private function createMahasiswa(ProgramStudi $programStudi): Mahasiswa
    {
        $user = User::factory()->create(['email' => 'mahasiswa-notif@example.com']);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        return Mahasiswa::create([
            'user_id' => $user->id,
            'program_studi_id' => $programStudi->id,
            'nim' => '20260001',
            'nama' => 'Mahasiswa Notifikasi',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);
    }

    private function createKelasKuliah(ProgramStudi $programStudi, TahunAkademik $tahunAkademik): KelasKuliah
    {
        $dosenUser = User::factory()->create(['email' => 'dosen-notif@example.com']);
        $dosenUser->assignRole(Role::findOrCreate('dosen', 'web'));

        $dosen = Dosen::create([
            'user_id' => $dosenUser->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '0999000011',
            'nama' => 'Dosen Notifikasi',
        ]);

        $mataKuliah = MataKuliah::create([
            'program_studi_id' => $programStudi->id,
            'kode_mk' => 'MKNTF1',
            'nama_mk' => 'Analisis Sistem',
            'sks' => 3,
        ]);

        return KelasKuliah::create([
            'tahun_akademik_id' => $tahunAkademik->id,
            'program_studi_id' => $programStudi->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'A',
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-101',
            'kuota' => 40,
            'is_active' => true,
            'mode_pertemuan' => 'offline',
        ]);
    }

    private function enrollApprovedStudent(Mahasiswa $mahasiswa, KelasKuliah $kelasKuliah, TahunAkademik $tahunAkademik): KrsDetail
    {
        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'disetujui',
            'submitted_at' => now(),
        ]);

        return $krs->details()->create([
            'kelas_kuliah_id' => $kelasKuliah->id,
            'sks' => $kelasKuliah->mataKuliah->sks,
        ]);
    }
}
