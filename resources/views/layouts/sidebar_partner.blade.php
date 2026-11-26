@php
    $myProjects = auth()->guard('partner')->user()->projects()->orderBy('name')->get(['id', 'name']);
    $single = $myProjects->count() === 1 ? $myProjects->first() : null;
    $sec = request()->route('section') ?? 'overview';
    $unread = \App\Models\PartnerMessage::whereIn('partner_project_id', $myProjects->pluck('id'))->where('sender', 'admin')->whereNull('read_at')->count();
    $onProject = request()->routeIs('partner.projects.show', 'partner.projects.section');
@endphp

@if($single)
    @foreach([
        ['overview', __('Overview'), 'ri-dashboard-line', route('partner.projects.show', $single)],
        ['installments', __('Payments'), 'ri-calendar-check-line', route('partner.projects.section', [$single, 'installments'])],
        ['sales', __('Sales'), 'ri-shopping-cart-line', route('partner.projects.section', [$single, 'sales'])],
        ['messages', __('Messages'), 'ri-chat-3-line', route('partner.projects.messages.show', $single)],
        ['contract', __('Contract'), 'ri-file-text-line', route('partner.projects.section', [$single, 'contract'])],
    ] as [$key, $label, $icon, $url])
        @php $active = $key === 'messages' ? request()->routeIs('partner.projects.messages.show', 'partner.messages.*') : ($onProject && $sec === $key); @endphp
        <li class="sidebar-item {{ $active ? 'active' : '' }}">
            <a href="{{ $url }}"><i class="{{ $icon }}"></i><span>{{ $label }}</span>@if($key === 'messages') @include('layouts._badge', ['n' => $unread]) @endif</a>
        </li>
    @endforeach
@else
    <li class="sidebar-item {{ request()->routeIs('partner.projects.index') ? 'active' : '' }}">
        <a href="{{ route('partner.projects.index', ['all' => 1]) }}"><i class="ri-dashboard-line"></i><span>{{ __('My Projects') }}</span></a>
    </li>
    @foreach($myProjects as $mp)
        <li class="sidebar-item {{ request()->is('partner/projects/' . $mp->id . '*') && !request()->routeIs('partner.projects.messages.show') ? 'active' : '' }}">
            <a href="{{ route('partner.projects.show', $mp) }}"><i class="ri-briefcase-4-line"></i><span>{{ $mp->name }}</span></a>
        </li>
    @endforeach
    <li class="sidebar-item {{ request()->routeIs('partner.messages.*', 'partner.projects.messages.show') ? 'active' : '' }}">
        <a href="{{ route('partner.messages.index') }}"><i class="ri-chat-3-line"></i><span>{{ __('Messages') }}</span>@include('layouts._badge', ['n' => $unread])</a>
    </li>
@endif
