{{-- $projects, $link (fn project => url), $showPartner (bool) --}}
<div class="card">
    @forelse($projects as $p)
        @php $last = $p->messages->last(); $unread = $p->messages->where('sender', $from)->whereNull('read_at')->count(); @endphp
        <a href="{{ $link($p) }}" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 14px 4px; border-bottom: 1px solid var(--border-color); color: inherit; text-decoration: none;">
            <div style="min-width: 0;">
                <strong>@if($showPartner){{ $p->partner->name }} — @endif{{ $p->name }}</strong>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $last ? \Illuminate\Support\Str::limit($last->body, 80) : __('No messages yet.') }}
                </div>
            </div>
            <div style="text-align: end; flex-shrink: 0; font-size: 0.8rem; color: var(--text-secondary);">
                <div>@if($unread)<span class="unread-dot">{{ $unread }}</span> @endif<i class="ri-chat-3-line"></i> {{ $p->messages->count() }}</div>
                @if($last)<div>{{ $last->created_at->format('Y-m-d H:i') }}</div>@endif
            </div>
        </a>
    @empty
        <p style="margin: 0; color: var(--text-secondary);">{{ __('No projects yet.') }}</p>
    @endforelse
</div>
