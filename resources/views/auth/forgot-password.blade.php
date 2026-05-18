<x-guest-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Reset Password dengan OTP</h1>
            <p class="mt-2 text-sm text-slate-600">
                Masukkan identitas kampus Anda, pilih verifikasi email atau fallback admin, lalu lanjutkan reset password menggunakan kode OTP.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 p-5">
            <h2 class="text-lg font-bold text-slate-900">Langkah 1: Minta OTP</h2>
            <p class="mt-2 text-sm text-slate-600">
                Gunakan `NIM` untuk mahasiswa, `NIDN` atau `kode dosen` untuk dosen, dan `kode staff/admin` untuk BAAK atau superadmin.
            </p>

            <form method="POST" action="{{ route('password.email') }}" class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="identifier" class="block text-sm font-semibold text-slate-700">Identitas Kampus</label>
                    <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" required class="mt-1 w-full rounded-xl border-slate-300">
                </div>

                <div>
                    <label for="channel" class="block text-sm font-semibold text-slate-700">Pilih Jalur Verifikasi</label>
                    <select id="channel" name="channel" class="mt-1 w-full rounded-xl border-slate-300">
                        <option value="email" @selected(old('channel', 'email') === 'email')>Email</option>
                        <option value="admin" @selected(old('channel') === 'admin')>Ketemu Langsung dengan Admin</option>
                    </select>
                </div>

                <div>
                    <label for="contact" class="block text-sm font-semibold text-slate-700">Email Sesuai Profil</label>
                    <input id="contact" type="text" name="contact" value="{{ old('contact') }}" class="mt-1 w-full rounded-xl border-slate-300">
                    <p class="mt-1 text-xs text-slate-500">
                        Isi email utama yang sudah diverifikasi. Untuk jalur admin, kolom ini boleh dikosongkan.
                    </p>
                </div>

                <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white hover:bg-slate-800">
                    Minta Kode OTP
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <h2 class="text-lg font-bold text-amber-900">Langkah 2: Masukkan OTP dan Password Baru</h2>
            <p class="mt-2 text-sm text-amber-800">
                Setelah OTP diterima melalui email atau dari superadmin saat Anda datang langsung ke kampus, masukkan kode tersebut di bawah ini.
            </p>

            <form method="POST" action="{{ route('password.otp.reset') }}" class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="identifier_reset" class="block text-sm font-semibold text-slate-700">Identitas Kampus</label>
                    <input id="identifier_reset" type="text" name="identifier" value="{{ old('identifier') }}" required class="mt-1 w-full rounded-xl border-slate-300">
                </div>

                <div>
                    <label for="channel_reset" class="block text-sm font-semibold text-slate-700">Jalur Verifikasi yang Dipakai</label>
                    <select id="channel_reset" name="channel" class="mt-1 w-full rounded-xl border-slate-300">
                        <option value="email" @selected(old('channel', 'email') === 'email')>Email</option>
                        <option value="admin" @selected(old('channel') === 'admin')>Ketemu Langsung dengan Admin</option>
                    </select>
                </div>

                <div>
                    <label for="contact_reset" class="block text-sm font-semibold text-slate-700">Email Sesuai Profil</label>
                    <input id="contact_reset" type="text" name="contact" value="{{ old('contact') }}" class="mt-1 w-full rounded-xl border-slate-300">
                    <p class="mt-1 text-xs text-slate-500">
                        Isi email utama yang sudah diverifikasi. Untuk jalur admin, kolom ini boleh dikosongkan.
                    </p>
                </div>

                <div>
                    <label for="otp_code" class="block text-sm font-semibold text-slate-700">Kode OTP</label>
                    <input id="otp_code" type="text" name="otp_code" value="{{ old('otp_code') }}" maxlength="6" inputmode="numeric" required class="mt-1 w-full rounded-xl border-slate-300">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Password Baru</label>
                    <input id="password" type="password" name="password" required class="mt-1 w-full rounded-xl border-slate-300">
                    <p class="mt-1 text-xs text-slate-500">
                        Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.
                    </p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1 w-full rounded-xl border-slate-300">
                </div>

                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700">
                    Reset Password Sekarang
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
