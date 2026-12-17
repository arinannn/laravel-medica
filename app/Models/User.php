<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['lastname', 'firstname', 'middlename', 'tel', 'email', 'login', 'password'])]

#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    // public function initials(): string
    // {
    //     $initials = Str::initials($this->name, true);

    //     return Str::length($initials) > 1
    //         ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
    //         : $initials;
    // }
    public function initials(): string
    {
        return Str::upper(Str::substr($this->lastname, 0, 1) . Str::substr($this->firstname, 0, 1));
    }

    public function fullName(): string
    {
        return trim("{$this->lastname} {$this->firstname} {$this->middlename}");
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** @return HasMany<Order, $this> */
    public function orders():HasMany
    {
        return $this->hasMany(Order::class);
    }
}
