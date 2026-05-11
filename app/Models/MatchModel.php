<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchModel extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'user_one_id',
        'user_two_id',
        'compatibility_score',
        'status',
        'score_breakdown',
        'matched_at',
        'discovery_stage',
        'discovery_progress',
        'discovery_unlocked_at',
    ];

    protected function casts(): array
    {
        return [
            'compatibility_score' => 'float',
            'score_breakdown' => 'array',
            'matched_at' => 'datetime',
            'discovery_progress' => 'array',
            'discovery_unlocked_at' => 'datetime',
        ];
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    /**
     * Normalized pair (smaller user id always user_one side in DB).
     */
    public static function normalizedPairIds(int $userIdA, int $userIdB): array
    {
        return $userIdA <= $userIdB ? [$userIdA, $userIdB] : [$userIdB, $userIdA];
    }

    /**
     * Whether these users may message per config + match row status.
     */
    public static function allowsMessagingBetween(int $userIdA, int $userIdB): bool
    {
        [$a, $b] = self::normalizedPairIds($userIdA, $userIdB);

        return self::query()
            ->where('user_one_id', $a)
            ->where('user_two_id', $b)
            ->where(function ($q) {
                $q->whereNotNull('discovery_unlocked_at')
                    ->orWhereIn('status', ['matched', 'mutual', 'active']);
            })
            ->exists();
    }

    public function otherUserId(int $viewerId): ?int
    {
        if ($this->user_one_id === $viewerId) {
            return $this->user_two_id;
        }

        if ($this->user_two_id === $viewerId) {
            return $this->user_one_id;
        }

        return null;
    }

    public function isDiscoveryUnlocked(): bool
    {
        return $this->discovery_unlocked_at !== null
            || in_array($this->status, ['matched', 'mutual', 'active'], true);
    }

    public static function findForUsers(int $userIdA, int $userIdB): ?self
    {
        [$a, $b] = self::normalizedPairIds($userIdA, $userIdB);

        return self::query()
            ->where('user_one_id', $a)
            ->where('user_two_id', $b)
            ->first();
    }
}
