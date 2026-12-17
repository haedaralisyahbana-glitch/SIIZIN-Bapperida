<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monitoring_rencana_aksi', function (Blueprint $table): void {
            if (! Schema::hasColumn('monitoring_rencana_aksi', 'realisasi_anggaran')) {
                $table->decimal('realisasi_anggaran', 20, 2)
                    ->nullable()
                    ->after('capaian_kinerja');
            }
        });
    }

    public function down(): void
    {
        Schema::table('monitoring_rencana_aksi', function (Blueprint $table): void {
            if (Schema::hasColumn('monitoring_rencana_aksi', 'realisasi_anggaran')) {
                $table->dropColumn('realisasi_anggaran');
            }
        });
    }
};
