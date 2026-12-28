@extends('layouts.app')

@section('title', $partner->name)
@section('page_header', $partner->name)

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    @php
        $totalSales = $partner->projects->sum('total_sales');
        $totalPartnerNet = $partner->projects->sum('partner_net');
        $totalPaid = $partner->projects->sum('installments_paid');
        $totalRemaining = $partner->projects->sum('installments_remaining');
    @endphp

    <!-- Partner Profile Header -->
    <div class="card" style="margin-bottom: 20px; padding: 22px 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div class="user-avatar" style="width: 56px; height: 56px; font-size: 1.45rem; flex-shrink: 0;">
                    {{ mb_strtoupper(mb_substr($partner->name, 0, 1)) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ $partner->name }}</h3>
                        <code style="background: rgba(0, 158, 253, 0.08); color: var(--color-primary-light); padding: 2px 8px; border-radius: 6px; font-size: 0.82rem;">
                            {{ '@' . $partner->username }}
                        </code>
                        <span class="badge badge-present" style="font-size: 0.74rem;">
                            <i class="ri-shield-check-line"></i> {{ __('Active Account') }}
                        </span>
                    </div>
                    <p style="color: var(--text-secondary); margin: 6px 0 0; font-size: 0.88rem;">
                        <i class="ri-phone-line"></i> {{ $partner->phone ?: '-' }}
                        &bull;
                        <a href="{{ url('/partner/login') }}" target="_blank" style="color: var(--color-primary-light); text-decoration: none;">
                            <i class="ri-external-link-line"></i> {{ __('Partner Portal') }}
                        </a>
                    </p>
                </div>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.86rem;">
                    <i class="ri-edit-2-line"></i> {{ __('Edit Partner') }}
                </a>
                <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.86rem;">
                    <i class="ri-arrow-right-line"></i> {{ __('Back') }}
                </a>
            </div>
        </div>
        @if($partner->notes)
            <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border-color); color: var(--text-secondary); font-size: 0.88rem;">
                {{ $partner->notes }}
            </div>
        @endif
    </div>

    <!-- Partner KPI Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="card" style="padding: 18px 20px; border-top: 3px solid var(--color-primary);">
            <div style="color: var(--text-secondary); font-size: 0.84rem; margin-bottom: 4px;">{{ __('Total Sales Income') }}</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: var(--color-primary-light); font-family: var(--font-title);">{{ number_format($totalSales, 2) }}</div>
        </div>
        <div class="card" style="padding: 18px 20px; border-top: 3px solid var(--green);">
            <div style="color: var(--text-secondary); font-size: 0.84rem; margin-bottom: 4px;">{{ __('Partner Net After Charity') }}</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: var(--green); font-family: var(--font-title);">{{ number_format($totalPartnerNet, 2) }}</div>
        </div>
        <div class="card" style="padding: 18px 20px; border-top: 3px solid #8b5cf6;">
            <div style="color: var(--text-secondary); font-size: 0.84rem; margin-bottom: 4px;">{{ __('Paid So Far') }}</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: #8b5cf6; font-family: var(--font-title);">{{ number_format($totalPaid, 2) }}</div>
        </div>
        <div class="card" style="padding: 18px 20px; border-top: 3px solid {{ $totalRemaining > 0 ? 'var(--orange)' : 'var(--green)' }};">
            <div style="color: var(--text-secondary); font-size: 0.84rem; margin-bottom: 4px;">{{ __('Remaining') }}</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: {{ $totalRemaining > 0 ? 'var(--orange)' : 'var(--green)' }}; font-family: var(--font-title);">{{ number_format($totalRemaining, 2) }}</div>
        </div>
    </div>

    <!-- Partner Projects -->
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 14px; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
            <i class="ri-briefcase-4-line" style="color: var(--color-primary);"></i> {{ __('Projects') }} ({{ $partner->projects->count() }})
        </h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('Project') }}</th>
                        <th style="text-align: center;">{{ __('Company') }} / {{ __('Partner') }}</th>
                        <th>{{ __('Agreed Amount') }}</th>
                        <th>{{ __('Paid So Far') }}</th>
                        <th>{{ __('Remaining') }}</th>
                        <th>{{ __('Total Sales Income') }}</th>
                        <th style="text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partner->projects as $p)
                        <tr>
                            <td><strong>{{ $p->name }}</strong></td>
                            <td style="text-align: center;">
                                <span class="badge badge-secondary">{{ $p->company_percent }}% / {{ $p->partner_percent }}%</span>
                            </td>
                            <td>{{ number_format($p->agreed_amount, 2) }}</td>
                            <td style="color: var(--green); font-weight: 600;">{{ number_format($p->installments_paid, 2) }}</td>
                            <td style="color: {{ $p->installments_remaining > 0 ? 'var(--orange)' : 'var(--green)' }}; font-weight: 600;">{{ number_format($p->installments_remaining, 2) }}</td>
                            <td style="color: var(--color-primary-light); font-weight: 600;">{{ number_format($p->total_sales, 2) }}</td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('admin.partner-messages.index', ['project' => $p->id]) }}" class="btn btn-icon btn-secondary" title="{{ __('Messages') }}" style="text-decoration: none;">
                                        <i class="ri-chat-3-line"></i>
                                    </a>
                                    <a href="{{ route('admin.partner-projects.show', $p) }}" class="btn btn-icon btn-primary" title="{{ __('View Project') }}" style="text-decoration: none;">
                                        <i class="ri-eye-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                                {{ __('No projects yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Project Card -->
    <div class="card">
        <h4 style="margin: 0 0 16px; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
            <i class="ri-add-circle-line" style="color: var(--color-primary);"></i> {{ __('Add Project') }}
        </h4>
        <form method="POST" action="{{ route('admin.partners.projects.store', $partner) }}">
            @csrf
            @include('admin.partners._project_fields', ['p' => null])
            <button type="submit" class="btn btn-primary" style="margin-top: 16px;"><i class="ri-save-line"></i> {{ __('Save') }}</button>
        </form>
    </div>
@endsection
