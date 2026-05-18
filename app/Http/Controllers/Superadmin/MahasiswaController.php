<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use App\Support\SimpleSpreadsheetReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $programStudiId = $request->get('program_studi_id');
        $jenisMahasiswa = $request->get('jenis_mahasiswa');
        $archived = $request->boolean('archived');

        $query = Mahasiswa::with(['user', 'programStudi']);

        if ($archived) {
            $query->whereHas('user', function ($builder) {
                $builder->where('status', User::STATUS_SUSPENDED)
                    ->where('is_active', false);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', '%' . $search . '%')
                    ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($programStudiId) {
            $query->where('program_studi_id', $programStudiId);
        }

        if ($jenisMahasiswa) {
            $query->where('jenis_mahasiswa', $jenisMahasiswa);
        }

        $mahasiswas = $query->latest()->paginate(10)->withQueryString();

        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        $totalMahasiswa = Mahasiswa::count();
        $mahasiswaAktif = Mahasiswa::where('status', 'aktif')->count();
        $mahasiswaHariIni = Mahasiswa::whereDate('created_at', today())->count();

        return view('superadmin.mahasiswa.index', compact(
            'mahasiswas',
            'programStudis',
            'totalMahasiswa',
            'mahasiswaAktif',
            'mahasiswaHariIni',
            'search',
            'status',
            'programStudiId',
            'jenisMahasiswa',
            'archived'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_studi_id' => 'required|exists:program_studis,id',
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required|string|max:255',
            'angkatan' => 'required|string|max:10',
            'status' => 'required|in:aktif,cuti,lulus,nonaktif',
            'jenis_mahasiswa' => 'required|in:reguler,rpl',
            'create_login' => 'nullable|boolean',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'nullable|min:8',
            'documents.ktp_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.kk_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.ijazah_terakhir' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'documents.sertifikat_pendukung' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ]);

        $createLogin = $request->boolean('create_login');

        if ($createLogin) {
            $request->validate([
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8',
            ]);
        }

        DB::transaction(function () use ($validated, $request) {
            $user = null;

            if (! empty($validated['create_login'])) {
                $user = $this->createAcademicUser(
                    $validated['nama'],
                    $validated['email'],
                    $validated['password'],
                    'mahasiswa'
                );
            }

            $mahasiswa = Mahasiswa::create([
                'user_id' => $user?->id,
                'program_studi_id' => $validated['program_studi_id'],
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'angkatan' => $validated['angkatan'],
                'status' => $validated['status'],
                'jenis_mahasiswa' => $validated['jenis_mahasiswa'],
                'profile_data' => [
                    'documents' => $this->storeProfileDocuments(
                        $request,
                        'documents',
                        [],
                        'mahasiswa-documents'
                    ),
                ],
            ]);

            activityLog(
                'student-add',
                'Mahasiswa ' . $mahasiswa->nama . ' ditambahkan',
                (! empty($validated['create_login']) ? 'Data mahasiswa dan akun login' : 'Profil mahasiswa')
                . ' baru berhasil dibuat oleh ' . Auth::user()?->name,
                'success'
            );
        });

        return back()->with('success', $createLogin
            ? 'Mahasiswa berhasil ditambahkan beserta akun login.'
            : 'Profil mahasiswa berhasil ditambahkan tanpa akun login.');
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'program_studi_id' => 'required|exists:program_studis,id',
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:255',
            'angkatan' => 'required|string|max:10',
            'status' => 'required|in:aktif,cuti,lulus,nonaktif',
            'jenis_mahasiswa' => 'required|in:reguler,rpl',
            'email' => 'nullable|email|unique:users,email,' . $mahasiswa->user_id,
            'password' => 'nullable|min:8',
            'documents.ktp_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.kk_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.ijazah_terakhir' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'documents.sertifikat_pendukung' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ]);

        DB::transaction(function () use ($validated, $mahasiswa, $request) {
            if ($mahasiswa->user) {
                $mahasiswa->user->update([
                    'name' => $validated['nama'],
                    'email' => $validated['email'] ?: $mahasiswa->user->email,
                ]);

                if (! empty($validated['password'])) {
                    $mahasiswa->user->update([
                        'password' => $validated['password'],
                    ]);
                }
            }

            $mahasiswa->update([
                'program_studi_id' => $validated['program_studi_id'],
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'angkatan' => $validated['angkatan'],
                'status' => $validated['status'],
                'jenis_mahasiswa' => $validated['jenis_mahasiswa'],
                'profile_data' => array_merge($mahasiswa->profile_data ?? [], [
                    'documents' => $this->storeProfileDocuments(
                        $request,
                        'documents',
                        data_get($mahasiswa->profile_data, 'documents', []),
                        'mahasiswa-documents'
                    ),
                ]),
            ]);

            activityLog(
                'student-edit',
                'Mahasiswa ' . $mahasiswa->nama . ' diperbarui',
                'Data mahasiswa diperbarui oleh ' . Auth::user()?->name,
                'info'
            );
        });

        return back()->with('success', 'Mahasiswa berhasil diperbarui.');
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx'],
            'create_login' => ['nullable', 'boolean'],
        ]);

        $rows = SimpleSpreadsheetReader::read($request->file('file'));
        $createLogin = $request->boolean('create_login');
        $result = ['profiles' => 0, 'accounts' => 0];

        DB::transaction(function () use ($rows, $createLogin, &$result) {
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $nim = trim((string) ($row['nim'] ?? ''));
                $nama = trim((string) ($row['nama'] ?? ''));
                $kodeProdi = trim((string) ($row['program_studi_kode'] ?? ''));
                $angkatan = trim((string) ($row['angkatan'] ?? ''));

                if ($nim === '' || $nama === '' || $kodeProdi === '' || $angkatan === '') {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Baris {$rowNumber} wajib memiliki nim, nama, program_studi_kode, dan angkatan.",
                    ]);
                }

                $programStudi = ProgramStudi::where('kode_prodi', $kodeProdi)->first();

                if (! $programStudi) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Program studi dengan kode {$kodeProdi} pada baris {$rowNumber} tidak ditemukan.",
                    ]);
                }

                $mahasiswa = Mahasiswa::updateOrCreate(
                    ['nim' => $nim],
                    [
                        'program_studi_id' => $programStudi->id,
                        'nama' => $nama,
                        'angkatan' => $angkatan,
                        'status' => $this->normalizeMahasiswaStatus($row['status'] ?? null),
                        'jenis_mahasiswa' => $this->normalizeJenisMahasiswa($row['jenis_mahasiswa'] ?? null),
                        'profile_data' => $this->buildImportedMahasiswaProfileData($row),
                    ]
                );

                $result['profiles']++;

                if ($createLogin && ! $mahasiswa->user_id) {
                    $email = $row['email'] ?? $this->generateUniqueAcademicEmail($nim, 'mahasiswa');
                    $password = $row['password'] ?? $this->defaultGeneratedPassword('mahasiswa', $nim);

                    $user = $this->createAcademicUser($nama, $email, $password, 'mahasiswa');
                    $mahasiswa->update(['user_id' => $user->id]);
                    $result['accounts']++;
                }
            }

            activityLog(
                'student-import',
                'Import mahasiswa dijalankan',
                'Import profil mahasiswa diproses oleh ' . Auth::user()?->name,
                'success'
            );
        });

        $message = $result['profiles'] . ' profil mahasiswa berhasil diimport.';

        if ($createLogin) {
            $message .= ' ' . $result['accounts'] . ' akun login otomatis dibuat.';
        }

        return back()->with('success', $message);
    }

    public function generateAccount(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->user_id) {
            return back()->with('error', 'Mahasiswa ini sudah memiliki akun login.');
        }

        $user = DB::transaction(function () use ($mahasiswa) {
            $identifier = $mahasiswa->nim;
            $email = $this->generateUniqueAcademicEmail($identifier, 'mahasiswa');
            $password = $this->defaultGeneratedPassword('mahasiswa', $identifier);
            $user = $this->createAcademicUser($mahasiswa->nama, $email, $password, 'mahasiswa');

            $mahasiswa->update(['user_id' => $user->id]);

            activityLog(
                'student-account-generate',
                'Akun login mahasiswa dibuat',
                'Akun otomatis dibuat untuk ' . $mahasiswa->nama . ' oleh ' . Auth::user()?->name,
                'success'
            );

            return ['user' => $user, 'password' => $password];
        });

        return back()->with('success', 'Akun login mahasiswa berhasil dibuat. Email: '
            . $user['user']->email . ' | Password awal: ' . $user['password']);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        DB::transaction(function () use ($mahasiswa) {
            $nama = $mahasiswa->nama;
            $user = $mahasiswa->user;
            $mahasiswa->loadMissing('programStudi');

            if ($user) {
                $notes = trim((string) $user->admin_notes);
                $archiveNote = 'Diarsipkan dari modul mahasiswa pada ' . now()->format('d-m-Y H:i');

                $user->syncRoles([$user->primary_role ?? 'mahasiswa']);
                $user->update([
                    'is_active' => false,
                    'status' => User::STATUS_SUSPENDED,
                    'admin_notes' => $notes !== '' ? $notes . PHP_EOL . $archiveNote : $archiveNote,
                ]);
            }

            activityLog(
                'student-archive',
                'Mahasiswa ' . $nama . ' diarsipkan',
                'Akun mahasiswa dinonaktifkan tanpa menghapus data akademik oleh ' . Auth::user()?->name,
                'warning'
            );
        });

        return back()->with('success', 'Mahasiswa berhasil diarsipkan dan akun login dinonaktifkan.');
    }

    public function restore(Mahasiswa $mahasiswa)
    {
        if (! $mahasiswa->user) {
            return back()->with('error', 'Mahasiswa ini tidak memiliki akun login yang dapat dipulihkan.');
        }

        DB::transaction(function () use ($mahasiswa) {
            $notes = collect(explode(PHP_EOL, (string) $mahasiswa->user->admin_notes))
                ->reject(fn ($line) => str_contains($line, 'Diarsipkan dari modul mahasiswa'))
                ->filter()
                ->implode(PHP_EOL);

            $mahasiswa->user->update([
                'is_active' => true,
                'status' => User::STATUS_ACTIVE,
                'admin_notes' => $notes !== '' ? $notes : null,
            ]);

            activityLog(
                'student-restore',
                'Mahasiswa ' . $mahasiswa->nama . ' dipulihkan',
                'Akun mahasiswa diaktifkan kembali oleh ' . Auth::user()?->name,
                'success'
            );
        });

        return back()->with('success', 'Mahasiswa berhasil dipulihkan dan akun login diaktifkan kembali.');
    }

    private function createAcademicUser(string $name, string $email, string $password, string $role): User
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $user->assignRole(Role::findOrCreate($role, 'web'));

        return $user;
    }

    private function generateUniqueAcademicEmail(string $identifier, string $prefix): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', $identifier)) ?: $prefix;
        $base = $slug . '@' . $prefix . '.stiks.local';
        $email = $base;
        $counter = 1;

        while (User::where('email', $email)->exists()) {
            $email = $slug . $counter . '@' . $prefix . '.stiks.local';
            $counter++;
        }

        return $email;
    }

    private function defaultGeneratedPassword(string $type, string $identifier): string
    {
        $tail = substr(preg_replace('/\D+/', '', $identifier), -4) ?: '1234';

        return match ($type) {
            'mahasiswa' => 'Mhs' . $tail . '!',
            default => 'Akun' . $tail . '!',
        };
    }

    private function normalizeMahasiswaStatus(?string $status): string
    {
        $status = strtolower(trim((string) $status));

        return in_array($status, ['aktif', 'cuti', 'lulus', 'nonaktif'], true)
            ? $status
            : 'aktif';
    }

    private function normalizeJenisMahasiswa(?string $jenis): string
    {
        $jenis = strtolower(trim((string) $jenis));

        return in_array($jenis, ['reguler', 'rpl'], true)
            ? $jenis
            : 'reguler';
    }

    private function storeProfileDocuments(Request $request, string $inputRoot, array $existingDocuments, string $directory): array
    {
        $documents = $existingDocuments;
        $uploadedFiles = data_get($request->allFiles(), $inputRoot, []);

        foreach ($uploadedFiles as $key => $file) {
            if (! $file) {
                continue;
            }

            if (! empty($documents[$key])) {
                Storage::disk('public')->delete($documents[$key]);
            }

            $documents[$key] = $file->store($directory, 'public');
        }

        return $documents;
    }

    private function buildImportedMahasiswaProfileData(array $row): array
    {
        $documents = collect([
            'ktp_scan' => $row['ktp_scan'] ?? null,
            'kk_scan' => $row['kk_scan'] ?? null,
            'ijazah_terakhir' => $row['ijazah_terakhir'] ?? null,
            'sertifikat_pendukung' => $row['sertifikat_pendukung'] ?? null,
        ])->filter()->all();

        return [
            'import_notes' => [
                'asal_sekolah' => $row['asal_sekolah'] ?? null,
                'email_pribadi' => $row['email_pribadi'] ?? null,
            ],
            'documents' => $documents,
        ];
    }
}
