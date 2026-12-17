<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PohonKinerja extends Model
{
    protected $table = 'pohon_kinerja';

    protected $fillable = [
        'parent_id',
        'rencana_aksi_id',
        'bidang_id',
        'jenis_sasaran',
        'deskripsi',
        'target_output',
        'sumber_dana',
        'pagu_anggaran',
        'tahun',
        'kode_unik',
        'penanggung_jawab_teks',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'rencana_aksi_id' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->kode_unik)) {
                $model->kode_unik = self::generateKodeSipd(
                    (string) ($model->jenis_sasaran ?? 'Sasaran'),
                    $model->parent_id,
                    $model->tahun ? (int) $model->tahun : null
                );
            }
        });
    }

    public static function generateKodeSipd(string $jenisSasaran, ?int $parentId = null, ?int $tahun = null): string
    {
        $tahun = $tahun ?? (int) config('moci.tahun_aktif', 2026);
        $normalized = strtolower(trim($jenisSasaran));

        $parent = $parentId ? self::find($parentId) : null;
        $parentCode = $parent?->kode_unik;

        if (in_array($normalized, ['sub kegiatan', 'sub_kegiatan', 'subkegiatan'])) {
            if ($parentCode) {
                $siblingCount = self::where('parent_id', $parentId)->where('tahun', $tahun)->count() + 1;

                return sprintf('%s.%04d', $parentCode, $siblingCount);
            }
            $count = self::whereIn(DB::raw('LOWER(jenis_sasaran)'), ['sub kegiatan', 'sub_kegiatan', 'subkegiatan'])
                ->where('tahun', $tahun)->count() + 1;

            return sprintf('5.01.01.2.01.%04d', $count);
        }

        if (in_array($normalized, ['kegiatan'])) {
            if ($parentCode) {
                $siblingCount = self::where('parent_id', $parentId)->where('tahun', $tahun)->count() + 1;

                return sprintf('%s.2.%02d', $parentCode, $siblingCount);
            }
            $count = self::whereIn(DB::raw('LOWER(jenis_sasaran)'), ['kegiatan'])
                ->where('tahun', $tahun)->count() + 1;

            return sprintf('5.01.01.2.%02d', $count);
        }

        if (in_array($normalized, ['program'])) {
            if ($parentCode) {
                $siblingCount = self::where('parent_id', $parentId)->where('tahun', $tahun)->count() + 1;

                return sprintf('%s.%02d', $parentCode, $siblingCount);
            }
            $count = self::whereIn(DB::raw('LOWER(jenis_sasaran)'), ['program'])
                ->where('tahun', $tahun)->count() + 1;

            return sprintf('5.01.%02d', $count);
        }

        // Sasaran / Tujuan / Root
        if ($parentCode) {
            $siblingCount = self::where('parent_id', $parentId)->where('tahun', $tahun)->count() + 1;

            return sprintf('%s.%02d', $parentCode, $siblingCount);
        }

        $rootCount = self::whereNull('parent_id')->where('tahun', $tahun)->count() + 1;
        if ($rootCount === 1) {
            return '5.01';
        }

        return sprintf('5.%02d', $rootCount);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(PohonKinerja::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(PohonKinerja::class, 'parent_id')
            ->orderBy('id');
    }

    public function rencanaAksi(): BelongsTo
    {
        return $this->belongsTo(RencanaAksi::class, 'rencana_aksi_id');
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function bidangs(): BelongsToMany
    {
        return $this->belongsToMany(Bidang::class, 'pohon_kinerja_bidang')
            ->withTimestamps();
    }

    public function getPenanggungJawabLabelAttribute(): string
    {
        if ($this->relationLoaded('bidangs') && $this->bidangs->isNotEmpty()) {
            return $this->bidangs->pluck('nama')->implode(', ');
        }

        if ($this->relationLoaded('bidang') && $this->bidang) {
            return $this->bidang->nama;
        }

        if ($this->bidang) {
            return $this->bidang->nama;
        }

        $bList = $this->bidangs()->pluck('nama');
        if ($bList->isNotEmpty()) {
            return $bList->implode(', ');
        }

        return $this->penanggung_jawab_teks ?: 'Belum Ditentukan';
    }

    public function isKegiatan(): bool
    {
        return strtolower((string) $this->jenis_sasaran) === 'kegiatan';
    }

    public function isSubKegiatan(): bool
    {
        return in_array(strtolower((string) $this->jenis_sasaran), ['sub kegiatan', 'sub_kegiatan', 'subkegiatan']);
    }
}
