<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'cycle_id',
        'title',
        'amount',
        'due_date',
        'paid_at',
        'status',
        'from_wallet',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_at' => 'date',
        'amount' => 'decimal:2',
        'from_wallet' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function cycle()
    {
        return $this->belongsTo(ProjectCycle::class, 'cycle_id');
    }

    public function walletTransaction()
    {
        return $this->hasOne(ClientWalletTransaction::class, 'project_payment_id');
    }
}
