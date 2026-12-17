<?php

namespace App\Console\Commands;

use App\Services\RencanaAksiImport;
use Illuminate\Console\Command;
use Throwable;

class ImportRencanaAksiCommand extends Command
{
    protected $signature = 'import:rencana-aksi
                            {file? : Path ke file JSON atau Excel (.xlsx) Rencana Aksi}
                            {--json= : String data JSON langsung}
                            {--tahun= : Tahun anggaran (default: dari judul dokumen / tahun aktif)}
                            {--no-replace : Jangan hapus data lama tahun tersebut (append, bukan replace)}';

    protected $description = 'Import hierarki Rencana Aksi (Tujuan s.d. Tahapan) dan Pengesahan dari file JSON atau Excel';

    public function handle(RencanaAksiImport $import): int
    {
        $tahun = $this->option('tahun') !== null ? (int) $this->option('tahun') : null;
        $replace = ! $this->option('no-replace');

        try {
            if ($this->option('json')) {
                $stats = $import->fromJson((string) $this->option('json'), $tahun, $replace);
            } elseif ($filePath = $this->argument('file')) {
                if (! file_exists($filePath)) {
                    $this->error("File tidak ditemukan pada path: $filePath");

                    return 1;
                }

                if (preg_match('/\.xlsx?$/i', $filePath)) {
                    $stats = $import->fromXlsx($filePath, $tahun, $replace);
                } else {
                    $stats = $import->fromJson((string) file_get_contents($filePath), $tahun, $replace);
                }
            } else {
                $this->error('Harap sediakan path file JSON/Excel atau gunakan opsi --json="[...]"');
                $this->line('Contoh penggunaan:');
                $this->line('  php artisan import:rencana-aksi "storage/app/templates/RENCANA AKSI 2026 NEW OK.xlsx"');
                $this->line('  php artisan import:rencana-aksi storage/app/templates/rencana_aksi_2026.json');
                $this->line("  php artisan import:rencana-aksi --json='{\"tujuan\": [...]}'");

                return 1;
            }
        } catch (Throwable $e) {
            $this->error('Terjadi kesalahan saat proses import: '.$e->getMessage());

            return 1;
        }

        $judul = $stats['judul_dokumen'] ?? null;
        $this->info('✓ Import Rencana Aksi berhasil diselesaikan!');
        if ($judul) {
            $this->line("  Dokumen   : {$judul}");
        }
        if (! empty($stats['instansi'])) {
            $this->line('  Instansi  : '.mb_strimwidth((string) $stats['instansi'], 0, 70, '...'));
        }
        $this->line("  Total node: {$stats['created']} dibuat, {$stats['merged']} baris indikator digabung, {$stats['skipped']} baris dilewati");

        $rows = [];
        foreach ($stats['per_jenis'] as $jenis => $jumlah) {
            $rows[] = [$jenis, $jumlah];
        }
        $rows[] = ['Pengesahan', $stats['pengesahan'] ? 'Tersimpan' : '-'];

        $this->table(['Entitas', 'Jumlah'], $rows);

        return 0;
    }
}
