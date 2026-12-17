<?php

namespace Tests\Feature;

use App\Models\LaporanApproval;
use App\Models\MonitoringRencanaAksi;
use App\Models\RencanaAksi;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PersetujuanLaporanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
        $this->seed(DemoDataSeeder::class);

        $pimpinan = User::firstOrCreate(
            ['username' => 'pimpinan'],
            [
                'name' => 'Kepala Bapperida Test',
                'password' => bcrypt('password'),
                'must_change_password' => false,
            ]
        );
        $pimpinan->syncRoles('Pimpinan');
    }

    public function test_pimpinan_bisa_mengakses_halaman_persetujuan(): void
    {
        $pimpinan = User::where('username', 'pimpinan')->firstOrFail();

        $response = $this->actingAs($pimpinan)->get(route('persetujuan.index'));

        $response->assertOk();
        $response->assertSee('Persetujuan Laporan Final');
        $response->assertSee('Kelengkapan Data Tersimpan');
    }

    public function test_operator_tidak_bisa_mengakses_persetujuan(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('Operator Bidang');

        $response = $this->actingAs($operator)->get(route('persetujuan.index'));

        $response->assertForbidden();
    }

    public function test_pimpinan_bisa_menyetujui_laporan_final_ketika_semua_data_tersimpan(): void
    {
        $pimpinan = User::where('username', 'pimpinan')->firstOrFail();

        $this->setAllMonitoringStatus(1, MonitoringRencanaAksi::STATUS_TERSIMPAN);

        Livewire::actingAs($pimpinan)
            ->test('persetujuan-laporan.index')
            ->set('tahun', 2026)
            ->set('triwulan', 1)
            ->call('openAction', 'approve')
            ->set('catatan', 'Laporan sesuai, disetujui.')
            ->call('confirmAction')
            ->assertDispatched('notify');

        $this->assertSame('disetujui', LaporanApproval::statusFor(2026, 1));
    }

    public function test_pimpinan_tidak_bisa_menyetujui_saat_ada_data_belum_tersimpan(): void
    {
        $pimpinan = User::where('username', 'pimpinan')->firstOrFail();

        $this->setAllMonitoringStatus(2, MonitoringRencanaAksi::STATUS_REVISI);

        Livewire::actingAs($pimpinan)
            ->test('persetujuan-laporan.index')
            ->set('tahun', 2026)
            ->set('triwulan', 2)
            ->call('openAction', 'approve')
            ->assertDispatched('notify');

        $this->assertSame('pending', LaporanApproval::statusFor(2026, 2));
    }

    public function test_pimpinan_bisa_menolak_dengan_catatan(): void
    {
        $pimpinan = User::where('username', 'pimpinan')->firstOrFail();

        Livewire::actingAs($pimpinan)
            ->test('persetujuan-laporan.index')
            ->set('tahun', 2026)
            ->set('triwulan', 2)
            ->call('openAction', 'reject')
            ->set('catatan', 'Data serapan infrastruktur perlu diperbaiki.')
            ->call('confirmAction')
            ->assertDispatched('notify');

        $approval = LaporanApproval::for(2026, 2);
        $this->assertSame('ditolak', $approval->status);
        $this->assertSame('Data serapan infrastruktur perlu diperbaiki.', $approval->catatan);
    }

    public function test_status_persetujuan_tampil_di_halaman_laporan(): void
    {
        $admin = User::where('username', 'admin1')->firstOrFail();

        LaporanApproval::for(2026, 2)->update(['status' => 'disetujui']);

        $response = $this->actingAs($admin)
            ->get(route('laporan.index', ['tahun' => 2026, 'triwulan' => 2]));

        $response->assertOk();
        $response->assertSee('Data Kinerja yang Sudah Tersimpan');
        $response->assertSee('Status Penyimpanan');
        $response->assertSee('Disetujui Pimpinan');
    }

    private function setAllMonitoringStatus(int $triwulan, string $status): void
    {
        $nodes = RencanaAksi::where('tahun', 2026)->where('jenis', RencanaAksi::JENIS_SUB_KEGIATAN)->get();

        foreach ($nodes as $node) {
            MonitoringRencanaAksi::updateOrCreate(
                ['rencana_aksi_id' => $node->id, 'tahun' => 2026, 'triwulan' => $triwulan],
                [
                    'capaian_kinerja' => 50,
                    'status' => $status,
                ]
            );
        }
    }
}
