{{-- $project, $scope ('admin'|'partner'), $section --}}
@php
    $r = $scope === 'admin' ? 'admin.partner-projects.' : 'partner.projects.';
    $last = $scope === 'admin' ? ['settings', __('Settings'), 'ri-settings-3-line'] : ['contract', __('Contract'), 'ri-file-text-line'];
    $unreadCount = $project->messages
        ->where('sender', $scope === 'admin' ? 'partner' : 'admin')
        ->whereNull('read_at')
        ->count();
    $tabs = [
        ['overview', __('Overview'), 'ri-dashboard-line', route($r . 'show', $project), 0],
        ['installments', __('Payments'), 'ri-calendar-check-line', route($r . 'section', [$project, 'installments']), 0],
        ['sales', __('Sales'), 'ri-shopping-cart-line', route($r . 'section', [$project, 'sales']), 0],
        ['messages', __('Messages'), 'ri-chat-3-line', route($r . 'messages.show', $project), $unreadCount],
        [$last[0], $last[1], $last[2], route($r . 'section', [$project, $last[0]]), 0],
    ];
@endphp

<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; padding: 6px; background: var(--bg-card, #1e1e2d); border: 1px solid var(--border-color, #2b2b40); border-radius: 12px;">
    @foreach($tabs as [$key, $label, $icon, $url, $badge])
        <a href="{{ $url }}"
           class="btn {{ $section === $key ? 'btn-primary' : 'btn-secondary' }}"
           style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; font-size: 0.88rem; border-radius: 9px; {{ $section !== $key ? 'background: transparent; border-color: transparent;' : '' }}">
            <i class="{{ $icon }}"></i>
            <span>{{ $label }}</span>
            @if($badge > 0)
                <span class="unread-dot">{{ $badge }}</span>
            @endif
        </a>
    @endforeach
</div>
