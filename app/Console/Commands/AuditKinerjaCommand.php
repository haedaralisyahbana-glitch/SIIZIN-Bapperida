<?php

namespace App\Console\Commands;

use App\Models\PohonKinerja;
use Illuminate\Console\Command;

class AuditKinerjaCommand extends Command
{
    protected $signature = 'audit:kinerja
                            {--tahun= : Tahun anggaran yang diaudit (default: tahun aktif)}';

    protected $description = 'Audit teknis integritas relasi modul Pohon Kinerja';

    public function handle(): int
    {
        $tahun = (int) ($this->option('tahun') ?: config('moci.tahun_aktif', 2026));

        $this->newLine();
        $this->line('<fg=cyan;options=bold>========================================================================================</>');
        $this->line("<fg=cyan;options=bold> AUDIT TEKNIS INTEGRITAS RELASI: POHON KINERJA (TAHUN $tahun) </>");
        $this->line('<fg=cyan;options=bold>========================================================================================</>');
        $this->newLine();

        $allNodes = PohonKinerja::where('tahun', $tahun)->with(['bidang', 'bidangs'])->get();
        $totalNodes = $allNodes->count();
        $missingKode = $allNodes->filter(fn ($n) => empty($n->kode_unik))->count();
        $missingBidang = $allNodes->filter(fn ($n) => empty($n->bidang_id) && $n->bidangs->isEmpty())->count();

        $this->table(
            ['Metrik Audit Relasi', 'Jumlah', 'Status & Keterangan'],
            [
                ["Total Node Pohon Kinerja ($tahun)", $totalNodes, 'Semua jenjang sasaran, program, kegiatan, sub-kegiatan'],
                ['Node Tanpa Kode Unik', $missingKode, $missingKode === 0 ? '<fg=green>Bersih</>' : '<fg=yellow>Perlu perbaikan</>'],
                ['Node Tanpa Bidang', $missingBidang, $missingBidang === 0 ? '<fg=green>Bersih</>' : '<fg=yellow>Perlu perbaikan</>'],
            ]
        );

        $anomalies = $missingKode > 0 || $missingBidang > 0;
        if ($anomalies) {
            $this->warn('Ditemukan node dengan kode_unik atau bidang kosong.');
        } else {
            $this->info('✓ INTEGRITAS DATA Pohon Kinerja valid.');
        }

        $this->newLine();

        return $anomalies ? 1 : 0;
    }
}
