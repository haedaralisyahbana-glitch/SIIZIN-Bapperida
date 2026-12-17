<?php

return [

    'tahun_aktif' => env('MOCI_TAHUN_AKTIF', 2026),

    'instansi' => [
        'nama' => env('MOCI_INSTANSI', 'BAPPERIDA Kabupaten Tegal'),
        'sistem' => env('MOCI_SISTEM', 'Monitoring & Otomatisasi Capaian Indikator'),
        'pemda' => env('MOCI_PEMDA', 'BAPPERIDA Kabupaten Tegal'),
    ],

    'warna' => [
        'primary_accent' => '#F98800',
        'brand_mid' => '#4ADECB',
        'light_accent' => '#82E8E6',
        'danger' => '#DC2626',
        'primary' => '#002B66',
        'surface' => '#F4F7FB',
        'border' => '#D9E2EC',
        'positive' => '#0E7C3A',
        'warning' => '#C05621',
        'critical' => '#9B2C2C',
    ],

    'bukti_dukung' => [
        'max_size_kb' => 10 * 1024,
        'allowed_types' => ['pdf', 'xlsx', 'xls', 'docx', 'doc', 'jpg', 'jpeg', 'png'],
    ],

    // Path template .docx untuk generator LAKIP/LKJIP (PRD §6 - PHPWord).
    // Template berisi variabel ${tabel_capaian_2026} sebagai anchor baris.
    // Template .xlsx Rencana Aksi untuk ekspor Excel berbasis file resmi.
    'template' => [
        'lakip' => storage_path('app/templates/lakip_template.docx'),
        'rencana_aksi_xlsx' => storage_path('app/templates/RENCANA AKSI 2026 NEW OK.xlsx'),
    ],

];
