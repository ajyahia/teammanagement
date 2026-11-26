@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', __('Messages'))

@section('sidebar_menu')
    @include('layouts.sidebar_client')
@endsection

@section('content')
    @isset($project)
        <p><a href="{{ route('client.projects.show', $project) }}" style="color: var(--text-secondary);"><i class="ri-arrow-go-back-line"></i> {{ $project->service->name }}</a></p>
        @include('client.projects._tabs', ['section' => 'messages'])
        @include('partners._messages', ['action' => route('client.projects.messages.store', $project), 'me' => 'client', 'partyName' => auth('client')->user()->name])
    @else
        <div class="card">
            @forelse($projects as $p)
                @php $last = $p->messages->last(); $from = 'admin'; $unread = $p->messages->where('sender', $from)->whereNull('read_at')->count(); @endphp
                <a href="{{ route('client.projects.messages.show', $p) }}" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 14px 4px; border-bottom: 1px solid var(--border-color); color: inherit; text-decoration: none;">
                    <div style="min-width: 0;">
                        <strong>{{ $p->service->name }}</strong>
                        <div style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $last ? \Illuminate\Support\Str::limit($last->body, 80) : __('No messages yet.') }}</div>
                    </div>
                    <div style="text-align: end; flex-shrink: 0; font-size: 0.8rem; color: var(--text-secondary);">@if($unread)<span class="unread-dot">{{ $unread }}</span> @endif<i class="ri-chat-3-line"></i> {{ $p->messages->count() }}</div>
                </a>
            @empty
                <p style="margin: 0; color: var(--text-secondary);">{{ __('No projects yet.') }}</p>
            @endforelse
        </div>
    @endisset
@endsection
