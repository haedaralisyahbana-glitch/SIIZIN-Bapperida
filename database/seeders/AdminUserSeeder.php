<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            ['name' => 'Super Admin 1', 'username' => 'admin1', 'password' => env('ADMIN1_PASSWORD', 'admin1')],
            ['name' => 'Super Admin 2', 'username' => 'admin2', 'password' => env('ADMIN2_PASSWORD', 'admin2')],
        ];

        foreach ($admins as $data) {
            $user = User::updateOrCreate(
                ['username' => $data['username']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'bidang_id' => null,
                    'must_change_password' => false,
                    'is_active' => true,
                ],
            );

            $user->syncRoles('Admin Perencana');
        }
    }
}
