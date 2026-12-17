<?php

namespace App\Livewire;

use Livewire\Component;

class EditModeToggle extends Component
{
    public bool $editMode = false;

    public function mount(): void
    {
        $this->editMode = (bool) session('edit_mode', false);
    }

    public function toggle(): void
    {
        $this->editMode = ! $this->editMode;
        session(['edit_mode' => $this->editMode]);

        $this->dispatch('edit-mode-toggled', editMode: $this->editMode);
        $this->dispatch(
            'notify',
            message: $this->editMode ? 'Mode Edit diaktifkan — perubahan data diizinkan.' : 'Mode Lihat diaktifkan — data bersifat hanya-baca.',
            type: 'success'
        );
    }

    public function render()
    {
        return view('livewire.edit-mode-toggle');
    }
}
