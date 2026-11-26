<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerProject;

class PartnerMessageController extends Controller
{
    /** Every partner conversation, latest activity first. */
    public function index()
    {
        $projects = PartnerProject::with('partner')
            ->withCount('messages')
            ->withMax('messages', 'created_at')
            ->get()
            ->sortByDesc(fn($p) => $p->messages_max_created_at ?? '')
            ->values();

        return view('admin.partners.messages_index', compact('projects'));
    }

    public function show(PartnerProject $project)
    {
        $project->load('partner', 'messages');

        // Opening the conversation marks the partner's messages as read
        $project->messages()->where('sender', 'partner')->whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.partners.messages', compact('project'));
    }
}
