<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\StaffProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileDirectoryController extends Controller
{
    public function mahasiswa(Request $request, Mahasiswa $mahasiswa): View
    {
        $mahasiswa->loadMissing(['programStudi.kaprodi.user', 'dosenWali.user']);

        return view('directory.show', [
            'viewer' => $request->user(),
            'type' => 'mahasiswa',
            'title' => 'Profil Mahasiswa Internal',
            'profile' => [
                'name' => $mahasiswa->nama,
                'subtitle' => 'Mahasiswa ' . ($mahasiswa->programStudi?->nama_prodi ?: 'Internal Kampus'),
                'photo' => $mahasiswa->user?->profile_photo,
                'email' => $mahasiswa->email_kampus ?: $mahasiswa->user?->email,
                'phone' => $mahasiswa->user?->phone,
                'meta' => [
                    'NIM' => $mahasiswa->nim,
                    'Program Studi' => $mahasiswa->programStudi?->nama_prodi ?: '-',
                    'Fakultas' => $mahasiswa->programStudi?->fakultas ?: '-',
                    'Angkatan' => $mahasiswa->angkatan ?: '-',
                    'Status Akademik' => ucfirst($mahasiswa->status ?: '-'),
                    'Dosen Wali' => $mahasiswa->dosenWali?->nama_lengkap_dengan_gelar ?: ($mahasiswa->dosenWali?->nama ?: '-'),
                ],
                'description' => 'Profil mahasiswa internal membantu dosen, BAAK, dan admin kampus melihat identitas akademik inti secara cepat dan aman.',
                'links' => [
                    'GitHub / Portofolio' => data_get($mahasiswa->profile_data, 'github'),
                    'LinkedIn' => data_get($mahasiswa->profile_data, 'linkedin'),
                ],
            ],
        ]);
    }

    public function dosen(Request $request, Dosen $dosen): View
    {
        $dosen->loadMissing('programStudi');

        return view('directory.show', [
            'viewer' => $request->user(),
            'type' => 'dosen',
            'title' => 'Profil Dosen',
            'profile' => [
                'name' => $dosen->nama_lengkap_dengan_gelar ?: $dosen->nama,
                'subtitle' => $dosen->jabatan_akademik ?: 'Dosen',
                'photo' => $dosen->user?->profile_photo,
                'email' => $dosen->user?->email,
                'phone' => $dosen->user?->phone,
                'meta' => [
                    'Program Studi' => $dosen->programStudi?->nama_prodi ?: '-',
                    'Fakultas' => $dosen->programStudi?->fakultas ?: '-',
                    'NIDN / Kode' => $dosen->nidn ?: ($dosen->kode_dosen ?: '-'),
                    'Status Kepegawaian' => $dosen->status_kepegawaian ?: '-',
                    'Bidang Keahlian' => data_get($dosen->profile_data, 'bidang_keahlian', '-'),
                ],
                'description' => 'Profil ringkas ini membantu mahasiswa dan civitas kampus mengetahui dosen pengampu, pembimbing, atau kaprodi secara cepat.',
                'links' => [
                    'Google Scholar' => data_get($dosen->profile_data, 'google_scholar'),
                    'Identitas Akademik' => data_get($dosen->profile_data, 'academic_ids'),
                ],
            ],
        ]);
    }

    public function staff(Request $request, StaffProfile $staffProfile): View
    {
        abort_unless($staffProfile->user && $staffProfile->user->hasAnyRole(['baak', 'superadmin']), 404);

        return view('directory.show', [
            'viewer' => $request->user(),
            'type' => 'staff',
            'title' => 'Profil Kontak Kampus',
            'profile' => [
                'name' => $staffProfile->display_name ?: $staffProfile->user->name,
                'subtitle' => $staffProfile->jabatan ?: strtoupper($staffProfile->user->primary_role ?? 'STAFF'),
                'photo' => $staffProfile->photo_path ?: $staffProfile->user->profile_photo,
                'email' => $staffProfile->contact_email ?: $staffProfile->user->email,
                'phone' => $staffProfile->contact_phone ?: $staffProfile->user->phone,
                'meta' => [
                    'Unit Kerja' => $staffProfile->unit_kerja ?: '-',
                    'Kode Pegawai' => $staffProfile->staff_code ?: '-',
                    'Status Kepegawaian' => $staffProfile->status_kepegawaian ?: '-',
                    'Role Sistem' => strtoupper($staffProfile->user->primary_role ?? 'STAFF'),
                    'Kompetensi' => data_get($staffProfile->profile_data, 'kompetensi', '-'),
                ],
                'description' => 'Gunakan kontak ini untuk bantuan administrasi akademik atau kendala akses sistem sesuai peran yang sedang ditampilkan.',
                'links' => [],
            ],
        ]);
    }

    public function campusLeader(Request $request): View
    {
        AppSetting::ensureDefaults();

        return view('directory.show', [
            'viewer' => $request->user(),
            'type' => 'campus-leader',
            'title' => 'Pimpinan Kampus',
            'profile' => [
                'name' => AppSetting::value('campus_leader_name') ?: 'Belum diatur',
                'subtitle' => AppSetting::value('campus_leader_title') ?: 'Pimpinan Kampus',
                'photo' => null,
                'email' => AppSetting::value('campus_leader_email'),
                'phone' => AppSetting::value('campus_leader_phone'),
                'meta' => [
                    'Institusi' => AppSetting::value('campus_name') ?: '-',
                    'Kontak Email' => AppSetting::value('campus_leader_email') ?: '-',
                    'Kontak Telepon' => AppSetting::value('campus_leader_phone') ?: '-',
                ],
                'description' => 'Informasi pimpinan kampus ditampilkan untuk memperjelas struktur koordinasi dan penanggung jawab akademik di institusi.',
                'links' => [],
            ],
        ]);
    }
}
