<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientWalletTransaction;
use App\Models\Project;
use App\Models\ProjectCycle;
use App\Models\ProjectPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ClientWalletService
{
    /**
     * Record a deposit into a client's wallet.
     */
    public function deposit(
        Client $client,
        float $amount,
        string $date,
        string $description,
        ?string $notes = null
    ): ClientWalletTransaction {
        $amount = round($amount, 2);
        if ($amount <= 0) {
            throw new InvalidArgumentException(__('Amount must be greater than zero.'));
        }

        return $client->walletTransactions()->create([
            'type' => 'deposit',
            'amount' => $amount,
            'transaction_date' => $date,
            'description' => $description,
            'notes' => $notes,
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Record a refund (cash returned to the client from their balance).
     */
    public function refund(
        Client $client,
        float $amount,
        string $date,
        string $description,
        ?string $notes = null
    ): ClientWalletTransaction {
        $amount = round($amount, 2);
        if ($amount <= 0) {
            throw new InvalidArgumentException(__('Amount must be greater than zero.'));
        }

        return DB::transaction(function () use ($client, $amount, $date, $description, $notes) {
            $balance = $this->freshBalance($client);
            if ($amount > $balance) {
                throw new InvalidArgumentException(__('Refund amount exceeds available client balance.'));
            }

            return $client->walletTransactions()->create([
                'type' => 'refund',
                'amount' => $amount,
                'transaction_date' => $date,
                'description' => $description,
                'notes' => $notes,
                'created_by' => Auth::id(),
            ]);
        });
    }

    /**
     * Deduct from client's wallet to pay towards a project (full or partial).
     * Returns the created ProjectPayment, or null if nothing could be deducted.
     */
    public function deductForProject(
        Project $project,
        ?float $maxAmount = null,
        ?string $date = null,
        ?string $title = null
    ): ?ProjectPayment {
        return DB::transaction(function () use ($project, $maxAmount, $date, $title) {
            $project->load(['client', 'service', 'payments', 'cycles.payments']);
            $client = $project->client;
            if (!$client) {
                return null;
            }

            $balance = $this->freshBalance($client);
            $due = round((float) $project->due_amount, 2);
            $limit = $maxAmount !== null ? min($due, round($maxAmount, 2)) : $due;
            $deduct = round(min($balance, $limit), 2);

            if ($deduct <= 0) {
                return null;
            }

            $txDate = $date ?? now()->toDateString();
            $serviceName = $project->service?->name ?? __('Project') . ' #' . $project->id;
            $paymentTitle = $title ?: __('Paid from Client Balance');

            $payment = $project->payments()->create([
                'title' => $paymentTitle,
                'amount' => $deduct,
                'due_date' => $txDate,
                'paid_at' => $txDate,
                'status' => 'paid',
                'from_wallet' => true,
            ]);

            $client->walletTransactions()->create([
                'type' => 'deduction',
                'amount' => $deduct,
                'project_id' => $project->id,
                'project_payment_id' => $payment->id,
                'transaction_date' => $txDate,
                'description' => __('Deduction for project') . ': ' . $serviceName,
                'created_by' => Auth::id(),
            ]);

            return $payment;
        });
    }

    /**
     * Deduct from client's wallet to pay a subscription billing cycle (full or partial).
     * Returns the created ProjectPayment, or null if nothing could be deducted.
     */
    public function deductForCycle(
        ProjectCycle $cycle,
        ?float $maxAmount = null,
        ?string $date = null
    ): ?ProjectPayment {
        return DB::transaction(function () use ($cycle, $maxAmount, $date) {
            $cycle->load(['project.client', 'project.service', 'payments']);
            $project = $cycle->project;
            $client = $project?->client;
            if (!$client) {
                return null;
            }

            $balance = $this->freshBalance($client);
            $due = round((float) $cycle->due_amount, 2);
            $limit = $maxAmount !== null ? min($due, round($maxAmount, 2)) : $due;
            $deduct = round(min($balance, $limit), 2);

            if ($deduct <= 0) {
                return null;
            }

            $txDate = $date ?? now()->toDateString();
            $cycleLabel = $cycle->billing_date->format('M Y');
            $serviceName = $project->service?->name ?? __('Project') . ' #' . $project->id;

            $payment = $project->payments()->create([
                'cycle_id' => $cycle->id,
                'title' => __('Paid from Client Balance') . ' (' . $cycleLabel . ')',
                'amount' => $deduct,
                'due_date' => $cycle->billing_date->toDateString(),
                'paid_at' => $txDate,
                'status' => 'paid',
                'from_wallet' => true,
            ]);

            $cycle->syncPaidStatus();

            $client->walletTransactions()->create([
                'type' => 'deduction',
                'amount' => $deduct,
                'project_id' => $project->id,
                'project_cycle_id' => $cycle->id,
                'project_payment_id' => $payment->id,
                'transaction_date' => $txDate,
                'description' => __('Subscription deduction') . ': ' . $serviceName . ' (' . $cycleLabel . ')',
                'created_by' => Auth::id(),
            ]);

            return $payment;
        });
    }

    /**
     * Deduct from client's wallet to pay an existing pending/overdue installment (full or partial).
     * Returns the deducted amount (0 if nothing deducted).
     */
    public function deductForPayment(ProjectPayment $payment, ?string $date = null): float
    {
        if ($payment->status === 'paid') {
            return 0.0;
        }

        return DB::transaction(function () use ($payment, $date) {
            $payment->load(['project.client', 'project.service', 'cycle']);
            $project = $payment->project;
            $client = $project?->client;
            if (!$client) {
                return 0.0;
            }

            $balance = $this->freshBalance($client);
            $amountDue = round((float) $payment->amount, 2);
            $deduct = round(min($balance, $amountDue), 2);

            if ($deduct <= 0) {
                return 0.0;
            }

            $txDate = $date ?? now()->toDateString();
            $serviceName = $project->service?->name ?? __('Project') . ' #' . $project->id;

            if ($deduct >= $amountDue) {
                // Full payment of this installment from wallet
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => $txDate,
                    'from_wallet' => true,
                ]);
                $paidRecord = $payment;
            } else {
                // Partial payment: reduce the remaining pending installment and record a paid wallet installment
                $remaining = round($amountDue - $deduct, 2);
                $payment->update([
                    'amount' => $remaining,
                ]);

                $paidRecord = $project->payments()->create([
                    'cycle_id' => $payment->cycle_id,
                    'title' => $payment->title . ' (' . __('Partial from Balance') . ')',
                    'amount' => $deduct,
                    'due_date' => $payment->due_date->toDateString(),
                    'paid_at' => $txDate,
                    'status' => 'paid',
                    'from_wallet' => true,
                    'notes' => $payment->notes,
                ]);
            }

            if ($paidRecord->cycle_id && $paidRecord->cycle) {
                $paidRecord->cycle->syncPaidStatus();
            }

            $client->walletTransactions()->create([
                'type' => 'deduction',
                'amount' => $deduct,
                'project_id' => $project->id,
                'project_cycle_id' => $paidRecord->cycle_id,
                'project_payment_id' => $paidRecord->id,
                'transaction_date' => $txDate,
                'description' => __('Installment deduction') . ': ' . $serviceName . ' - ' . $payment->title,
                'created_by' => Auth::id(),
            ]);

            return $deduct;
        });
    }

    /**
     * Reverse any wallet deduction linked to a ProjectPayment (e.g. when payment is deleted or marked unpaid).
     */
    public function reversePaymentDeduction(ProjectPayment $payment): void
    {
        ClientWalletTransaction::where('project_payment_id', $payment->id)
            ->where('type', 'deduction')
            ->delete();
    }

    /**
     * Delete a wallet transaction safely while maintaining balance and payment integrity.
     */
    public function deleteTransaction(ClientWalletTransaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $client = $transaction->client;

            if ($transaction->type === 'deposit') {
                $balanceAfter = round($this->freshBalance($client) - (float) $transaction->amount, 2);
                if ($balanceAfter < 0) {
                    throw new InvalidArgumentException(__('Cannot delete this deposit because part of it has already been used.'));
                }
                $transaction->delete();
                return;
            }

            if ($transaction->type === 'deduction') {
                $payment = $transaction->payment;
                $cycle = $transaction->cycle;
                $transaction->delete();

                if ($payment) {
                    $paymentCycle = $payment->cycle;
                    $payment->delete();
                    if ($paymentCycle) {
                        $paymentCycle->syncPaidStatus();
                    }
                } elseif ($cycle) {
                    $cycle->syncPaidStatus();
                }
                return;
            }

            // Refund: deleting simply restores the client's balance
            $transaction->delete();
        });
    }

    /**
     * Compute the exact current balance from the database (ignoring cached relations).
     */
    public function freshBalance(Client $client): float
    {
        $totals = ClientWalletTransaction::where('client_id', $client->id)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END), 0) as deposits,
                COALESCE(SUM(CASE WHEN type IN ('deduction', 'refund') THEN amount ELSE 0 END), 0) as outflows
            ")
            ->first();

        return round((float) ($totals->deposits ?? 0) - (float) ($totals->outflows ?? 0), 2);
    }
}
