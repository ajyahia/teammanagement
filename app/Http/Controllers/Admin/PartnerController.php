<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::withCount('projects')->latest()->paginate(15);

        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.form', ['partner' => new Partner()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'username' => 'required|string|max:100|alpha_dash|unique:partners,username',
            'password' => 'required|string|min:6',
            'notes' => 'nullable|string',
        ]);

        $partner = Partner::create($data);

        return redirect()->route('admin.partners.show', $partner)->with('success', __('Partner added successfully.'));
    }

    public function show(Partner $partner)
    {
        $partner->load('projects.sales.payments', 'projects.installments');

        return view('admin.partners.show', compact('partner'));
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.form', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('partners', 'username')->ignore($partner->id)],
            'password' => 'nullable|string|min:6',
            'notes' => 'nullable|string',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $partner->update($data);

        return redirect()->route('admin.partners.show', $partner)->with('success', __('Partner updated successfully.'));
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', __('Partner deleted successfully.'));
    }
}
