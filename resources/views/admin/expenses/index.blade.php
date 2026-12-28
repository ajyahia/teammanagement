@extends('layouts.app')

@section('title', __('Manage Expenses'))
@section('page_header', __('Expenses'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .exp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .exp-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .exp-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .exp-kpi-label {
        color: var(--text-secondary);
        font-size: 0.84rem;
        margin: 0 0 4px;
    }
    .exp-kpi-value {
        margin: 0;
        font-family: var(--font-title);
        font-size: 1.45rem;
        font-weight: 700;
    }
    .exp-filters {
        display: flex;
        gap: 12px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .exp-filters .form-group {
        margin-bottom: 0;
    }
    .exp-filters .form-control {
        min-width: 140px;
    }
    .exp-months {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 10px;
    }
    .exp-month {
        display: block;
        padding: 12px 14px;
        border-radius: var(--radius-md);
        text-decoration: none;
        color: inherit;
        background: var(--bg-hover, rgba(255,255,255,0.02));
        border: 1px solid var(--border-color);
        transition: all 0.15s;
    }
    .exp-month:hover {
        border-color: rgba(239, 68, 68, 0.35);
        transform: translateY(-1px);
    }
    .exp-month.is-active {
        border-color: var(--red);
        background: rgba(239, 68, 68, 0.1);
    }
    .exp-month .name {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }
    .exp-month .amount {
        font-weight: 700;
        font-size: 0.98rem;
        font-variant-numeric: tabular-nums;
    }
    .exp-month .amount.is-zero {
        color: var(--text-secondary);
        font-weight: 500;
    }
    .exp-month .bar {
        height: 4px;
        border-radius: 999px;
        background: var(--border-color);
        margin-top: 8px;
        overflow: hidden;
    }
    .exp-month .bar span {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, var(--orange), var(--red));
        border-radius: 999px;
    }
    .exp-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }
    .exp-pills {
        display: inline-flex;
        gap: 5px;
        padding: 4px;
        background: var(--bg-hover, rgba(255,255,255,0.04));
        border: 1px solid var(--border-color);
        border-radius: 10px;
    }
    .exp-pill {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
    }
    .exp-pill:hover { color: var(--text-primary); }
    .exp-pill.active { background: var(--color-primary); color: #fff; }
    .exp-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }
    .exp-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .exp-search-input {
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
    .exp-search-input:focus { border-color: var(--color-primary); }
    .exp-table th { white-space: nowrap; font-size: 0.8rem; }
    .exp-table td { vertical-align: middle; }
    @media (max-width: 1100px) { .exp-months { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 700px) { .exp-months { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
@endsection

@section('content')
    @php $maxMonth = max($monthlyTotals) ?: 1; @endphp

    <!-- Top KPI Cards -->
    <div class="exp-kpi-grid">
        <div class="exp-kpi-card" style="border-top: 3px solid var(--red);">
            <div>
                <p class="exp-kpi-label">{{ __('Spent in year') }} {{ $year }}</p>
                <h3 class="exp-kpi-value" style="color: var(--red);">{{ number_format($yearTotal, 2) }}</h3>
            </div>
            <div class="exp-kpi-icon" style="background: rgba(239, 68, 68, 0.12); color: var(--red);">
                <i class="ri-money-dollar-circle-line"></i>
            </div>
        </div>

        <div class="exp-kpi-card" style="border-top: 3px solid var(--orange);">
            <div>
                @if($month)
                    <p class="exp-kpi-label">{{ __('Spent in') }} {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</p>
                    <h3 class="exp-kpi-value" style="color: var(--orange);">{{ number_format($monthTotal, 2) }}</h3>
                @else
                    <p class="exp-kpi-label">{{ __('Monthly Average') }}</p>
                    <h3 class="exp-kpi-value" style="color: var(--orange);">{{ number_format($avgMonthly, 2) }}</h3>
                @endif
            </div>
            <div class="exp-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: var(--orange);">
                <i class="ri-calendar-event-line"></i>
            </div>
        </div>

        <div class="exp-kpi-card" style="border-top: 3px solid #8b5cf6;">
            <div>
                <p class="exp-kpi-label">{{ __('Project Expenses') }}</p>
                <h3 class="exp-kpi-value" style="color: #8b5cf6;">{{ number_format((float) $projectExpensesTotal, 2) }}</h3>
            </div>
            <div class="exp-kpi-icon" style="background: rgba(139, 92, 246, 0.14); color: #8b5cf6;">
                <i class="ri-briefcase-4-line"></i>
            </div>
        </div>

        <div class="exp-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p class="exp-kpi-label">{{ __('Total Records') }}</p>
                <h3 class="exp-kpi-value">{{ $filteredCount }}</h3>
            </div>
            <div class="exp-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-file-list-3-line"></i>
            </div>
        </div>
    </div>

    <!-- Year & 12-Month Breakdown Card -->
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 18px;">
            <div>
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Monthly Breakdown') }} ({{ $year }})</h3>
                <p style="color: var(--text-secondary); font-size: 0.84rem; margin: 4px 0 0;">{{ __('Click any month to filter expenses') }}</p>
            </div>

            <div style="display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="{{ route('admin.expenses.index') }}" class="exp-filters">
                    @if($type !== 'all')<input type="hidden" name="type" value="{{ $type }}">@endif
                    @if($search !== '')<input type="hidden" name="q" value="{{ $search }}">@endif
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.78rem;">{{ __('Year') }}</label>
                        <select name="year" class="form-control" onchange="this.form.submit()">
                            @foreach($years as $y)
                                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-size: 0.78rem;">{{ __('Month') }}</label>
                        <select name="month" class="form-control" onchange="this.form.submit()">
                            <option value="">{{ __('All year') }}</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ \Carbon\Carbon::create($year, $m, 1)->translatedFormat('F') }}</option>
                            @endfor
                        </select>
                    </div>
                </form>

                <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; height: 42px;">
                    <i class="ri-add-line"></i>
                    <span>{{ __('Add Expense') }}</span>
                </a>
            </div>
        </div>

        <div class="exp-months">
            @foreach($monthlyTotals as $m => $total)
                @php
                    $isActiveMonth = ($m == $month);
                    $monthParams = array_filter([
                        'year' => $year,
                        'month' => $isActiveMonth ? null : $m,
                        'type' => $type !== 'all' ? $type : null,
                        'q' => $search !== '' ? $search : null,
                    ]);
                @endphp
                <a href="{{ route('admin.expenses.index', $monthParams) }}" class="exp-month {{ $isActiveMonth ? 'is-active' : '' }}">
                    <div class="name">{{ \Carbon\Carbon::create($year, $m, 1)->translatedFormat('F') }}</div>
                    <div class="amount {{ $total == 0 ? 'is-zero' : '' }}">{{ number_format($total, 2) }}</div>
                    <div class="bar"><span style="width: {{ round($total / $maxMonth * 100) }}%;"></span></div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Expenses List Card -->
    <div class="card">
        <div class="exp-toolbar">
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <h4 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Expenses Log') }}</h4>
                <div class="exp-pills">
                    <a href="{{ route('admin.expenses.index', array_filter(['year' => $year, 'month' => $month, 'q' => $search])) }}" class="exp-pill {{ $type === 'all' ? 'active' : '' }}">
                        {{ __('All') }}
                    </a>
                    <a href="{{ route('admin.expenses.index', array_filter(['year' => $year, 'month' => $month, 'type' => 'general', 'q' => $search])) }}" class="exp-pill {{ $type === 'general' ? 'active' : '' }}">
                        {{ __('General') }}
                    </a>
                    <a href="{{ route('admin.expenses.index', array_filter(['year' => $year, 'month' => $month, 'type' => 'project', 'q' => $search])) }}" class="exp-pill {{ $type === 'project' ? 'active' : '' }}">
                        {{ __('Projects') }}
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.expenses.index') }}" style="display: flex; align-items: center; gap: 8px;">
                <input type="hidden" name="year" value="{{ $year }}">
                @if($month)<input type="hidden" name="month" value="{{ $month }}">@endif
                @if($type !== 'all')<input type="hidden" name="type" value="{{ $type }}">@endif
                <div class="exp-search-wrap">
                    <i class="ri-search-line"></i>
                    <input type="text" name="q" value="{{ $search }}" class="exp-search-input" placeholder="{{ __('Search expense...') }}">
                </div>
                <button type="submit" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                    <i class="ri-search-line"></i>
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="data-table exp-table">
                <thead>
                    <tr>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Notes') }}</th>
                        <th style="text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td><strong style="color: var(--text-primary);">{{ $expense->title }}</strong></td>
                            <td>
                                @if($expense->project)
                                    <span class="badge" style="background: rgba(139, 92, 246, 0.14); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.3); font-size: 0.75rem;">
                                        <i class="ri-briefcase-4-line"></i>
                                        {{ $expense->project->client?->name ?? '' }}@if($expense->project->service) — {{ $expense->project->service->name }}@endif
                                    </span>
                                @else
                                    <span class="badge badge-secondary" style="font-size: 0.75rem;">{{ __('General') }}</span>
                                @endif
                            </td>
                            <td style="font-weight: 700; color: var(--red); font-variant-numeric: tabular-nums;">
                                -{{ number_format($expense->amount, 2) }}
                            </td>
                            <td style="color: var(--text-secondary); font-size: 0.9rem;">
                                {{ $expense->expense_date->format('Y-m-d') }}
                            </td>
                            <td style="color: var(--text-secondary); font-size: 0.88rem; max-width: 260px;">
                                {{ $expense->notes ?: '—' }}
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; justify-content: center; gap: 6px;">
                                    <a href="{{ route('admin.expenses.edit', $expense->id) }}" class="btn btn-icon btn-secondary" title="{{ __('Edit') }}" style="text-decoration: none;">
                                        <i class="ri-edit-2-line"></i>
                                    </a>
                                    <form id="delete-expense-form-{{ $expense->id }}" action="{{ route('admin.expenses.destroy', $expense->id) }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon" title="{{ __('Delete') }}" onclick="showGlobalConfirmPopup('delete-expense-form-{{ $expense->id }}', '{{ __('Are you sure you want to delete this expense?') }}')">
                                            <i class="ri-delete-bin-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 44px 20px;">
                                <i class="ri-money-dollar-circle-line" style="font-size: 2.8rem; color: var(--text-secondary); opacity: 0.45; margin-bottom: 10px; display: block;"></i>
                                <p style="color: var(--text-secondary); margin: 0;">{{ __('No expenses found.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($expenses->hasPages())
            <div style="margin-top: 20px;">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>
@endsection
