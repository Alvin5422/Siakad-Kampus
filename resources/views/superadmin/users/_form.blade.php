@php
    $selectedRole = old('role', $user->primary_role);
@endphp

<div
    x-data="{ role: @js($selectedRole) }"
    class="grid grid-cols-1 gap-6 lg:grid-cols-2"
>
    <div class="space-y-4">
        <div>
            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                required
            >
            @error('name')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                required
            >
            @error('email')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Password {{ $user->exists ? '(Opsional)' : '' }}</label>
                <input
                    type="password"
                    name="password"
                    class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    {{ $user->exists ? '' : 'required' }}
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    {{ $user->exists ? '' : 'required' }}
                >
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Role</label>
                <select
                    name="role"
                    x-model="role"
                    class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    required
                >
                    <option value="">Pilih Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" @selected($selectedRole === $role)>{{ strtoupper($role) }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
                <select
                    name="status"
                    class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    required
                >
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $user->status ?: 'aktif') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div x-show="role === 'mahasiswa'" x-cloak>
            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Hubungkan ke Mahasiswa</label>
            <select
                name="mahasiswa_id"
                :disabled="role !== 'mahasiswa'"
                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >
                <option value="">Tidak dihubungkan</option>
                @foreach($mahasiswas as $mahasiswa)
                    <option value="{{ $mahasiswa->id }}" @selected(old('mahasiswa_id', $user->mahasiswa?->id) == $mahasiswa->id)>
                        {{ $mahasiswa->nama }} - {{ $mahasiswa->nim }}
                    </option>
                @endforeach
            </select>
            @error('mahasiswa_id')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="role === 'dosen'" x-cloak>
            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Hubungkan ke Dosen</label>
            <select
                name="dosen_id"
                :disabled="role !== 'dosen'"
                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >
                <option value="">Tidak dihubungkan</option>
                @foreach($dosens as $dosen)
                    <option value="{{ $dosen->id }}" @selected(old('dosen_id', $user->dosen?->id) == $dosen->id)>
                        {{ $dosen->nama }} - {{ $dosen->nidn }}
                    </option>
                @endforeach
            </select>
            @error('dosen_id')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Catatan Admin</label>
            <textarea
                name="admin_notes"
                rows="5"
                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                placeholder="Catatan internal akun..."
            >{{ old('admin_notes', $user->admin_notes) }}</textarea>
            @error('admin_notes')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
