<?php

namespace App\Models;

use Database\Factories\RencanaAksiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RencanaAksi extends Model
{
    /** @use HasFactory<RencanaAksiFactory> */
    use HasFactory;

    protected $table = 'rencana_aksi';

    protected $fillable = [
        'parent_id',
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
        'indikator_renstra_id',
        'metadata_mapping_source',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'target_tw1' => 'decimal:2',
        'target_tw2' => 'decimal:2',
        'target_tw3' => 'decimal:2',
        'target_tw4' => 'decimal:2',
        'anggaran_rp' => 'decimal:2',
        'jadwal_bulan' => 'array',
        'bidang_id' => 'integer',
        'indikator_renstra_id' => 'integer',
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

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function indikatorRenstra(): BelongsTo
    {
        return $this->belongsTo(IndikatorRenstra::class, 'indikator_renstra_id');
    }

    public function monitoringIndikatorRenstra(): HasMany
    {
        return $this->hasMany(MonitoringIndikatorRenstra::class, 'rencana_aksi_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('id');
    }

    public function perubahan(): HasMany
    {
        return $this->hasMany(RencanaAksiPerubahan::class, 'rencana_aksi_id')
            ->where('tahun', $this->tahun)
            ->latest('updated_at');
    }

    public function latestPerubahan(): ?RencanaAksiPerubahan
    {
        return $this->perubahan()->first();
    }

    public function pohonKinerja(): HasOne
    {
        return $this->hasOne(PohonKinerja::class, 'rencana_aksi_id');
    }

    public function pengesahan()
    {
        return $this->hasOne(RencanaAksiPengesahan::class, 'tahun', 'tahun');
    }

    public function realisasi(): HasOne
    {
        return $this->hasOne(RealisasiRencanaAksi::class, 'rencana_aksi_id');
    }

    public function realisasiTahun(?int $tahun = null): HasOne
    {
        return $this->hasOne(RealisasiRencanaAksi::class, 'rencana_aksi_id')
            ->where('tahun', $tahun ?? $this->tahun);
    }

    public function monitoringSemua(): HasMany
    {
        return $this->hasMany(MonitoringRencanaAksi::class, 'rencana_aksi_id');
    }

    public function monitoringTriwulan(int $triwulan, ?int $tahun = null): HasOne
    {
        return $this->hasOne(MonitoringRencanaAksi::class, 'rencana_aksi_id')
            ->where('tahun', $tahun ?? $this->tahun)
            ->where('triwulan', $triwulan);
    }

    /**
     * Ambil monitoring untuk triwulan tertentu (method, bukan relation property).
     */
    public function getMonitoringUntukTriwulan(int $triwulan, ?int $tahun = null): ?MonitoringRencanaAksi
    {
        $tahun = $tahun ?? $this->tahun;

        return MonitoringRencanaAksi::where('rencana_aksi_id', $this->id)
            ->where('tahun', $tahun)
            ->where('triwulan', $triwulan)
            ->first();
    }

    /**
     * Resolusi penanggung jawab efektif: mencari ke atas hierarki jika pada node ini kosong.
     */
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

    /**
     * Resolusi bidang penanggung jawab efektif: bidang_id node ini,
     * jika null naik ke parent, hingga akar hierarki.
     */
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

    /**
     * Menghitung total bulan rencana (true pada jadwal_bulan) dari bulan 1 s.d. triwulan tertentu.
     */
    public function jumlahRencanaBulanSampai(int $triwulan): int
    {
        $maxBulan = min(12, max(1, $triwulan * 3));
        $normalized = $this->jadwalBulanNormalized();

        $count = 0;
        for ($i = 0; $i < $maxBulan; $i++) {
            if (! empty($normalized[$i])) {
                $count++;
            }
        }

        return $count;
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

    /**
     * Jenis turunan langsung yang valid untuk node ini.
     */
    public function jenisAnak(): ?string
    {
        return self::HIERARKI[$this->jenis] ?? null;
    }

    public function getNamaTampilAttribute(): string
    {
        return trim((string) $this->nama) !== '' ? (string) $this->nama : '(Tanpa Uraian)';
    }

    /**
     * Jadwal 12 bulan dinormalisasi menjadi array 12 boolean.
     *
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

    /**
     * Cek apakah node ini memiliki perubahan di Rencana Aksi Perubahan.
     */
    public function hasPerubahan(): bool
    {
        return $this->perubahan()->exists()
            || RencanaAksiPerubahan::where('tahun', $this->tahun)
                ->whereNull('rencana_aksi_id')
                ->where('nama', $this->nama)
                ->exists();
    }
}
