<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerProject;
use Illuminate\Http\Request;

class PartnerMessageController extends Controller
{
    /** Every partner conversation in a split-pane chat view, latest activity first. */
    public function index(Request $request)
    {
        $projects = $this->conversations();

        $requestedId = (int) $request->query('project');
        $activeProject = $requestedId
            ? $projects->firstWhere('id', $requestedId)
            : $projects->first();

        if ($activeProject) {
            $this->markPartnerMessagesRead($activeProject);
        }

        return view('admin.partners.messages_index', compact('projects', 'activeProject'));
    }

    public function show(PartnerProject $project)
    {
        $projects = $this->conversations();
        $activeProject = $projects->firstWhere('id', $project->id) ?? $project->load('partner', 'messages');

        $this->markPartnerMessagesRead($activeProject);

        return view('admin.partners.messages_index', compact('projects', 'activeProject'));
    }

    private function conversations()
    {
        return PartnerProject::with(['partner', 'messages'])
            ->withCount('messages')
            ->withMax('messages', 'created_at')
            ->get()
            ->sortByDesc(fn($p) => $p->messages_max_created_at ?? $p->created_at)
            ->values();
    }

    private function markPartnerMessagesRead(PartnerProject $project): void
    {
        $updated = $project->messages()
            ->where('sender', 'partner')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($updated > 0) {
            $project->load('messages');
        }
    }
}
