<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('superadmin')) {
            return redirect()->route('superadmin.dashboard');
        }

        if ($user->hasRole('baak')) {
            return redirect()->route('baak.dashboard');
        }

        if ($user->hasRole('dosen')) {
            return redirect()->route('dosen.dashboard');
        }

        if ($user->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        if ($user->hasRole('operator_informasi')) {
            return redirect()->route('operator-informasi.dashboard');
        }

        abort(403, 'Role akun belum diatur.');
    }
}
