{{-- $project (needs installments and sales.payments loaded) --}}
@php
    $chart = $project->chartData();
    $rtl = app()->getLocale() === 'ar';
    $paidPct = $project->agreed_amount > 0 ? min(100, round($project->installments_paid / $project->agreed_amount * 100, 1)) : 0;
    $recovered = $project->recovered_percent;
    $net = round($project->partner_net - $project->agreed_amount, 2); // measured against the full agreed amount
@endphp

<div class="card" style="margin-bottom: 24px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
        <div>
            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 8px;">
                <span style="color: var(--text-secondary);">{{ __('Paid So Far') }}</span>
                <strong dir="ltr">{{ number_format($project->installments_paid, 2) }} / {{ number_format($project->agreed_amount, 2) }}</strong>
            </div>
            <div style="height: 10px; border-radius: 5px; background: rgba(255,255,255,0.08); overflow: hidden;">
                <div style="height: 100%; width: {{ $paidPct }}%; background: var(--viz-paid, #338ced); border-radius: 5px;"></div>
            </div>
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 6px;">{{ $paidPct }}%</div>
        </div>
        <div>
            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 8px;">
                <span style="color: var(--text-secondary);">{{ __('Recovered from your share') }}</span>
                <strong>{{ number_format($project->partner_net, 2) }}</strong>
            </div>
            <div style="height: 10px; border-radius: 5px; background: rgba(255,255,255,0.08); overflow: hidden;">
                <div style="height: 100%; width: {{ min(100, $recovered) }}%; background: var(--viz-earned, #e76624); border-radius: 5px;"></div>
            </div>
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 6px;">
                {{ $recovered }}% ·
                @if($project->agreed_amount <= 0)
                    {{ __('No agreed amount set.') }}
                @elseif($net >= 0)
                    <span style="color: var(--green);">{{ __('In profit by') }} {{ number_format($net, 2) }}</span>
                @else
                    {{ __('Left to break even') }}: {{ number_format(abs($net), 2) }}
                @endif
            </div>
        </div>
    </div>
</div>

@if(count($chart['labels']))
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 4px;">{{ __('What you paid vs what you earned') }}</h4>
        <p style="margin: 0 0 14px; color: var(--text-secondary); font-size: 0.85rem;">{{ __('Cumulative, by the month the money was paid. Earned is your share after charity.') }}</p>
        <div style="position: relative; height: 300px;"><canvas id="chartCum" role="img" aria-label="{{ __('What you paid vs what you earned') }}"></canvas></div>
    </div>

    @if(count($chart['editions']))
        <div class="card" style="margin-bottom: 24px;">
            <h4 style="margin: 0 0 4px;">{{ __('Monthly sales collected, by edition') }}</h4>
            <p style="margin: 0 0 14px; color: var(--text-secondary); font-size: 0.85rem;">{{ __('Total money collected from customers each month, before splitting between us.') }}</p>
            <div style="position: relative; height: 300px;"><canvas id="chartEditions" role="img" aria-label="{{ __('Monthly sales collected, by edition') }}"></canvas></div>
        </div>
    @endif

    <details class="card" style="margin-bottom: 24px;">
        <summary style="cursor: pointer; color: var(--color-primary-light);">{{ __('Show the numbers') }}</summary>
        <div class="table-responsive" style="margin-top: 12px;">
            <table class="data-table">
                <thead><tr><th>{{ __('Month') }}</th><th>{{ __('Paid') }}</th><th>{{ __('Earned') }}</th><th>{{ __('Paid') }} ({{ __('cumulative') }})</th><th>{{ __('Earned') }} ({{ __('cumulative') }})</th></tr></thead>
                <tbody>
                    @foreach($chart['labels'] as $i => $ym)
                        <tr>
                            <td>{{ $ym }}</td>
                            <td>{{ number_format($chart['paid'][$i], 2) }}</td>
                            <td>{{ number_format($chart['earned'][$i], 2) }}</td>
                            <td>{{ number_format($chart['paidCum'][$i], 2) }}</td>
                            <td>{{ number_format($chart['earnedCum'][$i], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const data = @json($chart);
            const rtl = @json($rtl);
            const agreed = @json((float) $project->agreed_amount);
            const css = getComputedStyle(document.documentElement);
            const ink = (css.getPropertyValue('--text-secondary') || '#94a3b8').trim();
            const text = (css.getPropertyValue('--text-main') || '#fff').trim();
            const surface = (css.getPropertyValue('--bg-card') || '#131926').trim();
            // Categorical slots in fixed order (validated on the dark surface): blue, orange, aqua; gray for "Other"
            const colors = ['#338ced', '#e76624', '#00a888'];
            const other = '#7c8798';
            const fmt = v => Number(v).toLocaleString(undefined, { maximumFractionDigits: 2 });

            Chart.defaults.font.family = "'Cairo', 'Tajawal', sans-serif";
            Chart.defaults.color = ink;

            const base = {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { left: 4, right: 16, top: 4 } },
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: { grid: { display: false }, border: { color: 'rgba(255,255,255,0.12)' }, offset: true }, // time always runs left to right, even in RTL
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.06)' }, border: { display: false },
                         position: 'left', ticks: { callback: v => fmt(v) } },
                },
                plugins: {
                    legend: { rtl: rtl, labels: { usePointStyle: true, boxWidth: 8, color: text } },
                    tooltip: { rtl: rtl, textDirection: rtl ? 'rtl' : 'ltr', backgroundColor: '#1e2638', borderColor: 'rgba(255,255,255,0.12)',
                               borderWidth: 1, titleColor: text, bodyColor: text, callbacks: { label: c => ' ' + c.dataset.label + ': ' + fmt(c.parsed.y) } },
                },
            };

            const lineSet = (label, values, color) => ({
                label, data: values, borderColor: color, backgroundColor: color, borderWidth: 2,
                pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: color, pointHoverBorderColor: surface, pointHoverBorderWidth: 2,
                tension: 0.25, fill: false,
            });

            new Chart(document.getElementById('chartCum'), {
                type: 'line',
                data: { labels: data.labels, datasets: [
                    lineSet(@json(__('Paid')), data.paidCum, colors[0]),
                    lineSet(@json(__('Earned')), data.earnedCum, colors[1]),
                    // The full amount the partner committed to: where "earned" has to get to for break-even
                    { ...lineSet(@json(__('Agreed amount')), data.labels.map(() => agreed), other), borderDash: [6, 6], borderWidth: 1.5, pointHoverRadius: 0, tension: 0 },
                ] },
                options: base,
            });

            const ed = document.getElementById('chartEditions');
            if (ed) {
                const names = Object.keys(data.editions);
                const otherLabel = @json(__('Other'));
                new Chart(ed, {
                    type: 'bar',
                    data: { labels: data.labels, datasets: names.map((n, i) => ({
                        label: n, data: data.editions[n],
                        backgroundColor: n === otherLabel ? other : colors[i % colors.length],
                        borderColor: surface, borderWidth: 2, borderRadius: 4, borderSkipped: false, maxBarThickness: 36,
                    })) },
                    options: { ...base, scales: { ...base.scales, x: { ...base.scales.x, stacked: true }, y: { ...base.scales.y, stacked: true } } },
                });
            }
        })();
    </script>
@else
    <div class="card" style="margin-bottom: 24px;">
        <p style="margin: 0; color: var(--text-secondary);">{{ __('Charts will appear once the first payment or sale is recorded.') }}</p>
    </div>
@endif
