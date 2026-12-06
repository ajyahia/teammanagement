@extends('layouts.app')

@section('title', $project->name)
@section('page_header', $project->name)

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    @php
        $unread = $project->messages->where('sender', 'admin')->whereNull('read_at')->count();
    @endphp

    {{-- Project Hero Header --}}
    <div class="card" style="padding: 20px 24px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px; min-width: 0;">
            <div style="width: 48px; height: 48px; border-radius: 14px; background: rgba(0, 158, 253, 0.14); color: var(--color-primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                <i class="ri-briefcase-4-fill"></i>
            </div>
            <div style="min-width: 0;">
                <h3 style="margin: 0 0 6px; font-family: var(--font-title); font-weight: 700; color: var(--text-primary);">
                    {{ $project->name }}
                </h3>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; font-size: 0.82rem;">
                    <span class="badge badge-present">{{ __('Your Share') }}: {{ $project->partner_percent }}%</span>
                    <span class="badge badge-secondary">{{ __('Company') }}: {{ $project->company_percent }}%</span>
                    @if($project->start_date)
                        <span style="color: var(--text-secondary);"><i class="ri-calendar-line"></i> {{ $project->start_date->format('Y-m-d') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('partner.projects.messages.show', $project) }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem;">
                <i class="ri-chat-3-line"></i>
                <span>{{ __('Messages') }}</span>
                @if($unread > 0)
                    <span class="unread-dot">{{ $unread }}</span>
                @endif
            </a>
            @if(auth('partner')->user()->projects()->count() > 1)
                <a href="{{ route('partner.projects.index', ['all' => 1]) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem;">
                    <i class="ri-arrow-go-back-line"></i> {{ __('My Projects') }}
                </a>
            @endif
        </div>
    </div>

    @include('partners._tabs', ['scope' => 'partner', 'section' => $section])

    @if($section === 'overview')
        @include('partners._summary')
        @include('partners._charts')
    @endif

    @if($section === 'installments')
        @php
            $agreed = (float) $project->agreed_amount;
            $paid = (float) $project->installments_paid;
            $remaining = (float) $project->installments_remaining;
            $pct = $agreed > 0 ? min(100, round(($paid / $agreed) * 100)) : 0;
        @endphp
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="card" style="padding: 18px; border-top: 3px solid var(--color-primary);">
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ __('Agreed Amount') }}</div>
                <div style="font-size: 1.45rem; font-weight: 700; margin-top: 4px;">{{ number_format($agreed, 2) }}</div>
            </div>
            <div class="card" style="padding: 18px; border-top: 3px solid var(--green);">
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ __('Paid So Far') }}</div>
                <div style="font-size: 1.45rem; font-weight: 700; color: var(--green); margin-top: 4px;">{{ number_format($paid, 2) }}</div>
            </div>
            <div class="card" style="padding: 18px; border-top: 3px solid {{ $remaining > 0 ? 'var(--red)' : 'var(--green)' }};">
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ __('Remaining') }}</div>
                <div style="font-size: 1.45rem; font-weight: 700; color: {{ $remaining > 0 ? 'var(--red)' : 'var(--green)' }}; margin-top: 4px;">{{ number_format($remaining, 2) }}</div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                <h4 style="margin: 0; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
                    <i class="ri-calendar-check-line" style="color: var(--color-primary);"></i> {{ __('Payments') }}
                </h4>
                @if($agreed > 0)
                    <span class="badge badge-present">{{ __('Payment Progress') }}: {{ $pct }}%</span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Payment Date') }}</th>
                            <th>{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($project->installments as $i)
                            <tr>
                                <td style="font-weight: 700; color: var(--green);">{{ number_format($i->amount, 2) }}</td>
                                <td style="color: var(--text-secondary);">{{ $i->paid_at?->format('Y-m-d') }}</td>
                                <td>{{ $i->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                                    {{ __('No payments yet.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($section === 'sales')
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="card" style="padding: 18px; border-top: 3px solid var(--color-primary);">
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ __('Total Sold Value') }}</div>
                <div style="font-size: 1.45rem; font-weight: 700; margin-top: 4px;">{{ number_format($project->total_sold, 2) }}</div>
            </div>
            <div class="card" style="padding: 18px; border-top: 3px solid var(--green);">
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ __('Total Sales Income') }}</div>
                <div style="font-size: 1.45rem; font-weight: 700; color: var(--green); margin-top: 4px;">{{ number_format($project->total_sales, 2) }}</div>
            </div>
            <div class="card" style="padding: 18px; border-top: 3px solid {{ $project->total_outstanding > 0 ? 'var(--orange)' : 'var(--green)' }};">
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ __('Owed By Customers') }}</div>
                <div style="font-size: 1.45rem; font-weight: 700; color: {{ $project->total_outstanding > 0 ? 'var(--orange)' : 'var(--green)' }}; margin-top: 4px;">{{ number_format($project->total_outstanding, 2) }}</div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <h4 style="margin: 0 0 14px; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
                <i class="ri-shopping-cart-line" style="color: var(--color-primary);"></i> {{ __('Sales') }}
            </h4>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Edition') }}</th>
                            <th>{{ __('Price') }}</th>
                            <th>{{ __('Paid') }}</th>
                            <th>{{ __('Remaining') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($project->sales as $s)
                            <tr>
                                <td style="color: var(--text-secondary);">{{ $s->sold_at->format('Y-m-d') }}</td>
                                <td><strong>{{ $s->edition }}</strong></td>
                                <td>{{ number_format($s->amount, 2) }}</td>
                                <td style="color: var(--green); font-weight: 600;">{{ number_format($s->paid_total, 2) }}</td>
                                <td style="color: {{ $s->remaining > 0 ? 'var(--orange)' : 'var(--green)' }}; font-weight: 600;">{{ number_format($s->remaining, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                                    {{ __('No sales yet.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($section === 'contract')
        @if(!$project->contract_text)
            <div class="card" style="text-align: center; padding: 40px;">
                <i class="ri-file-text-line" style="font-size: 3rem; color: var(--text-secondary); opacity: 0.5; display: block; margin-bottom: 10px;"></i>
                <p style="margin: 0; color: var(--text-secondary);">{{ __('No contract text yet.') }}</p>
            </div>
        @else
            <div class="card" style="margin-bottom: 24px; padding: 26px;">
                <div style="display: flex; align-items: center; gap: 10px; padding-bottom: 14px; margin-bottom: 18px; border-bottom: 1px solid var(--border-color);">
                    <i class="ri-file-text-line" style="color: var(--color-primary); font-size: 1.35rem;"></i>
                    <h4 style="margin: 0; font-family: var(--font-title);">{{ __('Contract') }}</h4>
                </div>
                <div style="white-space: pre-wrap; line-height: 2; font-size: 0.96rem;">{{ $project->contract_text }}</div>
            </div>
        @endif
    @endif
@endsection
