<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectCycleController extends Controller
{
    public function store(Request $request, \App\Models\Project $project, \App\Services\ClientWalletService $wallet)
    {
        $data = $request->validate([
            'billing_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        $cycle = $project->cycles()->create([
            'billing_date' => $data['billing_date'],
            'amount' => $data['amount'],
            'is_paid' => false,
        ]);

        $message = __('Billing cycle added successfully.');
        if ($request->boolean('deduct_from_wallet')) {
            $payment = $wallet->deductForCycle($cycle);
            if ($payment) {
                $message .= ' ' . __('Deducted :amount from client balance.', ['amount' => number_format((float) $payment->amount, 2)]);
            }
        }

        return redirect()->back()->with('success', $message);
    }

    public function update(Request $request, \App\Models\ProjectCycle $cycle)
    {
        $data = $request->validate([
            'billing_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        $cycle->update($data);

        // Cycles paid through installments must be re-checked against the new amount
        if ($cycle->payments()->exists()) {
            $cycle->syncPaidStatus();
        }

        return redirect()->back()->with('success', __('Billing cycle updated successfully.'));
    }

    public function togglePaid(\App\Models\ProjectCycle $cycle, \App\Services\ClientWalletService $wallet)
    {
        if ($cycle->is_paid) {
            // Mark as unpaid
            $cycle->is_paid = false;
            $cycle->paid_at = null;
            $cycle->save();

            // Reverse any wallet deductions on this cycle's payments so balance is restored
            foreach ($cycle->payments()->where('from_wallet', true)->get() as $walletPayment) {
                $wallet->reversePaymentDeduction($walletPayment);
            }

            // Set any paid payments on this cycle to pending
            $cycle->payments()->where('status', 'paid')->update([
                'status' => 'pending',
                'paid_at' => null,
                'from_wallet' => false,
            ]);
        } else {
            // Mark as fully paid
            $cycle->is_paid = true;
            $cycle->paid_at = now();
            $cycle->save();

            if ($cycle->payments()->exists()) {
                // If it already has payments, mark all pending as paid
                $cycle->payments()->where('status', '!=', 'paid')->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            } else {
                // Automatically record a full payment for this cycle so Treasury tracks it accurately
                $cycle->project->payments()->create([
                    'cycle_id' => $cycle->id,
                    'title' => __('Full Cycle Payment') . ' (' . $cycle->billing_date->format('M Y') . ')',
                    'amount' => $cycle->amount,
                    'due_date' => $cycle->billing_date,
                    'paid_at' => now(),
                    'status' => 'paid',
                ]);
            }
        }

        return redirect()->back()->with('success', __('Cycle payment status updated.'));
    }

    public function destroy(\App\Models\ProjectCycle $cycle, \App\Services\ClientWalletService $wallet)
    {
        foreach ($cycle->payments()->where('from_wallet', true)->get() as $walletPayment) {
            $wallet->reversePaymentDeduction($walletPayment);
        }
        $cycle->payments()->where('from_wallet', true)->delete();
        $cycle->delete();
        return redirect()->back()->with('success', __('Cycle deleted successfully.'));
    }

    public function generateAll(\App\Services\ClientWalletService $wallet)
    {
        $projects = \App\Models\Project::whereIn('billing_type', ['monthly', 'yearly'])
            ->where('subscription_status', 'active')
            ->get();

        $generatedCount = 0;
        $walletDeductedCount = 0;
        $now = now();

        foreach ($projects as $project) {
            $exists = false;
            
            if ($project->billing_type === 'monthly') {
                $exists = $project->cycles()
                    ->whereMonth('billing_date', $now->month)
                    ->whereYear('billing_date', $now->year)
                    ->exists();
            } else if ($project->billing_type === 'yearly') {
                $exists = $project->cycles()
                    ->whereYear('billing_date', $now->year)
                    ->exists();
            }

            if (!$exists) {
                $cycle = $project->cycles()->create([
                    'billing_date' => $now->copy()->startOfMonth(),
                    'amount' => $project->agreed_price,
                    'is_paid' => false,
                ]);
                $generatedCount++;

                if ($wallet->deductForCycle($cycle)) {
                    $walletDeductedCount++;
                }
            }
        }

        $message = $generatedCount . ' ' . __('new billing cycles generated.');
        if ($walletDeductedCount > 0) {
            $message .= ' ' . __(':count paid (fully or partially) from client balances.', ['count' => $walletDeductedCount]);
        }

        return redirect()->back()->with('success', $message);
    }
}
