<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AutoReplyRule;
use Illuminate\Http\Request;

class AutoReplyRuleController extends Controller
{
    // Route middleware is applied in routes/web.php

    public function index()
    {
        $rules = AutoReplyRule::latest()->paginate(20);
        return view('admin.rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.rules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'keyword' => 'required|string|min:2',
            'reply' => 'required|string|min:3',
            'enabled' => 'boolean',
        ]);
        $data['enabled'] = $data['enabled'] ?? true;
        AutoReplyRule::create($data);
        return redirect()->route('admin.rules.index')->with('status', 'Rule created');
    }

    public function edit(AutoReplyRule $rule)
    {
        return view('admin.rules.edit', compact('rule'));
    }

    public function update(Request $request, AutoReplyRule $rule)
    {
        $data = $request->validate([
            'keyword' => 'required|string|min:2',
            'reply' => 'required|string|min:3',
            'enabled' => 'boolean',
        ]);
        $rule->update($data);
        return redirect()->route('admin.rules.index')->with('status', 'Rule updated');
    }

    public function destroy(AutoReplyRule $rule)
    {
        $rule->delete();
        return back()->with('status', 'Rule deleted');
    }
}