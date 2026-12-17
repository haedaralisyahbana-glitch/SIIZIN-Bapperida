<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel iku_bidang dihapus bersama stack Master IKU.
        // Kolom target_kinerja ikut di-drop pada migration drop_iku_tables.
    }

    public function down(): void {}
};
