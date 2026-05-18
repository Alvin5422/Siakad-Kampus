<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('materi_kuliahs')) {
            Schema::create('materi_kuliahs', function (Blueprint $table) {
                $table->id();

                $table->foreignId('kelas_kuliah_id')
                    ->constrained('kelas_kuliahs')
                    ->cascadeOnDelete();

                $table->foreignId('dosen_id')
                    ->constrained('dosens')
                    ->cascadeOnDelete();

                $table->string('judul');
                $table->text('deskripsi')->nullable();
                $table->string('file_materi')->nullable();
                $table->string('video_materi')->nullable();
                $table->string('link_video')->nullable();
                $table->text('link_referensi')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('materi_kuliahs', function (Blueprint $table) {
            if (! Schema::hasColumn('materi_kuliahs', 'dosen_id')) {
                $table->foreignId('dosen_id')
                    ->nullable()
                    ->after('kelas_kuliah_id')
                    ->constrained('dosens')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('materi_kuliahs', 'file_materi')) {
                $table->string('file_materi')->nullable()->after('deskripsi');
            }

            if (! Schema::hasColumn('materi_kuliahs', 'video_materi')) {
                $table->string('video_materi')->nullable()->after('file_materi');
            }

            if (! Schema::hasColumn('materi_kuliahs', 'link_video')) {
                $table->string('link_video')->nullable()->after('video_materi');
            }

            if (! Schema::hasColumn('materi_kuliahs', 'link_referensi')) {
                $table->text('link_referensi')->nullable()->after('link_video');
            }
        });
    }

    public function down(): void
    {
        Schema::table('materi_kuliahs', function (Blueprint $table) {
            $columns = ['dosen_id', 'file_materi', 'video_materi', 'link_video', 'link_referensi'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('materi_kuliahs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
