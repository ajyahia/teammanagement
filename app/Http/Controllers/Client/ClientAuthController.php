<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('client.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($data['username']);
        $password = $data['password'];

        // Support logging in with username (primary, like Partner Portal) or email
        $attempted = Auth::guard('client')->attempt(['username' => $login, 'password' => $password]);
        if (!$attempted && str_contains($login, '@')) {
            $attempted = Auth::guard('client')->attempt(['email' => $login, 'password' => $password]);
        }

        if ($attempted) {
            $request->session()->regenerate();

            return redirect()->intended('/client/dashboard');
        }

        return back()->withErrors([
            'username' => __('The provided credentials do not match our records.'),
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/client/login');
    }
}
