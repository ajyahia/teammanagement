<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminAttendanceController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminSalaryController;
use App\Http\Controllers\Admin\AdminPolicyController;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Employee\EmployeeProfileController;
use App\Http\Controllers\Employee\EmployeeAttendanceController;
use App\Http\Controllers\Employee\EmployeeSalaryController;
use App\Http\Controllers\Employee\EmployeePolicyController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ProjectPaymentController as AdminProjectPaymentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ExpenseController as AdminExpenseController;
use App\Http\Controllers\Employee\ProjectController as EmployeeProjectController;
use App\Http\Controllers\Client\ClientAuthController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientProjectController;

// Redirect root to dashboard (which handles role-based redirects) or login
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin' 
            ? redirect('/admin/dashboard') 
            : redirect('/employee/dashboard');
    }
    return redirect('/login');
});

// Guest Routes (Authentication)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Client Portal Guest Routes
Route::get('/client', function () {
    return auth('client')->check()
        ? redirect()->route('client.dashboard')
        : redirect()->route('client.login');
});
Route::middleware('guest:client')->prefix('client')->name('client.')->group(function () {
    Route::get('/login', [ClientAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [ClientAuthController::class, 'login']);
});

// Client Portal Authenticated Routes
Route::middleware('auth:client')->prefix('client')->name('client.')->group(function () {
    Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/wallet', [ClientDashboardController::class, 'wallet'])->name('wallet.index');
    Route::get('/projects', [ClientProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ClientProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/{section}', [ClientProjectController::class, 'show'])->whereIn('section', ['payments', 'contract'])->name('projects.section');
    Route::get('/profile', [\App\Http\Controllers\Client\ClientProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Client\ClientProfileController::class, 'update'])->name('profile.update');
    Route::get('/messages', [ClientProjectController::class, 'messages'])->name('messages.index');
    Route::get('/projects/{project}/messages', [ClientProjectController::class, 'projectMessages'])->name('projects.messages.show');
    Route::post('/projects/{project}/messages', [ClientProjectController::class, 'storeMessage'])->name('projects.messages.store');
});

// Partner Portal
Route::get('/partner', function () {
    return auth('partner')->check()
        ? redirect()->route('partner.projects.index')
        : redirect()->route('partner.login');
});
Route::middleware('guest:partner')->prefix('partner')->name('partner.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Partner\PartnerPortalController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Partner\PartnerPortalController::class, 'login']);
});
Route::middleware('auth:partner')->prefix('partner')->name('partner.')->group(function () {
    $portal = \App\Http\Controllers\Partner\PartnerPortalController::class;
    Route::post('/logout', [$portal, 'logout'])->name('logout');
    Route::get('/projects', [$portal, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [$portal, 'show'])->name('projects.show');
    Route::get('/projects/{project}/{section}', [$portal, 'show'])->whereIn('section', ['installments', 'sales', 'contract'])->name('projects.section');
    Route::get('/profile', [$portal, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [$portal, 'updateProfile'])->name('profile.update');
    Route::get('/messages', [$portal, 'messages'])->name('messages.index');
    Route::get('/projects/{project}/messages', [$portal, 'projectMessages'])->name('projects.messages.show');
    Route::post('/projects/{project}/messages', [$portal, 'storeMessage'])->name('projects.messages.store');
});

// Authenticated Routes (Admin/Employee)
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Admin Group
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Treasury
        Route::get('/treasury', [\App\Http\Controllers\Admin\TreasuryController::class, 'index'])->name('treasury.index');

        // Employee Management (CRUD)
        Route::resource('employees', AdminUserController::class)->except(['show']);
        Route::patch('/employees/{employee}/deactivate', [AdminUserController::class, 'deactivate'])->name('employees.deactivate');
        Route::patch('/employees/{employee}/activate', [AdminUserController::class, 'activate'])->name('employees.activate');
        
        // Attendance Management
        Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AdminAttendanceController::class, 'store'])->name('attendance.store');
        Route::post('/attendance/bulk', [AdminAttendanceController::class, 'bulkStore'])->name('attendance.bulk_store');
        Route::post('/attendance/mark-all-present', [AdminAttendanceController::class, 'markAllPresent'])->name('attendance.mark_all_present');
        Route::delete('/attendance/{attendance}', [AdminAttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::get('/attendance/months', [AdminAttendanceController::class, 'months'])->name('attendance.months');
        Route::get('/attendance/details/{employee}/{month}/{year}', [AdminAttendanceController::class, 'details'])->name('attendance.details');

        // System Settings
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/weekly', [AdminSettingsController::class, 'saveWeekly'])->name('settings.weekly');
        Route::post('/settings/budget', [AdminSettingsController::class, 'saveBudget'])->name('settings.budget');
        Route::post('/settings/specific', [AdminSettingsController::class, 'addSpecific'])->name('settings.specific');
        Route::delete('/settings/specific/{holiday}', [AdminSettingsController::class, 'deleteSpecific'])->name('settings.specific.delete');
        Route::post('/settings/hours', [AdminSettingsController::class, 'saveHours'])->name('settings.hours');

        // Salaries & Adjustments
        Route::get('/salaries', [AdminSalaryController::class, 'index'])->name('salaries.index');
        Route::post('/salaries', [AdminSalaryController::class, 'store'])->name('salaries.store');
        Route::get('/salaries/{user}/details', [AdminSalaryController::class, 'details'])->name('salaries.details');
        Route::put('/salaries/adjustments/{id}', [AdminSalaryController::class, 'update'])->name('salaries.adjustments.update');
        Route::delete('/salaries/adjustments/{id}', [AdminSalaryController::class, 'destroy'])->name('salaries.adjustments.destroy');
        Route::post('/salaries/{user}/pay', [AdminSalaryController::class, 'pay'])->name('salaries.pay');
        Route::delete('/salaries/{user}/unpay', [AdminSalaryController::class, 'unpay'])->name('salaries.unpay');

        // Company Policies CRUD
        Route::resource('policies', AdminPolicyController::class)->except(['show']);

        // CRM & Projects CRUD
        Route::resource('clients', AdminClientController::class);
        Route::post('/clients/{client}/password', [AdminClientController::class, 'updatePassword'])->name('clients.password');

        // Client Wallet / Account Balance
        $wallet = \App\Http\Controllers\Admin\ClientWalletController::class;
        Route::post('/clients/{client}/wallet/deposit', [$wallet, 'deposit'])->name('clients.wallet.deposit');
        Route::post('/clients/{client}/wallet/refund', [$wallet, 'refund'])->name('clients.wallet.refund');
        Route::delete('/wallet-transactions/{transaction}', [$wallet, 'destroy'])->name('clients.wallet.destroy');
        Route::post('/projects/{project}/wallet-deduct', [$wallet, 'deductProject'])->name('projects.wallet.deduct');
        Route::post('/cycles/{cycle}/wallet-deduct', [$wallet, 'deductCycle'])->name('projects.cycles.wallet.deduct');
        Route::post('/payments/{payment}/wallet-deduct', [$wallet, 'deductPayment'])->name('projects.payments.wallet.deduct');
        
        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::resource('projects', AdminProjectController::class)->except(['show']);
        Route::patch('/projects/{project}/subscription', [AdminProjectController::class, 'toggleSubscription'])->name('projects.subscription.toggle');
        
        // Project Payments
        Route::post('/projects/{project}/payments', [AdminProjectPaymentController::class, 'store'])->name('projects.payments.store');
        Route::post('/projects/{project}/payments/generate', [AdminProjectPaymentController::class, 'generate'])->name('projects.payments.generate');
        Route::put('/payments/{payment}',[AdminProjectPaymentController::class, 'update'])->name('projects.payments.update');
        Route::delete('/payments/{payment}', [AdminProjectPaymentController::class, 'destroy'])->name('projects.payments.destroy');

        // External workers (subcontractors) and what is paid to them
        $vendors = \App\Http\Controllers\Admin\ProjectVendorController::class;
        Route::post('/projects/{project}/vendors', [$vendors, 'store'])->name('projects.vendors.store');
        Route::put('/vendors/{vendor}', [$vendors, 'update'])->name('projects.vendors.update');
        Route::delete('/vendors/{vendor}', [$vendors, 'destroy'])->name('projects.vendors.destroy');
        Route::post('/vendors/{vendor}/payments', [$vendors, 'storePayment'])->name('projects.vendors.payments.store');
        Route::put('/vendor-payments/{payment}', [$vendors, 'updatePayment'])->name('projects.vendors.payments.update');
        Route::delete('/vendor-payments/{payment}', [$vendors, 'destroyPayment'])->name('projects.vendors.payments.destroy');

        // Project Partners & their capital contributions
        $partners = \App\Http\Controllers\Admin\ProjectPartnerController::class;
        Route::post('/projects/{project}/partners', [$partners, 'store'])->name('projects.partners.store');
        Route::put('/partners/{partner}', [$partners, 'update'])->name('projects.partners.update');
        Route::delete('/partners/{partner}', [$partners, 'destroy'])->name('projects.partners.destroy');
        Route::post('/partners/{partner}/contributions', [$partners, 'storeContribution'])->name('projects.partners.contributions.store');
        Route::put('/contributions/{contribution}', [$partners, 'updateContribution'])->name('projects.partners.contributions.update');
        Route::delete('/contributions/{contribution}', [$partners, 'destroyContribution'])->name('projects.partners.contributions.destroy');

        // Partners (shared products, installments, sales, messages)
        $pp = \App\Http\Controllers\Admin\PartnerProjectController::class;
        Route::resource('partners', \App\Http\Controllers\Admin\PartnerController::class);
        Route::post('/partners/{partner}/projects', [$pp, 'store'])->name('partners.projects.store');
        Route::get('/partner-projects/{project}', [$pp, 'show'])->name('partner-projects.show');
        Route::get('/partner-projects/{project}/{section}', [$pp, 'show'])->whereIn('section', ['installments', 'sales', 'settings'])->name('partner-projects.section');
        Route::put('/partner-projects/{project}', [$pp, 'update'])->name('partner-projects.update');
        Route::delete('/partner-projects/{project}', [$pp, 'destroy'])->name('partner-projects.destroy');
        Route::post('/partner-projects/{project}/installments', [$pp, 'storeInstallment'])->name('partner-projects.installments.store');
        Route::delete('/partner-installments/{installment}', [$pp, 'destroyInstallment'])->name('partner-projects.installments.destroy');
        Route::post('/partner-projects/{project}/sales', [$pp, 'storeSale'])->name('partner-projects.sales.store');
        Route::put('/partner-sales/{sale}', [$pp, 'updateSale'])->name('partner-projects.sales.update');
        Route::delete('/partner-sales/{sale}', [$pp, 'destroySale'])->name('partner-projects.sales.destroy');
        Route::post('/partner-sales/{sale}/payments', [$pp, 'storeSalePayment'])->name('partner-projects.sales.payments.store');
        Route::delete('/partner-sale-payments/{payment}', [$pp, 'destroySalePayment'])->name('partner-projects.sales.payments.destroy');
        $pm = \App\Http\Controllers\Admin\ProjectMessageController::class;
        Route::get('/messages', [\App\Http\Controllers\Admin\AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/client-messages', [$pm, 'index'])->name('projects.messages.index');
        Route::get('/projects/{project}/messages', [$pm, 'show'])->name('projects.messages.show');
        Route::post('/projects/{project}/messages', [$pm, 'store'])->name('projects.messages.store');
        Route::get('/partner-messages', [\App\Http\Controllers\Admin\PartnerMessageController::class, 'index'])->name('partner-messages.index');
        Route::get('/partner-projects/{project}/messages', [\App\Http\Controllers\Admin\PartnerMessageController::class, 'show'])->name('partner-projects.messages.show');
        Route::post('/partner-projects/{project}/messages', [$pp, 'storeMessage'])->name('partner-projects.messages.store');

        // Project Cycles
        Route::post('/projects/cycles/generate', [\App\Http\Controllers\Admin\ProjectCycleController::class, 'generateAll'])->name('projects.cycles.generate_all');
        Route::post('/projects/{project}/cycles', [\App\Http\Controllers\Admin\ProjectCycleController::class, 'store'])->name('projects.cycles.store');
        Route::put('/cycles/{cycle}', [\App\Http\Controllers\Admin\ProjectCycleController::class, 'update'])->name('projects.cycles.update');
        Route::patch('/cycles/{cycle}/toggle-paid', [\App\Http\Controllers\Admin\ProjectCycleController::class, 'togglePaid'])->name('projects.cycles.toggle_paid');
        Route::delete('/cycles/{cycle}', [\App\Http\Controllers\Admin\ProjectCycleController::class, 'destroy'])->name('projects.cycles.destroy');

        // Reports & Analytics
        Route::get('/reports/services', [AdminReportController::class, 'services'])->name('reports.services');
        Route::get('/reports/employees', [AdminReportController::class, 'employees'])->name('reports.employees');

        // Expenses
        Route::resource('expenses', AdminExpenseController::class)->except(['show']);
    });

    // Employee Group
    Route::middleware('employee')->prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
        
        // View Own Attendance
        Route::get('/attendance', [EmployeeAttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/details/{month}/{year}', [EmployeeAttendanceController::class, 'details'])->name('attendance.details');
        
        // Manage Profile
        Route::get('/profile', [EmployeeProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [EmployeeProfileController::class, 'update'])->name('profile.update');

        // View Own Salary Details
        Route::get('/salary', [EmployeeSalaryController::class, 'index'])->name('salary.index');

        // View Company Policies
        Route::get('/policies', [EmployeePolicyController::class, 'index'])->name('policies.index');

        // View Assigned Projects
        Route::get('/projects', [EmployeeProjectController::class, 'index'])->name('projects.index');
        Route::patch('/projects/{project}/status', [EmployeeProjectController::class, 'updateStatus'])->name('projects.update_status');
    });
});

// Language switching route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');
