<?php

namespace App\Listeners;

use App\Events\MessageReceived;
use App\Models\AutoReplyRule;
use App\Models\Message;
use App\Services\GeminiAiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class HandleAutoReply implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(private GeminiAiService $ai)
    {
    }

    public function handle(MessageReceived $event): void
    {
        $message = $event->message;
        $chat = $message->chat;

        // Only auto-reply to guest messages if no agent is assigned and auto-reply enabled
        if ($message->sender_type !== 'guest') {
            \Log::info('AutoReply skipped: not a guest message', ['message_id' => $message->id]);
            return;
        }
        if ($chat->agent_id || !$chat->auto_reply_enabled) {
            \Log::info('AutoReply skipped: agent assigned or auto-reply disabled', [
                'message_id' => $message->id,
                'agent_id' => $chat->agent_id,
                'auto_reply_enabled' => $chat->auto_reply_enabled,
            ]);
            return;
        }
        $guestText = trim((string) $message->content);
        \Log::info('AutoReply processing message', ['message_id' => $message->id, 'text' => $guestText]);

        // Try keyword rules first
        $rule = AutoReplyRule::query()
            ->where('enabled', true)
            ->whereRaw('LOWER(keyword) = LOWER(?)', [$guestText])
            ->first();

        $replyText = $rule?->reply;
        if ($rule) {
            \Log::info('AutoReply matched keyword rule', ['keyword' => $rule->keyword]);
        }

        if (!$replyText) {
            // Fallback to AI generation
            $replyText = $this->ai->generateReply($guestText);
            \Log::info('AutoReply used AI fallback', ['has_reply' => (bool) $replyText]);
        }

        if ($replyText) {
            Message::create([
                'chat_id' => $chat->id,
                'sender_type' => 'system',
                'sender_id' => null,
                'content' => $replyText,
                'is_auto_reply' => true,
            ]);

            $chat->last_activity_at = now();
            $chat->save();
            \Log::info('AutoReply created system message', ['chat_id' => $chat->id]);
        } else {
            \Log::warning('AutoReply failed to produce a reply', ['message_id' => $message->id]);
        }
    }
}