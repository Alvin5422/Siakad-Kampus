<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('profile_photo_path')->nullable()->after('phone');
            $table->string('recovery_email')->nullable()->after('profile_photo_path');
            $table->string('recovery_phone')->nullable()->after('recovery_email');
            $table->boolean('two_factor_enabled')->default(false)->after('recovery_phone');
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->string('foto_path')->nullable()->after('nama');
            $table->string('nama_panggilan')->nullable()->after('foto_path');
            $table->string('tempat_lahir')->nullable()->after('nama_panggilan');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('jenis_kelamin')->nullable()->after('tanggal_lahir');
            $table->string('agama')->nullable()->after('jenis_kelamin');
            $table->string('email_kampus')->nullable()->after('jenis_mahasiswa');
            $table->foreignId('dosen_wali_id')->nullable()->after('email_kampus')->constrained('dosens')->nullOnDelete();
            $table->json('profile_data')->nullable()->after('dosen_wali_id');
        });

        Schema::table('dosens', function (Blueprint $table) {
            $table->string('foto_path')->nullable()->after('nama');
            $table->string('gelar_depan')->nullable()->after('foto_path');
            $table->string('gelar_belakang')->nullable()->after('gelar_depan');
            $table->string('nama_tanpa_gelar')->nullable()->after('gelar_belakang');
            $table->string('tempat_lahir')->nullable()->after('nama_tanpa_gelar');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('jenis_kelamin')->nullable()->after('tanggal_lahir');
            $table->string('agama')->nullable()->after('jenis_kelamin');
            $table->string('status_kepegawaian')->nullable()->after('agama');
            $table->string('jabatan_akademik')->nullable()->after('status_kepegawaian');
            $table->string('pangkat_golongan')->nullable()->after('jabatan_akademik');
            $table->string('status_aktif')->nullable()->after('pangkat_golongan');
            $table->json('profile_data')->nullable()->after('status_aktif');
        });

        Schema::table('program_studis', function (Blueprint $table) {
            $table->string('fakultas')->nullable()->after('nama_prodi');
            $table->foreignId('kaprodi_dosen_id')->nullable()->after('fakultas')->constrained('dosens')->nullOnDelete();
        });

        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('staff_code')->nullable();
            $table->string('display_name')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('agama')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('status_kepegawaian')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->boolean('is_primary_contact')->default(false);
            $table->boolean('is_public_contact')->default(true);
            $table->json('profile_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_profiles');

        Schema::table('program_studis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kaprodi_dosen_id');
            $table->dropColumn('fakultas');
        });

        Schema::table('dosens', function (Blueprint $table) {
            $table->dropColumn([
                'foto_path',
                'gelar_depan',
                'gelar_belakang',
                'nama_tanpa_gelar',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'status_kepegawaian',
                'jabatan_akademik',
                'pangkat_golongan',
                'status_aktif',
                'profile_data',
            ]);
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dosen_wali_id');
            $table->dropColumn([
                'foto_path',
                'nama_panggilan',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'email_kampus',
                'profile_data',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn([
                'username',
                'phone',
                'profile_photo_path',
                'recovery_email',
                'recovery_phone',
                'two_factor_enabled',
            ]);
        });
    }
};
