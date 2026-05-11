<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'min_age',
        'max_age',
        'max_distance_km',
        'preferred_genders',
        'relationship_goals',
        'show_me_globally',
    ];

    protected function casts(): array
    {
        return [
            'preferred_genders' => 'array',
            'relationship_goals' => 'array',
            'show_me_globally' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
