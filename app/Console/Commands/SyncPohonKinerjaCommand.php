<?php

namespace App\Console\Commands;

use App\Services\PohonKinerjaSyncService;
use Illuminate\Console\Command;

class SyncPohonKinerjaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pohon-kinerja:sync {tahun=2026 : Tahun anggaran yang disinkronkan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi pohon kinerja langsung dari rencana aksi tanpa duplikasi data';

    /**
     * Execute the console command.
     */
    public function handle(PohonKinerjaSyncService $syncService): int
    {
        $tahun = (int) $this->argument('tahun');

        $this->info("Memulai sinkronisasi pohon kinerja dari rencana aksi tahun {$tahun}...");

        try {
            $result = $syncService->syncFromRencanaAksi($tahun);

            $this->info('Sinkronisasi berhasil!');
            $this->table(
                ['Keterangan', 'Jumlah'],
                [
                    ['Tahun Anggaran', $tahun],
                    ['Root Sasaran / Tujuan', $result['roots']],
                    ['Total Node Tersinkron', $result['total_synced']],
                ]
            );

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Gagal melakukan sinkronisasi: '.$e->getMessage());

            return Command::FAILURE;
        }
    }
}
