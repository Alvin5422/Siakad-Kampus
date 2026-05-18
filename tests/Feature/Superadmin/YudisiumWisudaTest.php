<?php

namespace Tests\Feature\Superadmin;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use App\Models\WisudaPeriod;
use App\Models\YudisiumRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class YudisiumWisudaTest extends TestCase
{
    use RefreshDatabase;

    protected User $superadmin;

    protected ProgramStudi $programStudi;

    protected TahunAkademik $tahunAkademik;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->superadmin = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $this->superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $this->programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $this->tahunAkademik = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'genap',
            'is_active' => true,
        ]);
    }

    public function test_superadmin_can_open_yudisium_page(): void
    {
        $mahasiswa = $this->createMahasiswa('1001');
        $this->giveGraduateGrades($mahasiswa);

        $response = $this
            ->actingAs($this->superadmin)
            ->get(route('superadmin.yudisium.index'));

        $response->assertOk();
        $response->assertSeeText('Yudisium & Wisuda Mahasiswa');
        $response->assertSeeText($mahasiswa->nama);
    }

    public function test_eligible_mahasiswa_can_be_marked_as_yudisium(): void
    {
        $mahasiswa = $this->createMahasiswa('1002');
        $this->giveGraduateGrades($mahasiswa);

        $response = $this
            ->actingAs($this->superadmin)
            ->patch(route('superadmin.yudisium.update', $mahasiswa), [
                'status' => 'yudisium',
                'notes' => 'Lolos sidang akhir.',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('yudisium_records', [
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'yudisium',
            'approved_by' => $this->superadmin->id,
        ]);
    }

    public function test_ineligible_mahasiswa_cannot_be_marked_as_yudisium(): void
    {
        $mahasiswa = $this->createMahasiswa('1003');

        $response = $this
            ->actingAs($this->superadmin)
            ->from(route('superadmin.yudisium.index'))
            ->patch(route('superadmin.yudisium.update', $mahasiswa), [
                'status' => 'yudisium',
                'notes' => 'Belum memenuhi syarat.',
            ]);

        $response->assertRedirect(route('superadmin.yudisium.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('yudisium_records', [
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'yudisium',
        ]);
    }

    public function test_eligible_mahasiswa_can_be_marked_as_wisuda_and_status_becomes_lulus(): void
    {
        $mahasiswa = $this->createMahasiswa('1004');
        $this->giveGraduateGrades($mahasiswa);

        $response = $this
            ->actingAs($this->superadmin)
            ->patch(route('superadmin.yudisium.update', $mahasiswa), [
                'status' => 'wisuda',
                'notes' => 'Siap masuk daftar wisuda.',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('yudisium_records', [
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'wisuda',
        ]);

        $this->assertDatabaseHas('mahasiswas', [
            'id' => $mahasiswa->id,
            'status' => 'lulus',
        ]);
    }

    public function test_superadmin_can_create_wisuda_period(): void
    {
        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.yudisium.periods.store'), [
                'nama' => 'Wisuda Gelombang I 2026',
                'tahun_akademik_id' => $this->tahunAkademik->id,
                'tanggal_wisuda' => '2026-12-20',
                'lokasi' => 'Auditorium Kampus',
                'status' => 'aktif',
                'kuota' => 300,
                'notes' => 'Periode wisuda utama.',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('wisuda_periods', [
            'nama' => 'Wisuda Gelombang I 2026',
            'status' => 'aktif',
        ]);
    }

    public function test_superadmin_can_assign_wisuda_participant_to_period(): void
    {
        $mahasiswa = $this->createMahasiswa('1005');
        $this->giveGraduateGrades($mahasiswa);

        $this->actingAs($this->superadmin)->patch(route('superadmin.yudisium.update', $mahasiswa), [
            'status' => 'wisuda',
            'notes' => 'Lulus dan menunggu periode.',
        ]);

        $period = WisudaPeriod::create([
            'tahun_akademik_id' => $this->tahunAkademik->id,
            'nama' => 'Wisuda Gelombang II 2026',
            'tanggal_wisuda' => '2026-12-28',
            'status' => 'aktif',
        ]);

        $record = YudisiumRecord::query()->where('mahasiswa_id', $mahasiswa->id)->firstOrFail();

        $response = $this
            ->actingAs($this->superadmin)
            ->patch(route('superadmin.yudisium.records.assign-period', $record), [
                'wisuda_period_id' => $period->id,
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('yudisium_records', [
            'id' => $record->id,
            'wisuda_period_id' => $period->id,
        ]);
    }

    public function test_superadmin_can_print_wisuda_recap_pdf(): void
    {
        $mahasiswa = $this->createMahasiswa('1006');
        $this->giveGraduateGrades($mahasiswa);

        $period = WisudaPeriod::create([
            'tahun_akademik_id' => $this->tahunAkademik->id,
            'nama' => 'Wisuda Gelombang III 2026',
            'tanggal_wisuda' => '2026-12-30',
            'status' => 'aktif',
        ]);

        $record = YudisiumRecord::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $this->tahunAkademik->id,
            'wisuda_period_id' => $period->id,
            'status' => 'wisuda',
            'approved_by' => $this->superadmin->id,
            'yudisium_at' => now(),
            'wisuda_at' => now(),
            'eligibility_snapshot' => [
                'minimum_sks' => 144,
                'minimum_ipk' => 2.00,
                'total_sks' => 144,
                'ipk' => 4.00,
            ],
        ]);

        $response = $this
            ->actingAs($this->superadmin)
            ->get(route('superadmin.yudisium.print', [
                'wisuda_period_id' => $period->id,
            ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    private function createMahasiswa(string $suffix): Mahasiswa
    {
        $user = User::factory()->create([
            'email' => "mahasiswa{$suffix}@example.com",
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        return Mahasiswa::create([
            'user_id' => $user->id,
            'program_studi_id' => $this->programStudi->id,
            'nim' => '2026' . $suffix,
            'nama' => 'Mahasiswa ' . $suffix,
            'angkatan' => '2022',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);
    }

    private function createDosen(string $suffix): Dosen
    {
        $user = User::factory()->create([
            'email' => "dosen{$suffix}@example.com",
        ]);
        $user->assignRole(Role::findOrCreate('dosen', 'web'));

        return Dosen::create([
            'user_id' => $user->id,
            'program_studi_id' => $this->programStudi->id,
            'nidn' => '09123' . str_pad($suffix, 5, '0', STR_PAD_LEFT),
            'nama' => 'Dosen ' . $suffix,
        ]);
    }

    private function createMataKuliah(string $suffix, int $sks = 3): MataKuliah
    {
        return MataKuliah::create([
            'program_studi_id' => $this->programStudi->id,
            'kode_mk' => 'MK' . $suffix,
            'nama_mk' => 'Mata Kuliah ' . $suffix,
            'sks' => $sks,
        ]);
    }

    private function createKelasKuliah(string $suffix, int $sks = 3): KelasKuliah
    {
        $dosen = $this->createDosen($suffix);
        $mataKuliah = $this->createMataKuliah($suffix, $sks);

        return KelasKuliah::create([
            'tahun_akademik_id' => $this->tahunAkademik->id,
            'program_studi_id' => $this->programStudi->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'Kelas ' . $suffix,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:40',
            'ruangan' => 'R.1',
            'kuota' => 40,
            'is_active' => true,
            'mode_pertemuan' => 'offline',
        ]);
    }

    private function giveGraduateGrades(Mahasiswa $mahasiswa): void
    {
        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $this->tahunAkademik->id,
            'status' => 'disetujui',
        ]);

        for ($i = 1; $i <= 48; $i++) {
            $suffix = str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $kelas = $this->createKelasKuliah($suffix);

            $detail = KrsDetail::create([
                'krs_id' => $krs->id,
                'kelas_kuliah_id' => $kelas->id,
                'sks' => 3,
            ]);

            Nilai::create([
                'krs_detail_id' => $detail->id,
                'nilai_tugas' => 85,
                'nilai_uts' => 85,
                'nilai_uas' => 85,
                'nilai_akhir' => 85,
                'nilai_huruf' => 'A',
            ]);
        }
    }
}
