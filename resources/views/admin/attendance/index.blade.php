@extends('layouts.app')

@section('title', __('Manage Daily Attendance'))
@section('page_header', __('Manage Daily Attendance'))

@section('styles')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-calendar {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: var(--radius-lg) !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4) !important;
            font-family: var(--font-body) !important;
            color: var(--text-primary) !important;
        }

        .flatpickr-calendar::before,
        .flatpickr-calendar::after {
            border-bottom-color: var(--border-color) !important;
        }

        .flatpickr-months {
            background-color: transparent !important;
            padding-top: 10px !important;
        }

        .flatpickr-months .flatpickr-month {
            color: var(--text-primary) !important;
        }

        .flatpickr-current-month {
            font-family: var(--font-title) !important;
            font-weight: 700 !important;
            color: var(--text-primary) !important;
            display: flex !important;
            align-items: center !important;
            gap: 4px !important;
        }

        .flatpickr-monthDropdown-months {
            background-color: var(--bg-card) !important;
            color: var(--text-primary) !important;
            border: none !important;
            outline: none !important;
            padding: 2px 6px !important;
            border-radius: var(--radius-sm) !important;
            cursor: pointer !important;
            font-family: var(--font-title) !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
        }

        .flatpickr-monthDropdown-months:hover {
            background-color: var(--bg-hover) !important;
        }

        .flatpickr-monthDropdown-months option {
            background-color: var(--bg-card) !important;
            color: var(--text-primary) !important;
            padding: 8px !important;
        }

        .flatpickr-current-month input.cur-year {
            background: transparent !important;
            color: var(--text-primary) !important;
            border: none !important;
            font-weight: 700 !important;
            font-family: var(--font-title) !important;
        }

        .flatpickr-current-month .numInputWrapper span.arrowUp::after {
            border-bottom-color: var(--text-secondary) !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowDown::after {
            border-top-color: var(--text-secondary) !important;
        }

        .flatpickr-months .flatpickr-prev-month,
        .flatpickr-months .flatpickr-next-month {
            color: var(--text-secondary) !important;
            fill: var(--text-secondary) !important;
            top: 10px !important;
            padding: 10px !important;
            border-radius: var(--radius-sm) !important;
            transition: var(--transition) !important;
        }

        .flatpickr-months .flatpickr-prev-month:hover,
        .flatpickr-months .flatpickr-next-month:hover {
            color: var(--text-primary) !important;
            fill: var(--text-primary) !important;
            background-color: var(--bg-hover) !important;
        }

        .flatpickr-weekday {
            color: var(--text-secondary) !important;
            font-family: var(--font-title) !important;
            font-weight: 600 !important;
        }

        .flatpickr-day {
            color: var(--text-primary) !important;
            border-radius: var(--radius-md) !important;
            transition: var(--transition) !important;
            font-family: var(--font-body) !important;
            font-weight: 500 !important;
        }

        .flatpickr-day:hover,
        .flatpickr-day:focus {
            background-color: var(--bg-hover) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: var(--text-primary) !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.selected:hover,
        .flatpickr-day.selected:focus {
            background-color: var(--color-primary) !important;
            border-color: var(--color-primary) !important;
            color: white !important;
            box-shadow: 0 4px 10px rgba(50, 138, 241, 0.3) !important;
        }

        .flatpickr-day.today {
            border-color: rgba(50, 138, 241, 0.4) !important;
            color: var(--color-primary-light) !important;
        }

        .flatpickr-day.today:hover {
            background-color: var(--bg-hover) !important;
            color: var(--text-primary) !important;
        }

        .flatpickr-day.prevMonthDay,
        .flatpickr-day.nextMonthDay {
            color: rgba(148, 163, 184, 0.25) !important;
        }

        .flatpickr-day.flatpickr-disabled {
            color: rgba(148, 163, 184, 0.15) !important;
        }

        .custom-datepicker-input {
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3e%3cpath d='M9 1v2h6V1h2v2h4a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h4V1h2zm11 8H4v10h16V9zm-2 2v2h-2v-2h2zm-4 0v2h-2v-2h2zm-4 0v2H6v-2h2z'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-size: 18px !important;
            cursor: pointer !important;
            padding-right: 44px !important;
            background-position: right 16px center !important;
            min-width: 140px;
        }

        [dir="rtl"] .custom-datepicker-input {
            padding-right: 16px !important;
            padding-left: 44px !important;
            background-position: left 16px center !important;
        }

        [dir="rtl"] .flatpickr-calendar {
            direction: rtl;
        }

        [dir="rtl"] .flatpickr-calendar .dayContainer, 
        [dir="rtl"] .flatpickr-calendar .flatpickr-weekdaycontainer {
            flex-direction: row-reverse;
        }

        [dir="rtl"] .flatpickr-calendar .flatpickr-months .flatpickr-prev-month {
            left: unset !important;
            right: 0 !important;
        }

        [dir="rtl"] .flatpickr-calendar .flatpickr-months .flatpickr-next-month {
            right: unset !important;
            left: 0 !important;
        }

        /* Checkbox Attendance Cards Styling */
        .attendance-cards-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 15px;
            margin-bottom: 90px;
        }

        .attendance-check-card {
            background-color: var(--bg-card);
            border: 2px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            user-select: none;
        }

        .attendance-check-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
        }

        .attendance-check-card.is-present {
            border-color: rgba(34, 197, 94, 0.45);
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.08) 0%, rgba(34, 197, 94, 0.02) 100%);
        }

        .attendance-check-card.is-absent {
            border-color: rgba(239, 68, 68, 0.25);
            background: rgba(239, 68, 68, 0.02);
        }

        .attendance-check-card.is-other {
            border-color: rgba(245, 158, 11, 0.4);
            background: rgba(245, 158, 11, 0.04);
        }

        .attendance-checkbox-label {
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            margin: 0;
            flex: 1;
        }

        .custom-check-box {
            width: 26px;
            height: 26px;
            min-width: 26px;
            border-radius: 7px;
            border: 2px solid var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            background: var(--bg-hover);
            color: transparent;
            font-size: 1.1rem;
        }

        .attendance-check-card.is-present .custom-check-box {
            background-color: #22c55e;
            border-color: #22c55e;
            color: #ffffff;
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.4);
        }

        .custom-check-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        /* Sticky Control Bar */
        .sticky-attendance-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg-card);
            border-top: 1px solid var(--border-color);
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            z-index: 999;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(10px);
        }

        @media (max-width: 768px) {
            .sticky-attendance-bar {
                flex-direction: column;
                align-items: stretch;
                padding: 12px 16px;
            }
            .sticky-attendance-bar > div {
                justify-content: center;
            }
        }
    </style>
@endsection

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <!-- Top Date Filter & Instructions Card -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Manage Daily Attendance') }}</h3>
                <p style="color: var(--text-secondary); font-size: 0.85rem; margin: 4px 0 0;">
                    {{ __('Present = normal day | Absent = 1 day deduction (of 26) | Vacation = 0.5 day deduction. You can disable deduction for any employee below.') }}
                </p>
            </div>
            
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="{{ route('admin.attendance.index') }}" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <input type="text" name="date" id="date" class="custom-datepicker-input" value="{{ $date }}" readonly>
                    <button type="submit" class="btn btn-secondary" style="padding: 9px 16px;">
                        <i class="ri-refresh-line"></i>
                        <span>{{ __('Fetch') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if($isHoliday)
        <div class="card" style="text-align: center; padding: 36px 20px; margin-bottom: 20px; border-color: rgba(241, 154, 26, 0.2); background: linear-gradient(135deg, rgba(241, 154, 26, 0.05) 0%, rgba(255, 199, 60, 0.05) 100%);">
            <i class="ri-calendar-close-fill" style="font-size: 3.2rem; color: var(--orange); display: block; margin-bottom: 12px;"></i>
            <h3 style="font-family: var(--font-title); font-size: 1.4rem; font-weight: 700; margin-bottom: 8px;">{{ __('Holiday / Weekend') }}</h3>
            <p style="color: var(--text-secondary); max-width: 560px; margin: 0 auto 14px; font-size: 0.9rem;">
                {{ __('Regular attendance is disabled on holidays. You can still record employees who worked on this holiday below (compensated at 2x daily wage).') }}
            </p>
            @if($holidayName)
                <span class="badge badge-vacation" style="font-size: 0.9rem; padding: 6px 16px; border-radius: var(--radius-sm);">
                    <i class="ri-bookmark-3-fill"></i> {{ $holidayName }}
                </span>
            @endif
        </div>

        @if($employees->count() > 0)
            <form method="POST" action="{{ route('admin.attendance.bulk_store') }}">
                @csrf
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="is_holiday_work" value="1">
                <div class="card" style="padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <h4 style="margin: 0; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
                                <i class="ri-flashlight-line" style="color: var(--orange);"></i>
                                {{ __('Holiday Work (2x Daily Wage)') }}
                            </h4>
                            <p style="margin: 4px 0 0; font-size: 0.82rem; color: var(--text-secondary);">
                                {{ __('Select any employee who worked on this holiday to credit them with double daily pay.') }}
                            </p>
                        </div>
                        <button type="submit" class="btn btn-primary" style="background: var(--orange); border-color: var(--orange);">
                            <i class="ri-save-3-fill"></i> {{ __('Save Holiday Work') }}
                        </button>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($employees as $emp)
                            @php
                                $rec = $attendanceRecords->get($emp->id);
                                $workedHoliday = $rec && $rec->holiday_work;
                            @endphp
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding: 12px 16px; border-radius: var(--radius-md); border: 1px solid {{ $workedHoliday ? 'rgba(245,158,11,0.45)' : 'var(--border-color)' }}; background: {{ $workedHoliday ? 'rgba(245,158,11,0.08)' : 'var(--bg-hover)' }};">
                                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; margin: 0;">
                                    <input type="checkbox" name="holiday_work_ids[]" value="{{ $emp->id }}" {{ $workedHoliday ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--orange);">
                                    <div>
                                        <div style="font-weight: 700;">{{ $emp->name }}</div>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);">{{ $emp->job_title }}</div>
                                    </div>
                                </label>
                                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                    <input type="text" name="notes[{{ $emp->id }}]" value="{{ $rec?->notes }}" placeholder="{{ __('Notes / Detail') }}" class="form-control" style="padding: 6px 12px; font-size: 0.85rem; width: 220px;">
                                    @if($workedHoliday)
                                        <span class="badge badge-vacation"><i class="ri-flashlight-fill"></i> {{ __('2x Day Credited') }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </form>
        @endif
    @else
        <!-- Bulk Form -->
        <form id="bulk-attendance-form" method="POST" action="{{ route('admin.attendance.bulk_store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">

            <!-- Quick Controls Card -->
            <div class="card" style="margin-bottom: 20px; padding: 16px 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <!-- Counters -->
                    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="color: var(--text-secondary); font-size: 0.9rem;">{{ __('Total Employees') }}:</span>
                            <span class="badge" style="background: var(--bg-hover); font-size: 0.95rem; font-weight: 700;">{{ $employees->count() }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="color: #22c55e; font-size: 0.9rem;"><i class="ri-check-line"></i> {{ __('Present Count') }}:</span>
                            <span id="badge-present-count" class="badge" style="background: rgba(34,197,94,0.15); color: #22c55e; font-size: 0.95rem; font-weight: 700;">0</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="color: #ef4444; font-size: 0.9rem;"><i class="ri-close-line"></i> {{ __('Absent Count') }}:</span>
                            <span id="badge-absent-count" class="badge" style="background: rgba(239,68,68,0.15); color: #ef4444; font-size: 0.95rem; font-weight: 700;">0</span>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="btn btn-secondary" onclick="setAllCheckboxes(true)" style="padding: 8px 14px; font-size: 0.9rem;">
                            <i class="ri-checkbox-multiple-line"></i> {{ __('Select All (Present)') }}
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="setAllCheckboxes(false)" style="padding: 8px 14px; font-size: 0.9rem;">
                            <i class="ri-checkbox-blank-line"></i> {{ __('Deselect All (Absent)') }}
                        </button>
                        <button type="submit" class="btn btn-primary" style="background-color: #22c55e; border-color: #22c55e; padding: 8px 20px; font-weight: 700; font-size: 0.95rem; box-shadow: 0 4px 12px rgba(34,197,94,0.3);">
                            <i class="ri-save-3-fill"></i> {{ __('Save Attendance') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Employee Checkbox Cards List -->
            <div class="attendance-cards-list">
                @forelse($employees as $emp)
                    @php
                        $record = $attendanceRecords->get($emp->id);
                        $notes = $record ? $record->notes : '';
                        $noDeduction = $record ? (bool) $record->no_deduction : false;
                        $isLate = $record ? (bool) $record->is_late : false;
                        $overtimeHours = $record ? (float) $record->overtime_hours : 0.0;
                        // Effective status for this employee on this date
                        if ($record) {
                            $effectiveStatus = $record->status;
                        } elseif (in_array($emp->id, $impliedPresentIds ?? [], true)) {
                            $effectiveStatus = 'present';
                        } else {
                            $effectiveStatus = 'absent';
                        }
                        $status = $effectiveStatus;
                        $isRecordedPresent = $effectiveStatus === 'present';
                        $isOther = in_array($effectiveStatus, ['vacation', 'excused'], true);
                        $isDeductibleStatus = in_array($effectiveStatus, ['absent', 'vacation'], true);
                    @endphp
                    
                    <div class="attendance-check-card {{ $isRecordedPresent ? 'is-present' : ($isOther ? 'is-other' : 'is-absent') }}" id="card-{{ $emp->id }}" onclick="handleCardClick(event, {{ $emp->id }})">
                        <!-- Custom Checkbox & Employee Info -->
                        <label class="attendance-checkbox-label" for="check-{{ $emp->id }}">
                            <input type="checkbox" name="present_ids[]" value="{{ $emp->id }}" id="check-{{ $emp->id }}" class="custom-check-input attendance-checkbox" {{ $isRecordedPresent ? 'checked' : '' }} onchange="handleCheckboxChange({{ $emp->id }})">
                            
                            <div class="custom-check-box" id="box-{{ $emp->id }}">
                                <i class="ri-check-line"></i>
                            </div>

                            <div class="user-avatar" style="width: 44px; height: 44px; font-size: 1.1rem; flex-shrink: 0;">
                                {{ strtoupper(substr($emp->name, 0, 1)) }}
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 3px;">
                                <div style="font-weight: 700; font-family: var(--font-title); font-size: 1.05rem; color: var(--text-primary);">
                                    {{ $emp->name }}
                                </div>
                                <span style="font-size: 0.8rem; color: var(--text-secondary);">
                                    {{ $emp->job_title }}
                                </span>
                            </div>
                        </label>

                        <!-- Live Status Indicator, Quick Toggles & Detail Drawer Toggle -->
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;" onclick="event.stopPropagation();">
                            <button type="button"
                                    id="late-btn-{{ $emp->id }}"
                                    onclick="toggleLate({{ $emp->id }})"
                                    style="display: {{ $isRecordedPresent ? 'inline-flex' : 'none' }}; align-items: center; gap: 5px; padding: 6px 12px; border-radius: var(--radius-sm); font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s; border: 1px solid {{ $isLate ? 'rgba(245,158,11,0.5)' : 'var(--border-color)' }}; background: {{ $isLate ? 'rgba(245,158,11,0.16)' : 'var(--bg-hover)' }}; color: {{ $isLate ? 'var(--orange)' : 'var(--text-secondary)' }};"
                                    title="{{ __('Mark unexcused lateness (affects 5% commitment bonus)') }}">
                                <i class="ri-alarm-warning-line"></i>
                                <span>{{ $isLate ? __('Late') : __('On Time') }}</span>
                            </button>

                            <button type="button"
                                    id="nodeduct-btn-{{ $emp->id }}"
                                    onclick="toggleNoDeduction({{ $emp->id }})"
                                    style="display: {{ $isDeductibleStatus ? 'inline-flex' : 'none' }}; align-items: center; gap: 6px; padding: 6px 12px; border-radius: var(--radius-sm); font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s; border: 1px solid {{ $noDeduction ? 'rgba(34,197,94,0.45)' : 'var(--border-color)' }}; background: {{ $noDeduction ? 'rgba(34,197,94,0.14)' : 'var(--bg-hover)' }}; color: {{ $noDeduction ? '#22c55e' : 'var(--text-secondary)' }};"
                                    title="{{ __('Toggle salary deduction for this day') }}">
                                <i class="{{ $noDeduction ? 'ri-shield-check-fill' : 'ri-money-dollar-circle-line' }}"></i>
                                <span>{{ $noDeduction ? __('No Deduction') : __('Deduct from Salary') }}</span>
                            </button>

                            <span class="badge" id="badge-{{ $emp->id }}" style="font-size: 0.85rem; padding: 6px 14px; min-width: 110px; text-align: center;">
                                @if($isRecordedPresent)
                                    <span style="color: #22c55e;"><i class="ri-check-line"></i> {{ __('Present') }}@if($isLate) · {{ __('Late') }}@endif</span>
                                @elseif($status === 'vacation')
                                    <span style="color: var(--orange);"><i class="ri-plane-line"></i> {{ __('Vacation') }} · {{ $noDeduction ? __('No Deduction') : __('0.5 Day') }}</span>
                                @elseif($status === 'excused')
                                    <span style="color: var(--color-primary);"><i class="ri-time-line"></i> {{ __('Excused') }}</span>
                                @else
                                    <span style="color: #ef4444;"><i class="ri-close-line"></i> {{ __('Absent') }} · {{ $noDeduction ? __('No Deduction') : __('1 Day') }}</span>
                                @endif
                            </span>

                            <!-- Toggle extra note/reason drawer -->
                            <button type="button" class="btn btn-icon btn-secondary" title="{{ __('Add Note / Vacation / Excused') }}" onclick="toggleDrawer({{ $emp->id }})" style="width: 36px; height: 36px;">
                                <i class="ri-more-2-fill"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Drawer for Notes / Status / No Deduction / Late / Overtime -->
                    <div id="drawer-{{ $emp->id }}" style="display: {{ $notes || $isOther || $noDeduction || $isLate || $overtimeHours > 0 ? 'block' : 'none' }}; background: rgba(0,0,0,0.15); border: 1px dashed var(--border-color); border-radius: var(--radius-md); padding: 14px 18px; margin-top: -6px; margin-bottom: 6px;" onclick="event.stopPropagation();">
                        <div style="display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap;">
                            <div style="flex: 0 0 200px; max-width: 100%;">
                                <label style="font-size: 0.75rem; color: var(--text-secondary); display: block; margin-bottom: 4px; white-space: nowrap;">{{ __('Status') }}</label>
                                <select name="statuses[{{ $emp->id }}]" id="status-override-{{ $emp->id }}" class="form-control" style="width: 100%; box-sizing: border-box; padding: 6px 10px; font-size: 0.85rem; text-overflow: ellipsis;" onchange="handleOverrideChange({{ $emp->id }})">
                                    <option value="present" {{ $effectiveStatus === 'present' ? 'selected' : '' }}>{{ __('Present') }}</option>
                                    <option value="absent" {{ $effectiveStatus === 'absent' ? 'selected' : '' }}>{{ __('Absent') }} ({{ __('1 Day') }})</option>
                                    <option value="vacation" {{ $effectiveStatus === 'vacation' ? 'selected' : '' }}>{{ __('Vacation') }} ({{ __('0.5 Day') }})</option>
                                    <option value="excused" {{ $effectiveStatus === 'excused' ? 'selected' : '' }}>{{ __('Excused') }}</option>
                                </select>
                            </div>
                            <div id="late-wrap-{{ $emp->id }}" style="display: {{ $isRecordedPresent ? 'flex' : 'none' }}; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <label style="display: inline-flex; align-items: center; gap: 8px; padding: 7px 12px; border-radius: var(--radius-sm); background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.3); cursor: pointer; font-size: 0.84rem; font-weight: 600; color: var(--text-primary); margin: 0;">
                                    <input type="checkbox" name="late_ids[]" value="{{ $emp->id }}" id="is-late-{{ $emp->id }}" {{ $isLate ? 'checked' : '' }} onchange="updateCardState({{ $emp->id }})" style="width: 16px; height: 16px; accent-color: var(--orange);">
                                    <span>{{ __('Unexcused Lateness') }}</span>
                                </label>
                                <div style="width: 150px;">
                                    <label style="font-size: 0.75rem; color: var(--text-secondary); display: block; margin-bottom: 4px; white-space: nowrap;">{{ __('Overtime Hours (1h = 2h)') }}</label>
                                    <input type="number" step="0.5" min="0" max="24" name="overtime_hours[{{ $emp->id }}]" id="overtime-{{ $emp->id }}" value="{{ $overtimeHours > 0 ? $overtimeHours : '' }}" placeholder="0" class="form-control" style="padding: 6px 10px; font-size: 0.85rem;">
                                </div>
                            </div>
                            <div id="nodeduct-wrap-{{ $emp->id }}" style="display: {{ $isDeductibleStatus ? 'flex' : 'none' }}; align-items: center;">
                                <label style="display: inline-flex; align-items: center; gap: 8px; padding: 7px 12px; border-radius: var(--radius-sm); background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.28); cursor: pointer; font-size: 0.84rem; font-weight: 600; color: var(--text-primary); margin: 0;">
                                    <input type="checkbox" name="no_deduction_ids[]" value="{{ $emp->id }}" id="no-deduction-{{ $emp->id }}" {{ $noDeduction ? 'checked' : '' }} onchange="updateCardState({{ $emp->id }})" style="width: 16px; height: 16px; accent-color: #22c55e;">
                                    <span>{{ __('Do not deduct from salary') }}</span>
                                </label>
                            </div>
                            <div style="flex: 1; min-width: 200px;">
                                <label style="font-size: 0.75rem; color: var(--text-secondary); display: block; margin-bottom: 4px;">{{ __('Notes / Detail') }}</label>
                                <input type="text" name="notes[{{ $emp->id }}]" value="{{ $notes }}" placeholder="{{ __('Notes / Detail') }}" class="form-control" style="padding: 6px 12px; font-size: 0.85rem;">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card" style="text-align: center; padding: 40px;">
                        <i class="ri-user-unfollow-line" style="font-size: 3rem; color: var(--text-secondary); display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p style="color: var(--text-secondary); margin: 0;">{{ __('No active employees found for this date.') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Sticky Bottom Save Bar -->
            <div class="sticky-attendance-bar">
                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                    <span style="color: #22c55e; font-weight: 700; font-size: 1rem;">
                        <i class="ri-checkbox-circle-fill" style="margin-right: 4px;"></i> {{ __('Present Count') }}: <strong id="sticky-present-count">0</strong>
                    </span>
                    <span style="color: #ef4444; font-weight: 700; font-size: 1rem;">
                        <i class="ri-close-circle-fill" style="margin-right: 4px;"></i> {{ __('Absent Count') }}: <strong id="sticky-absent-count">0</strong>
                    </span>
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <button type="submit" class="btn btn-primary" style="background-color: #22c55e; border-color: #22c55e; padding: 11px 28px; font-weight: 700; font-size: 1.05rem; box-shadow: 0 4px 16px rgba(34,197,94,0.45);">
                        <i class="ri-save-3-fill"></i> {{ __('Save Attendance') }}
                    </button>
                </div>
            </div>
        </form>
    @endif
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Flatpickr for custom date picker (with safe fallback if CDN/locale fails)
            const dateInput = document.getElementById('date');
            const wantsAr = {{ app()->getLocale() === 'ar' ? 'true' : 'false' }};
            const weeklyHolidays = @json($weeklyHolidays ?? []).map(Number);

            if (dateInput && typeof flatpickr === 'function') {
                const useAr = wantsAr && flatpickr.l10ns && flatpickr.l10ns.ar;
                flatpickr("#date", {
                    locale: useAr ? 'ar' : 'default',
                    dateFormat: "Y-m-d",
                    defaultDate: "{{ $date }}",
                    disableMobile: true,
                    disable: [
                        function(date) {
                            return weeklyHolidays.includes(date.getDay());
                        }
                    ],
                    onChange: function(selectedDates, dateStr, instance) {
                        if (dateStr) {
                            instance.element.closest('form').submit();
                        }
                    }
                });
            } else if (dateInput) {
                dateInput.removeAttribute('readonly');
                dateInput.type = 'date';
            }

            recalculateCounters();
        });

        function handleCardClick(event, empId) {
            // The label (checkbox, avatar, name) already toggles the checkbox natively;
            // toggling here too would flip it twice and leave it unchanged.
            const tag = event.target.tagName.toLowerCase();
            if (tag === 'input' || tag === 'select' || tag === 'textarea' || event.target.closest('button, label, select, input')) {
                return;
            }
            const checkbox = document.getElementById('check-' + empId);
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                handleCheckboxChange(empId);
            }
        }

        function handleCheckboxChange(empId) {
            // Sync dropdown with checkbox: checked = present, unchecked = absent
            const checkbox = document.getElementById('check-' + empId);
            const overrideSelect = document.getElementById('status-override-' + empId);
            if (overrideSelect && checkbox) {
                overrideSelect.value = checkbox.checked ? 'present' : 'absent';
            }
            updateCardState(empId);
        }

        function toggleLate(empId) {
            const cb = document.getElementById('is-late-' + empId);
            if (cb) {
                cb.checked = !cb.checked;
                updateCardState(empId);
            }
        }

        function toggleNoDeduction(empId) {
            const cb = document.getElementById('no-deduction-' + empId);
            if (cb) {
                cb.checked = !cb.checked;
                updateCardState(empId);
            }
        }

        function updateCardState(empId) {
            const checkbox = document.getElementById('check-' + empId);
            const card = document.getElementById('card-' + empId);
            const badge = document.getElementById('badge-' + empId);
            const overrideSelect = document.getElementById('status-override-' + empId);
            const noDeductCb = document.getElementById('no-deduction-' + empId);
            const noDeductBtn = document.getElementById('nodeduct-btn-' + empId);
            const noDeductWrap = document.getElementById('nodeduct-wrap-' + empId);
            const lateCb = document.getElementById('is-late-' + empId);
            const lateBtn = document.getElementById('late-btn-' + empId);
            const lateWrap = document.getElementById('late-wrap-' + empId);
            
            const statusVal = overrideSelect ? overrideSelect.value : (checkbox.checked ? 'present' : 'absent');
            const noDeduct = noDeductCb ? noDeductCb.checked : false;
            const isLate = lateCb ? lateCb.checked : false;
            const showNoDeduct = (statusVal === 'vacation' || statusVal === 'absent');
            const showLate = (statusVal === 'present');

            if (!showNoDeduct && noDeductCb) {
                noDeductCb.checked = false;
            }
            if (!showLate && lateCb) {
                lateCb.checked = false;
            }
            if (lateBtn) {
                lateBtn.style.display = showLate ? 'inline-flex' : 'none';
                lateBtn.style.borderColor = isLate ? 'rgba(245,158,11,0.5)' : 'var(--border-color)';
                lateBtn.style.background = isLate ? 'rgba(245,158,11,0.16)' : 'var(--bg-hover)';
                lateBtn.style.color = isLate ? 'var(--orange)' : 'var(--text-secondary)';
                lateBtn.innerHTML = '<i class="ri-alarm-warning-line"></i><span>' + (isLate ? '{{ __('Late') }}' : '{{ __('On Time') }}') + '</span>';
            }
            if (lateWrap) {
                lateWrap.style.display = showLate ? 'flex' : 'none';
            }
            if (noDeductBtn) {
                noDeductBtn.style.display = showNoDeduct ? 'inline-flex' : 'none';
                noDeductBtn.style.borderColor = noDeduct ? 'rgba(34,197,94,0.45)' : 'var(--border-color)';
                noDeductBtn.style.background = noDeduct ? 'rgba(34,197,94,0.14)' : 'var(--bg-hover)';
                noDeductBtn.style.color = noDeduct ? '#22c55e' : 'var(--text-secondary)';
                noDeductBtn.innerHTML = noDeduct
                    ? '<i class="ri-shield-check-fill"></i><span>{{ __('No Deduction') }}</span>'
                    : '<i class="ri-money-dollar-circle-line"></i><span>{{ __('Deduct from Salary') }}</span>';
            }
            if (noDeductWrap) {
                noDeductWrap.style.display = showNoDeduct ? 'flex' : 'none';
            }

            if (statusVal === 'vacation') {
                card.className = 'attendance-check-card is-other';
                badge.innerHTML = '<span style="color: var(--orange);"><i class="ri-plane-line"></i> {{ __('Vacation') }} · ' + (noDeduct ? '{{ __('No Deduction') }}' : '{{ __('0.5 Day') }}') + '</span>';
                badge.style.background = 'rgba(245,158,11,0.15)';
            } else if (statusVal === 'excused') {
                card.className = 'attendance-check-card is-other';
                badge.innerHTML = '<span style="color: var(--color-primary);"><i class="ri-time-line"></i> {{ __('Excused') }}</span>';
                badge.style.background = 'rgba(50,138,241,0.15)';
            } else if (statusVal === 'present') {
                card.className = 'attendance-check-card is-present';
                badge.innerHTML = '<span style="color: #22c55e;"><i class="ri-check-line"></i> {{ __('Present') }}' + (isLate ? ' · {{ __('Late') }}' : '') + '</span>';
                badge.style.background = 'rgba(34,197,94,0.15)';
            } else {
                card.className = 'attendance-check-card is-absent';
                badge.innerHTML = '<span style="color: #ef4444;"><i class="ri-close-line"></i> {{ __('Absent') }} · ' + (noDeduct ? '{{ __('No Deduction') }}' : '{{ __('1 Day') }}') + '</span>';
                badge.style.background = 'rgba(239,68,68,0.15)';
            }

            recalculateCounters();
        }

        function handleOverrideChange(empId) {
            const overrideSelect = document.getElementById('status-override-' + empId);
            const checkbox = document.getElementById('check-' + empId);
            if (overrideSelect && checkbox) {
                checkbox.checked = (overrideSelect.value === 'present');
            }
            updateCardState(empId);
        }

        function setAllCheckboxes(checked) {
            const checkboxes = document.querySelectorAll('.attendance-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checked;
                const empId = cb.value;
                const overrideSelect = document.getElementById('status-override-' + empId);
                if (overrideSelect) {
                    overrideSelect.value = checked ? 'present' : 'absent';
                }
                updateCardState(empId);
            });
            recalculateCounters();
        }

        function recalculateCounters() {
            const checkboxes = document.querySelectorAll('.attendance-checkbox');
            let presentCount = 0;
            let absentCount = 0;

            checkboxes.forEach(cb => {
                const empId = cb.value;
                const overrideSelect = document.getElementById('status-override-' + empId);
                const statusVal = overrideSelect ? overrideSelect.value : (cb.checked ? 'present' : 'absent');

                if (statusVal === 'present') {
                    presentCount++;
                } else if (statusVal === 'absent') {
                    absentCount++;
                }
            });

            const badgePresent = document.getElementById('badge-present-count');
            const badgeAbsent = document.getElementById('badge-absent-count');
            const stickyPresent = document.getElementById('sticky-present-count');
            const stickyAbsent = document.getElementById('sticky-absent-count');

            if (badgePresent) badgePresent.textContent = presentCount;
            if (badgeAbsent) badgeAbsent.textContent = absentCount;
            if (stickyPresent) stickyPresent.textContent = presentCount;
            if (stickyAbsent) stickyAbsent.textContent = absentCount;
        }

        function toggleDrawer(empId) {
            const drawer = document.getElementById('drawer-' + empId);
            if (drawer) {
                drawer.style.display = drawer.style.display === 'none' ? 'block' : 'none';
            }
        }
    </script>
@endsection
