<?php

use App\Models\Conversation;
use App\Models\Interest;
use App\Models\MatchModel;
use App\Models\Message;
use App\Models\User;
use App\Models\UserReport;

/**
 * Register admin CRUD resources — add a new key whenever you introduce a model you want managed.
 * The generic admin UI reads this file; you do not duplicate list pages per model.
 */
return [
    'resources' => [
        'users' => [
            'model' => User::class,
            'title' => 'Users',
            'list_columns' => ['id', 'email', 'username', 'status', 'role_id', 'created_at'],
            'search_columns' => ['email', 'username', 'first_name', 'last_name'],
            'editable' => ['status', 'role_id', 'first_name', 'last_name', 'username', 'bio'],
        ],
        'conversations' => [
            'model' => Conversation::class,
            'title' => 'Conversations',
            'list_columns' => ['id', 'match_id', 'subject', 'last_message_at', 'created_at'],
            'search_columns' => ['subject'],
            'editable' => ['subject'],
        ],
        'messages' => [
            'model' => Message::class,
            'title' => 'Messages',
            'list_columns' => ['id', 'conversation_id', 'sender_id', 'body', 'created_at'],
            'search_columns' => ['body'],
            'editable' => ['body'],
        ],
        'matches' => [
            'model' => MatchModel::class,
            'title' => 'Matches',
            'list_columns' => ['id', 'user_one_id', 'user_two_id', 'status', 'compatibility_score', 'created_at'],
            'search_columns' => ['status'],
            'editable' => ['status', 'compatibility_score'],
        ],
        'reports' => [
            'model' => UserReport::class,
            'title' => 'Reports',
            'list_columns' => ['id', 'reporter_id', 'reported_user_id', 'reason', 'status', 'created_at'],
            'search_columns' => ['reason', 'status'],
            'editable' => ['status'],
        ],
        'interests' => [
            'model' => Interest::class,
            'title' => 'Interests',
            'list_columns' => ['id', 'name', 'slug', 'category', 'is_active', 'created_at'],
            'search_columns' => ['name', 'slug', 'category'],
            'editable' => ['name', 'slug', 'category', 'is_active'],
        ],
    ],
];
