<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ClientProfileController extends Controller
{
    public function edit()
    {
        return view('client.profile', ['client' => Auth::guard('client')->user()]);
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('clients', 'username')->ignore($client->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('clients', 'email')->ignore($client->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'current_password' => 'required_with:password|nullable|current_password:client',
        ]);

        $client->fill(collect($data)->only('name', 'phone', 'company', 'username', 'email')->all());
        if (!empty($data['password'])) {
            $client->password = Hash::make($data['password']);
        }
        $client->save();

        return redirect()->route('client.profile.edit')->with('success', __('Profile updated successfully.'));
    }
}
