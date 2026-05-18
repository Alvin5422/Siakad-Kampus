<?php

namespace App\Support;

use App\Models\User;

class UserIdentifierLookup
{
    public function find(string $identifier): ?User
    {
        return User::query()
            ->with(['mahasiswa', 'dosen', 'staffProfile', 'roles'])
            ->where(function ($query) use ($identifier) {
                $query->where('username', $identifier)
                    ->orWhereHas('mahasiswa', fn ($mahasiswaQuery) => $mahasiswaQuery->where('nim', $identifier))
                    ->orWhereHas('dosen', fn ($dosenQuery) => $dosenQuery
                        ->where('nidn', $identifier)
                        ->orWhere('kode_dosen', $identifier))
                    ->orWhereHas('staffProfile', fn ($staffQuery) => $staffQuery->where('staff_code', $identifier));
            })
            ->first();
    }
}
