<?php

namespace App\Livewire\PeriodeKunci;

use App\Livewire\Concerns\HasEditMode;
use App\Models\PeriodLock;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use HasEditMode;

    public int $tahun;

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));
    }

    #[Computed]
    public function periodes()
    {
        $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];

        return collect([1, 2, 3, 4])->map(function ($tw) use ($triwulanLabel) {
            $lock = PeriodLock::firstOrCreate(
                ['tahun' => $this->tahun, 'triwulan' => $tw],
                ['is_locked' => false],
            );

            return [
                'triwulan' => $tw,
                'label' => $triwulanLabel[$tw],
                'is_locked' => (bool) $lock->is_locked,
                'locked_by' => $lock->lockedBy?->name,
                'locked_at' => $lock->locked_at,
                'id' => $lock->id,
            ];
        });
    }

    public function toggleLock(int $triwulan): void
    {
        $this->requireEditMode();
        $this->authorize('period.lock');

        $lock = PeriodLock::for($this->tahun, $triwulan);
        $newState = ! $lock->is_locked;

        $lock->update([
            'is_locked' => $newState,
            'locked_by' => $newState ? auth()->id() : null,
            'locked_at' => $newState ? now() : null,
        ]);

        $this->dispatch('notify', message: $newState
            ? "Triwulan {$triwulan} telah dikunci."
            : "Triwulan {$triwulan} telah dibuka kembali.", type: 'success');

        unset($this->periodes);
    }

    public function render()
    {
        return view('livewire.periode-kunci.index')->title('Kunci Periode');
    }
}
