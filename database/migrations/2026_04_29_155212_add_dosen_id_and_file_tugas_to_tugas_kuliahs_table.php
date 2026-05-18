<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas_kuliahs', function (Blueprint $table) {
            $table->foreignId('dosen_id')
                ->nullable()
                ->after('kelas_kuliah_id')
                ->constrained('dosens')
                ->nullOnDelete();

            $table->string('file_tugas')
                ->nullable()
                ->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('tugas_kuliahs', function (Blueprint $table) {
            $table->dropForeign(['dosen_id']);
            $table->dropColumn(['dosen_id', 'file_tugas']);
        });
    }
};