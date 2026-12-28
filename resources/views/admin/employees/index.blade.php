@extends('layouts.app')

@section('title', __('Manage Employees'))
@section('page_header', __('Manage Employees'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('styles')
<style>
    .emp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .emp-kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .emp-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .emp-kpi-label {
        color: var(--text-secondary);
        font-size: 0.84rem;
        margin: 0 0 4px;
    }
    .emp-kpi-value {
        margin: 0;
        font-family: var(--font-title);
        font-size: 1.45rem;
        font-weight: 700;
    }
    .emp-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }
    .emp-filter-pills {
        display: inline-flex;
        gap: 6px;
        padding: 4px;
        background: var(--bg-hover, rgba(255,255,255,0.04));
        border: 1px solid var(--border-color);
        border-radius: 10px;
    }
    .emp-filter-pill {
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-secondary);
        transition: all 0.15s;
    }
    .emp-filter-pill:hover {
        color: var(--text-primary);
    }
    .emp-filter-pill.active {
        background: var(--color-primary);
        color: #fff;
    }
    .emp-search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .emp-search-wrap {
        position: relative;
        width: 240px;
        max-width: 100%;
    }
    .emp-search-wrap i {
        position: absolute;
        top: 50%;
        inset-inline-start: 12px;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
    }
    .emp-search-input {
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
    .emp-search-input:focus {
        border-color: var(--color-primary);
    }
    .emp-table th {
        white-space: nowrap;
        font-size: 0.8rem;
    }
    .emp-table td {
        vertical-align: middle;
    }
    .custom-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        animation: fadeIn 0.25s forwards;
    }
    .custom-modal {
        background: var(--bg-card, #1e1e2d);
        border-radius: 12px;
        padding: 24px;
        width: 90%;
        max-width: 420px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        transform: scale(0.94);
        animation: scaleUp 0.25s forwards;
        border: 1px solid var(--border-color, #2b2b40);
    }
    .modal-icon {
        width: 60px;
        height: 60px;
        background: rgba(241, 65, 108, 0.1);
        color: #f1416c;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin: 0 auto 16px;
    }
    .modal-title {
        color: var(--text-main, #fff);
        margin: 0 0 10px;
        font-family: var(--font-title, sans-serif);
        font-weight: 600;
        font-size: 1.2rem;
    }
    .modal-text {
        color: var(--text-secondary, #92929f);
        margin: 0 0 22px;
        font-size: 0.92rem;
        line-height: 1.5;
    }
    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
    }
    @keyframes fadeIn { to { opacity: 1; } }
    @keyframes scaleUp { to { transform: scale(1); } }
</style>
@endsection

@section('content')
    @php
        $curMonth = date('m');
        $curYear = date('Y');
    @endphp

    <!-- Summary KPI Cards -->
    <div class="emp-kpi-grid">
        <div class="emp-kpi-card" style="border-top: 3px solid var(--color-primary);">
            <div>
                <p class="emp-kpi-label">{{ __('Total Employees') }}</p>
                <h3 class="emp-kpi-value">{{ $stats['total'] }}</h3>
            </div>
            <div class="emp-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
                <i class="ri-team-line"></i>
            </div>
        </div>

        <div class="emp-kpi-card" style="border-top: 3px solid var(--green);">
            <div>
                <p class="emp-kpi-label">{{ __('Active Employees') }}</p>
                <h3 class="emp-kpi-value" style="color: var(--green);">{{ $stats['active'] }}</h3>
            </div>
            <div class="emp-kpi-icon" style="background: rgba(34, 197, 94, 0.12); color: var(--green);">
                <i class="ri-user-follow-line"></i>
            </div>
        </div>

        <div class="emp-kpi-card" style="border-top: 3px solid var(--orange);">
            <div>
                <p class="emp-kpi-label">{{ __('Deactivated Employees') }}</p>
                <h3 class="emp-kpi-value" style="color: {{ $stats['inactive'] > 0 ? 'var(--orange)' : 'var(--text-secondary)' }};">{{ $stats['inactive'] }}</h3>
            </div>
            <div class="emp-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: var(--orange);">
                <i class="ri-user-unfollow-line"></i>
            </div>
        </div>

        <div class="emp-kpi-card" style="border-top: 3px solid #8b5cf6;">
            <div>
                <p class="emp-kpi-label">{{ __('Active Monthly Payroll') }}</p>
                <h3 class="emp-kpi-value" style="color: #8b5cf6;">{{ number_format($stats['monthly_payroll'], 0) }}</h3>
            </div>
            <div class="emp-kpi-icon" style="background: rgba(139, 92, 246, 0.14); color: #8b5cf6;">
                <i class="ri-wallet-3-line"></i>
            </div>
        </div>
    </div>

    <!-- Main Directory Card -->
    <div class="card">
        <div class="emp-toolbar">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Employee Directory') }}</h3>
                <div class="emp-filter-pills">
                    <a href="{{ route('admin.employees.index', array_filter(['q' => $search])) }}" class="emp-filter-pill {{ $status === 'all' ? 'active' : '' }}">
                        {{ __('All') }} ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('admin.employees.index', array_filter(['status' => 'active', 'q' => $search])) }}" class="emp-filter-pill {{ $status === 'active' ? 'active' : '' }}">
                        {{ __('Active') }} ({{ $stats['active'] }})
                    </a>
                    <a href="{{ route('admin.employees.index', array_filter(['status' => 'inactive', 'q' => $search])) }}" class="emp-filter-pill {{ $status === 'inactive' ? 'active' : '' }}">
                        {{ __('Deactivated') }} ({{ $stats['inactive'] }})
                    </a>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <form method="GET" action="{{ route('admin.employees.index') }}" class="emp-search-form">
                    @if($status !== 'all')
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <div class="emp-search-wrap">
                        <i class="ri-search-line"></i>
                        <input type="text" name="q" value="{{ $search }}" class="emp-search-input" placeholder="{{ __('Search employee...') }}">
                    </div>
                    <button type="submit" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.85rem;">
                        <i class="ri-search-line"></i>
                    </button>
                </form>

                <a href="/admin/employees/create" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="ri-user-add-line"></i>
                    <span>{{ __('Add Employee') }}</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table emp-table">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Username') }}</th>
                        <th>{{ __('Compensation') }}</th>
                        <th>{{ __('Services') }}</th>
                        <th style="text-align: center;">{{ __('Status') }}</th>
                        <th style="text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        @php $isActive = $emp->isActive(); @endphp
                        <tr style="{{ !$isActive ? 'opacity: 0.72;' : '' }}">
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="user-avatar" style="width: 40px; height: 40px; font-size: 1rem; flex-shrink: 0;">
                                        {{ mb_strtoupper(mb_substr($emp->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--text-primary);">{{ $emp->name }}</div>
                                        <div style="font-size: 0.78rem; color: var(--text-secondary);">{{ $emp->job_title ?: '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <code style="background: rgba(0, 158, 253, 0.08); color: var(--color-primary-light); padding: 3px 8px; border-radius: 6px; font-size: 0.82rem;">
                                    {{ $emp->username }}
                                </code>
                            </td>

                            <td>
                                @if($emp->payment_type === 'per_project')
                                    <div style="font-weight: 700; color: var(--text-primary);">{{ number_format((float) $emp->project_rate, 2) }}</div>
                                    <div style="font-size: 0.74rem; color: var(--text-secondary);">{{ __('Per Project') }}</div>
                                @else
                                    <div style="font-weight: 700; color: var(--green);">{{ number_format((float) $emp->salary, 2) }}</div>
                                    <div style="font-size: 0.74rem; color: var(--text-secondary);">{{ __('Monthly Salary') }}</div>
                                @endif
                            </td>

                            <td>
                                @if($emp->services->count() > 0)
                                    <div style="display: flex; gap: 5px; flex-wrap: wrap; max-width: 240px;">
                                        @foreach($emp->services as $service)
                                            <span class="badge badge-vacation" style="font-size: 0.74rem; padding: 3px 8px;">{{ $service->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color: var(--text-secondary); font-size: 0.82rem;">—</span>
                                @endif
                            </td>

                            <td style="text-align: center;">
                                @if(!$emp->deactivated_at)
                                    <span class="badge badge-present" style="font-size: 0.76rem;">
                                        <i class="ri-checkbox-circle-line"></i> {{ __('Active') }}
                                    </span>
                                @elseif($isActive)
                                    <span class="badge badge-vacation" style="font-size: 0.75rem;">
                                        {{ __('Stops on') }} {{ $emp->deactivated_at->format('Y-m-d') }}
                                    </span>
                                @else
                                    <span class="badge badge-absent" style="font-size: 0.75rem;">
                                        {{ __('Deactivated since') }} {{ $emp->deactivated_at->format('Y-m-d') }}
                                    </span>
                                @endif
                            </td>

                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="/admin/attendance/details/{{ $emp->id }}/{{ $curMonth }}/{{ $curYear }}" class="btn btn-secondary btn-icon" title="{{ __('Weekly Calendar View') }}" style="text-decoration: none;">
                                        <i class="ri-calendar-todo-line"></i>
                                    </a>
                                    <a href="/admin/salaries/{{ $emp->id }}/details?month={{ $curMonth }}&year={{ $curYear }}" class="btn btn-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25); text-decoration: none;" title="{{ __('Salary Details') }}">
                                        <i class="ri-money-dollar-circle-line"></i>
                                    </a>
                                    <a href="/admin/employees/{{ $emp->id }}/edit" class="btn btn-secondary btn-icon" title="{{ __('Edit Profile') }}" style="text-decoration: none;">
                                        <i class="ri-pencil-fill"></i>
                                    </a>
                                    @if($emp->deactivated_at)
                                        <form action="/admin/employees/{{ $emp->id }}/activate" method="POST" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-icon" style="color: var(--teal);" title="{{ __('Reactivate Employee') }}">
                                                <i class="ri-play-circle-fill"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-secondary btn-icon" style="color: var(--yellow);" onclick="showDeactivatePopup('{{ $emp->id }}', @js($emp->name))" title="{{ __('Deactivate Employee') }}">
                                            <i class="ri-pause-circle-fill"></i>
                                        </button>
                                    @endif
                                    <form action="/admin/employees/{{ $emp->id }}" method="POST" id="delete-form-{{ $emp->id }}" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-icon" onclick="showConfirmPopup('{{ $emp->id }}')" title="{{ __('Delete Employee') }}">
                                            <i class="ri-delete-bin-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 44px 20px;">
                                <i class="ri-user-unfollow-line" style="font-size: 2.8rem; opacity: 0.45; display: block; margin-bottom: 10px;"></i>
                                {{ __('No employees found matching your criteria.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
            <div style="margin-top: 20px;">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

    <!-- Deactivate Employee Modal -->
    <div id="deactivateModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal">
            <div class="modal-icon" style="background: rgba(255, 199, 60, 0.1); color: var(--yellow);">
                <i class="ri-pause-circle-line"></i>
            </div>
            <h4 class="modal-title">{{ __('Deactivate Employee') }}: <span id="deactivateEmpName"></span></h4>
            <p class="modal-text">{{ __('From this date on, the employee will no longer appear in attendance or salaries. Past months are kept.') }}</p>
            <form id="deactivateForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group" style="text-align: start; margin-bottom: 20px;">
                    <label for="deactivated_at">{{ __('Stop Date') }}</label>
                    <input type="date" id="deactivated_at" name="deactivated_at" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeDeactivatePopup()">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('Deactivate') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Confirm Modal -->
    <div id="confirmModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal">
            <div class="modal-icon">
                <i class="ri-alert-line"></i>
            </div>
            <h4 class="modal-title">{{ __('Are you sure?') }}</h4>
            <p class="modal-text">{{ __('Are you sure you want to delete this employee? This action cannot be undone.') }}</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeConfirmPopup()">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">{{ __('Delete') }}</button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let formToSubmitId = null;

    function showConfirmPopup(empId) {
        formToSubmitId = 'delete-form-' + empId;
        document.getElementById('confirmModal').style.display = 'flex';
    }

    function showDeactivatePopup(empId, empName) {
        document.getElementById('deactivateForm').action = '/admin/employees/' + empId + '/deactivate';
        document.getElementById('deactivateEmpName').textContent = empName;
        document.getElementById('deactivateModal').style.display = 'flex';
    }

    function closeDeactivatePopup() {
        document.getElementById('deactivateModal').style.display = 'none';
    }

    function closeConfirmPopup() {
        document.getElementById('confirmModal').style.display = 'none';
        formToSubmitId = null;
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (formToSubmitId) {
            document.getElementById(formToSubmitId).submit();
        }
    });
</script>
@endsection
