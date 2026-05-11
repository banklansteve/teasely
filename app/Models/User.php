<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

#[Fillable([
    'role_id',
    'status',
    'first_name',
    'last_name',
    'username',
    'email',
    'date_of_birth',
    'gender',
    'postcode',
    'country_code',
    'city',
    'intention',
    'hobbies',
    'interests',
    'bio',
    'profile_photo_url',
    'is_profile_completed',
    'is_hidden',
    'last_active_at',
    'onboarded_at',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 1;
    public const ROLE_USER = 2;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_BANNED = 'banned';
    public const STATUS_DEACTIVATED = 'deactivated';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role_id' => 'integer',
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'hobbies' => 'array',
            'interests' => 'array',
            'is_profile_completed' => 'boolean',
            'is_hidden' => 'boolean',
            'last_active_at' => 'datetime',
            'onboarded_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getAgeAttribute(): ?int
    {
        if (!$this->date_of_birth) {
            return null;
        }

        return $this->date_of_birth->age;
    }

    public function getJoinedAtHumanAttribute(): ?string
    {
        return $this->toHumanDate($this->created_at);
    }

    public function getLastActiveAtHumanAttribute(): ?string
    {
        return $this->toHumanDate($this->last_active_at);
    }

    public function isAdmin(): bool
    {
        return $this->role_id === self::ROLE_ADMIN;
    }

    public function isRegularUser(): bool
    {
        return $this->role_id === self::ROLE_USER;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    private function toHumanDate(?Carbon $date): ?string
    {
        return $date?->diffForHumans();
    }
}
