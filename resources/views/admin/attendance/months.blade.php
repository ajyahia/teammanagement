@extends('layouts.app')

@section('title', __('Monthly Summary'))
@section('page_header', __('Monthly Summary'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .att-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .att-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .att-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .att-kpi-label {
        color: var(--text-secondary);
        font-size: 0.84rem;
        margin: 0 0 4px;
    }
    .att-kpi-value {
        margin: 0;
        font-family: var(--font-title);
        font-size: 1.45rem;
        font-weight: 700;
    }
    .att-kpi-sub {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-top: 2px;
    }
    .att-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }
    .att-search-wrap {
        position: relative;
        width: 260px;
        max-width: 100%;
    }
    .att-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .att-search-input {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 12px;
        padding-inline-start: 36px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        background: var(--bg-hover, rgba(255,255,255,0.04));
        color: var(--text-primary);
        font-size: 0.88rem;
        outline: none;
    }
    .att-search-input:focus {
        border-color: var(--color-primary);
    }
    .att-num-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
    }
    .att-num-muted {
        background: rgba(255,255,255,0.04);
        color: var(--text-secondary);
    }
    .att-table th {
        white-space: nowrap;
        font-size: 0.8rem;
    }
    .att-table td {
        vertical-align: middle;
    }
</style>
@endsection

@section('content')
    @php
        $summaryCol = collect($summaries);
        $totalEmployees = $employees->count();
        $eligibleCount = $summaryCol->where('commitment_eligible', true)->count();
        $totalAbsent = $summaryCol->sum('absent');
        $totalVacation = $summaryCol->sum('vacation');
        $totalDeductibleDays = $summaryCol->sum('deductible_days');
        $totalLate = $summaryCol->sum('late');
        $totalOvertimeCredit = $summaryCol->sum('overtime_credit_hours');
        $totalHolidayWork = $summaryCol->sum('holiday_work');
    @endphp

    <!-- Top Filter Bar -->
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Employee Monthly Metrics') }}</h3>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin: 4px 0 0;">
                    {{ __('Summarizing logs for') }}:
                    <strong style="color: var(--color-primary-light);">{{ __(date('F', mktime(0, 0, 0, (int) $month, 10))) }} {{ $year }}</strong>
                    &bull; {{ __('Standard Working Days') }}: <strong>26 {{ __('Days') }}</strong>
                </p>
            </div>
            
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="/admin/attendance/months" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <!-- Month Custom Dropdown -->
                    <div class="custom-dropdown" id="dropdown-month" style="width: 155px;">
                        <div class="dropdown-trigger">
                            <span class="selected-text">{{ __(date('F', mktime(0, 0, 0, (int) $month, 10))) }}</span>
                            <i class="ri-arrow-down-s-line"></i>
                        </div>
                        <div class="dropdown-menu" style="max-height: 250px; overflow-y: auto;">
                            @for($m = 1; $m <= 12; $m++)
                                @php
                                    $mVal = sprintf('%02d', $m);
                                    $mText = __(date('F', mktime(0, 0, 0, $m, 10)));
                                @endphp
                                <div class="dropdown-item {{ $month == $mVal ? 'selected' : '' }}" data-value="{{ $mVal }}">{{ $mText }}</div>
                            @endfor
                        </div>
                        <input type="hidden" name="month" class="dropdown-value-input" value="{{ $month }}">
                    </div>

                    <!-- Year Custom Dropdown -->
                    <div class="custom-dropdown" id="dropdown-year" style="width: 110px;">
                        <div class="dropdown-trigger">
                            <span class="selected-text">{{ $year }}</span>
                            <i class="ri-arrow-down-s-line"></i>
                        </div>
                        <div class="dropdown-menu" style="max-height: 250px; overflow-y: auto;">
                            @for($y = date('Y') - 5; $y <= date('Y') + 1; $y++)
                                <div class="dropdown-item {{ $year == $y ? 'selected' : '' }}" data-value="{{ $y }}">{{ $y }}</div>
                            @endfor
                        </div>
                        <input type="hidden" name="year" class="dropdown-value-input" value="{{ $year }}">
                    </div>

                    <button type="submit" class="btn btn-primary" style="padding: 9px 16px;">
                        <i class="ri-filter-line"></i>
                        <span>{{ __('Filter') }}</span>
                    </button>
                </form>

                <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary" style="padding: 9px 14px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                    <i class="ri-calendar-check-line"></i>
                    <span>{{ __('Daily Attendance') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Monthly KPI Summary Cards -->
    <div class="att-kpi-grid">
        <div class="att-kpi-card" style="border-top: 3px solid var(--green);">
            <div>
                <p class="att-kpi-label">{{ __('Commitment Bonus 5%') }}</p>
                <h3 class="att-kpi-value" style="color: var(--green);">{{ $eligibleCount }} / {{ $totalEmployees }}</h3>
                <div class="att-kpi-sub">{{ __('Eligible employees this month') }}</div>
            </div>
            <div class="att-kpi-icon" style="background: rgba(34, 197, 94, 0.12); color: var(--green);">
                <i class="ri-award-line"></i>
            </div>
        </div>

        <div class="att-kpi-card" style="border-top: 3px solid var(--red);">
            <div>
                <p class="att-kpi-label">{{ __('Total Deductible Days') }}</p>
                <h3 class="att-kpi-value" style="color: {{ $totalDeductibleDays > 0 ? 'var(--red)' : 'var(--text-primary)' }};">{{ $totalDeductibleDays }} {{ __('Days') }}</h3>
                <div class="att-kpi-sub">{{ __('Absent') }}: {{ $totalAbsent }} &bull; {{ __('Vacation') }}: {{ $totalVacation }}</div>
            </div>
            <div class="att-kpi-icon" style="background: rgba(239, 68, 68, 0.12); color: var(--red);">
                <i class="ri-calendar-close-line"></i>
            </div>
        </div>

        <div class="att-kpi-card" style="border-top: 3px solid var(--orange);">
            <div>
                <p class="att-kpi-label">{{ __('Late Days') }}</p>
                <h3 class="att-kpi-value" style="color: {{ $totalLate > 0 ? 'var(--orange)' : 'var(--text-primary)' }};">{{ $totalLate }}</h3>
                <div class="att-kpi-sub">{{ __('Unexcused lateness recorded') }}</div>
            </div>
            <div class="att-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: var(--orange);">
                <i class="ri-alarm-warning-line"></i>
            </div>
        </div>

        <div class="att-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p class="att-kpi-label">{{ __('Overtime & Holiday Work') }}</p>
                <h3 class="att-kpi-value" style="color: var(--color-primary-light);">{{ $totalOvertimeCredit }} {{ __('Hrs') }}</h3>
                <div class="att-kpi-sub">{{ __('Holiday Work') }} (×2): {{ $totalHolidayWork }} {{ __('Days') }}</div>
            </div>
            <div class="att-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-flashlight-line"></i>
            </div>
        </div>
    </div>

    <!-- Employees Monthly Attendance Table -->
    <div class="card">
        <div class="att-toolbar">
            <h4 style="margin: 0; font-family: var(--font-title); font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="ri-team-line" style="color: var(--color-primary);"></i>
                <span>{{ __('Employees Attendance Breakdown') }}</span>
            </h4>
            <div class="att-search-wrap">
                <i class="ri-search-line"></i>
                <input type="text" id="empSearchInput" class="att-search-input" placeholder="{{ __('Search employee...') }}">
            </div>
        </div>

        @if($employees->count() > 0)
            <div class="table-responsive">
                <table class="data-table att-table" id="monthlyAttTable">
                    <thead>
                        <tr>
                            <th>{{ __('Employee') }}</th>
                            <th style="text-align: center;">{{ __('Present') }}</th>
                            <th style="text-align: center;">{{ __('Absent') }}</th>
                            <th style="text-align: center;">{{ __('Vacation') }}</th>
                            <th style="text-align: center;">{{ __('Excused') }}</th>
                            <th style="text-align: center;">{{ __('Late') }}</th>
                            <th style="text-align: center;">{{ __('Deductible Days') }}</th>
                            <th style="text-align: center;">{{ __('Extra / Overtime') }}</th>
                            <th style="text-align: center;">{{ __('Commitment 5%') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                            @php
                                $sum = $summaries[$emp->id];
                            @endphp
                            <tr data-search="{{ mb_strtolower($emp->name . ' ' . ($emp->job_title ?? '')) }}">
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="user-avatar" style="width: 38px; height: 38px; font-size: 0.95rem; flex-shrink: 0;">
                                            {{ mb_strtoupper(mb_substr($emp->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--text-primary);">{{ $emp->name }}</div>
                                            <div style="font-size: 0.78rem; color: var(--text-secondary);">{{ $emp->job_title ?: '-' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td style="text-align: center;">
                                    <span class="att-num-pill" style="background: rgba(34,197,94,0.14); color: #22c55e;">{{ $sum['present'] }}</span>
                                </td>

                                <td style="text-align: center;">
                                    <span class="att-num-pill {{ $sum['absent'] > 0 ? '' : 'att-num-muted' }}" style="{{ $sum['absent'] > 0 ? 'background: rgba(239,68,68,0.14); color: #ef4444;' : '' }}">
                                        {{ $sum['absent'] }}
                                    </span>
                                </td>

                                <td style="text-align: center;">
                                    <span class="att-num-pill {{ $sum['vacation'] > 0 ? '' : 'att-num-muted' }}" style="{{ $sum['vacation'] > 0 ? 'background: rgba(245,158,11,0.14); color: var(--orange);' : '' }}">
                                        {{ $sum['vacation'] }}
                                    </span>
                                </td>

                                <td style="text-align: center;">
                                    <span class="att-num-pill {{ $sum['excused'] > 0 ? '' : 'att-num-muted' }}" style="{{ $sum['excused'] > 0 ? 'background: rgba(0,158,253,0.14); color: var(--color-primary-light);' : '' }}">
                                        {{ $sum['excused'] }}
                                    </span>
                                </td>

                                <td style="text-align: center;">
                                    <span class="att-num-pill {{ $sum['late'] > 0 ? '' : 'att-num-muted' }}" style="{{ $sum['late'] > 0 ? 'background: rgba(245,158,11,0.18); color: var(--orange);' : '' }}">
                                        {{ $sum['late'] }}
                                    </span>
                                </td>

                                <td style="text-align: center;">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 2px;">
                                        <span class="att-num-pill {{ $sum['deductible_days'] > 0 ? '' : 'att-num-muted' }}" style="{{ $sum['deductible_days'] > 0 ? 'background: rgba(239,68,68,0.16); color: #ef4444;' : '' }}">
                                            {{ $sum['deductible_days'] }} / 26
                                        </span>
                                        @if($sum['no_deduction_days'] > 0)
                                            <span style="font-size: 0.7rem; color: #22c55e;">{{ $sum['no_deduction_days'] }} {{ __('No Deduction') }}</span>
                                        @endif
                                    </div>
                                </td>

                                <td style="text-align: center;">
                                    @if($sum['overtime_credit_hours'] > 0 || $sum['holiday_work'] > 0)
                                        <div style="display: inline-flex; flex-direction: column; gap: 4px; align-items: center;">
                                            @if($sum['overtime_credit_hours'] > 0)
                                                <span class="badge" style="background: rgba(0,158,253,0.12); color: var(--color-primary-light); font-size: 0.74rem;">
                                                    <i class="ri-time-line"></i> {{ $sum['overtime_credit_hours'] }} {{ __('Hrs') }}
                                                </span>
                                            @endif
                                            @if($sum['holiday_work'] > 0)
                                                <span class="badge badge-vacation" style="font-size: 0.74rem;">
                                                    <i class="ri-flashlight-line"></i> {{ $sum['holiday_work'] }}d ×2
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: var(--text-secondary); font-size: 0.85rem;">-</span>
                                    @endif
                                </td>

                                <td style="text-align: center;">
                                    @if($sum['commitment_eligible'])
                                        <span class="badge" style="background: rgba(34,197,94,0.14); color: #22c55e; border: 1px solid rgba(34,197,94,0.3); font-size: 0.76rem; font-weight: 700;">
                                            <i class="ri-award-fill"></i> {{ __('Eligible') }}
                                        </span>
                                    @else
                                        <span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-secondary); font-size: 0.76rem;">
                                            <i class="ri-close-line"></i> {{ __('Not Eligible') }}
                                        </span>
                                    @endif
                                </td>

                                <td style="text-align: center;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        <a href="/admin/attendance/details/{{ $emp->id }}/{{ $month }}/{{ $year }}" class="btn btn-secondary btn-icon" title="{{ __('Weekly Calendar View') }}" style="text-decoration: none;">
                                            <i class="ri-calendar-todo-fill"></i>
                                        </a>
                                        <a href="/admin/salaries/{{ $emp->id }}/details?month={{ $month }}&year={{ $year }}" class="btn btn-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25); text-decoration: none;" title="{{ __('Salary Details') }}">
                                            <i class="ri-money-dollar-circle-line"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; color: var(--text-secondary);">
                <i class="ri-user-unfollow-line" style="font-size: 3rem; opacity: 0.45; display: block; margin-bottom: 10px;"></i>
                <p style="margin: 0;">{{ __('No active employees found for this month.') }}</p>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const search = document.getElementById('empSearchInput');
        const rows = document.querySelectorAll('#monthlyAttTable tbody tr');
        if (search) {
            search.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                rows.forEach(function (tr) {
                    const hay = tr.getAttribute('data-search') || '';
                    tr.style.display = hay.includes(q) ? '' : 'none';
                });
            });
        }
    });
</script>
@endsection
