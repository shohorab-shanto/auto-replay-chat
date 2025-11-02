<?php

namespace App\Console\Commands;

use App\Events\MessageReceived;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SimulateGuestMessage extends Command
{
    protected $signature = 'simulate:guest-message {content : Message content to send} {--name=Sim Guest} {--email=sim@example.com} {--enable-auto-reply=1}';

    protected $description = 'Create a demo chat, send a guest message, dispatch MessageReceived, and report any auto-replies.';

    public function handle(): int
    {
        $content = (string) $this->argument('content');
        $name = (string) $this->option('name');
        $email = (string) $this->option('email');
        $enable = (bool) ((int) $this->option('enable-auto-reply'));

        // Create or fetch a chat
        /** @var Chat $chat */
        $chat = Chat::firstOrCreate(
            ['guest_email' => $email],
            [
                'guest_name' => $name,
                'auto_reply_enabled' => $enable,
                'is_active' => true,
                'last_activity_at' => now(),
            ]
        );

        $this->info("Chat UUID: {$chat->uuid}");
        $this->line('Sending guest message: ' . $content);

        // Create a guest message
        $message = Message::create([
            'chat_id' => $chat->id,
            'sender_type' => 'guest',
            'sender_id' => null,
            'content' => $content,
            'is_auto_reply' => false,
        ]);

        // Dispatch event for auto-reply workflow
        MessageReceived::dispatch($message);
        $this->info('MessageReceived dispatched. Waiting for auto-reply...');

        // Poll for auto-reply messages (processed by queued listener)
        $reply = null;
        for ($i = 0; $i < 10; $i++) {
            $reply = Message::query()
                ->where('chat_id', $chat->id)
                ->where('is_auto_reply', true)
                ->latest('id')
                ->first();
            if ($reply) {
                break;
            }
            sleep(1);
        }

        if ($reply) {
            $this->info('Auto-reply received: ' . $reply->content);
            return self::SUCCESS;
        }

        $this->warn('No auto-reply detected within timeout. Check queue worker and logs.');
        return self::SUCCESS;
    }
}