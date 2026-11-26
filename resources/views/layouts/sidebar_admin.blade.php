<li class="sidebar-item {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
    <a href="/admin/dashboard">
        <i class="ri-dashboard-fill"></i>
        <span>{{ __('Dashboard') }}</span>
    </a>
</li>

<li class="sidebar-section">{{ __('Team') }}</li>
<li class="sidebar-item {{ request()->is('admin/employees*') ? 'active' : '' }}">
    <a href="/admin/employees">
        <i class="ri-user-settings-fill"></i>
        <span>{{ __('Employees') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/attendance') ? 'active' : '' }}">
    <a href="/admin/attendance">
        <i class="ri-calendar-check-fill"></i>
        <span>{{ __('Daily Attendance') }}</span>
    </a>
</li>
<li class="sidebar-item {{ (request()->is('admin/attendance/months*') || request()->is('admin/attendance/details*')) ? 'active' : '' }}">
    <a href="/admin/attendance/months">
        <i class="ri-calendar-todo-fill"></i>
        <span>{{ __('Monthly Summary') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/salaries*') ? 'active' : '' }}">
    <a href="/admin/salaries">
        <i class="ri-money-dollar-circle-fill"></i>
        <span>{{ __('Salaries') }}</span>
    </a>
</li>

<li class="sidebar-section">{{ __('Work') }}</li>
<li class="sidebar-item {{ request()->is('admin/clients*') ? 'active' : '' }}">
    <a href="/admin/clients">
        <i class="ri-contacts-book-2-fill"></i>
        <span>{{ __('Clients') }}</span>
    </a>
</li>
<li class="sidebar-item {{ (request()->is('admin/partners*') || request()->is('admin/partner-projects*')) && !request()->routeIs('admin.partner-projects.messages.show') ? 'active' : '' }}">
    <a href="/admin/partners">
        <i class="ri-team-fill"></i>
        <span>{{ __('Partners') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->routeIs('admin.projects.messages.*') ? 'active' : '' }}">
    <a href="{{ route('admin.projects.messages.index') }}">
        <i class="ri-message-3-line"></i>
        <span>{{ __('Client Messages') }}</span>
        @include('layouts._badge', ['n' => \App\Models\ProjectMessage::where('sender', 'client')->whereNull('read_at')->count()])
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/partner-messages*') || request()->routeIs('admin.partner-projects.messages.show') ? 'active' : '' }}">
    <a href="{{ route('admin.partner-messages.index') }}">
        <i class="ri-chat-3-line"></i>
        <span>{{ __('Partner Messages') }}</span>
        @include('layouts._badge', ['n' => \App\Models\PartnerMessage::where('sender', 'partner')->whereNull('read_at')->count()])
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/services*') ? 'active' : '' }}">
    <a href="/admin/services">
        <i class="ri-customer-service-2-fill"></i>
        <span>{{ __('Services') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/projects*') ? 'active' : '' }}">
    <a href="/admin/projects">
        <i class="ri-briefcase-4-fill"></i>
        <span>{{ __('Projects') }}</span>
    </a>
</li>

<li class="sidebar-section">{{ __('Finance') }}</li>
<li class="sidebar-item {{ request()->routeIs('admin.treasury.*') ? 'active' : '' }}">
    <a href="{{ route('admin.treasury.index') }}">
        <i class="ri-safe-line"></i>
        <span>{{ __('Treasury') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/expenses*') ? 'active' : '' }}">
    <a href="/admin/expenses">
        <i class="ri-money-dollar-circle-line"></i>
        <span>{{ __('Expenses') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/reports/services*') ? 'active' : '' }}">
    <a href="/admin/reports/services">
        <i class="ri-pie-chart-2-fill"></i>
        <span>{{ __('Financial Reports') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/reports/employees*') ? 'active' : '' }}">
    <a href="/admin/reports/employees">
        <i class="ri-bar-chart-grouped-fill"></i>
        <span>{{ __('Team Report') }}</span>
    </a>
</li>

<li class="sidebar-section">{{ __('System') }}</li>
<li class="sidebar-item {{ request()->is('admin/policies*') ? 'active' : '' }}">
    <a href="/admin/policies">
        <i class="ri-file-text-fill"></i>
        <span>{{ __('Company Policy') }}</span>
    </a>
</li>
<li class="sidebar-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
    <a href="/admin/settings">
        <i class="ri-settings-4-fill"></i>
        <span>{{ __('Settings') }}</span>
    </a>
</li>
