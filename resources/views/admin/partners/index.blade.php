@extends('layouts.app')

@section('title', __('Partners'))
@section('page_header', __('Partners'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .prt-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .prt-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .prt-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .prt-kpi-label {
        color: var(--text-secondary);
        font-size: 0.84rem;
        margin: 0 0 4px;
    }
    .prt-kpi-value {
        margin: 0;
        font-family: var(--font-title);
        font-size: 1.45rem;
        font-weight: 700;
    }
    .prt-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }
    .prt-filter-pills {
        display: inline-flex;
        gap: 5px;
        padding: 4px;
        background: var(--bg-hover, rgba(255,255,255,0.04));
        border: 1px solid var(--border-color);
        border-radius: 10px;
        flex-wrap: wrap;
    }
    .prt-filter-pill {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        transition: all 0.15s;
    }
    .prt-filter-pill:hover {
        color: var(--text-primary);
    }
    .prt-filter-pill.active {
        background: var(--color-primary);
        color: #fff;
    }
    .prt-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }
    .prt-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .prt-search-input {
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
    .prt-search-input:focus {
        border-color: var(--color-primary);
    }
    .prt-table th {
        white-space: nowrap;
        font-size: 0.8rem;
    }
    .prt-table td {
        vertical-align: middle;
    }
</style>
@endsection

@section('content')
    <!-- Summary KPI Cards -->
    <div class="prt-kpi-grid">
        <div class="prt-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p class="prt-kpi-label">{{ __('Total Partners') }}</p>
                <h3 class="prt-kpi-value">{{ $stats['total_partners'] }}</h3>
            </div>
            <div class="prt-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-team-line"></i>
            </div>
        </div>

        <div class="prt-kpi-card" style="border-top: 3px solid #8b5cf6;">
            <div>
                <p class="prt-kpi-label">{{ __('Shared Projects') }}</p>
                <h3 class="prt-kpi-value" style="color: #8b5cf6;">{{ $stats['total_projects'] }}</h3>
            </div>
            <div class="prt-kpi-icon" style="background: rgba(139, 92, 246, 0.14); color: #8b5cf6;">
                <i class="ri-briefcase-4-line"></i>
            </div>
        </div>

        <div class="prt-kpi-card" style="border-top: 3px solid var(--green);">
            <div>
                <p class="prt-kpi-label">{{ __('Total Sales Income') }}</p>
                <h3 class="prt-kpi-value" style="color: var(--green);">{{ number_format($stats['total_sales'], 2) }}</h3>
            </div>
            <div class="prt-kpi-icon" style="background: rgba(34, 197, 94, 0.12); color: var(--green);">
                <i class="ri-funds-line"></i>
            </div>
        </div>

        <div class="prt-kpi-card" style="border-top: 3px solid {{ $stats['total_remaining'] > 0 ? 'var(--orange)' : 'var(--green)' }};">
            <div>
                <p class="prt-kpi-label">{{ __('Remaining') }}</p>
                <h3 class="prt-kpi-value" style="color: {{ $stats['total_remaining'] > 0 ? 'var(--orange)' : 'var(--green)' }};">{{ number_format($stats['total_remaining'], 2) }}</h3>
            </div>
            <div class="prt-kpi-icon" style="background: {{ $stats['total_remaining'] > 0 ? 'rgba(245, 158, 11, 0.14)' : 'rgba(34, 197, 94, 0.12)' }}; color: {{ $stats['total_remaining'] > 0 ? 'var(--orange)' : 'var(--green)' }};">
                <i class="ri-hourglass-line"></i>
            </div>
        </div>
    </div>

    <!-- Partners Directory Card -->
    <div class="card">
        <div class="prt-toolbar">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('All Partners') }}</h3>
                <div class="prt-filter-pills">
                    <a href="{{ route('admin.partners.index', array_filter(['q' => $search])) }}" class="prt-filter-pill {{ $filter === 'all' ? 'active' : '' }}">
                        {{ __('All') }}
                    </a>
                    <a href="{{ route('admin.partners.index', array_filter(['filter' => 'with_projects', 'q' => $search])) }}" class="prt-filter-pill {{ $filter === 'with_projects' ? 'active' : '' }}">
                        {{ __('Has Projects') }}
                    </a>
                    <a href="{{ route('admin.partners.index', array_filter(['filter' => 'with_remaining', 'q' => $search])) }}" class="prt-filter-pill {{ $filter === 'with_remaining' ? 'active' : '' }}">
                        {{ __('Has Remaining') }}
                    </a>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="{{ route('admin.partners.index') }}" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    @if($filter !== 'all')
                        <input type="hidden" name="filter" value="{{ $filter }}">
                    @endif
                    <div class="prt-search-wrap">
                        <i class="ri-search-line"></i>
                        <input type="text" name="q" value="{{ $search }}" class="prt-search-input" placeholder="{{ __('Search partner...') }}">
                    </div>
                    <button type="submit" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                        <i class="ri-search-line"></i>
                    </button>
                </form>

                <a href="{{ route('admin.partners.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="ri-user-add-line"></i>
                    <span>{{ __('Add Partner') }}</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table prt-table">
                <thead>
                    <tr>
                        <th>{{ __('Partner') }}</th>
                        <th>{{ __('Portal Account') }}</th>
                        <th style="text-align: center;">{{ __('Projects') }}</th>
                        <th style="text-align: center;">{{ __('Sales & Partner Net') }}</th>
                        <th style="text-align: center;">{{ __('Paid & Remaining') }}</th>
                        <th style="text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partners as $partner)
                        @php
                            $salesTotal = $partner->projects->sum('total_sales');
                            $partnerNet = $partner->projects->sum('partner_net');
                            $paidTotal = $partner->projects->sum('installments_paid');
                            $remainingTotal = $partner->projects->sum('installments_remaining');
                            $unreadMsgs = $partner->projects->flatMap->messages->where('sender', 'partner')->whereNull('read_at')->count();
                            $firstProject = $partner->projects->first();
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="user-avatar" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                                        {{ mb_strtoupper(mb_substr($partner->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.partners.show', $partner) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none;">
                                            {{ $partner->name }}
                                        </a>
                                        <div style="font-size: 0.78rem; color: var(--text-secondary);">
                                            <i class="ri-phone-line"></i> {{ $partner->phone ?: '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                    <code style="background: rgba(0, 158, 253, 0.08); color: var(--color-primary-light); padding: 2px 8px; border-radius: 6px; font-size: 0.8rem;">
                                        {{ '@' . $partner->username }}
                                    </code>
                                    <span class="badge badge-present" style="font-size: 0.72rem; padding: 2px 7px;">
                                        <i class="ri-shield-check-line"></i> {{ __('Active Account') }}
                                    </span>
                                </div>
                            </td>

                            <td style="text-align: center;">
                                <span class="badge badge-secondary" style="font-size: 0.8rem;">
                                    <i class="ri-briefcase-4-line"></i> {{ $partner->projects_count }}
                                </span>
                            </td>

                            <td style="text-align: center;">
                                <div style="font-weight: 700; color: var(--color-primary-light);">{{ number_format($salesTotal, 2) }}</div>
                                <div style="font-size: 0.75rem; color: var(--green);">{{ __('Net') }}: {{ number_format($partnerNet, 2) }}</div>
                            </td>

                            <td style="text-align: center;">
                                <div style="font-weight: 600; color: var(--green); font-size: 0.88rem;">{{ __('Paid:') }} {{ number_format($paidTotal, 2) }}</div>
                                <div style="font-size: 0.76rem; font-weight: 700; color: {{ $remainingTotal > 0 ? 'var(--orange)' : 'var(--text-secondary)' }};">
                                    {{ __('Remaining') }}: {{ number_format($remainingTotal, 2) }}
                                </div>
                            </td>

                            <td style="text-align: center;">
                                <div style="display: inline-flex; justify-content: center; gap: 6px; align-items: center;">
                                    @if($firstProject)
                                        <a href="{{ route('admin.partner-messages.index', ['project' => $firstProject->id]) }}" class="btn btn-icon btn-secondary" style="position: relative; text-decoration: none;" title="{{ __('Messages') }}">
                                            <i class="ri-chat-3-line"></i>
                                            @if($unreadMsgs > 0)
                                                <span class="unread-dot" style="position: absolute; top: -5px; inset-inline-end: -5px; font-size: 0.65rem;">{{ $unreadMsgs }}</span>
                                            @endif
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.partners.show', $partner) }}" class="btn btn-icon btn-primary" title="{{ __('View Profile & Projects') }}" style="text-decoration: none;">
                                        <i class="ri-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-icon btn-secondary" title="{{ __('Edit Partner') }}" style="text-decoration: none;">
                                        <i class="ri-edit-2-line"></i>
                                    </a>
                                    <form id="delete-partner-{{ $partner->id }}" action="{{ route('admin.partners.destroy', $partner) }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon" title="{{ __('Delete') }}" onclick="showGlobalConfirmPopup('delete-partner-{{ $partner->id }}', '{{ __('Are you sure you want to delete this partner?') }}')">
                                            <i class="ri-delete-bin-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 44px 20px; color: var(--text-secondary);">
                                <i class="ri-team-line" style="font-size: 2.8rem; opacity: 0.45; display: block; margin-bottom: 10px;"></i>
                                {{ __('No partners found matching your criteria.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($partners->hasPages())
            <div style="margin-top: 20px;">
                {{ $partners->links() }}
            </div>
        @endif
    </div>
@endsection
