<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('yudisium_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('tahun_akademik_id')->nullable()->constrained('tahun_akademiks')->nullOnDelete();
            $table->enum('status', ['draft', 'yudisium', 'wisuda'])->default('draft');
            $table->json('eligibility_snapshot')->nullable();
            $table->timestamp('yudisium_at')->nullable();
            $table->timestamp('wisuda_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique('mahasiswa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yudisium_records');
    }
};
