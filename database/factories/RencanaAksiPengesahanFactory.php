<?php

namespace Database\Factories;

use App\Models\RencanaAksiPengesahan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RencanaAksiPengesahan>
 */
class RencanaAksiPengesahanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tahun' => 2026,
            'judul_dokumen' => 'RENCANA AKSI TAHUN 2026',
            'instansi' => 'BADAN PERENCANAAN PEMBANGUNAN, RISET DAN INOVASI DAERAH (BAPPERIDA) KABUPATEN TEGAL',
            'tempat' => 'Slawi',
            'tanggal' => '2026-01-09',
            'jabatan' => 'Kepala Bapperida Kab. Tegal',
            'nama' => 'MUHAMMAD FARIED WAJDY, S.Sos., M.Si.',
            'nip' => '19730801 199803 1003',
        ];
    }
}
