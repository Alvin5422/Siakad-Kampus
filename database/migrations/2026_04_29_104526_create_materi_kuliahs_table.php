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
        Schema::create('materi_kuliahs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelas_kuliah_id')
                ->constrained('kelas_kuliahs')
                ->cascadeOnDelete();

            $table->unsignedInteger('pertemuan')->nullable();

            $table->string('judul');
            $table->text('deskripsi')->nullable();

            $table->enum('tipe', ['file', 'link', 'video'])->default('file');

            $table->string('file_path')->nullable();
            $table->string('link_url')->nullable();

            $table->boolean('is_published')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materi_kuliahs');
    }
};
