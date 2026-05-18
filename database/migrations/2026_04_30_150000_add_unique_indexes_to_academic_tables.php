<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->cleanupAcademicDuplicates();

        Schema::table('krs', function (Blueprint $table) {
            $table->unique(
                ['mahasiswa_id', 'tahun_akademik_id'],
                'krs_mahasiswa_id_tahun_akademik_id_unique'
            );
        });

        Schema::table('krs_details', function (Blueprint $table) {
            $table->unique(
                ['krs_id', 'kelas_kuliah_id'],
                'krs_details_krs_id_kelas_kuliah_id_unique'
            );
        });

        Schema::table('nilais', function (Blueprint $table) {
            $table->unique('krs_detail_id', 'nilais_krs_detail_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropUnique('nilais_krs_detail_id_unique');
        });

        Schema::table('krs_details', function (Blueprint $table) {
            $table->dropUnique('krs_details_krs_id_kelas_kuliah_id_unique');
        });

        Schema::table('krs', function (Blueprint $table) {
            $table->dropUnique('krs_mahasiswa_id_tahun_akademik_id_unique');
        });
    }

    private function cleanupAcademicDuplicates(): void
    {
        DB::transaction(function () {
            $this->cleanupDuplicateKrs();
            $this->cleanupDuplicateKrsDetails();
            $this->cleanupDuplicateNilais();
        });
    }

    private function cleanupDuplicateKrs(): void
    {
        $duplicateGroups = DB::table('krs')
            ->select('mahasiswa_id', 'tahun_akademik_id', DB::raw('COUNT(*) as total'))
            ->groupBy('mahasiswa_id', 'tahun_akademik_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $krsRows = DB::table('krs')
                ->where('mahasiswa_id', $group->mahasiswa_id)
                ->where('tahun_akademik_id', $group->tahun_akademik_id)
                ->orderByRaw("
                    CASE status
                        WHEN 'disetujui' THEN 1
                        WHEN 'diajukan' THEN 2
                        WHEN 'draft' THEN 3
                        WHEN 'ditolak' THEN 4
                        ELSE 5
                    END
                ")
                ->orderBy('updated_at')
                ->orderBy('id')
                ->get();

            $survivor = $krsRows->shift();

            foreach ($krsRows as $duplicate) {
                $details = DB::table('krs_details')
                    ->where('krs_id', $duplicate->id)
                    ->orderBy('id')
                    ->get();

                foreach ($details as $detail) {
                    $existingDetail = DB::table('krs_details')
                        ->where('krs_id', $survivor->id)
                        ->where('kelas_kuliah_id', $detail->kelas_kuliah_id)
                        ->first();

                    if ($existingDetail) {
                        $this->mergeNilaiRecords((int) $existingDetail->id, (int) $detail->id);
                        DB::table('krs_details')->where('id', $detail->id)->delete();
                        continue;
                    }

                    DB::table('krs_details')
                        ->where('id', $detail->id)
                        ->update(['krs_id' => $survivor->id]);
                }

                DB::table('krs')->where('id', $duplicate->id)->delete();
            }
        }
    }

    private function cleanupDuplicateKrsDetails(): void
    {
        $duplicateGroups = DB::table('krs_details')
            ->select('krs_id', 'kelas_kuliah_id', DB::raw('COUNT(*) as total'))
            ->groupBy('krs_id', 'kelas_kuliah_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $details = DB::table('krs_details')
                ->where('krs_id', $group->krs_id)
                ->where('kelas_kuliah_id', $group->kelas_kuliah_id)
                ->orderBy('id')
                ->get();

            $survivor = $details->shift();

            foreach ($details as $duplicate) {
                $this->mergeNilaiRecords((int) $survivor->id, (int) $duplicate->id);
                DB::table('krs_details')->where('id', $duplicate->id)->delete();
            }
        }
    }

    private function cleanupDuplicateNilais(): void
    {
        $duplicateGroups = DB::table('nilais')
            ->select('krs_detail_id', DB::raw('COUNT(*) as total'))
            ->groupBy('krs_detail_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $nilais = DB::table('nilais')
                ->where('krs_detail_id', $group->krs_detail_id)
                ->orderByDesc('updated_at')
                ->orderBy('id')
                ->get();

            $survivor = $nilais->shift();

            foreach ($nilais as $duplicate) {
                DB::table('nilais')->where('id', $duplicate->id)->delete();
            }
        }
    }

    private function mergeNilaiRecords(int $targetKrsDetailId, int $sourceKrsDetailId): void
    {
        $targetNilai = DB::table('nilais')
            ->where('krs_detail_id', $targetKrsDetailId)
            ->first();

        $sourceNilai = DB::table('nilais')
            ->where('krs_detail_id', $sourceKrsDetailId)
            ->first();

        if (! $sourceNilai) {
            return;
        }

        if (! $targetNilai) {
            DB::table('nilais')
                ->where('id', $sourceNilai->id)
                ->update(['krs_detail_id' => $targetKrsDetailId]);

            return;
        }

        DB::table('nilais')->where('id', $sourceNilai->id)->delete();
    }
};
