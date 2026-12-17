<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tahun')) {
            Schema::create('tahun', function (Blueprint $table) {
                $table->id();
                $table->year('tahun')->unique();
                $table->string('status', 20)->default('aktif');
                $table->boolean('is_default')->default(false);
                $table->string('keterangan')->nullable();
                $table->timestamps();

                $table->index(['status', 'tahun']);
            });

            // Seed initial years: 2026 (default) and subsequent years up to 2030
            $now = now();
            DB::table('tahun')->insert([
                [
                    'tahun' => 2026,
                    'status' => 'aktif',
                    'is_default' => true,
                    'keterangan' => 'Tahun Anggaran 2026 (Awal)',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'tahun' => 2027,
                    'status' => 'aktif',
                    'is_default' => false,
                    'keterangan' => 'Tahun Anggaran 2027',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'tahun' => 2028,
                    'status' => 'aktif',
                    'is_default' => false,
                    'keterangan' => 'Tahun Anggaran 2028',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'tahun' => 2029,
                    'status' => 'aktif',
                    'is_default' => false,
                    'keterangan' => 'Tahun Anggaran 2029',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'tahun' => 2030,
                    'status' => 'aktif',
                    'is_default' => false,
                    'keterangan' => 'Tahun Anggaran 2030',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tahun');
    }
};
