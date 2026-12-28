<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $filter = $request->input('filter', 'all');

        $allClients = Client::with(['projects.payments', 'projects.cycles.payments', 'walletTransactions'])->get();
        $stats = [
            'total' => $allClients->count(),
            'active_accounts' => $allClients->filter(fn($c) => !empty($c->username) && !empty($c->password))->count(),
            'total_dues' => $allClients->sum(fn($c) => $c->projects->sum('due_amount')),
            'total_balances' => $allClients->sum(fn($c) => $c->wallet_balance),
        ];

        $query = Client::with(['projects.payments', 'projects.cycles.payments', 'walletTransactions'])
            ->withCount('projects')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")
                      ->orWhere('company', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'active_account', fn($q) => $q->whereNotNull('username')->whereNotNull('password'))
            ->when($filter === 'no_account', fn($q) => $q->where(fn($w) => $w->whereNull('username')->orWhereNull('password')));

        if (in_array($filter, ['with_dues', 'with_balance'], true)) {
            $matchingIds = $allClients->filter(function ($c) use ($filter) {
                if ($filter === 'with_dues') {
                    return $c->projects->sum('due_amount') > 0;
                }
                return $c->wallet_balance > 0;
            })->pluck('id');
            $query->whereIn('id', $matchingIds);
        }

        $clients = $query->latest()->paginate(15)->withQueryString();

        return view('admin.clients.index', compact('clients', 'stats', 'search', 'filter'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email',
            'username' => 'required|string|max:100|alpha_dash|unique:clients,username',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $data['password'] = bcrypt($data['password']);
        $client = Client::create($data);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', __('Client created successfully with portal account.'));
    }

    public function show(Client $client)
    {
        $client->load([
            'projects.service',
            'projects.payments',
            'projects.cycles.payments',
            'projects.employees',
            'walletTransactions.project.service',
            'walletTransactions.cycle',
            'walletTransactions.creator',
        ]);
        
        $totalProjects = $client->projects->count();
        $totalRevenue = $client->projects->sum('total_revenue');
        $totalPaid = $client->projects->sum('total_paid');
        $totalDue = $client->projects->sum('due_amount');
        $walletBalance = $client->wallet_balance;
        
        return view('admin.clients.show', compact('client', 'totalProjects', 'totalRevenue', 'totalPaid', 'totalDue', 'walletBalance'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('clients', 'email')->ignore($client->id)],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('clients', 'username')->ignore($client->id)],
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $client->update($data);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', __('Client updated successfully.'));
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', __('Client deleted successfully.'));
    }

    public function updatePassword(Request $request, Client $client)
    {
        $data = $request->validate([
            'username' => ['nullable', 'string', 'max:100', 'alpha_dash', Rule::unique('clients', 'username')->ignore($client->id)],
            'password' => 'required|string|min:6',
        ]);

        $payload = ['password' => bcrypt($data['password'])];
        if (!empty($data['username'])) {
            $payload['username'] = $data['username'];
        }

        $client->update($payload);

        return back()->with('success', __('Client portal account updated successfully.'));
    }
}
