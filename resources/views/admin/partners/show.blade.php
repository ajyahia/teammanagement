@extends('layouts.app')

@section('title', $partner->name)
@section('page_header', $partner->name)

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div>
                <h3 style="margin: 0;">{{ $partner->name }}</h3>
                <p style="color: var(--text-secondary); margin: 6px 0 0;">
                    {{ $partner->phone ?: '-' }} · {{ __('Username') }}: <strong>{{ $partner->username }}</strong> ·
                    <a href="/partner/login" target="_blank">{{ __('Partner Portal') }}</a>
                </p>
            </div>
            <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-secondary"><i class="ri-edit-2-line"></i> {{ __('Edit Partner') }}</a>
        </div>
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 12px;">{{ __('Projects') }}</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('Project') }}</th>
                        <th>{{ __('Company') }} / {{ __('Partner') }}</th>
                        <th>{{ __('Agreed Amount') }}</th>
                        <th>{{ __('Paid So Far') }}</th>
                        <th>{{ __('Total Sales Income') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partner->projects as $p)
                        <tr>
                            <td><strong>{{ $p->name }}</strong></td>
                            <td>{{ $p->company_percent }}% / {{ $p->partner_percent }}%</td>
                            <td>{{ number_format($p->agreed_amount, 2) }}</td>
                            <td>{{ number_format($p->installments_paid, 2) }}</td>
                            <td>{{ number_format($p->total_sales, 2) }}</td>
                            <td><a href="{{ route('admin.partner-projects.show', $p) }}" class="btn-icon btn-primary"><i class="ri-eye-fill"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align: center; color: var(--text-secondary);">{{ __('No projects yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h4 style="margin: 0 0 16px;">{{ __('Add Project') }}</h4>
        <form method="POST" action="{{ route('admin.partners.projects.store', $partner) }}">
            @csrf
            @include('admin.partners._project_fields', ['p' => null])
            <button type="submit" class="btn btn-primary" style="margin-top: 16px;"><i class="ri-save-line"></i> {{ __('Save') }}</button>
        </form>
    </div>
@endsection
