<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectMessageController extends Controller
{
    /** Every client conversation, latest activity first. */
    public function index()
    {
        $projects = Project::with(['client', 'service', 'messages'])->has('messages')->get()
            ->sortByDesc(fn($p) => $p->messages->last()->created_at)->values();

        return view('admin.projects.messages_index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load('client', 'service', 'messages');

        // Opening the conversation marks the client's messages as read
        $project->messages()->where('sender', 'client')->whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.projects.messages', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        $data = $request->validate(['body' => 'required|string|max:5000']);
        $project->messages()->create(['sender' => 'admin', 'body' => $data['body']]);

        return back()->with('success', __('Message sent.'));
    }
}
