@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', __('Messages'))

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('styles')
<style>
    .pchat-shell {
        display: grid;
        grid-template-columns: 310px 1fr;
        height: calc(100vh - 155px);
        min-height: 520px;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-radius: var(--radius-lg, 14px);
        overflow: hidden;
    }
    .pchat-sidebar {
        display: flex;
        flex-direction: column;
        border-inline-end: 1px solid var(--border-color, #2b2b40);
        background: rgba(255, 255, 255, 0.015);
        min-height: 0;
    }
    .pchat-sidebar-header {
        padding: 16px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        font-weight: 700;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .pchat-list {
        flex: 1;
        overflow-y: auto;
        padding: 8px;
    }
    .pchat-item {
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
    .pchat-item:hover { background: var(--bg-hover, rgba(255,255,255,0.04)); }
    .pchat-item.active {
        background: rgba(0, 158, 253, 0.12);
        border-color: rgba(0, 158, 253, 0.3);
    }
    .pchat-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(0, 158, 253, 0.15);
        color: var(--color-primary, #009efd);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }
    .pchat-main {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
        background: rgba(0, 0, 0, 0.08);
    }
    .pchat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
    }
    .pchat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .pchat-date {
        align-self: center;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 999px;
        margin: 8px 0;
    }
    .pchat-row { display: flex; flex-direction: column; max-width: 74%; }
    .pchat-row.mine { align-self: flex-end; align-items: flex-end; }
    .pchat-row.theirs { align-self: flex-start; align-items: flex-start; }
    .pchat-bubble {
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 0.92rem;
        line-height: 1.55;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .pchat-row.mine .pchat-bubble {
        background: linear-gradient(135deg, rgba(0, 158, 253, 0.22), rgba(0, 158, 253, 0.14));
        border: 1px solid rgba(0, 158, 253, 0.32);
        border-end-end-radius: 4px;
    }
    .pchat-row.theirs .pchat-bubble {
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-end-start-radius: 4px;
    }
    .pchat-meta {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 4px;
        padding: 0 4px;
    }
    .pchat-composer {
        padding: 14px 18px;
        border-top: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
    }
    .pchat-textarea {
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
        outline: none;
    }
    .pchat-textarea:focus { border-color: var(--color-primary, #009efd); }
    .pchat-mobile-back { display: none; }
    @media (max-width: 820px) {
        .pchat-shell { grid-template-columns: 1fr; }
        .pchat-shell.has-active .pchat-sidebar { display: none; }
        .pchat-shell:not(.has-active) .pchat-main { display: none; }
        .pchat-mobile-back { display: inline-flex; }
        .pchat-row { max-width: 88%; }
    }
</style>
@endsection

@section('content')
    <div id="pchatShell" class="pchat-shell {{ $activeProject ? 'has-active' : '' }}">
        <aside class="pchat-sidebar">
            <div class="pchat-sidebar-header">
                <i class="ri-chat-3-line" style="color: var(--color-primary);"></i>
                <span>{{ __('My Projects') }}</span>
            </div>
            <div class="pchat-list">
                @forelse($projects as $p)
                    @php
                        $last = $p->messages->last();
                        $unread = $p->messages->where('sender', 'admin')->whereNull('read_at')->count();
                        $isActive = $activeProject && $activeProject->id === $p->id;
                    @endphp
                    <a href="{{ route('partner.messages.index', ['project' => $p->id]) }}" class="pchat-item {{ $isActive ? 'active' : '' }}">
                        <div class="pchat-avatar">{{ mb_strtoupper(mb_substr($p->name, 0, 1)) }}</div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                                <strong style="font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $p->name }}</strong>
                                @if($last)
                                    <span style="font-size: 0.72rem; color: var(--text-secondary);">{{ $last->created_at->isToday() ? $last->created_at->format('H:i') : $last->created_at->format('m/d') }}</span>
                                @endif
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px; margin-top: 3px;">
                                <span style="font-size: 0.8rem; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    @if($last)
                                        @if($last->sender === 'partner'){{ __('You') }}: @endif{{ \Illuminate\Support\Str::limit($last->body, 40) }}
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
                    <div style="padding: 32px; text-align: center; color: var(--text-secondary);">{{ __('No projects yet.') }}</div>
                @endforelse
            </div>
        </aside>

        <section class="pchat-main">
            @if($activeProject)
                <div class="pchat-header">
                    <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                        <button type="button" class="btn btn-secondary btn-icon pchat-mobile-back" onclick="document.getElementById('pchatShell').classList.remove('has-active')">
                            <i class="ri-arrow-right-line"></i>
                        </button>
                        <div class="pchat-avatar">F</div>
                        <div style="min-width: 0;">
                            <h4 style="margin: 0; font-size: 1rem;">{{ __('Four Team') }}</h4>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);">{{ $activeProject->name }}</div>
                        </div>
                    </div>
                    <a href="{{ route('partner.projects.show', $activeProject) }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 8px 12px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="ri-briefcase-4-line"></i> {{ __('View Project') }}
                    </a>
                </div>

                <div class="pchat-messages" id="pchatMessages">
                    @php $lastDate = null; @endphp
                    @forelse($activeProject->messages as $m)
                        @php $msgDate = $m->created_at->toDateString(); $mine = $m->sender === 'partner'; @endphp
                        @if($msgDate !== $lastDate)
                            @php $lastDate = $msgDate; @endphp
                            <div class="pchat-date">
                                @if($m->created_at->isToday()) {{ __('Today') }}
                                @elseif($m->created_at->isYesterday()) {{ __('Yesterday') }}
                                @else {{ $m->created_at->format('Y-m-d') }} @endif
                            </div>
                        @endif
                        <div class="pchat-row {{ $mine ? 'mine' : 'theirs' }}">
                            <div class="pchat-bubble">{{ $m->body }}</div>
                            <div class="pchat-meta">
                                <span>{{ $mine ? __('You') : __('Four Team') }}</span>
                                <span>·</span>
                                <span>{{ $m->created_at->format('H:i') }}</span>
                                @if($mine)
                                    <i class="{{ $m->read_at ? 'ri-check-double-line' : 'ri-check-line' }}" style="{{ $m->read_at ? 'color: var(--color-primary);' : '' }}"></i>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-secondary);">
                            <i class="ri-chat-3-line" style="font-size: 3rem; opacity: 0.45; margin-bottom: 8px;"></i>
                            <p style="margin: 0;">{{ __('No messages yet.') }}</p>
                        </div>
                    @endforelse
                </div>

                <div class="pchat-composer">
                    <form id="pchatForm" method="POST" action="{{ route('partner.projects.messages.store', $activeProject) }}" style="display: flex; align-items: flex-end; gap: 10px;">
                        @csrf
                        <textarea id="pchatTextarea" name="body" class="pchat-textarea" rows="1" required placeholder="{{ __('Write a message...') }}">{{ old('body') }}</textarea>
                        <button type="submit" class="btn btn-primary" style="height: 44px; padding: 0 18px; border-radius: 12px; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="ri-send-plane-2-fill"></i> {{ __('Send') }}
                        </button>
                    </form>
                    <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 6px;">{{ __('Press Enter to send, Shift+Enter for new line') }}</div>
                </div>
            @else
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-secondary);">
                    <i class="ri-chat-3-line" style="font-size: 3rem; opacity: 0.45; margin-bottom: 8px;"></i>
                    <p style="margin: 0;">{{ __('Select a conversation to start chatting') }}</p>
                </div>
            @endif
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const box = document.getElementById('pchatMessages');
            if (box) box.scrollTop = box.scrollHeight;
            const ta = document.getElementById('pchatTextarea');
            const form = document.getElementById('pchatForm');
            if (ta && form) {
                ta.addEventListener('input', function () {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 140) + 'px';
                });
                ta.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        if (this.value.trim() !== '') form.submit();
                    }
                });
            }
        });
    </script>
@endsection
