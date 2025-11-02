<?php

namespace App\Http\Controllers\Admin;

use App\Events\AgentAssigned;
use App\Events\AgentUnassigned;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatAdminController extends Controller
{
    // Route middleware is applied in routes/web.php

    public function index()
    {
        $chats = Chat::with('agent')->latest()->paginate(20);
        $agents = User::agents()->get();
        return view('admin.chats.index', compact('chats', 'agents'));
    }

    public function show(Chat $chat)
    {
        $messages = $chat->messages()->latest()->get();
        return view('admin.chats.show', compact('chat', 'messages'));
    }

    public function assign(Request $request, Chat $chat)
    {
        $request->validate(['agent_id' => 'required|exists:users,id']);
        $chat->agent_id = $request->integer('agent_id');
        $chat->save();
        AgentAssigned::dispatch($chat);
        return back()->with('status', 'Agent assigned');
    }

    public function unassign(Chat $chat)
    {
        $chat->agent_id = null;
        $chat->save();
        AgentUnassigned::dispatch($chat);
        return back()->with('status', 'Agent unassigned');
    }

    public function toggleAutoReply(Chat $chat)
    {
        $chat->auto_reply_enabled = !$chat->auto_reply_enabled;
        $chat->save();
        return back()->with('status', 'Auto-reply toggled');
    }
}