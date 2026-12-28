<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) ($request->input('year') ?: now()->year);
        $month = (int) $request->input('month');
        $month = ($month >= 1 && $month <= 12) ? $month : null;
        $search = trim((string) $request->input('q'));
        $type = $request->input('type', 'all');

        // Totals per month for the selected year
        $monthlyTotals = array_fill(1, 12, 0.0);
        $yearExpenses = Expense::whereYear('expense_date', $year)->get(['amount', 'expense_date', 'project_id']);
        $yearExpenses->each(function ($e) use (&$monthlyTotals) {
            $monthlyTotals[(int) $e->expense_date->format('n')] += (float) $e->amount;
        });
        $yearTotal = array_sum($monthlyTotals);
        $monthTotal = $month ? $monthlyTotals[$month] : null;
        $activeMonthsCount = collect($monthlyTotals)->filter(fn($v) => $v > 0)->count();
        $avgMonthly = $activeMonthsCount > 0 ? round($yearTotal / $activeMonthsCount, 2) : 0.0;

        $years = Expense::pluck('expense_date')->map(fn($d) => (int) \Carbon\Carbon::parse($d)->format('Y'))
            ->push($year, (int) now()->year)->unique()->sortDesc()->values();

        $baseQuery = Expense::with(['project.client', 'project.service'])
            ->whereYear('expense_date', $year)
            ->when($month, fn($q) => $q->whereMonth('expense_date', $month))
            ->when($type === 'general', fn($q) => $q->whereNull('project_id'))
            ->when($type === 'project', fn($q) => $q->whereNotNull('project_id'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('title', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%");
                });
            });

        $filteredCount = (clone $baseQuery)->count();
        $projectExpensesTotal = (clone $baseQuery)->whereNotNull('project_id')->sum('amount');

        $expenses = $baseQuery->latest('expense_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.expenses.index', compact(
            'expenses',
            'year',
            'month',
            'years',
            'monthlyTotals',
            'yearTotal',
            'monthTotal',
            'avgMonthly',
            'filteredCount',
            'projectExpensesTotal',
            'search',
            'type'
        ));
    }

    public function create()
    {
        $projects = Project::with(['client', 'service'])->latest()->get();
        return view('admin.expenses.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Expense::create($validated);

        return redirect()->route('admin.expenses.index')->with('success', __('Expense added successfully'));
    }

    public function edit(Expense $expense)
    {
        $projects = Project::with(['client', 'service'])->latest()->get();
        return view('admin.expenses.edit', compact('expense', 'projects'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('admin.expenses.index')->with('success', __('Expense updated successfully'));
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.expenses.index')->with('success', __('Expense deleted successfully'));
    }
}
