@php
    $fmt = fn($n) => number_format($n, 2);
    $stat = fn($label, $value, $color = 'var(--text-main)', $hint = null) => compact('label', 'value', 'color', 'hint');
    $cards = [
        $stat(__('Total Sales Income'), $fmt($project->total_sales), 'var(--color-primary-light)'),
        $stat(__('Total Sold Value'), $fmt($project->total_sold)),
        $stat(__('Owed By Customers'), $fmt($project->total_outstanding), $project->total_outstanding > 0 ? 'var(--orange)' : 'var(--green)'),
        $stat(__('Company Share') . ' (' . $project->company_percent . '%)', $fmt($project->company_share), 'var(--text-main)'),
        $stat(__('Partner Share') . ' (' . $project->partner_percent . '%)', $fmt($project->partner_share), 'var(--green)'),
        $stat(__('Company Charity') . ' (' . $project->company_charity_percent . '%)', $fmt($project->company_charity), 'var(--orange)'),
        $stat(__('Partner Charity') . ' (' . $project->partner_charity_percent . '%)', $fmt($project->partner_charity), 'var(--orange)'),
        $stat(__('Partner Net After Charity'), $fmt($project->partner_net), 'var(--green)'),
        $stat(__('Agreed Amount'), $fmt($project->agreed_amount)),
        $stat(__('Paid So Far'), $fmt($project->installments_paid), 'var(--green)'),
        $stat(__('Remaining'), $fmt($project->installments_remaining), $project->installments_remaining > 0 ? 'var(--red)' : 'var(--green)'),
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
    @foreach($cards as $c)
        <div class="card" style="padding: 18px;">
            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 6px;">{{ $c['label'] }}</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: {{ $c['color'] }};">{{ $c['value'] }}</div>
        </div>
    @endforeach
</div>

@if($project->sales_by_edition->isNotEmpty())
    <div class="card" style="margin-bottom: 24px;">
        <h4 style="margin: 0 0 12px;">{{ __('Sales By Edition') }}</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>{{ __('Edition') }}</th><th>{{ __('Copies Sold') }}</th><th>{{ __('Sold Value') }}</th><th>{{ __('Collected') }}</th></tr></thead>
                <tbody>
                    @foreach($project->sales_by_edition as $edition => $row)
                        <tr><td>{{ $edition }}</td><td>{{ $row['count'] }}</td><td>{{ number_format($row['sold'], 2) }}</td><td>{{ number_format($row['total'], 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
