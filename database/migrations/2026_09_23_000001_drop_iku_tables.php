<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('bukti_dukung');
        Schema::dropIfExists('realisasi_kinerja');
        Schema::dropIfExists('target_kinerja');
        Schema::dropIfExists('iku_bidang');
        Schema::dropIfExists('indikator_kinerja');
    }

    public function down(): void
    {
        if (! Schema::hasTable('indikator_kinerja')) {
            Schema::create('indikator_kinerja', function ($table) {
                $table->id();
                $table->foreignId('pohon_kinerja_id')->constrained('pohon_kinerja')->cascadeOnDelete();
                $table->string('nama_iku');
                $table->string('satuan')->nullable();
                $table->text('formula')->nullable();
                $table->string('sifat_indikator')->default('positive');
                $table->string('polaritas')->nullable();
                $table->decimal('target_default', 15, 2)->nullable();
                $table->string('kode_iku')->nullable();
                $table->text('formula_komputasi')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('target_kinerja')) {
            Schema::create('target_kinerja', function ($table) {
                $table->id();
                $table->foreignId('indikator_id')->constrained('indikator_kinerja')->cascadeOnDelete();
                $table->foreignId('bidang_id')->nullable()->constrained('bidang')->cascadeOnDelete();
                $table->unsignedSmallInteger('tahun');
                $table->decimal('target_tahun', 15, 2)->default(0);
                $table->decimal('target_t1', 15, 2)->default(0);
                $table->decimal('target_t2', 15, 2)->default(0);
                $table->decimal('target_t3', 15, 2)->default(0);
                $table->decimal('target_t4', 15, 2)->default(0);
                $table->decimal('pagu_rp', 18, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('iku_bidang')) {
            Schema::create('iku_bidang', function ($table) {
                $table->id();
                $table->foreignId('indikator_id')->constrained('indikator_kinerja')->cascadeOnDelete();
                $table->foreignId('bidang_id')->constrained('bidang')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['indikator_id', 'bidang_id']);
            });
        }

        if (! Schema::hasTable('realisasi_kinerja')) {
            Schema::create('realisasi_kinerja', function ($table) {
                $table->id();
                $table->foreignId('target_id')->constrained('target_kinerja')->cascadeOnDelete();
                $table->unsignedTinyInteger('triwulan');
                $table->decimal('realisasi_fisik', 15, 2)->default(0);
                $table->decimal('realisasi_rp', 18, 2)->default(0);
                $table->text('kendala')->nullable();
                $table->text('solusi')->nullable();
                $table->string('status')->default('draft');
                $table->text('catatan_verifikator')->nullable();
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
                $table->unique(['target_id', 'triwulan']);
            });
        }

        if (! Schema::hasTable('bukti_dukung')) {
            Schema::create('bukti_dukung', function ($table) {
                $table->id();
                $table->foreignId('realisasi_id')->constrained('realisasi_kinerja')->cascadeOnDelete();
                $table->string('nama_file');
                $table->string('file_path');
                $table->string('file_type')->nullable();
                $table->unsignedInteger('ukuran_file')->nullable();
                $table->timestamps();
            });
        }
    }
};
