<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_studis', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('kelas_kuliahs', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('tahun_akademiks', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('message');
            $table->string('level', 30)->default('info');
            $table->string('action_url', 500)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_notifications');

        Schema::table('tahun_akademiks', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('kelas_kuliahs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('program_studis', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
