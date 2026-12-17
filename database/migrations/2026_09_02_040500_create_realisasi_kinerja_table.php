<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisasi_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('target_id')
                ->constrained('target_kinerja')->cascadeOnDelete();
            $table->unsignedTinyInteger('triwulan');
            $table->decimal('realisasi_fisik', 15, 2)->default(0);
            $table->decimal('realisasi_rp', 20, 2)->default(0);
            $table->text('kendala')->nullable();
            $table->text('solusi')->nullable();
            $table->enum('status', ['draft', 'menunggu_verifikasi', 'disetujui', 'revisi'])
                ->default('draft');
            $table->text('catatan_verifikator')->nullable();
            $table->foreignId('verified_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['target_id', 'triwulan']);
            $table->index(['status', 'triwulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisasi_kinerja');
    }
};
