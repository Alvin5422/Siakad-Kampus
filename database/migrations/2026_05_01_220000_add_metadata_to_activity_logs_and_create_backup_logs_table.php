<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('actor_id')->nullable()->after('id');
            $table->string('actor_name')->nullable()->after('actor_id');
            $table->string('context')->nullable()->after('type');
            $table->string('ip_address', 45)->nullable()->after('context');
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('label');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->json('tables')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn([
                'actor_id',
                'actor_name',
                'context',
                'ip_address',
            ]);
        });
    }
};
