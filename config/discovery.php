<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Daily curated deck size
    |--------------------------------------------------------------------------
    |
    | High-signal batch shown per member per calendar day (reduces swipe fatigue).
    |
    */
    'daily_min' => (int) env('DISCOVERY_DAILY_MIN', 5),

    'daily_max' => (int) env('DISCOVERY_DAILY_MAX', 12),

    /*
    |--------------------------------------------------------------------------
    | Shared prompts (first warmup step — both answer the same line)
    |--------------------------------------------------------------------------
    */
    'shared_prompts' => [
        'What is a perfect Sunday look like for you?',
        'What is something small that instantly lifts your mood?',
        'How do you like to be checked on when you are having a hard week?',
        'What does “quality time” mean to you in practice?',
    ],

    /*
    |--------------------------------------------------------------------------
    | Mini compatibility quiz (same questions for both — compared for fun)
    |--------------------------------------------------------------------------
    */
    'quiz' => [
        [
            'id' => 'pace',
            'question' => 'When getting to know someone new, you prefer…',
            'options' => [
                'A' => 'Slow, steady, lots of small moments',
                'B' => 'Bold plans and big memories fast',
                'C' => 'A mix — momentum with breathing room',
            ],
        ],
        [
            'id' => 'repair',
            'question' => 'After a misunderstanding, you usually…',
            'options' => [
                'A' => 'Need a little space, then circle back calmly',
                'B' => 'Talk it through right away',
                'C' => 'Write thoughts out, then share them clearly',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Personality cards (warm-up vote step)
    |--------------------------------------------------------------------------
    */
    'personality_cards' => [
        ['id' => 'warm_direct', 'label' => 'Warm & direct'],
        ['id' => 'playful', 'label' => 'Playful & light-hearted'],
        ['id' => 'thoughtful_planner', 'label' => 'Thoughtful planner'],
        ['id' => 'spontaneous', 'label' => 'Spontaneous adventurer'],
        ['id' => 'deep_listener', 'label' => 'Deep listener'],
        ['id' => 'ambitious', 'label' => 'Ambitious & driven'],
    ],
];
