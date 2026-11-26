<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerInstallment;
use App\Models\PartnerProject;
use App\Models\PartnerSale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PartnerProjectController extends Controller
{
    public function store(Request $request, Partner $partner)
    {
        $data = $this->validateProject($request);
        $project = $partner->projects()->create($data);


        return redirect()->route('admin.partner-projects.show', $project)->with('success', __('Project added successfully.'));
    }

    public function show(PartnerProject $project, string $section = 'overview')
    {
        $project->load('partner', 'installments', 'sales.payments', 'messages');

        return view('admin.partners.project', compact('project', 'section'));
    }

    public function update(Request $request, PartnerProject $project)
    {
        $project->update($this->validateProject($request));

        return back()->with('success', __('Project updated successfully.'));
    }

    public function destroy(PartnerProject $project)
    {
        $partner = $project->partner;
        $project->delete();

        return redirect()->route('admin.partners.show', $partner)->with('success', __('Project deleted successfully.'));
    }

    public function storeInstallment(Request $request, PartnerProject $project)
    {
        $project->installments()->create($this->validateInstallment($request));

        return back()->with('success', __('Payment added successfully.'));
    }

    public function destroyInstallment(PartnerInstallment $installment)
    {
        $installment->delete();

        return back()->with('success', __('Payment deleted successfully.'));
    }

    public function storeSale(Request $request, PartnerProject $project)
    {
        $data = $this->validateSale($request);
        $request->validate(['paid_now' => 'nullable|numeric|min:0|max:' . $data['amount']]);

        $sale = $project->sales()->create($data);
        $paidNow = (float) $request->input('paid_now', 0);
        if ($paidNow > 0) {
            $sale->payments()->create(['amount' => $paidNow, 'paid_at' => $data['sold_at']]);
        }

        return back()->with('success', __('Sale added successfully.'));
    }

    public function updateSale(Request $request, PartnerSale $sale)
    {
        $sale->update($this->validateSale($request));

        return back()->with('success', __('Sale updated successfully.'));
    }

    public function destroySale(PartnerSale $sale)
    {
        $sale->delete();

        return back()->with('success', __('Sale deleted successfully.'));
    }

    public function storeSalePayment(Request $request, PartnerSale $sale)
    {
        $remaining = $sale->load('payments')->remaining;
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $remaining,
            'paid_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        $sale->payments()->create($data);

        return back()->with('success', __('Payment added successfully.'));
    }

    public function destroySalePayment(\App\Models\PartnerSalePayment $payment)
    {
        $payment->delete();

        return back()->with('success', __('Payment deleted successfully.'));
    }

    public function storeMessage(Request $request, PartnerProject $project)
    {
        $data = $request->validate(['body' => 'required|string|max:5000']);
        $project->messages()->create(['sender' => 'admin', 'body' => $data['body']]);

        return back()->with('success', __('Message sent.'));
    }

    private function validateProject(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'partner_percent' => 'required|numeric|min:0|max:100',
            'agreed_amount' => 'required|numeric|min:0',
            'company_charity_percent' => 'nullable|numeric|min:0|max:100',
            'partner_charity_percent' => 'nullable|numeric|min:0|max:100',
            'contract_text' => 'nullable|string',
            'start_date' => 'nullable|date',
        ]);

        // The company holds whatever the partner doesn't
        $data['company_percent'] = round(100 - (float) $data['partner_percent'], 2);
        $data['company_charity_percent'] = $data['company_charity_percent'] ?? 0;
        $data['partner_charity_percent'] = $data['partner_charity_percent'] ?? 0;

        return $data;
    }

    private function validateInstallment(Request $request): array
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'paid_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // A payment is money already received: no schedule, no due date
        return $data + ['status' => 'paid'];
    }

    private function validateSale(Request $request): array
    {
        return $request->validate([
            'edition' => 'required|string|max:100',
            'customer_name' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'sold_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);
    }
}
