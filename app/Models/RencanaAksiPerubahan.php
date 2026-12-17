<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RencanaAksiPerubahan extends Model
{
    use HasFactory;

    protected $table = 'rencana_aksi_perubahan';

    protected $fillable = [
        'parent_id',
        'rencana_aksi_id',
        'tahun',
        'jenis',
        'nama',
        'indikator_kinerja_utama',
        'indikator',
        'target_indikator',
        'satuan',
        'target_tw1',
        'target_tw2',
        'target_tw3',
        'target_tw4',
        'anggaran_rp',
        'penanggung_jawab',
        'jadwal_bulan',
        'bidang_id',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'rencana_aksi_id' => 'integer',
        'target_tw1' => 'decimal:2',
        'target_tw2' => 'decimal:2',
        'target_tw3' => 'decimal:2',
        'target_tw4' => 'decimal:2',
        'anggaran_rp' => 'decimal:2',
        'jadwal_bulan' => 'array',
        'bidang_id' => 'integer',
    ];

    public const JENIS_TUJUAN = 'Tujuan';

    public const JENIS_SASARAN = 'Sasaran';

    public const JENIS_PROGRAM = 'Program';

    public const JENIS_KEGIATAN = 'Kegiatan';

    public const JENIS_SUB_KEGIATAN = 'Sub Kegiatan';

    public const JENIS_RENCANA_AKSI = 'Rencana Aksi';

    public const HIERARKI = [
        'Tujuan' => 'Sasaran',
        'Sasaran' => 'Program',
        'Program' => 'Kegiatan',
        'Kegiatan' => 'Sub Kegiatan',
        'Sub Kegiatan' => 'Rencana Aksi',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function rencanaAksi(): BelongsTo
    {
        return $this->belongsTo(RencanaAksi::class, 'rencana_aksi_id');
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('id');
    }

    public function pengesahan(): HasOne
    {
        return $this->hasOne(RencanaAksiPerubahanPengesahan::class, 'tahun', 'tahun');
    }

    public function penanggungJawabEfektif(): string
    {
        if (! empty($this->penanggung_jawab)) {
            return (string) $this->penanggung_jawab;
        }

        $current = $this->parent;
        while ($current !== null) {
            if (! empty($current->penanggung_jawab)) {
                return (string) $current->penanggung_jawab;
            }
            $current = $current->parent;
        }

        return 'BAPPERIDA';
    }

    public function bidangIdEfektif(): ?int
    {
        if ($this->bidang_id !== null) {
            return (int) $this->bidang_id;
        }

        $current = $this->parent;
        while ($current !== null) {
            if ($current->bidang_id !== null) {
                return (int) $current->bidang_id;
            }
            $current = $current->parent;
        }

        return null;
    }

    public function isTujuan(): bool
    {
        return $this->jenis === self::JENIS_TUJUAN;
    }

    public function isSasaran(): bool
    {
        return $this->jenis === self::JENIS_SASARAN;
    }

    public function isProgram(): bool
    {
        return $this->jenis === self::JENIS_PROGRAM;
    }

    public function isKegiatan(): bool
    {
        return $this->jenis === self::JENIS_KEGIATAN;
    }

    public function isSubKegiatan(): bool
    {
        return $this->jenis === self::JENIS_SUB_KEGIATAN;
    }

    public function isRencanaAksi(): bool
    {
        return $this->jenis === self::JENIS_RENCANA_AKSI;
    }

    public function jenisAnak(): ?string
    {
        return self::HIERARKI[$this->jenis] ?? null;
    }

    public function getNamaTampilAttribute(): string
    {
        return trim((string) $this->nama) !== '' ? (string) $this->nama : '(Tanpa Uraian)';
    }

    /**
     * @return array<bool>
     */
    public function jadwalBulanNormalized(): array
    {
        $jadwal = $this->jadwal_bulan ?? [];

        $hasil = [];
        for ($i = 1; $i <= 12; $i++) {
            $hasil[] = (bool) ($jadwal[$i - 1] ?? $jadwal[(string) $i] ?? false);
        }

        return $hasil;
    }
}
