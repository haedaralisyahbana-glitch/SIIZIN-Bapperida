<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IndikatorRenstra extends Model
{
    use HasFactory;

    protected $table = 'indikator_renstra';

    protected $fillable = [
        'kode_indikator',
        'urutan',
        'tahun_mulai',
        'tahun_akhir',
        'tingkat',
        'nama_rencana',
        'indikator',
        'definisi_operasional',
        'satuan',
        'formula_perhitungan',
        'interpretasi_indeks',
        'sumber_data',
        'penanggung_jawab_data',
        'frekuensi_pengukuran',
        'arah_indikator',
        'target_2025',
        'realisasi_2025',
        'keterangan_target_2025',
        'keterangan_realisasi_2025',
        'formula_key',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'tahun_mulai' => 'integer',
        'tahun_akhir' => 'integer',
        'target_2025' => 'decimal:4',
        'realisasi_2025' => 'decimal:4',
    ];

    public const TINGKAT_TUJUAN = 'Tujuan';

    public const TINGKAT_SASARAN = 'Sasaran';

    public const TINGKAT_PROGRAM = 'Program';

    public const ARAH_POSITIF = 'Positif';

    public function scopeTerurut(Builder $query): Builder
    {
        return $query->orderBy('urutan');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(IndikatorRenstraTahun::class, 'indikator_renstra_id');
    }

    public function monitoring(): HasMany
    {
        return $this->hasMany(MonitoringIndikatorRenstra::class, 'indikator_renstra_id');
    }
}
