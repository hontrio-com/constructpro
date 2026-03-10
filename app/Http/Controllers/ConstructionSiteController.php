<?php

namespace App\Http\Controllers;

use App\Models\ConstructionSite;
use App\Models\Employee;
use Illuminate\Http\Request;

class ConstructionSiteController extends Controller
{
    public function index()
    {
        $sites = ConstructionSite::withCount('employees')
                                 ->orderBy('status')
                                 ->paginate(20);
        return view('sites.index', compact('sites'));
    }

    public function create()
    {
        $managers = Employee::where('status', 'activ')->orderBy('last_name')->get();
        return view('sites.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'address'              => 'nullable|string',
            'city'                 => 'nullable|string|max:100',
            'county'               => 'nullable|string|max:100',
            'client_name'          => 'nullable|string|max:255',
            'start_date'           => 'nullable|date',
            'estimated_end_date'   => 'nullable|date',
            'status'               => 'required|in:planificat,activ,finalizat,suspendat',
            'manager_id'           => 'nullable|exists:employees,id',
            'notes'                => 'nullable|string',
        ]);

        ConstructionSite::create($validated);

        return redirect()->route('sites.index')
                         ->with('success', 'Șantier adăugat cu succes.');
    }

    public function show(ConstructionSite $site)
    {
        $site->load(['employees.position', 'manager']);
        return view('sites.show', compact('site'));
    }

    public function edit(ConstructionSite $site)
    {
        $managers = Employee::where('status', 'activ')->orderBy('last_name')->get();
        return view('sites.edit', compact('site', 'managers'));
    }

    public function update(Request $request, ConstructionSite $site)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'address'              => 'nullable|string',
            'city'                 => 'nullable|string|max:100',
            'county'               => 'nullable|string|max:100',
            'client_name'          => 'nullable|string|max:255',
            'start_date'           => 'nullable|date',
            'estimated_end_date'   => 'nullable|date',
            'status'               => 'required|in:planificat,activ,finalizat,suspendat',
            'manager_id'           => 'nullable|exists:employees,id',
            'notes'                => 'nullable|string',
        ]);

        $site->update($validated);

        return redirect()->route('sites.show', $site)
                         ->with('success', 'Șantier actualizat.');
    }

    public function destroy(ConstructionSite $site)
    {
        $site->delete();
        return redirect()->route('sites.index')
                         ->with('success', 'Șantier șters.');
    }
}