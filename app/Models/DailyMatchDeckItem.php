<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyMatchDeckItem extends Model
{
    protected $fillable = [
        'user_id',
        'deck_date',
        'match_id',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'deck_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(MatchModel::class, 'match_id');
    }
}
