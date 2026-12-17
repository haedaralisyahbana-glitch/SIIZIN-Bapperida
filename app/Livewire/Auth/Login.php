<?php

namespace App\Livewire\Auth;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    #[Validate('required|string')]
    public string $username = '';

    #[Validate('required|string|min:6')]
    public string $password = '';

    public bool $remember = false;

    /**
     * @return Collection<int, array{value: ?string, label: string}>
     */
    #[Computed]
    public function loginOptions(): Collection
    {
        return User::with('bidang')
            ->orderByRaw('(bidang_id IS NULL)')
            ->orderBy('id')
            ->get()
            ->map(function (User $user) {
                return [
                    'value' => $user->username,
                    'label' => $user->bidang instanceof Bidang
                        ? $user->bidang->nama
                        : $user->name,
                ];
            });
    }

    public function login(Request $request): void
    {
        $this->validate();

        $username = trim($this->username);
        $throttleKey = Str::lower($username).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            event(new Lockout($request));

            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'username' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $user = User::where('username', $username)->first();

        if (! $user || ! Hash::check($this->password, $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => 'Nama bidang/username atau kata sandi tidak sesuai.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'username' => 'Akun dinonaktifkan. Hubungi admin sistem.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $this->remember);
        session()->regenerate();

        session([
            'tahun_aktif' => (int) config('moci.tahun_aktif', 2026),
            'edit_mode' => false,
        ]);

        $this->redirectAfterLogin($user);
    }

    protected function redirectAfterLogin(User $user): void
    {
        if ($user->must_change_password) {
            $this->redirect(route('password.edit'), navigate: true);

            return;
        }

        if ($user->isAdminPerencana()) {
            $this->redirect(route('dashboard'), navigate: true);
        } else {
            $this->redirect(route('monev.index'), navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
