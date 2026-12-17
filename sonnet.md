# DOKUMENTASI STRUKTUR BASIS DATA & ELOQUENT MODEL
## Aplikasi MOCI Bapperida (Pohon Kinerja, Master IKU, Target IKU)

Dokumen ini memuat skema aktual database, seluruh file migrasi terkait, definisi Model Eloquent lengkap (`$fillable`, relasi, `$casts`), serta seeder referensi aktif (`DemoDataSeeder.php`) sebagai sumber kebenaran teknis (*Single Source of Truth*).

---

## DAFTAR ISI
1. [Hasil DESCRIBE Skema MySQL Aktual](#1-hasil-describe-skema-mysql-aktual)
2. [File-File Migrasi Database](#2-file-file-migrasi-database)
   - `create_bidang_table.php`
   - `create_pohon_kinerja_table.php`
   - `update_pohon_kinerja_table.php` (Pivot `pohon_kinerja_bidang`)
   - `create_indikator_kinerja_table.php`
   - `create_target_kinerja_table.php`
   - `create_iku_bidang_and_update_target_kinerja_table.php` (Pivot `iku_bidang` & `target_kinerja.bidang_id`)
3. [Definisi Model Eloquent](#3-definisi-model-eloquent)
   - `App\Models\Bidang`
   - `App\Models\PohonKinerja`
   - `App\Models\IndikatorKinerja`
   - `App\Models\TargetKinerja`
4. [File Seeder Aktif: DemoDataSeeder.php](#4-file-seeder-aktif-demodataseederphp)

---

## 1. HASIL DESCRIBE SKEMA MYSQL AKTUAL

Diperoleh langsung dari database aktif `db_moci`:

### Tabel: `bidang`
```text
Field                     Type                 Null     Key   Default         Extra
--------------------------------------------------------------------------------
id                        bigint unsigned      NO       PRI   NULL            auto_increment
nama                      varchar(255)         NO             NULL            
kode                      varchar(255)         YES            NULL            
created_at                timestamp            YES            NULL            
updated_at                timestamp            YES            NULL            
```

### Tabel: `pohon_kinerja`
```text
Field                     Type                 Null     Key   Default         Extra
--------------------------------------------------------------------------------
id                        bigint unsigned      NO       PRI   NULL            auto_increment
kode_unik                 varchar(50)          YES      MUL   NULL            
parent_id                 bigint unsigned      YES      MUL   NULL            
bidang_id                 bigint unsigned      YES      MUL   NULL            
penanggung_jawab_teks     varchar(255)         YES            NULL            
jenis_sasaran             varchar(255)         NO             Tujuan          
deskripsi                 text                 NO             NULL            
tahun                     year                 NO             NULL            
created_at                timestamp            YES            NULL            
updated_at                timestamp            YES            NULL            
```

### Tabel Pivot: `pohon_kinerja_bidang`
```text
Field                     Type                 Null     Key   Default         Extra
--------------------------------------------------------------------------------
id                        bigint unsigned      NO       PRI   NULL            auto_increment
pohon_kinerja_id          bigint unsigned      NO       MUL   NULL            
bidang_id                 bigint unsigned      NO       MUL   NULL            
created_at                timestamp            YES            NULL            
updated_at                timestamp            YES            NULL            
```

### Tabel: `indikator_kinerja` (Master IKU)
```text
Field                     Type                 Null     Key   Default         Extra
--------------------------------------------------------------------------------
id                        bigint unsigned      NO       PRI   NULL            auto_increment
pohon_kinerja_id          bigint unsigned      NO       MUL   NULL            
nama_iku                  varchar(255)         NO             NULL            
satuan                    varchar(255)         NO             NULL            
formula                   text                 YES            NULL            
sifat_indikator           enum('positive','negative') NO      positive        
created_at                timestamp            YES            NULL            
updated_at                timestamp            YES            NULL            
```

### Tabel Pivot: `iku_bidang`
```text
Field                     Type                 Null     Key   Default         Extra
--------------------------------------------------------------------------------
id                        bigint unsigned      NO       PRI   NULL            auto_increment
indikator_id              bigint unsigned      NO       MUL   NULL            
bidang_id                 bigint unsigned      NO       MUL   NULL            
created_at                timestamp            YES            NULL            
updated_at                timestamp            YES            NULL            
```

### Tabel: `target_kinerja` (Target IKU)
```text
Field                     Type                 Null     Key   Default         Extra
--------------------------------------------------------------------------------
id                        bigint unsigned      NO       PRI   NULL            auto_increment
indikator_id              bigint unsigned      NO       MUL   NULL            
bidang_id                 bigint unsigned      YES      MUL   NULL            
tahun                     year                 NO             NULL            
target_tahun              decimal(15,2)        NO             0.00            
target_t1                 decimal(15,2)        NO             0.00            
target_t2                 decimal(15,2)        NO             0.00            
target_t3                 decimal(15,2)        NO             0.00            
target_t4                 decimal(15,2)        NO             0.00            
pagu_rp                   decimal(20,2)        NO             0.00            
created_at                timestamp            YES            NULL            
updated_at                timestamp            YES            NULL            
```

---

## 2. FILE-FILE MIGRASI DATABASE

### A. `database/migrations/2026_09_02_040000_create_bidang_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bidang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang');
    }
};
```

---

### B. `database/migrations/2026_09_02_040200_create_pohon_kinerja_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pohon_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()
                ->constrained('pohon_kinerja')->cascadeOnDelete();
            $table->foreignId('bidang_id')->nullable()
                ->constrained('bidang')->nullOnDelete();
            $table->string('jenis_sasaran')->default('Tujuan');
            $table->text('deskripsi');
            $table->year('tahun');
            $table->timestamps();

            $table->index(['parent_id', 'tahun']);
            $table->index(['bidang_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pohon_kinerja');
    }
};
```

---

### C. `database/migrations/2026_09_05_230000_update_pohon_kinerja_table.php` (Pivot `pohon_kinerja_bidang`)
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pohon_kinerja', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->string('jenis_sasaran')->default('Tujuan')->change();
            }
            $table->string('kode_unik', 50)->nullable()->after('id')->index();
            $table->string('penanggung_jawab_teks')->nullable()->after('bidang_id');
        });

        if (! Schema::hasTable('pohon_kinerja_bidang')) {
            Schema::create('pohon_kinerja_bidang', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pohon_kinerja_id')->constrained('pohon_kinerja')->cascadeOnDelete();
                $table->foreignId('bidang_id')->constrained('bidang')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['pohon_kinerja_id', 'bidang_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pohon_kinerja_bidang');

        Schema::table('pohon_kinerja', function (Blueprint $table) {
            $table->dropColumn(['kode_unik', 'penanggung_jawab_teks']);
        });
    }
};
```

---

### D. `database/migrations/2026_09_02_040300_create_indikator_kinerja_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pohon_kinerja_id')
                ->constrained('pohon_kinerja')->cascadeOnDelete();
            $table->string('nama_iku');
            $table->string('satuan');
            $table->text('formula')->nullable();
            $table->enum('sifat_indikator', ['positive', 'negative'])->default('positive');
            $table->timestamps();

            $table->index('pohon_kinerja_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_kinerja');
    }
};
```

---

### E. `database/migrations/2026_09_02_040400_create_target_kinerja_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indikator_id')
                ->constrained('indikator_kinerja')->cascadeOnDelete();
            $table->year('tahun');
            $table->decimal('target_tahun', 15, 2)->default(0);
            $table->decimal('target_t1', 15, 2)->default(0);
            $table->decimal('target_t2', 15, 2)->default(0);
            $table->decimal('target_t3', 15, 2)->default(0);
            $table->decimal('target_t4', 15, 2)->default(0);
            $table->decimal('pagu_rp', 20, 2)->default(0);
            $table->timestamps();

            $table->unique(['indikator_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_kinerja');
    }
};
```

---

### F. `database/migrations/2026_09_06_010000_create_iku_bidang_and_update_target_kinerja_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('iku_bidang')) {
            Schema::create('iku_bidang', function (Blueprint $table) {
                $table->id();
                $table->foreignId('indikator_id')->constrained('indikator_kinerja')->cascadeOnDelete();
                $table->foreignId('bidang_id')->constrained('bidang')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['indikator_id', 'bidang_id']);
            });
        }

        Schema::table('target_kinerja', function (Blueprint $table) {
            if (! Schema::hasColumn('target_kinerja', 'bidang_id')) {
                $table->foreignId('bidang_id')->nullable()->after('indikator_id')->constrained('bidang')->cascadeOnDelete();
            }

            // MySQL requires an existing index on the foreign key column (indikator_id)
            // before dropping the composite unique index that previously backed it.
            $table->index('indikator_id', 'target_kinerja_indikator_id_index');
        });

        Schema::table('target_kinerja', function (Blueprint $table) {
            try {
                $table->dropUnique(['indikator_id', 'tahun']);
            } catch (Throwable $e) {
                // Ignore if already dropped
            }

            try {
                $table->unique(['indikator_id', 'bidang_id', 'tahun']);
            } catch (Throwable $e) {
                // Ignore if already added
            }
        });
    }

    public function down(): void
    {
        Schema::table('target_kinerja', function (Blueprint $table) {
            try {
                $table->dropUnique(['indikator_id', 'bidang_id', 'tahun']);
            } catch (Throwable $e) {
                //
            }

            try {
                $table->unique(['indikator_id', 'tahun']);
            } catch (Throwable $e) {
                //
            }

            try {
                $table->dropIndex('target_kinerja_indikator_id_index');
            } catch (Throwable $e) {
                //
            }

            if (Schema::hasColumn('target_kinerja', 'bidang_id')) {
                $table->dropConstrainedForeignId('bidang_id');
            }
        });

        Schema::dropIfExists('iku_bidang');
    }
};
```

---

## 3. DEFINISI MODEL ELOQUENT

### A. `app/Models/Bidang.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $table = 'bidang';

    protected $fillable = ['nama', 'kode'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function pohonKinerja(): HasMany
    {
        return $this->hasMany(PohonKinerja::class);
    }

    public function indikatorKinerja(): BelongsToMany
    {
        return $this->belongsToMany(IndikatorKinerja::class, 'iku_bidang', 'bidang_id', 'indikator_id')
            ->withTimestamps();
    }

    public function targetKinerja(): HasMany
    {
        return $this->hasMany(TargetKinerja::class, 'bidang_id');
    }
}
```

---

### B. `app/Models/PohonKinerja.php`
```php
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
        'bidang_id',
        'jenis_sasaran',
        'deskripsi',
        'tahun',
        'kode_unik',
        'penanggung_jawab_teks',
    ];

    protected $casts = [
        'tahun' => 'integer',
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

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function bidangs(): BelongsToMany
    {
        return $this->belongsToMany(Bidang::class, 'pohon_kinerja_bidang')
            ->withTimestamps();
    }

    public function indikatorKinerja(): HasMany
    {
        return $this->hasMany(IndikatorKinerja::class);
    }

    public function masterIku(): HasMany
    {
        return $this->hasMany(IndikatorKinerja::class);
    }

    public function getMasterIkuIdAttribute(): ?int
    {
        return $this->indikatorKinerja()->value('id');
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
```

---

### C. `app/Models/IndikatorKinerja.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IndikatorKinerja extends Model
{
    protected $table = 'indikator_kinerja';

    protected $fillable = [
        'pohon_kinerja_id', 'nama_iku', 'satuan', 'formula', 'sifat_indikator',
    ];

    protected $casts = [
        'sifat_indikator' => 'string',
    ];

    public function pohonKinerja(): BelongsTo
    {
        return $this->belongsTo(PohonKinerja::class);
    }

    public function bidangs(): BelongsToMany
    {
        return $this->belongsToMany(Bidang::class, 'iku_bidang', 'indikator_id', 'bidang_id')
            ->withTimestamps();
    }

    public function targetKinerja(): HasMany
    {
        return $this->hasMany(TargetKinerja::class, 'indikator_id');
    }

    public function targetTahun(int $tahun, ?int $bidangId = null): ?TargetKinerja
    {
        return $this->targetKinerja()
            ->where('tahun', $tahun)
            ->when($bidangId, fn ($q) => $q->where('bidang_id', $bidangId))
            ->first();
    }

    public function getPenanggungJawabLabelAttribute(): string
    {
        if ($this->relationLoaded('bidangs') && $this->bidangs->isNotEmpty()) {
            return $this->bidangs->pluck('nama')->implode(', ');
        }

        $bList = $this->bidangs()->pluck('nama');
        if ($bList->isNotEmpty()) {
            return $bList->implode(', ');
        }

        return $this->pohonKinerja?->penanggung_jawab_label ?? 'BAPPERIDA';
    }

    public function isUnfavorable(): bool
    {
        return $this->sifat_indikator === 'negative';
    }
}
```

---

### D. `app/Models/TargetKinerja.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TargetKinerja extends Model
{
    protected $table = 'target_kinerja';

    protected $fillable = [
        'indikator_id', 'bidang_id', 'tahun',
        'target_tahun', 'target_t1', 'target_t2', 'target_t3', 'target_t4', 'pagu_rp',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'target_tahun' => 'decimal:2',
        'target_t1' => 'decimal:2',
        'target_t2' => 'decimal:2',
        'target_t3' => 'decimal:2',
        'target_t4' => 'decimal:2',
        'pagu_rp' => 'decimal:2',
    ];

    public function indikator(): BelongsTo
    {
        return $this->belongsTo(IndikatorKinerja::class, 'indikator_id');
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function realisasiKinerja(): HasMany
    {
        return $this->hasMany(RealisasiKinerja::class, 'target_id');
    }

    public function realisasiTriwulan(int $triwulan): ?RealisasiKinerja
    {
        return $this->realisasiKinerja()->where('triwulan', $triwulan)->first();
    }

    public function targetTriwulan(int $triwulan): float
    {
        return (float) ($this->{"target_t{$triwulan}"} ?? 0);
    }

    public function akumulasiTargetSampai(int $triwulan): float
    {
        $total = 0;
        for ($t = 1; $t <= $triwulan; $t++) {
            $total += (float) $this->{"target_t{$t}"};
        }

        return $total;
    }
}
```

---

## 4. FILE SEEDER AKTIF: `database/seeders/DemoDataSeeder.php`

File ini memuat struktur hierarki dan urutan seeding yang saat ini berjalan 100% lulus audit dan lolos seluruh test suite:

```php
<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\IndikatorKinerja;
use App\Models\PohonKinerja;
use App\Models\RealisasiKinerja;
use App\Models\TargetKinerja;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = (int) config('moci.tahun_aktif', 2026);

        $bidangSEKR = Bidang::where('kode', 'SEKR')->first();
        $bidangPPEPD = Bidang::where('kode', 'PPEPD')->first();
        $bidangPPM = Bidang::where('kode', 'PPM')->first();
        $bidangPSDA = Bidang::where('kode', 'PSDA')->first();
        $bidangINFRA = Bidang::where('kode', 'INFRA')->first();
        $bidangRIDA = Bidang::where('kode', 'RIDA')->first();

        // =========================================================================
        // 1. SEKRETARIAT (SEKR) - Akuntabilitas Kinerja & Administrasi Perencanaan
        // =========================================================================
        $ssSekr = $this->buatNode($bidangSEKR, null, 'Sasaran Strategis', 'Meningkatkan Akuntabilitas Kinerja dan Kualitas Pelayanan Administrasi Internal Bapperida', $tahun);
        $progSekr = $this->buatNode($bidangSEKR, $ssSekr, 'Program', 'Program Penunjang Urusan Pemerintahan Daerah Bapperida', $tahun);
        $kegSekr = $this->buatNode($bidangSEKR, $progSekr, 'Kegiatan', 'Administrasi Umum, Kepegawaian, dan Keuangan Perangkat Daerah', $tahun);
        $subkegSekr = $this->buatNode($bidangSEKR, $kegSekr, 'Sub Kegiatan', 'Penyusunan Dokumen Perencanaan dan Evaluasi Kinerja Internal Bapperida', $tahun);

        $ikuSekr1 = $this->buatIku($kegSekr, 'Nilai Evaluasi SAKIP Internal Bapperida', 'Nilai', 'Skor Penilaian Evaluasi Akuntabilitas Kinerja Internal', 'positive', [$bidangSEKR->id]);
        $targetSekr1 = $this->buatTarget($ikuSekr1, $tahun, 86.50, 80.00, 84.00, 85.50, 86.50, 850000000, $bidangSEKR->id);
        $this->buatRealisasi($targetSekr1, 1, 81.20, 195000000, 'disetujui');
        $this->buatRealisasi($targetSekr1, 2, 84.50, 420000000, 'disetujui');

        $ikuSekr2 = $this->buatIku($subkegSekr, 'Indeks Kepuasan Layanan Administrasi dan Keuangan Internal', 'Indeks', '(Total Skor Kepuasan Pegawai / Skor Maksimal) x 100', 'positive', [$bidangSEKR->id]);
        $targetSekr2 = $this->buatTarget($ikuSekr2, $tahun, 88.00, 82.00, 85.00, 86.50, 88.00, 450000000, $bidangSEKR->id);
        $this->buatRealisasi($targetSekr2, 1, 83.50, 110000000, 'disetujui');
        $this->buatRealisasi($targetSekr2, 2, 85.80, 225000000, 'disetujui');

        // =========================================================================
        // 2. BIDANG PPEPD - Perencanaan, Pengendalian dan Evaluasi Pembangunan
        // =========================================================================
        $ssPpepd = $this->buatNode($bidangPPEPD, null, 'Sasaran Strategis', 'Meningkatkan Kualitas Tata Kelola Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah', $tahun);
        $progPpepd = $this->buatNode($bidangPPEPD, $ssPpepd, 'Program', 'Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah', $tahun);
        $kegPpepd1 = $this->buatNode($bidangPPEPD, $progPpepd, 'Kegiatan', 'Koordinasi Perencanaan dan Penyusunan Dokumen Rencana Pembangunan Daerah (RPJMD/RKPD)', $tahun);
        $subkegPpepd1 = $this->buatNode($bidangPPEPD, $kegPpepd1, 'Sub Kegiatan', 'Fasilitasi dan Evaluasi Keselarasan Dokumen Perencanaan Pembangunan Daerah', $tahun);

        $ikuPpepd1 = $this->buatIku($kegPpepd1, 'Indeks Perencanaan Pembangunan Daerah', 'Indeks', '(I1 + I2 + I3 + I4 + I5) / 5', 'positive', [$bidangPPEPD->id]);
        $targetPpepd1 = $this->buatTarget($ikuPpepd1, $tahun, 85.00, 80.00, 82.50, 84.00, 85.00, 1500000000, $bidangPPEPD->id);
        $this->buatRealisasi($targetPpepd1, 1, 81.50, 360000000, 'menunggu_verifikasi', 'Sinkronisasi usulan Musrenbang kecamatan', 'Optimalkan aplikasi SIPD-RI');
        $this->buatRealisasi($targetPpepd1, 2, 83.40, 740000000, 'disetujui');

        $ikuPpepd2 = $this->buatIku($subkegPpepd1, 'Persentase Keselarasan RPJMD dan RKPD', '%', '(Program RKPD Selaras / Total Program RKPD) x 100%', 'positive', [$bidangPPEPD->id]);
        $targetPpepd2 = $this->buatTarget($ikuPpepd2, $tahun, 98.00, 90.00, 95.00, 98.00, 98.00, 600000000, $bidangPPEPD->id);
        $this->buatRealisasi($targetPpepd2, 1, 92.50, 145000000, 'disetujui');
        $this->buatRealisasi($targetPpepd2, 2, 96.00, 290000000, 'disetujui');

        $kegPpepd2 = $this->buatNode($bidangPPEPD, $progPpepd, 'Kegiatan', 'Penyelenggaraan Evaluasi Reformasi Birokrasi dan Kinerja Daerah', $tahun);
        $ikuPpepd3 = $this->buatIku($kegPpepd2, 'Indeks Reformasi Birokrasi', 'Indeks', 'Skor IRB = (Nilai Penilaian RB / Nilai Maksimal) x 100', 'positive', [$bidangPPEPD->id]);
        $targetPpepd3 = $this->buatTarget($ikuPpepd3, $tahun, 85.00, 80.00, 85.00, 87.00, 90.00, 850000000, $bidangPPEPD->id);
        $this->buatRealisasi($targetPpepd3, 1, 83.00, 210000000, 'disetujui');
        $this->buatRealisasi($targetPpepd3, 2, 86.20, 430000000, 'disetujui');

        // =========================================================================
        // 3. BIDANG PPM - Pemerintahan dan Pembangunan Manusia
        // =========================================================================
        $ssPpm = $this->buatNode($bidangPPM, null, 'Sasaran Strategis', 'Meningkatkan Kualitas SDM, Mutu Pendidikan, serta Mengurangi Kemiskinan dan Pengangguran', $tahun);

        // Program Tenaga Kerja & Sosial
        $progPpm1 = $this->buatNode($bidangPPM, $ssPpm, 'Program', 'Program Peningkatan Kualitas Tenaga Kerja dan Penanggulangan Kemiskinan', $tahun);
        $kegPpm1 = $this->buatNode($bidangPPM, $progPpm1, 'Kegiatan', 'Pelatihan Tenaga Kerja Berbasis Kompetensi dan Pemberdayaan Sosial', $tahun);
        $subkegPpm1 = $this->buatNode($bidangPPM, $kegPpm1, 'Sub Kegiatan', 'Pemetaan Ketenagakerjaan dan Fasilitasi Penempatan Tenaga Kerja', $tahun);

        // IKU Unfavorable: Pengangguran
        $ikuPpm1 = $this->buatIku($kegPpm1, 'Tingkat Pengangguran Terbuka', '%', '(Jumlah Pengangguran / Jumlah Angkatan Kerja) x 100%', 'negative', [$bidangPPM->id]);
        $targetPpm1 = $this->buatTarget($ikuPpm1, $tahun, 6.20, 6.30, 6.20, 6.10, 6.00, 800000000, $bidangPPM->id);
        $this->buatRealisasi($targetPpm1, 1, 6.35, 190000000, 'disetujui');
        $this->buatRealisasi($targetPpm1, 2, 6.05, 410000000, 'disetujui');

        // IKU Unfavorable: Kemiskinan
        $ikuPpm2 = $this->buatIku($subkegPpm1, 'Tingkat Kemiskinan Daerah', '%', '(Jumlah Penduduk Miskin / Total Penduduk) x 100%', 'negative', [$bidangPPM->id]);
        $targetPpm2 = $this->buatTarget($ikuPpm2, $tahun, 7.10, 7.30, 7.20, 7.10, 7.00, 950000000, $bidangPPM->id);
        $this->buatRealisasi($targetPpm2, 1, 7.25, 230000000, 'disetujui');
        $this->buatRealisasi($targetPpm2, 2, 7.08, 480000000, 'disetujui');

        // Program Kesehatan & Pendidikan
        $progPpm2 = $this->buatNode($bidangPPM, $ssPpm, 'Program', 'Program Peningkatan Kesehatan dan Gizi Masyarakat', $tahun);
        $kegPpm2 = $this->buatNode($bidangPPM, $progPpm2, 'Kegiatan', 'Penyelenggaraan Imunisasi dan Penanganan Stunting Terpadu', $tahun);

        $ikuPpm3 = $this->buatIku($kegPpm2, 'Cakupan Imunisasi Dasar Lengkap pada Bayi', '%', '(Jumlah Bayi Imunisasi Lengkap / Target Bayi) x 100%', 'positive', [$bidangPPM->id]);
        $targetPpm3 = $this->buatTarget($ikuPpm3, $tahun, 90.00, 22.00, 45.00, 68.00, 90.00, 2100000000, $bidangPPM->id);
        $this->buatRealisasi($targetPpm3, 1, 21.50, 510000000, 'disetujui');
        $this->buatRealisasi($targetPpm3, 2, 44.80, 1050000000, 'disetujui');

        $ikuPpm4 = $this->buatIku($kegPpm2, 'Prevalensi Stunting pada Balita', '%', '(Balita Stunting / Total Balita Diukur) x 100%', 'negative', [$bidangPPM->id]);
        $targetPpm4 = $this->buatTarget($ikuPpm4, $tahun, 14.00, 16.00, 15.20, 14.60, 14.00, 1800000000, $bidangPPM->id);
        $this->buatRealisasi($targetPpm4, 1, 15.80, 420000000, 'disetujui');
        $this->buatRealisasi($targetPpm4, 2, 14.90, 890000000, 'disetujui');

        $kegPpm3 = $this->buatNode($bidangPPM, $progPpm2, 'Kegiatan', 'Pembangunan dan Rehabilitasi Sarana Pendidikan dan Ruang Kelas', $tahun);
        $ikuPpm5 = $this->buatIku($kegPpm3, 'Jumlah Ruang Kelas Baru yang Dibangun', 'Ruang', 'Jumlah RKB selesai dibangun dan dapat digunakan', 'positive', [$bidangPPM->id]);
        $targetPpm5 = $this->buatTarget($ikuPpm5, $tahun, 24.00, 4.00, 8.00, 8.00, 4.00, 4500000000, $bidangPPM->id);
        $this->buatRealisasi($targetPpm5, 1, 2.00, 950000000, 'revisi', 'Keterlambatan proses tender pengadaan', 'Percepat penunjukan penyedia jasa');

        // =========================================================================
        // 4. BIDANG PSDA - Perekonomian dan Sumber Daya Alam
        // =========================================================================
        $ssPsda = $this->buatNode($bidangPSDA, null, 'Sasaran Strategis', 'Meningkatkan Pertumbuhan Ekonomi Daerah Berbasis Potensi Unggulan dan Ketahanan Pangan', $tahun);
        $progPsda = $this->buatNode($bidangPSDA, $ssPsda, 'Program', 'Program Pemberdayaan Ekonomi Kerakyatan, Koperasi, Pertanian dan Pangan', $tahun);
        $kegPsda = $this->buatNode($bidangPSDA, $progPsda, 'Kegiatan', 'Fasilitasi Pengembangan Klaster UMKM dan Agribisnis Pertanian Unggulan', $tahun);
        $subkegPsda = $this->buatNode($bidangPSDA, $kegPsda, 'Sub Kegiatan', 'Pendampingan Akses Pembiayaan, Legalitas, dan Pemasaran Produk UMKM', $tahun);

        $ikuPsda1 = $this->buatIku($kegPsda, 'Laju Pertumbuhan Sektor Pertanian dan UMKM', '%', '(Realisasi Pertumbuhan / Target Pertumbuhan) x 100%', 'positive', [$bidangPSDA->id]);
        $targetPsda1 = $this->buatTarget($ikuPsda1, $tahun, 5.20, 5.00, 5.20, 5.30, 5.30, 3200000000, $bidangPSDA->id);
        $this->buatRealisasi($targetPsda1, 1, 5.10, 750000000, 'disetujui');
        $this->buatRealisasi($targetPsda1, 2, 5.25, 1600000000, 'disetujui');

        $ikuPsda2 = $this->buatIku($subkegPsda, 'Rasio Kemandirian Pangan Pokok Daerah', '%', '(Ketersediaan Pangan Utama / Kebutuhan Pangan Daerah) x 100%', 'positive', [$bidangPSDA->id]);
        $targetPsda2 = $this->buatTarget($ikuPsda2, $tahun, 92.00, 88.00, 90.00, 91.00, 92.00, 1100000000, $bidangPSDA->id);
        $this->buatRealisasi($targetPsda2, 1, 89.20, 260000000, 'disetujui');
        $this->buatRealisasi($targetPsda2, 2, 90.70, 540000000, 'disetujui');

        // =========================================================================
        // 5. BIDANG INFRASTRUKTUR & KEWILAYAHAN (INFRA)
        // =========================================================================
        $ssInfra = $this->buatNode($bidangINFRA, null, 'Sasaran Strategis', 'Mewujudkan Infrastruktur Wilayah yang Berkeadilan, Andal, dan Berkelanjutan', $tahun);
        $progInfra = $this->buatNode($bidangINFRA, $ssInfra, 'Program', 'Program Penyelenggaraan Jalan, Jembatan, dan Penataan Ruang Wilayah', $tahun);
        $kegInfra = $this->buatNode($bidangINFRA, $progInfra, 'Kegiatan', 'Pemeliharaan, Peningkatan, dan Penanganan Jalan Kabupaten', $tahun);
        $subkegInfra = $this->buatNode($bidangINFRA, $kegInfra, 'Sub Kegiatan', 'Penyusunan Rencana Teknis dan Penanganan Rekonstruksi Jalan Strategis', $tahun);

        $ikuInfra1 = $this->buatIku($kegInfra, 'Persentase Kemantapan Jalan Kabupaten', '%', '(Panjang Jalan Kondisi Mantap / Total Panjang Jalan) x 100%', 'positive', [$bidangINFRA->id]);
        $targetInfra1 = $this->buatTarget($ikuInfra1, $tahun, 82.50, 78.00, 80.00, 81.50, 82.50, 8500000000, $bidangINFRA->id);
        $this->buatRealisasi($targetInfra1, 1, 78.40, 1800000000, 'disetujui');
        $this->buatRealisasi($targetInfra1, 2, 80.60, 4100000000, 'disetujui');

        $ikuInfra2 = $this->buatIku($kegInfra, 'Persentase Serapan Anggaran Program Infrastruktur', '%', '(Realisasi Serapan Anggaran / Pagu Anggaran) x 100%', 'positive', [$bidangINFRA->id]);
        $targetInfra2 = $this->buatTarget($ikuInfra2, $tahun, 100.00, 25.00, 50.00, 75.00, 100.00, 12500000000, $bidangINFRA->id);
        $this->buatRealisasi($targetInfra2, 1, 21.00, 2625000000, 'disetujui');
        $this->buatRealisasi($targetInfra2, 2, 45.80, 5725000000, 'revisi', 'Kendala proses lelang ulang paket jalan', 'Percepat penandatanganan kontrak pelaksana', 'Tingkatkan serapan fisik di Triwulan III.');

        // =========================================================================
        // 6. BIDANG RISET DAN INOVASI DAERAH (RIDA)
        // =========================================================================
        $ssRida = $this->buatNode($bidangRIDA, null, 'Sasaran Strategis', 'Meningkatkan Ekosistem Riset, Inovasi Daerah, dan Penerapan Iptek', $tahun);
        $progRida = $this->buatNode($bidangRIDA, $ssRida, 'Program', 'Program Riset, Pengkajian Kebijakan, dan Fasilitasi Inovasi Daerah', $tahun);
        $kegRida = $this->buatNode($bidangRIDA, $progRida, 'Kegiatan', 'Pembinaan Inovasi Daerah dan Riset Kebijakan Pembangunan', $tahun);
        $subkegRida = $this->buatNode($bidangRIDA, $kegRida, 'Sub Kegiatan', 'Fasilitasi Pendaftaran HKI dan Lomba Kreativitas Inovasi (Krenova)', $tahun);

        $ikuRida1 = $this->buatIku($kegRida, 'Indeks Inovasi Daerah', 'Skor', 'Skor Penilaian Indeks Inovasi Daerah Kemendagri', 'positive', [$bidangRIDA->id]);
        $targetRida1 = $this->buatTarget($ikuRida1, $tahun, 68.00, 60.00, 65.00, 68.00, 70.00, 1500000000, $bidangRIDA->id);
        $this->buatRealisasi($targetRida1, 1, 62.00, 320000000, 'disetujui');
        $this->buatRealisasi($targetRida1, 2, 67.50, 780000000, 'menunggu_verifikasi', 'Proposal inovasi OPD sedang diverifikasi', 'Percepat validasi berkas IID');

        $ikuRida2 = $this->buatIku($subkegRida, 'Persentase Hasil Riset Inovasi yang Termanfaatkan', '%', '(riset_matang / total_riset) * 100', 'positive', [$bidangRIDA->id]);
        $targetRida2 = $this->buatTarget($ikuRida2, $tahun, 75.00, 20.00, 45.00, 65.00, 75.00, 750000000, $bidangRIDA->id);
        $this->buatRealisasi($targetRida2, 1, 22.00, 160000000, 'disetujui');
        $this->buatRealisasi($targetRida2, 2, 46.50, 345000000, 'disetujui');

        // =========================================================================
        // Data Historis Tahun 2025 (untuk Multi-Year Trend Analysis - PRD §6)
        // =========================================================================
        $this->seedHistorical2025();
    }

    protected function buatNode(Bidang $bidang, ?PohonKinerja $parent, string $jenis, string $deskripsi, int $tahun): PohonKinerja
    {
        $node = PohonKinerja::create([
            'parent_id' => $parent?->id,
            'bidang_id' => $bidang->id,
            'jenis_sasaran' => $jenis,
            'deskripsi' => $deskripsi,
            'tahun' => $tahun,
        ]);

        $node->bidangs()->sync([$bidang->id]);

        return $node;
    }

    protected function buatIku(PohonKinerja $node, string $nama, string $satuan, string $formula, string $sifat, array $bidangIds = []): IndikatorKinerja
    {
        $iku = IndikatorKinerja::create([
            'pohon_kinerja_id' => $node->id,
            'nama_iku' => $nama,
            'satuan' => $satuan,
            'formula' => $formula,
            'sifat_indikator' => $sifat,
        ]);

        $bidangIds = ! empty($bidangIds) ? $bidangIds : (array) ($node->bidang_id ?: $node->bidangs->pluck('id')->toArray());
        if (! empty($bidangIds)) {
            $iku->bidangs()->sync($bidangIds);
        }

        return $iku;
    }

    protected function buatTarget(IndikatorKinerja $iku, int $tahun, float $tahunan, float $t1, float $t2, float $t3, float $t4, float $pagu, ?int $bidangId = null): TargetKinerja
    {
        $bidangId = $bidangId ?: ($iku->pohonKinerja?->bidang_id ?: $iku->bidangs->first()?->id);
        if ($bidangId) {
            $iku->bidangs()->syncWithoutDetaching([$bidangId]);
        }

        return TargetKinerja::create([
            'indikator_id' => $iku->id,
            'bidang_id' => $bidangId,
            'tahun' => $tahun,
            'target_tahun' => $tahunan,
            'target_t1' => $t1,
            'target_t2' => $t2,
            'target_t3' => $t3,
            'target_t4' => $t4,
            'pagu_rp' => $pagu,
        ]);
    }

    protected function buatRealisasi(TargetKinerja $target, int $triwulan, float $fisik, float $rp, string $status, ?string $kendala = null, ?string $solusi = null, ?string $catatan = null): void
    {
        RealisasiKinerja::create([
            'target_id' => $target->id,
            'triwulan' => $triwulan,
            'realisasi_fisik' => $fisik,
            'realisasi_rp' => $rp,
            'kendala' => $kendala,
            'solusi' => $solusi,
            'status' => $status,
            'catatan_verifikator' => $catatan,
            'verified_at' => in_array($status, ['disetujui', 'revisi']) ? now() : null,
        ]);
    }

    protected function seedHistorical2025(): void
    {
        $tahunLalu = 2025;

        $bidangSEKR = Bidang::where('kode', 'SEKR')->first();
        $bidangPPEPD = Bidang::where('kode', 'PPEPD')->first();
        $bidangPPM = Bidang::where('kode', 'PPM')->first();
        $bidangPSDA = Bidang::where('kode', 'PSDA')->first();
        $bidangINFRA = Bidang::where('kode', 'INFRA')->first();
        $bidangRIDA = Bidang::where('kode', 'RIDA')->first();

        // 1. Sekretariat 2025
        $ssSekr = $this->buatNode($bidangSEKR, null, 'Sasaran Strategis', 'Meningkatkan Akuntabilitas Kinerja dan Kualitas Pelayanan Administrasi Internal Bapperida', $tahunLalu);
        $kegSekr = $this->buatNode($bidangSEKR, $ssSekr, 'Kegiatan', 'Administrasi Umum, Kepegawaian, dan Keuangan Perangkat Daerah', $tahunLalu);
        $ikuSekr = $this->buatIku($kegSekr, 'Nilai Evaluasi SAKIP Internal Bapperida', 'Nilai', 'Skor Penilaian Evaluasi Akuntabilitas Kinerja Internal', 'positive', [$bidangSEKR->id]);
        $tSekr = $this->buatTarget($ikuSekr, $tahunLalu, 84.50, 78.00, 82.00, 83.50, 84.50, 780000000, $bidangSEKR->id);
        $this->buatRealisasi($tSekr, 1, 79.50, 180000000, 'disetujui');
        $this->buatRealisasi($tSekr, 2, 82.30, 390000000, 'disetujui');

        // 2. Indeks Reformasi Birokrasi PPEPD 2025
        $ssPpepd = $this->buatNode($bidangPPEPD, null, 'Sasaran Strategis', 'Meningkatkan Kualitas Tata Kelola Pemerintahan dan Pelayanan Publik', $tahunLalu);
        $kegPpepd = $this->buatNode($bidangPPEPD, $ssPpepd, 'Kegiatan', 'Penyelenggaraan Pengembangan Indeks Reformasi Birokrasi', $tahunLalu);
        $ikuPpepd = $this->buatIku($kegPpepd, 'Indeks Reformasi Birokrasi', 'Indeks', 'Skor IRB = (Nilai Penilaian RB / Nilai Maksimal) x 100', 'positive', [$bidangPPEPD->id]);
        $tPpepd = $this->buatTarget($ikuPpepd, $tahunLalu, 83.00, 78.00, 82.00, 84.00, 83.00, 1400000000, $bidangPPEPD->id);
        $this->buatRealisasi($tPpepd, 1, 79.00, 340000000, 'disetujui');
        $this->buatRealisasi($tPpepd, 2, 80.00, 700000000, 'disetujui');

        // 3. Tingkat Pengangguran Terbuka PPM 2025
        $ssPpm = $this->buatNode($bidangPPM, null, 'Sasaran Strategis', 'Meningkatkan Mutu Pendidikan serta Menurunkan Tingkat Pengangguran', $tahunLalu);
        $kegPpm = $this->buatNode($bidangPPM, $ssPpm, 'Kegiatan', 'Pelatihan Kerja dan Pemetaan Ketenagakerjaan', $tahunLalu);
        $ikuPpm = $this->buatIku($kegPpm, 'Tingkat Pengangguran Terbuka', '%', '(Jumlah Pengangguran / Jumlah Angkatan Kerja) x 100%', 'negative', [$bidangPPM->id]);
        $tPpm = $this->buatTarget($ikuPpm, $tahunLalu, 6.40, 6.50, 6.40, 6.30, 6.20, 750000000, $bidangPPM->id);
        $this->buatRealisasi($tPpm, 1, 6.55, 180000000, 'disetujui');
        $this->buatRealisasi($tPpm, 2, 6.45, 390000000, 'disetujui');

        // 4. Persentase Serapan Anggaran INFRA 2025
        $ssInfra = $this->buatNode($bidangINFRA, null, 'Sasaran Strategis', 'Mewujudkan Infrastruktur Wilayah yang Berkeadilan dan Berkelanjutan', $tahunLalu);
        $kegInfra = $this->buatNode($bidangINFRA, $ssInfra, 'Kegiatan', 'Pemeliharaan dan Penanganan Jalan Kabupaten', $tahunLalu);
        $ikuInfra = $this->buatIku($kegInfra, 'Persentase Serapan Anggaran Program Infrastruktur', '%', '(Realisasi Serapan Anggaran / Pagu Anggaran) x 100%', 'positive', [$bidangINFRA->id]);
        $tInfra = $this->buatTarget($ikuInfra, $tahunLalu, 100.00, 25.00, 25.00, 25.00, 25.00, 11000000000, $bidangINFRA->id);
        $this->buatRealisasi($tInfra, 1, 24.00, 2700000000, 'disetujui');
        $this->buatRealisasi($tInfra, 2, 23.00, 2750000000, 'disetujui');

        // 5. Cakupan Imunisasi Dasar PPM 2025
        $ssPpm2 = $this->buatNode($bidangPPM, null, 'Sasaran Strategis', 'Meningkatkan Mutu Pendidikan serta Derajat Kesehatan', $tahunLalu);
        $kegPpm2 = $this->buatNode($bidangPPM, $ssPpm2, 'Kegiatan', 'Penyelenggaraan Imunisasi Dasar Lengkap', $tahunLalu);
        $ikuPpm2 = $this->buatIku($kegPpm2, 'Cakupan Imunisasi Dasar Lengkap pada Bayi', '%', '(Jumlah Bayi Imunisasi Lengkap / Target Bayi) x 100%', 'positive', [$bidangPPM->id]);
        $tPpm2 = $this->buatTarget($ikuPpm2, $tahunLalu, 88.00, 21.00, 22.00, 23.00, 22.00, 2000000000, $bidangPPM->id);
        $this->buatRealisasi($tPpm2, 1, 20.00, 480000000, 'disetujui');
        $this->buatRealisasi($tPpm2, 2, 21.50, 510000000, 'disetujui');

        // 6. Indeks Inovasi Daerah RIDA 2025
        $ssRida = $this->buatNode($bidangRIDA, null, 'Sasaran Strategis', 'Meningkatkan Ekosistem Riset, Inovasi, dan Daya Saing Iptek Daerah', $tahunLalu);
        $kegRida = $this->buatNode($bidangRIDA, $ssRida, 'Kegiatan', 'Pembinaan Inovasi Daerah dan Riset Kebijakan', $tahunLalu);
        $ikuRida = $this->buatIku($kegRida, 'Indeks Inovasi Daerah', 'Skor', 'Skor Penilaian Indeks Inovasi Daerah Kemendagri', 'positive', [$bidangRIDA->id]);
        $tRida = $this->buatTarget($ikuRida, $tahunLalu, 65.00, 58.00, 62.00, 65.00, 68.00, 1300000000, $bidangRIDA->id);
        $this->buatRealisasi($tRida, 1, 59.00, 300000000, 'disetujui');
        $this->buatRealisasi($tRida, 2, 63.00, 650000000, 'disetujui');
    }
}
```
