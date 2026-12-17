<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\MonitoringRencanaAksi;
use App\Models\PohonKinerja;
use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPengesahan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DemoDataSeeder extends Seeder
{
    /**
     * Data riil Bapperida Kabupaten Tegal — Tahun Anggaran 2026.
     * Total Pagu: Rp 7.683.805.500
     * 3 Sasaran, 4 Program, 15 Kegiatan, 45 Sub Kegiatan.
     */
    public function run(): void
    {
        $tahun = (int) config('moci.tahun_aktif', 2026);

        $bidang = Bidang::pluck('id', 'kode');

        $nodeMap = [];

        // ------ SASARAN-01 dan subtree Sekretariat (28 node) ------
        $nodeMap['SASARAN-01'] = $this->buatNode(null, 'Sasaran Strategis', 'Meningkatnya Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota', $tahun, 'SASARAN-01', 4992896500, ['SEKRETARIAT'], $bidang);

        $nodeMap['5.01.01'] = $this->buatNode($nodeMap['SASARAN-01'], 'Program', 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota', $tahun, '5.01.01', 4992896500, ['SEKRETARIAT'], $bidang);

        // Kegiatan 2.01 - Perencanaan, Penganggaran, dan Evaluasi Kinerja
        $nodeMap['5.01.01.2.01'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Perencanaan, Penganggaran, dan Evaluasi Kinerja Perangkat Daerah', $tahun, '5.01.01.2.01', 25000000, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.01.0001'] = $this->buatNode($nodeMap['5.01.01.2.01'], 'Sub Kegiatan', 'Penyusunan Dokumen Perencanaan Perangkat Daerah', $tahun, '5.01.01.2.01.0001', 20000000, ['SEKRETARIAT'], $bidang, '2 Dokumen', 'PBBKB');
        $nodeMap['5.01.01.2.01.0006'] = $this->buatNode($nodeMap['5.01.01.2.01'], 'Sub Kegiatan', 'Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD', $tahun, '5.01.01.2.01.0006', 5000000, ['SEKRETARIAT'], $bidang, '2 Laporan', 'PBBKB');

        // Kegiatan 2.02 - Administrasi Keuangan
        $nodeMap['5.01.01.2.02'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Administrasi Keuangan Perangkat Daerah', $tahun, '5.01.01.2.02', 3779551500, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.02.0001'] = $this->buatNode($nodeMap['5.01.01.2.02'], 'Sub Kegiatan', 'Penyediaan Gaji dan Tunjangan ASN', $tahun, '5.01.01.2.02.0001', 3722776500, ['SEKRETARIAT'], $bidang, '52 Orang/bulan', 'DAU');
        $nodeMap['5.01.01.2.02.0003'] = $this->buatNode($nodeMap['5.01.01.2.02'], 'Sub Kegiatan', 'Pelaksanaan Penatausahaan dan Pengujian/Verifikasi Keuangan SKPD', $tahun, '5.01.01.2.02.0003', 56775000, ['SEKRETARIAT'], $bidang, '5 Dokumen', 'PBBKB');

        // Kegiatan 2.05 - Administrasi Kepegawaian
        $nodeMap['5.01.01.2.05'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Administrasi Kepegawaian Perangkat Daerah', $tahun, '5.01.01.2.05', 25000000, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.05.0009'] = $this->buatNode($nodeMap['5.01.01.2.05'], 'Sub Kegiatan', 'Pendidikan dan Pelatihan Pegawai Berdasarkan Tugas dan Fungsi', $tahun, '5.01.01.2.05.0009', 25000000, ['SEKRETARIAT'], $bidang, '10 Orang', 'PBBKB');

        // Kegiatan 2.06 - Administrasi Umum
        $nodeMap['5.01.01.2.06'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Administrasi Umum Perangkat Daerah', $tahun, '5.01.01.2.06', 206041000, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.06.0001'] = $this->buatNode($nodeMap['5.01.01.2.06'], 'Sub Kegiatan', 'Penyediaan Komponen Instalasi Listrik/Penerangan Bangunan Kantor', $tahun, '5.01.01.2.06.0001', 12000000, ['SEKRETARIAT'], $bidang, '4 Paket', 'PBBKB');
        $nodeMap['5.01.01.2.06.0002'] = $this->buatNode($nodeMap['5.01.01.2.06'], 'Sub Kegiatan', 'Penyediaan Peralatan dan Perlengkapan Kantor', $tahun, '5.01.01.2.06.0002', 70000000, ['SEKRETARIAT'], $bidang, '2 Paket', 'PBBKB');
        $nodeMap['5.01.01.2.06.0004'] = $this->buatNode($nodeMap['5.01.01.2.06'], 'Sub Kegiatan', 'Penyediaan Bahan Logistik Kantor', $tahun, '5.01.01.2.06.0004', 16114000, ['SEKRETARIAT'], $bidang, '3 Paket', 'PBBKB');
        $nodeMap['5.01.01.2.06.0005'] = $this->buatNode($nodeMap['5.01.01.2.06'], 'Sub Kegiatan', 'Penyediaan Barang Cetakan dan Penggandaan', $tahun, '5.01.01.2.06.0005', 24607000, ['SEKRETARIAT'], $bidang, '5 Paket', 'PBBKB');
        $nodeMap['5.01.01.2.06.0006'] = $this->buatNode($nodeMap['5.01.01.2.06'], 'Sub Kegiatan', 'Penyediaan Bahan Bacaan dan Peraturan Perundang-undangan', $tahun, '5.01.01.2.06.0006', 4320000, ['SEKRETARIAT'], $bidang, '489 Dokumen', 'DAU');
        $nodeMap['5.01.01.2.06.0009'] = $this->buatNode($nodeMap['5.01.01.2.06'], 'Sub Kegiatan', 'Penyelenggaraan Rapat Koordinasi dan Konsultasi SKPD', $tahun, '5.01.01.2.06.0009', 79000000, ['SEKRETARIAT'], $bidang, '1 Laporan', 'Opsen BBNKB');

        // Kegiatan 2.07 - Pengadaan BMD
        $nodeMap['5.01.01.2.07'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Pengadaan Barang Milik Daerah Penunjang Urusan Pemerintah Daerah', $tahun, '5.01.01.2.07', 0, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.07.0006'] = $this->buatNode($nodeMap['5.01.01.2.07'], 'Sub Kegiatan', 'Pengadaan Peralatan dan Mesin Lainnya', $tahun, '5.01.01.2.07.0006', 0, ['SEKRETARIAT'], $bidang, '0 Unit', 'DAU');

        // Kegiatan 2.08 - Penyediaan Jasa Penunjang
        $nodeMap['5.01.01.2.08'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Penyediaan Jasa Penunjang Urusan Pemerintahan Daerah', $tahun, '5.01.01.2.08', 590239500, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.08.0001'] = $this->buatNode($nodeMap['5.01.01.2.08'], 'Sub Kegiatan', 'Penyediaan Jasa Surat Menyurat', $tahun, '5.01.01.2.08.0001', 1000000, ['SEKRETARIAT'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.01.01.2.08.0002'] = $this->buatNode($nodeMap['5.01.01.2.08'], 'Sub Kegiatan', 'Penyediaan Jasa Komunikasi, Sumber Air dan Listrik', $tahun, '5.01.01.2.08.0002', 190000000, ['SEKRETARIAT'], $bidang, '12 Laporan', 'PBBKB');
        $nodeMap['5.01.01.2.08.0004'] = $this->buatNode($nodeMap['5.01.01.2.08'], 'Sub Kegiatan', 'Penyediaan Jasa Pelayanan Umum Kantor', $tahun, '5.01.01.2.08.0004', 399239500, ['SEKRETARIAT'], $bidang, '12 Laporan', 'PBBKB');

        // Kegiatan 2.09 - Pemeliharaan BMD
        $nodeMap['5.01.01.2.09'] = $this->buatNode($nodeMap['5.01.01'], 'Kegiatan', 'Pemeliharaan Barang Milik Daerah Penunjang Urusan Pemerintahan Daerah', $tahun, '5.01.01.2.09', 367064500, ['SEKRETARIAT'], $bidang);
        $nodeMap['5.01.01.2.09.0001'] = $this->buatNode($nodeMap['5.01.01.2.09'], 'Sub Kegiatan', 'Penyediaan Jasa Pemeliharaan, Biaya Pemeliharaan dan Pajak Kendaraan Perorangan Dinas atau Kendaraan Dinas Jabatan', $tahun, '5.01.01.2.09.0001', 230063500, ['SEKRETARIAT'], $bidang, '27 Unit', 'PBBKB');
        $nodeMap['5.01.01.2.09.0005'] = $this->buatNode($nodeMap['5.01.01.2.09'], 'Sub Kegiatan', 'Pemeliharaan Mebel', $tahun, '5.01.01.2.09.0005', 4800000, ['SEKRETARIAT'], $bidang, '10 Unit', 'PBBKB');
        $nodeMap['5.01.01.2.09.0006'] = $this->buatNode($nodeMap['5.01.01.2.09'], 'Sub Kegiatan', 'Pemeliharaan Peralatan dan Mesin Lainnya', $tahun, '5.01.01.2.09.0006', 90500000, ['SEKRETARIAT'], $bidang, '90 Unit', 'PBBKB');
        $nodeMap['5.01.01.2.09.0010'] = $this->buatNode($nodeMap['5.01.01.2.09'], 'Sub Kegiatan', 'Pemeliharaan/Rehabilitasi Sarana dan Prasarana Gedung Kantor atau Bangunan Lainnya', $tahun, '5.01.01.2.09.0010', 41701000, ['SEKRETARIAT'], $bidang, '2 Unit', 'PBBKB');

        // ------ SASARAN-02 dan subtree Rendalev + PPM + PSDA + Infraswill (24 node) ------
        $nodeMap['SASARAN-02'] = $this->buatNode(null, 'Sasaran Strategis', 'Meningkatnya Kualitas Perencanaan Pembangunan Daerah', $tahun, 'SASARAN-02', 1041909000, ['RENDALEV', 'PPM', 'PSDA', 'INFRASWILL'], $bidang);

        // Program 5.01.02 - Rendalev
        $nodeMap['5.01.02'] = $this->buatNode($nodeMap['SASARAN-02'], 'Program', 'Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah', $tahun, '5.01.02', 491909000, ['RENDALEV'], $bidang);

        $nodeMap['5.01.02.2.01'] = $this->buatNode($nodeMap['5.01.02'], 'Kegiatan', 'Penyusunan Perencanaan dan Pendanaan', $tahun, '5.01.02.2.01', 362409000, ['RENDALEV'], $bidang);
        $nodeMap['5.01.02.2.01.0003'] = $this->buatNode($nodeMap['5.01.02.2.01'], 'Sub Kegiatan', 'Pelaksanaan Konsultasi Publik', $tahun, '5.01.02.2.01.0003', 33000000, ['RENDALEV'], $bidang, '1 Berita Acara', 'Opsen BBNKB');
        $nodeMap['5.01.02.2.01.0005'] = $this->buatNode($nodeMap['5.01.02.2.01'], 'Sub Kegiatan', 'Pelaksanaan Musrenbang Kabupaten/Kota', $tahun, '5.01.02.2.01.0005', 58000000, ['RENDALEV'], $bidang, '1 Berita Acara', 'Opsen BBNKB');
        $nodeMap['5.01.02.2.01.0007'] = $this->buatNode($nodeMap['5.01.02.2.01'], 'Sub Kegiatan', 'Koordinasi Penyusunan dan Penetapan Dokumen Perencanaan Pembangunan Daerah Kab/Kota (RPJPD/RPJMD/RKPD)', $tahun, '5.01.02.2.01.0007', 271409000, ['RENDALEV'], $bidang, '2 Dokumen', 'Opsen BBNKB');

        $nodeMap['5.01.02.2.02'] = $this->buatNode($nodeMap['5.01.02'], 'Kegiatan', 'Analisis Data dan Informasi Pemerintahan Daerah Bidang Perencanaan Pembangunan Daerah', $tahun, '5.01.02.2.02', 50000000, ['RENDALEV'], $bidang);
        $nodeMap['5.01.02.2.02.0001'] = $this->buatNode($nodeMap['5.01.02.2.02'], 'Sub Kegiatan', 'Analisis Data dan Informasi Perencanaan Pembangunan Daerah', $tahun, '5.01.02.2.02.0001', 30000000, ['RENDALEV'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.02.2.02.0003'] = $this->buatNode($nodeMap['5.01.02.2.02'], 'Sub Kegiatan', 'Penyusunan Profil Pembangunan Daerah Kabupaten/Kota', $tahun, '5.01.02.2.02.0003', 20000000, ['RENDALEV'], $bidang, '1 Buku', 'Opsen BBNKB');

        $nodeMap['5.01.02.2.03'] = $this->buatNode($nodeMap['5.01.02'], 'Kegiatan', 'Pengendalian, Evaluasi dan Pelaporan Bidang Perencanaan Pembangunan Daerah', $tahun, '5.01.02.2.03', 79500000, ['RENDALEV'], $bidang);
        $nodeMap['5.01.02.2.03.0001'] = $this->buatNode($nodeMap['5.01.02.2.03'], 'Sub Kegiatan', 'Koordinasi Pengendalian Perencanaan dan Pelaksanaan Pembangunan Daerah di Kab/Kota', $tahun, '5.01.02.2.03.0001', 25000000, ['RENDALEV'], $bidang, '2 Laporan', 'Opsen BBNKB');
        $nodeMap['5.01.02.2.03.0003'] = $this->buatNode($nodeMap['5.01.02.2.03'], 'Sub Kegiatan', 'Monitoring, Evaluasi dan Penyusunan Laporan Berkala Pelaksanaan Pembangunan Daerah', $tahun, '5.01.02.2.03.0003', 54500000, ['RENDALEV'], $bidang, '2 Laporan', 'Opsen BBNKB');

        // Program 5.01.03 - Koordinasi dan Sinkronisasi (PPM, PSDA, Infraswill)
        $nodeMap['5.01.03'] = $this->buatNode($nodeMap['SASARAN-02'], 'Program', 'Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan Daerah', $tahun, '5.01.03', 550000000, ['PPM', 'PSDA', 'INFRASWILL'], $bidang);

        // Kegiatan PPM
        $nodeMap['5.01.03.2.01'] = $this->buatNode($nodeMap['5.01.03'], 'Kegiatan', 'Koordinasi Perencanaan Bidang Pemerintahan dan Pembangunan Manusia', $tahun, '5.01.03.2.01', 200000000, ['PPM'], $bidang);
        $nodeMap['5.01.03.2.01.0001'] = $this->buatNode($nodeMap['5.01.03.2.01'], 'Sub Kegiatan', 'Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Pemerintahan (RPJPD, RPJMD dan RKPD)', $tahun, '5.01.03.2.01.0001', 70000000, ['PPM'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.01.0003'] = $this->buatNode($nodeMap['5.01.03.2.01'], 'Sub Kegiatan', 'Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Pemerintahan', $tahun, '5.01.03.2.01.0003', 10000000, ['PPM'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.01.0005'] = $this->buatNode($nodeMap['5.01.03.2.01'], 'Sub Kegiatan', 'Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Pembangunan Manusia (RPJPD, RPJMD dan RKPD)', $tahun, '5.01.03.2.01.0005', 110000000, ['PPM'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.01.0007'] = $this->buatNode($nodeMap['5.01.03.2.01'], 'Sub Kegiatan', 'Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Pembangunan Manusia', $tahun, '5.01.03.2.01.0007', 10000000, ['PPM'], $bidang, '1 Laporan', 'Opsen BBNKB');

        // Kegiatan PSDA
        $nodeMap['5.01.03.2.02'] = $this->buatNode($nodeMap['5.01.03'], 'Kegiatan', 'Koordinasi Perencanaan Bidang Perekonomian dan SDA', $tahun, '5.01.03.2.02', 200000000, ['PSDA'], $bidang);
        $nodeMap['5.01.03.2.02.0001'] = $this->buatNode($nodeMap['5.01.03.2.02'], 'Sub Kegiatan', 'Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Perekonomian (RPJPD, RPJMD dan RKPD)', $tahun, '5.01.03.2.02.0001', 110000000, ['PSDA'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.02.0003'] = $this->buatNode($nodeMap['5.01.03.2.02'], 'Sub Kegiatan', 'Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Perekonomian', $tahun, '5.01.03.2.02.0003', 6500000, ['PSDA'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.02.0005'] = $this->buatNode($nodeMap['5.01.03.2.02'], 'Sub Kegiatan', 'Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang SDA (RPJPD, RPJMD dan RKPD)', $tahun, '5.01.03.2.02.0005', 77000000, ['PSDA'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.02.0007'] = $this->buatNode($nodeMap['5.01.03.2.02'], 'Sub Kegiatan', 'Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang SDA', $tahun, '5.01.03.2.02.0007', 6500000, ['PSDA'], $bidang, '1 Laporan', 'Opsen BBNKB');

        // Kegiatan Infraswill
        $nodeMap['5.01.03.2.03'] = $this->buatNode($nodeMap['5.01.03'], 'Kegiatan', 'Koordinasi Perencanaan Bidang Infrastruktur dan Kewilayahan', $tahun, '5.01.03.2.03', 150000000, ['INFRASWILL'], $bidang);
        $nodeMap['5.01.03.2.03.0001'] = $this->buatNode($nodeMap['5.01.03.2.03'], 'Sub Kegiatan', 'Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Infrastruktur (RPJPD, RPJMD dan RKPD)', $tahun, '5.01.03.2.03.0001', 70000000, ['INFRASWILL'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.03.0003'] = $this->buatNode($nodeMap['5.01.03.2.03'], 'Sub Kegiatan', 'Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Infrastruktur', $tahun, '5.01.03.2.03.0003', 5000000, ['INFRASWILL'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.03.0005'] = $this->buatNode($nodeMap['5.01.03.2.03'], 'Sub Kegiatan', 'Koordinasi Penyusunan Dokumen Perencanaan Pembangunan Daerah Bidang Kewilayahan (RPJPD, RPJMD dan RKPD)', $tahun, '5.01.03.2.03.0005', 70000000, ['INFRASWILL'], $bidang, '1 Dokumen', 'Opsen BBNKB');
        $nodeMap['5.01.03.2.03.0007'] = $this->buatNode($nodeMap['5.01.03.2.03'], 'Sub Kegiatan', 'Pelaksanaan Monitoring dan Evaluasi Penyusunan Dokumen Perencanaan Pembangunan Perangkat Daerah Bidang Kewilayahan', $tahun, '5.01.03.2.03.0007', 5000000, ['INFRASWILL'], $bidang, '1 Laporan', 'Opsen BBNKB');

        // ------ SASARAN-03 dan subtree RIDA (15 node) ------
        $nodeMap['SASARAN-03'] = $this->buatNode(null, 'Sasaran Strategis', 'Meningkatnya Kualitas Riset Inovasi dalam Perencanaan Pembangunan Daerah', $tahun, 'SASARAN-03', 1649000000, ['RIDA'], $bidang);

        $nodeMap['5.05.03'] = $this->buatNode($nodeMap['SASARAN-03'], 'Program', 'Program Riset dan Inovasi Daerah', $tahun, '5.05.03', 1649000000, ['RIDA'], $bidang);

        // Kegiatan Penelitian, Pengembangan, Pengkajian
        $nodeMap['5.05.03.2.01'] = $this->buatNode($nodeMap['5.05.03'], 'Kegiatan', 'Penelitian, Pengembangan, Pengkajian, dan Penerapan', $tahun, '5.05.03.2.01', 1049000000, ['RIDA'], $bidang);
        $nodeMap['5.05.03.2.01.0002'] = $this->buatNode($nodeMap['5.05.03.2.01'], 'Sub Kegiatan', 'Penyusunan Kebijakan Berbasis Hasil Riset', $tahun, '5.05.03.2.01.0002', 855000000, ['RIDA'], $bidang, '5 Naskah', 'Opsen BBNKB');
        $nodeMap['5.05.03.2.01.0003'] = $this->buatNode($nodeMap['5.05.03.2.01'], 'Sub Kegiatan', 'Fasilitasi dan Pembinaan Pelaksanaan Penelitian, Pengembangan, Pengkajian, dan Penerapan', $tahun, '5.05.03.2.01.0003', 194000000, ['RIDA'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.05.03.2.01.0006'] = $this->buatNode($nodeMap['5.05.03.2.01'], 'Sub Kegiatan', 'Koordinasi Sistem Ilmu Pengetahuan dan Teknologi di Daerah', $tahun, '5.05.03.2.01.0006', 0, ['RIDA'], $bidang, '0 Dokumen', 'DAU');

        // Kegiatan Invensi dan Inovasi
        $nodeMap['5.05.03.2.02'] = $this->buatNode($nodeMap['5.05.03'], 'Kegiatan', 'Invensi dan Inovasi', $tahun, '5.05.03.2.02', 600000000, ['RIDA'], $bidang);
        $nodeMap['5.05.03.2.02.0002'] = $this->buatNode($nodeMap['5.05.03.2.02'], 'Sub Kegiatan', 'Fasilitasi dan Pembinaan untuk Promosi dan Kampanye Inovasi', $tahun, '5.05.03.2.02.0002', 75000000, ['RIDA'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.05.03.2.02.0006'] = $this->buatNode($nodeMap['5.05.03.2.02'], 'Sub Kegiatan', 'Fasilitasi dan Pembinaan untuk Peningkatan Perlindungan dan Pemanfaatan Kekayaan Intelektual', $tahun, '5.05.03.2.02.0006', 25000000, ['RIDA'], $bidang, '1 Laporan', 'Opsen BBNKB');
        $nodeMap['5.05.03.2.02.0009'] = $this->buatNode($nodeMap['5.05.03.2.02'], 'Sub Kegiatan', 'Koordinasi Pelaksanaan Penelitian dan Pengabdian kepada Masyarakat Berbasis IPTEK', $tahun, '5.05.03.2.02.0009', 150000000, ['RIDA'], $bidang, '2 Kegiatan', 'Opsen BBNKB');
        $nodeMap['5.05.03.2.02.0012'] = $this->buatNode($nodeMap['5.05.03.2.02'], 'Sub Kegiatan', 'Fasilitasi dan Pembinaan untuk Apresiasi Prestasi Inovasi', $tahun, '5.05.03.2.02.0012', 350000000, ['RIDA'], $bidang, '1 Laporan', 'Opsen BBNKB');

        // =====================================================================
        // RENCANA AKSI — contoh ringkas (hanya jika belum ada data tahun tsb)
        // =====================================================================
        $this->seedRencanaAksi($tahun);
    }

    /**
     * Seed contoh hierarki Rencana Aksi (Tujuan s.d. Tahapan) + pengesahan.
     */
    protected function seedRencanaAksi(int $tahun): void
    {
        if (RencanaAksi::where('tahun', $tahun)->exists()) {
            return;
        }

        $tujuan = RencanaAksi::create([
            'parent_id' => null,
            'tahun' => $tahun,
            'jenis' => RencanaAksi::JENIS_TUJUAN,
            'nama' => 'Meningkatkan Kualitas Perencanaan dan Riset Inovasi',
            'indikator_kinerja_utama' => 'Indeks Perencanaan dan Riset Inovasi',
            'target_indikator' => '90.3',
            'target_tw1' => 22.58,
            'target_tw2' => 45.15,
            'target_tw3' => 67.73,
            'target_tw4' => 90.30,
            'anggaran_rp' => 159980000,
            'penanggung_jawab' => 'Kepala Badan',
        ]);

        $sasaran = RencanaAksi::create([
            'parent_id' => $tujuan->id,
            'tahun' => $tahun,
            'jenis' => RencanaAksi::JENIS_SASARAN,
            'nama' => 'Meningkatnya Kualitas Perencanaan Pembangunan Daerah',
            'indikator_kinerja_utama' => 'Indeks Perencanaan Pembangunan Daerah',
            'target_indikator' => '99.16',
            'target_tw1' => 24.79,
            'target_tw2' => 49.58,
            'target_tw3' => 74.37,
            'target_tw4' => 99.16,
            'anggaran_rp' => 159980000,
            'penanggung_jawab' => 'Kepala Badan',
        ]);

        $program = RencanaAksi::create([
            'parent_id' => $sasaran->id,
            'tahun' => $tahun,
            'jenis' => RencanaAksi::JENIS_PROGRAM,
            'nama' => 'Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota',
            'indikator' => 'Persentase pemenuhan layanan penunjang urusan pemerintahan daerah',
            'target_indikator' => '100',
            'anggaran_rp' => 159980000,
            'penanggung_jawab' => 'Sekretaris',
        ]);

        $kegiatan = RencanaAksi::create([
            'parent_id' => $program->id,
            'tahun' => $tahun,
            'jenis' => RencanaAksi::JENIS_KEGIATAN,
            'nama' => 'Perencanaan, Penganggaran dan Evaluasi Kinerja Perangkat Daerah',
            'indikator' => 'Tersusunnya dokumen perencanaan perangkat daerah',
            'target_indikator' => '100',
            'anggaran_rp' => 159980000,
        ]);

        $subKegiatan = RencanaAksi::create([
            'parent_id' => $kegiatan->id,
            'tahun' => $tahun,
            'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
            'nama' => 'Penyusunan dokumen perencanaan perangkat daerah',
            'indikator' => 'Jumlah Dokumen Perencanaan Perangkat Daerah',
            'target_indikator' => '2 Dokumen',
            'anggaran_rp' => 157980000,
            'jadwal_bulan' => [true, true, true, true, true, true, true, true, true, true, true, true],
        ]);

        RealisasiRencanaAksi::create([
            'rencana_aksi_id' => $subKegiatan->id,
            'tahun' => $tahun,
            'realisasi_bulan' => [true, true, false, false, false, false, false, false, false, false, false, false],
        ]);

        MonitoringRencanaAksi::create([
            'rencana_aksi_id' => $subKegiatan->id,
            'tahun' => $tahun,
            'triwulan' => 2,
            'capaian_kinerja' => 30.00,
            'catatan_evaluasi' => 'Penyusunan rancangan awal Renja 2027 berjalan sesuai jadwal.',
            'rekomendasi' => 'Lanjutkan koordinasi dengan perangkat daerah.',
            'status' => MonitoringRencanaAksi::STATUS_TERSIMPAN,
        ]);

        RencanaAksiPengesahan::updateOrCreate(
            ['tahun' => $tahun],
            [
                'judul_dokumen' => 'RENCANA AKSI TAHUN '.$tahun,
                'instansi' => 'BADAN PERENCANAAN PEMBANGUNAN, RISET DAN INOVASI DAERAH (BAPPERIDA) KABUPATEN TEGAL',
                'tempat' => 'Slawi',
                'tanggal' => $tahun.'-01-09',
                'jabatan' => 'Kepala Bapperida Kab. Tegal',
                'nama' => 'MUHAMMAD FARIED WAJDY, S.Sos., M.Si.',
                'nip' => '19730801 199803 1003',
            ]
        );
    }

    // =====================================================================
    // HELPER METHODS
    // =====================================================================

    /**
     * Buat node Pohon Kinerja + pivot pohon_kinerja_bidang.
     *
     * @param  Collection<string, int>  $bidangLookup  kode→id
     * @param  string[]  $bidangKodes
     */
    protected function buatNode(
        ?int $parentId,
        string $jenis,
        string $deskripsi,
        int $tahun,
        string $kodeUnik,
        float $paguAnggaran,
        array $bidangKodes,
        $bidangLookup,
        ?string $targetOutput = null,
        ?string $sumberDana = null,
    ): int {
        $firstBidangId = $bidangLookup[$bidangKodes[0]] ?? null;

        $node = PohonKinerja::create([
            'parent_id' => $parentId,
            'bidang_id' => $firstBidangId,
            'jenis_sasaran' => $jenis,
            'deskripsi' => $deskripsi,
            'tahun' => $tahun,
            'kode_unik' => $kodeUnik,
            'pagu_anggaran' => $paguAnggaran,
            'target_output' => $targetOutput,
            'sumber_dana' => $sumberDana,
        ]);

        $pivotIds = collect($bidangKodes)
            ->map(fn (string $k) => $bidangLookup[$k] ?? null)
            ->filter()
            ->all();
        $node->bidangs()->sync($pivotIds);

        return $node->id;
    }
}
