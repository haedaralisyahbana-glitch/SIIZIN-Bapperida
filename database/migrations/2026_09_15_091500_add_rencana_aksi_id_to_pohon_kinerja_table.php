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
        Schema::table('pohon_kinerja', function (Blueprint $table) {
            if (! Schema::hasColumn('pohon_kinerja', 'rencana_aksi_id')) {
                $table->foreignId('rencana_aksi_id')
                    ->nullable()
                    ->after('parent_id')
                    ->constrained('rencana_aksi')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pohon_kinerja', function (Blueprint $table) {
            if (Schema::hasColumn('pohon_kinerja', 'rencana_aksi_id')) {
                $table->dropConstrainedForeignId('rencana_aksi_id');
            }
        });
    }
};
