@extends('layouts.app')

@section('title', __('Clients Management'))
@section('page_header', __('Clients Management'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .cli-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .cli-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .cli-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .cli-kpi-label {
        color: var(--text-secondary);
        font-size: 0.84rem;
        margin: 0 0 4px;
    }
    .cli-kpi-value {
        margin: 0;
        font-family: var(--font-title);
        font-size: 1.45rem;
        font-weight: 700;
    }
    .cli-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }
    .cli-filter-pills {
        display: inline-flex;
        gap: 5px;
        padding: 4px;
        background: var(--bg-hover, rgba(255,255,255,0.04));
        border: 1px solid var(--border-color);
        border-radius: 10px;
        flex-wrap: wrap;
    }
    .cli-filter-pill {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        transition: all 0.15s;
    }
    .cli-filter-pill:hover {
        color: var(--text-primary);
    }
    .cli-filter-pill.active {
        background: var(--color-primary);
        color: #fff;
    }
    .cli-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }
    .cli-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .cli-search-input {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 12px;
        padding-inline-start: 34px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        background: var(--bg-hover, rgba(255,255,255,0.04));
        color: var(--text-primary);
        font-size: 0.86rem;
        outline: none;
    }
    .cli-search-input:focus {
        border-color: var(--color-primary);
    }
    .cli-table th {
        white-space: nowrap;
        font-size: 0.8rem;
    }
    .cli-table td {
        vertical-align: middle;
    }
</style>
@endsection

@section('content')
    <!-- Summary KPI Cards -->
    <div class="cli-kpi-grid">
        <div class="cli-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p class="cli-kpi-label">{{ __('Total Clients') }}</p>
                <h3 class="cli-kpi-value">{{ $stats['total'] }}</h3>
            </div>
            <div class="cli-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-contacts-book-2-line"></i>
            </div>
        </div>

        <div class="cli-kpi-card" style="border-top: 3px solid var(--green);">
            <div>
                <p class="cli-kpi-label">{{ __('Active Portal Accounts') }}</p>
                <h3 class="cli-kpi-value" style="color: var(--green);">{{ $stats['active_accounts'] }} / {{ $stats['total'] }}</h3>
            </div>
            <div class="cli-kpi-icon" style="background: rgba(34, 197, 94, 0.12); color: var(--green);">
                <i class="ri-shield-user-line"></i>
            </div>
        </div>

        <div class="cli-kpi-card" style="border-top: 3px solid var(--red);">
            <div>
                <p class="cli-kpi-label">{{ __('Total Due') }}</p>
                <h3 class="cli-kpi-value" style="color: {{ $stats['total_dues'] > 0 ? 'var(--red)' : 'var(--text-primary)' }};">{{ number_format($stats['total_dues'], 2) }}</h3>
            </div>
            <div class="cli-kpi-icon" style="background: rgba(239, 68, 68, 0.12); color: var(--red);">
                <i class="ri-error-warning-line"></i>
            </div>
        </div>

        <div class="cli-kpi-card" style="border-top: 3px solid #8b5cf6;">
            <div>
                <p class="cli-kpi-label">{{ __('Total Client Balances') }}</p>
                <h3 class="cli-kpi-value" style="color: #8b5cf6;">{{ number_format($stats['total_balances'], 2) }}</h3>
            </div>
            <div class="cli-kpi-icon" style="background: rgba(139, 92, 246, 0.14); color: #8b5cf6;">
                <i class="ri-wallet-3-line"></i>
            </div>
        </div>
    </div>

    <!-- Clients Directory Card -->
    <div class="card">
        <div class="cli-toolbar">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('All Clients') }}</h3>
                <div class="cli-filter-pills">
                    <a href="{{ route('admin.clients.index', array_filter(['q' => $search])) }}" class="cli-filter-pill {{ $filter === 'all' ? 'active' : '' }}">
                        {{ __('All') }}
                    </a>
                    <a href="{{ route('admin.clients.index', array_filter(['filter' => 'active_account', 'q' => $search])) }}" class="cli-filter-pill {{ $filter === 'active_account' ? 'active' : '' }}">
                        {{ __('Active Account') }}
                    </a>
                    <a href="{{ route('admin.clients.index', array_filter(['filter' => 'no_account', 'q' => $search])) }}" class="cli-filter-pill {{ $filter === 'no_account' ? 'active' : '' }}">
                        {{ __('No Password') }}
                    </a>
                    <a href="{{ route('admin.clients.index', array_filter(['filter' => 'with_dues', 'q' => $search])) }}" class="cli-filter-pill {{ $filter === 'with_dues' ? 'active' : '' }}">
                        {{ __('Has Dues') }}
                    </a>
                    <a href="{{ route('admin.clients.index', array_filter(['filter' => 'with_balance', 'q' => $search])) }}" class="cli-filter-pill {{ $filter === 'with_balance' ? 'active' : '' }}">
                        {{ __('Has Balance') }}
                    </a>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="{{ route('admin.clients.index') }}" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    @if($filter !== 'all')
                        <input type="hidden" name="filter" value="{{ $filter }}">
                    @endif
                    <div class="cli-search-wrap">
                        <i class="ri-search-line"></i>
                        <input type="text" name="q" value="{{ $search }}" class="cli-search-input" placeholder="{{ __('Search client...') }}">
                    </div>
                    <button type="submit" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                        <i class="ri-search-line"></i>
                    </button>
                </form>

                <a href="{{ route('admin.clients.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="ri-user-add-line"></i>
                    <span>{{ __('Add Client') }}</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table cli-table">
                <thead>
                    <tr>
                        <th>{{ __('Client') }}</th>
                        <th>{{ __('Contact') }}</th>
                        <th>{{ __('Portal Account') }}</th>
                        <th style="text-align: center;">{{ __('Projects & Due') }}</th>
                        <th style="text-align: center;">{{ __('Account Balance') }}</th>
                        <th style="text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        @php
                            $balance = $client->wallet_balance;
                            $due = $client->projects->sum('due_amount');
                            $hasAccount = !empty($client->username) && !empty($client->password);
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="user-avatar" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                                        {{ mb_strtoupper(mb_substr($client->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.clients.show', $client->id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none;">
                                            {{ $client->name }}
                                        </a>
                                        <div style="font-size: 0.78rem; color: var(--text-secondary);">
                                            {{ $client->company ?: __('Individual') }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div style="font-size: 0.85rem;">
                                    @if($client->phone)
                                        <div><i class="ri-phone-line" style="color: var(--text-secondary);"></i> {{ $client->phone }}</div>
                                    @endif
                                    @if($client->email)
                                        <div style="color: var(--text-secondary); font-size: 0.8rem;"><i class="ri-mail-line"></i> {{ $client->email }}</div>
                                    @endif
                                    @if(!$client->phone && !$client->email)
                                        <span style="color: var(--text-secondary);">—</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                    @if($client->username)
                                        <code style="background: rgba(0, 158, 253, 0.08); color: var(--color-primary-light); padding: 2px 8px; border-radius: 6px; font-size: 0.8rem;">
                                            {{ '@' . $client->username }}
                                        </code>
                                    @endif
                                    @if($hasAccount)
                                        <span class="badge badge-present" style="font-size: 0.72rem; padding: 2px 7px;">
                                            <i class="ri-shield-check-line"></i> {{ __('Active Account') }}
                                        </span>
                                    @else
                                        <span class="badge badge-absent" style="font-size: 0.72rem; padding: 2px 7px;">
                                            <i class="ri-lock-unlock-line"></i> {{ __('No Password') }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td style="text-align: center;">
                                <div style="display: inline-flex; flex-direction: column; align-items: center; gap: 4px;">
                                    <span class="badge badge-secondary" style="font-size: 0.78rem;">
                                        <i class="ri-briefcase-4-line"></i> {{ $client->projects_count }} {{ __('Projects') }}
                                    </span>
                                    @if($due > 0)
                                        <span style="font-size: 0.78rem; font-weight: 700; color: var(--red);">
                                            {{ __('Due:') }} {{ number_format($due, 2) }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td style="text-align: center;">
                                <span class="badge" style="font-weight: 700; font-size: 0.84rem; {{ $balance > 0 ? 'background: rgba(139,92,246,0.14); color: #8b5cf6; border: 1px solid rgba(139,92,246,0.3);' : 'background: rgba(255,255,255,0.04); color: var(--text-secondary);' }}">
                                    {{ number_format($balance, 2) }}
                                </span>
                            </td>

                            <td style="text-align: center;">
                                <div style="display: inline-flex; justify-content: center; gap: 6px;">
                                    <a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-icon btn-primary" title="{{ __('View Profile & Finances') }}" style="text-decoration: none;">
                                        <i class="ri-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-icon btn-secondary" title="{{ __('Edit Client & Account') }}" style="text-decoration: none;">
                                        <i class="ri-edit-2-line"></i>
                                    </a>
                                    <form id="delete-client-form-{{ $client->id }}" action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon" title="{{ __('Delete Client') }}" onclick="showGlobalConfirmPopup('delete-client-form-{{ $client->id }}', '{{ __('Are you sure you want to delete this client?') }}')">
                                            <i class="ri-delete-bin-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 44px 20px;">
                                <i class="ri-folder-user-line" style="font-size: 2.8rem; color: var(--text-secondary); opacity: 0.45; margin-bottom: 10px; display: block;"></i>
                                <p style="color: var(--text-secondary); margin: 0;">{{ __('No clients found matching your criteria.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($clients->hasPages())
            <div style="margin-top: 20px;">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
@endsection
