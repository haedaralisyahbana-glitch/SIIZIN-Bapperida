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
        Schema::create('monitoring_rencana_aksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rencana_aksi_id')
                ->constrained('rencana_aksi')
                ->cascadeOnDelete();
            $table->year('tahun');
            $table->unsignedTinyInteger('triwulan');
            $table->decimal('capaian_kinerja', 5, 2)->nullable();
            $table->text('catatan_evaluasi')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->enum('status', ['draft', 'menunggu_verifikasi', 'disetujui', 'revisi'])
                ->default('draft');
            $table->text('catatan_verifikator')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['rencana_aksi_id', 'triwulan']);
            $table->index(['tahun', 'triwulan']);
            $table->index(['status', 'triwulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monitoring_rencana_aksi');
    }
};
