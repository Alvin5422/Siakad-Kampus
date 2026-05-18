@php
    $maintenanceMessage = \App\Models\AppSetting::value('maintenance_message');
    $studentPortalNotice = auth()->check() && auth()->user()->hasRole('mahasiswa')
        ? \App\Models\AppSetting::value('student_portal_notice')
        : null;
@endphp

@if(session('error') || session('warning') || $maintenanceMessage || $studentPortalNotice)
    <div class="space-y-3 px-6 pt-6">
        @if(session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-sm dark:border-red-900/40 dark:bg-red-950/30 dark:text-red-200">
                <p class="font-semibold">Aksi Ditolak</p>
                <p class="mt-1">{{ session('error') }}</p>
            </div>
        @endif

        @if(session('warning'))
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800 shadow-sm dark:border-amber-900/40 dark:bg-amber-950/30 dark:text-amber-200">
                <p class="font-semibold">Perhatian</p>
                <p class="mt-1">{{ session('warning') }}</p>
            </div>
        @endif

        @if($maintenanceMessage)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800 shadow-sm dark:border-amber-900/40 dark:bg-amber-950/30 dark:text-amber-200">
                <p class="font-semibold">Pengumuman Operator</p>
                <p class="mt-1">{{ $maintenanceMessage }}</p>
            </div>
        @endif

        @if($studentPortalNotice)
            <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm text-blue-800 shadow-sm dark:border-blue-900/40 dark:bg-blue-950/30 dark:text-blue-200">
                <p class="font-semibold">Info Mahasiswa</p>
                <p class="mt-1">{{ $studentPortalNotice }}</p>
            </div>
        @endif
    </div>
@endif
