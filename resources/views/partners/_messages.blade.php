{{-- $project, $action (post url), $me ('admin' or 'partner') --}}
<div class="card" style="margin-bottom: 24px;">
    <h4 style="margin: 0 0 12px;"><i class="ri-chat-3-line"></i> {{ __('Messages') }}</h4>

    <div style="display: flex; flex-direction: column; gap: 10px; max-height: 420px; overflow-y: auto; margin-bottom: 16px;">
        @forelse($project->messages as $m)
            @php $mine = $m->sender === $me; @endphp
            <div style="align-self: {{ $mine ? 'flex-end' : 'flex-start' }}; max-width: 80%; background: {{ $mine ? 'rgba(0,158,253,0.15)' : 'rgba(255,255,255,0.05)' }}; border-radius: 10px; padding: 10px 14px;">
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 4px;">
                    {{ $m->sender === 'admin' ? __('Four Team') : ($partyName ?? $project->partner->name) }} · {{ $m->created_at->format('Y-m-d H:i') }}
                </div>
                <div style="white-space: pre-wrap;">{{ $m->body }}</div>
            </div>
        @empty
            <p style="color: var(--text-secondary); margin: 0;">{{ __('No messages yet.') }}</p>
        @endforelse
    </div>

    <form method="POST" action="{{ $action }}">
        @csrf
        <textarea name="body" class="form-control" rows="3" required placeholder="{{ __('Write a message...') }}"></textarea>
        @error('body')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
        <button type="submit" class="btn btn-primary" style="margin-top: 10px;"><i class="ri-send-plane-fill"></i> {{ __('Send') }}</button>
    </form>
</div>
