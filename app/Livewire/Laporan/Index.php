<?php

namespace App\Livewire\Laporan;

use App\Models\Bidang;
use App\Models\LaporanApproval;
use App\Services\CapaianService;
use App\Services\MonitoringRencanaAksiService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    #[Url]
    public int $tahun;

    #[Url]
    public int $triwulan = 2;

    public ?int $filterBidang = null;

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));
        $this->triwulan = (int) session('triwulan_aktif', 2);
    }

    #[Computed]
    public function bidangList()
    {
        return Bidang::orderBy('nama')->get();
    }

    #[Computed]
    public function barisLaporan(): Collection
    {
        /** @var MonitoringRencanaAksiService $raSvc */
        $raSvc = app(MonitoringRencanaAksiService::class);

        return $raSvc->getTersimpanLaporanRows($this->tahun, $this->triwulan, $this->filterBidang);
    }

    #[Computed]
    public function approvalStatus(): string
    {
        return LaporanApproval::statusFor($this->tahun, $this->triwulan);
    }

    public function render()
    {
        return view('livewire.laporan.index', [
            'bidangList' => $this->bidangList,
            'svc' => app(CapaianService::class),
        ])->title('Laporan LAKIP/LKJIP');
    }
}
