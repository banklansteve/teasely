<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(
        private ChatService $chat,
    ) {
        //
    }

    public function store(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        if (! $this->chat->userCanAccessConversation($request->user(), $conversation)) {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $message = $this->chat->sendMessage($request->user(), $conversation, $data['body']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->chat->formatMessagePayload($message),
            ]);
        }

        return back();
    }

    public function update(Request $request, Message $message): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($message->conversation && ! $this->chat->userCanAccessConversation($user, $message->conversation)) {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $updated = $this->chat->updateMessage($user, $message, $data['body']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->chat->formatMessagePayload($updated),
            ]);
        }

        return back();
    }

    public function destroy(Request $request, Message $message): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($message->conversation && ! $this->chat->userCanAccessConversation($user, $message->conversation)) {
            abort(403);
        }

        $conversationId = (int) $message->conversation_id;
        $messageId = (int) $message->id;

        $this->chat->deleteMessage($user, $message);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'conversation_id' => $conversationId,
                'message_id' => $messageId,
            ]);
        }

        return back();
    }
}
