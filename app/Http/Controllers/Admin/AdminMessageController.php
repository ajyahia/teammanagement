<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerProject;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index(Request $request)
    {
        return $this->renderInbox(
            $request->query('type'),
            (int) $request->query('id'),
            $request->query('filter', 'all')
        );
    }

    public function renderInbox(?string $activeType = null, int $activeId = 0, string $filter = 'all')
    {
        $filter = in_array($filter, ['all', 'client', 'partner'], true) ? $filter : 'all';

        $clientConversations = Project::with(['client', 'service', 'messages'])
            ->withMax('messages', 'created_at')
            ->get()
            ->map(function (Project $p) {
                $last = $p->messages->last();
                return [
                    'key' => 'client-' . $p->id,
                    'type' => 'client',
                    'id' => $p->id,
                    'model' => $p,
                    'party_name' => $p->client?->name ?? __('Client'),
                    'subtitle' => $p->service?->name ?? (__('Project') . ' #' . $p->id),
                    'messages' => $p->messages,
                    'last_message' => $last,
                    'unread' => $p->messages->where('sender', 'client')->whereNull('read_at')->count(),
                    'sort_at' => $p->messages_max_created_at ?? $p->created_at?->toDateTimeString() ?? '',
                    'store_url' => route('admin.projects.messages.store', $p),
                    'profile_url' => $p->client_id ? route('admin.clients.show', $p->client_id) : null,
                    'profile_label' => __('Client Profile'),
                    'project_url' => route('admin.projects.edit', $p),
                ];
            });

        $partnerConversations = PartnerProject::with(['partner', 'messages'])
            ->withMax('messages', 'created_at')
            ->get()
            ->map(function (PartnerProject $p) {
                $last = $p->messages->last();
                return [
                    'key' => 'partner-' . $p->id,
                    'type' => 'partner',
                    'id' => $p->id,
                    'model' => $p,
                    'party_name' => $p->partner?->name ?? __('Partner'),
                    'subtitle' => $p->name,
                    'messages' => $p->messages,
                    'last_message' => $last,
                    'unread' => $p->messages->where('sender', 'partner')->whereNull('read_at')->count(),
                    'sort_at' => $p->messages_max_created_at ?? $p->created_at?->toDateTimeString() ?? '',
                    'store_url' => route('admin.partner-projects.messages.store', $p),
                    'profile_url' => $p->partner_id ? route('admin.partners.show', $p->partner_id) : null,
                    'profile_label' => __('Partner'),
                    'project_url' => route('admin.partner-projects.show', $p),
                ];
            });

        $conversations = $clientConversations
            ->concat($partnerConversations)
            ->sortByDesc('sort_at')
            ->values();

        $counts = [
            'all' => $conversations->count(),
            'client' => $clientConversations->count(),
            'partner' => $partnerConversations->count(),
            'client_unread' => $clientConversations->sum('unread'),
            'partner_unread' => $partnerConversations->sum('unread'),
        ];

        $visible = $filter === 'all'
            ? $conversations
            : $conversations->where('type', $filter)->values();

        $active = null;
        if ($activeType && $activeId > 0) {
            $active = $conversations->first(fn($c) => $c['type'] === $activeType && $c['id'] === $activeId);
        }
        if (!$active) {
            $active = $visible->first() ?? $conversations->first();
        }

        if ($active) {
            $senderToMark = $active['type']; // 'client' or 'partner'
            $updated = $active['model']->messages()
                ->where('sender', $senderToMark)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            if ($updated > 0) {
                $active['model']->load('messages');
                $active['messages'] = $active['model']->messages;
                $active['unread'] = 0;

                // Reflect zeroed unread count in sidebar list & header counters
                $conversations = $conversations->map(function ($c) use ($active) {
                    if ($c['key'] === $active['key']) {
                        $c['unread'] = 0;
                        $c['messages'] = $active['messages'];
                    }
                    return $c;
                });
                $counts['client_unread'] = $conversations->where('type', 'client')->sum('unread');
                $counts['partner_unread'] = $conversations->where('type', 'partner')->sum('unread');
            }
        }

        return view('admin.messages.index', compact('conversations', 'active', 'filter', 'counts'));
    }
}
