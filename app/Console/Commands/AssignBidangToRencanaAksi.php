<?php

namespace App\Console\Commands;

use App\Models\Bidang;
use App\Models\RencanaAksi;
use App\Services\MonitoringRencanaAksiService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rencana-aksi:assign-bidang {--tahun= : Batasi pemetaan ke tahun tertentu}')]
#[Description('Isi bidang_id pada rencana_aksi yang masih null berdasarkan resolusi penanggung jawab (hanya jika cocok tepat satu bidang)')]
class AssignBidangToRencanaAksi extends Command
{
    public function handle(): int
    {
        $svc = app(MonitoringRencanaAksiService::class);
        $bidangList = Bidang::orderBy('id')->get();

        $query = RencanaAksi::with('parent.parent.parent.parent')->whereNull('bidang_id');
        if ($this->option('tahun')) {
            $query->where('tahun', (int) $this->option('tahun'));
        }
        $nodes = $query->get();

        $assigned = 0;
        $ambiguous = [];
        $unmatched = [];

        foreach ($nodes as $node) {
            $matches = $bidangList->filter(fn (Bidang $b) => $svc->matchesBidang($node, $b));

            if ($matches->count() === 1) {
                $node->bidang_id = $matches->first()->id;
                $node->save();
                $assigned++;
            } elseif ($matches->count() > 1) {
                $ambiguous[] = [$node->id, $node->nama_tampil, $svc->resolvePJ($node), $matches->pluck('kode')->implode(', ')];
            } else {
                $unmatched[] = [$node->id, $node->nama_tampil, $svc->resolvePJ($node)];
            }
        }

        $this->info("bidang_id terisi: {$assigned} dari {$nodes->count()} node tanpa bidang.");

        if ($ambiguous !== []) {
            $this->warn('Node ambigu (lebih dari satu bidang cocok) — tetapkan manual via form Rencana Aksi:');
            $this->table(['ID', 'Nama', 'PJ', 'Kandidat'], $ambiguous);
        }

        if ($unmatched !== []) {
            $this->warn('Node tanpa kecocokan bidang — tetapkan manual via form Rencana Aksi:');
            $this->table(['ID', 'Nama', 'PJ'], $unmatched);
        }

        return self::SUCCESS;
    }
}
