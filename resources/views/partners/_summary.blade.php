@php
    $fmt = fn($n) => number_format($n, 2);
    $agreed = (float) $project->agreed_amount;
    $paid = (float) $project->installments_paid;
    $payPct = $agreed > 0 ? min(100, round(($paid / $agreed) * 100)) : 0;
@endphp

<style>
    .partner-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    .partner-kpi-card {
        background: var(--bg-card, #1e1e2d);
        border: 1px solid var(--border-color, #2b2b40);
        border-radius: var(--radius-md, 12px);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .partner-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .partner-kpi-label {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }
    .partner-kpi-value {
        font-size: 1.4rem;
        font-weight: 700;
        font-family: var(--font-title);
    }
    .partner-section-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }
    .partner-breakdown-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-color, #2b2b40);
        font-size: 0.9rem;
    }
    .partner-breakdown-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .partner-progress-track {
        height: 8px;
        border-radius: 999px;
        background: var(--bg-hover, rgba(255,255,255,0.06));
        overflow: hidden;
        margin-top: 10px;
    }
    .partner-progress-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--color-primary, #009efd), var(--green, #50cd89));
        transition: width 0.3s ease;
    }
</style>

{{-- Hero KPI Row --}}
<div class="partner-kpi-grid">
    <div class="partner-kpi-card" style="border-top: 3px solid var(--green);">
        <div>
            <div class="partner-kpi-label">{{ __('Partner Net After Charity') }}</div>
            <div class="partner-kpi-value" style="color: var(--green);">{{ $fmt($project->partner_net) }}</div>
        </div>
        <div class="partner-kpi-icon" style="background: rgba(80, 205, 137, 0.12); color: var(--green);">
            <i class="ri-hand-coin-line"></i>
        </div>
    </div>

    <div class="partner-kpi-card" style="border-top: 3px solid var(--color-primary);">
        <div>
            <div class="partner-kpi-label">{{ __('Total Sales Income') }}</div>
            <div class="partner-kpi-value" style="color: var(--color-primary-light);">{{ $fmt($project->total_sales) }}</div>
        </div>
        <div class="partner-kpi-icon" style="background: rgba(0, 158, 253, 0.12); color: var(--color-primary);">
            <i class="ri-funds-line"></i>
        </div>
    </div>

    <div class="partner-kpi-card" style="border-top: 3px solid #8b5cf6;">
        <div>
            <div class="partner-kpi-label">{{ __('Paid So Far') }}</div>
            <div class="partner-kpi-value" style="color: #8b5cf6;">{{ $fmt($paid) }}</div>
        </div>
        <div class="partner-kpi-icon" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
            <i class="ri-checkbox-circle-line"></i>
        </div>
    </div>

    <div class="partner-kpi-card" style="border-top: 3px solid {{ $project->installments_remaining > 0 ? 'var(--red)' : 'var(--green)' }};">
        <div>
            <div class="partner-kpi-label">{{ __('Remaining') }}</div>
            <div class="partner-kpi-value" style="color: {{ $project->installments_remaining > 0 ? 'var(--red)' : 'var(--green)' }};">{{ $fmt($project->installments_remaining) }}</div>
        </div>
        <div class="partner-kpi-icon" style="background: {{ $project->installments_remaining > 0 ? 'rgba(241, 65, 108, 0.12)' : 'rgba(80, 205, 137, 0.12)' }}; color: {{ $project->installments_remaining > 0 ? 'var(--red)' : 'var(--green)' }};">
            <i class="ri-hourglass-line"></i>
        </div>
    </div>
</div>

{{-- Detailed Breakdown: 2 Clean Cards --}}
<div class="partner-section-grid">
    {{-- Sales & Profit Split --}}
    <div class="card" style="padding: 20px; margin-bottom: 0;">
        <h4 style="margin: 0 0 12px; font-family: var(--font-title); display: flex; align-items: center; gap: 8px; font-size: 1rem;">
            <i class="ri-pie-chart-2-line" style="color: var(--color-primary);"></i>
            {{ __('Sales & Profit Breakdown') }}
        </h4>
        <div class="partner-breakdown-row">
            <span style="color: var(--text-secondary);">{{ __('Total Sold Value') }}</span>
            <strong>{{ $fmt($project->total_sold) }}</strong>
        </div>
        <div class="partner-breakdown-row">
            <span style="color: var(--text-secondary);">{{ __('Owed By Customers') }}</span>
            <strong style="color: {{ $project->total_outstanding > 0 ? 'var(--orange)' : 'var(--green)' }};">{{ $fmt($project->total_outstanding) }}</strong>
        </div>
        <div class="partner-breakdown-row">
            <span style="color: var(--text-secondary);">{{ __('Partner Share') }} ({{ $project->partner_percent }}%)</span>
            <strong style="color: var(--green);">{{ $fmt($project->partner_share) }}</strong>
        </div>
        <div class="partner-breakdown-row">
            <span style="color: var(--text-secondary);">{{ __('Company Share') }} ({{ $project->company_percent }}%)</span>
            <strong>{{ $fmt($project->company_share) }}</strong>
        </div>
        <div class="partner-breakdown-row">
            <span style="color: var(--text-secondary);">{{ __('Partner Charity') }} ({{ $project->partner_charity_percent }}%)</span>
            <strong style="color: var(--orange);">{{ $fmt($project->partner_charity) }}</strong>
        </div>
        <div class="partner-breakdown-row">
            <span style="color: var(--text-secondary);">{{ __('Company Charity') }} ({{ $project->company_charity_percent }}%)</span>
            <strong style="color: var(--orange);">{{ $fmt($project->company_charity) }}</strong>
        </div>
    </div>

    {{-- Agreement & Payment Progress --}}
    <div class="card" style="padding: 20px; margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <h4 style="margin: 0 0 12px; font-family: var(--font-title); display: flex; align-items: center; gap: 8px; font-size: 1rem;">
                <i class="ri-wallet-3-line" style="color: #8b5cf6;"></i>
                {{ __('Agreement & Payments') }}
            </h4>
            <div class="partner-breakdown-row">
                <span style="color: var(--text-secondary);">{{ __('Agreed Amount') }}</span>
                <strong>{{ $fmt($agreed) }}</strong>
            </div>
            <div class="partner-breakdown-row">
                <span style="color: var(--text-secondary);">{{ __('Paid So Far') }}</span>
                <strong style="color: var(--green);">{{ $fmt($paid) }}</strong>
            </div>
            <div class="partner-breakdown-row">
                <span style="color: var(--text-secondary);">{{ __('Remaining') }}</span>
                <strong style="color: {{ $project->installments_remaining > 0 ? 'var(--red)' : 'var(--green)' }};">{{ $fmt($project->installments_remaining) }}</strong>
            </div>
        </div>

        @if($agreed > 0)
            <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid var(--border-color, #2b2b40);">
                <div style="display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--text-secondary);">
                    <span>{{ __('Payment Progress') }}</span>
                    <strong style="color: var(--text-primary);">{{ $payPct }}%</strong>
                </div>
                <div class="partner-progress-track">
                    <div class="partner-progress-fill" style="width: {{ $payPct }}%;"></div>
                </div>
            </div>
        @endif
    </div>
</div>

@if($project->sales_by_edition->isNotEmpty())
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 14px; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
            <i class="ri-bar-chart-grouped-line" style="color: var(--color-primary);"></i>
            {{ __('Sales By Edition') }}
        </h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('Edition') }}</th>
                        <th>{{ __('Copies Sold') }}</th>
                        <th>{{ __('Sold Value') }}</th>
                        <th>{{ __('Collected') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->sales_by_edition as $edition => $row)
                        <tr>
                            <td><strong>{{ $edition }}</strong></td>
                            <td><span class="badge badge-secondary">{{ $row['count'] }}</span></td>
                            <td>{{ number_format($row['sold'], 2) }}</td>
                            <td style="color: var(--green); font-weight: 600;">{{ number_format($row['total'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
