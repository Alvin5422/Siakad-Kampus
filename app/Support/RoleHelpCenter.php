<?php

namespace App\Support;

use App\Models\AppSetting;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RoleHelpCenter
{
    public function buildForCurrentUser(): ?array
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        $user->loadMissing([
            'roles',
            'mahasiswa.dosenWali.user',
            'mahasiswa.programStudi.kaprodi.user',
            'dosen.programStudi.kaprodi.user',
            'staffProfile',
        ]);

        $role = $user->primary_role;

        if (! $role) {
            return null;
        }

        $routeName = request()->route()?->getName() ?? 'dashboard';
        $context = $this->resolveContext($role, $routeName);

        return [
            'role' => $role,
            'role_label' => $this->roleLabel($role),
            'route_name' => $routeName,
            'context_key' => $context['key'],
            'context_label' => $context['label'],
            'title' => $context['title'],
            'description' => $context['description'],
            'quick_steps' => $context['quick_steps'],
            'ai_suggestions' => $context['ai_suggestions'],
            'role_summary' => $this->roleSummary($role),
            'guide_sections' => $this->guideSections($role),
            'menu_manuals' => $this->menuManuals($role),
            'login_help' => $this->loginHelp($role),
            'contacts' => $this->contacts($user, $role),
        ];
    }

    public function roleLabel(string $role): string
    {
        return match ($role) {
            'superadmin' => 'Superadmin',
            'baak' => 'BAAK',
            'dosen' => 'Dosen',
            'mahasiswa' => 'Mahasiswa',
            'operator_informasi' => 'Operator Informasi',
            default => Str::headline($role),
        };
    }

    public function guideSections(string $role): array
    {
        return match ($role) {
            'mahasiswa' => [
                [
                    'title' => 'Login, lupa password, dan masalah akun mahasiswa',
                    'steps' => [
                        'Login menggunakan email akun SIAKAD dan password aktif Anda.',
                        'Jika lupa password, gunakan tombol "Lupa Password" pada halaman login lalu masukkan email akun mahasiswa Anda.',
                        'Buka email reset password, klik link yang dikirim sistem, lalu buat password baru dan konfirmasi password.',
                        'Jika email reset tidak masuk, cek folder spam atau junk terlebih dahulu.',
                        'Jika tetap gagal login, akun nonaktif, atau email tidak dikenali, hubungi BAAK untuk verifikasi identitas lalu eskalasi ke superadmin bila masalahnya teknis.',
                    ],
                ],
                [
                    'title' => 'Mengambil KRS dengan benar',
                    'steps' => [
                        'Buka menu KRS Online dan pastikan periode KRS sedang dibuka.',
                        'Pilih kelas yang sesuai prodi dan perhatikan total SKS agar tidak melewati batas.',
                        'Simpan draft jika belum final, lalu ajukan jika pilihan kelas sudah yakin.',
                        'Pantau status KRS sampai disetujui oleh BAAK.',
                    ],
                ],
                [
                    'title' => 'Menggunakan ruang kelas',
                    'steps' => [
                        'Masuk ke menu Ruang Kelas setelah KRS Anda disetujui.',
                        'Buka materi untuk membaca file, video upload dosen, atau link video pembelajaran.',
                        'Buka tugas untuk membaca instruksi, deadline, lalu kumpulkan file atau link jawaban.',
                        'Isi presensi saat sesi dibuka dosen dan cek riwayat presensi Anda.',
                    ],
                ],
                [
                    'title' => 'Memantau hasil studi',
                    'steps' => [
                        'Buka KHS untuk melihat hasil per semester.',
                        'Buka transkrip untuk melihat total SKS lulus dan IPK.',
                        'Jika ada masalah akademik, hubungi dosen wali atau BAAK sesuai kebutuhan.',
                    ],
                ],
            ],
            'dosen' => [
                [
                    'title' => 'Login, lupa password, dan masalah akun dosen',
                    'steps' => [
                        'Login menggunakan email akun dosen dan password aktif.',
                        'Jika lupa password, gunakan fitur "Lupa Password" dari halaman login agar sistem mengirim link reset ke email dosen Anda.',
                        'Setelah reset, login ulang dan pastikan dashboard, kelas ajar, materi, tugas, dan nilai tampil normal.',
                        'Jika email reset tidak masuk, cek folder spam dan pastikan email akun dosen yang tercatat memang benar.',
                        'Jika akun berhasil login tetapi kelas tidak muncul atau role salah, hubungi BAAK dan superadmin untuk koreksi akun.',
                    ],
                ],
                [
                    'title' => 'Mengelola kelas ajar',
                    'steps' => [
                        'Masuk ke Ruang Kelas dan pilih kelas yang Anda ampu.',
                        'Tambahkan materi dengan judul dan deskripsi yang jelas agar mahasiswa mudah memahami isi perkuliahan.',
                        'Gunakan upload file untuk PDF/Word/PPT, upload video untuk video pembelajaran langsung, dan link video untuk YouTube atau sumber eksternal.',
                        'Gunakan link referensi untuk buku, jurnal, modul, atau artikel pendukung.',
                    ],
                ],
                [
                    'title' => 'Tugas, presensi, dan nilai',
                    'steps' => [
                        'Buat tugas dengan instruksi, deadline, dan detail yang jelas.',
                        'Buka sesi presensi lalu isi status mahasiswa sesuai kehadiran nyata.',
                        'Input nilai saat periode nilai dibuka, lalu cek kembali hasil akhirnya.',
                    ],
                ],
                [
                    'title' => 'Pendampingan mahasiswa',
                    'steps' => [
                        'Gunakan materi dan video untuk membuat mahasiswa bisa belajar langsung dari portal.',
                        'Pastikan file dan video yang diunggah dapat dibuka normal sebelum meninggalkan halaman.',
                    ],
                ],
            ],
            'baak' => [
                [
                    'title' => 'Login, lupa password, dan masalah akun BAAK',
                    'steps' => [
                        'Login menggunakan email akun BAAK resmi dan password aktif.',
                        'Jika lupa password, gunakan fitur "Lupa Password" lalu reset melalui email.',
                        'Sesudah reset, login ulang dan cek apakah dashboard, KRS, nilai, KHS, transkrip, dan laporan tetap bisa dibuka.',
                        'Jika email reset tidak diterima atau akun terlihat nonaktif/suspended, hubungi superadmin karena BAAK tidak boleh memperbaiki akun inti sendiri tanpa otorisasi.',
                        'Jika ada masalah data akademik yang terlihat seperti bug akun, catat detail kejadian dan kirimkan ke superadmin untuk investigasi.',
                    ],
                ],
                [
                    'title' => 'Memproses KRS',
                    'steps' => [
                        'Buka antrean KRS berstatus diajukan.',
                        'Periksa mahasiswa, kelas, prodi, tahun akademik, dan total SKS.',
                        'Setujui atau tolak dengan catatan yang jelas jika ada kendala.',
                    ],
                ],
                [
                    'title' => 'Memeriksa dokumen akademik',
                    'steps' => [
                        'Verifikasi nilai, KHS, dan transkrip sebelum dicetak atau dipakai layanan akademik.',
                        'Gunakan laporan untuk melihat rekap KRS, nilai, dan presensi.',
                    ],
                ],
                [
                    'title' => 'Kapan harus eskalasi',
                    'steps' => [
                        'Masalah data master dan sistem dibawa ke superadmin.',
                        'Masalah akademik program studi yang lebih luas dibawa ke kaprodi atau pimpinan terkait.',
                    ],
                ],
            ],
            'superadmin' => [
                [
                    'title' => 'Login, lupa password, dan masalah akun superadmin',
                    'steps' => [
                        'Login menggunakan email superadmin resmi yang terdaftar di sistem.',
                        'Jika lupa password, gunakan fitur "Lupa Password" agar link reset dikirim ke email superadmin yang valid.',
                        'Setelah reset, login ulang lalu cek akses ke dashboard, pengaturan, backup, user management, dan activity log.',
                        'Jika akun superadmin utama bermasalah, gunakan superadmin cadangan resmi agar operasional kampus tidak terhenti.',
                        'Jika reset password gagal karena email tidak masuk atau akun tidak dapat dipulihkan, gunakan SOP recovery dan verifikasi sistem email sebelum melakukan tindakan manual.',
                    ],
                ],
                [
                    'title' => 'Menyiapkan semester',
                    'steps' => [
                        'Pastikan hanya satu tahun akademik aktif.',
                        'Atur periode KRS, approval KRS, dan input nilai dari pengaturan sistem.',
                        'Verifikasi data master: prodi, mata kuliah, kelas, dosen, dan mahasiswa.',
                    ],
                ],
                [
                    'title' => 'Menjaga sistem tetap aman',
                    'steps' => [
                        'Pantau activity log, notifikasi, dan laporan eksekutif.',
                        'Lakukan backup logis dan backup SQL penuh secara berkala.',
                        'Gunakan restore hanya melalui prosedur recovery yang sudah ditetapkan.',
                    ],
                ],
                [
                    'title' => 'Mengelola kelulusan',
                    'steps' => [
                        'Gunakan modul yudisium untuk memverifikasi kandidat lulus.',
                        'Tempatkan peserta wisuda ke periode wisuda yang benar sebelum mencetak rekap lulusan.',
                    ],
                ],
            ],
            'operator_informasi' => [
                [
                    'title' => 'Mengelola homepage kampus',
                    'steps' => [
                        'Perbarui hero, deskripsi kampus, statistik, CTA, dan footer dari menu Kelola Beranda.',
                        'Cek hasil di halaman publik setelah menyimpan perubahan.',
                    ],
                ],
                [
                    'title' => 'Workflow konten yang benar',
                    'steps' => [
                        'Gunakan draft untuk menyiapkan konten, scheduled untuk jadwal tayang, dan published untuk konten siap tampil.',
                        'Isi slug, meta title, dan meta description agar halaman publik lebih rapi dan mudah dibagikan.',
                    ],
                ],
                [
                    'title' => 'Standar media',
                    'steps' => [
                        'Banner memakai rasio 16:9 minimal 1600x900.',
                        'Cover artikel memakai rasio 16:9 minimal 1200x675.',
                        'Galeri memakai rasio 4:3 minimal 1200x900.',
                    ],
                ],
            ],
            default => [],
        };
    }

    public function roleSummary(string $role): array
    {
        return match ($role) {
            'mahasiswa' => [
                'title' => 'Peran Utama Mahasiswa',
                'summary' => 'Mahasiswa memakai portal untuk menjalankan proses belajar harian: mengajukan KRS, masuk ke ruang kelas, membaca materi, menonton video pembelajaran, mengumpulkan tugas, mengisi presensi, dan memantau hasil studi.',
                'responsibilities' => [
                    'menjaga akun pribadi tetap aman dan aktif',
                    'mengajukan KRS pada periode yang dibuka',
                    'mengikuti kelas, tugas, dan presensi tepat waktu',
                    'memeriksa KHS dan transkrip secara berkala',
                ],
                'escalation' => 'Jika masalah menyangkut data akademik, hubungi BAAK. Jika masalah menyangkut keputusan akademik, hubungi dosen wali atau kaprodi. Jika akun atau sistem bermasalah, eskalasi ke superadmin melalui jalur resmi kampus.',
            ],
            'dosen' => [
                'title' => 'Peran Utama Dosen',
                'summary' => 'Dosen memakai portal untuk mengelola kelas ajar, mengunggah materi dan video pembelajaran, membagikan referensi, membuka tugas, mengelola presensi, dan memberi nilai.',
                'responsibilities' => [
                    'memastikan materi dan tugas kelas selalu mutakhir',
                    'mengelola presensi per sesi dengan akurat',
                    'mengisi nilai pada periode yang dibuka',
                    'menjaga kualitas informasi kelas agar mudah dipahami mahasiswa',
                ],
                'escalation' => 'Jika kelas, role, atau data akademik tidak sinkron, koordinasikan ke BAAK. Jika masalahnya teknis atau menyangkut akun serta hak akses, lanjutkan ke superadmin.',
            ],
            'baak' => [
                'title' => 'Peran Utama BAAK',
                'summary' => 'BAAK adalah operator akademik harian yang memproses KRS, memeriksa hasil akademik, membantu layanan mahasiswa dan dosen, serta menjaga arus kerja akademik tetap rapi.',
                'responsibilities' => [
                    'memeriksa dan memutuskan approval KRS',
                    'memantau laporan akademik operasional',
                    'membantu layanan KHS, transkrip, dan status akademik',
                    'menjadi penghubung pertama untuk masalah akademik harian',
                ],
                'escalation' => 'Masalah kebijakan akademik dibawa ke kaprodi atau pimpinan terkait. Masalah akun, role, backup, atau bug sistem dibawa ke superadmin.',
            ],
            'superadmin' => [
                'title' => 'Peran Utama Superadmin',
                'summary' => 'Superadmin menjaga fondasi sistem kampus: master data, akun, role, periode akademik, backup, audit, dan pengendalian modul inti agar seluruh role lain bisa bekerja normal.',
                'responsibilities' => [
                    'menyiapkan semester dan pengaturan operasional sistem',
                    'mengelola user, role, dan relasi profil akademik',
                    'menjaga backup, restore, dan audit trail',
                    'memantau dashboard operasional dan laporan eksekutif',
                ],
                'escalation' => 'Jika ada masalah besar, superadmin wajib membuat backup dulu sebelum koreksi besar. Tindakan yang berdampak luas harus terdokumentasi dan, bila perlu, dikoordinasikan dengan pimpinan kampus.',
            ],
            'operator_informasi' => [
                'title' => 'Peran Utama Operator Informasi',
                'summary' => 'Operator informasi mengelola wajah publik kampus: homepage, banner, artikel, pengumuman, dan galeri agar informasi kampus selalu akurat, segar, dan profesional.',
                'responsibilities' => [
                    'memperbarui konten publik kampus secara berkala',
                    'mengelola alur draft, jadwal tayang, dan publish',
                    'menjaga kualitas gambar, judul, deskripsi, dan SEO dasar',
                    'memastikan halaman publik kampus tetap rapi di desktop dan mobile',
                ],
                'escalation' => 'Jika masalah ada di isi konten, operator menyelesaikannya sendiri. Jika masalah ada di akses, upload, atau modul, koordinasikan ke superadmin.',
            ],
            default => [
                'title' => 'Peran Pengguna',
                'summary' => 'Gunakan portal sesuai hak akses role Anda dan ikuti alur operasional kampus.',
                'responsibilities' => [
                    'menggunakan akun pribadi',
                    'menjaga data tetap benar',
                    'menghubungi penanggung jawab yang tepat saat ada masalah',
                ],
                'escalation' => 'Hubungi admin sistem jika Anda tidak yakin masalah harus dibawa ke siapa.',
            ],
        };
    }

    public function menuManuals(string $role): array
    {
        return match ($role) {
            'mahasiswa' => [
                [
                    'menu' => 'Login dan Akun',
                    'purpose' => 'Memastikan mahasiswa dapat masuk ke sistem, memulihkan password, dan tahu alur bantuan saat akun bermasalah.',
                    'contains' => [
                        'email akun mahasiswa',
                        'password aktif',
                        'fitur lupa password',
                        'link reset password dari email',
                        'kontak BAAK dan superadmin',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Login',
                            'function' => 'Masuk ke portal mahasiswa dengan email dan password akun.',
                            'how_to_use' => 'Masukkan email akun mahasiswa dan password aktif, lalu klik login.',
                            'what_to_check' => 'Dashboard mahasiswa terbuka dan nama akun sesuai identitas Anda.',
                        ],
                        [
                            'name' => 'Lupa Password',
                            'function' => 'Meminta sistem mengirim link reset password ke email akun mahasiswa.',
                            'how_to_use' => 'Klik tombol lupa password di halaman login, lalu isi email akun Anda.',
                            'what_to_check' => 'Muncul pesan bahwa email reset telah dikirim dan email masuk ke inbox atau spam.',
                        ],
                        [
                            'name' => 'Reset Password',
                            'function' => 'Mengganti password lama dengan password baru melalui link email.',
                            'how_to_use' => 'Buka email, klik link reset, isi password baru dan konfirmasi password, lalu simpan.',
                            'what_to_check' => 'Password baru bisa dipakai login dan akun tetap masuk ke role mahasiswa.',
                        ],
                    ],
                    'flow' => [
                        'Login dengan email akun resmi mahasiswa.',
                        'Jika lupa password, gunakan fitur lupa password.',
                        'Jika email reset tidak masuk, cek spam terlebih dahulu.',
                        'Jika tetap gagal, hubungi BAAK untuk verifikasi identitas dan lanjut ke superadmin bila masalahnya teknis.',
                    ],
                ],
                [
                    'menu' => 'Dashboard',
                    'purpose' => 'Melihat ringkasan akademik harian mahasiswa.',
                    'contains' => [
                        'status KRS semester aktif',
                        'periode KRS online',
                        'kelas hari ini',
                        'tugas terdekat',
                        'ringkasan presensi',
                        'kontak akademik penting',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Akses Cepat',
                            'function' => 'Membuka modul seperti KRS, kelas, KHS, atau transkrip tanpa harus mencari dari sidebar.',
                            'how_to_use' => 'Klik kartu aksi cepat yang sesuai kebutuhan Anda.',
                            'what_to_check' => 'Pastikan halaman tujuan terbuka dan datanya sesuai akun mahasiswa yang login.',
                        ],
                    ],
                    'flow' => [
                        'Login ke portal mahasiswa.',
                        'Baca status akademik semester ini.',
                        'Cek apakah ada tugas mendekati deadline.',
                        'Gunakan akses cepat untuk masuk ke menu yang akan dikerjakan.',
                    ],
                ],
                [
                    'menu' => 'KRS Online',
                    'purpose' => 'Mengambil kelas pada semester aktif secara mandiri.',
                    'contains' => [
                        'daftar kelas yang tersedia',
                        'kuota kelas',
                        'informasi dosen pengampu',
                        'total SKS terpilih',
                        'status draft atau diajukan',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Pilih Kelas',
                            'function' => 'Menandai kelas yang ingin diambil mahasiswa.',
                            'how_to_use' => 'Centang atau pilih kelas yang sesuai jadwal dan kebutuhan studi.',
                            'what_to_check' => 'Kelas harus sesuai prodi, tidak bentrok, dan kuota masih tersedia.',
                        ],
                        [
                            'name' => 'Simpan Draft',
                            'function' => 'Menyimpan pilihan sementara tanpa mengirim ke approver.',
                            'how_to_use' => 'Gunakan saat pilihan kelas belum final.',
                            'what_to_check' => 'Status KRS berubah menjadi draft dan daftar kelas tetap tersimpan.',
                        ],
                        [
                            'name' => 'Ajukan KRS',
                            'function' => 'Mengirim KRS ke BAAK atau approver sesuai aturan sistem.',
                            'how_to_use' => 'Klik setelah semua kelas sudah final.',
                            'what_to_check' => 'Status berubah menjadi diajukan dan notifikasi pengajuan muncul bila tersedia.',
                        ],
                    ],
                    'flow' => [
                        'Pastikan periode KRS sedang dibuka.',
                        'Pilih kelas satu per satu dengan memperhatikan total SKS.',
                        'Simpan draft jika masih ingin konsultasi ke dosen wali.',
                        'Ajukan KRS jika sudah final.',
                        'Pantau status sampai disetujui.',
                    ],
                ],
                [
                    'menu' => 'Ruang Kelas',
                    'purpose' => 'Masuk ke kelas yang sudah resmi diambil melalui KRS yang disetujui.',
                    'contains' => [
                        'kartu kelas aktif',
                        'nama mata kuliah',
                        'nama dosen',
                        'jadwal dan mode pertemuan',
                        'tautan ke materi, tugas, dan presensi',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Buka Kelas',
                            'function' => 'Membuka detail kelas yang sedang diikuti.',
                            'how_to_use' => 'Klik kartu atau tombol masuk pada kelas yang ingin dipelajari.',
                            'what_to_check' => 'Hanya kelas dari KRS disetujui yang boleh terbuka.',
                        ],
                    ],
                    'flow' => [
                        'Masuk ke menu Ruang Kelas.',
                        'Pilih kelas sesuai jadwal atau mata kuliah.',
                        'Buka materi, tugas, atau presensi dari kelas tersebut.',
                    ],
                ],
                [
                    'menu' => 'Materi',
                    'purpose' => 'Melihat file materi, video pembelajaran, dan referensi yang dibagikan dosen.',
                    'contains' => [
                        'judul materi',
                        'deskripsi materi',
                        'file PDF/Word/PPT',
                        'video upload dosen',
                        'link video seperti YouTube',
                        'referensi buku, jurnal, atau artikel',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Download File',
                            'function' => 'Membuka atau mengunduh file materi.',
                            'how_to_use' => 'Klik tombol file materi pada item yang diinginkan.',
                            'what_to_check' => 'File terbuka normal dan sesuai dengan judul materi.',
                        ],
                        [
                            'name' => 'Tonton Video',
                            'function' => 'Membuka video pembelajaran yang diupload dosen.',
                            'how_to_use' => 'Klik tombol video upload atau link video.',
                            'what_to_check' => 'Video berjalan normal dan sesuai topik perkuliahan.',
                        ],
                        [
                            'name' => 'Referensi',
                            'function' => 'Membuka sumber belajar tambahan.',
                            'how_to_use' => 'Klik link referensi jika dosen menyediakan bahan bacaan tambahan.',
                            'what_to_check' => 'Link mengarah ke sumber yang benar dan masih aktif.',
                        ],
                    ],
                    'flow' => [
                        'Buka materi dari kelas yang relevan.',
                        'Baca deskripsi singkat untuk memahami konteks.',
                        'Unduh file, tonton video, dan buka referensi tambahan sesuai arahan dosen.',
                    ],
                ],
                [
                    'menu' => 'Tugas',
                    'purpose' => 'Melihat instruksi tugas dan mengumpulkan jawaban.',
                    'contains' => [
                        'judul tugas',
                        'deskripsi atau instruksi',
                        'deadline',
                        'status pengumpulan',
                        'nilai pengumpulan jika sudah dinilai',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Buka Detail Tugas',
                            'function' => 'Melihat isi lengkap tugas.',
                            'how_to_use' => 'Klik tugas yang ingin dikerjakan.',
                            'what_to_check' => 'Instruksi, deadline, dan syarat pengumpulan harus terbaca jelas.',
                        ],
                        [
                            'name' => 'Kumpulkan Tugas',
                            'function' => 'Mengirim file, link, atau catatan jawaban.',
                            'how_to_use' => 'Isi catatan bila perlu, masukkan link, atau upload file sesuai kebutuhan.',
                            'what_to_check' => 'Status pengumpulan berubah dan file tersimpan.',
                        ],
                    ],
                    'flow' => [
                        'Baca instruksi tugas dengan teliti.',
                        'Siapkan jawaban dalam bentuk file, link, atau catatan.',
                        'Kumpulkan sebelum deadline.',
                        'Cek apakah status berhasil tersimpan.',
                    ],
                ],
                [
                    'menu' => 'Presensi',
                    'purpose' => 'Mengisi kehadiran pada sesi pertemuan yang dibuka dosen.',
                    'contains' => [
                        'daftar sesi pertemuan',
                        'status sesi dibuka atau ditutup',
                        'riwayat kehadiran mahasiswa',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Isi Presensi',
                            'function' => 'Mencatat kehadiran mahasiswa pada sesi aktif.',
                            'how_to_use' => 'Klik saat dosen membuka sesi presensi.',
                            'what_to_check' => 'Riwayat berubah menjadi hadir dan tidak ada pesan sesi tertutup.',
                        ],
                    ],
                    'flow' => [
                        'Masuk ke presensi dari kelas yang sesuai.',
                        'Periksa apakah sesi dibuka dosen.',
                        'Isi presensi sekali saat hadir.',
                        'Lihat riwayat setelah tersimpan.',
                    ],
                ],
                [
                    'menu' => 'KHS dan Transkrip',
                    'purpose' => 'Melihat hasil studi per semester dan keseluruhan studi.',
                    'contains' => [
                        'IP semester',
                        'daftar nilai',
                        'IPK',
                        'total SKS lulus',
                        'opsi cetak PDF',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Cetak PDF',
                            'function' => 'Mengunduh dokumen KHS atau transkrip.',
                            'how_to_use' => 'Klik tombol print atau cetak pada halaman terkait.',
                            'what_to_check' => 'Dokumen terbuka dan identitas mahasiswa benar.',
                        ],
                    ],
                    'flow' => [
                        'Buka KHS untuk hasil semester.',
                        'Buka transkrip untuk ringkasan seluruh studi.',
                        'Cetak jika perlu keperluan administrasi.',
                    ],
                ],
            ],
            'dosen' => [
                [
                    'menu' => 'Login dan Akun',
                    'purpose' => 'Membantu dosen memulihkan akses akun dan memastikan kendala role atau kelas ajar ditangani dengan benar.',
                    'contains' => [
                        'email akun dosen',
                        'password aktif',
                        'fitur lupa password',
                        'link reset password',
                        'kontak BAAK dan superadmin',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Login',
                            'function' => 'Masuk ke portal dosen.',
                            'how_to_use' => 'Masukkan email akun dosen dan password aktif lalu klik login.',
                            'what_to_check' => 'Dashboard dosen terbuka dan kelas ajar tampil sesuai pengampu.',
                        ],
                        [
                            'name' => 'Lupa Password',
                            'function' => 'Mengirim link reset password ke email dosen.',
                            'how_to_use' => 'Klik lupa password, isi email akun dosen, lalu kirim permintaan.',
                            'what_to_check' => 'Pesan pengiriman muncul dan email reset diterima.',
                        ],
                        [
                            'name' => 'Reset Password',
                            'function' => 'Mengatur password baru untuk akun dosen.',
                            'how_to_use' => 'Buka link dari email, masukkan password baru, dan simpan.',
                            'what_to_check' => 'Password baru berfungsi dan akses tetap masuk ke portal dosen yang benar.',
                        ],
                    ],
                    'flow' => [
                        'Login memakai email akun dosen.',
                        'Jika lupa password, reset mandiri dari email.',
                        'Setelah berhasil login, cek kelas, materi, tugas, dan nilai.',
                        'Jika akses kelas hilang atau role salah, laporkan ke BAAK dan superadmin.',
                    ],
                ],
                [
                    'menu' => 'Dashboard',
                    'purpose' => 'Melihat pekerjaan dosen yang paling mendesak.',
                    'contains' => [
                        'kelas hari ini',
                        'deadline tugas terdekat',
                        'status periode input nilai',
                        'pengumpulan yang menunggu penilaian',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Shortcut Kelas',
                            'function' => 'Membuka kelas yang harus segera dikelola.',
                            'how_to_use' => 'Klik kartu kelas atau aksi cepat.',
                            'what_to_check' => 'Kelas yang terbuka benar-benar milik dosen yang login.',
                        ],
                    ],
                    'flow' => [
                        'Login dan baca panel operasional.',
                        'Masuk ke kelas yang paling urgent.',
                        'Lanjutkan ke materi, tugas, presensi, atau nilai.',
                    ],
                ],
                [
                    'menu' => 'Ruang Kelas',
                    'purpose' => 'Masuk ke kelas ajar yang menjadi tanggung jawab dosen.',
                    'contains' => [
                        'daftar kelas ajar',
                        'mata kuliah',
                        'jadwal',
                        'jumlah peserta',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Masuk Kelas',
                            'function' => 'Membuka modul pembelajaran untuk kelas terpilih.',
                            'how_to_use' => 'Klik kelas yang ingin dikelola.',
                            'what_to_check' => 'Data mata kuliah, jadwal, dan peserta sesuai.',
                        ],
                    ],
                    'flow' => [
                        'Pilih kelas dari daftar.',
                        'Gunakan menu materi, tugas, presensi, atau nilai dari kelas tersebut.',
                    ],
                ],
                [
                    'menu' => 'Materi Kuliah',
                    'purpose' => 'Menyediakan bahan ajar lengkap untuk mahasiswa.',
                    'contains' => [
                        'judul materi',
                        'deskripsi pembahasan',
                        'file PDF/Word/PPT',
                        'video upload langsung',
                        'link video YouTube',
                        'link referensi buku, jurnal, modul, atau artikel',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Simpan Materi',
                            'function' => 'Menyimpan materi baru ke portal.',
                            'how_to_use' => 'Isi judul, deskripsi, lalu pilih file atau link yang diperlukan.',
                            'what_to_check' => 'Materi muncul di daftar dan bisa dibuka mahasiswa.',
                        ],
                        [
                            'name' => 'Hapus',
                            'function' => 'Menghapus materi yang tidak lagi dipakai.',
                            'how_to_use' => 'Klik hapus hanya bila yakin materi memang tidak diperlukan.',
                            'what_to_check' => 'Pastikan yang dihapus memang materi yang benar.',
                        ],
                    ],
                    'flow' => [
                        'Buka kelas lalu masuk ke materi.',
                        'Unggah file materi bila ada dokumen pembelajaran.',
                        'Unggah video jika ingin mahasiswa menonton langsung dari portal.',
                        'Masukkan link video untuk YouTube atau platform video lain.',
                        'Masukkan referensi untuk buku, jurnal, atau artikel tambahan.',
                    ],
                ],
                [
                    'menu' => 'Tugas',
                    'purpose' => 'Memberikan penugasan dan memantau hasil kerja mahasiswa.',
                    'contains' => [
                        'judul tugas',
                        'instruksi',
                        'deadline',
                        'daftar pengumpulan mahasiswa',
                        'fitur penilaian pengumpulan',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah Tugas',
                            'function' => 'Membuat tugas baru untuk mahasiswa.',
                            'how_to_use' => 'Isi judul, instruksi, deadline, lalu simpan.',
                            'what_to_check' => 'Tugas tampil di daftar dan deadline benar.',
                        ],
                        [
                            'name' => 'Lihat Pengumpulan',
                            'function' => 'Membuka daftar mahasiswa yang sudah mengumpulkan.',
                            'how_to_use' => 'Klik pengumpulan pada tugas yang diinginkan.',
                            'what_to_check' => 'Nama mahasiswa, file, link, dan catatan tampil normal.',
                        ],
                        [
                            'name' => 'Nilai Pengumpulan',
                            'function' => 'Memberikan nilai untuk tugas yang dikumpulkan.',
                            'how_to_use' => 'Isi nilai sesuai rubrik lalu simpan.',
                            'what_to_check' => 'Nilai pengumpulan tersimpan tanpa error.',
                        ],
                    ],
                    'flow' => [
                        'Buat tugas dengan instruksi yang rinci.',
                        'Pantau pengumpulan menjelang deadline.',
                        'Nilai pengumpulan yang masuk.',
                    ],
                ],
                [
                    'menu' => 'Presensi',
                    'purpose' => 'Membuka sesi pertemuan dan mencatat kehadiran mahasiswa.',
                    'contains' => [
                        'sesi pertemuan',
                        'status sesi dibuka atau ditutup',
                        'status hadir, izin, sakit, atau alpa',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Buka Sesi Presensi',
                            'function' => 'Membuat sesi kehadiran aktif bagi mahasiswa.',
                            'how_to_use' => 'Gunakan sebelum atau saat perkuliahan dimulai.',
                            'what_to_check' => 'Mahasiswa bisa mengisi presensi jika model presensi mandiri dipakai.',
                        ],
                        [
                            'name' => 'Update Status Presensi',
                            'function' => 'Mengubah status kehadiran per mahasiswa.',
                            'how_to_use' => 'Pilih status yang sesuai dengan kondisi nyata.',
                            'what_to_check' => 'Data tersimpan dan rekap presensi berubah.',
                        ],
                    ],
                    'flow' => [
                        'Masuk ke presensi kelas.',
                        'Buka sesi pertemuan.',
                        'Isi atau koreksi status kehadiran.',
                        'Tutup sesi setelah selesai.',
                    ],
                ],
                [
                    'menu' => 'Input Nilai',
                    'purpose' => 'Mengisi nilai akademik pada kelas yang diampu.',
                    'contains' => [
                        'komponen nilai tugas, UTS, UAS',
                        'nilai akhir',
                        'nilai huruf',
                        'status periode nilai',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Simpan Nilai',
                            'function' => 'Menyimpan nilai mahasiswa ke sistem.',
                            'how_to_use' => 'Isi seluruh komponen sesuai kebijakan penilaian lalu simpan.',
                            'what_to_check' => 'Nilai akhir dan huruf tampil benar.',
                        ],
                    ],
                    'flow' => [
                        'Buka kelas atau dashboard nilai.',
                        'Pastikan periode nilai masih dibuka.',
                        'Isi nilai tiap mahasiswa.',
                        'Periksa hasil akhir setelah simpan.',
                    ],
                ],
            ],
            'baak' => [
                [
                    'menu' => 'Login dan Akun',
                    'purpose' => 'Memandu BAAK saat mengalami kendala akses, lupa password, atau akun operasional bermasalah.',
                    'contains' => [
                        'email akun BAAK',
                        'password aktif',
                        'fitur lupa password',
                        'reset melalui email',
                        'kontak superadmin',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Login',
                            'function' => 'Masuk ke portal BAAK.',
                            'how_to_use' => 'Masukkan email akun BAAK dan password aktif, lalu klik login.',
                            'what_to_check' => 'Dashboard BAAK terbuka dan menu KRS, nilai, KHS, transkrip, serta laporan tampil normal.',
                        ],
                        [
                            'name' => 'Lupa Password',
                            'function' => 'Meminta link reset password BAAK.',
                            'how_to_use' => 'Gunakan dari halaman login dengan email akun BAAK yang benar.',
                            'what_to_check' => 'Email reset diterima dan bisa dibuka.',
                        ],
                        [
                            'name' => 'Reset Password',
                            'function' => 'Mengganti password akun BAAK.',
                            'how_to_use' => 'Klik link reset di email lalu buat password baru.',
                            'what_to_check' => 'Akun bisa login kembali dan aktivitas BAAK tetap berjalan normal.',
                        ],
                    ],
                    'flow' => [
                        'Login dengan akun BAAK resmi.',
                        'Jika lupa password, reset melalui email.',
                        'Jika akun nonaktif atau suspended, laporkan ke superadmin.',
                        'Setelah pulih, uji menu KRS dan laporan agar yakin akses normal.',
                    ],
                ],
                [
                    'menu' => 'Dashboard',
                    'purpose' => 'Memantau operasional akademik harian dari sisi administrasi.',
                    'contains' => [
                        'status periode KRS',
                        'status input nilai',
                        'antrean KRS terbaru',
                        'statistik mahasiswa, dosen, dan kelas',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Aksi Cepat BAAK',
                            'function' => 'Membuka modul yang paling sering dipakai seperti KRS, nilai, dan laporan.',
                            'how_to_use' => 'Klik modul yang ingin langsung diproses.',
                            'what_to_check' => 'Halaman tujuan terbuka dan data relevan muncul.',
                        ],
                    ],
                    'flow' => [
                        'Login sebagai BAAK.',
                        'Baca status periode dan antrean kerja.',
                        'Masuk ke modul yang paling mendesak.',
                    ],
                ],
                [
                    'menu' => 'KRS',
                    'purpose' => 'Memverifikasi, menyetujui, atau menolak KRS mahasiswa.',
                    'contains' => [
                        'daftar KRS mahasiswa',
                        'status draft, diajukan, disetujui, ditolak',
                        'detail kelas yang diambil',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Buka Detail KRS',
                            'function' => 'Melihat isi KRS mahasiswa secara lengkap.',
                            'how_to_use' => 'Klik salah satu data KRS dari daftar.',
                            'what_to_check' => 'Mahasiswa, prodi, kelas, dan total SKS benar.',
                        ],
                        [
                            'name' => 'Setujui / Tolak',
                            'function' => 'Memberi keputusan approval KRS.',
                            'how_to_use' => 'Gunakan setelah pemeriksaan selesai.',
                            'what_to_check' => 'Status berubah dan keputusan tercatat.',
                        ],
                    ],
                    'flow' => [
                        'Filter KRS berstatus diajukan.',
                        'Periksa isi KRS.',
                        'Setujui jika benar atau tolak jika ada masalah.',
                    ],
                ],
                [
                    'menu' => 'Nilai',
                    'purpose' => 'Memeriksa hasil nilai yang masuk dan koreksi administratif bila diizinkan.',
                    'contains' => [
                        'daftar kelas atau mahasiswa',
                        'nilai akhir',
                        'status periode input nilai',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Lihat Nilai',
                            'function' => 'Memeriksa hasil nilai mahasiswa.',
                            'how_to_use' => 'Buka kelas atau hasil mahasiswa yang ingin diperiksa.',
                            'what_to_check' => 'Nilai masuk lengkap dan tidak janggal.',
                        ],
                    ],
                    'flow' => [
                        'Masuk ke modul nilai.',
                        'Periksa hasil nilai dari dosen.',
                        'Pastikan periode nilai dan status data sesuai aturan.',
                    ],
                ],
                [
                    'menu' => 'KHS dan Transkrip',
                    'purpose' => 'Menyiapkan dokumen akademik untuk kebutuhan mahasiswa dan administrasi.',
                    'contains' => [
                        'rekap hasil studi',
                        'IPK dan total SKS',
                        'opsi print PDF',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tampilkan Data',
                            'function' => 'Membuka ringkasan hasil studi mahasiswa.',
                            'how_to_use' => 'Pilih mahasiswa lalu tampilkan data.',
                            'what_to_check' => 'Nama, NIM, dan nilai semester sesuai.',
                        ],
                        [
                            'name' => 'Print PDF',
                            'function' => 'Mencetak KHS atau transkrip.',
                            'how_to_use' => 'Klik setelah verifikasi selesai.',
                            'what_to_check' => 'File PDF terbuka dan tidak terpotong.',
                        ],
                    ],
                    'flow' => [
                        'Pilih mahasiswa.',
                        'Periksa KHS atau transkrip.',
                        'Cetak jika valid.',
                    ],
                ],
                [
                    'menu' => 'Laporan',
                    'purpose' => 'Menghasilkan rekap akademik untuk operasional dan pimpinan.',
                    'contains' => [
                        'grafik tren KRS',
                        'distribusi nilai',
                        'rekap presensi',
                        'rekap per prodi',
                        'export CSV',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Filter Tahun Akademik / Prodi',
                            'function' => 'Menyaring data laporan.',
                            'how_to_use' => 'Pilih parameter yang dibutuhkan sebelum melihat atau export laporan.',
                            'what_to_check' => 'Grafik dan tabel berubah sesuai filter.',
                        ],
                        [
                            'name' => 'Export',
                            'function' => 'Mengunduh laporan.',
                            'how_to_use' => 'Pilih jenis laporan yang dibutuhkan lalu export.',
                            'what_to_check' => 'File berisi data yang sesuai dengan filter aktif.',
                        ],
                    ],
                    'flow' => [
                        'Buka laporan.',
                        'Terapkan filter.',
                        'Periksa grafik dan tabel.',
                        'Export bila diperlukan.',
                    ],
                ],
            ],
            'superadmin' => [
                [
                    'menu' => 'Login dan Akun',
                    'purpose' => 'Menjelaskan prosedur aman untuk login, lupa password, dan penanganan darurat akun superadmin.',
                    'contains' => [
                        'email akun superadmin',
                        'password aktif',
                        'fitur lupa password',
                        'akun superadmin cadangan',
                        'prosedur recovery',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Login',
                            'function' => 'Masuk ke portal superadmin.',
                            'how_to_use' => 'Gunakan email superadmin resmi dan password aktif.',
                            'what_to_check' => 'Dashboard superadmin terbuka dan menu kritis tersedia.',
                        ],
                        [
                            'name' => 'Lupa Password',
                            'function' => 'Mengirim link reset ke email superadmin.',
                            'how_to_use' => 'Gunakan dari halaman login saat password tidak lagi diingat.',
                            'what_to_check' => 'Email reset diterima dan link masih valid saat dibuka.',
                        ],
                        [
                            'name' => 'Reset Password',
                            'function' => 'Memulihkan akses superadmin dengan password baru.',
                            'how_to_use' => 'Ikuti link email dan buat password baru yang kuat.',
                            'what_to_check' => 'Akses ke backup, activity log, pengaturan, dan user management tetap utuh.',
                        ],
                    ],
                    'flow' => [
                        'Login menggunakan akun superadmin utama.',
                        'Jika gagal, gunakan fitur lupa password terlebih dahulu.',
                        'Jika akun utama bermasalah total, pakai akun superadmin cadangan resmi.',
                        'Jika semua jalur gagal, aktifkan SOP recovery dan dokumentasikan setiap langkah.',
                    ],
                ],
                [
                    'menu' => 'Dashboard',
                    'purpose' => 'Mengawasi kesehatan operasional sistem akademik.',
                    'contains' => [
                        'semester aktif',
                        'status periode KRS dan nilai',
                        'approval KRS',
                        'aktivitas terbaru',
                        'backup terbaru',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Aksi Cepat',
                            'function' => 'Membuka modul penting untuk keputusan cepat.',
                            'how_to_use' => 'Klik modul yang ingin segera dicek atau dikerjakan.',
                            'what_to_check' => 'Data di modul tujuan tetap sinkron dengan dashboard.',
                        ],
                    ],
                    'flow' => [
                        'Login ke dashboard.',
                        'Cek status operasional utama.',
                        'Masuk ke modul yang perlu perhatian segera.',
                    ],
                ],
                [
                    'menu' => 'Manajemen User',
                    'purpose' => 'Mengelola akun login seluruh pengguna.',
                    'contains' => [
                        'daftar user',
                        'status akun',
                        'role',
                        'profil terhubung',
                        'bulk action',
                        'reset password',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah User',
                            'function' => 'Membuat akun login baru.',
                            'how_to_use' => 'Isi nama, email, password, role, dan status akun.',
                            'what_to_check' => 'Role dan status sesuai, email unik, dan akun bisa dipakai login.',
                        ],
                        [
                            'name' => 'Detail / Edit',
                            'function' => 'Melihat atau memperbarui akun.',
                            'how_to_use' => 'Buka detail lalu edit jika perlu.',
                            'what_to_check' => 'Perubahan tersimpan dan audit log tercatat.',
                        ],
                        [
                            'name' => 'Reset Password',
                            'function' => 'Mengirim link reset password.',
                            'how_to_use' => 'Gunakan saat user lupa password.',
                            'what_to_check' => 'Notifikasi sukses muncul dan email gateway aktif bila diperlukan.',
                        ],
                    ],
                    'flow' => [
                        'Buka Manajemen User.',
                        'Cari akun yang ingin diatur atau buat akun baru.',
                        'Perbarui role, status, atau relasi profil sesuai kebutuhan.',
                    ],
                ],
                [
                    'menu' => 'Program Studi, Mahasiswa, Dosen, Mata Kuliah, Kelas Kuliah',
                    'purpose' => 'Menyiapkan dan merawat data master akademik.',
                    'contains' => [
                        'CRUD data master',
                        'arsip dan restore',
                        'import mahasiswa/dosen',
                        'generate akun login',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah Data',
                            'function' => 'Menambah entitas baru ke sistem.',
                            'how_to_use' => 'Isi data master secara lengkap dan benar.',
                            'what_to_check' => 'Kode unik, relasi prodi, dan status aktif tepat.',
                        ],
                        [
                            'name' => 'Import',
                            'function' => 'Menambah data massal dari template.',
                            'how_to_use' => 'Gunakan template resmi lalu unggah file impor.',
                            'what_to_check' => 'Jumlah data berhasil dan tidak ada baris gagal yang terlewat.',
                        ],
                        [
                            'name' => 'Arsipkan / Pulihkan',
                            'function' => 'Menonaktifkan data secara aman tanpa menghapus permanen.',
                            'how_to_use' => 'Gunakan saat data tidak dipakai lagi tetapi masih harus disimpan.',
                            'what_to_check' => 'Data berpindah ke arsip dan bisa dipulihkan jika diperlukan.',
                        ],
                    ],
                    'flow' => [
                        'Gunakan tambah manual untuk data sedikit.',
                        'Gunakan import untuk mahasiswa atau dosen massal.',
                        'Arsipkan data yang tidak aktif, jangan hapus sembarangan.',
                    ],
                ],
                [
                    'menu' => 'Tahun Akademik dan Pengaturan Sistem',
                    'purpose' => 'Mengatur semester aktif, periode KRS, input nilai, dan aturan inti sistem.',
                    'contains' => [
                        'tahun akademik aktif',
                        'tanggal buka dan tutup KRS',
                        'tanggal buka dan tutup input nilai',
                        'role approval KRS',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Aktifkan Tahun Akademik',
                            'function' => 'Menetapkan periode semester aktif.',
                            'how_to_use' => 'Pilih tahun akademik yang benar lalu aktifkan.',
                            'what_to_check' => 'Hanya satu periode yang aktif.',
                        ],
                        [
                            'name' => 'Simpan Pengaturan',
                            'function' => 'Menyimpan aturan operasional kampus.',
                            'how_to_use' => 'Ubah nilai setting lalu simpan.',
                            'what_to_check' => 'Dashboard dan workflow lain mengikuti setting yang baru.',
                        ],
                    ],
                    'flow' => [
                        'Aktifkan tahun akademik.',
                        'Atur periode KRS dan nilai.',
                        'Atur role approval.',
                        'Pastikan dashboard menampilkan status terbaru.',
                    ],
                ],
                [
                    'menu' => 'KRS, Nilai, KHS, Transkrip',
                    'purpose' => 'Mengontrol proses akademik inti lintas role.',
                    'contains' => [
                        'pembuatan KRS admin',
                        'approval KRS',
                        'input nilai',
                        'hasil studi dan cetak PDF',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Buat KRS',
                            'function' => 'Membuat KRS langsung dari panel superadmin.',
                            'how_to_use' => 'Pilih mahasiswa, tahun akademik, dan kelas-kelas yang sesuai.',
                            'what_to_check' => 'Tidak ada kelas ganda, kuota penuh, atau lintas prodi yang melanggar aturan.',
                        ],
                        [
                            'name' => 'Update Status KRS',
                            'function' => 'Menyetujui atau menolak KRS.',
                            'how_to_use' => 'Hanya proses KRS berstatus diajukan.',
                            'what_to_check' => 'Reviewer, catatan, dan status tercatat.',
                        ],
                        [
                            'name' => 'Simpan Nilai',
                            'function' => 'Menyimpan nilai mahasiswa.',
                            'how_to_use' => 'Isi komponen nilai saat periode nilai dibuka.',
                            'what_to_check' => 'Nilai akhir dan huruf dihitung benar.',
                        ],
                    ],
                    'flow' => [
                        'Buat atau verifikasi KRS.',
                        'Pastikan periode nilai dibuka sebelum input nilai.',
                        'Gunakan KHS dan transkrip untuk verifikasi hasil akhir.',
                    ],
                ],
                [
                    'menu' => 'Yudisium, Wisuda, Activity Log, Backup',
                    'purpose' => 'Menutup siklus akademik dan menjaga keamanan sistem.',
                    'contains' => [
                        'kandidat yudisium',
                        'periode wisuda',
                        'riwayat aktivitas',
                        'backup logis dan SQL',
                        'restore terkontrol',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tetapkan Yudisium / Wisuda',
                            'function' => 'Memfinalkan status kelulusan.',
                            'how_to_use' => 'Gunakan setelah memeriksa kelayakan mahasiswa.',
                            'what_to_check' => 'Status mahasiswa dan rekap kelulusan berubah sesuai keputusan.',
                        ],
                        [
                            'name' => 'Buat Backup',
                            'function' => 'Menyimpan snapshot data sistem.',
                            'how_to_use' => 'Jalankan sebelum perubahan besar atau secara berkala.',
                            'what_to_check' => 'Status backup ready dan file bisa diunduh.',
                        ],
                        [
                            'name' => 'Restore',
                            'function' => 'Memulihkan backup.',
                            'how_to_use' => 'Gunakan hanya sesuai SOP recovery.',
                            'what_to_check' => 'Restore tercatat dan data inti kembali normal.',
                        ],
                    ],
                    'flow' => [
                        'Verifikasi kelayakan yudisium.',
                        'Tempatkan peserta ke periode wisuda.',
                        'Pantau audit log.',
                        'Lakukan backup rutin.',
                    ],
                ],
            ],
            'operator_informasi' => [
                [
                    'menu' => 'Dashboard',
                    'purpose' => 'Memantau keadaan konten publik kampus.',
                    'contains' => [
                        'jumlah banner',
                        'jumlah artikel',
                        'pengumuman aktif',
                        'galeri kampus',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Shortcut Modul Konten',
                            'function' => 'Membuka modul CMS yang paling sering dipakai.',
                            'how_to_use' => 'Klik modul tujuan dari dashboard.',
                            'what_to_check' => 'Daftar konten tampil dan sesuai hak akses operator.',
                        ],
                    ],
                    'flow' => [
                        'Login ke dashboard operator informasi.',
                        'Lihat statistik konten.',
                        'Masuk ke modul yang ingin diperbarui.',
                    ],
                ],
                [
                    'menu' => 'Kelola Beranda Kampus',
                    'purpose' => 'Mengubah isi halaman utama kampus.',
                    'contains' => [
                        'hero',
                        'deskripsi kampus',
                        'statistik',
                        'CTA',
                        'footer',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Simpan Perubahan',
                            'function' => 'Menyimpan isi homepage.',
                            'how_to_use' => 'Isi kolom tiap bagian lalu simpan.',
                            'what_to_check' => 'Perubahan muncul di halaman publik tanpa merusak layout.',
                        ],
                    ],
                    'flow' => [
                        'Edit bagian yang ingin diperbarui.',
                        'Simpan perubahan.',
                        'Buka website publik dan cek tampilannya.',
                    ],
                ],
                [
                    'menu' => 'Banner Kampus',
                    'purpose' => 'Mengelola banner utama homepage.',
                    'contains' => [
                        'gambar banner',
                        'judul',
                        'deskripsi',
                        'workflow draft, scheduled, published',
                        'jadwal publish',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah Banner',
                            'function' => 'Membuat banner baru.',
                            'how_to_use' => 'Isi judul, deskripsi, upload gambar rasio 16:9, dan atur status.',
                            'what_to_check' => 'Banner tampil rapi dan tidak merusak frame.',
                        ],
                        [
                            'name' => 'Publish / Schedule',
                            'function' => 'Mengatur kapan banner tampil.',
                            'how_to_use' => 'Pilih published untuk tayang langsung atau scheduled untuk tayang terjadwal.',
                            'what_to_check' => 'Banner tidak muncul sebelum waktunya jika dijadwalkan.',
                        ],
                    ],
                    'flow' => [
                        'Siapkan gambar sesuai standar.',
                        'Isi konten banner.',
                        'Tentukan status editorial.',
                        'Cek homepage publik.',
                    ],
                ],
                [
                    'menu' => 'Kategori Artikel dan Berita & Artikel',
                    'purpose' => 'Mengelola konten berita kampus secara profesional.',
                    'contains' => [
                        'kategori artikel',
                        'judul artikel',
                        'slug',
                        'meta title',
                        'meta description',
                        'cover artikel',
                        'status draft, scheduled, published',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah Kategori',
                            'function' => 'Membuat klasifikasi berita.',
                            'how_to_use' => 'Buat kategori sebelum menulis artikel jika diperlukan.',
                            'what_to_check' => 'Kategori muncul di form artikel.',
                        ],
                        [
                            'name' => 'Tambah Artikel',
                            'function' => 'Menulis berita atau artikel baru.',
                            'how_to_use' => 'Isi judul, isi artikel, slug, meta, cover, lalu simpan.',
                            'what_to_check' => 'Artikel tampil benar di daftar dan halaman publik setelah published.',
                        ],
                    ],
                    'flow' => [
                        'Buat kategori jika belum ada.',
                        'Tulis artikel lengkap.',
                        'Atur status editorial.',
                        'Cek halaman publik setelah tayang.',
                    ],
                ],
                [
                    'menu' => 'Pengumuman',
                    'purpose' => 'Menyampaikan informasi resmi kampus yang perlu diperhatikan pengunjung.',
                    'contains' => [
                        'judul pengumuman',
                        'slug',
                        'ringkasan',
                        'isi penuh',
                        'status editorial',
                        'pinned atau prioritas',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah Pengumuman',
                            'function' => 'Membuat pengumuman baru.',
                            'how_to_use' => 'Isi judul, isi, status, dan pengaturan prioritas bila perlu.',
                            'what_to_check' => 'Pengumuman tampil dengan urutan yang benar jika dipinned.',
                        ],
                    ],
                    'flow' => [
                        'Buat pengumuman.',
                        'Atur status publish.',
                        'Gunakan pinned hanya untuk pengumuman yang memang penting.',
                    ],
                ],
                [
                    'menu' => 'Galeri Kampus',
                    'purpose' => 'Mengelola dokumentasi visual kampus.',
                    'contains' => [
                        'foto galeri',
                        'judul',
                        'deskripsi',
                        'kategori',
                        'tanggal foto',
                    ],
                    'buttons' => [
                        [
                            'name' => 'Tambah Foto',
                            'function' => 'Mengunggah foto kegiatan kampus.',
                            'how_to_use' => 'Upload gambar rasio 4:3, isi judul dan deskripsi, lalu simpan.',
                            'what_to_check' => 'Foto tampil proporsional di halaman publik.',
                        ],
                    ],
                    'flow' => [
                        'Pilih foto terbaik dengan rasio sesuai standar.',
                        'Isi metadata foto.',
                        'Simpan dan cek hasil di website publik.',
                    ],
                ],
            ],
            default => [],
        };
    }

    public function loginHelp(string $role): array
    {
        return match ($role) {
            'mahasiswa' => [
                'title' => 'Masalah Login Mahasiswa?',
                'steps' => [
                    'Gunakan fitur "Lupa Password" jika Anda tidak ingat password akun mahasiswa.',
                    'Masukkan email akun yang benar, lalu cek inbox dan folder spam untuk link reset password.',
                    'Jika email reset tidak masuk, cek apakah Anda memakai email akun kampus yang benar dan bukan email pribadi yang berbeda.',
                    'Jika akun tetap gagal diakses, hubungi BAAK untuk verifikasi identitas, lalu minta eskalasi ke superadmin bila masalahnya teknis.',
                ],
            ],
            'dosen' => [
                'title' => 'Masalah Login Dosen?',
                'steps' => [
                    'Gunakan fitur "Lupa Password" dari halaman login untuk meminta link reset dosen.',
                    'Setelah email reset masuk, buat password baru lalu login ulang.',
                    'Jika berhasil login tetapi kelas tidak muncul atau akses salah, laporkan ke BAAK agar data kelas dan role diperiksa.',
                    'Jika email reset tidak masuk atau akun tidak aktif, lanjutkan ke superadmin melalui jalur resmi kampus.',
                ],
            ],
            'baak' => [
                'title' => 'Masalah Login BAAK?',
                'steps' => [
                    'Reset password melalui fitur "Lupa Password" di halaman login.',
                    'Periksa inbox dan spam pada email akun BAAK resmi.',
                    'Jika akun terlihat nonaktif, suspended, atau link reset tidak masuk, hubungi superadmin karena pemulihan akun inti tidak dilakukan oleh BAAK sendiri.',
                ],
            ],
            'superadmin' => [
                'title' => 'Masalah Login Superadmin?',
                'steps' => [
                    'Gunakan fitur "Lupa Password" lebih dulu untuk memulihkan akses akun utama.',
                    'Jika akun utama gagal, gunakan akun superadmin cadangan resmi agar layanan kampus tidak berhenti.',
                    'Jika semua akses gagal, jalankan SOP recovery, periksa mail server, dan dokumentasikan setiap tindakan pemulihan.',
                ],
            ],
            'operator_informasi' => [
                'title' => 'Masalah Login Operator?',
                'steps' => [
                    'Gunakan fitur "Lupa Password" untuk meminta link reset password.',
                    'Cek inbox dan spam pada email akun operator informasi.',
                    'Jika akses tetap gagal, akun tidak aktif, atau modul konten tidak muncul normal, hubungi superadmin.',
                ],
            ],
            default => [
                'title' => 'Masalah Login?',
                'steps' => [
                    'Gunakan fitur "Lupa Password" untuk meminta link reset.',
                    'Cek email masuk dan folder spam.',
                    'Hubungi admin sistem jika akses tetap gagal.',
                ],
            ],
        };
    }

    private function resolveContext(string $role, string $routeName): array
    {
        $roleContexts = $this->contexts()[$role] ?? [];

        foreach ($roleContexts as $prefix => $payload) {
            if (Str::startsWith($routeName, $prefix)) {
                return array_merge(['key' => $prefix], $payload);
            }
        }

        return [
            'key' => 'default',
            'label' => 'Panduan Umum',
            'title' => 'Gunakan modul ini sesuai alur kerja role Anda.',
            'description' => 'Panduan singkat ini disesuaikan dari role akun dan halaman aktif saat ini.',
            'quick_steps' => [
                'Baca ringkasan bantuan sebelum melakukan aksi penting.',
                'Periksa status periode, data terkait, dan hasil simpan sebelum pindah halaman.',
                'Hubungi kontak yang relevan jika masalah menyangkut akademik, administrasi, atau sistem.',
            ],
            'ai_suggestions' => [
                'Periksa data inti terlebih dahulu sebelum menyimpan perubahan.',
                'Gunakan panduan lengkap untuk melihat urutan kerja per role secara utuh.',
            ],
        ];
    }

    private function contexts(): array
    {
        return [
            'mahasiswa' => [
                'mahasiswa.krs.' => [
                    'label' => 'KRS Online',
                    'title' => 'Langkah aman mengambil KRS mahasiswa',
                    'description' => 'Pilih kelas sesuai prodi, cek total SKS, simpan draft jika belum final, lalu ajukan untuk divalidasi.',
                    'quick_steps' => [
                        'Pastikan periode KRS sedang dibuka.',
                        'Pilih kelas yang sesuai jadwal dan kuota.',
                        'Simpan draft atau ajukan KRS setelah final.',
                    ],
                    'ai_suggestions' => [
                        'Kalau kelas belum muncul, cek dulu apakah tahun akademik aktif dan KRS Anda sudah tersedia untuk semester ini.',
                        'Kalau KRS ditolak, hubungi BAAK atau dosen wali sesuai catatan penolakan.',
                    ],
                ],
                'mahasiswa.kelas.materi' => [
                    'label' => 'Materi Kelas',
                    'title' => 'Cara memanfaatkan materi, video, dan referensi belajar',
                    'description' => 'Di halaman ini Anda bisa membaca file materi, menonton video upload dosen, membuka YouTube, dan mengakses referensi buku atau artikel.',
                    'quick_steps' => [
                        'Buka file materi jika dosen mengunggah PDF, Word, atau slide.',
                        'Tonton video upload langsung dari portal jika tersedia.',
                        'Gunakan link video dan referensi untuk pendalaman mandiri.',
                    ],
                    'ai_suggestions' => [
                        'Kalau video tidak bisa diputar, coba buka di tab baru atau pastikan file video masih tersedia di server.',
                        'Catat materi yang belum dipahami lalu diskusikan ke dosen saat pertemuan berikutnya.',
                    ],
                ],
                'mahasiswa.kelas.tugas' => [
                    'label' => 'Tugas Kuliah',
                    'title' => 'Kumpulkan tugas dengan aman dan lengkap',
                    'description' => 'Baca instruksi tugas, cek deadline, lalu kumpulkan file, catatan, atau link sesuai kebutuhan dosen.',
                    'quick_steps' => [
                        'Buka detail tugas dan baca instruksi penuh.',
                        'Siapkan file atau link pengumpulan sesuai format yang diminta.',
                        'Pastikan status tugas berubah setelah disimpan.',
                    ],
                    'ai_suggestions' => [
                        'Unggah file final sebelum deadline, jangan menunggu menit terakhir.',
                        'Kalau perlu revisi, cek apakah sistem masih mengizinkan upload ulang.',
                    ],
                ],
                'mahasiswa.kelas.presensi' => [
                    'label' => 'Presensi Mahasiswa',
                    'title' => 'Isi presensi hanya saat sesi dibuka dosen',
                    'description' => 'Presensi mahasiswa hanya bisa dilakukan untuk sesi yang sedang dibuka oleh dosen pengampu.',
                    'quick_steps' => [
                        'Periksa status sesi pertemuan.',
                        'Isi presensi saat tombol tersedia.',
                        'Cek riwayat presensi setelah tersimpan.',
                    ],
                    'ai_suggestions' => [
                        'Kalau presensi tertutup, jangan paksa isi ulang karena backend memang mengunci sesi yang sudah selesai.',
                    ],
                ],
            ],
            'dosen' => [
                'dosen.kelas.materi' => [
                    'label' => 'Materi Dosen',
                    'title' => 'Upload video pembelajaran, file, dan referensi dengan benar',
                    'description' => 'Halaman materi dosen sudah mendukung file materi, video upload langsung, link video YouTube, dan link referensi buku atau artikel.',
                    'quick_steps' => [
                        'Isi judul dan deskripsi materi dengan jelas.',
                        'Unggah PDF/Word/PPT di file materi, video di video upload, atau masukkan link YouTube di link video.',
                        'Tambahkan link referensi untuk buku, jurnal, atau artikel pendukung.',
                    ],
                    'ai_suggestions' => [
                        'Gunakan video upload untuk materi utama yang ingin langsung ditonton mahasiswa dari portal.',
                        'Gunakan link video untuk YouTube agar ukuran penyimpanan server tetap efisien.',
                    ],
                ],
                'dosen.kelas.tugas' => [
                    'label' => 'Tugas Dosen',
                    'title' => 'Kelola tugas dan pantau pengumpulan mahasiswa',
                    'description' => 'Gunakan instruksi yang rinci, deadline yang jelas, dan cek pengumpulan secara berkala.',
                    'quick_steps' => [
                        'Buat tugas baru dengan deskripsi yang jelas.',
                        'Pantau pengumpulan mahasiswa.',
                        'Nilai pengumpulan yang masuk sesuai rubrik Anda.',
                    ],
                    'ai_suggestions' => [
                        'Pisahkan tugas format file dan tugas format link agar mahasiswa tidak bingung.',
                    ],
                ],
                'dosen.kelas.presensi' => [
                    'label' => 'Presensi Dosen',
                    'title' => 'Buka sesi, isi status, lalu tutup sesi presensi',
                    'description' => 'Presensi harus dikelola per sesi pertemuan agar riwayat kehadiran mahasiswa tetap valid.',
                    'quick_steps' => [
                        'Buat atau buka sesi pertemuan.',
                        'Isi status hadir, izin, sakit, atau alpa.',
                        'Perbarui status bila perlu sebelum sesi ditutup.',
                    ],
                    'ai_suggestions' => [
                        'Tutup sesi setelah perkuliahan selesai agar tidak ada presensi mandiri yang terlambat.',
                    ],
                ],
                'dosen.kelas.nilai' => [
                    'label' => 'Input Nilai',
                    'title' => 'Input nilai saat periode masih dibuka',
                    'description' => 'Nilai hanya bisa disimpan ketika periode nilai dibuka oleh admin.',
                    'quick_steps' => [
                        'Cek status periode input nilai.',
                        'Isi komponen nilai dengan benar.',
                        'Verifikasi hasil akhir setelah tersimpan.',
                    ],
                    'ai_suggestions' => [
                        'Jika tombol simpan gagal, cek dulu apakah periode nilai sudah ditutup oleh sistem.',
                    ],
                ],
            ],
            'baak' => [
                'baak.krs.' => [
                    'label' => 'Approval KRS',
                    'title' => 'Verifikasi KRS sebelum menyetujui atau menolak',
                    'description' => 'Periksa data mahasiswa, kelas yang dipilih, dan total SKS agar keputusan approval tetap aman.',
                    'quick_steps' => [
                        'Filter KRS dengan status diajukan.',
                        'Buka detail KRS dan periksa isinya.',
                        'Setujui atau tolak sesuai hasil verifikasi.',
                    ],
                    'ai_suggestions' => [
                        'Kalau ada kasus khusus, koordinasikan dengan superadmin atau kaprodi sebelum mengubah data secara manual.',
                    ],
                ],
                'baak.laporan.' => [
                    'label' => 'Laporan Akademik',
                    'title' => 'Gunakan filter dan export untuk laporan operasional',
                    'description' => 'Halaman laporan dipakai untuk mengambil rekap KRS, nilai, presensi, dan gambaran akademik prodi.',
                    'quick_steps' => [
                        'Pilih tahun akademik dan prodi yang relevan.',
                        'Periksa grafik dan ringkasan.',
                        'Export rekap yang dibutuhkan operator atau pimpinan.',
                    ],
                    'ai_suggestions' => [
                        'Sebelum export, cek filter agar file yang diunduh tidak salah periode atau salah prodi.',
                    ],
                ],
            ],
            'superadmin' => [
                'superadmin.backups.' => [
                    'label' => 'Backup Sistem',
                    'title' => 'Gunakan backup dan restore dengan prosedur aman',
                    'description' => 'Buat backup sebelum perubahan besar dan gunakan restore hanya dengan konfirmasi serta persetujuan operasional.',
                    'quick_steps' => [
                        'Buat backup logis atau SQL penuh.',
                        'Unduh file backup jika diperlukan.',
                        'Lakukan restore hanya sesuai panduan recovery.',
                    ],
                    'ai_suggestions' => [
                        'Jangan restore di produksi tanpa backup baru yang valid.',
                    ],
                ],
                'superadmin.yudisium.' => [
                    'label' => 'Yudisium dan Wisuda',
                    'title' => 'Finalkan kelulusan berdasarkan data akademik yang valid',
                    'description' => 'Verifikasi kelayakan mahasiswa sebelum menaikkan status ke yudisium atau wisuda.',
                    'quick_steps' => [
                        'Periksa kandidat dan status kelayakan.',
                        'Tetapkan status yudisium atau wisuda sesuai hasil evaluasi.',
                        'Tempatkan peserta wisuda ke periode yang tepat.',
                    ],
                    'ai_suggestions' => [
                        'Cek KHS, transkrip, dan status mahasiswa sebelum memfinalkan kelulusan.',
                    ],
                ],
            ],
            'operator_informasi' => [
                'operator-informasi.homepage.' => [
                    'label' => 'Homepage Kampus',
                    'title' => 'Kelola beranda kampus dengan alur yang konsisten',
                    'description' => 'Hero, deskripsi kampus, CTA, dan footer harus diperbarui dengan bahasa yang rapi dan sesuai informasi resmi kampus.',
                    'quick_steps' => [
                        'Edit bagian yang relevan.',
                        'Simpan perubahan.',
                        'Buka halaman publik dan cek hasilnya.',
                    ],
                    'ai_suggestions' => [
                        'Pastikan teks hero singkat, jelas, dan tidak terlalu panjang agar tetap rapi di mobile.',
                    ],
                ],
                'operator-informasi.articles.' => [
                    'label' => 'Artikel Kampus',
                    'title' => 'Gunakan kategori, slug, dan workflow publish secara benar',
                    'description' => 'Artikel publik harus punya struktur yang rapi agar mudah dibaca dan dibagikan.',
                    'quick_steps' => [
                        'Pilih kategori artikel yang tepat.',
                        'Isi slug, meta title, dan meta description.',
                        'Gunakan draft, scheduled, atau published sesuai tahap kerja.',
                    ],
                    'ai_suggestions' => [
                        'Jadwalkan publish untuk konten yang akan tayang pada tanggal tertentu, jangan langsung publish kalau masih menunggu persetujuan.',
                    ],
                ],
            ],
        ];
    }

    private function contacts(User $user, string $role): array
    {
        $contacts = [];

        if ($role === 'mahasiswa' && $user->mahasiswa) {
            $mahasiswa = $user->mahasiswa;

            if ($mahasiswa->dosenWali) {
                $contacts[] = [
                    'label' => 'Dosen Wali',
                    'name' => $mahasiswa->dosenWali->nama_lengkap_dengan_gelar ?: $mahasiswa->dosenWali->nama,
                    'title' => 'Pendamping akademik utama',
                    'email' => $mahasiswa->dosenWali->user?->email,
                    'phone' => $mahasiswa->dosenWali->user?->phone,
                    'url' => route('directory.dosen.show', $mahasiswa->dosenWali),
                ];
            }

            if ($mahasiswa->programStudi?->kaprodi) {
                $contacts[] = [
                    'label' => 'Ketua Prodi',
                    'name' => $mahasiswa->programStudi->kaprodi->nama_lengkap_dengan_gelar ?: $mahasiswa->programStudi->kaprodi->nama,
                    'title' => $mahasiswa->programStudi->nama_prodi,
                    'email' => $mahasiswa->programStudi->kaprodi->user?->email,
                    'phone' => $mahasiswa->programStudi->kaprodi->user?->phone,
                    'url' => route('directory.dosen.show', $mahasiswa->programStudi->kaprodi),
                ];
            }
        }

        if ($role === 'dosen' && $user->dosen?->programStudi?->kaprodi) {
            $kaprodi = $user->dosen->programStudi->kaprodi;

            $contacts[] = [
                'label' => 'Koordinasi Prodi',
                'name' => $kaprodi->nama_lengkap_dengan_gelar ?: $kaprodi->nama,
                'title' => $user->dosen->programStudi->nama_prodi,
                'email' => $kaprodi->user?->email,
                'phone' => $kaprodi->user?->phone,
                'url' => route('directory.dosen.show', $kaprodi),
            ];
        }

        $baak = $this->publicStaffByRole('baak');
        if ($baak) {
            $contacts[] = [
                'label' => 'Kontak BAAK',
                'name' => $baak->display_name ?: $baak->user?->name ?: 'BAAK',
                'title' => $baak->jabatan ?: 'Administrasi Akademik',
                'email' => $baak->contact_email ?: $baak->user?->email,
                'phone' => $baak->contact_phone ?: $baak->user?->phone,
                'url' => route('directory.staff.show', $baak),
            ];
        }

        $superadmin = $this->publicStaffByRole('superadmin');
        if ($superadmin) {
            $contacts[] = [
                'label' => 'Kontak Sistem',
                'name' => $superadmin->display_name ?: $superadmin->user?->name ?: 'Superadmin',
                'title' => $superadmin->jabatan ?: 'Administrator Sistem',
                'email' => $superadmin->contact_email ?: $superadmin->user?->email,
                'phone' => $superadmin->contact_phone ?: $superadmin->user?->phone,
                'url' => route('directory.staff.show', $superadmin),
            ];
        }

        $campusLeader = $this->campusLeaderContact();
        if ($campusLeader) {
            $contacts[] = $campusLeader;
        }

        return collect($contacts)
            ->filter(fn ($contact) => filled($contact['name'] ?? null))
            ->unique(fn ($contact) => ($contact['label'] ?? '') . '|' . ($contact['name'] ?? ''))
            ->values()
            ->all();
    }

    private function publicStaffByRole(string $role): ?StaffProfile
    {
        return StaffProfile::with('user')
            ->whereHas('user.roles', fn ($query) => $query->where('name', $role))
            ->where('is_public_contact', true)
            ->orderByDesc('is_primary_contact')
            ->first();
    }

    private function campusLeaderContact(): ?array
    {
        $leaderProfile = StaffProfile::with('user')
            ->where('is_public_contact', true)
            ->where(function ($query) {
                $query->whereRaw('LOWER(jabatan) like ?', ['%ketua stiks%'])
                    ->orWhereRaw('LOWER(jabatan) like ?', ['%rektor%'])
                    ->orWhereRaw('LOWER(jabatan) like ?', ['%direktur%'])
                    ->orWhereRaw('LOWER(jabatan) like ?', ['%ketua%']);
            })
            ->orderByDesc('is_primary_contact')
            ->first();

        if ($leaderProfile) {
            return [
                'label' => 'Pimpinan Kampus',
                'name' => $leaderProfile->display_name ?: $leaderProfile->user?->name ?: 'Pimpinan Kampus',
                'title' => $leaderProfile->jabatan ?: 'Pimpinan Kampus',
                'email' => $leaderProfile->contact_email ?: $leaderProfile->user?->email,
                'phone' => $leaderProfile->contact_phone ?: $leaderProfile->user?->phone,
                'url' => route('directory.staff.show', $leaderProfile),
            ];
        }

        $campusLeaderName = AppSetting::value('campus_leader_name');

        if (! $campusLeaderName) {
            return null;
        }

        return [
            'label' => 'Pimpinan Kampus',
            'name' => $campusLeaderName,
            'title' => AppSetting::value('campus_leader_title') ?: 'Pimpinan Kampus',
            'email' => AppSetting::value('campus_leader_email'),
            'phone' => AppSetting::value('campus_leader_phone'),
            'url' => route('directory.campus-leader.show'),
        ];
    }
}
