<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('backup_logs', function (Blueprint $table) {
            $table->string('backup_type')->default('logical')->after('label');
            $table->string('status')->default('ready')->after('backup_type');
            $table->text('error_message')->nullable()->after('status');
            $table->string('file_path')->nullable()->change();
            $table->foreignId('restored_by')->nullable()->after('generated_at')->constrained('users')->nullOnDelete();
            $table->timestamp('restored_at')->nullable()->after('restored_by');
        });
    }

    public function down(): void
    {
        Schema::table('backup_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('restored_by');
            $table->dropColumn([
                'backup_type',
                'status',
                'error_message',
                'restored_at',
            ]);
            $table->string('file_path')->nullable(false)->change();
        });
    }
};
