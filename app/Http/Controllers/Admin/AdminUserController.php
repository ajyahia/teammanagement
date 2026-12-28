<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $status = $request->input('status', 'all');
        $today = today()->toDateString();

        $allEmployees = User::where('role', 'employee')->get();
        $stats = [
            'total' => $allEmployees->count(),
            'active' => $allEmployees->filter(fn($e) => $e->isActive($today))->count(),
            'inactive' => $allEmployees->filter(fn($e) => !$e->isActive($today))->count(),
            'monthly_payroll' => $allEmployees
                ->filter(fn($e) => $e->isActive($today) && $e->payment_type !== 'per_project')
                ->sum('salary'),
        ];

        $query = User::with('services')
            ->where('role', 'employee')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%")
                      ->orWhere('job_title', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn($q) => $q->activeOn($today))
            ->when($status === 'inactive', fn($q) => $q->whereNotNull('deactivated_at')->where('deactivated_at', '<=', $today));

        $employees = $query
            ->orderByRaw('deactivated_at IS NOT NULL')
            ->orderBy('name', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.index', compact('employees', 'stats', 'search', 'status'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        $services = Service::all();
        return view('admin.employees.create', compact('services'));
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'job_title' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'string', Rule::in(['admin', 'employee'])],
            'salary' => ['required_if:payment_type,monthly_salary', 'nullable', 'numeric', 'min:0'],
            'payment_type' => ['required', 'string', Rule::in(['monthly_salary', 'per_project'])],
            'project_rate' => ['required_if:payment_type,per_project', 'nullable', 'numeric', 'min:0'],
            'services' => ['nullable', 'array'],
            'services.*' => ['exists:services,id'],
        ]);

        $validatedData['password_text'] = $validatedData['password'];
        $user = User::create($validatedData);

        if (isset($validatedData['services'])) {
            $user->services()->sync($validatedData['services']);
        }

        return redirect()->route('admin.employees.index')->with('success', __('Employee created successfully.'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(User $employee)
    {
        $services = Service::all();
        $employee->load('services');
        return view('admin.employees.edit', compact('employee', 'services'));
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, User $employee)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'job_title' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($employee->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'string', Rule::in(['admin', 'employee'])],
            'salary' => ['required_if:payment_type,monthly_salary', 'nullable', 'numeric', 'min:0'],
            'payment_type' => ['required', 'string', Rule::in(['monthly_salary', 'per_project'])],
            'project_rate' => ['required_if:payment_type,per_project', 'nullable', 'numeric', 'min:0'],
            'services' => ['nullable', 'array'],
            'services.*' => ['exists:services,id'],
        ]);

        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        } else {
            $validatedData['password_text'] = $validatedData['password'];
        }

        $employee->update($validatedData);

        if (isset($validatedData['services'])) {
            $employee->services()->sync($validatedData['services']);
        } else {
            $employee->services()->detach();
        }

        return redirect()->route('admin.employees.index')->with('success', __('Employee updated successfully.'));
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(User $employee)
    {
        if ($employee->id === auth()->id()) {
            return redirect()->route('admin.employees.index')->with('error', 'You cannot delete yourself.');
        }

        $employee->delete();
        return redirect()->route('admin.employees.index')->with('success', __('Employee deleted successfully.'));
    }

    /**
     * Deactivate the employee starting from the given date.
     * From that date on they no longer appear in attendance or salaries; past history is kept.
     */
    public function deactivate(Request $request, User $employee)
    {
        if ($employee->id === auth()->id()) {
            return redirect()->route('admin.employees.index')->with('error', 'You cannot deactivate yourself.');
        }

        $validatedData = $request->validate([
            'deactivated_at' => ['required', 'date'],
        ]);

        $employee->update(['deactivated_at' => $validatedData['deactivated_at']]);

        return redirect()->route('admin.employees.index')->with('success', __('Employee deactivated successfully.'));
    }

    /**
     * Reactivate a previously deactivated employee.
     */
    public function activate(User $employee)
    {
        $employee->update(['deactivated_at' => null]);

        return redirect()->route('admin.employees.index')->with('success', __('Employee reactivated successfully.'));
    }
}
