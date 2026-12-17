<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        $bidangList = [
            ['nama' => 'Kepala Bapperida', 'kode' => 'KEPALA', 'level' => 'Kepala Badan', 'deskripsi' => 'Pengampu kebijakan umum dan IKU level Kepala Badan'],
            ['nama' => 'Sekretariat', 'kode' => 'SEKRETARIAT', 'level' => 'Sekretaris / Kasubbag', 'deskripsi' => 'Pengampu urusan internal kantor, administrasi umum, kepegawaian, keuangan, dan aset'],
            ['nama' => 'Bidang Rendalev', 'kode' => 'RENDALEV', 'level' => 'Bidang', 'deskripsi' => 'Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah'],
            ['nama' => 'Bidang PPM', 'kode' => 'PPM', 'level' => 'Bidang', 'deskripsi' => 'Pemerintahan dan Pembangunan Manusia'],
            ['nama' => 'Bidang PSDA', 'kode' => 'PSDA', 'level' => 'Bidang', 'deskripsi' => 'Perekonomian dan Sumber Daya Alam'],
            ['nama' => 'Bidang Infraswill', 'kode' => 'INFRASWILL', 'level' => 'Bidang', 'deskripsi' => 'Infrastruktur dan Kewilayahan'],
            ['nama' => 'Bidang Rida', 'kode' => 'RIDA', 'level' => 'Bidang', 'deskripsi' => 'Riset dan Inovasi Daerah / Penelitian dan Pengembangan'],
        ];

        foreach ($bidangList as $bidang) {
            Bidang::firstOrCreate(['kode' => $bidang['kode']], $bidang);
        }
    }
}
