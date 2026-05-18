<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

if (! function_exists('activityLog')) {
    function activityLog(
        string $icon,
        string $title,
        ?string $description = null,
        string $type = 'info'
    ): void {
        $actor = Auth::user();

        DB::table('activity_logs')->insert([
            'actor_id' => $actor?->id,
            'actor_name' => $actor?->name,
            'icon' => $icon,
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'context' => Route::currentRouteName(),
            'ip_address' => request()?->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
