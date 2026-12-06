@extends('layouts.app')

@section('title', __('Partner Dashboard'))
@section('page_header', __('Partner Dashboard'))

@section('sidebar_menu')
    @include('layouts.sidebar_partner')
@endsection

@section('content')
    @php
        $totalSales = $projects->sum('total_sales');
        $totalPartnerNet = $projects->sum('partner_net');
        $totalPaid = $projects->sum('installments_paid');
        $totalRemaining = $projects->sum('installments_remaining');
    @endphp

    {{-- Welcome Banner --}}
    <div style="margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 style="margin: 0; font-family: var(--font-title); font-weight: 700;">
                {{ __('Welcome Back,') }} <span style="color: var(--color-primary);">{{ $partner->name }}</span>!
            </h2>
            <p style="color: var(--text-secondary); margin: 5px 0 0; font-size: 0.92rem;">
                {{ __('Here is a summary of your shared projects, sales income, and payments.') }}
            </p>
        </div>
        <a href="{{ route('partner.profile.edit') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem;">
            <i class="ri-user-settings-line"></i> {{ __('My Profile') }}
        </a>
    </div>

    {{-- Portfolio KPI Row --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 26px;">
        <div class="card" style="padding: 20px; border-top: 3px solid var(--color-primary); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 4px;">{{ __('My Projects') }}</div>
                <div style="font-size: 1.6rem; font-weight: 700; font-family: var(--font-title);">{{ $projects->count() }}</div>
            </div>
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(0, 158, 253, 0.12); color: var(--color-primary); display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="ri-briefcase-4-line"></i>
            </div>
        </div>

        <div class="card" style="padding: 20px; border-top: 3px solid var(--green); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 4px;">{{ __('Partner Net After Charity') }}</div>
                <div style="font-size: 1.6rem; font-weight: 700; font-family: var(--font-title); color: var(--green);">{{ number_format($totalPartnerNet, 2) }}</div>
            </div>
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(80, 205, 137, 0.12); color: var(--green); display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="ri-hand-coin-line"></i>
            </div>
        </div>

        <div class="card" style="padding: 20px; border-top: 3px solid #8b5cf6; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 4px;">{{ __('Total Sales Income') }}</div>
                <div style="font-size: 1.6rem; font-weight: 700; font-family: var(--font-title); color: #8b5cf6;">{{ number_format($totalSales, 2) }}</div>
            </div>
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(139, 92, 246, 0.12); color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="ri-funds-line"></i>
            </div>
        </div>

        <div class="card" style="padding: 20px; border-top: 3px solid {{ $totalRemaining > 0 ? 'var(--orange)' : 'var(--green)' }}; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 4px;">{{ __('Remaining') }}</div>
                <div style="font-size: 1.6rem; font-weight: 700; font-family: var(--font-title); color: {{ $totalRemaining > 0 ? 'var(--orange)' : 'var(--green)' }};">{{ number_format($totalRemaining, 2) }}</div>
            </div>
            <div style="width: 44px; height: 44px; border-radius: 12px; background: {{ $totalRemaining > 0 ? 'rgba(255, 152, 0, 0.12)' : 'rgba(80, 205, 137, 0.12)' }}; color: {{ $totalRemaining > 0 ? 'var(--orange)' : 'var(--green)' }}; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
                <i class="ri-hourglass-line"></i>
            </div>
        </div>
    </div>

    {{-- Projects Grid --}}
    <h3 style="margin: 0 0 16px; font-family: var(--font-title); font-weight: 700;">{{ __('My Projects') }}</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 20px; align-items: stretch;">
        @forelse($projects as $project)
            @php
                $agreed = (float) $project->agreed_amount;
                $paid = (float) $project->installments_paid;
                $pct = $agreed > 0 ? min(100, round(($paid / $agreed) * 100)) : 0;
                $unread = $project->messages->where('sender', 'admin')->whereNull('read_at')->count();
            @endphp
            <div class="card" style="padding: 22px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 16px;">
                        <div>
                            <h4 style="margin: 0 0 4px; font-family: var(--font-title); color: var(--color-primary-light); font-size: 1.1rem;">
                                <i class="ri-briefcase-4-fill"></i> {{ $project->name }}
                            </h4>
                            @if($project->start_date)
                                <div style="font-size: 0.78rem; color: var(--text-secondary);">
                                    <i class="ri-calendar-line"></i> {{ $project->start_date->format('Y-m-d') }}
                                </div>
                            @endif
                        </div>
                        <span class="badge badge-present" style="font-weight: 700;">
                            {{ __('Your Share') }}: {{ $project->partner_percent }}%
                        </span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">
                        <div style="background: var(--bg-hover, rgba(255,255,255,0.03)); padding: 10px 12px; border-radius: 10px;">
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ __('Total Sales Income') }}</div>
                            <div style="font-weight: 700; font-size: 1rem; margin-top: 2px;">{{ number_format($project->total_sales, 2) }}</div>
                        </div>
                        <div style="background: rgba(80, 205, 137, 0.08); padding: 10px 12px; border-radius: 10px;">
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ __('Partner Net After Charity') }}</div>
                            <div style="font-weight: 700; font-size: 1rem; color: var(--green); margin-top: 2px;">{{ number_format($project->partner_net, 2) }}</div>
                        </div>
                        <div style="background: var(--bg-hover, rgba(255,255,255,0.03)); padding: 10px 12px; border-radius: 10px;">
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ __('Paid So Far') }}</div>
                            <div style="font-weight: 700; font-size: 1rem; margin-top: 2px;">{{ number_format($paid, 2) }}</div>
                        </div>
                        <div style="background: var(--bg-hover, rgba(255,255,255,0.03)); padding: 10px 12px; border-radius: 10px;">
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ __('Remaining') }}</div>
                            <div style="font-weight: 700; font-size: 1rem; color: {{ $project->installments_remaining > 0 ? 'var(--orange)' : 'var(--green)' }}; margin-top: 2px;">{{ number_format($project->installments_remaining, 2) }}</div>
                        </div>
                    </div>

                    @if($agreed > 0)
                        <div style="margin-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.78rem; color: var(--text-secondary); margin-bottom: 5px;">
                                <span>{{ __('Payment Progress') }}</span>
                                <strong>{{ $pct }}%</strong>
                            </div>
                            <div style="height: 6px; border-radius: 999px; background: var(--bg-hover, rgba(255,255,255,0.06)); overflow: hidden;">
                                <div style="height: 100%; width: {{ $pct }}%; border-radius: 999px; background: linear-gradient(90deg, var(--color-primary, #009efd), var(--green, #50cd89));"></div>
                            </div>
                        </div>
                    @endif
                </div>

                <div style="display: flex; gap: 8px; margin-top: 6px;">
                    <a href="{{ route('partner.projects.show', $project) }}" class="btn btn-primary" style="flex: 1; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                        <span>{{ __('View Details') }}</span>
                        <i class="ri-arrow-left-line"></i>
                    </a>
                    <a href="{{ route('partner.projects.messages.show', $project) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 0 14px;" title="{{ __('Messages') }}">
                        <i class="ri-chat-3-line"></i>
                        @if($unread > 0)
                            <span class="unread-dot">{{ $unread }}</span>
                        @endif
                    </a>
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 48px;">
                <i class="ri-briefcase-4-line" style="font-size: 3.5rem; color: var(--text-secondary); display: block; margin-bottom: 12px; opacity: 0.5;"></i>
                <h4 style="margin: 0 0 6px;">{{ __('No projects yet.') }}</h4>
                <p style="margin: 0; color: var(--text-secondary);">{{ __('Your shared projects will appear here once added.') }}</p>
            </div>
        @endforelse
    </div>
@endsection
