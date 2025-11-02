<?php

namespace App\Http\Controllers;

use App\Events\MessageReceived;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    public function start(Request $request)
    {
        $chat = Chat::create([
            'guest_name' => $request->input('name'),
            'guest_email' => $request->input('email'),
            'auto_reply_enabled' => true,
            'last_activity_at' => now(),
        ]);

        return redirect()->route('guest.chats.show', $chat->uuid);
    }

    public function show(string $uuid)
    {
        $chat = Chat::where('uuid', $uuid)->firstOrFail();
        $messages = $chat->messages()->orderBy('created_at')->get();
        return view('guest.chats.show', compact('chat', 'messages'));
    }

    public function sendMessage(Request $request, string $uuid)
    {
        // Simple guest rate limiting per chat
        $key = 'guest-msg:' . $uuid . ':' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 20)) {
            return response()->json(['message' => 'Too many messages. Please slow down.'], 429);
        }
        RateLimiter::hit($key, 60); // decay in 60 seconds

        $chat = Chat::where('uuid', $uuid)->firstOrFail();
        $chat->last_activity_at = now();
        $chat->save();

        $message = Message::create([
            'chat_id' => $chat->id,
            'sender_type' => 'guest',
            'sender_id' => null,
            'content' => $request->string('content'),
            'is_auto_reply' => false,
        ]);

        // Dispatch event for auto-reply workflow
        MessageReceived::dispatch($message);

        return response()->json(['status' => 'ok']);
    }
}