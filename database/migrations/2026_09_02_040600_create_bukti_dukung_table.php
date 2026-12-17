<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_dukung', function (Blueprint $table) {
            $table->id();
            $table->foreignId('realisasi_id')
                ->constrained('realisasi_kinerja')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('file_path');
            $table->string('file_type', 50)->nullable();
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->timestamps();

            $table->index('realisasi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_dukung');
    }
};
