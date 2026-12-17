<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        Permission::where('name', 'monev.verify')->delete();

        $permissions = [
            // Pohon Kinerja
            'pohon-kinerja.view', 'pohon-kinerja.create', 'pohon-kinerja.edit', 'pohon-kinerja.delete',
            // Rencana Aksi
            'rencana-aksi.view', 'rencana-aksi.create', 'rencana-aksi.edit', 'rencana-aksi.delete',
            // Rencana Aksi Perubahan
            'rencana-aksi-perubahan.view', 'rencana-aksi-perubahan.create', 'rencana-aksi-perubahan.edit', 'rencana-aksi-perubahan.delete',
            // Monev
            'monev.view', 'monev.input', 'monev.metadata-input',
            // Period Lock
            'period.lock',
            // Laporan
            'laporan.export', 'laporan.export-pdf', 'laporan.export-excel', 'laporan.approve-final',
            // Dashboard
            'dashboard.executive',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $adminPerencana = Role::firstOrCreate(['name' => 'Admin Perencana', 'guard_name' => 'web']);
        $operatorBidang = Role::firstOrCreate(['name' => 'Operator Bidang', 'guard_name' => 'web']);
        $pimpinan = Role::firstOrCreate(['name' => 'Pimpinan', 'guard_name' => 'web']);

        $adminPerencana->syncPermissions(Permission::all());
        $pimpinan->syncPermissions([
            'pohon-kinerja.view', 'rencana-aksi.view', 'rencana-aksi-perubahan.view', 'monev.view',
            'laporan.export', 'laporan.export-pdf', 'laporan.export-excel', 'laporan.approve-final', 'dashboard.executive',
        ]);
        $operatorBidang->syncPermissions([
            'pohon-kinerja.view', 'rencana-aksi.view', 'rencana-aksi-perubahan.view',
            'monev.view', 'monev.input', 'monev.metadata-input',
        ]);
    }
}
