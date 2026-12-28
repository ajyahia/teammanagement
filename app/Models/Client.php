<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'username',
        'phone',
        'company',
        'notes',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(ClientWalletTransaction::class)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');
    }

    public function getWalletBalanceAttribute(): float
    {
        if ($this->relationLoaded('walletTransactions')) {
            $deposits = (float) $this->walletTransactions->where('type', 'deposit')->sum('amount');
            $outflows = (float) $this->walletTransactions->whereIn('type', ['deduction', 'refund'])->sum('amount');
            return round($deposits - $outflows, 2);
        }

        $totals = $this->walletTransactions()
            ->reorder()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END), 0) as deposits,
                COALESCE(SUM(CASE WHEN type IN ('deduction', 'refund') THEN amount ELSE 0 END), 0) as outflows
            ")
            ->first();

        return round((float) ($totals->deposits ?? 0) - (float) ($totals->outflows ?? 0), 2);
    }

    public function getTotalWalletDepositsAttribute(): float
    {
        if ($this->relationLoaded('walletTransactions')) {
            return round((float) $this->walletTransactions->where('type', 'deposit')->sum('amount'), 2);
        }

        return round((float) $this->walletTransactions()->reorder()->where('type', 'deposit')->sum('amount'), 2);
    }

    public function getTotalWalletDeductionsAttribute(): float
    {
        if ($this->relationLoaded('walletTransactions')) {
            return round((float) $this->walletTransactions->where('type', 'deduction')->sum('amount'), 2);
        }

        return round((float) $this->walletTransactions()->reorder()->where('type', 'deduction')->sum('amount'), 2);
    }
}
