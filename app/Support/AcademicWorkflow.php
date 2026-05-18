<?php

namespace App\Support;

use App\Models\AppSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AcademicWorkflow
{
    public static function krsApprovalRole(): string
    {
        AppSetting::ensureDefaults();

        return (string) AppSetting::value('krs_approval_role', 'baak');
    }

    public static function userCanApproveKrs(): bool
    {
        $user = Auth::user();
        $role = self::krsApprovalRole();

        if (! $user) {
            return false;
        }

        return match ($role) {
            'superadmin' => $user->hasRole('superadmin'),
            'baak_superadmin' => $user->hasAnyRole(['baak', 'superadmin']),
            default => $user->hasRole('baak'),
        };
    }

    public static function gradeInputEnabled(): bool
    {
        AppSetting::ensureDefaults();

        return (bool) AppSetting::value('allow_grade_input', true);
    }

    public static function gradeInputWindowOpen(): bool
    {
        if (! self::gradeInputEnabled()) {
            return false;
        }

        $today = now()->startOfDay();
        $startDate = AppSetting::value('grade_input_start_date');
        $endDate = AppSetting::value('grade_input_end_date');

        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : null;

        if ($start && $today->lt($start)) {
            return false;
        }

        if ($end && $today->gt($end)) {
            return false;
        }

        return true;
    }

    public static function gradeInputMessage(): string
    {
        $enabled = self::gradeInputEnabled();
        $startDate = AppSetting::value('grade_input_start_date');
        $endDate = AppSetting::value('grade_input_end_date');

        if (! $enabled) {
            return 'Input nilai sedang dinonaktifkan oleh admin kampus.';
        }

        $start = $startDate ? Carbon::parse($startDate) : null;
        $end = $endDate ? Carbon::parse($endDate) : null;

        if ($start && now()->lt($start->copy()->startOfDay())) {
            return 'Periode input nilai belum dibuka. Jadwal mulai ' . $start->translatedFormat('d F Y') . '.';
        }

        if ($end && now()->gt($end->copy()->endOfDay())) {
            return 'Periode input nilai sudah ditutup pada ' . $end->translatedFormat('d F Y') . '.';
        }

        if ($start && $end) {
            return 'Input nilai hanya dibuka pada periode ' . $start->translatedFormat('d F Y') . ' sampai ' . $end->translatedFormat('d F Y') . '.';
        }

        return 'Input nilai sedang tidak tersedia.';
    }
}
