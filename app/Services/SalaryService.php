<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\SpecificHoliday;
use App\Models\SalaryAdjustment;
use App\Models\AttendanceRecord;
use App\Models\SalaryPayment;
use App\Models\User;
use Carbon\Carbon;

class SalaryService
{
    /** Standard monthly working days used to calculate daily rate (salary / 26). */
    public const STANDARD_WORKING_DAYS = 26;

    /** Monthly commitment bonus rate (5% when zero unexcused absences & zero late days). */
    public const COMMITMENT_BONUS_RATE = 0.05;

    /**
     * Expected working days in a month (fixed 26 standard working days).
     */
    public function calculateExpectedWorkingDays($month, $year)
    {
        return self::STANDARD_WORKING_DAYS;
    }

    /**
     * Compute attendance metrics for a month's records:
     * - Absent (without no_deduction) = 1.0 day deduction
     * - Vacation (without no_deduction) = 0.5 day deduction
     * - Present / Excused / no_deduction = 0 days deduction
     * - Late days (is_late = true) disqualify from 5% commitment bonus
     * - Holiday work (holiday_work = true) = 2x daily wage per day
     * - Overtime hours = 2x compensatory credit hours
     */
    public function summarizeDeductionDays($records): array
    {
        $absent = $records->where('status', 'absent');
        $vacation = $records->where('status', 'vacation');

        $deductibleAbsent = $absent->filter(fn($r) => !$r->no_deduction)->count();
        $deductibleVacation = $vacation->filter(fn($r) => !$r->no_deduction)->count();
        $lateDays = $records->filter(fn($r) => (bool) $r->is_late)->count();
        $holidayWorkDays = $records->filter(fn($r) => (bool) $r->holiday_work)->count();
        $overtimeHours = round((float) $records->sum('overtime_hours'), 2);

        return [
            'absent_days' => $absent->count(),
            'vacation_days' => $vacation->count(),
            'deductible_absent_days' => $deductibleAbsent,
            'deductible_vacation_days' => $deductibleVacation,
            'deductible_days' => $deductibleAbsent + ($deductibleVacation * 0.5),
            'late_days' => $lateDays,
            'holiday_work_days' => $holidayWorkDays,
            'overtime_hours' => $overtimeHours,
            'overtime_credit_hours' => round($overtimeHours * 2, 2),
            'commitment_eligible' => ($deductibleAbsent === 0 && $lateDays === 0),
        ];
    }

    /**
     * Generate monthly salaries report for all employees (optimised query).
     */
    public function getMonthlySalariesReport($month, $year)
    {
        $month = sprintf('%02d', $month);
        $expectedWorkingDays = $this->calculateExpectedWorkingDays($month, $year);

        $employees = User::where('role', 'employee')->activeInMonth($month, $year)->orderBy('name', 'asc')->get();
        $allAdjustments = SalaryAdjustment::where('month', (int)$month)->where('year', (int)$year)->get()->groupBy('user_id');
        $attendanceRecords = AttendanceRecord::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->groupBy('user_id');
        $allPayments = SalaryPayment::where('month', (int)$month)->where('year', (int)$year)->get()->groupBy('user_id');

        $reports = [];
        foreach ($employees as $emp) {
            $empRecords = $attendanceRecords->get($emp->id, collect());
            $deductionSummary = $this->summarizeDeductionDays($empRecords);
            
            if ($emp->payment_type === 'per_project') {
                $monthlyProjectsCount = $emp->projects()->whereYear('projects.created_at', $year)->whereMonth('projects.created_at', $month)->count();
                $baseSalary = (float)$emp->project_rate * $monthlyProjectsCount;
                $absentDeduction = 0.00;
                $holidayWorkBonus = 0.00;
                $commitmentBonus = 0.00;
            } else {
                $baseSalary = (float)$emp->salary;
                $deductionPerDay = $expectedWorkingDays > 0 ? $baseSalary / $expectedWorkingDays : 0.00;
                $absentDeduction = round($deductionPerDay * $deductionSummary['deductible_days'], 2);
                $holidayWorkBonus = round($deductionPerDay * 2 * $deductionSummary['holiday_work_days'], 2);
                $commitmentBonus = ($baseSalary > 0 && $deductionSummary['commitment_eligible'])
                    ? round($baseSalary * self::COMMITMENT_BONUS_RATE, 2)
                    : 0.00;
            }

            $userAdjustments = $allAdjustments->get($emp->id, collect());
            $manualBonus = (float) ($userAdjustments->where('type', 'bonus')->sum('amount') + $userAdjustments->sum('bonus'));
            $advances = (float) $userAdjustments->where('type', 'advance')->sum('amount');
            $manualDeductionOnly = (float) ($userAdjustments->where('type', 'deduction')->sum('amount') + $userAdjustments->sum('deduction'));
            $manualDeduction = $manualDeductionOnly + $advances;

            $deductionsWithoutAdvances = round($absentDeduction + $manualDeductionOnly, 2);
            $totalDeductions = round($absentDeduction + $manualDeduction, 2);
            $totalBonuses = round($manualBonus + $commitmentBonus + $holidayWorkBonus, 2);

            $netSalary = round($baseSalary - $totalDeductions + $totalBonuses, 2);

            // Hide employees with absolutely no financial activity this month
            if ($baseSalary == 0 && $totalBonuses == 0 && $totalDeductions == 0 && !$allPayments->has($emp->id)) {
                continue;
            }

            $reports[] = [
                'employee' => $emp,
                'base_salary' => $baseSalary,
                'absent_deduction' => $absentDeduction,
                'deductible_days' => $deductionSummary['deductible_days'],
                'late_days' => $deductionSummary['late_days'],
                'holiday_work_days' => $deductionSummary['holiday_work_days'],
                'holiday_work_bonus' => $holidayWorkBonus,
                'commitment_bonus' => $commitmentBonus,
                'commitment_eligible' => $deductionSummary['commitment_eligible'],
                'overtime_hours' => $deductionSummary['overtime_hours'],
                'overtime_credit_hours' => $deductionSummary['overtime_credit_hours'],
                'manual_bonus' => $manualBonus,
                'manual_deduction' => $manualDeductionOnly,
                'deductions_without_advances' => $deductionsWithoutAdvances,
                'advances' => $advances,
                'total_deductions' => $totalDeductions,
                'total_bonuses' => $totalBonuses,
                'net_salary' => $netSalary,
                'is_paid' => $allPayments->has($emp->id),
            ];
        }

        return [
            'reports' => $reports,
            'expectedWorkingDays' => $expectedWorkingDays
        ];
    }

    /**
     * Calculate salary details for a specific employee for a given month and year.
     */
    public function calculateEmployeeMonthlySalary(User $user, $month, $year, $expectedWorkingDays = null)
    {
        $month = sprintf('%02d', $month);
        
        if ($expectedWorkingDays === null) {
            $expectedWorkingDays = $this->calculateExpectedWorkingDays($month, $year);
        }

        $workStart = $user->work_start_time ?? Setting::getVal('default_work_start', '09:00');
        $workEnd = $user->work_end_time ?? Setting::getVal('default_work_end', '17:00');

        $start = Carbon::parse($workStart);
        $end = Carbon::parse($workEnd);
        $shiftHours = $start->diffInMinutes($end) / 60.0;
        if ($shiftHours <= 0) {
            $shiftHours = 8.0; // Fallback
        }

        $expectedWorkingHours = $expectedWorkingDays * $shiftHours;

        $monthRecords = AttendanceRecord::where('user_id', $user->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $deductionSummary = $this->summarizeDeductionDays($monthRecords);
        $attendanceSummary = app(AttendanceService::class)->summary($user, (int)$month, (int)$year);

        $absentDays = $deductionSummary['absent_days'];
        $vacationDays = $deductionSummary['vacation_days'];
        $presentDays = $attendanceSummary['present'];

        if ($user->payment_type === 'per_project') {
            $monthlyProjectsCount = $user->projects()->whereYear('projects.created_at', $year)->whereMonth('projects.created_at', $month)->count();
            $baseSalary = (float)$user->project_rate * $monthlyProjectsCount;
            $absentDeduction = 0.00;
            $holidayWorkBonus = 0.00;
            $commitmentBonus = 0.00;
        } else {
            $baseSalary = (float)$user->salary;
            $deductionPerDay = $expectedWorkingDays > 0 ? $baseSalary / $expectedWorkingDays : 0.00;
            $absentDeduction = round($deductionPerDay * $deductionSummary['deductible_days'], 2);
            $holidayWorkBonus = round($deductionPerDay * 2 * $deductionSummary['holiday_work_days'], 2);
            $commitmentBonus = ($baseSalary > 0 && $deductionSummary['commitment_eligible'])
                ? round($baseSalary * self::COMMITMENT_BONUS_RATE, 2)
                : 0.00;
        }

        $adjustments = SalaryAdjustment::where('user_id', $user->id)
            ->where('month', (int)$month)
            ->where('year', (int)$year)
            ->orderBy('created_at', 'desc')
            ->get();

        $manualBonus = (float) ($adjustments->where('type', 'bonus')->sum('amount') + $adjustments->sum('bonus'));
        $advances = (float) $adjustments->where('type', 'advance')->sum('amount');
        $manualDeductionOnly = (float) ($adjustments->where('type', 'deduction')->sum('amount') + $adjustments->sum('deduction'));
        $manualDeduction = $manualDeductionOnly + $advances;

        $totalBonuses = round($manualBonus + $commitmentBonus + $holidayWorkBonus, 2);
        $netSalary = round($baseSalary - $absentDeduction - $manualDeduction + $totalBonuses, 2);

        return [
            'expected_working_days' => $expectedWorkingDays,
            'expected_working_hours' => $expectedWorkingHours,
            'shift_hours' => $shiftHours,
            'absent_days' => $absentDays,
            'vacation_days' => $vacationDays,
            'deductible_absent_days' => $deductionSummary['deductible_absent_days'],
            'deductible_vacation_days' => $deductionSummary['deductible_vacation_days'],
            'deductible_days' => $deductionSummary['deductible_days'],
            'late_days' => $deductionSummary['late_days'],
            'holiday_work_days' => $deductionSummary['holiday_work_days'],
            'holiday_work_bonus' => $holidayWorkBonus,
            'commitment_bonus' => $commitmentBonus,
            'commitment_eligible' => $deductionSummary['commitment_eligible'],
            'overtime_hours' => $deductionSummary['overtime_hours'],
            'overtime_credit_hours' => $deductionSummary['overtime_credit_hours'],
            'present_days' => $presentDays,
            'absent_deduction' => $absentDeduction,
            'base_salary' => $baseSalary,
            'manual_bonus' => $manualBonus,
            'total_bonuses' => $totalBonuses,
            'advances' => $advances,
            'manual_deduction_only' => $manualDeductionOnly,
            'manual_deduction' => $manualDeduction,
            'net_salary' => $netSalary,
            'adjustments' => $adjustments
        ];
    }

    /**
     * Get the chronological history of salaries for an employee.
     */
    public function getEmployeeSalaryHistory(User $user)
    {
        if (config('database.default') === 'sqlite') {
            $attendanceMonths = AttendanceRecord::where('user_id', $user->id)
                ->selectRaw('strftime("%Y", date) as year, strftime("%m", date) as month')
                ->groupBy('year', 'month')
                ->get();
        } else {
            $attendanceMonths = AttendanceRecord::where('user_id', $user->id)
                ->selectRaw('YEAR(date) as year, MONTH(date) as month')
                ->groupBy('year', 'month')
                ->get();
        }

        $adjustmentMonths = SalaryAdjustment::where('user_id', $user->id)
            ->select('year', 'month')
            ->groupBy('year', 'month')
            ->get();

        $historyMonths = $attendanceMonths->concat($adjustmentMonths)
            ->map(function ($item) {
                return [
                    'year' => (int)$item->year,
                    'month' => (int)$item->month,
                ];
            })
            ->unique(function ($item) {
                return $item['year'] . '-' . $item['month'];
            })
            ->sortByDesc(function ($item) {
                return sprintf('%04d%02d', $item['year'], $item['month']);
            });

        $historyReports = [];
        foreach ($historyMonths as $hm) {
            $hMonth = sprintf('%02d', $hm['month']);
            $hYear = $hm['year'];

            $report = $this->calculateEmployeeMonthlySalary($user, $hMonth, $hYear);

            $hPayment = SalaryPayment::where('user_id', $user->id)
                ->where('month', (int)$hMonth)
                ->where('year', (int)$hYear)
                ->first();
            $hIsPaid = $hPayment !== null;

            $historyReports[] = [
                'month' => $hm['month'],
                'year' => $hYear,
                'base_salary' => $report['base_salary'],
                'absent_days' => $report['absent_days'],
                'absent_deduction' => $report['absent_deduction'],
                'manual_bonus' => $report['manual_bonus'],
                'manual_deduction' => $report['manual_deduction'],
                'net_salary' => $report['net_salary'],
                'is_paid' => $hIsPaid,
            ];
        }

        return $historyReports;
    }
}
