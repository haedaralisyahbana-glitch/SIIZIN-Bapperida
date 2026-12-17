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
        if (! Schema::hasTable('rencana_aksi_perubahan')) {
            Schema::create('rencana_aksi_perubahan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')->nullable()
                    ->constrained('rencana_aksi_perubahan')->cascadeOnDelete();
                $table->year('tahun');
                $table->string('jenis', 50);
                $table->text('nama')->nullable();
                $table->text('indikator_kinerja_utama')->nullable();
                $table->text('indikator')->nullable();
                $table->string('target_indikator')->nullable();
                $table->string('satuan')->nullable();
                $table->decimal('target_tw1', 15, 2)->nullable();
                $table->decimal('target_tw2', 15, 2)->nullable();
                $table->decimal('target_tw3', 15, 2)->nullable();
                $table->decimal('target_tw4', 15, 2)->nullable();
                $table->decimal('anggaran_rp', 20, 2)->default(0);
                $table->string('penanggung_jawab')->nullable();
                $table->foreignId('bidang_id')->nullable()
                    ->constrained('bidang')->nullOnDelete();
                $table->json('jadwal_bulan')->nullable();
                $table->timestamps();

                $table->index(['parent_id', 'tahun']);
                $table->index(['tahun', 'jenis']);
            });
        }

        if (! Schema::hasTable('rencana_aksi_perubahan_pengesahan')) {
            Schema::create('rencana_aksi_perubahan_pengesahan', function (Blueprint $table) {
                $table->id();
                $table->year('tahun')->unique();
                $table->string('judul_dokumen')->nullable();
                $table->string('instansi')->nullable();
                $table->string('tempat')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('jabatan')->nullable();
                $table->string('nama')->nullable();
                $table->string('nip')->nullable();
                $table->timestamps();
            });
        }

        // Migrasikan / salin data Rencana Aksi tahun 2026 eksisting ke rencana_aksi_perubahan
        $existingCount = DB::table('rencana_aksi_perubahan')->count();
        if ($existingCount === 0 && Schema::hasTable('rencana_aksi')) {
            $oldRecords = DB::table('rencana_aksi')->orderBy('id', 'asc')->get();
            $idMap = [];

            foreach ($oldRecords as $rec) {
                $newParentId = $rec->parent_id && isset($idMap[$rec->parent_id]) ? $idMap[$rec->parent_id] : null;

                $insertedId = DB::table('rencana_aksi_perubahan')->insertGetId([
                    'parent_id' => $newParentId,
                    'tahun' => $rec->tahun ?? 2026,
                    'jenis' => $rec->jenis,
                    'nama' => $rec->nama,
                    'indikator_kinerja_utama' => $rec->indikator_kinerja_utama,
                    'indikator' => $rec->indikator,
                    'target_indikator' => $rec->target_indikator,
                    'satuan' => $rec->satuan,
                    'target_tw1' => $rec->target_tw1,
                    'target_tw2' => $rec->target_tw2,
                    'target_tw3' => $rec->target_tw3,
                    'target_tw4' => $rec->target_tw4,
                    'anggaran_rp' => $rec->anggaran_rp,
                    'penanggung_jawab' => $rec->penanggung_jawab,
                    'bidang_id' => $rec->bidang_id,
                    'jadwal_bulan' => $rec->jadwal_bulan,
                    'created_at' => $rec->created_at ?? now(),
                    'updated_at' => $rec->updated_at ?? now(),
                ]);

                $idMap[$rec->id] = $insertedId;
            }

            // Salin pengesahan jika ada
            if (Schema::hasTable('rencana_aksi_pengesahan')) {
                $pengesahans = DB::table('rencana_aksi_pengesahan')->get();
                foreach ($pengesahans as $p) {
                    DB::table('rencana_aksi_perubahan_pengesahan')->insert([
                        'tahun' => $p->tahun,
                        'judul_dokumen' => str_replace('RENCANA AKSI', 'RENCANA AKSI PERUBAHAN', $p->judul_dokumen ?? 'RENCANA AKSI PERUBAHAN TAHUN '.$p->tahun),
                        'instansi' => $p->instansi,
                        'tempat' => $p->tempat,
                        'tanggal' => $p->tanggal,
                        'jabatan' => $p->jabatan,
                        'nama' => $p->nama,
                        'nip' => $p->nip,
                        'created_at' => $p->created_at ?? now(),
                        'updated_at' => $p->updated_at ?? now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rencana_aksi_perubahan_pengesahan');
        Schema::dropIfExists('rencana_aksi_perubahan');
    }
};
