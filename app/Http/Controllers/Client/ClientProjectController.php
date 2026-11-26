<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientProjectController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $projects = Project::with(['service', 'payments'])->where('client_id', $clientId)->latest()->paginate(10);
        
        return view('client.projects.index', compact('projects'));
    }

    public function show(Project $project, string $section = 'overview')
    {
        $this->authorizeProject($project);

        $project->load(['service', 'payments.cycle', 'cycles.payments', 'messages']);
        
        return view('client.projects.show', compact('project', 'section'));
    }

    /** One project goes straight to its conversation; several get a list. */
    public function messages()
    {
        $projects = Project::with(['service', 'messages'])->where('client_id', Auth::guard('client')->id())->latest()->get();
        if ($projects->count() === 1) {
            return redirect()->route('client.projects.messages.show', $projects->first());
        }

        return view('client.messages', compact('projects'));
    }

    public function projectMessages(Project $project)
    {
        $this->authorizeProject($project);
        $project->load('service', 'messages');

        // Opening the conversation marks our messages as read
        $project->messages()->where('sender', 'admin')->whereNull('read_at')->update(['read_at' => now()]);

        return view('client.messages', compact('project'));
    }

    public function storeMessage(Request $request, Project $project)
    {
        $this->authorizeProject($project);
        $data = $request->validate(['body' => 'required|string|max:5000']);
        $project->messages()->create(['sender' => 'client', 'body' => $data['body']]);

        return back()->with('success', __('Message sent.'));
    }

    /** A client only ever sees his own projects. */
    private function authorizeProject(Project $project): void
    {
        if ($project->client_id !== Auth::guard('client')->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
