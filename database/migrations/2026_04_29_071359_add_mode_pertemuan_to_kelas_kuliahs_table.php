<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas_kuliahs', function (Blueprint $table) {
            $table->enum('mode_pertemuan', ['offline', 'online', 'hybrid'])
                ->default('offline')
                ->after('nama_kelas');

            $table->string('platform_online')->nullable()->after('mode_pertemuan');
            $table->text('link_online')->nullable()->after('platform_online');
            $table->text('catatan_online')->nullable()->after('link_online');
        });
    }

    public function down(): void
    {
        Schema::table('kelas_kuliahs', function (Blueprint $table) {
            $table->dropColumn([
                'mode_pertemuan',
                'platform_online',
                'link_online',
                'catatan_online'
            ]);
        });
    }
};