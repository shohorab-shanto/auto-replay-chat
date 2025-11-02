<?php

namespace App\Listeners;

use App\Events\AgentUnassigned;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ToggleAutoReplyOn implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(AgentUnassigned $event): void
    {
        $chat = $event->chat;
        $chat->auto_reply_enabled = true;
        $chat->save();
    }
}