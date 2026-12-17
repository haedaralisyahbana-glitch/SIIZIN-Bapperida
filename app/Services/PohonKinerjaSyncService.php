<?php

namespace App\Services;

use App\Models\PohonKinerja;
use App\Models\RencanaAksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PohonKinerjaSyncService
{
    /**
     * Hapus seluruh data pohon kinerja lama dan isi ulang dari rencana aksi.
     * Terhubung langsung via rencana_aksi_id dalam database yang sama.
     *
     * @return array{total_synced: int, roots: int}
     */
    public function syncFromRencanaAksi(int $tahun = 2026): array
    {
        return DB::transaction(function () use ($tahun) {
            // 1. Bersihkan pohon_kinerja lama beserta pivotnya
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            $oldPohonIds = DB::table('pohon_kinerja')->where('tahun', $tahun)->pluck('id');
            if ($oldPohonIds->isNotEmpty()) {
                DB::table('pohon_kinerja_bidang')->whereIn('pohon_kinerja_id', $oldPohonIds)->delete();
                DB::table('pohon_kinerja')->whereIn('id', $oldPohonIds)->delete();
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // 2. Ambil akar RencanaAksi untuk tahun bersangkutan
            $roots = RencanaAksi::with(['children.children.children.children.children', 'bidang'])
                ->whereNull('parent_id')
                ->where('tahun', $tahun)
                ->orderBy('id')
                ->get();

            $syncedCount = 0;
            $rootCount = $roots->count();

            $mapRencanaToPohon = [];

            $syncNode = function ($node, ?int $parentPohonId = null) use (&$syncNode, &$syncedCount, &$mapRencanaToPohon, $tahun) {
                $pohon = new PohonKinerja;
                $pohon->parent_id = $parentPohonId;
                $pohon->rencana_aksi_id = $node->id;
                $pohon->bidang_id = $node->bidangIdEfektif();
                $pohon->jenis_sasaran = $node->jenis;
                $pohon->deskripsi = $node->nama_tampil;
                $pohon->target_output = $node->target_indikator;
                $pohon->pagu_anggaran = $node->anggaran_rp;
                $pohon->penanggung_jawab_teks = $node->penanggungJawabEfektif();
                $pohon->tahun = $tahun;
                $pohon->save();

                $mapRencanaToPohon[$node->id] = $pohon->id;
                $syncedCount++;

                if ($pohon->bidang_id) {
                    $pohon->bidangs()->syncWithoutDetaching([$pohon->bidang_id]);
                }

                foreach ($node->children as $child) {
                    $syncNode($child, $pohon->id);
                }
            };

            foreach ($roots as $root) {
                $syncNode($root, null);
            }

            Log::info("PohonKinerjaSyncService: Sukses sinkronisasi {$syncedCount} node dari RencanaAksi tahun {$tahun}");

            return [
                'total_synced' => $syncedCount,
                'roots' => $rootCount,
            ];
        });
    }
}
