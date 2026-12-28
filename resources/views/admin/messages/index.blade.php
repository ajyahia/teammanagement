@extends('layouts.app')

@section('title', __('Messages'))
@section('page_header', __('Messages'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .uchat-shell {
        display: grid;
        grid-template-columns: 350px 1fr;
        height: calc(100vh - 155px);
        min-height: 550px;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-radius: var(--radius-lg, 14px);
        overflow: hidden;
    }

    /* Conversations Sidebar */
    .uchat-sidebar {
        display: flex;
        flex-direction: column;
        border-inline-end: 1px solid var(--border-color, #2b2b40);
        background: rgba(255, 255, 255, 0.015);
        min-height: 0;
    }
    .uchat-sidebar-header {
        padding: 14px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .uchat-tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 5px;
        padding: 4px;
        background: var(--bg-hover, rgba(255,255,255,0.04));
        border: 1px solid var(--border-color, #2b2b40);
        border-radius: 10px;
    }
    .uchat-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 8px;
        border-radius: 7px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        color: var(--text-secondary);
        transition: all 0.15s;
        cursor: pointer;
        border: none;
        background: transparent;
    }
    .uchat-tab:hover { color: var(--text-primary); }
    .uchat-tab.active-all { background: var(--color-primary); color: #fff; }
    .uchat-tab.active-client { background: #10b981; color: #fff; }
    .uchat-tab.active-partner { background: #8b5cf6; color: #fff; }
    .uchat-tab-badge {
        background: rgba(239, 68, 68, 0.9);
        color: #fff;
        font-size: 0.66rem;
        padding: 0 5px;
        border-radius: 999px;
        min-width: 16px;
        text-align: center;
    }
    .uchat-search-wrap {
        position: relative;
    }
    .uchat-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .uchat-search-input {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 12px;
        padding-inline-start: 35px;
        border-radius: 10px;
        border: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-hover, rgba(255,255,255,0.04));
        color: var(--text-primary);
        font-size: 0.86rem;
        outline: none;
    }
    .uchat-search-input:focus { border-color: var(--color-primary); }

    .uchat-list {
        flex: 1;
        overflow-y: auto;
        padding: 8px;
    }
    .uchat-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 11px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: inherit;
        margin-bottom: 4px;
        border: 1px solid transparent;
        transition: background 0.15s, border-color 0.15s;
    }
    .uchat-item:hover { background: var(--bg-hover, rgba(255,255,255,0.04)); }
    .uchat-item.active-client {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(16, 185, 129, 0.35);
    }
    .uchat-item.active-partner {
        background: rgba(139, 92, 246, 0.13);
        border-color: rgba(139, 92, 246, 0.36);
    }

    .uchat-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .uchat-avatar.is-client { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .uchat-avatar.is-partner { background: rgba(139, 92, 246, 0.16); color: #a78bfa; }

    .role-pill {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 0.67rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .role-pill.is-client {
        background: rgba(16, 185, 129, 0.14);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.32);
    }
    .role-pill.is-partner {
        background: rgba(139, 92, 246, 0.16);
        color: #a78bfa;
        border: 1px solid rgba(139, 92, 246, 0.35);
    }

    .uchat-item-body { flex: 1; min-width: 0; }
    .uchat-item-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
        margin-bottom: 2px;
    }
    .uchat-item-name-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }
    .uchat-item-name {
        font-weight: 700;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .uchat-item-time { font-size: 0.72rem; color: var(--text-secondary); flex-shrink: 0; }
    .uchat-item-sub {
        font-size: 0.77rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 3px;
    }
    .uchat-item-sub.is-client { color: #34d399; }
    .uchat-item-sub.is-partner { color: #c4b5fd; }
    .uchat-item-bottom { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .uchat-item-preview {
        font-size: 0.79rem;
        color: var(--text-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Main Chat Area */
    .uchat-main {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
        background: rgba(0, 0, 0, 0.08);
    }
    .uchat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
        flex-wrap: wrap;
    }
    .uchat-header-info { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .uchat-header-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .uchat-header-sub { font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px; }
    .uchat-mobile-back { display: none; }

    .uchat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .uchat-date-divider {
        align-self: center;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 999px;
        margin: 8px 0;
    }
    .uchat-row { display: flex; flex-direction: column; max-width: 74%; }
    .uchat-row.mine { align-self: flex-end; align-items: flex-end; }
    .uchat-row.theirs { align-self: flex-start; align-items: flex-start; }
    .uchat-bubble {
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 0.92rem;
        line-height: 1.55;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .uchat-row.mine.is-client .uchat-bubble {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.22), rgba(16, 185, 129, 0.13));
        border: 1px solid rgba(16, 185, 129, 0.34);
        border-end-end-radius: 4px;
    }
    .uchat-row.mine.is-partner .uchat-bubble {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.24), rgba(139, 92, 246, 0.14));
        border: 1px solid rgba(139, 92, 246, 0.36);
        border-end-end-radius: 4px;
    }
    .uchat-row.theirs .uchat-bubble {
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-end-start-radius: 4px;
    }
    .uchat-meta {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 4px;
        padding: 0 4px;
    }

    /* Composer */
    .uchat-composer {
        padding: 14px 18px;
        border-top: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
    }
    .uchat-composer-form { display: flex; align-items: flex-end; gap: 10px; }
    .uchat-textarea {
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
    }
    .uchat-textarea:focus { border-color: var(--color-primary); }
    .uchat-send-btn {
        height: 44px;
        padding: 0 18px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }
    .uchat-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        padding: 32px;
        text-align: center;
    }
    .uchat-empty i { font-size: 3.2rem; opacity: 0.45; margin-bottom: 10px; }

    @media (max-width: 820px) {
        .uchat-shell { grid-template-columns: 1fr; height: calc(100vh - 140px); }
        .uchat-shell.has-active .uchat-sidebar { display: none; }
        .uchat-shell:not(.has-active) .uchat-main { display: none; }
        .uchat-mobile-back { display: inline-flex; }
        .uchat-row { max-width: 88%; }
    }
</style>
@endsection

@section('content')
    <div id="uchatShell" class="uchat-shell {{ $active ? 'has-active' : '' }}">
        {{-- Unified Conversations Sidebar --}}
        <aside class="uchat-sidebar">
            <div class="uchat-sidebar-header">
                <div class="uchat-tabs">
                    <button type="button" class="uchat-tab {{ $filter === 'all' ? 'active-all' : '' }}" data-filter="all" onclick="setRoleFilter('all', this)">
                        <span>{{ __('All') }}</span>
                    </button>
                    <button type="button" class="uchat-tab {{ $filter === 'client' ? 'active-client' : '' }}" data-filter="client" onclick="setRoleFilter('client', this)">
                        <span>{{ __('Clients') }}</span>
                        @if($counts['client_unread'] > 0)
                            <span class="uchat-tab-badge">{{ $counts['client_unread'] }}</span>
                        @endif
                    </button>
                    <button type="button" class="uchat-tab {{ $filter === 'partner' ? 'active-partner' : '' }}" data-filter="partner" onclick="setRoleFilter('partner', this)">
                        <span>{{ __('Partners') }}</span>
                        @if($counts['partner_unread'] > 0)
                            <span class="uchat-tab-badge">{{ $counts['partner_unread'] }}</span>
                        @endif
                    </button>
                </div>

                <div class="uchat-search-wrap">
                    <i class="ri-search-line"></i>
                    <input type="text" id="uchatSearchInput" class="uchat-search-input" placeholder="{{ __('Search conversations...') }}">
                </div>
            </div>

            <div class="uchat-list" id="uchatList">
                @forelse($conversations as $c)
                    @php
                        $isClient = $c['type'] === 'client';
                        $isActive = $active && $active['key'] === $c['key'];
                        $last = $c['last_message'];
                        $hiddenByFilter = $filter !== 'all' && $filter !== $c['type'];
                    @endphp
                    <a href="{{ route('admin.messages.index', array_filter(['type' => $c['type'], 'id' => $c['id'], 'filter' => $filter !== 'all' ? $filter : null])) }}"
                       class="uchat-item {{ $isActive ? ($isClient ? 'active-client' : 'active-partner') : '' }}"
                       data-type="{{ $c['type'] }}"
                       data-search="{{ mb_strtolower($c['party_name'] . ' ' . $c['subtitle']) }}"
                       style="{{ $hiddenByFilter ? 'display: none;' : '' }}">
                        <div class="uchat-avatar {{ $isClient ? 'is-client' : 'is-partner' }}">
                            {{ mb_strtoupper(mb_substr($c['party_name'], 0, 1)) }}
                        </div>
                        <div class="uchat-item-body">
                            <div class="uchat-item-top">
                                <div class="uchat-item-name-wrap">
                                    <span class="uchat-item-name">{{ $c['party_name'] }}</span>
                                    <span class="role-pill {{ $isClient ? 'is-client' : 'is-partner' }}">
                                        {{ $isClient ? __('Client') : __('Partner') }}
                                    </span>
                                </div>
                                @if($last)
                                    <span class="uchat-item-time">
                                        {{ $last->created_at->isToday() ? $last->created_at->format('H:i') : $last->created_at->format('m/d') }}
                                    </span>
                                @endif
                            </div>
                            <div class="uchat-item-sub {{ $isClient ? 'is-client' : 'is-partner' }}">{{ $c['subtitle'] }}</div>
                            <div class="uchat-item-bottom">
                                <span class="uchat-item-preview">
                                    @if($last)
                                        @if($last->sender === 'admin'){{ __('You') }}: @endif{{ \Illuminate\Support\Str::limit($last->body, 40) }}
                                    @else
                                        {{ __('No messages yet.') }}
                                    @endif
                                </span>
                                @if($c['unread'] > 0)
                                    <span class="unread-dot">{{ $c['unread'] }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="uchat-empty">
                        <i class="ri-chat-off-line"></i>
                        <p style="margin: 0;">{{ __('No messages yet.') }}</p>
                    </div>
                @endforelse
            </div>
        </aside>

        {{-- Active Conversation Pane --}}
        <section class="uchat-main">
            @if($active)
                @php
                    $isClient = $active['type'] === 'client';
                    $accentHex = $isClient ? '#10b981' : '#8b5cf6';
                @endphp
                <div class="uchat-header">
                    <div class="uchat-header-info">
                        <button type="button" class="btn btn-secondary btn-icon uchat-mobile-back" onclick="document.getElementById('uchatShell').classList.remove('has-active')">
                            <i class="ri-arrow-right-line"></i>
                        </button>
                        <div class="uchat-avatar {{ $isClient ? 'is-client' : 'is-partner' }}">
                            {{ mb_strtoupper(mb_substr($active['party_name'], 0, 1)) }}
                        </div>
                        <div style="min-width: 0;">
                            <h4 class="uchat-header-title">
                                <span>{{ $active['party_name'] }}</span>
                                <span class="role-pill {{ $isClient ? 'is-client' : 'is-partner' }}" style="font-size: 0.74rem; padding: 2px 9px;">
                                    <i class="{{ $isClient ? 'ri-user-star-line' : 'ri-team-line' }}"></i>
                                    {{ $isClient ? __('Client') : __('Partner') }}
                                </span>
                            </h4>
                            <div class="uchat-header-sub">{{ $active['subtitle'] }}</div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @if($active['profile_url'])
                            <a href="{{ $active['profile_url'] }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 7px 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                                <i class="ri-user-line"></i>
                                <span>{{ $active['profile_label'] }}</span>
                            </a>
                        @endif
                        <a href="{{ $active['project_url'] }}" class="btn btn-secondary" style="font-size: 0.82rem; padding: 7px 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                            <i class="ri-briefcase-4-line"></i>
                            <span>{{ __('View Project') }}</span>
                        </a>
                    </div>
                </div>

                <div class="uchat-messages" id="uchatMessages">
                    @php $lastDate = null; @endphp
                    @forelse($active['messages'] as $m)
                        @php
                            $msgDate = $m->created_at->toDateString();
                            $mine = $m->sender === 'admin';
                        @endphp
                        @if($msgDate !== $lastDate)
                            @php $lastDate = $msgDate; @endphp
                            <div class="uchat-date-divider">
                                @if($m->created_at->isToday())
                                    {{ __('Today') }}
                                @elseif($m->created_at->isYesterday())
                                    {{ __('Yesterday') }}
                                @else
                                    {{ $m->created_at->format('Y-m-d') }}
                                @endif
                            </div>
                        @endif

                        <div class="uchat-row {{ $mine ? 'mine' : 'theirs' }} {{ $isClient ? 'is-client' : 'is-partner' }}">
                            <div class="uchat-bubble">{{ $m->body }}</div>
                            <div class="uchat-meta">
                                <span>{{ $mine ? __('Four Team') : $active['party_name'] . ' (' . ($isClient ? __('Client') : __('Partner')) . ')' }}</span>
                                <span>·</span>
                                <span>{{ $m->created_at->format('H:i') }}</span>
                                @if($mine)
                                    <i class="{{ $m->read_at ? 'ri-check-double-line' : 'ri-check-line' }}" style="{{ $m->read_at ? 'color: ' . $accentHex . ';' : '' }}"></i>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="uchat-empty">
                            <i class="ri-chat-3-line"></i>
                            <p style="margin: 0;">{{ __('No messages yet.') }}</p>
                        </div>
                    @endforelse
                </div>

                <div class="uchat-composer">
                    <form id="uchatComposerForm" method="POST" action="{{ $active['store_url'] }}" class="uchat-composer-form">
                        @csrf
                        <textarea id="uchatTextarea" name="body" class="uchat-textarea" rows="1" required placeholder="{{ __('Write a message...') }}">{{ old('body') }}</textarea>
                        <button type="submit" class="btn btn-primary uchat-send-btn" style="background: {{ $accentHex }}; border-color: {{ $accentHex }};">
                            <i class="ri-send-plane-2-fill"></i>
                            <span>{{ __('Send') }}</span>
                        </button>
                    </form>
                    @error('body')
                        <div style="color: var(--red); font-size: 0.82rem; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                    <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 6px;">{{ __('Press Enter to send, Shift+Enter for new line') }}</div>
                </div>
            @else
                <div class="uchat-empty">
                    <i class="ri-chat-3-line"></i>
                    <p style="margin: 0;">{{ __('Select a conversation to start chatting') }}</p>
                </div>
            @endif
        </section>
    </div>

    <script>
        let currentRoleFilter = @json($filter);

        function applyChatFilters() {
            const q = (document.getElementById('uchatSearchInput')?.value || '').trim().toLowerCase();
            document.querySelectorAll('#uchatList .uchat-item').forEach(function (el) {
                const typeMatch = currentRoleFilter === 'all' || el.getAttribute('data-type') === currentRoleFilter;
                const searchMatch = (el.getAttribute('data-search') || '').includes(q);
                el.style.display = (typeMatch && searchMatch) ? '' : 'none';
            });
        }

        function setRoleFilter(role, btn) {
            currentRoleFilter = role;
            document.querySelectorAll('.uchat-tab').forEach(function (b) {
                b.classList.remove('active-all', 'active-client', 'active-partner');
            });
            btn.classList.add('active-' + role);
            applyChatFilters();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const msgBox = document.getElementById('uchatMessages');
            if (msgBox) msgBox.scrollTop = msgBox.scrollHeight;

            const searchInput = document.getElementById('uchatSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', applyChatFilters);
            }

            const textarea = document.getElementById('uchatTextarea');
            const form = document.getElementById('uchatComposerForm');
            if (textarea && form) {
                textarea.addEventListener('input', function () {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 140) + 'px';
                });
                textarea.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        if (this.value.trim() !== '') form.submit();
                    }
                });
            }
        });
    </script>
@endsection
