<?php

namespace App\Models;

use Database\Factories\MonitoringRencanaAksiFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitoringRencanaAksi extends Model
{
    /** @use HasFactory<MonitoringRencanaAksiFactory> */
    use HasFactory;

    protected $table = 'monitoring_rencana_aksi';

    protected $fillable = [
        'rencana_aksi_id',
        'tahun',
        'triwulan',
        'capaian_kinerja',
        'realisasi_anggaran',
        'catatan_evaluasi',
        'rekomendasi',
        'status',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'triwulan' => 'integer',
        'capaian_kinerja' => 'decimal:2',
        'realisasi_anggaran' => 'decimal:2',
    ];

    public const STATUS_DRAFT = 'draft';

    public const STATUS_TERSIMPAN = 'draft';

    public const STATUS_MENUNGGU = 'menunggu_verifikasi';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_REVISI = 'revisi';

    public function scopeTersimpan(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_TERSIMPAN,
            self::STATUS_MENUNGGU,
            self::STATUS_DISETUJUI,
        ]);
    }

    public function rencanaAksi(): BelongsTo
    {
        return $this->belongsTo(RencanaAksi::class, 'rencana_aksi_id');
    }

    public function isEditableByOperator(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REVISI], true);
    }

    public function isTersimpan(): bool
    {
        return in_array($this->status, [
            self::STATUS_TERSIMPAN,
            self::STATUS_MENUNGGU,
            self::STATUS_DISETUJUI,
        ], true);
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT, self::STATUS_MENUNGGU, self::STATUS_DISETUJUI => 'Tersimpan',
            self::STATUS_REVISI => 'Perlu Perbaikan',
            default => ucfirst((string) $this->status),
        };
    }
}
