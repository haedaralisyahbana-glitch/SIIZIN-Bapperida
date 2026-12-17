<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClearKinerjaCommand extends Command
{
    protected $signature = 'clear:kinerja {--force : Lewati konfirmasi}';

    protected $description = 'Menghapus seluruh data operasional/dummy Pohon Kinerja dan Realisasi Rencana Aksi';

    public function handle(): int
    {
        $tables = [
            'monitoring_rencana_aksi',
            'realisasi_rencana_aksi',
            'pohon_kinerja_bidang',
            'pohon_kinerja',
            'laporan_approvals',
        ];

        $this->line('<fg=yellow;options=bold>Membersihkan seluruh data operasional & dummy kinerja...</>');

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }

        $summary = [];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $countBefore = DB::table($table)->count();
                DB::table($table)->truncate();
                $summary[] = [$table, $countBefore, 0];
            }
        }

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        $this->newLine();
        $this->table(['Nama Tabel', 'Baris Dihapus', 'Sisa Data'], $summary);
        $this->info('✓ Seluruh data dummy kinerja berhasil dihapus! Master Bidang dan Akun Pengguna tetap utuh.');

        return 0;
    }
}
