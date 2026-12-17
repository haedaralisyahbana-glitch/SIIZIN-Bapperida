<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Tahun extends Model
{
    protected $table = 'tahun';

    protected $fillable = [
        'tahun',
        'status',
        'is_default',
        'keterangan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'is_default' => 'boolean',
        ];
    }

    /**
     * Scope query untuk tahun berstatus aktif.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Daftar seluruh tahun yang aktif untuk dropdown dan validasi.
     *
     * @return Collection<int, self>
     */
    public static function daftarTahun(): Collection
    {
        return static::query()
            ->where('status', 'aktif')
            ->orderBy('tahun', 'asc')
            ->get();
    }

    /**
     * Ambil tahun aktif utama/default dari database.
     */
    public static function tahunDefault(): int
    {
        $default = static::query()
            ->where('status', 'aktif')
            ->where('is_default', true)
            ->value('tahun');

        if ($default) {
            return (int) $default;
        }

        $pertama = static::query()
            ->where('status', 'aktif')
            ->orderBy('tahun', 'asc')
            ->value('tahun');

        if ($pertama) {
            return (int) $pertama;
        }

        return (int) config('moci.tahun_aktif', 2026);
    }

    /**
     * Periksa apakah suatu tahun valid dan aktif di database.
     */
    public static function isValid(?int $tahun): bool
    {
        if (! $tahun) {
            return false;
        }

        return static::query()
            ->where('tahun', $tahun)
            ->where('status', 'aktif')
            ->exists();
    }

    /**
     * Daftarkan tahun baru ke sistem.
     */
    public static function tambahTahun(
        int $tahun,
        string $status = 'aktif',
        bool $isDefault = false,
        ?string $keterangan = null
    ): self {
        if ($isDefault) {
            static::query()->update(['is_default' => false]);
        }

        return static::updateOrCreate(
            ['tahun' => $tahun],
            [
                'status' => $status,
                'is_default' => $isDefault,
                'keterangan' => $keterangan ?? "Tahun Anggaran {$tahun}",
            ]
        );
    }
}
