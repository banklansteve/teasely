<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Require mutual match to open a conversation
    |--------------------------------------------------------------------------
    |
    | When true, only users with an existing row in `matches` (allowed statuses)
    | can message each other. Set to false for open DMs (e.g. premium upsell later).
    |
    */
    'requires_match' => env('MESSAGING_REQUIRES_MATCH', true),

    /*
    | Match statuses that allow messaging (extend as your product evolves).
    */
    'allowed_match_statuses' => [
        'suggested',
        'matched',
        'mutual',
        'active',
    ],

    /*
    | Minutes after sending that a user may edit their message.
    */
    'message_edit_minutes' => (int) env('MESSAGING_EDIT_MINUTES', 15),

    /*
    | Messages per page when loading history (newest chunk first on open).
    */
    'messages_per_page' => 50,
];
