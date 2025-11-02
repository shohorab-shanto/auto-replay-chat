<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;

class DemoChatSeeder extends Seeder
{
    public function run(): void
    {
        $agent = User::where('email', 'agent@example.com')->first();

        // Chat 1: No agent assigned, auto-reply enabled
        $chat1 = Chat::firstOrCreate([
            'guest_email' => 'guest.demo1@example.com',
        ], [
            'guest_name' => 'Demo Guest 1',
            'auto_reply_enabled' => true,
            'is_active' => true,
            'last_activity_at' => now(),
        ]);

        Message::firstOrCreate([
            'chat_id' => $chat1->id,
            'content' => "Hello, I'd like to know your price.",
        ], [
            'sender_type' => 'guest',
            'sender_id' => null,
            'is_auto_reply' => false,
        ]);

        Message::firstOrCreate([
            'chat_id' => $chat1->id,
            'content' => 'Our pricing varies per plan. Would you like details?',
        ], [
            'sender_type' => 'system',
            'sender_id' => null,
            'is_auto_reply' => true,
        ]);

        Message::firstOrCreate([
            'chat_id' => $chat1->id,
            'content' => 'Thanks! Also how do I contact support?',
        ], [
            'sender_type' => 'guest',
            'sender_id' => null,
            'is_auto_reply' => false,
        ]);

        Message::firstOrCreate([
            'chat_id' => $chat1->id,
            'content' => 'You can reach support 24/7. What issue are you facing?',
        ], [
            'sender_type' => 'system',
            'sender_id' => null,
            'is_auto_reply' => true,
        ]);

        // Chat 2: Agent assigned, auto-reply disabled
        if ($agent) {
            $chat2 = Chat::firstOrCreate([
                'guest_email' => 'guest.demo2@example.com',
            ], [
                'guest_name' => 'Demo Guest 2',
                'agent_id' => $agent->id,
                'auto_reply_enabled' => false,
                'is_active' => true,
                'last_activity_at' => now(),
            ]);

            Message::firstOrCreate([
                'chat_id' => $chat2->id,
                'content' => 'Hello, is anyone available?',
            ], [
                'sender_type' => 'guest',
                'sender_id' => null,
                'is_auto_reply' => false,
            ]);

            Message::firstOrCreate([
                'chat_id' => $chat2->id,
                'content' => "Hi, I'm your assigned agent. How can I help?",
            ], [
                'sender_type' => 'agent',
                'sender_id' => $agent->id,
                'is_auto_reply' => false,
            ]);
        }
    }
}