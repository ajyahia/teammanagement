<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectMessageController extends Controller
{
    public function index(Request $request)
    {
        return app(AdminMessageController::class)->renderInbox(
            'client',
            (int) $request->query('project'),
            'client'
        );
    }

    public function show(Project $project)
    {
        return app(AdminMessageController::class)->renderInbox('client', $project->id, 'all');
    }

    public function store(Request $request, Project $project)
    {
        $data = $request->validate(['body' => 'required|string|max:5000']);
        $project->messages()->create(['sender' => 'admin', 'body' => $data['body']]);

        return redirect()->route('admin.messages.index', ['type' => 'client', 'id' => $project->id])
            ->with('success', __('Message sent.'));
    }
}
