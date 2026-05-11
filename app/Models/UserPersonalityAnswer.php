<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPersonalityAnswer extends Model
{
    protected $fillable = [
        'user_id',
        'key',
        'value',
        'tier',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
