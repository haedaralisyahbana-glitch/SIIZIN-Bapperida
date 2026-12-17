# SPESIFIKASI DESAIN SISTEM & UI/UX
## BAPPERIDA KABUPATEN TEGAL
*Monitoring & Otomatisasi Capaian Indikator (MOCI)*

---

## 1. DESIGN SYSTEM & IDENTITAS VISUAL

Sistem antarmuka mengadopsi standar portal instansi pemerintah daerah modern dengan mengutamakan kontras tinggi, keterbacaan data numerik, warna dasar dominan putih (#FFFFFF) dan netral terang, serta dukungan Dark Mode penuh.

### 1.1 Palet Warna (Color Palette)

| Kategori Token | Kode Hex | Representasi Visual | Deskripsi Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary Base (Dominan)** | `#FFFFFF` | White Base | Latar belakang halaman utama, panel konten, kartu data (Light mode). |
| **Primary Accent** | `#F98800` | Bright Orange | Tombol CTA utama, badge status aktif, border sorotan, dan ikon sorotan. |
| **Secondary / Brand Mid**| `#4ADECB` | Turquoise / Cyan Mid | Header section, border aksen topbar, background wrapper ikon, dan tombol sekunder. |
| **Light Accent** | `#82E8E6` | Light Cyan | Background section ringan/subtle, teks placeholder, dan efek hover statis. |
| **Danger / Alert** | `#DC2626` / `#EF4444` | Solid Red | Tombol/kotak Logout agar kontras dan mudah dikenali, serta status kritis. |
| **Neutral Border** | `#D9E2EC` | Gray-Blue Border | Garis batas tabel (*border*), pemisah kolom, dan kontur formulir. |
| **Subtle Surface** | `#F4F7FB` | Soft Surface | Warna latar baris selang-seling (*zebra*) dan background workspace. |
| **Dark Base** | `#020617` / `#0F172A` | Slate Deep | Latar belakang Dark Mode untuk workspace dan card container. |

### 1.2 Tipografi & Hirarki Font
- **Primary Interface Font:** Inter, Plus Jakarta Sans, atau Roboto (Sans-serif modern, bersih, dan berwibawa).
- **Tabular Numbers:** `font-variant-numeric: tabular-nums` untuk persentase, angka pagu, dan realisasi keuangan.

---

## 2. STRUKTUR TATA LETAK UTAMA (SHELL LAYOUT)

Antarmuka menggunakan arsitektur *Desktop-First Responsive* dengan pembagian 3 area utama:

```text
+-----------------------------------------------------------------------------------------+
| TOPBAR (Tinggi: 64px) - Latar: #FFFFFF / Dark: #0F172A | Border Bawah: 2px solid #4ADECB  |
| [LOGO BARU: logo_2.png] BAPPERIDA KABUPATEN TEGAL                                      |
| Monitoring & Otomatisasi Capaian Indikator        [Toggle Light/Dark] [User] [LOGOUT RED]|
+---------------+-------------------------------------------------------------------------+
| SIDEBAR       | MAIN CONTENT WORKSPACE                                                  |
| (Lebar: 260px)| (Latar: #F4F7FB / Dark: #020617; Padding: 24px)                          |
| Latar: Navy   | +---------------------------------------------------------------------+ |
|               | | BREADCRUMB & PAGE TITLE                                             | |
| [Grid] Dash   | +---------------------------------------------------------------------+ |
| [Crown|Badge] | | KPI METRIC CARDS (4 Kolom)                                          | |
|   Eksekutif*  | +---------------------------------------------------------------------+ |
| > Pohon Kin.  | | DATA GRID & TABEL CAPAIAN                                           | |
| > Target IKU  | | [Pilih Triwulan] [Filter Bidang]       [Tombol CTA #F98800]         | |
| > Laporan     | +---------------------------------------------------------------------+ |
+---------------+-------------------------------------------------------------------------+
*Dashboard Eksekutif memiliki border-l-4 #F98800, badge "Eksekutif", dan ikon mahkota.
```

---

## 3. SPESIFIKASI KOMPONEN UTAMA (UI COMPONENTS)

### 3.1 Kartu Metrik Kinerja (Metric Card)
- **Latar:** `#FFFFFF`
- **Border:** `1px solid #D9E2EC`
- **Border Top Aksen:** `4px solid #002B66`
- **Padding:** 16px
- **Elemen:**
  - Label Indikator (Font Size: 12px, Warna: `#486581`)
  - Nilai Riil (Font Size: 24px, Tebal: Bold, Warna: `#102A43`)
  - Status Lencana Capaian (Font Size: 11px, Background: `#E3F8FF`, Teks: `#002B66`)

### 3.2 Desain Tabel Data Grid (Monev Table)
- **Header Kolom (`<thead>`):** Latar `#002B66`, Teks Putih `#FFFFFF`, Text-Transform Uppercase, Padding: 10px 12px.
- **Baris Data (`<tbody>`):**
  - Baris Genap: `#FFFFFF`
  - Baris Ganjil: `#F4F7FB`
  - Border Pemisah: `1px solid #D9E2EC`
  - Hover Baris: `#EBF1F7`
- **Rata Kanan (Right-Aligned):** Khusus kolom pagu rupiah, realisasi angka, dan persentase capaian.

### 3.3 Status Badge (Pill Indicators)

| Status Data | Latar Belakang | Warna Teks | Border |
| :--- | :--- | :--- | :--- |
| `Draft Bidang` | `#EDF2F7` | `#4A5568` | `1px solid #CBD5E0` |
| `Menunggu Verifikasi` | `#FEFCBF` | `#744210` | `1px solid #ECC94B` |
| `Disetujui Perencana` | `#C6F6D5` | `#22543D` | `1px solid #9AE6B4` |
| `Perlu Revisi` | `#FED7D7` | `#742A2A` | `1px solid #FEB2B2` |

---

## 4. WIREFRAME LAYOUT ANTARMUKA

### 4.1 Mockup Halaman Verifikasi & Input Capaian Triwulanan

+-----------------------------------------------------------------------------------------------+
| PEMKAB TEGAL | MOCI BAPPERIDA                      Periode: Triwulan II (2026) | Admin Perencana |
+-----------------------------------------------------------------------------------------------+
| + Dashboard        | Home / Monitoring / Verifikasi Realisasi Triwulan II                      |
| + Pohon Kinerja    |                                                                          |
| + Master IKU       | [Filter Bidang: Semua Bidang [v]]  [Status: Semua Status [v]]   [Cari...]  |
| > Monev Triwulanan |                                                                          |
| + Laporan LAKIP    | +----------------------------------------------------------------------+ |
| + Pengaturan       | | IKU / Sasaran Program         | Target | Realisasi | % Fisik | Status    | |
|                    | +-------------------------------+--------+-----------+---------+---------+ |
|                    | | Indeks Reformasi Birokrasi    | 85.00  | 86.20     | 101.4%  | [Valid] | |
|                    | | Tingkat Pengangguran Terbuka  | 6.20%  | 6.05%     | 102.4%* | [Valid] | |
|                    | | Serapan Anggaran Program Infra| 50.00% | 42.10%    |  84.2%  | [Revisi]| |
|                    | +----------------------------------------------------------------------+ |
|                    | * Formula Unfavorable dihitung otomatis oleh sistem                       |
|                    | [Kembali]                                   [Kunci Periode] [Ekspor DOCX] |
+-----------------------------------------------------------------------------------------------+

### 4.2 Modal Form Unggah Berkas Bukti Dukung
- **Lebar Modal:** 600px, Terpusat (*Center Overlay*), Latar Belakang Overlay: `rgba(0, 43, 102, 0.4)`
- **Header:** Latar `#002B66`, Teks Putih `#FFFFFF` ("Unggah Dokumen Bukti Dukung Capaian")
- **Input Area:** Drag-and-drop zone dengan garis putus-putus (`border: 2px dashed #002B66`), menerima format `.pdf`, `.xlsx`, `.docx`, maksimal 10 MB.
- **Tombol Aksi:**
  - Batal: Latar transparan, Border `1px solid #D9E2EC`, Teks `#002B66`
  - Simpan & Kirim: Latar `#002B66`, Teks `#FFFFFF`

---

## 5. ATURAN PENGEMBANGAN UI (IMPLEMENTATION GUIDELINES)

1. **Konsistensi Aset Logo:** Gunakan logo resmi Pemerintah Kabupaten Tegal dengan resolusi tajam pada area Topbar kiri, berpasangan dengan teks sistem berbobot Medium/Bold.
2. **Tanpa Gradasi Kompleks:** Gunakan warna solid (*flat minimalis*) agar dokumen dan tampilan web mencerminkan naskah dinas resmi pemerintah yang bersih.
3. **Ekspor Word (.docx) Parity:** Tata letak tabel di dalam web dibuat identik dengan struktur variabel `${tabel_capaian_2026}` pada template PHPWord agar hasil cetak dokumen LAKIP tidak bergeser susunannya.