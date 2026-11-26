<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerSalePayment extends Model
{
    protected $fillable = ['partner_sale_id', 'amount', 'paid_at', 'notes'];

    protected $casts = ['paid_at' => 'date', 'amount' => 'decimal:2'];

    public function sale()
    {
        return $this->belongsTo(PartnerSale::class, 'partner_sale_id');
    }
}
