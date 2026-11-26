@extends('layouts.app')

@section('title', $project->name)
@section('page_header', $project->name)

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="margin: 0; color: var(--color-primary-light);"><i class="ri-briefcase-4-fill"></i> {{ $project->name }}</h3>
            <p style="margin: 6px 0 0; color: var(--text-secondary); font-size: 0.9rem;">
                {{ __('Your Share') }}: <strong style="color: var(--text-main);">{{ $project->partner_percent }}%</strong>
                · {{ __('Company') }}: <strong style="color: var(--text-main);">{{ $project->company_percent }}%</strong>
                @if($project->start_date) · {{ $project->start_date->format('Y-m-d') }} @endif
            </p>
        </div>
        @if(auth('partner')->user()->projects()->count() > 1)
            <a href="{{ route('partner.projects.index', ['all' => 1]) }}" class="btn btn-secondary"><i class="ri-arrow-go-back-line"></i> {{ __('My Projects') }}</a>
        @endif
    </div>

    @include('partners._tabs', ['scope' => 'partner', 'section' => $section])

    @if($section === 'overview') @include('partners._summary') @include('partners._charts') @endif

    @if($section === 'installments')
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 12px;">{{ __('Payments') }}</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>{{ __('Amount') }}</th><th>{{ __('Payment Date') }}</th><th>{{ __('Notes') }}</th></tr></thead>
                <tbody>
                    @forelse($project->installments as $i)
                        <tr>
                            <td>{{ number_format($i->amount, 2) }}</td>
                            <td>{{ $i->paid_at?->format('Y-m-d') }}</td>
                            <td>{{ $i->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align: center; color: var(--text-secondary);">{{ __('No payments yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($section === 'sales')
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 12px;">{{ __('Sales') }}</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Edition') }}</th><th>{{ __('Price') }}</th><th>{{ __('Paid') }}</th><th>{{ __('Remaining') }}</th></tr></thead>
                <tbody>
                    @forelse($project->sales as $s)
                        <tr>
                            <td>{{ $s->sold_at->format('Y-m-d') }}</td><td>{{ $s->edition }}</td>
                            <td>{{ number_format($s->amount, 2) }}</td>
                            <td style="color: var(--green);">{{ number_format($s->paid_total, 2) }}</td>
                            <td style="color: {{ $s->remaining > 0 ? 'var(--orange)' : 'var(--green)' }};">{{ number_format($s->remaining, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center; color: var(--text-secondary);">{{ __('No sales yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($section === 'contract')
    @if(!$project->contract_text)<div class="card"><p style="margin:0;color:var(--text-secondary);">{{ __('No contract text yet.') }}</p></div>@endif
    @if($project->contract_text)
        <div class="card" style="margin-bottom: 24px;">
            <h4 style="margin: 0 0 12px;"><i class="ri-file-text-line"></i> {{ __('Contract') }}</h4>
            <div style="white-space: pre-wrap; line-height: 1.9;">{{ $project->contract_text }}</div>
        </div>
    @endif

    @endif
@endsection
