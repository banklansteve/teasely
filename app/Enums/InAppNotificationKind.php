<?php

namespace App\Enums;

enum InAppNotificationKind: string
{
    case ChatMessage = 'chat.message';

    /** Generic fallback while types are migrated. */
    case Unknown = 'unknown';
}
