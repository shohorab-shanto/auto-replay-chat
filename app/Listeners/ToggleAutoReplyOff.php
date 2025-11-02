<?php

namespace App\Listeners;

use App\Events\AgentAssigned;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ToggleAutoReplyOff implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AgentAssigned $event): void
    {
        $chat = $event->chat;
        $chat->auto_reply_enabled = false;
        $chat->save();
    }
}