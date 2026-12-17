<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndikatorRenstraTahun extends Model
{
    use HasFactory;

    protected $table = 'indikator_renstra_tahun';

    protected $fillable = [
        'indikator_renstra_id',
        'tahun',
        'target',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'target' => 'decimal:4',
    ];

    public function indikatorRenstra(): BelongsTo
    {
        return $this->belongsTo(IndikatorRenstra::class, 'indikator_renstra_id');
    }
}
