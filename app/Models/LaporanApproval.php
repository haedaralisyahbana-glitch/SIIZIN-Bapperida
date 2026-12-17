<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanApproval extends Model
{
    protected $table = 'laporan_approvals';

    protected $fillable = [
        'tahun', 'triwulan', 'status', 'catatan', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'triwulan' => 'integer',
        'approved_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function for(int $tahun, int $triwulan): self
    {
        return static::firstOrCreate(
            ['tahun' => $tahun, 'triwulan' => $triwulan],
            ['status' => self::STATUS_PENDING],
        );
    }

    public static function statusFor(int $tahun, int $triwulan): string
    {
        return static::where('tahun', $tahun)
            ->where('triwulan', $triwulan)
            ->value('status') ?? self::STATUS_PENDING;
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'Disetujui Pimpinan',
            self::STATUS_DITOLAK => 'Ditolak / Perlu Revisi',
            default => 'Menunggu Persetujuan',
        };
    }
}
