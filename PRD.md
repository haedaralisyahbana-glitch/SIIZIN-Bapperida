# PRODUCT REQUIREMENT DOCUMENT (PRD)
## "MOCI Bapperida: Moci Kinerjane, Bening Laporane"
### Sistem Monitoring & Otomatisasi Capaian Indikator (MOCI)

- **Instansi:** Bapperida Kabupaten Tegal
- **Penyusun:** Subbagian Perencanaan / Sekretariat
- **Target Implementasi:** Tahun Anggaran 2026
- **Teknologi:** Laravel 11, PostgreSQL/MySQL, PHPWord

---

## 1. RINGKASAN EKSEKUTIF & KONSEP MOCI BAPPERIDA

Subbagian Perencanaan Sekretariat Bapperida Kabupaten Tegal bertugas mengelola Monev Triwulanan hingga penyusunan Dokumen Evaluasi Kinerja, LKJIP, dan LAKIP. Selama ini pengumpulan realisasi kinerja dan keuangan dari setiap Bidang masih berbasis spreadsheet/manual, memicu kendala Keterlambatan, Ketidakpresisian, dan Beban Kerja Konsolidasi yang tinggi saat menyusun dokumen LAKIP.

Aplikasi MOCI Bapperida (Monitoring & Otomatisasi Capaian Indikator) mengadopsi filosofi budaya lokal Tegal (*Moci*): mengedepankan keterbukaan, kenyamanan koordinasi, dan proses pengolahan data yang matang serta transparan.

- **M - Monitoring:** Pengawasan real-time capaian fisik & serapan anggaran tiap triwulan dengan fitur early warning system.
- **O - Otomatisasi:** Otomatisasi pengolahan data & generator ekspor dokumen LAKIP/LKJIP 2026 langsung ke Microsoft Word (.docx).
- **C - Capaian:** Presisi perhitungan formula rasio target vs realisasi, termasuk indikator Unfavorable/Negative Outcome.
- **I - Indikator:** Pemetaan terstruktur hirarki Cascading Pohon Kinerja dari Sasaran Badan hingga Indikator Kegiatan Bidang.

---

## 2. PENGGUNA SISTEM & HAK AKSES (USER ROLES)

| Peran Pengguna | Aktor / Unit Kerja | Hak Akses & Kewenangan Utama |
| :--- | :--- | :--- |
| **Admin Perencana** | Subbag Perencanaan / Sekretariat | Kelola master data (Renstra, IKU, Cascading/Pohon Kinerja), verifikasi & validasi input bidang, kunci periode monev, ekspor laporan triwulan & generator LKJIP/LAKIP. |
| **Operator Bidang** | Bidang Ekonomi, Sosbud, Infra, dll. | Input realisasi kinerja fisik (%), realisasi anggaran (Rp), upload berkas bukti dukung, serta memasukkan narasi analisis kendala & pendorong. |
| **Pimpinan** | Kepala Badan & Sekretaris | Melihat visualisasi Dashboard MOCI Bapperida, memantau progress serapan per bidang, dan memberikan persetujuan (approval) laporan final. |

---

## 3. ARSITEKTUR TEKNIS & SPESIFIKASI STACK

| Komponen | Rekomendasi Stack | Fungsi & Pertimbangan Utama |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 11.x (PHP) | Handal mengelola aturan bisnis komprehensif, keamanan tinggi, ORM Eloquent untuk query Cascading POKIN, serta ekosistem library luas. |
| **Frontend Engine** | Livewire, Alpine.js, Tailwind | Membuat antarmuka input tabel realisasi sangat interaktif tanpa reload halaman (Single Page Experience). |
| **Database Engine** | PostgreSQL / MySQL | Mendukung integritas data relasional yang ketat, indexing cepat untuk laporan multidimensi, serta stabilitas tinggi. |
| **Document Generator** | PHPWord, DomPDF | Engine khusus untuk merender tabel data ke format .docx (agar siap di-copy ke naskah LAKIP) dan PDF resmi triwulanan. |
| **Fitur Khusus** | Spatie Permission, Activity Log | Manajemen hak akses bertingkat dan Audit Trail pencatatan otomatis riwayat perubahan data realisasi. |

---

## 4. RANCANGAN BASIS DATA (DATABASE SCHEMA)

| Nama Tabel | Kolom Kunci / Attributes | Deskripsi & Relasi |
| :--- | :--- | :--- |
| `users` & `roles` | `id`, `name`, `email`, `role_id`, `bidang_id` | Otentikasi pengguna dan pemetaan hak akses per bidang. |
| `pohon_kinerja` | `id`, `parent_id`, `jenis_sasaran`, `deskripsi`, `tahun` | Struktur hirarki Cascading Kinerja (Sasaran Strategis Program Kegiatan). |
| `indikator_kinerja` | `id`, `pohon_kinerja_id`, `nama_iku`, `satuan`, `formula`, `sifat_indikator` | Master data IKU/IKK. Memiliki flag Positive/Negative Outcome untuk rumus capaian. |
| `target_kinerja` | `id`, `indikator_id`, `tahun`, `target_tahun`, `target_t1..t4`, `pagu_rp` | Target kinerja tahunan dan breakdown target fisik & keuangan per triwulan. |
| `realisasi_kinerja` | `id`, `target_id`, `triwulan`, `realisasi_fisik`, `realisasi_rp`, `kendala`, `solusi`, `status` | Input capaian riil triwulanan, narasi evaluasi, serta status persetujuan Perencana. |
| `bukti_dukung` | `id`, `realisasi_id`, `nama_file`, `file_path`, `file_type` | Media penyimpan berkas pendukung (PDF/Doc/Image) bukti capaian kinerja. |

---

## 5. ALUR KERJA & WORKFLOW MONITORING EVALUASI

```text
[ ADMIN PERENCANA ]
       │
       ▼
1. Input Target & IKU 2026
       │
       ▼
[ OPERATOR BIDANG ]
       │
       ▼
2. Input Realisasi T1-T4 + Upload Bukti Dukung
       │
       ▼
[ ADMIN PERENCANA ]
       │
       ▼
3. Verifikasi & Approval
       │
       ▼
4. Generate LKJIP / LAKIP (.docx)
       │
       ▼
[ KEPALA BADAN ]
       │
       ▼
5. Monitoring Dashboard & Approval Final
```

---

## 6. FITUR GENERATOR LAKIP & LKJIP 2026

Fitur ini memproses data kualitatif dan kuantitatif secara otomatis untuk menghasilkan draf Lampiran Dokumen LAKIP/LKJIP 2026:

- **Formula Capaian Target Standard:**
  Capaian Physical (%) = (Realisasi Physical / Target Physical) * 100%

- **Formula Unfavorable/Negative Outcome:**
  Digunakan untuk indikator seperti Angka Kemiskinan atau Pengangguran:
  Capaian (%) = (((2 * Target) - Realisasi) / Target) * 100%

- **Perhitungan Efisiensi Anggaran:** Mengomparasi persentase capaian output fisik terhadap persentase penyerapan anggaran.

- **Multi-Year Trend Analysis:** Komparasi otomatis antara capaian Tahun 2026 dengan data historis Tahun 2025.

- **PHPWord Engine:** Menghasilkan file Microsoft Word (.docx) yang secara otomatis mengisi variabel template `${tabel_capaian_2026}` lengkap dengan styling tabel standar Pemkab Tegal.

---

## 7. ROADMAP IMPLEMENTASI & PELAKSANAAN

| Fase | Lini Waktu | Fokus Kegiatan & Deliverables |
| :--- | :--- | :--- |
| **Fase 1** | Minggu 1–2 | Perancangan skema database, setup proyek Laravel 11, dan konfigurasi hak akses pengguna (RBAC). |
| **Fase 2** | Minggu 3–4 | Pengembangan Modul Master Data Perencanaan (POKIN, IKU) dan Form Input Realisasi Triwulanan Bidang. |
| **Fase 3** | Minggu 5–6 | Integrasi Engine Generator Dokumen (PHPWord), Ekspor Excel/PDF, dan Dashboard Eksekutif MOCI. |
| **Fase 4** | Minggu 7 | Pengujian Sistem (User Acceptance Testing / UAT) bersama Perencana dan Operator Bidang. |
| **Fase 5** | Minggu 8 | Deployment ke infrastruktur server Pemkab Tegal dan pelaksanaan Bimtek Operator. |