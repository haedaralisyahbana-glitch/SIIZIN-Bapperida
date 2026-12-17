<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_renstra', function (Blueprint $table) {
            $table->id();
            $table->string('kode_indikator', 50)->unique();
            $table->unsignedSmallInteger('urutan');
            $table->year('tahun_mulai');
            $table->year('tahun_akhir');
            $table->string('tingkat', 20);
            $table->text('nama_rencana');
            $table->text('indikator');
            $table->text('definisi_operasional')->nullable();
            $table->string('satuan', 100)->nullable();
            $table->text('formula_perhitungan')->nullable();
            $table->text('interpretasi_indeks')->nullable();
            $table->text('sumber_data')->nullable();
            $table->string('penanggung_jawab_data')->nullable();
            $table->string('frekuensi_pengukuran', 50)->nullable();
            $table->string('arah_indikator', 20)->default('Positif');
            $table->decimal('target_2025', 20, 4)->nullable();
            $table->decimal('realisasi_2025', 20, 4)->nullable();
            $table->text('keterangan_target_2025')->nullable();
            $table->text('keterangan_realisasi_2025')->nullable();
            $table->timestamps();

            $table->index(['tahun_mulai', 'tahun_akhir']);
            $table->index(['tingkat', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_renstra');
    }
};
