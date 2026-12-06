<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\PartnerProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerPortalController extends Controller
{
    public function showLoginForm()
    {
        return view('partner.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        if (Auth::guard('partner')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('/partner/projects');
        }

        return back()->withErrors([
            'username' => __('The provided credentials do not match our records.'),
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('partner')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/partner/login');
    }

    public function index()
    {
        $partner = Auth::guard('partner')->user();
        $projects = $partner->projects()->with('sales.payments', 'installments', 'messages')->get();

        // Most partners have a single project: take them straight to it
        if ($projects->count() === 1 && !request()->boolean('all')) {
            return redirect()->route('partner.projects.show', $projects->first());
        }

        return view('partner.index', compact('partner', 'projects'));
    }

    public function show(PartnerProject $project, string $section = 'overview')
    {
        $this->authorizeProject($project);
        $project->load('installments', 'sales.payments', 'messages');

        return view('partner.show', compact('project', 'section'));
    }

    public function editProfile()
    {
        return view('partner.profile', ['partner' => Auth::guard('partner')->user()]);
    }

    public function updateProfile(Request $request)
    {
        $partner = Auth::guard('partner')->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'username' => ['required', 'string', 'max:100', 'alpha_dash', \Illuminate\Validation\Rule::unique('partners', 'username')->ignore($partner->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'current_password' => 'required_with:password|nullable|current_password:partner',
        ]);

        // Only the fields a partner may change himself; the model hashes the password
        $partner->fill(collect($data)->only('name', 'phone', 'username')->all());
        if (!empty($data['password'])) {
            $partner->password = $data['password'];
        }
        $partner->save();

        return redirect()->route('partner.profile.edit')->with('success', __('Profile updated successfully.'));
    }

    /** One project goes straight to its conversation; several get a split-pane chat view. */
    public function messages(Request $request)
    {
        $projects = Auth::guard('partner')->user()->projects()
            ->with('messages')
            ->withCount('messages')
            ->withMax('messages', 'created_at')
            ->get()
            ->sortByDesc(fn($p) => $p->messages_max_created_at ?? $p->created_at)
            ->values();

        if ($projects->count() === 1) {
            return redirect()->route('partner.projects.messages.show', $projects->first());
        }

        $requestedId = (int) $request->query('project');
        $activeProject = $requestedId
            ? $projects->firstWhere('id', $requestedId)
            : $projects->first();

        if ($activeProject) {
            $updated = $activeProject->messages()
                ->where('sender', 'admin')
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
            if ($updated > 0) {
                $activeProject->load('messages');
            }
        }

        return view('partner.messages_index', compact('projects', 'activeProject'));
    }

    public function projectMessages(PartnerProject $project)
    {
        $this->authorizeProject($project);
        $project->load('partner', 'messages');

        // Opening the conversation marks our messages as read
        $project->messages()->where('sender', 'admin')->whereNull('read_at')->update(['read_at' => now()]);

        return view('partner.messages', compact('project'));
    }

    public function storeMessage(Request $request, PartnerProject $project)
    {
        $this->authorizeProject($project);
        $data = $request->validate(['body' => 'required|string|max:5000']);
        $project->messages()->create(['sender' => 'partner', 'body' => $data['body']]);

        return back()->with('success', __('Message sent.'));
    }

    /** A partner only ever sees his own projects. */
    private function authorizeProject(PartnerProject $project): void
    {
        abort_unless($project->partner_id === Auth::guard('partner')->id(), 404);
    }
}
