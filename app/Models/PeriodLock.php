<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodLock extends Model
{
    protected $fillable = ['tahun', 'triwulan', 'is_locked', 'locked_by', 'locked_at'];

    protected $casts = [
        'tahun' => 'integer',
        'triwulan' => 'integer',
        'is_locked' => 'boolean',
        'locked_at' => 'datetime',
    ];

    public function lockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public static function isLocked(int $tahun, int $triwulan): bool
    {
        return static::where('tahun', $tahun)
            ->where('triwulan', $triwulan)
            ->value('is_locked') ?? false;
    }

    public static function for(int $tahun, int $triwulan): self
    {
        return static::firstOrCreate(
            ['tahun' => $tahun, 'triwulan' => $triwulan],
            ['is_locked' => false],
        );
    }
}
