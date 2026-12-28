@extends('layouts.app')

@section('title', __('Weekly Attendance Calendar'))
@section('page_header', __('Attendance Details'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="margin-bottom: 24px; background: linear-gradient(135deg, rgba(50, 138, 241, 0.05) 0%, rgba(33, 200, 246, 0.05) 100%);">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div class="user-avatar" style="width: 48px; height: 48px; font-size: 1.25rem; flex-shrink: 0;">
                    {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <h2 style="font-family: var(--font-title); font-size: 1.35rem; margin: 0;">{{ $employee->name }}</h2>
                        @if($summary['commitment_eligible'] ?? false)
                            <span class="badge" style="background: rgba(34,197,94,0.14); color: #22c55e; border: 1px solid rgba(34,197,94,0.3); font-size: 0.78rem;">
                                <i class="ri-award-fill"></i> {{ __('Commitment Bonus 5%') }}
                            </span>
                        @endif
                    </div>
                    <p style="color: var(--text-secondary); font-size: 0.85rem; margin: 4px 0 0;">
                        {{ $employee->job_title }} &bull; {{ __('Shift') }}: {{ $employee->work_start_time ? $employee->work_start_time->format('H:i') : '09:00' }} - {{ $employee->work_end_time ? $employee->work_end_time->format('H:i') : '17:00' }}
                    </p>
                </div>
            </div>
            
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="color: var(--text-secondary); font-size: 0.9rem;">{{ __('Month') }}:</span>
                <strong style="color: var(--color-primary-light); font-size: 1rem;">
                    {{ __(date('F', mktime(0, 0, 0, (int) $month, 10, (int) $year))) }} {{ $year }}
                </strong>
                <a href="/admin/salaries/{{ $employee->id }}/details?month={{ $month }}&year={{ $year }}" class="btn btn-secondary" style="padding: 7px 12px; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;">
                    <i class="ri-money-dollar-circle-line" style="color: #10b981;"></i> {{ __('Salary Details') }}
                </a>
                <a href="/admin/attendance/months?month={{ $month }}&year={{ $year }}" class="btn btn-secondary" style="padding: 7px 12px; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;">
                    <i class="ri-arrow-right-line"></i> {{ __('Back') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Monthly Stats Widgets -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon icon-green" style="width: 38px; height: 38px; font-size: 18px;">
                <i class="ri-checkbox-circle-line"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.72rem;">{{ __('Present') }}</h3>
                <p style="font-size: 1.35rem; margin-top: 0;">{{ $summary['present'] }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-red" style="width: 38px; height: 38px; font-size: 18px;">
                <i class="ri-close-circle-line"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.72rem;">{{ __('Absent') }}</h3>
                <p style="font-size: 1.35rem; margin-top: 0;">{{ $summary['absent'] }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-yellow" style="width: 38px; height: 38px; font-size: 18px;">
                <i class="ri-plane-line"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.72rem;">{{ __('Vacation') }}</h3>
                <p style="font-size: 1.35rem; margin-top: 0;">{{ $summary['vacation'] }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-primary" style="width: 38px; height: 38px; font-size: 18px; background-color: rgba(148, 163, 184, 0.1); color: var(--text-secondary);">
                <i class="ri-file-warning-line"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.72rem;">{{ __('Excused') }}</h3>
                <p style="font-size: 1.35rem; margin-top: 0;">{{ $summary['excused'] }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-yellow" style="width: 38px; height: 38px; font-size: 18px;">
                <i class="ri-alarm-warning-line"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.72rem;">{{ __('Late Days') }}</h3>
                <p style="font-size: 1.35rem; margin-top: 0;">{{ $summary['late'] ?? 0 }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-red" style="width: 38px; height: 38px; font-size: 18px;">
                <i class="ri-scales-3-line"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.72rem;">{{ __('Deductible Days') }}</h3>
                <p style="font-size: 1.35rem; margin-top: 0;">{{ $summary['deductible_days'] ?? 0 }} / 26</p>
            </div>
        </div>

        @if(($summary['overtime_credit_hours'] ?? 0) > 0 || ($summary['holiday_work'] ?? 0) > 0)
            <div class="stat-card">
                <div class="stat-icon icon-primary" style="width: 38px; height: 38px; font-size: 18px;">
                    <i class="ri-flashlight-line"></i>
                </div>
                <div class="stat-info">
                    <h3 style="font-size: 0.72rem;">{{ __('Overtime Credit') }}</h3>
                    <p style="font-size: 1.15rem; margin-top: 0;">{{ $summary['overtime_credit_hours'] ?? 0 }} {{ __('Hrs') }}</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Weeks Saturday-to-Friday Calendar Table -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
            <h3 class="card-title" style="margin: 0;">
                <i class="ri-calendar-2-line"></i>
                <span>{{ __('Weekly Calendar View') }}</span>
            </h3>
            <span style="font-size: 0.8rem; color: var(--text-secondary);">
                <i class="ri-information-line"></i> {{ __('Click any day to edit its attendance record') }}
            </span>
        </div>
        
        <div class="table-responsive">
            <table class="weeks-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">{{ __('Week') }}</th>
                        <th>{{ __('Saturday') }}</th>
                        <th>{{ __('Sunday') }}</th>
                        <th>{{ __('Monday') }}</th>
                        <th>{{ __('Tuesday') }}</th>
                        <th>{{ __('Wednesday') }}</th>
                        <th>{{ __('Thursday') }}</th>
                        <th>{{ __('Friday') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weeks as $week)
                        <tr>
                            <td style="font-family: var(--font-title); font-weight: 700; background-color: rgba(31, 41, 61, 0.15); color: var(--color-primary-light);">
                                {{ __('Week') }} {{ $week['week_number'] }}
                            </td>
                            
                            @foreach([6, 0, 1, 2, 3, 4, 5] as $dayIndex)
                                @php
                                    $dayData = $week['days'][$dayIndex] ?? null;
                                @endphp
                                <td>
                                    @if($dayData)
                                        <a href="{{ route('admin.attendance.index', ['date' => $dayData['date']]) }}" style="text-decoration: none; color: inherit; display: block;">
                                            <div class="day-num">{{ $dayData['day_num'] }}</div>
                                            <div class="day-circle circle-{{ $dayData['status'] }}" style="{{ ($dayData['holiday_work'] ?? false) ? 'box-shadow: 0 0 0 2px var(--orange);' : (($dayData['is_late'] ?? false) ? 'box-shadow: 0 0 0 2px #f59e0b;' : '') }}">
                                                <div class="day-tooltip">
                                                    @if($dayData['holiday_work'] ?? false)
                                                        <strong>{{ __('Holiday Work (2x)') }}</strong>
                                                    @elseif($dayData['is_holiday'] && $dayData['status'] === 'none')
                                                        <strong>{{ __('Holiday / Weekend') }}</strong>
                                                    @else
                                                        <strong>{{ __(ucfirst($dayData['status'])) }}</strong>
                                                    @endif
                                                    @if($dayData['no_deduction'] ?? false)
                                                        <br><span style="font-size: 0.72rem; color: #22c55e;">{{ __('No Deduction') }}</span>
                                                    @endif
                                                    @if($dayData['is_late'] ?? false)
                                                        <br><span style="font-size: 0.72rem; color: var(--orange);">{{ __('Late') }}</span>
                                                    @endif
                                                    @if(($dayData['overtime_hours'] ?? 0) > 0)
                                                        <br><span style="font-size: 0.72rem; color: var(--color-primary-light);">{{ __('Overtime Credit') }}: {{ $dayData['overtime_hours'] * 2 }} {{ __('Hrs') }}</span>
                                                    @endif
                                                    @if($dayData['notes'])
                                                        <br><span style="font-size: 0.7rem; opacity: 0.85;">{{ $dayData['notes'] }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($dayData['holiday_work'] ?? false)
                                                <div style="font-size: 0.65rem; color: var(--orange); font-weight: 700; margin-top: 3px;">×2</div>
                                            @elseif($dayData['is_late'] ?? false)
                                                <div style="font-size: 0.65rem; color: var(--orange); font-weight: 700; margin-top: 3px;">{{ __('Late') }}</div>
                                            @elseif($dayData['no_deduction'] ?? false)
                                                <div style="font-size: 0.65rem; color: #22c55e; font-weight: 700; margin-top: 3px;">{{ __('No Deduction') }}</div>
                                            @elseif($dayData['is_holiday'] && $dayData['status'] === 'none')
                                                <div style="font-size: 0.65rem; color: var(--text-secondary); margin-top: 3px;">{{ __('Holiday') }}</div>
                                            @endif
                                        </a>
                                    @else
                                        <div style="opacity: 0.15; font-size: 0.8rem;">-</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
