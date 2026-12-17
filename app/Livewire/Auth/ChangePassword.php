<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ChangePassword extends Component
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function update(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update([
            'password' => Hash::make($this->password),
            'must_change_password' => false,
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        session()->flash('status', 'Password berhasil diganti.');

        $user = auth()->user();
        $this->redirect(
            $user->isAdminPerencana() ? route('dashboard') : route('monev.index'),
            navigate: true
        );
    }

    public function render()
    {
        return view('livewire.auth.change-password')->title('Ganti Password');
    }
}
