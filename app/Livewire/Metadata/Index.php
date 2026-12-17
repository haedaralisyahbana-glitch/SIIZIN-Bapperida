<?php

namespace App\Livewire\Metadata;

use App\Models\IndikatorRenstra;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    #[Computed]
    public function indikatorRenstra(): EloquentCollection
    {
        return IndikatorRenstra::terurut()->get();
    }

    #[Computed]
    public function strukturRenstra(): Collection
    {
        return $this->indikatorRenstra
            ->groupBy(fn (IndikatorRenstra $item): string => $item->tingkat.'|'.$item->nama_rencana)
            ->map(function (Collection $items): array {
                $item = $items->first();

                return [
                    'tingkat' => $item->tingkat,
                    'nama_rencana' => $item->nama_rencana,
                    'jumlah_indikator' => $items->count(),
                ];
            })
            ->values();
    }

    #[Computed]
    public function keteranganPenghitungan(): array
    {
        return [
            ['kode' => 'I1', 'uraian' => 'Persentase Keselarasan RPJMD dan RKPD', 'keterangan' => 'Komponen Indeks Perencanaan.'],
            ['kode' => 'I2', 'uraian' => 'Persentase Keselarasan RPJMD dan Renstra PD', 'keterangan' => 'Komponen Indeks Perencanaan.'],
            ['kode' => 'I3', 'uraian' => 'Persentase Keselarasan RKPD dengan Renja PD Bidang Pemerintahan dan Pembangunan Manusia', 'keterangan' => 'Komponen Indeks Perencanaan.'],
            ['kode' => 'I4', 'uraian' => 'Persentase Keselarasan RKPD dengan Renja PD Bidang Perekonomian dan SDA', 'keterangan' => 'Komponen Indeks Perencanaan.'],
            ['kode' => 'I5', 'uraian' => 'Persentase Keselarasan RKPD dengan Renja PD Bidang Infrastruktur dan Kewilayahan', 'keterangan' => 'Komponen Indeks Perencanaan.'],
            ['kode' => 'n', 'uraian' => 'Jumlah komponen persentase', 'keterangan' => 'Jumlah komponen I1 sampai I5.'],
            ['kode' => 'Indeks Perencanaan', 'uraian' => 'Indeks Perencanaan', 'keterangan' => 'Indeks Perencanaan = (I1 + I2 + I3 + I4 + I5) / n.'],
            ['kode' => 'Indeks Riset dan Inovasi', 'uraian' => 'Indeks Riset dan Inovasi', 'keterangan' => 'Indeks Riset dan Inovasi = (Indeks Riset yang Termanfaatkan + Indeks Inovasi Bapperida) / 2.'],
            ['kode' => 'Indeks Perencanaan dan Riset Inovasi', 'uraian' => 'Indeks Perencanaan dan Riset Inovasi', 'keterangan' => 'Indeks Perencanaan dan Riset Inovasi = (0,6 × Indeks Perencanaan) + (0,4 × Indeks Riset Inovasi).'],
        ];
    }

    public function render()
    {
        return view('livewire.metadata.index')->title('Metadata Renstra 2025-2029');
    }
}
