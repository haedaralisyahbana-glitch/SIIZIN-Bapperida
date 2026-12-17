<?php

namespace App\Livewire\Admin\Users;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public bool $formOpen = false;

    public ?int $editingUserId = null;

    public string $formName = '';

    public string $formUsername = '';

    public string $formPassword = '';

    public string $formRole = 'Operator Bidang';

    public ?int $formBidangId = null;

    public bool $formIsActive = true;

    public ?string $generatedPassword = null;

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function users(): Collection
    {
        return User::with('bidang')->orderBy('id')->get();
    }

    /**
     * @return Collection<int, Bidang>
     */
    #[Computed]
    public function bidangOptions(): Collection
    {
        return Bidang::orderBy('id')->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function roleOptions(): array
    {
        return ['Admin Perencana', 'Operator Bidang'];
    }

    public function startCreate(): void
    {
        $this->resetForm();
        $this->generatedPassword = null;
        $this->formOpen = true;
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);

        $this->editingUserId = $user->id;
        $this->formName = $user->name;
        $this->formUsername = $user->username ?? '';
        $this->formPassword = '';
        $this->formRole = $user->getRoleNames()->first() ?? 'Operator Bidang';
        $this->formBidangId = $user->bidang_id;
        $this->formIsActive = (bool) $user->is_active;
        $this->generatedPassword = null;
        $this->formOpen = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'formName' => ['required', 'string', 'max:255'],
            'formUsername' => ['required', 'string', 'max:255', 'unique:users,username,'.$this->editingUserId],
            'formPassword' => $this->editingUserId ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'],
            'formRole' => ['required', 'in:Admin Perencana,Operator Bidang'],
            'formBidangId' => ['nullable', 'integer', 'exists:bidang,id'],
            'formIsActive' => ['boolean'],
        ]);

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);

            $user->update([
                'name' => $data['formName'],
                'username' => $data['formUsername'],
                'bidang_id' => $data['formBidangId'] ?: null,
                'is_active' => $data['formIsActive'],
            ]);

            if ($data['formPassword']) {
                $user->update([
                    'password' => $data['formPassword'],
                    'must_change_password' => true,
                ]);
            }

            $user->syncRoles($data['formRole']);
        } else {
            $user = User::create([
                'name' => $data['formName'],
                'username' => $data['formUsername'],
                'password' => $data['formPassword'],
                'bidang_id' => $data['formBidangId'] ?: null,
                'must_change_password' => true,
                'is_active' => $data['formIsActive'],
            ]);

            $user->syncRoles($data['formRole']);
        }

        $this->resetForm();
        $this->formOpen = false;
        session()->flash('status', 'Pengguna disimpan.');
    }

    public function resetPassword(int $id): void
    {
        $user = User::findOrFail($id);

        $plain = Str::random(10);

        $user->update([
            'password' => $plain,
            'must_change_password' => true,
        ]);

        $this->generatedPassword = $plain;
    }

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);

        $user->update(['is_active' => ! $user->is_active]);

        unset($this->users);
    }

    public function cancel(): void
    {
        $this->resetForm();
        $this->formOpen = false;
    }

    private function resetForm(): void
    {
        $this->reset(['editingUserId', 'formName', 'formUsername', 'formPassword', 'formBidangId']);
        $this->formRole = 'Operator Bidang';
        $this->formIsActive = true;
    }

    public function render()
    {
        return view('livewire.admin.users.index')->title('Kelola Pengguna');
    }
}
