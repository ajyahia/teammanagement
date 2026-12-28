@extends('layouts.app')

@section('title', __('Monthly Salaries'))
@section('page_header', __('Monthly Salaries'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .sal-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .sal-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .sal-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .sal-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .sal-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 18px 22px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .sal-card:hover {
        border-color: rgba(50, 138, 241, 0.3);
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.2);
    }
    .sal-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--border-color);
    }
    .sal-emp-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .sal-card-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sal-metrics-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
    }
    .sal-metric-box {
        background: var(--bg-hover, rgba(255, 255, 255, 0.03));
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .sal-metric-box.is-advance {
        background: rgba(245, 158, 11, 0.08);
        border-color: rgba(245, 158, 11, 0.35);
    }
    .sal-metric-box.is-net {
        background: rgba(0, 158, 253, 0.08);
        border-color: rgba(0, 158, 253, 0.3);
    }
    .sal-metric-label {
        font-size: 0.78rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .sal-metric-value {
        font-family: var(--font-title);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .sal-metric-sub {
        font-size: 0.72rem;
        color: var(--text-secondary);
    }
    @media (max-width: 992px) {
        .sal-metrics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .sal-metric-box.is-net {
            grid-column: 1 / -1;
        }
    }
    @media (max-width: 520px) {
        .sal-metrics-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Monthly Salaries Calculation') }}</h3>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 4px; margin-bottom: 0;">
                    {{ __('Expected Working Days for this month') }}: <strong>{{ $expectedWorkingDays }} {{ __('Days') }}</strong> &bull; 
                    <strong>{{ __(date('F', mktime(0, 0, 0, $month, 10))) }} {{ $year }}</strong>
                </p>
            </div>
            
            <form method="GET" action="/admin/salaries" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <!-- Month Custom Dropdown -->
                <div class="custom-dropdown" id="dropdown-month" style="width: 160px;">
                    <div class="dropdown-trigger">
                        <span class="selected-text">{{ __(date('F', mktime(0, 0, 0, $month, 10))) }}</span>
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
                        @for($y = date('Y') - 5; $y <= date('Y'); $y++)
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
        </div>
    </div>

    @php
        $reportsCol = collect($reports);
        // Card 1: Total monthly salaries payable (base - deductions + bonuses, BEFORE subtracting advances)
        $totalSalaries = $reportsCol->sum(fn($r) => (float) $r['base_salary'] - (float) ($r['deductions_without_advances'] ?? 0) + (float) $r['total_bonuses']);
        // Card 2: Total advances already handed out this month
        $totalAdvances = $reportsCol->sum(fn($r) => (float) ($r['advances'] ?? 0));
        // Card 3: Total actually paid out so far (all advances + paid final salaries)
        $paidFinalSalaries = $reportsCol->where('is_paid', true)->sum('net_salary');
        $totalPaidOut = $totalAdvances + $paidFinalSalaries;
        // Card 4: Remaining left to pay (unpaid net salaries = totalSalaries - totalPaidOut)
        $totalRemaining = $reportsCol->where('is_paid', false)->sum('net_salary');
    @endphp

    <!-- Summary KPI Cards -->
    <div class="sal-kpi-grid">
        <div class="sal-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p style="color: var(--text-secondary); margin: 0 0 4px; font-size: 0.85rem;">{{ __('Total Salaries') }}</p>
                <h3 style="margin: 0; color: var(--text-primary); font-family: var(--font-title); font-size: 1.45rem;">{{ number_format($totalSalaries, 2) }}</h3>
                <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 2px;">{{ __('After deductions & bonuses') }}</div>
            </div>
            <div class="sal-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-wallet-3-line"></i>
            </div>
        </div>

        <div class="sal-kpi-card" style="border-top: 3px solid var(--orange);">
            <div>
                <p style="color: var(--text-secondary); margin: 0 0 4px; font-size: 0.85rem;">{{ __('Total Advances') }}</p>
                <h3 style="margin: 0; color: var(--orange); font-family: var(--font-title); font-size: 1.45rem;">{{ number_format($totalAdvances, 2) }}</h3>
                <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 2px;">{{ __('Paid in advance') }}</div>
            </div>
            <div class="sal-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: var(--orange);">
                <i class="ri-hand-coin-line"></i>
            </div>
        </div>

        <div class="sal-kpi-card" style="border-top: 3px solid var(--green);">
            <div>
                <p style="color: var(--text-secondary); margin: 0 0 4px; font-size: 0.85rem;">{{ __('Total Paid') }}</p>
                <h3 style="margin: 0; color: var(--green); font-family: var(--font-title); font-size: 1.45rem;">{{ number_format($totalPaidOut, 2) }}</h3>
                <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 2px;">{{ __('Advances + paid salaries') }}</div>
            </div>
            <div class="sal-kpi-icon" style="background: rgba(34, 197, 94, 0.12); color: var(--green);">
                <i class="ri-checkbox-circle-line"></i>
            </div>
        </div>

        <div class="sal-kpi-card" style="border-top: 3px solid var(--red);">
            <div>
                <p style="color: var(--text-secondary); margin: 0 0 4px; font-size: 0.85rem;">{{ __('Total Unpaid (Due)') }}</p>
                <h3 style="margin: 0; color: var(--red); font-family: var(--font-title); font-size: 1.45rem;">{{ number_format($totalRemaining, 2) }}</h3>
                <div style="font-size: 0.72rem; color: var(--text-secondary); margin-top: 2px;">{{ __('Remaining to pay') }}</div>
            </div>
            <div class="sal-kpi-icon" style="background: rgba(239, 68, 68, 0.12); color: var(--red);">
                <i class="ri-time-line"></i>
            </div>
        </div>
    </div>

    <!-- Employee Salary Cards -->
    <div class="sal-list">
        @forelse($reports as $r)
            @php
                $emp = $r['employee'];
                $advances = (float) ($r['advances'] ?? 0);
                $deductionsWithoutAdvances = (float) ($r['deductions_without_advances'] ?? 0);
                $absentDeduction = (float) ($r['absent_deduction'] ?? 0);
                $deductibleDays = (float) ($r['deductible_days'] ?? 0);
                $commitmentBonus = (float) ($r['commitment_bonus'] ?? 0);
                $holidayWorkBonus = (float) ($r['holiday_work_bonus'] ?? 0);
                $holidayWorkDays = (int) ($r['holiday_work_days'] ?? 0);
                $overtimeCredit = (float) ($r['overtime_credit_hours'] ?? 0);
            @endphp
            <div class="sal-card">
                <div class="sal-card-top">
                    <div class="sal-emp-info">
                        <div class="user-avatar" style="width: 44px; height: 44px; font-size: 1.1rem; flex-shrink: 0;">
                            {{ mb_strtoupper(mb_substr($emp->name, 0, 1)) }}
                        </div>
                        <div style="min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <h4 style="margin: 0; font-family: var(--font-title); font-weight: 700; font-size: 1.05rem;">{{ $emp->name }}</h4>
                                @if($advances > 0)
                                    <span class="badge" style="background: rgba(245, 158, 11, 0.16); color: var(--orange); border: 1px solid rgba(245, 158, 11, 0.35); font-size: 0.76rem; font-weight: 700;">
                                        <i class="ri-hand-coin-line"></i> {{ __('Advance') }}: -{{ number_format($advances, 2) }}
                                    </span>
                                @endif
                                @if($commitmentBonus > 0)
                                    <span class="badge" style="background: rgba(34, 197, 94, 0.14); color: var(--green); border: 1px solid rgba(34, 197, 94, 0.32); font-size: 0.76rem; font-weight: 700;">
                                        <i class="ri-award-line"></i> {{ __('Commitment Bonus 5%') }}: +{{ number_format($commitmentBonus, 2) }}
                                    </span>
                                @endif
                                @if($overtimeCredit > 0)
                                    <span class="badge" style="background: rgba(0, 158, 253, 0.14); color: var(--color-primary-light); border: 1px solid rgba(0, 158, 253, 0.32); font-size: 0.76rem; font-weight: 700;">
                                        <i class="ri-flashlight-line"></i> {{ __('Overtime Credit') }}: {{ $overtimeCredit }} {{ __('Hrs') }}
                                    </span>
                                @endif
                            </div>
                            <span style="font-size: 0.82rem; color: var(--text-secondary);">{{ $emp->job_title }}</span>
                        </div>
                    </div>

                    <div class="sal-card-actions">
                        @if($r['is_paid'])
                            <span class="badge" style="background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25); padding: 6px 12px; font-size: 0.8rem; font-weight: 700;">
                                <i class="ri-check-line"></i> {{ __('Paid') }}
                            </span>
                            <form action="/admin/salaries/{{ $emp->id }}/unpay" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="month" value="{{ $month }}">
                                <input type="hidden" name="year" value="{{ $year }}">
                                <button type="submit" class="btn-salary-action" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25); cursor: pointer;" title="{{ __('Mark as Unpaid') }}">
                                    <i class="ri-close-circle-line"></i>
                                </button>
                            </form>
                        @else
                            <span class="badge" style="background: rgba(239, 68, 68, 0.12); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25); padding: 6px 12px; font-size: 0.8rem; font-weight: 700;">
                                <i class="ri-time-line"></i> {{ __('Unpaid') }}
                            </span>
                            <form action="/admin/salaries/{{ $emp->id }}/pay" method="POST" style="margin: 0;">
                                @csrf
                                <input type="hidden" name="month" value="{{ $month }}">
                                <input type="hidden" name="year" value="{{ $year }}">
                                <input type="hidden" name="amount" value="{{ $r['net_salary'] }}">
                                <button type="submit" class="btn-salary-action" style="background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25); cursor: pointer;" title="{{ __('Mark as Paid') }}">
                                    <i class="ri-check-double-line"></i>
                                </button>
                            </form>
                        @endif

                        <a href="/admin/salaries/{{ $emp->id }}/details?month={{ $month }}&year={{ $year }}" class="btn btn-secondary" style="padding: 7px 12px; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;" title="{{ __('Salary Details') }}">
                            <i class="ri-eye-line"></i>
                            <span>{{ __('Details') }}</span>
                        </a>
                    </div>
                </div>

                <div class="sal-metrics-grid">
                    <!-- Basic Salary -->
                    <div class="sal-metric-box">
                        <span class="sal-metric-label"><i class="ri-money-dollar-circle-line"></i> {{ __('Basic Salary') }}</span>
                        <span class="sal-metric-value">{{ number_format($r['base_salary'], 2) }}</span>
                    </div>

                    <!-- Bonuses -->
                    <div class="sal-metric-box">
                        <span class="sal-metric-label" style="color: var(--green);"><i class="ri-add-circle-line"></i> {{ __('Total Bonuses') }}</span>
                        <span class="sal-metric-value" style="color: {{ $r['total_bonuses'] > 0 ? 'var(--green)' : 'var(--text-secondary)' }};">
                            {{ $r['total_bonuses'] > 0 ? '+' : '' }}{{ number_format($r['total_bonuses'], 2) }}
                        </span>
                        @if($holidayWorkBonus > 0)
                            <span class="sal-metric-sub" style="color: var(--green);">{{ __('Holiday Work') }} ({{ $holidayWorkDays }}d ×2): +{{ number_format($holidayWorkBonus, 2) }}</span>
                        @endif
                    </div>

                    <!-- Deductions (Attendance + Manual) -->
                    <div class="sal-metric-box">
                        <span class="sal-metric-label" style="color: var(--red);"><i class="ri-indeterminate-circle-line"></i> {{ __('Deductions') }}</span>
                        <span class="sal-metric-value" style="color: {{ $deductionsWithoutAdvances > 0 ? 'var(--red)' : 'var(--text-secondary)' }};">
                            {{ $deductionsWithoutAdvances > 0 ? '-' : '' }}{{ number_format($deductionsWithoutAdvances, 2) }}
                        </span>
                        @if($absentDeduction > 0)
                            <span class="sal-metric-sub">{{ __('Attendance') }}: {{ $deductibleDays }} {{ __('Days') }} (-{{ number_format($absentDeduction, 2) }})</span>
                        @endif
                    </div>

                    <!-- Advances (السلف) -->
                    <div class="sal-metric-box {{ $advances > 0 ? 'is-advance' : '' }}">
                        <span class="sal-metric-label" style="color: var(--orange);"><i class="ri-hand-coin-line"></i> {{ __('Advances') }}</span>
                        <span class="sal-metric-value" style="color: {{ $advances > 0 ? 'var(--orange)' : 'var(--text-secondary)' }};">
                            {{ $advances > 0 ? '-' : '' }}{{ number_format($advances, 2) }}
                        </span>
                        @if($advances > 0)
                            <span class="sal-metric-sub" style="color: var(--orange);">{{ __('Deducted from net salary') }}</span>
                        @endif
                    </div>

                    <!-- Net Salary -->
                    <div class="sal-metric-box is-net">
                        <span class="sal-metric-label" style="color: var(--color-primary-light);"><i class="ri-bank-card-line"></i> {{ __('Net Salary') }}</span>
                        <span class="sal-metric-value" style="font-size: 1.25rem; color: {{ $r['net_salary'] < 0 ? 'var(--red)' : 'var(--color-primary-light)' }};">
                            {{ number_format($r['net_salary'], 2) }}
                        </span>
                        <span class="sal-metric-sub">{{ __('After deductions & advances') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="card" style="text-align: center; padding: 40px 20px; color: var(--text-secondary);">
                <i class="ri-money-dollar-circle-line" style="font-size: 3rem; color: var(--text-secondary); display: block; margin-bottom: 12px;"></i>
                {{ __('No employees registered in the system.') }}
            </div>
        @endforelse
    </div>
@endsection
