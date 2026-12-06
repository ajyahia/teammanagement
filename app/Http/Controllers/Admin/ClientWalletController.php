<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientWalletTransaction;
use App\Models\Project;
use App\Models\ProjectCycle;
use App\Models\ProjectPayment;
use App\Services\ClientWalletService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ClientWalletController extends Controller
{
    public function deposit(Request $request, Client $client, ClientWalletService $wallet)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $description = trim((string) ($data['description'] ?? ''));
        if ($description === '') {
            $description = __('Account Deposit');
        }

        $wallet->deposit(
            $client,
            (float) $data['amount'],
            $data['transaction_date'],
            $description,
            $data['notes'] ?? null
        );

        return back()->with('success', __('Deposit recorded in client balance successfully.'));
    }

    public function refund(Request $request, Client $client, ClientWalletService $wallet)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $description = trim((string) ($data['description'] ?? ''));
        if ($description === '') {
            $description = __('Balance Refund');
        }

        try {
            $wallet->refund(
                $client,
                (float) $data['amount'],
                $data['transaction_date'],
                $description,
                $data['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['wallet' => $e->getMessage()]);
        }

        return back()->with('success', __('Refund recorded successfully.'));
    }

    public function deductProject(Request $request, Project $project, ClientWalletService $wallet)
    {
        $data = $request->validate([
            'amount' => 'nullable|numeric|min:0.01',
            'transaction_date' => 'nullable|date',
            'title' => 'nullable|string|max:255',
        ]);

        $payment = $wallet->deductForProject(
            $project,
            isset($data['amount']) ? (float) $data['amount'] : null,
            $data['transaction_date'] ?? now()->toDateString(),
            $data['title'] ?? null
        );

        if (!$payment) {
            return back()->withErrors(['wallet' => __('No available client balance or no remaining due amount to deduct.')]);
        }

        return back()->with('success', __('Deducted :amount from client balance successfully.', ['amount' => number_format((float) $payment->amount, 2)]));
    }

    public function deductCycle(Request $request, ProjectCycle $cycle, ClientWalletService $wallet)
    {
        $data = $request->validate([
            'amount' => 'nullable|numeric|min:0.01',
            'transaction_date' => 'nullable|date',
        ]);

        $payment = $wallet->deductForCycle(
            $cycle,
            isset($data['amount']) ? (float) $data['amount'] : null,
            $data['transaction_date'] ?? now()->toDateString()
        );

        if (!$payment) {
            return back()->withErrors(['wallet' => __('No available client balance or cycle is already fully paid.')]);
        }

        return back()->with('success', __('Deducted :amount from client balance for this cycle.', ['amount' => number_format((float) $payment->amount, 2)]));
    }

    public function deductPayment(Request $request, ProjectPayment $payment, ClientWalletService $wallet)
    {
        $deducted = $wallet->deductForPayment($payment, $request->input('transaction_date') ?: now()->toDateString());

        if ($deducted <= 0) {
            return back()->withErrors(['wallet' => __('No available client balance or installment is already paid.')]);
        }

        return back()->with('success', __('Deducted :amount from client balance for this installment.', ['amount' => number_format($deducted, 2)]));
    }

    public function destroy(ClientWalletTransaction $transaction, ClientWalletService $wallet)
    {
        try {
            $wallet->deleteTransaction($transaction);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['wallet' => $e->getMessage()]);
        }

        return back()->with('success', __('Wallet transaction deleted successfully.'));
    }
}
