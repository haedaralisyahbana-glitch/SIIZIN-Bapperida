<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pohon_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()
                ->constrained('pohon_kinerja')->cascadeOnDelete();
            $table->foreignId('bidang_id')->nullable()
                ->constrained('bidang')->nullOnDelete();
            $table->string('jenis_sasaran')->default('Tujuan');
            $table->text('deskripsi');
            $table->year('tahun');
            $table->timestamps();

            $table->index(['parent_id', 'tahun']);
            $table->index(['bidang_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pohon_kinerja');
    }
};
