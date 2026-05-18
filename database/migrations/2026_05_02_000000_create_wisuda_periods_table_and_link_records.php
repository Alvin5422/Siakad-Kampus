<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisuda_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_akademik_id')->nullable()->constrained('tahun_akademiks')->nullOnDelete();
            $table->string('nama');
            $table->date('tanggal_wisuda')->nullable();
            $table->string('lokasi')->nullable();
            $table->enum('status', ['draft', 'aktif', 'selesai'])->default('draft');
            $table->unsignedInteger('kuota')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('yudisium_records', function (Blueprint $table) {
            $table->foreignId('wisuda_period_id')
                ->nullable()
                ->after('tahun_akademik_id')
                ->constrained('wisuda_periods')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('yudisium_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('wisuda_period_id');
        });

        Schema::dropIfExists('wisuda_periods');
    }
};
