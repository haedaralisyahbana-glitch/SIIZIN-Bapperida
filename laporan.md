# LAPORAN AUDIT & TESTING PROJECT LARAVEL

**Proyek:** MOCI Bapperida (Monitoring & Otomatisasi Capaian Indikator) — `cake_bapperida`
**Tanggal audit:** 11 September 2026
**Metode:** Audit read-only (tidak ada source code / database / data yang diubah), verifikasi kode (grep/read), menjalankan test suite terisolasi (sqlite `:memory:` — terverifikasi di `phpunit.xml`, tidak menyentuh DB dev), dan pemeriksaan log.
**Status format:** PASS / FAIL / BLOCKED / SKIPPED / UNVERIFIED / TIDAK DITEMUKAN / TIDAK DAPAT DIVERIFIKASI

---

## 1. RINGKASAN EKSEKUTIF

Proyek adalah aplikasi monitoring kinerja berbasis **Laravel 13.29 + Livewire 4.4 + Tailwind v4** dengan 3 role (Admin Perencana, Operator Bidang, Pimpinan). Kondisi umum: **aktif dikembangkan, inti fungsional teruji (81/81 test PASS, 359 asersi)**, namun **belum layak production** karena ditemukan 3 temuan CRITICAL, 7 HIGH, 15 MEDIUM, 15 LOW (total 40 bug terdokumentasi), 6 isu keamanan signifikan, dan 0 regression terdeteksi.

Temuan paling kritis:
1. **Seluruh aksi "Kelola Pengguna" (buat/edit/reset password/nonaktifkan) tidak punya otorisasi level aksi** — hanya dilindungi middleware route yang TIDAK berjalan pada request update Livewire (`app/Livewire/Admin/Users/Index.php:61-151`).
2. **Import Rencana Aksi mode replace menghapus cascade seluruh data monev (realisasi + monitoring, termasuk yang sudah disetujui) tahun tersebut** tanpa peringatan (`app/Services/RencanaAksiImport.php:70-71,119-120`).
3. **UI upload bukti dukung tidak ada** — seluruh flow verifikasi IKU (wajib bukti) terblokir; aksi backend terkait menjadi dead-code yang tetap bisa dipanggil (`app/Livewire/Monev/Index.php:444-557` vs view).

Kekuatan: validasi & otorisasi `authorize()` konsisten di mayoritas aksi mutasi; guard kepemilikan per-bidang baru di Monev; test suite sehat & terisolasi; activity log aktif; CSRF & mass-assignment aman; tanpa SQL injection (Eloquent penuh).

---

## 2. INFORMASI PROJECT

| Item | Nilai | Bukti |
|---|---|---|
| Laravel | 13.29.0 | `composer.json` (`laravel/framework ^13.17`), `php artisan --version` |
| PHP | 8.5.10 (ZTS x64) | `php -v` |
| Composer | 2.4.1 (usang untuk PHP 8.5; banyak deprecation notice) | `composer --version` |
| Database (dev) | SQLite (`database/database.sqlite` ada; default `config/database.php:24` = sqlite) | PROGRESS.md menyebut MySQL `db_moci` — **tidak sinkron** |
| Database (test) | sqlite `:memory:` (terisolasi penuh) | `phpunit.xml` |
| Web server | PHP built-in / dev server (tidak ada konfigurasi nginx/apache di repo) | struktur repo |
| Node/NPM | Vite 8.2.2, laravel-vite-plugin 3.2.0, `package-lock.json` (npm) ada | `package.json` |
| Frontend framework | Livewire 4.4.3 (+ Alpine dibundel Livewire; **alpinejs tidak ada di package.json**) | composer.lock, package.json |
| CSS framework | Tailwind CSS **v4.3.3** (`@tailwindcss/vite`) | package.json |
| Auth package | bawaan Laravel (username-based, custom) | `app/Livewire/Auth/*` |
| Authorization | spatie/laravel-permission 8.3.0 | composer.lock |
| Audit log | spatie/laravel-activitylog 5.1.0 | composer.lock |
| PDF | barryvdh/laravel-dompdf v3.1.2 | composer.lock |
| Excel | phpoffice/phpspreadsheet 5.9.0 (tanpa maatwebsite/excel) | composer.lock |
| Word | phpoffice/phpword 1.3.0 (generator LAKIP .docx) | composer.lock |
| Chart / calendar library | **TIDAK ADA** | composer.json |
| Testing | phpunit 12.5.34, faker 1.24.1, pint 1.30.5 | composer.lock |
| Git repository | **TIDAK ADA `.git`** — tanpa version control | `Test-Path .git` = False |

`.env.example` berisi key standar Laravel (APP_*, DB_*, SESSION_DRIVER=database, MAIL_MAILER=log, dll). **Tidak ada credential/secret yang dicatat dalam laporan ini.**

Catatan: **APP_DEBUG=true & APP_ENV=local sebagai default `.env.example`** — berbahaya jika disalin mentah ke produksi.

---

## 3. STRUKTUR PROJECT

```
app/
├─ Console/Commands/   6 command (audit:kinerja, clear:kinerja, import:kinerja,
│                      import:rencana-aksi, moci:generate-lakip-template, rencana-aksi:assign-bidang)
├─ Http/Controllers/   2 (Controller base + LaporanExportController) — UI 100% Livewire
├─ Http/Middleware/    1 (MustChangePassword)
├─ Livewire/           16 komponen + trait HasEditMode
├─ Models/             14 model
├─ Providers/          1 (AppServiceProvider — Blade if @canMutate/@editMode)
└─ Services/           5 (Capaian, EarlyWarning, MonitoringRencanaAksi, RencanaAksiImport, RencanaAksiExcelExport)
database/              27 migration (urut, tanpa duplikat), 6 seeder, 5 factory
resources/views/       15 view Livewire + 8 blade komponen + layouts + pdf
routes/                web.php + console.php (TIDAK ADA api.php)
tests/                 Feature 12 file + Unit 3 file
public/                build/ (asset terbangun 2026-09-10), images/
storage/logs/          laravel.log (1,89 MB, 8.434 baris) + browser.log (13,3 MB)
```

**Tanpa:** app/Policies, app/Jobs, app/Notifications, docs/.

**File orphan / tidak digunakan (terverifikasi via grep nol-referensi):**
| File | Bukti |
|---|---|
| `app/Livewire/DashboardEksekutif.php` + `resources/views/livewire/dashboard-eksekutif.blade.php` | route `/dashboard/eksekutif` hanya redirect (`routes/web.php:43`); 0 pemanggilan komponen. PROGRESS.md mengklaim "selesai ✅" — tidak akurat |
| `resources/views/components/warning-badge.blade.php`, `trend-badge.blade.php` | 0 referensi `x-warning-badge`/`x-trend-badge` |
| `resources/views/welcome.blade.php` | sisa scaffold; route `/` = redirect |
| `app/Services/EarlyWarningService.php` | semi-orphan: hanya dipakai tests; Dashboard memakai implementasi EWS duplikat sendiri |
| `database/factories/RencanaAksiPengesahanFactory.php` | tidak dipanggil mana pun |
| `tests/Unit/ExampleTest.php` | scaffold `assertTrue(true)` |
| `public/images/logo.png` | layout hanya pakai `logo_2.png` |
| Permission mati: `bukti-dukung.upload`, `dashboard.executive` | didefinisikan di `RolesAndPermissionsSeeder.php:28,34`, 0 pemakaian |
| Alias middleware `role_or_permission` | terdaftar `bootstrap/app.php:22`, tak pernah dipakai |

---

## 4. INVENTARISASI MODUL

| Modul | Fungsi | Route | Komponen/Controller | Model | View | Status |
|---|---|---|---|---|---|---|
| Login/Logout/Ganti Sandi | Autentikasi username | `/login`, `/logout`, `/ganti-password` | Auth\Login, Auth\ChangePassword | User | auth/* | **SELESAI DAN TERUJI** (AuthTest, EditModeTest) |
| Dashboard | Ringkasan kinerja + aktivitas | `/dashboard` | Dashboard | ActivityLog, Monev, RA | dashboard.blade | **BERFUNGSI SEBAGIAN** (EWS label salah, anggaran tak konsisten — B-26/B-33) |
| Dashboard Eksekutif | — | `/dashboard/eksekutif` (redirect saja) | DashboardEksekutif | — | — | **UI SAJA / ORPHAN** (B-32) |
| Pohon Kinerja | Hierarki sasaran→sub kegiatan | `/pohon-kinerja` | PohonKinerja\Index | PohonKinerja, IKU, Target | pohon-kinerja | **SELESAI DAN TERUJI** (PohonKinerjaDanDashboardTest) — catatan: save multi-tabel tanpa transaksi (B-17) |
| Rencana Aksi | Hierarki tujuan→sub kegiatan + import/export | `/rencana-aksi` | RencanaAksi\Index + 6 command | RencanaAksi, Pengesahan | rencana-aksi | **BERFUNGSI SEBAGIAN** (import replace data-loss B-02; export xlsx kehilangan jadwal B-07) |
| Master IKU | Master indikator + pivot bidang | `/iku` | IndikatorKinerja\Index | IndikatorKinerja | indikator-kinerja | **SELESAI DAN TERUJI** (IndikatorKinerjaDanTargetTest) |
| Target Kinerja | Target IKU per bidang/tahun | `/target` (**tanpa link UI — akses via URL**) | TargetKinerja\Index | TargetKinerja | target-kinerja | **BERFUNGSI SEBAGIAN** (validasi pagu B-15, duplikat→500 B-14) |
| Monev Triwulanan | Input capaian/realisasi/12-bln + kirim verifikasi | `/monev` | Monev\Index | Monitoring/Realisasi RA | monev/index | **BERFUNGSI SEBAGIAN** (inti teruji; status re-check gaps B-04/B-05; kalkulasi ganda B-08) — lihat §16 |
| Verifikasi Realisasi | Approve/revisi monev | `/monev/verifikasi` | Monev\Verifikasi | Monitoring/Realisasi Kinerja | monev/verifikasi | **BERFUNGSI SEBAGIAN** (RA teruji; flow IKU BLOCKED oleh B-03; TOCTOU B-11) |
| Periode Kunci | Kunci periode input | `/periode` (**tanpa link UI**) | PeriodeKunci\Index | PeriodLock | periode-kunci | **BERFUNGSI SEBAGIAN** (side-effect render B-25, triwulan tak dibatasi B-24) |
| Laporan LAKIP/LKJIP | Export docx/pdf/xlsx/csv | `/laporan` + 4 route ekspor | Laporan\Index + LaporanExportController | — | laporan/* | **BERFUNGSI SEBAGIAN** (LaporanExportTest PASS; N+1 B-18, temp file public B-10, angka non-approved B-21) |
| Persetujuan Laporan | Approval final pimpinan | `/persetujuan` (**link hanya di view orphan**) | PersetujuanLaporan\Index | LaporanApproval | persetujuan-laporan | **BERFUNGSI SEBAGIAN** (PersetujuanLaporanTest PASS; tanpa re-check B-12) |
| Kelola Pengguna | CRUD akun + reset password | `/admin/users` | Admin\Users\Index | User, Bidang | admin/users | **BERMASALAH** (otorisasi aksi absen — B-01 CRITICAL) |
| Mode Edit/Lihat | Gate mutasi Admin Perencana | (toggle topbar) | EditModeToggle | — | edit-mode-toggle | **SELESAI DAN TERUJI** (EditModeTest) |
| Audit Log | Jejak aktivitas | (terbaca di Dashboard) | — | ActivityLog | — | **SELESAI DAN TERUJI** (spatie aktif; catatan §22) |
| Bukti Dukung (upload) | Lampiran realisasi IKU | — | aksi di Monev\Index | BuktiDukung | **TIDAK ADA UI** | **BROKEN / UI SAJA** (B-03) |
| Pengajuan Izin/Cuti | — | — | — | — | — | **TIDAK DITEMUKAN** (grep `cuti`/`izin` = 0; lihat §17) |
| Data Pegawai/NIP | — | — | — | — | — | **TIDAK DITEMUKAN** (NIP hanya field ttd dokumen; §18) |
| Kalender | — | — | — | — | — | **TIDAK DITEMUKAN** (§20) |
| Notifikasi | — | — | — | — | — | **TIDAK DITEMUKAN** (hanya toast Alpine) |

Rekap status: SELESAI DAN TERUJI = 6; BERFUNGSI SEBAGIAN = 8; BERMASALAH = 1; BROKEN/UI SAJA = 2; TIDAK DITEMUKAN = 4 modul target-audit.

---

## 5. AUDIT DATABASE

### 5.1 Struktur (27 migration)

| No | Tabel | Fungsi | PK | FK (onDelete) | Index/Unique | Status |
|---|---|---|---|---|---|---|
| 1 | users | Akun login (username) | id | bidang_id→bidang (nullOnDelete) | username unique (nullable) | OK; bidang_id tanpa index eksplisit |
| 2 | sessions | Session (driver database) | id(string) | user_id tanpa FK | idx user_id, last_activity | OK |
| 3 | cache/cache_locks, jobs/job_batches/failed_jobs | framework | — | — | standar | OK |
| 4 | permissions/roles + 3 pivot spatie | RBAC | — | — | unique(name,guard) | OK |
| 5 | activity_log | Jejak aktivitas | id | morph subject/causer tanpa FK | idx log_name, morph | OK |
| 6 | bidang | Unit/bidang | id | — | **kode TIDAK unique** | MASALAH (B-35) |
| 7 | pohon_kinerja | Hierarki kinerja | id | parent cascade; bidang nullOnDelete | idx(parent,tahun),(bidang,tahun); kode_unik index **bukan unique** | MASALAH (B-35) |
| 8 | pohon_kinerja_bidang | PIVOT node↔bidang | id | cascade ×2 | unique composite | OK |
| 9 | indikator_kinerja | Master IKU | id | pohon cascade | idx pohon; kode_iku index **bukan unique** | MASALAH minor (B-35); redundansi `sifat_indikator` vs `polaritas` |
| 10 | iku_bidang | PIVOT IKU↔bidang | id | cascade ×2 | unique(indikator,bidang) | OK — dipakai luas |
| 11 | target_kinerja | Target per bidang/tahun | id | indikator cascade; bidang cascade nullable | **unique(indikator,bidang,tahun)** | **BOCOR saat bidang NULL** (B-14) |
| 12 | realisasi_kinerja | Realisasi IKU per TW | id | target cascade; verified_by nullOnDelete | **unique(target,triwulan)**; idx(status,triwulan) | OK |
| 13 | bukti_dukung | Lampiran | id | realisasi cascade | idx realisasi | OK |
| 14 | period_locks | Kunci periode | id | locked_by nullOnDelete | **unique(tahun,triwulan)** | OK |
| 15 | laporan_approvals | Approval final | id | approved_by nullOnDelete | **unique(tahun,triwulan)**; idx status | OK |
| 16 | rencana_aksi | Hierarki RA | id | parent cascade; bidang nullOnDelete (nullable) | idx(parent,tahun),(tahun,jenis),bidang | OK |
| 17 | realisasi_rencana_aksi | Realisasi bulanan | id | RA cascade | **unique(rencana_aksi,tahun)** | OK |
| 18 | monitoring_rencana_aksi | Monev triwulanan | id | RA cascade; verified_by nullOnDelete | **unique(rencana_aksi,triwulan)**; idx(tahun,triwulan),(status,triwulan) | OK; kolom `tahun` redundan (denormalisasi) |
| 19 | rencana_aksi_pengesahan | Ttd dokumen (1/tahun) | id | — | **tahun unique** | OK |

Tidak ada tabel dengan soft delete. `password_reset_tokens` dibuat lalu di-drop (migration rework auth).

### 5.2 Relasi
- One-to-many: User↔Bidang; PohonKinerja self + →Bidang/IndikatorKinerja; Indikator→Target; Target→Realisasi; Realisasi→Bukti; RA self + →Bidang; RA→RealisasiRA/MonitoringRA; verified_by/locked_by/approved_by → User.
- One-to-one: RA→RealisasiRA (unique rencana+tahun), RA→Monitoring per triwulan, RA→Pengesahan via non-PK key `tahun` (aman — tahun unique).
- Many-to-many: Bidang↔IndikatorKinerja (`iku_bidang`), PohonKinerja↔Bidang (`pohon_kinerja_bidang`).
- Polymorphic: activity_log.subject/causer; pivot spatie model_has_*.
- Tipe FK vs PK: semua `foreignId` BIGINT UNSIGNED ↔ `id` — tidak ada mismatch. PASS.

### 5.3 Masalah skema
1. **B-14 (HIGH)**: `unique(indikator_id,bidang_id,tahun)` target_kinerja tidak mencegah duplikat saat `bidang_id` NULL (NULL≠NULL di SQLite/MySQL). Guard hanya di aplikasi.
2. **B-35 (MEDIUM)**: `bidang.kode`, `pohon_kinerja.kode_unik`, `indikator_kinerja.kode_iku` dipakai sebagai kunci lookup/generator tapi tanpa unique constraint → duplikat kode diterima DB.
3. **B-36 (LOW)**: 6 FK tanpa index eksplisit (users.bidang_id, target.bidang_id, verified_by ×2, locked_by, approved_by) — berdampak di SQLite/PostgreSQL.
4. **B-37 (MEDIUM)**: DemoDataSeeder tidak idempoten (pohon/IKU/target pakai `create()` tanpa guard) — seed ulang tanpa `migrate:fresh` menduplikasi 67 node pohon + 17 IKU + 17 target.
5. Kolom write-only (ditulis seeder, tak pernah dibaca aplikasi): `pohon_kinerja.target_output/sumber_dana/pagu_anggaran/penanggung_jawab_teks`, `indikator_kinerja.polaritas/target_default/kode_iku/formula_komputasi`, `bidang.level/deskripsi`.
6. `monitoring_rencana_aksi.tahun` & `realisasi_rencana_aksi.tahun` redundan (node RA sudah punya tahun); unique hanya (rencana_aksi,triwulan).
7. Data-migration `prune_hierarki_rencana_aksi` tanpa `down()` — irreversibel (didokumentasikan, bukan bug).
8. **DB dev berisi data demo/riil BAPPERIDA TA 2026** (67 node pohon, 17 IKU, 17 target, contoh RA + monitoring disetujui) via DemoDataSeeder pada `db:seed` standar.

---

## 6. AUDIT MODEL

| Model | Fillable vs skema | Casts | Temuan |
|---|---|---|---|
| User | Sinkron 100% (email dihapus) | password `hashed` ✓, boolean ✓ | `bidang_id` tanpa cast int (minor); `Notifiable` di-use tanpa kolom email (tidak berbahaya); mass-assignment aman |
| Bidang | Sinkron | — | 4 relasi (`users/pohonKinerja/indikatorKinerja/targetKinerja`) tidak pernah dipakai (dead relations) |
| PohonKinerja | Sinkron | `pagu_anggaran` TANPA cast decimal (string) — minor | `masterIku()` duplikat `indikatorKinerja()`; `generateKodeSipd` count+1 rawan duplikat (B-27); `kode_unik` tanpa unique |
| IndikatorKinerja | Sinkron | — | Redundansi konsep `sifat_indikator` vs `polaritas` (logika bisnis pakai `sifat_indikator`); 4 kolom write-only |
| TargetKinerja | Sinkron | decimal:2 ✓ | Helper `targetTriwulan/akumulasi/realisasiTriwulan` dipakai & benar |
| RealisasiKinerja | Sinkron | decimal:2, verified_at datetime ✓ | LogsActivity + logOnlyDirty ✓; konstanta status konsisten dengan enum DB |
| BuktiDukung | Sinkron | `ukuran_file` tanpa cast int (minor) | relasi `realisasi()` dead; `url()` dead (B-03) |
| PeriodLock / LaporanApproval | Sinkron | Sinkron | Bersih; `for()` firstOrCreate cocok dengan unique(tahun,triwulan) |
| RencanaAksi | Sinkron (termasuk `satuan`, `bidang_id`) | `jadwal_bulan array`, bidang_id int ✓ | `bidang()/pengesahan()/realisasi()/getMonitoringUntukTriwulan()/penanggungJawabEfektif()` dead/duplikat service; `bidangIdEfektif()` dipakai (ownership monev) |
| RealisasiRA / MonitoringRA | Sinkron | Sinkron | updateOrCreate cocok persis dengan unique constraint — tidak ada risiko duplikat dari jalur ini |
| RencanaAksiPengesahan | Sinkron | tanggal date ✓ | Idempoten via updateOrCreate(tahun) |
| ActivityLog (custom) | Cocok | `array` | Hanya model PEMBACA (Dashboard); `config/activitylog.php:43` masih pakai model vendor — bukan bug, catatan konfigurasi |

Tidak ditemukan: tanggal diperlakukan string lalu `format()` (verified_at/tanggal ter-cast benar), accessor/mutator salah, field fillable tak ada di DB. **N+1 model-level tidak ada — N+1 terjadi di pemanggil (lihat §27).**

---

## 7. AUDIT CONTROLLER / AKSI LIVEWIRE

Hanya 1 controller nyata: `LaporanExportController` (4 metode ekspor; otorisasi via route permission ✓; menulis file temp ke disk public — B-10; nama file deterministik rawan race — B-21 terkait).

**Peta gate aksi Livewire (temuan kunci arsitektur):** middleware `role:`/`permission:` di route **hanya berjalan saat initial page load**; request `POST /livewire/update` hanya lewat middleware `web` (+auth persist). Gate efektif = `authorize()` DI DALAM aksi. Hasil pemetaan:

| Komponen | Aksi bermutasi | Gate lengkap? |
|---|---|---|
| Auth | login (rate-limit ✓), update password (cek current ✓) | PASS |
| Monev\Index RA | saveInputRA, submitVerificationRA (`monev.input` + `userCanEditNode` ownership ✓), approveMonitoringRA (`monev.verify` + cek status ✓) | PASS dengan catatan re-check status (B-04/B-05) & approve tanpa isLocked (B-23) |
| Monev\Index IKU (DEAD dari UI) | saveInput, submitVerification, deleteBukti | **FAIL** — tanpa ownership & tanpa re-check status (B-09) |
| Monev\Verifikasi | openReviewRA ✓, confirmReviewRA tanpa re-check status (B-11); versi IKU dead | PARTIAL |
| RencanaAksi | save/delete/import/pengesahan (`rencana-aksi.*` ✓, import bertransaction ✓) | PASS (validasi parent tanpa cek tahun — B-16) |
| PohonKinerja | save/delete (`pohon-kinerja.*` ✓) | PASS (multi-tabel tanpa transaksi — B-17) |
| IndikatorKinerja | save/delete (`iku.*` ✓) | PASS (multi-tabel tanpa transaksi) |
| TargetKinerja | save (`target.*` ✓) | PASS (validasi pagu absen — B-15) |
| PeriodeKunci | toggleLock (`period.lock` ✓) | PASS (triwulan tak dibatasi — B-24) |
| PersetujuanLaporan | openAction ✓; confirmAction tanpa re-check (B-12) | PARTIAL |
| **Admin\Users** | **save/resetPassword/toggleActive/edit** | **FAIL — TANPA SATU PUN authorize()/requireEditMode** (B-01) |

Tidak ditemukan business logic berlebih di controller (tipis), mass assignment terbuka, atau query tanpa filter pada endpoint publik.

---

## 8. AUDIT ROUTE

20 route (web) + health `/up` + console `inspire`. Tidak ada route duplikat/nama duplikat/route mati (semua kelas ada). Tidak ada routes/api.php.

| Temuan | Bukti | Severity |
|---|---|---|
| `target.index`, `periode.index`, `persetujuan.index` tidak punya link UI mana pun (akses URL langsung) | grep 0 referensi di views; link `persetujuan` hanya di view orphan dashboard-eksekutif | MEDIUM (UX) |
| `POST /logout` tanpa middleware `auth` (masih CSRF-protected; praktik umum Laravel) | routes/web.php:30-36 | LOW |
| Permission `bukti-dukung.upload`, `dashboard.executive` tidak pernah dipakai route/UI | seeder:28,34 | LOW |
| Semua halaman privat terlindungi `auth` + `must-change-password` (+ `permission:`/`role:`) | routes/web.php:38-99 | PASS |

---

## 9. AUTHENTICATION

| Uji | Hasil | Bukti |
|---|---|---|
| Hashing password (cast `hashed`) | PASS | User.php casts |
| Login username + cek `is_active` | PASS | Login.php:67,77 (AuthTest) |
| Akun nonaktif ditolak | PASS | AuthTest (state `inactive`) |
| Wajib ganti password pertama kali | PASS | middleware MustChangePassword + AuthTest |
| Logout meng-invalidate session + regenerate token | PASS | routes/web.php:30-36 |
| Halaman terlindungi (akses tanpa login → redirect login) | PASS | grup middleware; AuthTest |
| Throttling login | PASS (5 percobaan; **decay hanya 60 detik** — standar Laravel 900) | Login.php:56-83 (B-30) |
| Remember me | PASS (remember_token dipakai) | Login.php:85 |
| Reset password mandiri | **TIDAK DITEMUKAN** (fitur dihapus bersama kolom email; reset hanya oleh admin) | migration 030919 |
| **Enumerasi username di halaman login publik** | **FAIL (by-design di PRD, tetap risiko)** — dropdown memuat SEMUA username termasuk admin & nonaktif | Login.php:34-49 `loginOptions()` (B-06) |
| `must-change-password` tidak persisten pada Livewire update (user wajib ganti sandi tetap bisa bermutasi dari halaman yang sudah terbuka) | UNVERIFIED runtime (analisis middleware persistent list Livewire) | B-22 |

Session: driver database; `http_only=true`, `same_site=lax`; **`secure` tidak dipaksa** (env tanpa default) — catatan hardening. Tidak ada bukti kebocoran session.

---

## 10. ROLE & PERMISSION

Role: Admin Perencana (semua 25 permission), Operator Bidang (view + `monev.input` + `bukti-dukung.upload` + `bukti-dukung.delete`), Pimpinan (view + export + `laporan.approve-final` + `dashboard.executive`).

| Pemeriksaan | Hasil |
|---|---|
| Menu disembunyikan per permission (`can()`) | PASS (app.blade.php:212) |
| Route terlindungi middleware permission/role | PASS (saat initial load) |
| **Backend menolak akses langsung** | **PARTIAL — GAP:** (1) seluruh aksi Admin\Users tanpa gate in-action (B-01 CRITICAL); (2) aksi IKU dead di Monev tanpa ownership (B-09); (3) `deleteBukti` tanpa cek kepemilikan. Sisanya (pohon, RA, IKU, target, monev RA, periode, persetujuan, ekspor) memanggil `authorize()` in-action — PASS |
| Kepemilikan per-bidang pada Monev RA | PASS — `userCanEditNode()` (operator hanya bidangnya; admin bebas; node tanpa bidang → admin saja) — teruji MonevBidangOwnershipTest |
| Menyembunyikan tombol sebagai satu-satunya proteksi | Ditemukan pada kasus B-01/B-09 di atas (kondisi `$editable` blade adalah pengaman tunggal untuk status draft pada aksi yang tidak re-check) |

Matriks ringkas (V=view C=create E=edit D=delete A=approve X=export):

| Role | Pohon | RA | IKU | Target | Monev input | Monev verify | Periode | Laporan | Users |
|---|---|---|---|---|---|---|---|---|---|
| Admin Perencana | VCED | VCED | VCED | VCE | ✓ | ✓ | ✓ | XA | VCED* |
| Operator Bidang | V | V | V | V | ✓ (bidang sendiri) | ✗ | ✗ | ✗ | ✗ |
| Pimpinan | V | V | V | V | ✗ | ✗ | ✗ | X+A | ✗ |

\* Users: UI terlindungi `role:` route, **aksi in-action TIDAK** (B-01).

---

## 11. FUNCTIONAL TESTING

**Automated (aman, sqlite :memory:):** `php artisan test` → **81/81 PASS, 359 asersi, ±56 detik.** Cakupan: login/logout/ubah sandi, CRUD pohon kinerja/IKU/target/RA, import RA (xlsx/json), monev RA end-to-end (draft→kirim→approve/revisi→input ulang), kepemilikan per-bidang (7 test), kunci periode, ekspor (docx/xlsx filter bidang), persetujuan laporan, mode edit, audit command, kalkulasi capaian/persentaseBerjalan.

| Uji manual/positif | Status | Catatan |
|---|---|---|
| Input valid monev RA (capaian 4 TW, checkbox 12 bln, catatan, rekomendasi) | PASS (teruji) | test_input_capaian_kinerja_empat_triwulan |
| Edit setelah revisi | PASS | test_input_lagi_setelah_revisi |
| Filter bidang/PJ/search/sort monev | PASS | 4 test filter/sort |
| Approval 1-klik & verifikasi modal | PASS | MonitoringRencanaAksiTest |
| Export docx/pdf/xlsx/csv | PASS (LaporanExportTest) | data & filter benar |
| Upload bukti dukung | **BLOCKED** — UI upload tidak ada (B-03) | tidak dapat diuji end-to-end |
| Delete data nyata | **SKIPPED** (berisiko; delete RA diuji di test terisolasi — PASS) | |
| Browser-level (klik, console, network) | **TIDAK DAPAT DIVERIFIKASI** — tidak ada browser runtime dalam sesi audit | |

**Negative/boundary:** tervalidasi otomatis: capaian min0/max100 ✓, revisi wajib catatan ✓, periode kunci menolak input ✓, permission ditolak (403) ✓, mode lihat menolak mutasi ✓. **Gap negative test:** duplikat target (→500 tak tertangani, B-14), pagu_rp negatif/string (B-15), triwulan di luar 1-4 (B-24), parent lintas tahun (B-16), file upload invalid/oversize (BLOCKED oleh B-03).

---

## 12. BUG HUNTING — DAFTAR TEMUAN

Penomoran B-01..B-40; semua VERIFIED (dibuktikan dari kode) kecuali ditandai. Detail lokasi & mekanisme: lihat §37.

**CRITICAL (3):**
- **B-01** Kelola Pengguna: seluruh aksi mutasi tanpa otorisasi in-action → privilege escalation via Livewire update (bisa buat akun admin, reset password siapa pun, nonaktifkan user) meski role sudah dicabut. `app/Livewire/Admin/Users/Index.php:61-151`.
- **B-02** Import RA `replace=true` (default dari UI import) menghapus seluruh node tahun tsb → cascade hapus SEMUA realisasi & monitoring (termasuk disetujui) tanpa peringatan/konfirmasi. `RencanaAksiImport.php:70-71,119-120`.
- **B-03** UI upload bukti dukung tidak ada → flow verifikasi IKU terblokir total (submitVerification menolak tanpa bukti); `deleteBukti`, `BuktiDukung::url()` dead. Grep views: 0 input file.

**HIGH (7):**
- **B-04** Loop "TW lain" di `saveInputRA` me-reset monitoring TW sebelumnya yang sudah `disetujui`/`menunggu` menjadi `draft` + menimpa capaian (guard hanya untuk TW aktif). `Monev/Index.php:769-783`.
- **B-05** `saveInputRA` & `submitVerificationRA` tidak re-check status monitoring saat eksekusi (TOCTOU; UI tersembunyi satu-satunya pengaman). `Monev/Index.php:743-766,790-820`.
- **B-06** Halaman login publik mengekspos seluruh username (enumeration; termasuk akun admin/nonaktif) + throttle 60 dtk. `Login.php:34-49,70`.
- **B-07** Ekspor XLSX tidak menulis jadwal bulanan (kolom L-W) Sub Kegiatan → roundtrip ekspor→import kehilangan jadwal. `RencanaAksiExcelExport.php:197-229`.
- **B-08** Kalkulasi capaian keuangan ganda: sub-kegiatan beranggaran 0 meng-claim anggaran induk penuh → total capaian Rp & % bisa >100%; definisi total anggaran campur aduk. `Monev/Index.php:256-286,392-394`; `Dashboard.php:46-60`.
- **B-09** Aksi IKU dead (saveInput/submitVerification/deleteBukti) tetap callable via Livewire update TANPA kepemilikan bidang & tanpa re-check status → operator bisa menulis realisasi bidang lain / mengubah realisasi disetujui. `Monev/Index.php:444-557`.
- **B-10** File temp ekspor docx/xlsx ditulis ke disk `public` (terekspos jika `storage:link` dijalankan) + nama file deterministik rawan race concurrent. `LaporanExportController.php:90-96,144-150`.

**MEDIUM (15):** B-11 (confirmReviewRA tanpa re-check status), B-12 (confirmAction persetujuan tanpa re-check `siap_approve`), B-14 (unique target bocor saat bidang NULL + duplikat→QueryException 500), B-15 (pagu_rp tanpa validasi; edit lintas tahun memindahkan target), B-16 (validasi parent tidak cek tahun di RA & Pohon Kinerja), B-17 (operasi multi-tabel tanpa transaction: pohon, IKU, users), B-18 (N+1 `getApprovedLaporanRows` di 5 endpoint), B-19 (N+1 `ringkasanTriwulan` per target), B-20 (N+1 `realisasiTahun` per baris antrian verifikasi), B-21 (akumulasi capaian laporan final memuat monitoring non-approved/draft), B-22 (must-change-password tidak persisten di Livewire update), B-23 (`approveMonitoringRA` tanpa `isLocked` — approve bisa setelah periode dikunci), B-24 (property `triwulan` tak divalidasi 1-4; `toggleLock` bisa buat TW 7), B-25 (computed `periodes` menulis DB saat render halaman), B-35 (kolom kode tanpa unique).

**LOW (15):** B-26 (EWS Dashboard label salah "overdue"=belum entri; EarlyWarningService asli semi-orphan), B-27 (generateKodeSipd count+1 → kode bertabrakan pasca hapus), B-28 (triwulan laporan selalu default 2; session `triwulan_aktif` tak pernah ditulis), B-29 (findOrFail pada state null → 404 kurang ramah), B-30 (reset password `Str::random(10)` tanpa simbol; policy min-8 tanpa kompleksitas), B-31 (rate limit 60 dtk), B-32 (dead code/orphan: DashboardEksekutif+view, welcome, 2 badge, permission mati, relasi/method mati), B-33 (3 definisi "total anggaran" berbeda antar halaman), B-34 (app.css terduplikasi hampir seluruh deklarasi; font bundle ≠ token), B-36 (6 FK tanpa index), B-37 (DemoDataSeeder non-idempoten), B-38 (log tanpa rotasi: laravel.log 1,89 MB; browser.log 13,3 MB), B-39 (a11y: `tr @click` tanpa keyboard, kontras `text-[10px] text-slate-400` rendah, close modal tanpa aria-label), B-40 (browser.log: `Unhandled Promise Rejection InvalidStateError 'showModal'` livewire.js di /monev & /rencana-aksi — **UNVERIFIED** apakah masih terjadi), B-13 (filter bidang operator dapat di-null dari client — **konsisten dengan requirement "bidang lain boleh lihat progres"**, dicatat sebagai keputusan desain, bukan bug keamanan data).

---

## 13. ERROR HUNTING

Sumber: `storage/logs/laravel.log` (1,89 MB; rentang 02–10 Sep 2026; **94 entri .ERROR**). Tidak ada error server yang aktif terverifikasi saat audit (tinker/route/test berjalan normal).

| No | Error (jenis) | Jumlah | Lokasi/penyebab | Status |
|---|---|---|---|---|
| E-01 | ParseError (sintaks PHP/Blade) | 48 | jejak dev harian | RESOLVED (historis) |
| E-02 | ViewException (blade) | 23 | scaffold dev | RESOLVED (historis) |
| E-03 | PDOException `SQLSTATE[HY000][2002]` MySQL refused | 15-16 | DB MySQL mati/salah konfigurasi 09-09; catatan: konfigurasi DB aktual saat audit = sqlite berfungsi | RESOLVED (historis); **inkonsistensi dokumentasi DB** (PROGRESS.md vs realita) |
| E-04 | QueryException | 15 | dev | RESOLVED (historis) |
| E-05 | FatalError `Cannot (use|redeclare) ...` | 6 | duplikat import/property saat dev | RESOLVED (historis) |
| E-06 | PropertyNotFoundException `$satuanOptions` (rencana-aksi) | 4 (terakhir 10 Sep 08:10) | method belum ada saat itu; **kini sudah ada dengan `#[Computed]`** (RencanaAksi/Index.php:424-428) | **RESOLVED** — diverifikasi ulang oleh auditor |
| E-07 | PropertyNotFoundException Livewire lain | 2 | dev | RESOLVED (historis) |
| E-08 | ErrorException undefined key/variable (`pagu` di pdf.blade, `serapan_persen`, `$target` dashboard-eksekutif) | 6 | dev; `$target` konsisten dengan view orphan | RESOLVED (historis) |
| E-09 | ViteManifestNotFoundException / BadMethodCall / MissingInput | 2/2/1 | dev | RESOLVED (historis) |
| E-10 | `browser.log`: Unhandled Promise Rejection `InvalidStateError ... 'showModal' on HTMLDialogElement` (livewire.js, /monev, /rencana-aksi) | file 13,3 MB | sumber channel browser tidak ditemukan di app/config (kemungkinan tool eksternal) | **UNVERIFIED** (perlu verifikasi browser live) |

Kesimpulan: tidak ada error produksi berulang aktif di sisi server; log didominasi jejak pengembangan. **Tidak ada log rotation** (channel `stack`→`single`; B-38).

---

## 14. FORM & VALIDATION

| Form | Backend validation | Temuan |
|---|---|---|
| Login | username+password required, throttle | PASS |
| Ganti sandi | current_password + min:8 + konfirmasi | PASS (tanpa rule kompleksitas — B-30) |
| RA create/edit | jenis/nama/parent/tw/anggaran/pj/bidang_id `exists` | PASS; parent TANPA cek tahun (B-16) |
| RA import | file mimes xlsx/xls/json/txt max 20 MB + transaction | PASS |
| Pengesahan | string/date nullable | PASS |
| IKU & Pohon Kinerja | lengkap (required, relasi, sync pivot) | PASS; multi-tabel tanpa transaksi (B-17) |
| Target Kinerja | indikator/bidang/tahun/target tw | **pagu_rp TANPA validasi** (B-15); duplikat → 500 (B-14) |
| Monev RA | capaian 0-100 numeric, catatan max 2000, bulan boolean | PASS; **triwulan tak divalidasi** (B-24); re-check status absen (B-04/B-05) |
| Upload bukti | mimes+max:10240 ADA di kode | **BLOCKED** — form tidak dirender (B-03) |

CSRF: Livewire otomatis + `@csrf` di form logout. PASS. Old-input/repopulasi ditangani Livewire. Tidak ditemukan form yang bisa submit data kosong (seluruh jalur bermutasi memanggil validate atau berparameter tervalidasi) KECUALI jalur-jalur yang dicatat di atas.

---

## 15. CRUD TESTING

| Modul | Create | Read | Detail | Edit | Delete | Validation | Authorization | Status |
|---|---|---|---|---|---|---|---|---|
| Pohon Kinerja | PASS | PASS | PASS | PASS | PASS (cascade, teruji) | PASS | PASS | SELESAI |
| Rencana Aksi | PASS | PASS | PASS (expand) | PASS | PASS (cascade teruji) | PARTIAL (B-16) | PASS | SEBAGIAN |
| Master IKU | PASS | PASS | PASS | PASS | PASS | PASS | PASS | SELESAI |
| Target Kinerja | PARTIAL (duplikat 500) | PASS | PASS | PARTIAL (lintas tahun) | — (tidak ada) | PARTIAL (B-14/15) | PASS | SEBAGIAN |
| Monev RA | PASS | PASS | PASS (modal) | PASS | — (reset ke draft) | PARTIAL (B-04/05/24) | PASS (+ownership) | SEBAGIAN |
| Monev IKU | BLOCKED (B-03) | PASS (dashboard/laporan) | — | BLOCKED | BLOCKED | n/a | PARTIAL (B-09) | BROKEN |
| Users | PASS (fungsional) | PASS | — | PASS | — (hanya nonaktif) | PASS | **FAIL (B-01)** | BERMASALAH |
| Periode | PASS (toggle) | PASS | — | PASS (toggle) | — | PARTIAL (B-24/25) | PASS | SEBAGIAN |
| Pengesahan | PASS | (di export) | — | PASS | — | PASS | PASS | SELESAI |

---

## 16. AUDIT MONEV TRIWULANAN (MODUL FOKUS)

**Struktur tabel aktual (terverifikasi render + 20 test):** Aktivitas & Indikator (sticky, sortable) | Rencana 12 Bln (strip jadwal) | Capaian TW (nilai TW terakhir terisi + label TW) | Realisasi 12 Bln (strip hijau/amber) | Target Tahunan (dari input RA) | Σ Capaian (sortable) | Catatan/Rekomendasi (wrapping+tooltip) | Status & Aksi SATU kolom (badge + ikon ✏/✈/👁/✓, gate mode edit & kepemilikan). Empty state dinamis. Kartu mobile paralel.

**Workflow nyata (dari implementasi):**
1. Operator bidang X (node `bidangIdEfektif()`==X) input draft (capaian 4 TW + checkbox 12 bln + catatan + rekomendasi) → status `draft`.
2. `Kirim` (hanya dari draft) → `menunggu_verifikasi`.
3. Admin Perencana (Mode Edit): `Setujui` 1-klik (di Monev) atau modal Setujui/Revisi (di Verifikasi) → `disetujui` / `revisi` (wajib catatan).
4. `revisi` → operator bisa input ulang → kembali `draft`.
5. `PeriodLock` (tahun,triwulan) mengunci input & kirim — **tetapi approve tidak terkunci (B-23)**.
6. Persetujuan final pimpinan mensyaratkan semua realisasi `disetujui` (`siap_approve`) → export LAKIP/LKJIP hanya memuat data disetujui (namun `akumulasiCapaian` menyertakan non-approved — B-21).

**Perhitungan (verifikasi manual + test):**
- `persentaseBerjalan` = bulan terealisasi / bulan terjadwal s.d. TW × 100 — PASS (66,67% teruji; jadwal 0 → didefinisikan 0/100).
- `akumulasiCapaian` = Σ capaian TW1..T — PASS teruji; **tanpa filter status** (B-21).
- Capaian keuangan Rp = akumulasi% × anggaran-resolusi-parent → **double counting (B-08) — FAIL pada kasus multi sub-kegiatan di bawah induk beranggaran**.
- Kepemilikan per-bidang — PASS (7 test: pemilik, warisan induk, bidang lain lihat-saja, tanpa bidang, admin bebas, node tanpa bidang, backfill command).

**Bug modul ini:** B-04, B-05, B-08, B-09, B-11, B-13(catatan desain), B-20, B-21, B-23, B-24, B-29.

---

## 17. AUDIT PENGAJUAN IZIN/CUTI — **TIDAK DITEMUKAN**
Grep `cuti` di app/ = 0 hasil; `izin` hanya kata "diizinkan" pada pesan validasi. Tidak ada model/migration/route/menu.

## 18. AUDIT DATA PEGAWAI — **TIDAK DITEMUKAN**
Tidak ada model/migrasi pegawai. `nip` hanya field tanda tangan pejabat pada `rencana_aksi_pengesahan` (metadata dokumen), bukan data kepegawaian. Relasi Pegawai→User tidak ada. Tidak dapat diaudit lebih lanjut (fitur tidak ada).

## 19. AUDIT DATA MASTER
- **Bidang** (7 baris seeder): CRUD = read-only via seeder/command (tidak ada UI CRUD bidang); `kode` tanpa unique (B-35); `level`/`deskripsi` write-only. Tidak ada proteksi hapus (tak ada UI hapus); FK `nullOnDelete` ke arah bidang.
- **Master IKU**: CRUD lengkap + pivot bidang + auto-create target; delete protection via FK cascade (hapus IKU cascade target — by design). PASS dengan catatan B-17.
- **Jenis izin/pangkat/pendidikan**: TIDAK DITEMUKAN (tidak relevan proyek ini).

## 20. AUDIT KALENDER & MONITORING — **TIDAK DITEMUKAN**
Tidak ada modul kalender event. Yang ada: jadwal bulanan (12 checkbox) pada Rencana Aksi — bukan kalender. Conflict detection/range tanggal: tidak ada. `jadwal_bulan` hilang saat ekspor xlsx (B-07).

## 21. AUDIT LAPORAN & EXPORT
- DOCX (PHPWord template LAKIP) — PASS teruji (LaporanExportTest); temp file di disk public (B-10).
- PDF (dompdf) — PASS teruji; streamed (aman).
- XLSX (phpspreadsheet) — **FAIL untuk jadwal bulanan** (B-07); header pengesahan benar; filter bidang bekerja (teruji).
- CSV — PASS (streamed).
- N+1 pada semua jalur export (B-18). Angka mencakum non-approved (B-21). Parameter `bidang` tak dibatasi per-hak (by-design admin). Nama file deterministik (race — B-10). Format Indonesia (`number_format` koma-desimal, `d/m/Y`) konsisten di halaman web; **export csv/raw nilai numerik** tidak dikonversi (perilaku wajar).
- Perbedaan web vs export: `Σ Capaian`/capaian_rp pada laporan menghitung semua status (B-21) vs halaman monev menampilkan apa adanya per status — inkonsistensi makro.

## 22. AUDIT LOG
- Event tercatat (spatie activitylog): **User** (name, username, bidang_id, is_active — logOnlyDirty) & **RealisasiKinerja** (status, fisik, rp, triwulan). Dibaca Dashboard (model custom `App\Models\ActivityLog` — reader saja).
- **TIDAK tercatat:** MonitoringRencanaAksi (seluruh mutasi monev RA — draft/kirim/approve/revisi — tanpa LogsActivity), operasi Admin\Users (reset password/nonaktifkan), import RA, PeriodLock, LaporanApproval. → jejak audit tidak lengkap pada workflow inti.
- Manipulasi oleh role biasa: tidak ada endpoint tulis log; hanya admin yang bisa mengubah user → risiko rendah. Timestamp `created_at` dipakai. IP tidak dicatat.
- `activity_model` config masih model vendor (catatan konfigurasi, bukan bug).

## 23. FILE UPLOAD & DOWNLOAD
- Validasi kode: mimes pdf/xlsx/xls/docx/doc/jpg/jpeg/png, max 10 MB (konsisten `config/moci.php`) — PASS di kode.
- Nama file: `store()` memakai `hashName()` → **tanpa risiko path traversal**; nama asli hanya metadata DB. PASS.
- **CRITICAL: UI upload tidak ada** (B-03) — tidak ada `type="file"` di view monev; `storage/app/public` masih kosong (belum ada file terupload). Upload tidak dapat diuji end-to-end → BLOCKED.
- **Akses file:** disk `public`; `public/storage` symlink **belum dibuat** (Test-Path = False) → `BuktiDukung::url()` saat ini 404. **Jika kelak `storage:link` dijalankan, semua bukti dapat diakses publik tanpa otorisasi** (desain disk; tanpa route download ber-gate) — risiko desain HIGH.
- `deleteBukti` tanpa cek kepemilikan realisasi (B-09). `storeBukti` menyimpan file sebelum record → potensi orphan file (B-30).
- Pengujian file palsu/ukuran besar/karakter aneh: **BLOCKED** (UI absen).

## 24. UI/UX
Positif (dari kode + render test): design system konsisten (DESIGN.md ↔ implementasi), sticky header/kolom, badge status berwarna, tooltip, empty state dinamis, loading state (`wire:loading`), toast flash, responsif (tabel desktop + kartu mobile), dark mode konsisten, `x-cloak` ber-CSS.
Temuan: B-34 (CSS duplikat ~50% file; font bundle ≠ token), B-39 (a11y: baris tabel hanya mouse; teks `text-[10px] text-slate-400` kontras ±2,9:1; tombol close modal tanpa aria-label), duplikasi markup desktop/mobile besar di `monev/index.blade.php` (66 KB), menu Target/Periode/Persetujuan tanpa pintu UI (§8).
Rendering visual di browser: **TIDAK DAPAT DIVERIFIKASI** (tanpa browser runtime; hanya render server Livewire::test).

## 25. JAVASCRIPT
Tidak ada JS custom (`resources/js/app.js` = kosong); seluruh interaktivitas = Livewire + Alpine state kecil (theme, sidebar, toast, expand row, show password). Tanpa `console.log` tersisa. `browser.log` memuat rejection `showModal` livewire.js (E-10) — **UNVERIFIED** apakah masih terjadi pada build sekarang.

## 26. NETWORK & HTTP
Endpoint HTTP diuji via test suite (200/302/403 terverifikasi). Request nyata browser (payload, timing, header, duplikat request): **TIDAK DAPAT DIVERIFIKASI** tanpa browser. Tidak ada route API. `POST /livewire/update` adalah endpoint mutasi utama — lihat temuan otorisasi terkait (§7/§10).

## 27. PERFORMANCE
- **N+1 terverifikasi:** B-18 (laporan+4 export: 2 query/baris), B-19 (persetujuan: 2 query/target), B-20 (antrian verifikasi: 1 query/baris). 
- Positif: `buildRaRows` cache manual + eager load parent×4/monitoring/realisasi map; import bertransaction.
- Tanpa pagination pada tabel besar (monev/laporan render seluruh baris; volume dev 45-67 node masih aman, volume riil perlu evaluasi).
- Response time/query count riil: **TIDAK DAPAT DIVERIFIKASI** (tidak dapat instrumentasi tanpa mengubah kode; tidak ada telescope/debugbar).
- Asset: build kecil (11 file), font eksternal Bunny. Log 15+ MB di storage (B-38).

## 28. AUTOMATED TESTING
- Command: `php artisan test`. Hasil audit: **81 PASS / 0 FAIL / 0 SKIPPED / 0 ERROR, 359 asersi, 55,7 dtk** (sqlite :memory:, terisolasi — aman, tidak mengubah data dev).
- Feature 12 file + Unit 3 (1 scaffold kosong). Cakupan baik untuk workflow inti + kepemilikan bidang.
- **Gap cakupan:** Admin\Users (0 test — area paling bermasalah justru tak teruji), upload bukti (blocked), negative/boundary target & triwulan, export jadwal xlsx (B-07 tak tertangkap), regression import-replace.

## 29. REGRESSION TESTING
- Suite penuh hijau → tidak ada regression terdeteksi pada fitur yang teruji.
- Fitur baru sesi terakhir (approval 1-klik, restuktur tabel monev, kepemilikan per-bidang, reset password default) — teruji & PASS.
- **Risiko regresi tersembunyi (BUKAN regression aktif):** B-02 (import ulang menghapus monev — jika operator/admin import ulang data lama, semua capaian hilang), B-04 (save TW lain me-reset TW disetujui). Keterkaitan antar modul lain (Monev→Laporan→Persetujuan) berfungsi (test lintas modul ada).

## 30. INTEGRATION TESTING

| Workflow | Frontend | Route | Backend | Database | Response | Result |
|---|---|---|---|---|---|---|
| Login→dashboard | PASS | PASS | PASS | PASS | PASS | PASS |
| Input monev RA→kirim→verifikasi→approve | PASS | PASS | PARTIAL (re-check status) | PASS | PASS | PARTIAL |
| Upload bukti→verifikasi IKU | **MISSING UI** | — | ada (dead) | ada | — | **FAIL (B-03)** |
| Import RA→monev→export | PASS | PASS | PARTIAL (jadwal xlsx) | PARTIAL (replace cascade) | PASS | PARTIAL |
| Persetujuan final→export laporan | PASS | PASS | PARTIAL (re-check) | PASS | PASS | PARTIAL |
| Admin kelola user | PASS | PARTIAL (gate hanya initial load) | **FAIL (B-01)** | PASS | PASS | **FAIL** |

## 31. DATE/TIME
- **Timezone aplikasi = UTC** (`config/app.php:68`) — timestamp `verified_at`/`locked_at` ditampilkan `format('d/m/Y H:i')` TANPA konversi → **jam verifikasi tampil UTC (selisih -7 jam dari WIB)** (LOW).
- `tanggal` pengesahan cast `date` ✓; kolom `tahun` type `year` ✓; tidak ditemukan Carbon-vs-string bug.
- Locale default `en` (env-override); format tampil Indonesia manual (`number_format` + bulan Indonesia array) — konsisten di UI.
- Inclusive/exclusive & durasi: tidak ada perhitungan durasi rentang (tidak berlaku).

## 32. CALCULATION & BUSINESS LOGIC
- PASS: persentaseBerjalan, akumulasi capaian, klasifikasi capaian (warna badge), targetTriwulan, polaritas unfavorable (CapaianService teruji unit).
- **FAIL: B-08** (capaian keuangan double-counting via resolusi anggaran parent).
- **FAIL: B-21** (laporan final memuat angka non-approved pada akumulasi).
- **PARTIAL: B-26** (EWS: "belum entri" dilabeli overdue; total menggabung kategori beda makna).
- B-24/B-27/B-28/B-33: kalkulasi benar secara aritmetika tapi input/konteksnya tak dibatasi.

## 33. DATA CONSISTENCY
- Orphan record: tidak ditemukan mekanisme (FK ketat; user tanpa bidang valid by design; node RA tanpa bidang valid — hanya admin input).
- Duplikat: risiko via B-14 (target bidang NULL), B-35 (kode), B-37 (seeder ulang).
- Status invalid: tidak ada jalur menulis status arbitrer (enum DB + konstanta) — hanya transisi tak ter-validasi ulang (B-04/05/11/12).
- Tanggal invalid: tak ada bukti. Null tidak semestinya: tidak ditemukan pada jalur normal.
- `username` nullable+unique (bisa NULL banyak) — minor, semua jalur isi.
- **DB dev berisi data demo** (67 pohon, 17 IKU, 17 target, contoh RA + monitoring) — perlu dipisahkan untuk data riil.

## 34. DOCUMENTATION
- Ada: PRD.md (lengkap; menyebut Laravel 11 — **realita 13**), DESIGN.md (akurat, dipakai kode), PROGRESS.md (klaim tak akurat: modul orphan "selesai ✅", angka test 34/34 vs realita 81, MySQL vs sqlite), sonnet.md (skema DB — sebagian usang: belum mencakup kolom baru `bidang_id` rencana_aksi), AGENTS.md/boost (panduan AI).
- README.md = default Laravel (tidak menjelaskan proyek). Hilang: instalasi spesifik, daftar .env wajib, deployment, ERD visual, backup/restore, operasional log.

## 35. CODE QUALITY
Positif: konsistensi Livewire-first, naming jelas, validasi terpusat per aksi, service terpisah, PHP 8 style (match, promoted, attribute), Pint pass, tanpa komentar berlebih.
Perlu perhatian: dead code luas (§3), duplikasi markup desktop/mobile & CSS, duplikasi logika (EWS dashboard vs service; `penanggungJawabEfektif` vs `resolvePJ`), transaksi DB inkonsisten, **tanpa git**, dokumen drift. Perbaikan direkomendasikan tanpa refactor pada tahap audit.

## 36. MATRIKS KUALITAS (0–100)

| Area | Skor | Temuan utama |
|---|---|---|
| Architecture | 78 | Livewire+service bersih; tanpa Policies; dead code |
| Backend | 70 | Validasi baik; gap re-check status; transaksi inkonsisten |
| Database | 72 | FK/unique umumnya tepat; NULL-unique leak; kode tanpa unique; kolom write-only |
| Frontend | 75 | Tailwind v4 konsisten; duplikasi markup/CSS besar |
| UI/UX | 80 | Polish tinggi; a11y & kontras minor; 3 menu tanpa pintu |
| Authentication | 82 | Solid; enumeration dropdown; throttle 60s; tanpa self-reset |
| Authorization | 60 | Route-level kuat; **gap in-action (B-01/B-09)**; ownership monev baru (baik) |
| Security | 62 | Disk public; enumeration; debug default; (positif: CSRF, hashing, mass-assignment, SQLi aman) |
| Performance | 65 | Cache/eager di jalur panas; N+1 di laporan/verifikasi/persetujuan; tanpa pagination |
| Testing | 74 | 81 test hijau & terisolasi; gap: users/upload/negative |
| Maintainability | 58 | **Tanpa git**; dead code; duplikasi; dokumen drift |
| Documentation | 55 | PRD/DESIGN bagus tapi usang di titik-titik kunci; README default |

## 37. DAFTAR BUG FINAL

| ID | Bug | Modul | Severity | Reproducible | Dampak | Status |
|---|---|---|---|---|---|---|
| B-01 | Aksi Kelola Pengguna tanpa otorisasi in-action | Users | CRITICAL | Ya (kode) | Privilege escalation | VERIFIED |
| B-02 | Import replace cascade-hapus seluruh monev tahun | Rencana Aksi | CRITICAL | Ya (kode) | Kehilangan data | VERIFIED |
| B-03 | UI upload bukti dukung absen | Monev IKU | CRITICAL | Ya (grep) | Flow verifikasi IKU mati | VERIFIED |
| B-04 | Loop TW lain me-reset monitoring disetujui→draft | Monev | HIGH | Ya | Status/audit trail rusak | VERIFIED |
| B-05 | save/submit RA tanpa re-check status | Monev | HIGH | Ya | TOCTOU mutasi ilegal | VERIFIED |
| B-06 | Login ekspos semua username + throttle 60s | Auth | HIGH | Ya | User enumeration/brute force | VERIFIED |
| B-07 | Export xlsx kehilangan jadwal Sub Kegiatan | Export | HIGH | Ya | Roundtrip kehilangan data | VERIFIED |
| B-08 | Capaian keuangan double-counting anggaran parent | Monev/Laporan | HIGH | Ya | Angka >100% menyesatkan | VERIFIED |
| B-09 | Aksi IKU dead tanpa ownership/status check | Monev | HIGH | Ya | Tulis/hapus lintas bidang | VERIFIED |
| B-10 | Temp file ekspor di disk public + nama deterministik | Export | HIGH | Ya | Eksposur & race | VERIFIED |
| B-11 | confirmReviewRA tanpa re-check status | Verifikasi | MEDIUM | Ya | TOCTOU | VERIFIED |
| B-12 | confirmAction tanpa re-check siap_approve | Persetujuan | MEDIUM | Ya | Approve prematur | VERIFIED |
| B-13 | filterBidang bisa di-null operator | Monev | INFO (by-design "lihat progres") | Ya | Read-only lintas bidang | VERIFIED (desain) |
| B-14 | unique target bocor bidang NULL; duplikat→500 | Target | MEDIUM | Ya | Data duplikat/500 | VERIFIED |
| B-15 | pagu_rp tanpa validasi; edit lintas tahun | Target | MEDIUM | Ya | Data salah/kehilangan | VERIFIED |
| B-16 | Validasi parent tanpa cek tahun | RA/Pohon | MEDIUM | Ya | Hierarki rusak | VERIFIED |
| B-17 | Multi-tabel tanpa transaction | Pohon/IKU/Users | MEDIUM | Ya | Data setengah jadi | VERIFIED |
| B-18 | N+1 getApprovedLaporanRows | Laporan/Export | MEDIUM | Ya | Lambat saat data besar | VERIFIED |
| B-19 | N+1 ringkasanTriwulan | Persetujuan | MEDIUM | Ya | Idem | VERIFIED |
| B-20 | N+1 realisasiTahun antrian verifikasi | Verifikasi | MEDIUM | Ya | Idem | VERIFIED |
| B-21 | Akumulasi laporan memuat non-approved | Laporan | MEDIUM | Ya | Angka laporan final tak valid | VERIFIED |
| B-22 | must-change-password tak persisten di update | Auth | MEDIUM | Analisis | Mutasi sebelum ganti sandi | UNVERIFIED (runtime) |
| B-23 | approveMonitoringRA tanpa isLocked | Monev | MEDIUM | Ya | Approve pasca-kunci | VERIFIED |
| B-24 | triwulan tak divalidasi 1-4 | Monev/Periode | MEDIUM | Ya | Exception/periode absurd | VERIFIED |
| B-25 | Computed periodes menulis DB saat render | Periode | MEDIUM | Ya | Side effect baca | VERIFIED |
| B-26 | EWS dashboard label salah; service asli orphan | Dashboard | LOW | Ya | Info menyesatkan | VERIFIED |
| B-27 | generateKodeSipd count+1 duplikat pasca hapus | Pohon | LOW | Ya | Kode bentrok | VERIFIED |
| B-28 | Triwulan laporan selalu default 2 | Laporan | LOW | Ya | State tak berguna | VERIFIED |
| B-29 | findOrFail state null → 404 | Monev/Verifikasi | LOW | Ya | UX error | VERIFIED |
| B-30 | Password acak lemah; policy tanpa kompleksitas | Users/Auth | LOW | Ya | Hardening | VERIFIED |
| B-31 | Throttle login 60 dtk | Auth | LOW | Ya | Brute force lebih mudah | VERIFIED |
| B-32 | Dead code/orphan luas | Umum | LOW | Ya | Maintenance/attack surface | VERIFIED |
| B-33 | 3 definisi total anggaran berbeda | Cross-modul | LOW | Ya | Angka tak konsisten | VERIFIED |
| B-34 | app.css duplikat; font bundle ≠ token | Frontend | LOW | Ya | Maintenance | VERIFIED |
| B-35 | kolom kode tanpa unique | DB | MEDIUM | Ya | Duplikat kode | VERIFIED |
| B-36 | 6 FK tanpa index eksplisit | DB | LOW | Ya | Performa non-MySQL | VERIFIED |
| B-37 | DemoDataSeeder non-idempoten | Seeder | MEDIUM | Ya | Duplikasi data dev | VERIFIED |
| B-38 | Log tanpa rotasi (15+ MB) | Infra | LOW | Ya | Disk/log tak terkelola | VERIFIED |
| B-39 | A11y: keyboard/kontras/aria | UI | LOW | Ya | Aksesibilitas | VERIFIED |
| B-40 | Rejection showModal livewire.js (browser.log) | Frontend | LOW | Tidak (perlu browser) | Kemungkinan error UI | UNVERIFIED |

Total: 40 (3 CRITICAL, 7 HIGH, 9 MEDIUM seberat, 6 MEDIUM, 15 LOW; 37 VERIFIED, 3 UNVERIFIED/UNVERIFIED-runtime).

## 38. DAFTAR ERROR FINAL
94 entri ERROR historis (E-01..E-10, §13) — seluruhnya RESOLVED kecuali E-10 (UNVERIFIED, browser). Tidak ada error aktif terverifikasi pada saat audit.

## 39. DAFTAR FITUR

- **Fully Working (teruji):** Login/Logout/Ganti Sandi; Mode Edit/Lihat; Pohon Kinerja CRUD; Master IKU CRUD+pivot; Monev RA inti (input→kirim→verifikasi→approve/revisi) + kepemilikan per-bidang + approval 1-klik; Periode kunci (fungsi inti); Persetujuan laporan; Export docx/pdf/csv dasar + xlsx (minus jadwal); Audit log (user & realisasi IKU); Import RA (fungsi, dengan risiko B-02).
- **Partially Working:** Dashboard (EWS/anggaran); Rencana Aksi (import/export edge); Target Kinerja (validasi); Verifikasi (TOCTOU); Laporan (angka non-approved); Kelola Pengguna (fungsional-tapi-tidak-aman).
- **Broken / UI Only:** Bukti dukung upload (backend ada, UI absen); Dashboard Eksekutif (orphan); badge warning/trend (tidak dirender).
- **Not Verified:** perilaku browser/console/network live; must-change-password persistence runtime; race concurrent export.

## 40. DAFTAR REGRESSION
Tidak ada regression aktif (suite 81/81). Risiko regresi laten: B-02 (import ulang), B-04 (save lintas TW), B-37 (seed ulang).

## 41. PRIORITAS PERBAIKAN

**P0 — CRITICAL (sebelum sistem dipakai lebih jauh):**
1. B-01 — tambahkan `authorize()`/role check + `requireEditMode` + proteksi "admin terakhir" pada semua aksi Admin\Users.
2. B-02 — konfirmasi eksplisit + peringatan kehilangan monev pada import replace (atau mode merge default); backup otomatis.
3. B-03 — bangun UI upload bukti (form realisasi IKU) ATAU hapus jalur IKU mati; kunci aksi dead (B-09) sekaligus.

**P1 — HIGH:** B-04, B-05 (re-check status di semua aksi mutasi), B-06 (hapus dropdown username / throttle 900s), B-07 (tulis jadwal di xlsx), B-08 (semantik anggaran: klaim proporsional atau anggaran level sub-kegiatan saja), B-09 (gate aksi IKU), B-10 (temp file ke disk private/nama unik).

**P2 — MEDIUM:** B-11, B-12, B-14, B-15, B-16, B-17, B-18, B-19, B-20, B-21, B-23, B-24, B-25, B-35, B-37.

**P3 — LOW:** B-22, B-26 s/d B-40 (dead code, a11y, rotasi log, dokumen, timezone display, dll).

Setiap perbaikan disertai test (Boost guideline); risiko perbaikan rendah untuk B-06/B-24 (validasi), menengah untuk B-02/B-08 (perilaku bisnis — perlu kesepakatan pengguna).

## 42. REKOMENDASI ROADMAP
1. **Stabilitas:** P0 di atas + rotasi log + git init.
2. **Functional:** UI bukti dukung + alur verifikasi IKU utuh + pintu UI untuk Target/Periode/Persetujuan + hapus/aktifkan Dashboard Eksekutif secara sadar.
3. **Data:** perbaiki unique constraint (kode & target NULL), pisahkan data demo dari data riil, seeder idempoten.
4. **Security:** disk private + route download bukti ber-gate;hilangkan enumerasi; APP_DEBUG=false di production; SESSION_SECURE; hardening password policy.
5. **Performance:** eager-load fix N+1 (B-18/19/20); pagination tabel besar; index FK.
6. **UI/UX:** a11y & kontras; kurangi duplikasi desktop/mobile (komponen partial); konsistensi anggaran.
7. **Testing:** test Admin\Users (otorisasi), upload, negative/boundary, regression import.
8. **Documentation:** README riil, sinkronkan PRD/PROGRESS/sonnet.md, ERD, panduan deploy & .env.

## 43. KESIMPULAN

- **Kondisi umum:** proyek matang secara arsitektur dan sudah sangat fungsional untuk workflow monev Rencana Aksi (diperkuat kepemilikan per-bidang baru-baru ini), dengan test suite hijau 81/81. Namun ada 3 temuan CRITICAL yang membuatnya **belum layak production**.
- **Kesiapan:** ~75–80% fungsional; siap untuk internal/dev & UAT terbatas. **Tidak disarankan dipakai lintas-bidang secara riil sebelum P0 & P1 selesai.**
- **Modul:** 14 area fitur teridentifikasi (6 teruji penuh, 8 sebagian, 1 bermasalah, 2 broken/orphan) + 4 modul target-audit tidak ditemukan (izin/cuti, pegawai, kalender, notifikasi — di luar scope produk).
- **Bug:** 40 (3 CRITICAL, 7 HIGH, 15 MEDIUM, 15 LOW; 37 terverifikasi). **Error aktif:** 0 terverifikasi (94 historis resolved; 1 unverified browser). **Security issue:** 6 signifikan. **Regression:** 0 aktif, 3 risiko laten.
- **Paling stabil:** Pohon Kinerja, Master IKU, Auth, Monev RA core. **Paling bermasalah:** Kelola Pengguna (otorisasi), Bukti Dukung (UI absen), Import RA (data loss).
- **Masalah utama:** DB — unique leak & kolom kode; Backend — re-check status & otorisasi in-action; Frontend — duplikasi & 3 menu tanpa pintu; UI/UX — a11y minor; Security — enumerasi login, disk public, debug default; Performance — N+1 laporan/verifikasi.
- **Syarat sebelum production:** selesaikan P0+P1, rotasi log, git repository, pisahkan data demo, APP_DEBUG=false + SESSION_SECURE, test untuk area users/upload, dokumen sinkron.

---

*Laporan ini merupakan baseline kondisi proyek per 11 September 2026. Semua temuan disertai lokasi file untuk keterlacakan; tidak ada credential yang dicatat; tidak ada perubahan apa pun dilakukan terhadap proyek selama audit.*
