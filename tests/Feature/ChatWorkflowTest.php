<?php

namespace Tests\Feature;

use App\Events\MessageReceived;
use App\Models\AutoReplyRule;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use App\Services\GeminiAiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ChatWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_auto_reply_triggers_when_no_agent_assigned(): void
    {
        // Fake AI to return a known reply
        $this->app->bind(GeminiAiService::class, function () {
            return new class extends GeminiAiService {
                public function generateReply(string $prompt): ?string { return 'AI reply: ' . $prompt; }
            };
        });

        $chat = Chat::create(['guest_name' => 'G', 'auto_reply_enabled' => true]);
        $msg = Message::create([
            'chat_id' => $chat->id,
            'sender_type' => 'guest',
            'content' => 'hello',
        ]);

        MessageReceived::dispatch($msg);

        $this->assertDatabaseHas('messages', [
            'chat_id' => $chat->id,
            'is_auto_reply' => true,
        ]);
    }

    public function test_no_auto_reply_when_agent_assigned(): void
    {
        $agent = User::create([
            'name' => 'A',
            'email' => 'a@example.com',
            'password' => 'x',
            'role' => 'agent',
        ]);
        $chat = Chat::create(['guest_name' => 'G', 'agent_id' => $agent->id, 'auto_reply_enabled' => true]);
        $msg = Message::create([
            'chat_id' => $chat->id,
            'sender_type' => 'guest',
            'content' => 'hello',
        ]);

        MessageReceived::dispatch($msg);

        $this->assertDatabaseMissing('messages', [
            'chat_id' => $chat->id,
            'is_auto_reply' => true,
        ]);
    }

    public function test_keyword_rule_takes_priority(): void
    {
        $this->app->bind(GeminiAiService::class, function () {
            return new class extends GeminiAiService {
                public function generateReply(string $prompt): ?string { return 'AI: ' . $prompt; }
            };
        });

        AutoReplyRule::create(['keyword' => 'price', 'reply' => 'Pricing info', 'enabled' => true]);
        $chat = Chat::create(['guest_name' => 'G', 'auto_reply_enabled' => true]);
        $msg = Message::create([
            'chat_id' => $chat->id,
            'sender_type' => 'guest',
            'content' => 'price',
        ]);

        MessageReceived::dispatch($msg);

        $this->assertDatabaseHas('messages', [
            'chat_id' => $chat->id,
            'is_auto_reply' => true,
            'content' => 'Pricing info',
        ]);
    }
}