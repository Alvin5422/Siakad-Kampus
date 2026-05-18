<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\ProgramStudi;
use App\Models\User;
use App\Support\SimpleSpreadsheetReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $programStudiId = $request->get('program_studi_id');
        $archived = $request->boolean('archived');

        $query = Dosen::with(['user', 'programStudi']);

        if ($archived) {
            $query->whereHas('user', function ($builder) {
                $builder->where('status', User::STATUS_SUSPENDED)
                    ->where('is_active', false);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nidn', 'like', '%' . $search . '%')
                    ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        if ($programStudiId) {
            $query->where('program_studi_id', $programStudiId);
        }

        $dosens = $query->latest()->paginate(10)->withQueryString();

        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        $totalDosen = Dosen::count();
        $dosenHariIni = Dosen::whereDate('created_at', today())->count();

        return view('superadmin.dosen.index', compact(
            'dosens',
            'programStudis',
            'totalDosen',
            'dosenHariIni',
            'search',
            'programStudiId',
            'archived'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_studi_id' => 'required|exists:program_studis,id',
            'nidn' => 'nullable|unique:dosens,nidn',
            'kode_dosen' => 'nullable|unique:dosens,kode_dosen',
            'nama' => 'required|string|max:255',
            'create_login' => 'nullable|boolean',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'nullable|min:8',
            'documents.ktp_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.npwp_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.ijazah_terakhir' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'documents.sertifikat_dosen' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ]);

        if (empty($validated['nidn']) && empty($validated['kode_dosen'])) {
            return back()
                ->withErrors(['nidn' => 'Isi NIDN atau kode dosen internal.'])
                ->withInput();
        }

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
                    'dosen'
                );
            }

            $dosen = Dosen::create([
                'user_id' => $user?->id,
                'program_studi_id' => $validated['program_studi_id'],
                'kode_dosen' => $validated['kode_dosen'] ?? null,
                'nidn' => $validated['nidn'] ?? null,
                'nama' => $validated['nama'],
                'profile_data' => [
                    'documents' => $this->storeProfileDocuments(
                        $request,
                        'documents',
                        [],
                        'dosen-documents'
                    ),
                ],
            ]);

            activityLog(
                'lecturer-add',
                'Dosen ' . $dosen->nama . ' ditambahkan',
                (! empty($validated['create_login']) ? 'Data dosen dan akun login' : 'Profil dosen')
                . ' baru dibuat oleh ' . Auth::user()?->name,
                'success'
            );
        });

        return back()->with('success', $createLogin
            ? 'Dosen berhasil ditambahkan beserta akun login.'
            : 'Profil dosen berhasil ditambahkan tanpa akun login.');
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'program_studi_id' => 'required|exists:program_studis,id',
            'nidn' => 'nullable|unique:dosens,nidn,' . $dosen->id,
            'kode_dosen' => 'nullable|unique:dosens,kode_dosen,' . $dosen->id,
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $dosen->user_id,
            'password' => 'nullable|min:8',
            'documents.ktp_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.npwp_scan' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'documents.ijazah_terakhir' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
            'documents.sertifikat_dosen' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ]);

        if (empty($validated['nidn']) && empty($validated['kode_dosen'])) {
            return back()
                ->withErrors(['nidn' => 'Isi NIDN atau kode dosen internal.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $dosen, $request) {
            if ($dosen->user) {
                $dosen->user->update([
                    'name' => $validated['nama'],
                    'email' => $validated['email'] ?: $dosen->user->email,
                ]);

                if (! empty($validated['password'])) {
                    $dosen->user->update([
                        'password' => $validated['password'],
                    ]);
                }
            }

            $dosen->update([
                'program_studi_id' => $validated['program_studi_id'],
                'kode_dosen' => $validated['kode_dosen'] ?? null,
                'nidn' => $validated['nidn'] ?? null,
                'nama' => $validated['nama'],
                'profile_data' => array_merge($dosen->profile_data ?? [], [
                    'documents' => $this->storeProfileDocuments(
                        $request,
                        'documents',
                        data_get($dosen->profile_data, 'documents', []),
                        'dosen-documents'
                    ),
                ]),
            ]);

            activityLog(
                'lecturer-edit',
                'Dosen ' . $dosen->nama . ' diperbarui',
                'Data dosen diperbarui oleh ' . Auth::user()?->name,
                'info'
            );
        });

        return back()->with('success', 'Dosen berhasil diperbarui.');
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
                $nama = trim((string) ($row['nama'] ?? ''));
                $kodeProdi = trim((string) ($row['program_studi_kode'] ?? ''));
                $nidn = trim((string) ($row['nidn'] ?? ''));
                $kodeDosen = trim((string) ($row['kode_dosen'] ?? ''));

                if ($nama === '' || $kodeProdi === '') {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Baris {$rowNumber} wajib memiliki nama dan program_studi_kode.",
                    ]);
                }

                if ($nidn === '' && $kodeDosen === '') {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Baris {$rowNumber} wajib memiliki NIDN atau kode_dosen.",
                    ]);
                }

                $programStudi = ProgramStudi::where('kode_prodi', $kodeProdi)->first();

                if (! $programStudi) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "Program studi dengan kode {$kodeProdi} pada baris {$rowNumber} tidak ditemukan.",
                    ]);
                }

                $lookup = $nidn !== ''
                    ? ['nidn' => $nidn]
                    : ['kode_dosen' => $kodeDosen];

                $dosen = Dosen::updateOrCreate(
                    $lookup,
                    [
                        'program_studi_id' => $programStudi->id,
                        'kode_dosen' => $kodeDosen !== '' ? $kodeDosen : null,
                        'nidn' => $nidn !== '' ? $nidn : null,
                        'nama' => $nama,
                        'profile_data' => $this->buildImportedDosenProfileData($row),
                    ]
                );

                $result['profiles']++;

                if ($createLogin && ! $dosen->user_id) {
                    $identifier = $nidn !== '' ? $nidn : ($kodeDosen !== '' ? $kodeDosen : (string) $dosen->id);
                    $email = $row['email'] ?? $this->generateUniqueAcademicEmail($identifier, 'dosen');
                    $password = $row['password'] ?? $this->defaultGeneratedPassword('dosen', $identifier);

                    $user = $this->createAcademicUser($nama, $email, $password, 'dosen');
                    $dosen->update(['user_id' => $user->id]);
                    $result['accounts']++;
                }
            }

            activityLog(
                'lecturer-import',
                'Import dosen dijalankan',
                'Import profil dosen diproses oleh ' . Auth::user()?->name,
                'success'
            );
        });

        $message = $result['profiles'] . ' profil dosen berhasil diimport.';

        if ($createLogin) {
            $message .= ' ' . $result['accounts'] . ' akun login otomatis dibuat.';
        }

        return back()->with('success', $message);
    }

    public function generateAccount(Dosen $dosen)
    {
        if ($dosen->user_id) {
            return back()->with('error', 'Dosen ini sudah memiliki akun login.');
        }

        $user = DB::transaction(function () use ($dosen) {
            $identifier = $dosen->nidn ?: ($dosen->kode_dosen ?: 'dosen' . $dosen->id);
            $email = $this->generateUniqueAcademicEmail($identifier, 'dosen');
            $password = $this->defaultGeneratedPassword('dosen', $identifier);
            $user = $this->createAcademicUser($dosen->nama, $email, $password, 'dosen');

            $dosen->update(['user_id' => $user->id]);

            activityLog(
                'lecturer-account-generate',
                'Akun login dosen dibuat',
                'Akun otomatis dibuat untuk ' . $dosen->nama . ' oleh ' . Auth::user()?->name,
                'success'
            );

            return ['user' => $user, 'password' => $password];
        });

        return back()->with('success', 'Akun login dosen berhasil dibuat. Email: '
            . $user['user']->email . ' | Password awal: ' . $user['password']);
    }

    public function destroy(Dosen $dosen)
    {
        DB::transaction(function () use ($dosen) {
            $nama = $dosen->nama;
            $user = $dosen->user;
            $dosen->loadMissing('programStudi');

            if ($user) {
                $notes = trim((string) $user->admin_notes);
                $archiveNote = 'Diarsipkan dari modul dosen pada ' . now()->format('d-m-Y H:i');

                $user->syncRoles([$user->primary_role ?? 'dosen']);
                $user->update([
                    'is_active' => false,
                    'status' => User::STATUS_SUSPENDED,
                    'admin_notes' => $notes !== '' ? $notes . PHP_EOL . $archiveNote : $archiveNote,
                ]);
            }

            activityLog(
                'lecturer-archive',
                'Dosen ' . $nama . ' diarsipkan',
                'Akun dosen dinonaktifkan tanpa menghapus data akademik oleh ' . Auth::user()?->name,
                'warning'
            );
        });

        return back()->with('success', 'Dosen berhasil diarsipkan dan akun login dinonaktifkan.');
    }

    public function restore(Dosen $dosen)
    {
        if (! $dosen->user) {
            return back()->with('error', 'Dosen ini tidak memiliki akun login yang dapat dipulihkan.');
        }

        DB::transaction(function () use ($dosen) {
            $notes = collect(explode(PHP_EOL, (string) $dosen->user->admin_notes))
                ->reject(fn ($line) => str_contains($line, 'Diarsipkan dari modul dosen'))
                ->filter()
                ->implode(PHP_EOL);

            $dosen->user->update([
                'is_active' => true,
                'status' => User::STATUS_ACTIVE,
                'admin_notes' => $notes !== '' ? $notes : null,
            ]);

            activityLog(
                'lecturer-restore',
                'Dosen ' . $dosen->nama . ' dipulihkan',
                'Akun dosen diaktifkan kembali oleh ' . Auth::user()?->name,
                'success'
            );
        });

        return back()->with('success', 'Dosen berhasil dipulihkan dan akun login diaktifkan kembali.');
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
            'dosen' => 'Dsn' . $tail . '!',
            default => 'Akun' . $tail . '!',
        };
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

    private function buildImportedDosenProfileData(array $row): array
    {
        $documents = collect([
            'ktp_scan' => $row['ktp_scan'] ?? null,
            'npwp_scan' => $row['npwp_scan'] ?? null,
            'ijazah_terakhir' => $row['ijazah_terakhir'] ?? null,
            'sertifikat_dosen' => $row['sertifikat_dosen'] ?? null,
        ])->filter()->all();

        return [
            'bidang_keahlian' => $row['bidang_keahlian'] ?? null,
            'documents' => $documents,
        ];
    }
}
