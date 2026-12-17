<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bidang', function (Blueprint $table) {
            if (! Schema::hasColumn('bidang', 'level')) {
                $table->string('level')->nullable()->after('kode');
            }
            if (! Schema::hasColumn('bidang', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bidang', function (Blueprint $table) {
            $table->dropColumn(['level', 'deskripsi']);
        });
    }
};
