<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AttendanceRecord;
use Illuminate\Http\Request;

class AdminAttendanceController extends Controller
{
    /**
     * Display a listing of attendance records for a specific date.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $employees = User::where('role', 'employee')->activeOn($date)->get();
        
        // Fetch all attendance records for this date, keyed by user_id
        $attendanceRecords = AttendanceRecord::whereDate('date', $date)
            ->get()
            ->keyBy('user_id');

        // Check if date is a holiday (weekly or specific)
        $dayOfWeek = (int) date('w', strtotime($date));
        $weeklyHolidaysJson = \App\Models\Setting::getVal('weekly_holidays', '[]');
        $weeklyHolidays = array_map('intval', json_decode($weeklyHolidaysJson, true) ?? []);
        $isWeeklyHoliday = in_array($dayOfWeek, $weeklyHolidays, true);

        $specificHoliday = \App\Models\SpecificHoliday::whereDate('date', $date)->first();
        $isHoliday = $isWeeklyHoliday || $specificHoliday !== null;

        $holidayName = '';
        if ($specificHoliday) {
            $holidayName = $specificHoliday->name ?: __('Official Holiday');
        } elseif ($isWeeklyHoliday) {
            $holidayName = __('Weekly Holiday');
        }

        $attendanceService = app(\App\Services\AttendanceService::class);
        $serviceHolidays = $attendanceService->holidays((int) date('m', strtotime($date)), (int) date('Y', strtotime($date)));
        $impliedPresentIds = [];
        if (!$isHoliday) {
            foreach ($employees as $emp) {
                if (!$attendanceRecords->has($emp->id) && $attendanceService->isImpliedPresent($emp, $date, $serviceHolidays)) {
                    $impliedPresentIds[] = $emp->id;
                }
            }
        }

        return view('admin.attendance.index', compact(
            'employees',
            'attendanceRecords',
            'date',
            'isHoliday',
            'holidayName',
            'weeklyHolidays',
            'impliedPresentIds'
        ));
    }

    /**
     * Store or update an attendance record for a specific employee and date.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:present,absent,vacation,excused'],
            'no_deduction' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        // Holiday Check
        $date = $validatedData['date'];
        $dayOfWeek = (int) date('w', strtotime($date));
        $weeklyHolidays = array_map('intval', json_decode(\App\Models\Setting::getVal('weekly_holidays', '[]'), true) ?? []);
        $isHoliday = in_array($dayOfWeek, $weeklyHolidays, true) || \App\Models\SpecificHoliday::whereDate('date', $date)->exists();

        if ($isHoliday) {
            return redirect()->back()->with('error', __('Cannot mark attendance on a holiday.'));
        }

        if (!User::find($validatedData['user_id'])->isActive($date)) {
            return redirect()->back()->with('error', __('This employee is deactivated on this date.'));
        }

        $noDeduction = in_array($validatedData['status'], ['absent', 'vacation'], true)
            ? $request->boolean('no_deduction')
            : false;

        $attendance = AttendanceRecord::updateOrCreate(
            [
                'user_id' => $validatedData['user_id'],
                'date' => $validatedData['date'],
            ],
            [
                'status' => $validatedData['status'],
                'no_deduction' => $noDeduction,
                'notes' => $validatedData['notes'] ?? null,
                'created_by' => auth()->id(),
            ]
        );

        return redirect()->route('admin.attendance.index', ['date' => $validatedData['date']])
            ->with('success', __('Attendance record saved successfully.'));
    }

    /**
     * Bulk save attendance via checkboxes: checked employees are present, unchecked are absent.
     */
    public function bulkStore(Request $request)
    {
        $validatedData = $request->validate([
            'date' => ['required', 'date'],
            'present_ids' => ['nullable', 'array'],
            'present_ids.*' => ['exists:users,id'],
            'no_deduction_ids' => ['nullable', 'array'],
            'no_deduction_ids.*' => ['exists:users,id'],
            'late_ids' => ['nullable', 'array'],
            'late_ids.*' => ['exists:users,id'],
            'holiday_work_ids' => ['nullable', 'array'],
            'holiday_work_ids.*' => ['exists:users,id'],
            'overtime_hours' => ['nullable', 'array'],
            'overtime_hours.*' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'statuses' => ['nullable', 'array'],
            'notes' => ['nullable', 'array'],
        ]);

        $date = $validatedData['date'];

        // Holiday Check
        $dayOfWeek = (int) date('w', strtotime($date));
        $weeklyHolidays = array_map('intval', json_decode(\App\Models\Setting::getVal('weekly_holidays', '[]'), true) ?? []);
        $isHoliday = in_array($dayOfWeek, $weeklyHolidays, true) || \App\Models\SpecificHoliday::whereDate('date', $date)->exists();

        $employees = User::where('role', 'employee')->activeOn($date)->get();
        $notes = $request->input('notes', []);
        $overtimeInputs = $request->input('overtime_hours', []);

        if ($isHoliday) {
            if (!$request->boolean('is_holiday_work')) {
                return redirect()->back()->with('error', __('Cannot mark attendance on a holiday.'));
            }

            $holidayWorkIds = collect($request->input('holiday_work_ids', []))->map(fn($id) => (int)$id)->all();
            $workedCount = 0;

            foreach ($employees as $emp) {
                $empId = $emp->id;
                $existing = AttendanceRecord::where('user_id', $empId)->whereDate('date', $date)->first();

                if (in_array($empId, $holidayWorkIds, true)) {
                    $workedCount++;
                    $payload = [
                        'status' => 'present',
                        'no_deduction' => false,
                        'is_late' => false,
                        'overtime_hours' => max(0, round((float) ($overtimeInputs[$empId] ?? 0), 2)),
                        'holiday_work' => true,
                        'notes' => !empty($notes[$empId]) ? $notes[$empId] : null,
                        'created_by' => auth()->id(),
                    ];
                    if ($existing) {
                        $existing->update($payload);
                    } else {
                        AttendanceRecord::create(array_merge(['user_id' => $empId, 'date' => $date], $payload));
                    }
                } elseif ($existing && $existing->holiday_work) {
                    $existing->delete();
                }
            }

            return redirect()->route('admin.attendance.index', ['date' => $date])
                ->with('success', __('Holiday work saved successfully (:count employees marked at 2x daily rate).', ['count' => $workedCount]));
        }

        $presentIds = collect($request->input('present_ids', []))->map(fn($id) => (int)$id)->all();
        $noDeductionIds = collect($request->input('no_deduction_ids', []))->map(fn($id) => (int)$id)->all();
        $lateIds = collect($request->input('late_ids', []))->map(fn($id) => (int)$id)->all();
        $customStatuses = $request->input('statuses', []);

        $presentCount = 0;
        $absentCount = 0;

        foreach ($employees as $emp) {
            $empId = $emp->id;
            $note = !empty($notes[$empId]) ? $notes[$empId] : null;

            // Prefer explicit status selection (present / absent / vacation / excused), fallback to checkbox
            if (!empty($customStatuses[$empId]) && in_array($customStatuses[$empId], ['present', 'absent', 'vacation', 'excused'], true)) {
                $status = $customStatuses[$empId];
                if ($status === 'present') {
                    $presentCount++;
                } elseif ($status === 'absent') {
                    $absentCount++;
                }
            } elseif (in_array($empId, $presentIds, true)) {
                $status = 'present';
                $presentCount++;
            } else {
                $status = 'absent';
                $absentCount++;
            }

            $noDeduction = in_array($status, ['absent', 'vacation'], true) && in_array($empId, $noDeductionIds, true);
            $isLate = ($status === 'present') && in_array($empId, $lateIds, true);
            $overtime = ($status === 'present') ? max(0, round((float) ($overtimeInputs[$empId] ?? 0), 2)) : 0;

            $existing = AttendanceRecord::where('user_id', $empId)->whereDate('date', $date)->first();
            $payload = [
                'status' => $status,
                'no_deduction' => $noDeduction,
                'is_late' => $isLate,
                'overtime_hours' => $overtime,
                'holiday_work' => false,
                'notes' => $note,
                'created_by' => auth()->id(),
            ];
            if ($existing) {
                $existing->update($payload);
            } else {
                AttendanceRecord::create(array_merge(['user_id' => $empId, 'date' => $date], $payload));
            }
        }

        return redirect()->route('admin.attendance.index', ['date' => $date])
            ->with('success', __('Attendance saved successfully (:present Present, :absent Absent).', [
                'present' => $presentCount,
                'absent' => $absentCount
            ]));
    }

    /**
     * Mark all employees as present for a specific date.
     */
    public function markAllPresent(Request $request)
    {
        $validatedData = $request->validate([
            'date' => ['required', 'date'],
        ]);

        $date = $validatedData['date'];

        // Holiday Check
        $dayOfWeek = (int) date('w', strtotime($date));
        $weeklyHolidays = array_map('intval', json_decode(\App\Models\Setting::getVal('weekly_holidays', '[]'), true) ?? []);
        $isHoliday = in_array($dayOfWeek, $weeklyHolidays, true) || \App\Models\SpecificHoliday::whereDate('date', $date)->exists();

        if ($isHoliday) {
            return redirect()->back()->with('error', __('Cannot mark attendance on a holiday.'));
        }

        $employees = User::where('role', 'employee')->activeOn($date)->get();

        foreach ($employees as $emp) {
            AttendanceRecord::updateOrCreate(
                [
                    'user_id' => $emp->id,
                    'date' => $date,
                ],
                [
                    'status' => 'present',
                    'created_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('admin.attendance.index', ['date' => $date])
            ->with('success', 'All employees marked as present.');
    }

    /**
     * Delete an attendance record.
     */
    public function destroy(AttendanceRecord $attendance)
    {
        $date = $attendance->date->format('Y-m-d');
        $attendance->delete();

        return redirect()->route('admin.attendance.index', ['date' => $date])
            ->with('success', 'Attendance record deleted successfully.');
    }

    /**
     * Display listing of employees with their monthly summaries.
     */
    public function months(Request $request)
    {
        $month = sprintf('%02d', (int) $request->input('month', date('m')));
        $year = (int) $request->input('year', date('Y'));

        $employees = User::where('role', 'employee')
            ->activeInMonth($month, $year)
            ->orderBy('name', 'asc')
            ->get();

        // Map summaries for each employee
        $service = app(\App\Services\AttendanceService::class);
        $summaries = [];
        foreach ($employees as $emp) {
            $summaries[$emp->id] = $service->summary($emp, (int) $month, $year);
        }

        return view('admin.attendance.months', compact('employees', 'summaries', 'month', 'year'));
    }

    /**
     * Display monthly attendance details in a Saturday-to-Friday weeks table.
     */
    public function details(User $employee, $month, $year)
    {
        $month = sprintf('%02d', (int) $month);
        $year = (int) $year;

        $weeks = $this->getWeeklyAttendance($employee->id, $month, $year);
        $summary = app(\App\Services\AttendanceService::class)->summary($employee, (int) $month, $year);

        return view('admin.attendance.details', compact('employee', 'weeks', 'summary', 'month', 'year'));
    }

    /**
     * Helper to group a month's attendance records into Saturday-to-Friday calendar weeks.
     */
    private function getWeeklyAttendance($userId, $month, $year)
    {
        $service = app(\App\Services\AttendanceService::class);
        $user = User::findOrFail($userId);
        $serviceHolidays = $service->holidays((int) $month, (int) $year);
        $records = AttendanceRecord::where('user_id', $userId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->keyBy(fn($r) => $r->date->format('Y-m-d'));

        $weeklyHolidaysJson = \App\Models\Setting::getVal('weekly_holidays', '[]');
        $weeklyHolidays = array_map('intval', json_decode($weeklyHolidaysJson, true) ?? []);
        $specificHolidays = \App\Models\SpecificHoliday::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->pluck('date')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->toArray();

        $firstDay = strtotime(sprintf('%04d-%02d-01', (int) $year, (int) $month));
        $lastDay = strtotime("last day of this month", $firstDay);

        $dayOfWeek = date('w', $firstDay); // Sunday = 0, Saturday = 6
        $daysToSubtract = ($dayOfWeek + 1) % 7; // Get preceding Saturday offset
        $startInterval = strtotime("-$daysToSubtract days", $firstDay);

        $weeks = [];
        $current = $startInterval;
        $weekNum = 1;

        while ($current <= $lastDay) {
            $week = [
                'week_number' => $weekNum++,
                'days' => []
            ];

            // Day index order: Saturday (6), Sunday (0), Monday (1), Tuesday (2), Wednesday (3), Thursday (4), Friday (5)
            $dayOrder = [6, 0, 1, 2, 3, 4, 5];

            foreach ($dayOrder as $wIndex) {
                $dateStr = date('Y-m-d', $current);
                $currentMonth = (int) date('m', $current);

                if ($currentMonth === (int) $month) {
                    $record = $records->get($dateStr);
                    $isHoliday = in_array($wIndex, $weeklyHolidays, true) || in_array($dateStr, $specificHolidays, true);
                    $week['days'][$wIndex] = [
                        'date' => $dateStr,
                        'day_num' => date('d', $current),
                        'status' => $record ? $record->status : ($service->isImpliedPresent($user, $dateStr, $serviceHolidays) ? 'present' : 'none'),
                        'notes' => $record ? $record->notes : '',
                        'is_holiday' => $isHoliday,
                        'no_deduction' => $record ? (bool) $record->no_deduction : false,
                        'is_late' => $record ? (bool) $record->is_late : false,
                        'overtime_hours' => $record ? (float) $record->overtime_hours : 0.0,
                        'holiday_work' => $record ? (bool) $record->holiday_work : false,
                    ];
                } else {
                    $week['days'][$wIndex] = null;
                }

                $current = strtotime("+1 day", $current);
            }

            $weeks[] = $week;
        }

        return $weeks;
    }
}
