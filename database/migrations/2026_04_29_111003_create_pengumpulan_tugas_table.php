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
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tugas_kuliah_id')
                ->constrained('tugas_kuliahs')
                ->cascadeOnDelete();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->text('catatan')->nullable();

            $table->string('file_path')->nullable();
            $table->string('link_url')->nullable();

            $table->timestamp('submitted_at')->nullable();

            $table->decimal('nilai', 5, 2)->nullable();
            $table->text('feedback')->nullable();

            $table->timestamps();

            $table->unique(['tugas_kuliah_id', 'mahasiswa_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
};
