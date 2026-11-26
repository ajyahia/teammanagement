{{-- $project, $scope ('admin'|'partner'), $section --}}
@php
    $r = $scope === 'admin' ? 'admin.partner-projects.' : 'partner.projects.';
    $last = $scope === 'admin' ? ['settings', __('Settings'), 'ri-settings-3-line'] : ['contract', __('Contract'), 'ri-file-text-line'];
    $tabs = [
        ['overview', __('Overview'), 'ri-dashboard-line', route($r . 'show', $project)],
        ['installments', __('Payments'), 'ri-calendar-check-line', route($r . 'section', [$project, 'installments'])],
        ['sales', __('Sales'), 'ri-shopping-cart-line', route($r . 'section', [$project, 'sales'])],
        ['messages', __('Messages') . ' (' . $project->messages->count() . ')', 'ri-chat-3-line', route($r . 'messages.show', $project)],
        [$last[0], $last[1], $last[2], route($r . 'section', [$project, $last[0]])],
    ];
@endphp
<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px;">
    @foreach($tabs as [$key, $label, $icon, $url])
        <a href="{{ $url }}" class="btn {{ $section === $key ? 'btn-primary' : 'btn-secondary' }}"><i class="{{ $icon }}"></i> {{ $label }}</a>
    @endforeach
</div>
