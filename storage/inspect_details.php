<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== RENCANA AKSI (sample 2) ===" . PHP_EOL;
foreach (App\Models\RencanaAksi::take(2)->get() as $r) {
    echo "Nama: {$r->nama_tampil} | Target: '{$r->target_indikator}' | Satuan: '{$r->satuan}' | PJ: '{$r->penanggung_jawab}' | Efektif PJ: '{$r->penanggungJawabEfektif()}' | Anggaran: {$r->anggaran_rp}" . PHP_EOL;
}

echo PHP_EOL . "=== RENCANA AKSI PERUBAHAN (sample 2) ===" . PHP_EOL;
if (class_exists(App\Models\RencanaAksiPerubahan::class)) {
    foreach (App\Models\RencanaAksiPerubahan::take(2)->get() as $rp) {
        echo "Nama: {$rp->nama_tampil} | Target: '{$rp->target_indikator}' | Satuan: '{$rp->satuan}' | PJ: '{$rp->penanggung_jawab}' | Efektif PJ: '{$rp->penanggungJawabEfektif()}' | Anggaran: {$rp->anggaran_rp}" . PHP_EOL;
    }
}

echo PHP_EOL . "=== POHON KINERJA (sample 2) ===" . PHP_EOL;
foreach (App\Models\PohonKinerja::with(['indikatorKinerja.targetKinerja', 'rencanaAksi'])->take(2)->get() as $pk) {
    $firstIku = $pk->indikatorKinerja->first();
    $firstTarget = $firstIku?->targetKinerja->first();
    echo "Deskripsi: {$pk->deskripsi} | IKU: " . ($firstIku?->nama_iku ?? '-') . " | Target: " . ($firstTarget?->target_tahun ?? '-') . " | Satuan: " . ($firstIku?->satuan ?? '-') . " | PJ: '{$pk->penanggung_jawab_label}' | Pagu: {$pk->pagu_anggaran}" . PHP_EOL;
}

