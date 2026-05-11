<?php

namespace App\Support;

use App\Enums\InAppNotificationKind;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

class InAppNotificationPresenter
{
    /**
     * Normalize a persisted notification row for the SPA / API consumers.
     *
     * Presenters keyed by {@see InAppNotificationKind} scale as new domains are added.
     *
     * @return array{
     *     id: string,
     *     kind: string,
     *     title: string,
     *     subtitle: ?string,
     *     preview: ?string,
     *     action_url: ?string,
     *     meta: array<string, mixed>,
     *     read_at: mixed,
     *     created_at: mixed,
     *     notification_type: string
     * }
     */
    public static function summarize(DatabaseNotification $n): array
    {
        /** @var array<string, mixed> $data */
        $data = is_array($n->data) ? $n->data : [];

        $kind = InAppNotificationKind::tryFrom((string) ($data['kind'] ?? ''))
            ?? InAppNotificationKind::Unknown;

        $notificationType = class_basename($n->type);

        $meta = is_array($data['meta'] ?? null) ? $data['meta'] : [];

        $defaultAction = isset($data['conversation_id'])
            ? route('messages.show', ['conversation' => (int) $data['conversation_id']])
            : null;

        $actionUrl = isset($data['action_url'])
            ? (string) $data['action_url']
            : ($data['meta']['action_url'] ?? null);
        $actionUrl = is_string($actionUrl) ? $actionUrl : $defaultAction;

        [$title, $subtitle, $preview] = match ($kind) {
            InAppNotificationKind::ChatMessage => [
                __('New message'),
                isset($data['from_name']) ? Str::limit((string) $data['from_name'], 72) : null,
                isset($data['preview']) ? Str::limit(strip_tags((string) $data['preview']), 220) : null,
            ],
            default => [
                __('Notification'),
                Str::limit($notificationType, 42),
                isset($data['preview']) ? Str::limit(strip_tags((string) $data['preview']), 220) : null,
            ],
        };

        return [
            'id' => (string) $n->getKey(),
            'kind' => $kind->value,
            'title' => $title,
            'subtitle' => $subtitle,
            'preview' => $preview,
            'action_url' => $actionUrl,
            'meta' => [
                ...$meta,
                'notification_type' => $notificationType,
            ],
            'read_at' => $n->read_at,
            'created_at' => $n->created_at,
            'notification_type' => $notificationType,
        ];
    }
}
