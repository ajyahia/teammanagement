<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerInstallment extends Model
{
    protected $fillable = ['partner_project_id', 'amount', 'due_date', 'paid_at', 'status', 'notes'];

    protected $casts = ['due_date' => 'date', 'paid_at' => 'date', 'amount' => 'decimal:2'];

    public function project()
    {
        return $this->belongsTo(PartnerProject::class, 'partner_project_id');
    }
}
