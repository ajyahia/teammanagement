<li class="sidebar-item {{ request()->is('client/dashboard*') ? 'active' : '' }}">
    <a href="/client/dashboard">
        <i class="ri-dashboard-line"></i>
        <span>{{ __('Dashboard') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('client/projects*') ? 'active' : '' }}">
    <a href="/client/projects">
        <i class="ri-briefcase-4-line"></i>
        <span>{{ __('My Projects') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->routeIs('client.wallet.*') ? 'active' : '' }}">
    <a href="{{ route('client.wallet.index') }}">
        <i class="ri-wallet-3-line"></i>
        <span>{{ __('Account Balance') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->routeIs('client.messages.*', 'client.projects.messages.show') ? 'active' : '' }}">
    <a href="{{ route('client.messages.index') }}">
        <i class="ri-chat-3-line"></i>
        <span>{{ __('Messages') }}</span>
        @include('layouts._badge', ['n' => \App\Models\ProjectMessage::whereIn('project_id', \App\Models\Project::where('client_id', auth('client')->id())->select('id'))->where('sender', 'admin')->whereNull('read_at')->count()])
    </a>
</li>
