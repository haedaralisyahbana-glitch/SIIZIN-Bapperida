<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitoringIndikatorRenstra extends Model
{
    use HasFactory;

    protected $table = 'monitoring_indikator_renstra';

    protected $fillable = [
        'rencana_aksi_id',
        'indikator_renstra_id',
        'tahun',
        'triwulan',
        'formula_key',
        'formula_snapshot',
        'target_nilai',
        'capaian_formula',
        'capaian_terpakai',
        'operand_values',
        'error_message',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'triwulan' => 'integer',
        'target_nilai' => 'decimal:4',
        'capaian_formula' => 'decimal:4',
        'capaian_terpakai' => 'decimal:4',
        'operand_values' => 'array',
    ];

    public function rencanaAksi(): BelongsTo
    {
        return $this->belongsTo(RencanaAksi::class, 'rencana_aksi_id');
    }

    public function indikatorRenstra(): BelongsTo
    {
        return $this->belongsTo(IndikatorRenstra::class, 'indikator_renstra_id');
    }
}
