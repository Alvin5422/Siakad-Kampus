@php
    $mahasiswa = $user->mahasiswa;
    $dosen = $user->dosen;
    $staff = $user->staffProfile;
    $role = $user->primary_role;
    $photoPath = $user->profile_photo;
    $profileMeta = $mahasiswa?->profile_data ?? $dosen?->profile_data ?? $staff?->profile_data ?? [];
    $mahasiswaDocuments = data_get($mahasiswa?->profile_data, 'documents', []);
    $dosenDocuments = data_get($dosen?->profile_data, 'documents', []);
    $staffDocuments = data_get($staff?->profile_data, 'documents', []);
    $layout = match ($role) {
        'mahasiswa' => 'layouts.mahasiswa',
        'dosen' => 'layouts.dosen',
        'baak' => 'layouts.baak',
        'superadmin' => 'layouts.superadmin',
        'operator_informasi' => 'layouts.operator-informasi',
        default => 'layouts.app',
    };
@endphp

@extends($layout)

@section('title', 'Profil Saya')

@section('content')

    <div class="py-8 px-6">
        <div class="mx-auto max-w-7xl space-y-6">
            <section class="rounded-3xl bg-gradient-to-r from-slate-950 via-emerald-900 to-amber-500 p-6 text-white shadow-xl">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm text-emerald-100">Profil Terintegrasi SIAKAD</p>
                        <h1 class="mt-2 text-3xl font-extrabold">Biodata {{ strtoupper($role ?? 'PENGGUNA') }}</h1>
                        <p class="mt-2 text-sm text-emerald-100">
                            Lengkapi biodata, foto profil, kontak, dan informasi akademik agar terhubung di seluruh modul kampus.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-center">
                        <p class="text-xs uppercase tracking-wider text-emerald-100">Role Aktif</p>
                        <p class="mt-1 text-2xl font-bold">{{ strtoupper($role ?? 'USER') }}</p>
                    </div>
                </div>
            </section>

            @if (session('status') === 'profile-updated')
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
                    Profil berhasil diperbarui.
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <section class="space-y-6 xl:col-span-1">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex flex-col items-center text-center">
                            <div class="flex h-36 w-36 items-center justify-center overflow-hidden rounded-3xl bg-slate-100 text-4xl font-extrabold text-slate-500 dark:bg-slate-800 dark:text-slate-200">
                                @if($photoPath)
                                    <img src="{{ asset('storage/' . $photoPath) }}" alt="Foto Profil" class="h-full w-full object-cover">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                @endif
                            </div>

                            <h2 class="mt-4 text-xl font-bold text-slate-800 dark:text-white">{{ $user->name }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ strtoupper($role ?? 'USER') }}</p>

                            <div class="mt-4 w-full space-y-3 text-left text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Email</span>
                                    <div class="text-right">
                                        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $user->email }}</span>
                                        <p class="mt-1 text-xs {{ $user->email_verified_at ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">WhatsApp Aktif</span>
                                    <div class="text-right">
                                        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $user->phone ?: '-' }}</span>
                                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                            Digunakan sebagai kontak aktif kampus.
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Login Terakhir</span>
                                    <span class="font-medium text-slate-700 dark:text-slate-200">{{ $user->last_login_at?->format('d M Y H:i') ?: 'Belum pernah' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($mahasiswa)
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Kontak Akademik</h3>
                            <div class="mt-4 space-y-4 text-sm">
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                                    <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Dosen Wali</p>
                                    <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->dosenWali?->nama_lengkap_dengan_gelar ?? $mahasiswa->dosenWali?->nama ?? 'Belum ditetapkan' }}</p>
                                    <p class="text-slate-500 dark:text-slate-400">{{ $mahasiswa->dosenWali?->user?->email ?? '-' }}</p>
                                </div>
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                                    <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Ketua Program Studi</p>
                                    <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->programStudi?->kaprodi?->nama_lengkap_dengan_gelar ?? $mahasiswa->programStudi?->kaprodi?->nama ?? 'Belum ditetapkan' }}</p>
                                    <p class="text-slate-500 dark:text-slate-400">{{ $mahasiswa->programStudi?->kaprodi?->user?->email ?? '-' }}</p>
                                </div>
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                                    <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Pimpinan Kampus</p>
                                    <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $campusContact['campus_leader_name'] ?: 'Belum diatur' }}</p>
                                    <p class="text-slate-500 dark:text-slate-400">{{ $campusContact['campus_leader_title'] ?: '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        @method('patch')

                        <div>
                            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Akun & Keamanan</h2>
                            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Username</label>
                                    <input type="text" name="username" value="{{ old('username', $user->username) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Email Resmi</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nomor HP</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Gunakan nomor WhatsApp aktif sebagai kontak utama yang mudah dihubungi kampus.</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Email Pemulihan</label>
                                    <input type="email" name="recovery_email" value="{{ old('recovery_email', $user->recovery_email) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nomor HP Pemulihan</label>
                                    <input type="text" name="recovery_phone" value="{{ old('recovery_phone', $user->recovery_phone) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Foto Profil</label>
                                    <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Gunakan JPG/PNG maksimal 1 MB dengan latar formal dan wajah jelas.</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                                        <input type="checkbox" name="two_factor_enabled" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" @checked(old('two_factor_enabled', $user->two_factor_enabled))>
                                        <span>Aktifkan indikator Two-Factor Authentication</span>
                                    </label>
                                </div>
                            </div>

                        </div>

                        @if($mahasiswa)
                            <div class="border-t border-slate-200 pt-8 dark:border-slate-800">
                                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Biodata Mahasiswa</h2>
                                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">NIM</label><input type="text" value="{{ $mahasiswa->nim }}" class="mt-1 w-full rounded-xl border-slate-300 bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white" disabled></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Panggilan</label><input type="text" name="mahasiswa[nama_panggilan]" value="{{ old('mahasiswa.nama_panggilan', $mahasiswa->nama_panggilan) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tempat Lahir</label><input type="text" name="mahasiswa[tempat_lahir]" value="{{ old('mahasiswa.tempat_lahir', $mahasiswa->tempat_lahir) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Lahir</label><input type="date" name="mahasiswa[tanggal_lahir]" value="{{ old('mahasiswa.tanggal_lahir', optional($mahasiswa->tanggal_lahir)->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jenis Kelamin</label><input type="text" name="mahasiswa[jenis_kelamin]" value="{{ old('mahasiswa.jenis_kelamin', $mahasiswa->jenis_kelamin) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Agama</label><input type="text" name="mahasiswa[agama]" value="{{ old('mahasiswa.agama', $mahasiswa->agama) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Email Kampus</label><input type="email" name="mahasiswa[email_kampus]" value="{{ old('mahasiswa.email_kampus', $mahasiswa->email_kampus) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Dosen Wali</label><select name="mahasiswa[dosen_wali_id]" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"><option value="">Pilih Dosen Wali</option>@foreach($availableDosenWali as $item)<option value="{{ $item->id }}" @selected((string) old('mahasiswa.dosen_wali_id', $mahasiswa->dosen_wali_id) === (string) $item->id)>{{ $item->nama_lengkap_dengan_gelar ?: $item->nama }}</option>@endforeach</select></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">NIK / KTP</label><input type="text" name="mahasiswa[profile_data][nik]" value="{{ old('mahasiswa.profile_data.nik', $profileMeta['nik'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nomor KK</label><input type="text" name="mahasiswa[profile_data][nomor_kk]" value="{{ old('mahasiswa.profile_data.nomor_kk', $profileMeta['nomor_kk'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Alamat Domisili</label><textarea name="mahasiswa[profile_data][alamat_domisili]" rows="3" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('mahasiswa.profile_data.alamat_domisili', $profileMeta['alamat_domisili'] ?? '') }}</textarea></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Kontak Darurat</label><input type="text" name="mahasiswa[profile_data][kontak_darurat_nama]" value="{{ old('mahasiswa.profile_data.kontak_darurat_nama', $profileMeta['kontak_darurat_nama'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">HP Darurat</label><input type="text" name="mahasiswa[profile_data][kontak_darurat_phone]" value="{{ old('mahasiswa.profile_data.kontak_darurat_phone', $profileMeta['kontak_darurat_phone'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Ayah</label><input type="text" name="mahasiswa[profile_data][ayah_nama]" value="{{ old('mahasiswa.profile_data.ayah_nama', $profileMeta['ayah_nama'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Ibu</label><input type="text" name="mahasiswa[profile_data][ibu_nama]" value="{{ old('mahasiswa.profile_data.ibu_nama', $profileMeta['ibu_nama'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Penghasilan Orang Tua</label><input type="text" name="mahasiswa[profile_data][penghasilan_orangtua]" value="{{ old('mahasiswa.profile_data.penghasilan_orangtua', $profileMeta['penghasilan_orangtua'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jumlah Tanggungan</label><input type="text" name="mahasiswa[profile_data][jumlah_tanggungan]" value="{{ old('mahasiswa.profile_data.jumlah_tanggungan', $profileMeta['jumlah_tanggungan'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">LinkedIn</label><input type="text" name="mahasiswa[profile_data][linkedin]" value="{{ old('mahasiswa.profile_data.linkedin', $profileMeta['linkedin'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">GitHub / Portofolio</label><input type="text" name="mahasiswa[profile_data][github]" value="{{ old('mahasiswa.profile_data.github', $profileMeta['github'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                </div>

                                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-800/60">
                                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Dokumen Pendukung Mahasiswa</h3>
                                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Scan KTP</label>
                                            <input type="file" name="mahasiswa[documents][ktp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($mahasiswaDocuments['ktp_scan']))
                                                <a href="{{ asset('storage/' . $mahasiswaDocuments['ktp_scan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Scan KK</label>
                                            <input type="file" name="mahasiswa[documents][kk_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($mahasiswaDocuments['kk_scan']))
                                                <a href="{{ asset('storage/' . $mahasiswaDocuments['kk_scan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Ijazah Terakhir</label>
                                            <input type="file" name="mahasiswa[documents][ijazah_terakhir]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($mahasiswaDocuments['ijazah_terakhir']))
                                                <a href="{{ asset('storage/' . $mahasiswaDocuments['ijazah_terakhir']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Sertifikat Pendukung</label>
                                            <input type="file" name="mahasiswa[documents][sertifikat_pendukung]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($mahasiswaDocuments['sertifikat_pendukung']))
                                                <a href="{{ asset('storage/' . $mahasiswaDocuments['sertifikat_pendukung']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($dosen)
                            <div class="border-t border-slate-200 pt-8 dark:border-slate-800">
                                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Biodata Dosen</h2>
                                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Gelar Depan</label><input type="text" name="dosen[gelar_depan]" value="{{ old('dosen.gelar_depan', $dosen->gelar_depan) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Gelar Belakang</label><input type="text" name="dosen[gelar_belakang]" value="{{ old('dosen.gelar_belakang', $dosen->gelar_belakang) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Tanpa Gelar</label><input type="text" name="dosen[nama_tanpa_gelar]" value="{{ old('dosen.nama_tanpa_gelar', $dosen->nama_tanpa_gelar) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">NIDN / Kode</label><input type="text" value="{{ $dosen->nidn ?: $dosen->kode_dosen }}" class="mt-1 w-full rounded-xl border-slate-300 bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white" disabled></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tempat Lahir</label><input type="text" name="dosen[tempat_lahir]" value="{{ old('dosen.tempat_lahir', $dosen->tempat_lahir) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Lahir</label><input type="date" name="dosen[tanggal_lahir]" value="{{ old('dosen.tanggal_lahir', optional($dosen->tanggal_lahir)->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jenis Kelamin</label><input type="text" name="dosen[jenis_kelamin]" value="{{ old('dosen.jenis_kelamin', $dosen->jenis_kelamin) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Agama</label><input type="text" name="dosen[agama]" value="{{ old('dosen.agama', $dosen->agama) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Status Kepegawaian</label><input type="text" name="dosen[status_kepegawaian]" value="{{ old('dosen.status_kepegawaian', $dosen->status_kepegawaian) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jabatan Akademik</label><input type="text" name="dosen[jabatan_akademik]" value="{{ old('dosen.jabatan_akademik', $dosen->jabatan_akademik) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Pangkat / Golongan</label><input type="text" name="dosen[pangkat_golongan]" value="{{ old('dosen.pangkat_golongan', $dosen->pangkat_golongan) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Status Aktif</label><input type="text" name="dosen[status_aktif]" value="{{ old('dosen.status_aktif', $dosen->status_aktif) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Bidang Keahlian</label><input type="text" name="dosen[profile_data][bidang_keahlian]" value="{{ old('dosen.profile_data.bidang_keahlian', $profileMeta['bidang_keahlian'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Sertifikasi Profesional</label><input type="text" name="dosen[profile_data][sertifikasi]" value="{{ old('dosen.profile_data.sertifikasi', $profileMeta['sertifikasi'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Google Scholar</label><input type="text" name="dosen[profile_data][google_scholar]" value="{{ old('dosen.profile_data.google_scholar', $profileMeta['google_scholar'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">SINTA / Scopus / ORCID</label><input type="text" name="dosen[profile_data][academic_ids]" value="{{ old('dosen.profile_data.academic_ids', $profileMeta['academic_ids'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                </div>

                                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-800/60">
                                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Dokumen Pendukung Dosen</h3>
                                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Scan KTP</label>
                                            <input type="file" name="dosen[documents][ktp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($dosenDocuments['ktp_scan']))
                                                <a href="{{ asset('storage/' . $dosenDocuments['ktp_scan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Scan NPWP</label>
                                            <input type="file" name="dosen[documents][npwp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($dosenDocuments['npwp_scan']))
                                                <a href="{{ asset('storage/' . $dosenDocuments['npwp_scan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Ijazah S1-S3</label>
                                            <input type="file" name="dosen[documents][ijazah_terakhir]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($dosenDocuments['ijazah_terakhir']))
                                                <a href="{{ asset('storage/' . $dosenDocuments['ijazah_terakhir']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Sertifikat Dosen / Pelatihan</label>
                                            <input type="file" name="dosen[documents][sertifikat_dosen]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($dosenDocuments['sertifikat_dosen']))
                                                <a href="{{ asset('storage/' . $dosenDocuments['sertifikat_dosen']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($role === 'baak' || $role === 'superadmin')
                            <div class="border-t border-slate-200 pt-8 dark:border-slate-800">
                                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Profil {{ strtoupper($role) }}</h2>
                                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">ID Pegawai / Kode Admin</label><input type="text" name="staff[staff_code]" value="{{ old('staff.staff_code', $staff?->staff_code) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Tampilan Formal</label><input type="text" name="staff[display_name]" value="{{ old('staff.display_name', $staff?->display_name ?: $user->name) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tempat Lahir</label><input type="text" name="staff[tempat_lahir]" value="{{ old('staff.tempat_lahir', $staff?->tempat_lahir) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Lahir</label><input type="date" name="staff[tanggal_lahir]" value="{{ old('staff.tanggal_lahir', optional($staff?->tanggal_lahir)->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jenis Kelamin</label><input type="text" name="staff[jenis_kelamin]" value="{{ old('staff.jenis_kelamin', $staff?->jenis_kelamin) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Agama</label><input type="text" name="staff[agama]" value="{{ old('staff.agama', $staff?->agama) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jabatan</label><input type="text" name="staff[jabatan]" value="{{ old('staff.jabatan', $staff?->jabatan) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Unit Kerja</label><input type="text" name="staff[unit_kerja]" value="{{ old('staff.unit_kerja', $staff?->unit_kerja) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Status Kepegawaian</label><input type="text" name="staff[status_kepegawaian]" value="{{ old('staff.status_kepegawaian', $staff?->status_kepegawaian) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Email Kontak Publik</label><input type="email" name="staff[contact_email]" value="{{ old('staff.contact_email', $staff?->contact_email ?: $user->email) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">HP Kontak Publik</label><input type="text" name="staff[contact_phone]" value="{{ old('staff.contact_phone', $staff?->contact_phone ?: $user->phone) }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Kontak Darurat</label><input type="text" name="staff[profile_data][kontak_darurat]" value="{{ old('staff.profile_data.kontak_darurat', $profileMeta['kontak_darurat'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Kompetensi Utama</label><input type="text" name="staff[profile_data][kompetensi]" value="{{ old('staff.profile_data.kompetensi', $profileMeta['kompetensi'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
                                    <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700 dark:text-slate-300">Catatan Peran Sistem</label><textarea name="staff[profile_data][peran_sistem]" rows="3" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('staff.profile_data.peran_sistem', $profileMeta['peran_sistem'] ?? '') }}</textarea></div>
                                </div>

                                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-800/60">
                                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Dokumen Pendukung {{ strtoupper($role) }}</h3>
                                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Scan KTP</label>
                                            <input type="file" name="staff[documents][ktp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($staffDocuments['ktp_scan']))
                                                <a href="{{ asset('storage/' . $staffDocuments['ktp_scan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">SK Pengangkatan / Penugasan</label>
                                            <input type="file" name="staff[documents][sk_pengangkatan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($staffDocuments['sk_pengangkatan']))
                                                <a href="{{ asset('storage/' . $staffDocuments['sk_pengangkatan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Dokumen Kerahasiaan / Tugas</label>
                                            <input type="file" name="staff[documents][dokumen_tugas]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($staffDocuments['dokumen_tugas']))
                                                <a href="{{ asset('storage/' . $staffDocuments['dokumen_tugas']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Sertifikat Pelatihan</label>
                                            <input type="file" name="staff[documents][sertifikat_pelatihan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                            @if(! empty($staffDocuments['sertifikat_pelatihan']))
                                                <a href="{{ asset('storage/' . $staffDocuments['sertifikat_pelatihan']) }}" target="_blank" class="mt-2 inline-block text-sm font-medium text-emerald-700">Lihat dokumen saat ini</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end">
                            <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700">
                                Simpan Profil
                            </button>
                        </div>
                    </form>

                    <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-500/20 dark:bg-amber-500/10">
                        <h3 class="text-base font-bold text-amber-900 dark:text-amber-100">Verifikasi Email untuk Reset Password</h3>
                        <p class="mt-2 text-sm text-amber-800 dark:text-amber-100/90">
                            Email utama harus diverifikasi terlebih dahulu agar bisa dipakai untuk reset password berbasis OTP. Jika email tidak bisa diakses, gunakan fallback reset password melalui superadmin.
                        </p>

                        <div class="mt-4">
                            <div class="rounded-2xl border border-amber-200 bg-white/70 p-4 dark:border-amber-500/20 dark:bg-slate-900/50">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-bold text-slate-800 dark:text-white">Verifikasi Email Utama</p>
                                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                                    </div>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->email_verified_at ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum' }}
                                    </span>
                                </div>

                                <form method="POST" action="{{ route('profile.contact-otp.send') }}" class="mt-4">
                                    @csrf
                                    <input type="hidden" name="channel" value="email">
                                    <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                                        Kirim OTP ke Email
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('profile.contact-otp.verify') }}" class="mt-3 space-y-3">
                                    @csrf
                                    <input type="hidden" name="channel" value="email">
                                    <div>
                                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Masukkan OTP Email</label>
                                        <input type="text" name="otp_code" inputmode="numeric" maxlength="6" placeholder="6 digit kode OTP" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    </div>
                                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                                        Verifikasi Email
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
