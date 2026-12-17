<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $schema = DB::getSchemaBuilder();

        if (! $schema->hasTable('rencana_aksi')) {
            return;
        }

        DB::transaction(function () {
            $legacyNodes = DB::table('rencana_aksi')
                ->whereIn('jenis', ['Rencana Aksi', 'Tahapan'])
                ->orderByDesc('id')
                ->get();

            foreach ($legacyNodes as $legacyNode) {
                $subKegiatanId = $this->cariSubKegiatanInduk($legacyNode->parent_id);

                if ($subKegiatanId !== null) {
                    $this->pindahkanJadwal($legacyNode, $subKegiatanId);
                    $this->pindahkanRealisasi($legacyNode, $subKegiatanId);
                    $this->pindahkanMonitoring($legacyNode, $subKegiatanId);
                }

                DB::table('rencana_aksi')->where('id', $legacyNode->id)->delete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }

    protected function cariSubKegiatanInduk(mixed $parentId): ?int
    {
        $currentId = $parentId !== null ? (int) $parentId : null;

        while ($currentId !== null) {
            $parent = DB::table('rencana_aksi')->where('id', $currentId)->first();

            if ($parent === null) {
                return null;
            }

            if ($parent->jenis === 'Sub Kegiatan') {
                return (int) $parent->id;
            }

            $currentId = $parent->parent_id !== null ? (int) $parent->parent_id : null;
        }

        return null;
    }

    protected function pindahkanJadwal(object $legacyNode, int $subKegiatanId): void
    {
        $subKegiatan = DB::table('rencana_aksi')->where('id', $subKegiatanId)->first();

        if ($subKegiatan === null) {
            return;
        }

        $jadwalLegacy = $this->normalisasiBulan($legacyNode->jadwal_bulan);
        $jadwalSub = $this->normalisasiBulan($subKegiatan->jadwal_bulan);
        $berubah = false;

        foreach ($jadwalLegacy as $idx => $aktif) {
            if ($aktif && ! $jadwalSub[$idx]) {
                $jadwalSub[$idx] = true;
                $berubah = true;
            }
        }

        if ($berubah) {
            DB::table('rencana_aksi')->where('id', $subKegiatanId)->update([
                'jadwal_bulan' => json_encode($jadwalSub),
            ]);
        }
    }

    protected function pindahkanRealisasi(object $legacyNode, int $subKegiatanId): void
    {
        if (! DB::getSchemaBuilder()->hasTable('realisasi_rencana_aksi')) {
            return;
        }

        $legacyRealisasi = DB::table('realisasi_rencana_aksi')
            ->where('rencana_aksi_id', $legacyNode->id)
            ->get();

        foreach ($legacyRealisasi as $realisasi) {
            $realisasiSub = DB::table('realisasi_rencana_aksi')
                ->where('rencana_aksi_id', $subKegiatanId)
                ->where('tahun', $realisasi->tahun)
                ->first();

            if ($realisasiSub === null) {
                DB::table('realisasi_rencana_aksi')
                    ->where('id', $realisasi->id)
                    ->update(['rencana_aksi_id' => $subKegiatanId]);

                continue;
            }

            $bulanLegacy = $this->normalisasiBulan($realisasi->realisasi_bulan);
            $bulanSub = $this->normalisasiBulan($realisasiSub->realisasi_bulan);
            $berubah = false;

            foreach ($bulanLegacy as $idx => $aktif) {
                if ($aktif && ! $bulanSub[$idx]) {
                    $bulanSub[$idx] = true;
                    $berubah = true;
                }
            }

            if ($berubah) {
                DB::table('realisasi_rencana_aksi')
                    ->where('id', $realisasiSub->id)
                    ->update(['realisasi_bulan' => json_encode($bulanSub)]);
            }

            DB::table('realisasi_rencana_aksi')->where('id', $realisasi->id)->delete();
        }
    }

    protected function pindahkanMonitoring(object $legacyNode, int $subKegiatanId): void
    {
        if (! DB::getSchemaBuilder()->hasTable('monitoring_rencana_aksi')) {
            return;
        }

        $legacyMonitoring = DB::table('monitoring_rencana_aksi')
            ->where('rencana_aksi_id', $legacyNode->id)
            ->get();

        foreach ($legacyMonitoring as $monitoring) {
            $sudahAda = DB::table('monitoring_rencana_aksi')
                ->where('rencana_aksi_id', $subKegiatanId)
                ->where('tahun', $monitoring->tahun)
                ->where('triwulan', $monitoring->triwulan)
                ->exists();

            if ($sudahAda) {
                DB::table('monitoring_rencana_aksi')->where('id', $monitoring->id)->delete();
            } else {
                DB::table('monitoring_rencana_aksi')
                    ->where('id', $monitoring->id)
                    ->update(['rencana_aksi_id' => $subKegiatanId]);
            }
        }
    }

    /**
     * @return array<bool>
     */
    protected function normalisasiBulan(mixed $json): array
    {
        $data = is_string($json) ? json_decode($json, true) : $json;

        if (! is_array($data)) {
            return array_fill(0, 12, false);
        }

        $hasil = [];
        for ($i = 1; $i <= 12; $i++) {
            $hasil[] = (bool) ($data[$i - 1] ?? $data[(string) $i] ?? false);
        }

        return $hasil;
    }
};
