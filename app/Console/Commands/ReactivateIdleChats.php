<?php

namespace App\Console\Commands;

use App\Events\AgentUnassigned;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class ReactivateIdleChats extends Command
{
    protected $signature = 'chats:reactivate-idle {--minutes=10}';

    protected $description = 'Reactivate auto-reply for chats whose agents are inactive or chats idle';

    public function handle(): int
    {
        $minutes = (int) $this->option('minutes');
        $threshold = Carbon::now()->subMinutes($minutes);

        $count = 0;

        $chats = Chat::query()
            ->whereNotNull('agent_id')
            ->where(function ($q) use ($threshold) {
                $q->whereNull('last_activity_at')
                  ->orWhere('last_activity_at', '<', $threshold);
            })
            ->get();

        foreach ($chats as $chat) {
            $agent = User::find($chat->agent_id);
            if (!$agent || ($agent->last_active_at && $agent->last_active_at < $threshold)) {
                $chat->agent_id = null;
                $chat->save();
                AgentUnassigned::dispatch($chat);
                $count++;
            }
        }

        $this->info("Reactivated auto-reply for {$count} chats.");
        return self::SUCCESS;
    }
}