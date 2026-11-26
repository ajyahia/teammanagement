<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerProject extends Model
{
    /** Suggested editions; any other name can be typed too. */
    public const EDITIONS = ['نظام', 'نظام بلس', 'موبايل اب'];

    protected $fillable = [
        'partner_id', 'name', 'company_percent', 'partner_percent', 'agreed_amount',
        'company_charity_percent', 'partner_charity_percent', 'contract_text', 'start_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'company_percent' => 'float',
        'partner_percent' => 'float',
        'agreed_amount' => 'float',
        'company_charity_percent' => 'float',
        'partner_charity_percent' => 'float',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function installments()
    {
        return $this->hasMany(PartnerInstallment::class)->orderBy('paid_at');
    }

    public function sales()
    {
        return $this->hasMany(PartnerSale::class)->orderByDesc('sold_at')->orderByDesc('id');
    }

    public function messages()
    {
        return $this->hasMany(PartnerMessage::class)->orderBy('created_at');
    }

    /** Everything the partner paid us so far for his share. */
    public function getInstallmentsPaidAttribute(): float
    {
        return (float) $this->installments->where('status', 'paid')->sum('amount');
    }

    public function getInstallmentsRemainingAttribute(): float
    {
        return max(0, round($this->agreed_amount - $this->installments_paid, 2));
    }

    /** Money actually collected from customers; shares and charity are counted on this. */
    public function getTotalSalesAttribute(): float
    {
        return round((float) $this->sales->sum(fn($s) => $s->paid_total), 2);
    }

    /** Full price of all copies sold, paid or not. */
    public function getTotalSoldAttribute(): float
    {
        return round((float) $this->sales->sum('amount'), 2);
    }

    /** What customers still owe on the copies sold. */
    public function getTotalOutstandingAttribute(): float
    {
        return round($this->total_sold - $this->total_sales, 2);
    }

    public function getSalesByEditionAttribute()
    {
        return $this->sales->groupBy('edition')->map(fn($g) => [
            'count' => $g->count(),
            'sold' => round((float) $g->sum('amount'), 2),
            'total' => round((float) $g->sum(fn($s) => $s->paid_total), 2),
        ]);
    }

    /**
     * Month-by-month figures for the charts. Needs installments and sales.payments loaded.
     * Everything is counted by the month the money was actually paid.
     *
     * @return array{labels: string[], paid: float[], earned: float[], paidCum: float[], earnedCum: float[], editions: array<string, float[]>}
     */
    public function chartData(): array
    {
        $paid = [];      // 'Y-m' => installments paid
        $byEdition = []; // edition => 'Y-m' => collected
        foreach ($this->installments->where('status', 'paid') as $i) {
            $ym = $i->paid_at->format('Y-m');
            $paid[$ym] = ($paid[$ym] ?? 0) + (float) $i->amount;
        }
        foreach ($this->sales as $sale) {
            foreach ($sale->payments as $pay) {
                $ym = $pay->paid_at->format('Y-m');
                $byEdition[$sale->edition][$ym] = ($byEdition[$sale->edition][$ym] ?? 0) + (float) $pay->amount;
            }
        }

        $keys = array_merge(array_keys($paid), ...array_map('array_keys', array_values($byEdition)));
        if (!$keys) {
            return ['labels' => [], 'paid' => [], 'earned' => [], 'paidCum' => [], 'earnedCum' => [], 'editions' => []];
        }
        sort($keys);
        $months = [];
        // Always show at least the last 6 months so a young project doesn't draw a single lonely bar
        $first = min(\Carbon\Carbon::parse($keys[0] . '-01'), now()->startOfMonth()->subMonths(5));
        for ($d = $first->copy(), $end = now()->startOfMonth(), $n = 0; ($d->lte($end) || $d->format('Y-m') <= end($keys)) && $n < 240; $d->addMonth(), $n++) {
            $months[] = $d->format('Y-m');
        }

        // Editions: the three best sellers keep their own series, the rest fold into "Other"
        $totals = array_map('array_sum', $byEdition);
        arsort($totals);
        $top = array_slice(array_keys($totals), 0, 3);
        $editions = [];
        foreach ($byEdition as $name => $perMonth) {
            $label = in_array($name, $top) ? $name : __('Other');
            foreach ($months as $ym) {
                $editions[$label][$ym] = ($editions[$label][$ym] ?? 0) + ($perMonth[$ym] ?? 0);
            }
        }
        uksort($editions, fn($a, $b) => ($a === __('Other')) <=> ($b === __('Other')) ?: ($totals[$b] ?? 0) <=> ($totals[$a] ?? 0));

        $factor = $this->partner_percent / 100 * (1 - $this->partner_charity_percent / 100);
        $out = ['labels' => $months, 'paid' => [], 'earned' => [], 'paidCum' => [], 'earnedCum' => [], 'editions' => []];
        $pc = $ec = 0.0;
        foreach ($months as $ym) {
            $collected = array_sum(array_map(fn($e) => $e[$ym] ?? 0, $byEdition));
            $p = round($paid[$ym] ?? 0, 2);
            $e = round($collected * $factor, 2);
            $out['paid'][] = $p;
            $out['earned'][] = $e;
            $out['paidCum'][] = round($pc += $p, 2);
            $out['earnedCum'][] = round($ec += $e, 2);
        }
        foreach ($editions as $label => $perMonth) {
            $out['editions'][$label] = array_map(fn($ym) => round($perMonth[$ym], 2), $months);
        }

        return $out;
    }

    /** How much of the full agreed amount has already come back as the partner's net share. */
    public function getRecoveredPercentAttribute(): float
    {
        return $this->agreed_amount > 0 ? round($this->partner_net / $this->agreed_amount * 100, 1) : 0.0;
    }

    public function getCompanyShareAttribute(): float
    {
        return round($this->total_sales * $this->company_percent / 100, 2);
    }

    public function getPartnerShareAttribute(): float
    {
        return round($this->total_sales * $this->partner_percent / 100, 2);
    }

    public function getCompanyCharityAttribute(): float
    {
        return round($this->company_share * $this->company_charity_percent / 100, 2);
    }

    public function getPartnerCharityAttribute(): float
    {
        return round($this->partner_share * $this->partner_charity_percent / 100, 2);
    }

    public function getCompanyNetAttribute(): float
    {
        return round($this->company_share - $this->company_charity, 2);
    }

    public function getPartnerNetAttribute(): float
    {
        return round($this->partner_share - $this->partner_charity, 2);
    }
}
