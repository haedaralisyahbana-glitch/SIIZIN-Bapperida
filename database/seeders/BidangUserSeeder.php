<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Database\Seeder;

class BidangUserSeeder extends Seeder
{
    public function run(): void
    {
        $kodeBidang = ['SEKRETARIAT', 'RENDALEV', 'PPM', 'PSDA', 'INFRASWILL', 'RIDA'];

        foreach ($kodeBidang as $kode) {
            $bidang = Bidang::where('kode', $kode)->first();

            if (! $bidang) {
                continue;
            }

            $username = strtolower($kode);
            $plain = 'bidang_'.$username;

            User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => 'Operator '.$bidang->nama,
                    'password' => $plain,
                    'bidang_id' => $bidang->id,
                    'must_change_password' => true,
                    'is_active' => true,
                ],
            )->syncRoles('Operator Bidang');
        }
    }
}
