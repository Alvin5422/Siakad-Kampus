<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->rebuildSqliteTableForUp();

            return;
        }

        Schema::table('dosens', function (Blueprint $table) {
            $table->string('kode_dosen')->nullable()->after('program_studi_id');
        });

        DB::statement('ALTER TABLE dosens MODIFY nidn VARCHAR(255) NULL');

        Schema::table('dosens', function (Blueprint $table) {
            $table->unique('kode_dosen');
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->rebuildSqliteTableForDown();

            return;
        }

        Schema::table('dosens', function (Blueprint $table) {
            $table->dropUnique(['kode_dosen']);
            $table->dropColumn('kode_dosen');
        });

        DB::statement("UPDATE dosens SET nidn = CONCAT('TEMP-', id) WHERE nidn IS NULL");
        DB::statement('ALTER TABLE dosens MODIFY nidn VARCHAR(255) NOT NULL');
    }

    private function rebuildSqliteTableForUp(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF');

        DB::statement('
            CREATE TABLE dosens_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                user_id INTEGER NULL,
                program_studi_id INTEGER NULL,
                kode_dosen VARCHAR NULL,
                nidn VARCHAR NULL,
                nama VARCHAR NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY(program_studi_id) REFERENCES program_studis(id) ON DELETE SET NULL
            )
        ');

        DB::statement('
            INSERT INTO dosens_new (id, user_id, program_studi_id, nidn, nama, created_at, updated_at)
            SELECT id, user_id, program_studi_id, nidn, nama, created_at, updated_at
            FROM dosens
        ');

        DB::statement('DROP TABLE dosens');
        DB::statement('ALTER TABLE dosens_new RENAME TO dosens');
        DB::statement('CREATE UNIQUE INDEX dosens_nidn_unique ON dosens(nidn)');
        DB::statement('CREATE UNIQUE INDEX dosens_kode_dosen_unique ON dosens(kode_dosen)');
        DB::statement('PRAGMA foreign_keys = ON');
    }

    private function rebuildSqliteTableForDown(): void
    {
        DB::statement("UPDATE dosens SET nidn = 'TEMP-' || id WHERE nidn IS NULL");
        DB::statement('PRAGMA foreign_keys = OFF');

        DB::statement('
            CREATE TABLE dosens_old (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                user_id INTEGER NULL,
                program_studi_id INTEGER NULL,
                nidn VARCHAR NOT NULL,
                nama VARCHAR NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY(program_studi_id) REFERENCES program_studis(id) ON DELETE SET NULL
            )
        ');

        DB::statement('
            INSERT INTO dosens_old (id, user_id, program_studi_id, nidn, nama, created_at, updated_at)
            SELECT id, user_id, program_studi_id, nidn, nama, created_at, updated_at
            FROM dosens
        ');

        DB::statement('DROP TABLE dosens');
        DB::statement('ALTER TABLE dosens_old RENAME TO dosens');
        DB::statement('CREATE UNIQUE INDEX dosens_nidn_unique ON dosens(nidn)');
        DB::statement('PRAGMA foreign_keys = ON');
    }
};
