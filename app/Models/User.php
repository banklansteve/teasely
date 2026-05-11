<?php

namespace App\Models;

use App\Notifications\TeaselyAccountSetupNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

#[Fillable([
    'uid',
    'slug',
    'role_id',
    'status',
    'name',
    'first_name',
    'last_name',
    'username',
    'email',
    'email_verified_at',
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
    'show_online_status',
    'last_active_at',
    'onboarded_at',
    'onboarding_step',
    'onboarding_answers',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Send a branded verification email.
     */
    public function sendEmailVerificationNotification(): void
    {
        if ($this->hasVerifiedEmail()) {
            return;
        }

        $this->notify(new TeaselyAccountSetupNotification);
    }

    protected $appends = [
        'full_name',
        'age',
        'joined_at_human',
        'last_active_at_human',
        'initials',
        'avatar_url',
    ];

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
            'show_online_status' => 'boolean',
            'last_active_at' => 'datetime',
            'onboarded_at' => 'datetime',
            'onboarding_step' => 'integer',
            'onboarding_answers' => 'array',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            $user->uid = $user->uid ?: (string) Str::ulid();
            $user->slug = $user->slug ?: static::buildUniqueSlug($user);
            $user->name = $user->name ?: trim("{$user->first_name} {$user->last_name}");
        });

        static::updating(function (self $user): void {
            if ($user->isDirty(['first_name', 'last_name']) && ! $user->isDirty('name')) {
                $user->name = trim("{$user->first_name} {$user->last_name}");
            }
        });
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getInitialsAttribute(): string
    {
        $first = Str::substr((string) $this->first_name, 0, 1);
        $last = Str::substr((string) $this->last_name, 0, 1);

        return Str::upper($first.$last);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->profile_photo_url ?: null;
    }

    public function getAgeAttribute(): ?int
    {
        if (! $this->date_of_birth) {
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

    /**
     * Curated interest tags (pivot). Named `interestTopics` to avoid clashing with the JSON `interests` column cast.
     */
    public function interestTopics()
    {
        return $this->belongsToMany(Interest::class, 'user_interests')
            ->withPivot('weight')
            ->withTimestamps();
    }

    public function personalityAnswers()
    {
        return $this->hasMany(UserPersonalityAnswer::class);
    }

    public function preference()
    {
        return $this->hasOne(UserPreference::class);
    }

    public function media()
    {
        return $this->hasMany(UserMedia::class);
    }

    public function primaryMedia()
    {
        return $this->hasOne(UserMedia::class)->where('is_primary', true);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withPivot(['last_read_at', 'muted_at'])
            ->withTimestamps();
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function blockedUsers()
    {
        return $this->belongsToMany(User::class, 'user_blocks', 'blocker_id', 'blocked_id')
            ->withTimestamps();
    }

    public function blockers()
    {
        return $this->belongsToMany(User::class, 'user_blocks', 'blocked_id', 'blocker_id')
            ->withTimestamps();
    }

    public function hasBlocked(User $user): bool
    {
        return $this->blockedUsers()->where('users.id', $user->id)->exists();
    }

    public function isBlockedBy(User $user): bool
    {
        return $this->blockers()->where('users.id', $user->id)->exists();
    }

    private static function buildUniqueSlug(self $user): string
    {
        $base = Str::slug($user->username ?: "{$user->first_name} {$user->last_name}");
        $base = $base ?: 'member';
        $slug = $base;
        $i = 1;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function toHumanDate(?Carbon $date): ?string
    {
        return $date?->diffForHumans();
    }
}
