<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $allServices = Service::withCount(['projects', 'components'])->get();
        $stats = [
            'total' => $allServices->count(),
            'projects' => $allServices->sum('projects_count'),
            'bundles' => $allServices->where('components_count', '>', 0)->count(),
            'avg_price' => $allServices->count() > 0 ? round((float) $allServices->avg('default_price'), 2) : 0.0,
        ];

        $services = Service::with('components')
            ->withCount(['projects', 'users'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.services.index', compact('services', 'stats', 'search'));
    }

    public function create()
    {
        $otherServices = Service::orderBy('name')->get();
        return view('admin.services.create', compact('otherServices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_price' => 'required|numeric|min:0',
            'component_ids' => 'nullable|array',
            'component_ids.*' => 'exists:services,id',
        ]);

        $componentIds = $data['component_ids'] ?? [];
        unset($data['component_ids']);

        $service = Service::create($data);
        $service->components()->sync($componentIds);
        return redirect()->route('admin.services.index')->with('success', __('Service created successfully.'));
    }

    public function edit(Service $service)
    {
        $otherServices = Service::where('id', '!=', $service->id)->orderBy('name')->get();
        return view('admin.services.edit', compact('service', 'otherServices'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'default_price' => 'required|numeric|min:0',
            'component_ids' => 'nullable|array',
            'component_ids.*' => 'exists:services,id',
        ]);

        $componentIds = $data['component_ids'] ?? [];
        unset($data['component_ids']);

        $service->update($data);
        // A service cannot contain itself
        $service->components()->sync(array_values(array_diff($componentIds, [$service->id])));
        return redirect()->route('admin.services.index')->with('success', __('Service updated successfully.'));
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', __('Service deleted successfully.'));
    }
}
