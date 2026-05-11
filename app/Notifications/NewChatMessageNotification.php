<?php

namespace App\Notifications;

use App\Enums\InAppNotificationKind;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewChatMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public User $from,
        public Conversation $conversation,
        public Message $message,
    ) {
        //
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $actionUrl = route('messages.show', ['conversation' => $this->conversation->id]);

        return [
            'kind' => InAppNotificationKind::ChatMessage->value,
            'meta' => [
                'conversation_id' => $this->conversation->id,
                'message_id' => $this->message->id,
                'from_user_id' => $this->from->id,
                'from_slug' => $this->from->slug,
            ],
            'action_url' => $actionUrl,
            'conversation_id' => $this->conversation->id,
            'message_id' => $this->message->id,
            'from_user_id' => $this->from->id,
            'from_name' => $this->from->full_name,
            'preview' => Str::limit(strip_tags($this->message->body), 160),
            'slug' => $this->from->slug,
        ];
    }
}
