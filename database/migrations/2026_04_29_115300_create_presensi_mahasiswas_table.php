<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('presensi_mahasiswas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('presensi_pertemuan_id')
                ->constrained('presensi_pertemuans')
                ->cascadeOnDelete();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa'])->default('hadir');

            $table->text('keterangan')->nullable();
            $table->timestamp('waktu_presensi')->nullable();

            $table->timestamps();

            $table->unique(['presensi_pertemuan_id', 'mahasiswa_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_mahasiswas');
    }
};
