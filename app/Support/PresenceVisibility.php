<?php

namespace App\Support;

use App\Models\User;

final class PresenceVisibility
{
    /**
     * Whether a viewer may see another user's online / last-seen badge.
     *
     * Reciprocity: if the viewer has opted in to showing their own presence,
     * they do not see other people's presence (fair exchange).
     */
    public static function viewerMaySeeSubjectPresence(?User $viewer, User $subject): bool
    {
        if (! (bool) $subject->show_online_status) {
            return false;
        }

        if (! $viewer) {
            return false;
        }

        if ((int) $viewer->id === (int) $subject->id) {
            return true;
        }

        return ! (bool) $viewer->show_online_status;
    }

    /**
     * @return array{is_online: bool, last_active_human: string|null}|null
     */
    public static function payloadForSubject(?User $viewer, User $subject): ?array
    {
        if (! self::viewerMaySeeSubjectPresence($viewer, $subject)) {
            return null;
        }

        $isOnline = $subject->last_active_at !== null
            && $subject->last_active_at->diffInMinutes(now()) <= 10;

        return [
            'is_online' => $isOnline,
            'last_active_human' => $subject->last_active_at_human,
        ];
    }
}
