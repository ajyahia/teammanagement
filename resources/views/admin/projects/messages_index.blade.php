@extends('layouts.app')

@section('title', __('Client Messages'))
@section('page_header', __('Client Messages'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .chat-shell {
        display: grid;
        grid-template-columns: 340px 1fr;
        height: calc(100vh - 155px);
        min-height: 540px;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-radius: var(--radius-lg, 14px);
        overflow: hidden;
    }

    /* Conversations Sidebar */
    .chat-sidebar {
        display: flex;
        flex-direction: column;
        border-inline-end: 1px solid var(--border-color, #2b2b40);
        background: rgba(255, 255, 255, 0.015);
        min-height: 0;
    }
    .chat-sidebar-header {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .chat-channel-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
        font-weight: 700;
        color: #10b981;
    }
    .chat-search-wrap {
        position: relative;
    }
    .chat-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 1rem;
        pointer-events: none;
    }
    .chat-search-input {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 12px;
        padding-inline-start: 36px;
        border-radius: 10px;
        border: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-hover, rgba(255,255,255,0.04));
        color: var(--text-primary);
        font-size: 0.88rem;
        outline: none;
        transition: border-color 0.2s;
    }
    .chat-search-input:focus {
        border-color: #10b981;
    }

    .chat-list {
        flex: 1;
        overflow-y: auto;
        padding: 8px;
    }
    .chat-list-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 10px;
        text-decoration: none;
        color: inherit;
        margin-bottom: 4px;
        border: 1px solid transparent;
        transition: background 0.15s, border-color 0.15s;
    }
    .chat-list-item:hover {
        background: var(--bg-hover, rgba(255,255,255,0.04));
    }
    .chat-list-item.active {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(16, 185, 129, 0.35);
    }
    .chat-avatar-client {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.16);
        color: #10b981;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .role-pill-client {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 700;
        background: rgba(16, 185, 129, 0.14);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.32);
        flex-shrink: 0;
    }
    .chat-item-body {
        flex: 1;
        min-width: 0;
    }
    .chat-item-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
        margin-bottom: 2px;
    }
    .chat-item-name-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }
    .chat-item-name {
        font-weight: 700;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .chat-item-time {
        font-size: 0.72rem;
        color: var(--text-secondary);
        flex-shrink: 0;
    }
    .chat-item-project {
        font-size: 0.78rem;
        color: #34d399;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 3px;
    }
    .chat-item-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }
    .chat-item-preview {
        font-size: 0.8rem;
        color: var(--text-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Main Chat Area */
    .chat-main {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
        background: rgba(0, 0, 0, 0.08);
    }
    .chat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
        flex-wrap: wrap;
    }
    .chat-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .chat-header-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .chat-header-sub {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-top: 2px;
    }
    .chat-mobile-back {
        display: none;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .chat-date-divider {
        align-self: center;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 999px;
        margin: 8px 0;
    }
    .chat-row {
        display: flex;
        flex-direction: column;
        max-width: 74%;
    }
    .chat-row.mine {
        align-self: flex-end;
        align-items: flex-end;
    }
    .chat-row.theirs {
        align-self: flex-start;
        align-items: flex-start;
    }
    .chat-bubble {
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 0.92rem;
        line-height: 1.55;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .chat-row.mine .chat-bubble {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.22), rgba(16, 185, 129, 0.13));
        border: 1px solid rgba(16, 185, 129, 0.34);
        border-end-end-radius: 4px;
        color: var(--text-primary);
    }
    .chat-row.theirs .chat-bubble {
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-end-start-radius: 4px;
        color: var(--text-primary);
    }
    .chat-meta {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 4px;
        padding: 0 4px;
    }
    .chat-meta .read-icon {
        color: #10b981;
        font-size: 0.88rem;
    }

    /* Composer */
    .chat-composer {
        padding: 14px 18px;
        border-top: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
    }
    .chat-composer-form {
        display: flex;
        align-items: flex-end;
        gap: 10px;
    }
    .chat-textarea {
        flex: 1;
        resize: none;
        min-height: 44px;
        max-height: 140px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-hover, rgba(255,255,255,0.04));
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.92rem;
        line-height: 1.45;
        outline: none;
        transition: border-color 0.2s;
    }
    .chat-textarea:focus {
        border-color: #10b981;
    }
    .chat-send-btn {
        height: 44px;
        padding: 0 18px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        background: #10b981;
        border-color: #10b981;
    }
    .chat-hint {
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 6px;
    }

    .chat-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        padding: 32px;
        text-align: center;
    }
    .chat-empty i {
        font-size: 3.2rem;
        opacity: 0.45;
        margin-bottom: 10px;
    }

    @media (max-width: 820px) {
        .chat-shell {
            grid-template-columns: 1fr;
            height: calc(100vh - 140px);
        }
        .chat-shell.has-active .chat-sidebar {
            display: none;
        }
        .chat-shell:not(.has-active) .chat-main {
            display: none;
        }
        .chat-mobile-back {
            display: inline-flex;
        }
        .chat-row {
            max-width: 88%;
        }
    }
</style>
@endsection

@section('content')
    <div id="chatShell" class="chat-shell {{ $activeProject ? 'has-active' : '' }}">
        {{-- Conversations Sidebar --}}
        <aside class="chat-sidebar">
            <div class="chat-sidebar-header">
                <div class="chat-channel-banner">
                    <span><i class="ri-user-star-line"></i> {{ __('Client Messages') }}</span>
                    <a href="{{ route('admin.partner-messages.index') }}" style="font-size: 0.74rem; color: #a78bfa; text-decoration: none;">
                        <i class="ri-team-line"></i> {{ __('Partner Messages') }}
                    </a>
                </div>
                <div class="chat-search-wrap">
                    <i class="ri-search-line"></i>
                    <input type="text" id="chatSearchInput" class="chat-search-input" placeholder="{{ __('Search conversations...') }}">
                </div>
            </div>

            <div class="chat-list" id="chatList">
                @forelse($projects as $p)
                    @php
                        $last = $p->messages->last();
                        $unread = $p->messages->where('sender', 'client')->whereNull('read_at')->count();
                        $isActive = $activeProject && $activeProject->id === $p->id;
                        $clientName = $p->client->name ?? __('Client');
                        $serviceName = $p->service->name ?? (__('Project') . ' #' . $p->id);
                    @endphp
                    <a href="{{ route('admin.projects.messages.index', ['project' => $p->id]) }}"
                       class="chat-list-item {{ $isActive ? 'active' : '' }}"
                       data-search="{{ mb_strtolower($clientName . ' ' . $serviceName) }}">
                        <div class="chat-avatar-client">
                            {{ mb_strtoupper(mb_substr($clientName, 0, 1)) }}
                        </div>
                        <div class="chat-item-body">
                            <div class="chat-item-top">
                                <div class="chat-item-name-wrap">
                                    <span class="chat-item-name">{{ $clientName }}</span>
                                    <span class="role-pill-client">{{ __('Client') }}</span>
                                </div>
                                @if($last)
                                    <span class="chat-item-time">
                                        {{ $last->created_at->isToday() ? $last->created_at->format('H:i') : $last->created_at->format('m/d') }}
                                    </span>
                                @endif
                            </div>
                            <div class="chat-item-project">{{ $serviceName }}</div>
                            <div class="chat-item-bottom">
                                <span class="chat-item-preview">
                                    @if($last)
                                        @if($last->sender === 'admin'){{ __('You') }}: @endif{{ \Illuminate\Support\Str::limit($last->body, 42) }}
                                    @else
                                        {{ __('No messages yet.') }}
                                    @endif
                                </span>
                                @if($unread > 0)
                                    <span class="unread-dot">{{ $unread }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="chat-empty">
                        <i class="ri-chat-off-line"></i>
                        <p style="margin: 0;">{{ __('No projects yet.') }}</p>
                    </div>
                @endforelse
            </div>
        </aside>

        {{-- Active Conversation Pane --}}
        <section class="chat-main">
            @if($activeProject)
                @php
                    $activeClientName = $activeProject->client->name ?? __('Client');
                    $activeServiceName = $activeProject->service->name ?? (__('Project') . ' #' . $activeProject->id);
                @endphp
                <div class="chat-header">
                    <div class="chat-header-info">
                        <button type="button" class="btn btn-secondary btn-icon chat-mobile-back" onclick="document.getElementById('chatShell').classList.remove('has-active')" title="{{ __('Client Messages') }}">
                            <i class="ri-arrow-right-line"></i>
                        </button>
                        <div class="chat-avatar-client">
                            {{ mb_strtoupper(mb_substr($activeClientName, 0, 1)) }}
                        </div>
                        <div style="min-width: 0;">
                            <h4 class="chat-header-title">
                                <span>{{ $activeClientName }}</span>
                                <span class="role-pill-client" style="font-size: 0.74rem; padding: 2px 9px;">
                                    <i class="ri-user-star-line"></i> {{ __('Client') }}
                                </span>
                            </h4>
                            <div class="chat-header-sub">{{ $activeServiceName }}</div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @if($activeProject->client)
                            <a href="{{ route('admin.clients.show', $activeProject->client_id) }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 7px 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                                <i class="ri-user-line"></i>
                                <span>{{ __('Client Profile') }}</span>
                            </a>
                        @endif
                        <a href="{{ route('admin.projects.edit', $activeProject) }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 7px 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                            <i class="ri-briefcase-4-line"></i>
                            <span>{{ __('View Project') }}</span>
                        </a>
                    </div>
                </div>

                <div class="chat-messages" id="chatMessages">
                    @php $lastDate = null; @endphp
                    @forelse($activeProject->messages as $m)
                        @php
                            $msgDate = $m->created_at->toDateString();
                            $mine = $m->sender === 'admin';
                        @endphp
                        @if($msgDate !== $lastDate)
                            @php $lastDate = $msgDate; @endphp
                            <div class="chat-date-divider">
                                @if($m->created_at->isToday())
                                    {{ __('Today') }}
                                @elseif($m->created_at->isYesterday())
                                    {{ __('Yesterday') }}
                                @else
                                    {{ $m->created_at->format('Y-m-d') }}
                                @endif
                            </div>
                        @endif

                        <div class="chat-row {{ $mine ? 'mine' : 'theirs' }}">
                            <div class="chat-bubble">{{ $m->body }}</div>
                            <div class="chat-meta">
                                <span>{{ $mine ? __('Four Team') : $activeClientName . ' (' . __('Client') . ')' }}</span>
                                <span>·</span>
                                <span>{{ $m->created_at->format('H:i') }}</span>
                                @if($mine)
                                    <i class="{{ $m->read_at ? 'ri-check-double-line read-icon' : 'ri-check-line' }}"></i>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="chat-empty">
                            <i class="ri-chat-3-line"></i>
                            <p style="margin: 0;">{{ __('No messages yet.') }}</p>
                        </div>
                    @endforelse
                </div>

                <div class="chat-composer">
                    <form id="chatComposerForm" method="POST" action="{{ route('admin.projects.messages.store', $activeProject) }}" class="chat-composer-form">
                        @csrf
                        <textarea id="chatTextarea" name="body" class="chat-textarea" rows="1" required placeholder="{{ __('Write a message...') }}">{{ old('body') }}</textarea>
                        <button type="submit" class="btn btn-primary chat-send-btn">
                            <i class="ri-send-plane-2-fill"></i>
                            <span>{{ __('Send') }}</span>
                        </button>
                    </form>
                    @error('body')
                        <div style="color: var(--red); font-size: 0.82rem; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                    <div class="chat-hint">{{ __('Press Enter to send, Shift+Enter for new line') }}</div>
                </div>
            @else
                <div class="chat-empty">
                    <i class="ri-chat-3-line"></i>
                    <p style="margin: 0;">{{ __('Select a conversation to start chatting') }}</p>
                </div>
            @endif
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const msgBox = document.getElementById('chatMessages');
            if (msgBox) {
                msgBox.scrollTop = msgBox.scrollHeight;
            }

            const searchInput = document.getElementById('chatSearchInput');
            const items = document.querySelectorAll('#chatList .chat-list-item');
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const q = this.value.trim().toLowerCase();
                    items.forEach(function (el) {
                        const hay = el.getAttribute('data-search') || '';
                        el.style.display = hay.includes(q) ? '' : 'none';
                    });
                });
            }

            const textarea = document.getElementById('chatTextarea');
            const form = document.getElementById('chatComposerForm');
            if (textarea && form) {
                textarea.addEventListener('input', function () {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 140) + 'px';
                });
                textarea.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        if (this.value.trim() !== '') {
                            form.submit();
                        }
                    }
                });
            }
        });
    </script>
@endsection
