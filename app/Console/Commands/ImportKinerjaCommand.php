<?php

namespace App\Console\Commands;

use App\Models\Bidang;
use App\Models\PohonKinerja;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportKinerjaCommand extends Command
{
    protected $signature = 'import:kinerja
                            {file? : Path ke file JSON}
                            {--json= : String data JSON langsung}
                            {--tahun= : Tahun anggaran (default: tahun aktif)}';

    protected $description = 'Import hierarki Pohon Kinerja dari data JSON';

    public function handle(): int
    {
        $tahun = (int) ($this->option('tahun') ?: config('moci.tahun_aktif', 2026));
        $jsonContent = null;

        if ($this->option('json')) {
            $jsonContent = $this->option('json');
        } elseif ($filePath = $this->argument('file')) {
            if (! file_exists($filePath)) {
                $this->error("File tidak ditemukan pada path: $filePath");

                return 1;
            }
            $jsonContent = file_get_contents($filePath);
        } else {
            $this->error('Harap sediakan path file JSON atau gunakan opsi --json="[...]"');
            $this->line('Contoh penggunaan:');
            $this->line('  php artisan import:kinerja data_kinerja.json');
            $this->line('  php artisan import:kinerja --json=\'[{"deskripsi": "..."}]\'');

            return 1;
        }

        $data = json_decode($jsonContent, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($data)) {
            $this->error('Format JSON tidak valid: '.json_last_error_msg());

            return 1;
        }

        if (isset($data['nodes']) && is_array($data['nodes'])) {
            $data = $data['nodes'];
        } elseif (isset($data['data']) && is_array($data['data'])) {
            $data = $data['data'];
        } elseif (isset($data['pohon_kinerja']) && is_array($data['pohon_kinerja'])) {
            $data = $data['pohon_kinerja'];
        }

        if (isset($data['deskripsi']) || isset($data['nama']) || isset($data['kode'])) {
            $data = [$data];
        }

        $this->line("<fg=cyan;options=bold>Memulai proses import data kinerja untuk Tahun $tahun...</>");

        $stats = [
            'pohon_created' => 0,
            'pohon_updated' => 0,
        ];

        DB::beginTransaction();

        try {
            foreach ($data as $item) {
                $this->processNode($item, null, $tahun, $stats);
            }

            DB::commit();

            $this->newLine();
            $this->info('✓ Import data kinerja berhasil diselesaikan!');
            $this->table(
                ['Entitas Data', 'Baru Ditambahkan', 'Diperbarui'],
                [
                    ['Pohon Kinerja (Node)', $stats['pohon_created'], $stats['pohon_updated']],
                ]
            );

            return 0;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Terjadi kesalahan saat proses import: '.$e->getMessage());

            return 1;
        }
    }

    protected function processNode(array $nodeData, ?int $parentId, int $tahun, array &$stats): void
    {
        $kodeUnik = $nodeData['kode'] ?? $nodeData['kode_unik'] ?? null;
        $jenisSasaran = $nodeData['jenis_sasaran'] ?? $nodeData['tipe'] ?? 'Sasaran';
        $deskripsi = $nodeData['deskripsi'] ?? $nodeData['nama'] ?? 'Tanpa Deskripsi';
        $nodeTahun = isset($nodeData['tahun']) ? (int) $nodeData['tahun'] : $tahun;

        $bidangIds = $this->resolveBidangIds($nodeData);
        $primaryBidangId = $bidangIds[0] ?? null;

        $node = null;
        if ($kodeUnik) {
            $node = PohonKinerja::where('kode_unik', $kodeUnik)
                ->where('tahun', $nodeTahun)
                ->first();
        }

        if ($node) {
            $node->update([
                'parent_id' => $parentId !== null ? $parentId : $node->parent_id,
                'jenis_sasaran' => $jenisSasaran,
                'deskripsi' => $deskripsi,
                'bidang_id' => $primaryBidangId ?: $node->bidang_id,
            ]);
            $stats['pohon_updated']++;
        } else {
            $node = PohonKinerja::create([
                'kode_unik' => $kodeUnik,
                'parent_id' => $parentId,
                'jenis_sasaran' => $jenisSasaran,
                'deskripsi' => $deskripsi,
                'tahun' => $nodeTahun,
                'bidang_id' => $primaryBidangId,
            ]);
            $stats['pohon_created']++;
        }

        if (! empty($bidangIds)) {
            $node->bidangs()->syncWithoutDetaching($bidangIds);
        }

        $children = $nodeData['children'] ?? $nodeData['turunan'] ?? $nodeData['sub'] ?? [];
        foreach ($children as $childData) {
            $this->processNode($childData, $node->id, $nodeTahun, $stats);
        }
    }

    /**
     * @return array<int>
     */
    protected function resolveBidangIds(array $data): array
    {
        $raw = $data['bidang'] ?? $data['bidang_id'] ?? $data['bidang_penanggung_jawab'] ?? $data['penanggung_jawab'] ?? [];
        if (! is_array($raw)) {
            $raw = [$raw];
        }

        $ids = [];
        foreach ($raw as $val) {
            if (is_numeric($val)) {
                $ids[] = (int) $val;
            } elseif (is_string($val)) {
                $valClean = trim($val);
                $bidang = Bidang::where('kode', $valClean)
                    ->orWhere('nama', 'like', "%$valClean%")
                    ->first();
                if ($bidang) {
                    $ids[] = $bidang->id;
                }
            }
        }

        return array_values(array_unique($ids));
    }
}
