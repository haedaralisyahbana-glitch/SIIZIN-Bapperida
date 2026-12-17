<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$raRoots = App\Models\RencanaAksi::whereNull('parent_id')->with('children.children.children.children')->get();
echo "Total Root Rencana Aksi: " . $raRoots->count() . PHP_EOL;

function printNode($node, $depth = 0) {
    $indent = str_repeat("  ", $depth);
    $iku = $node->indikator_kinerja_utama ? " [IKU: {$node->indikator_kinerja_utama}]" : ($node->indikator ? " [Ind: {$node->indikator}]" : "");
    echo "{$indent}- [{$node->jenis}] {$node->nama} (Bidang: " . ($node->bidang_id ?? 'null') . ", Anggaran: {$node->anggaran_rp}){$iku}" . PHP_EOL;
    foreach ($node->children as $child) {
        printNode($child, $depth + 1);
    }
}

foreach ($raRoots as $root) {
    printNode($root);
}
