<?php

namespace App\Livewire\Concerns;

use Livewire\Attributes\On;

trait HasEditMode
{
    public bool $editMode = false;

    public function bootHasEditMode(): void
    {
        $this->editMode = (bool) session('edit_mode', false);
    }

    #[On('edit-mode-toggled')]
    public function onEditModeToggled(): void
    {
        $this->editMode = (bool) session('edit_mode', false);
    }

    protected function requireEditMode(): void
    {
        $user = auth()->user();

        if ($user === null || ! $user->isAffectedByEditMode()) {
            return;
        }

        abort_unless(session('edit_mode', false), 403, 'Mode Lihat aktif. Aktifkan Mode Edit untuk mengubah data.');
    }
}
