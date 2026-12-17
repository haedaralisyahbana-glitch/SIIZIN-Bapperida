<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'username', 'password', 'bidang_id', 'must_change_password', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, LogsActivity, Notifiable;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name', 'username', 'bidang_id', 'is_active']);
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function isOperator(): bool
    {
        return $this->hasRole('Operator Bidang');
    }

    public function isAdminPerencana(): bool
    {
        return $this->hasRole('Admin Perencana');
    }

    public function isPimpinan(): bool
    {
        return $this->hasRole('Pimpinan');
    }

    /**
     * Mode Lihat/Edit hanya berlaku untuk Admin Perencana.
     */
    public function isAffectedByEditMode(): bool
    {
        return $this->isAdminPerencana();
    }

    /**
     * Permission AND gate Mode Edit: non-Admin Perencana bypass gate mode,
     * Admin Perencana hanya boleh bermutasi saat Mode Edit aktif (session).
     */
    public function canMutate(string $permission): bool
    {
        return $this->can($permission)
            && (! $this->isAffectedByEditMode() || (bool) session('edit_mode', false));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
