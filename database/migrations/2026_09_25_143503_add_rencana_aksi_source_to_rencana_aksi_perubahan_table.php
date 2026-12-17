<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rencana_aksi_perubahan', function (Blueprint $table): void {
            if (! Schema::hasColumn('rencana_aksi_perubahan', 'rencana_aksi_id')) {
                $table->foreignId('rencana_aksi_id')
                    ->nullable()
                    ->after('parent_id')
                    ->constrained('rencana_aksi')
                    ->nullOnDelete();
                $table->index(['rencana_aksi_id', 'tahun']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('rencana_aksi_perubahan', function (Blueprint $table): void {
            if (Schema::hasColumn('rencana_aksi_perubahan', 'rencana_aksi_id')) {
                $table->dropConstrainedForeignId('rencana_aksi_id');
                $table->dropIndex(['rencana_aksi_id', 'tahun']);
            }
        });
    }
};
