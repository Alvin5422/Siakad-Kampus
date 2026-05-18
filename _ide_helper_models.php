<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $program_studi_id
 * @property string $nidn
 * @property string $nama
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ProgramStudi|null $programStudi
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereNidn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereProgramStudiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dosen whereUserId($value)
 */
	class Dosen extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $tahun_akademik_id
 * @property int $program_studi_id
 * @property int $mata_kuliah_id
 * @property int $dosen_id
 * @property string $nama_kelas
 * @property string $mode_pertemuan
 * @property string|null $platform_online
 * @property string|null $link_online
 * @property string|null $catatan_online
 * @property string $hari
 * @property string $jam_mulai
 * @property string $jam_selesai
 * @property string|null $ruangan
 * @property int $kuota
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KrsDetail> $details
 * @property-read int|null $details_count
 * @property-read \App\Models\Dosen $dosen
 * @property-read \App\Models\MataKuliah $mataKuliah
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MateriKuliah> $materiKuliahs
 * @property-read int|null $materi_kuliahs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PresensiPertemuan> $presensiPertemuans
 * @property-read int|null $presensi_pertemuans_count
 * @property-read \App\Models\ProgramStudi $programStudi
 * @property-read \App\Models\TahunAkademik $tahunAkademik
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TugasKuliah> $tugasKuliahs
 * @property-read int|null $tugas_kuliahs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereCatatanOnline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereDosenId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereKuota($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereLinkOnline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereMataKuliahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereModePertemuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereNamaKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah wherePlatformOnline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereProgramStudiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereTahunAkademikId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KelasKuliah whereUpdatedAt($value)
 */
	class KelasKuliah extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $mahasiswa_id
 * @property int $tahun_akademik_id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KrsDetail> $details
 * @property-read int|null $details_count
 * @property-read \App\Models\Mahasiswa $mahasiswa
 * @property-read \App\Models\TahunAkademik $tahunAkademik
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs whereMahasiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs whereTahunAkademikId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Krs whereUpdatedAt($value)
 */
	class Krs extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $krs_id
 * @property int $kelas_kuliah_id
 * @property int $sks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\KelasKuliah $kelasKuliah
 * @property-read \App\Models\Krs $krs
 * @property-read \App\Models\Nilai|null $nilai
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail whereKelasKuliahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail whereKrsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail whereSks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KrsDetail whereUpdatedAt($value)
 */
	class KrsDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $program_studi_id
 * @property string $nim
 * @property string $nama
 * @property string $angkatan
 * @property string $status
 * @property string $jenis_mahasiswa
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PengumpulanTugas> $pengumpulanTugas
 * @property-read int|null $pengumpulan_tugas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PresensiMahasiswa> $presensiMahasiswas
 * @property-read int|null $presensi_mahasiswas_count
 * @property-read \App\Models\ProgramStudi $programStudi
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereAngkatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereJenisMahasiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereNim($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereProgramStudiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mahasiswa whereUserId($value)
 */
	class Mahasiswa extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $program_studi_id
 * @property string $kode_mk
 * @property string $nama_mk
 * @property int $sks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ProgramStudi $programStudi
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereKodeMk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereNamaMk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereProgramStudiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereSks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MataKuliah whereUpdatedAt($value)
 */
	class MataKuliah extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $kelas_kuliah_id
 * @property int $dosen_id
 * @property string $judul
 * @property string|null $deskripsi
 * @property string|null $file_materi
 * @property string|null $video_materi
 * @property string|null $link_video
 * @property string|null $link_referensi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Dosen $dosen
 * @property-read \App\Models\KelasKuliah $kelasKuliah
 * @property-read \Illuminate\Database\Eloquent\Collection<int, MateriKuliah> $materiKuliahs
 * @property-read int|null $materi_kuliahs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereDosenId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereFileMateri($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereKelasKuliahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereLinkReferensi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereLinkVideo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MateriKuliah whereVideoMateri($value)
 */
	class MateriKuliah extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $krs_detail_id
 * @property numeric|null $nilai_tugas
 * @property numeric|null $nilai_uts
 * @property numeric|null $nilai_uas
 * @property numeric|null $nilai_akhir
 * @property string|null $nilai_huruf
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\KrsDetail $krsDetail
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereKrsDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereNilaiAkhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereNilaiHuruf($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereNilaiTugas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereNilaiUas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereNilaiUts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Nilai whereUpdatedAt($value)
 */
	class Nilai extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $tugas_kuliah_id
 * @property int $mahasiswa_id
 * @property string|null $catatan
 * @property string|null $file_path
 * @property string|null $link_url
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property numeric|null $nilai
 * @property string|null $feedback
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Mahasiswa $mahasiswa
 * @property-read \App\Models\TugasKuliah $tugasKuliah
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereFeedback($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereLinkUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereMahasiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereNilai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereSubmittedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereTugasKuliahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengumpulanTugas whereUpdatedAt($value)
 */
	class PengumpulanTugas extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $presensi_pertemuan_id
 * @property int $mahasiswa_id
 * @property string $status
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $waktu_presensi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Mahasiswa $mahasiswa
 * @property-read \App\Models\PresensiPertemuan $pertemuan
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereMahasiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa wherePresensiPertemuanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiMahasiswa whereWaktuPresensi($value)
 */
	class PresensiMahasiswa extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $kelas_kuliah_id
 * @property int $pertemuan
 * @property \Illuminate\Support\Carbon $tanggal
 * @property string|null $topik
 * @property string|null $catatan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\KelasKuliah $kelasKuliah
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PresensiMahasiswa> $presensiMahasiswas
 * @property-read int|null $presensi_mahasiswas_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereKelasKuliahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan wherePertemuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereTopik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PresensiPertemuan whereUpdatedAt($value)
 */
	class PresensiPertemuan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $kode_prodi
 * @property string $nama_prodi
 * @property string $jenjang
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereJenjang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereKodeProdi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereNamaProdi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgramStudi whereUpdatedAt($value)
 */
	class ProgramStudi extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string $semester
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik whereSemester($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TahunAkademik whereUpdatedAt($value)
 */
	class TahunAkademik extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $kelas_kuliah_id
 * @property int|null $dosen_id
 * @property int|null $pertemuan
 * @property string $judul
 * @property string|null $deskripsi
 * @property string|null $file_tugas
 * @property \Illuminate\Support\Carbon|null $deadline
 * @property int $is_published
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Dosen|null $dosen
 * @property-read \App\Models\KelasKuliah $kelasKuliah
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PengumpulanTugas> $pengumpulanTugas
 * @property-read int|null $pengumpulan_tugas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, TugasKuliah> $tugasKuliahs
 * @property-read int|null $tugas_kuliahs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereDosenId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereFileTugas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereIsPublished($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereKelasKuliahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah wherePertemuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TugasKuliah whereUpdatedAt($value)
 */
	class TugasKuliah extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property int $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Dosen|null $dosen
 * @property-read \App\Models\Mahasiswa|null $mahasiswa
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 */
	class User extends \Eloquent {}
}

