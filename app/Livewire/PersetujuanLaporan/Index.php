<?php

namespace App\Livewire\PersetujuanLaporan;

use App\Livewire\Concerns\HasEditMode;
use App\Models\LaporanApproval;
use App\Models\MonitoringRencanaAksi;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use HasEditMode;

    public int $tahun;

    public int $triwulan = 2;

    public string $catatan = '';

    public bool $showModal = false;

    public string $pendingAction = '';

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));
    }

    #[Computed]
    public function approval(): LaporanApproval
    {
        return LaporanApproval::for($this->tahun, $this->triwulan);
    }

    #[Computed]
    public function monitorings(): Collection
    {
        return MonitoringRencanaAksi::with(['rencanaAksi.parent.parent.parent.parent'])
            ->where('tahun', $this->tahun)
            ->where('triwulan', $this->triwulan)
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function kelengkapanPenyimpanan(): array
    {
        $total = $this->monitorings->count();
        $tersimpan = $this->monitorings
            ->filter(fn (MonitoringRencanaAksi $monitoring): bool => $monitoring->isTersimpan())
            ->count();
        $belum = max($total - $tersimpan, 0);

        return [
            'total_monitoring' => $total,
            'tersimpan' => $tersimpan,
            'belum_tersimpan' => $belum,
            'persentase_tersimpan' => $total > 0 ? round($tersimpan / $total * 100, 1) : 0,
            'siap_approve' => $total > 0 && $belum === 0,
        ];
    }

    /**
     * Ringkasan KPI periode untuk pertimbangan pimpinan.
     */
    #[Computed]
    public function kpi(): array
    {
        $capaianList = $this->monitorings->map(fn ($m) => (float) $m->capaian_kinerja)->filter(fn ($v) => $v > 0);
        $avgCapaian = $capaianList->count() ? round($capaianList->avg(), 2) : 0;

        return [
            'total_monitoring' => $this->monitorings->count(),
            'avg_capaian' => $avgCapaian,
        ];
    }

    public function openAction(string $action): void
    {
        $this->requireEditMode();
        $this->authorize('laporan.approve-final');

        if (! $this->kelengkapanPenyimpanan['siap_approve'] && $action === 'approve') {
            $this->dispatch('notify', message: 'Semua data monitoring harus tersimpan sebelum laporan disetujui.', type: 'error');

            return;
        }

        $this->pendingAction = $action;
        $this->catatan = $this->approval->catatan ?? '';
        $this->showModal = true;
    }

    public function confirmAction(): void
    {
        $this->requireEditMode();
        $this->authorize('laporan.approve-final');
        $this->validate([
            'catatan' => 'nullable|string|max:2000',
        ]);

        $approval = $this->approval;

        if ($this->pendingAction === 'approve') {
            $approval->update([
                'status' => LaporanApproval::STATUS_DISETUJUI,
                'catatan' => $this->catatan ?: null,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
            $this->dispatch('notify', message: 'Laporan Triwulan '.$this->triwulan.' Tahun '.$this->tahun.' disetujui sebagai laporan final.', type: 'success');
        } else {
            $this->validate([
                'catatan' => 'required|string|max:2000',
            ], ['catatan.required' => 'Catatan penolakan wajib diisi.']);
            $approval->update([
                'status' => LaporanApproval::STATUS_DITOLAK,
                'catatan' => $this->catatan,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
            $this->dispatch('notify', message: 'Laporan dikembalikan untuk direvisi Admin Perencana.', type: 'success');
        }

        $this->showModal = false;
        $this->resetAction();
        unset($this->approval);
    }

    public function resetAction(): void
    {
        $this->catatan = '';
        $this->pendingAction = '';
        $this->showModal = false;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.persetujuan-laporan.index')->title('Persetujuan Laporan Final');
    }
}
