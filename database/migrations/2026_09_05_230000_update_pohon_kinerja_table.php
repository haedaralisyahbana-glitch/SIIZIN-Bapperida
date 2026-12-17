<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pohon_kinerja', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->string('jenis_sasaran')->default('Tujuan')->change();
            }
            $table->string('kode_unik', 50)->nullable()->after('id')->index();
            $table->string('penanggung_jawab_teks')->nullable()->after('bidang_id');
        });

        if (! Schema::hasTable('pohon_kinerja_bidang')) {
            Schema::create('pohon_kinerja_bidang', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pohon_kinerja_id')->constrained('pohon_kinerja')->cascadeOnDelete();
                $table->foreignId('bidang_id')->constrained('bidang')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['pohon_kinerja_id', 'bidang_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pohon_kinerja_bidang');

        Schema::table('pohon_kinerja', function (Blueprint $table) {
            $table->dropColumn(['kode_unik', 'penanggung_jawab_teks']);
        });
    }
};
