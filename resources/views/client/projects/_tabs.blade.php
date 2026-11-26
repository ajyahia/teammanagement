@php
    $tabs = [
        ['overview', __('Overview'), 'ri-dashboard-line', route('client.projects.show', $project)],
        ['payments', __('Payments & Installments'), 'ri-bank-card-line', route('client.projects.section', [$project, 'payments'])],
        ['messages', __('Messages') . ' (' . $project->messages->count() . ')', 'ri-chat-3-line', route('client.projects.messages.show', $project)],
        ['contract', __('Contract'), 'ri-file-text-line', route('client.projects.section', [$project, 'contract'])],
    ];
@endphp
<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px;">
    @foreach($tabs as [$key, $label, $icon, $url])
        <a href="{{ $url }}" class="btn {{ $section === $key ? 'btn-primary' : 'btn-secondary' }}"><i class="{{ $icon }}"></i> {{ $label }}</a>
    @endforeach
</div>
