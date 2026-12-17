<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('tahun')->where('tahun', 2025)->exists()) {
            DB::table('tahun')->insert([
                'tahun' => 2025,
                'status' => 'aktif',
                'is_default' => false,
                'keterangan' => 'Tahun Anggaran 2025',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('tahun')->where('tahun', 2025)->delete();
    }
};
