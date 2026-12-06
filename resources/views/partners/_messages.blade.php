{{-- $project, $action (post url), $me ('admin', 'partner', or 'client'), optional $partyName --}}
@php
    $chatPartnerLabel = $me === 'admin'
        ? ($partyName ?? $project->partner?->name ?? __('Partner'))
        : __('Four Team');
    $chatSubLabel = $project->name ?? ($project->service?->name ?? __('Project') . ' #' . $project->id);
@endphp

<style>
    .single-chat-box {
        display: flex;
        flex-direction: column;
        height: calc(100vh - 235px);
        min-height: 460px;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-radius: var(--radius-lg, 14px);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .single-chat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
    }
    .single-chat-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .single-chat-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(0, 158, 253, 0.15);
        color: var(--color-primary, #009efd);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .single-chat-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
    }
    .single-chat-sub {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }
    .single-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: rgba(0, 0, 0, 0.08);
    }
    .single-chat-date-divider {
        align-self: center;
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 999px;
        margin: 8px 0;
    }
    .single-chat-row {
        display: flex;
        flex-direction: column;
        max-width: 74%;
    }
    .single-chat-row.mine {
        align-self: flex-end;
        align-items: flex-end;
    }
    .single-chat-row.theirs {
        align-self: flex-start;
        align-items: flex-start;
    }
    .single-chat-bubble {
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 0.92rem;
        line-height: 1.55;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .single-chat-row.mine .single-chat-bubble {
        background: linear-gradient(135deg, rgba(0, 158, 253, 0.22), rgba(0, 158, 253, 0.14));
        border: 1px solid rgba(0, 158, 253, 0.32);
        border-end-end-radius: 4px;
        color: var(--text-primary);
    }
    .single-chat-row.theirs .single-chat-bubble {
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-end-start-radius: 4px;
        color: var(--text-primary);
    }
    .single-chat-meta {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 4px;
        padding: 0 4px;
    }
    .single-chat-meta .read-icon {
        color: var(--color-primary, #009efd);
        font-size: 0.88rem;
    }
    .single-chat-composer {
        padding: 14px 18px;
        border-top: 1px solid var(--border-color, #2b2b40);
        background: var(--bg-card, #1e1e2d);
    }
    .single-chat-form {
        display: flex;
        align-items: flex-end;
        gap: 10px;
    }
    .single-chat-textarea {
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
    .single-chat-textarea:focus {
        border-color: var(--color-primary, #009efd);
    }
    .single-chat-send {
        height: 44px;
        padding: 0 18px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }
    .single-chat-hint {
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 6px;
    }
    .single-chat-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        padding: 32px;
        text-align: center;
    }
    .single-chat-empty i {
        font-size: 3rem;
        opacity: 0.45;
        margin-bottom: 10px;
    }
    @media (max-width: 768px) {
        .single-chat-row {
            max-width: 88%;
        }
        .single-chat-box {
            height: calc(100vh - 200px);
        }
    }
</style>

<div class="single-chat-box">
    <div class="single-chat-header">
        <div class="single-chat-header-info">
            <div class="single-chat-avatar">
                {{ mb_strtoupper(mb_substr($chatPartnerLabel, 0, 1)) }}
            </div>
            <div style="min-width: 0;">
                <h4 class="single-chat-title">{{ $chatPartnerLabel }}</h4>
                <div class="single-chat-sub">{{ $chatSubLabel }}</div>
            </div>
        </div>
    </div>

    <div class="single-chat-messages" id="singleChatMessages">
        @php $lastDate = null; @endphp
        @forelse($project->messages as $m)
            @php
                $msgDate = $m->created_at->toDateString();
                $mine = $m->sender === $me;
                $senderName = $m->sender === 'admin'
                    ? __('Four Team')
                    : ($partyName ?? $project->partner?->name ?? __('Partner'));
            @endphp
            @if($msgDate !== $lastDate)
                @php $lastDate = $msgDate; @endphp
                <div class="single-chat-date-divider">
                    @if($m->created_at->isToday())
                        {{ __('Today') }}
                    @elseif($m->created_at->isYesterday())
                        {{ __('Yesterday') }}
                    @else
                        {{ $m->created_at->format('Y-m-d') }}
                    @endif
                </div>
            @endif

            <div class="single-chat-row {{ $mine ? 'mine' : 'theirs' }}">
                <div class="single-chat-bubble">{{ $m->body }}</div>
                <div class="single-chat-meta">
                    <span>{{ $mine ? __('You') : $senderName }}</span>
                    <span>·</span>
                    <span>{{ $m->created_at->format('H:i') }}</span>
                    @if($mine)
                        <i class="{{ $m->read_at ? 'ri-check-double-line read-icon' : 'ri-check-line' }}"></i>
                    @endif
                </div>
            </div>
        @empty
            <div class="single-chat-empty">
                <i class="ri-chat-3-line"></i>
                <p style="margin: 0;">{{ __('No messages yet.') }}</p>
            </div>
        @endforelse
    </div>

    <div class="single-chat-composer">
        <form id="singleChatForm" method="POST" action="{{ $action }}" class="single-chat-form">
            @csrf
            <textarea id="singleChatTextarea" name="body" class="single-chat-textarea" rows="1" required placeholder="{{ __('Write a message...') }}">{{ old('body') }}</textarea>
            <button type="submit" class="btn btn-primary single-chat-send">
                <i class="ri-send-plane-2-fill"></i>
                <span>{{ __('Send') }}</span>
            </button>
        </form>
        @error('body')
            <div style="color: var(--red); font-size: 0.82rem; margin-top: 6px;">{{ $message }}</div>
        @enderror
        <div class="single-chat-hint">{{ __('Press Enter to send, Shift+Enter for new line') }}</div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const msgBox = document.getElementById('singleChatMessages');
        if (msgBox) {
            msgBox.scrollTop = msgBox.scrollHeight;
        }

        const textarea = document.getElementById('singleChatTextarea');
        const form = document.getElementById('singleChatForm');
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
