<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerSale extends Model
{
    protected $fillable = ['partner_project_id', 'edition', 'customer_name', 'amount', 'sold_at', 'notes'];

    protected $casts = ['sold_at' => 'date', 'amount' => 'decimal:2'];

    public function project()
    {
        return $this->belongsTo(PartnerProject::class, 'partner_project_id');
    }

    public function payments()
    {
        return $this->hasMany(PartnerSalePayment::class)->orderBy('paid_at');
    }

    /** What the customer paid so far. */
    public function getPaidTotalAttribute(): float
    {
        return round((float) $this->payments->sum('amount'), 2);
    }

    public function getRemainingAttribute(): float
    {
        return max(0, round((float) $this->amount - $this->paid_total, 2));
    }
}
