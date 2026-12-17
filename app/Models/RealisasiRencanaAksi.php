<?php

namespace App\Models;

use Database\Factories\RealisasiRencanaAksiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealisasiRencanaAksi extends Model
{
    /** @use HasFactory<RealisasiRencanaAksiFactory> */
    use HasFactory;

    protected $table = 'realisasi_rencana_aksi';

    protected $fillable = [
        'rencana_aksi_id',
        'tahun',
        'realisasi_bulan',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'realisasi_bulan' => 'array',
    ];

    public function rencanaAksi(): BelongsTo
    {
        return $this->belongsTo(RencanaAksi::class, 'rencana_aksi_id');
    }

    /**
     * Realisasi 12 bulan dinormalisasi menjadi array 12 boolean.
     *
     * @return array<bool>
     */
    public function realisasiBulanNormalized(): array
    {
        $realisasi = $this->realisasi_bulan ?? [];

        $hasil = [];
        for ($i = 1; $i <= 12; $i++) {
            $hasil[] = (bool) ($realisasi[$i - 1] ?? $realisasi[(string) $i] ?? false);
        }

        return $hasil;
    }

    /**
     * Menghitung total bulan yang terealisasi (true) dari bulan 1 s.d. triwulan tertentu.
     */
    public function jumlahBulanSampai(int $triwulan): int
    {
        $maxBulan = min(12, max(1, $triwulan * 3));
        $normalized = $this->realisasiBulanNormalized();

        $count = 0;
        for ($i = 0; $i < $maxBulan; $i++) {
            if (! empty($normalized[$i])) {
                $count++;
            }
        }

        return $count;
    }
}
