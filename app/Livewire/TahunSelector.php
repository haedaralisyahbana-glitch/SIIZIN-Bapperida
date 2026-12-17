<?php

namespace App\Livewire;

use App\Models\Tahun;
use Livewire\Component;

class TahunSelector extends Component
{
    public int $tahunSelected;

    public function mount(): void
    {
        $this->tahunSelected = (int) session('tahun_aktif', Tahun::tahunDefault());
    }

    public function updatedTahunSelected(int $value): void
    {
        if (Tahun::isValid($value)) {
            session(['tahun_aktif' => $value]);
            $this->dispatch('tahun-changed', tahun: $value);
            $this->dispatch('notify', message: "Tahun Anggaran diubah ke {$value}.", type: 'success');

            // Redirect or refresh to update current page views with new active year
            $this->redirect(request()->header('Referer') ?? route('dashboard'), navigate: true);
        }
    }

    public function render()
    {
        $daftarTahun = Tahun::daftarTahun();

        return view('livewire.tahun-selector', [
            'daftarTahun' => $daftarTahun,
        ]);
    }
}
