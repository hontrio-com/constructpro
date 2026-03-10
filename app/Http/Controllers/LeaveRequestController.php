<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Employee;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $leaves = LeaveRequest::with('employee')
                              ->orderBy('created_at', 'desc')
                              ->paginate(20);
        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'activ')->orderBy('last_name')->get();
        return view('leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|in:CO,CM,fara_plata,maternitate,paternitate',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'reason'      => 'nullable|string',
        ]);

        $start = \Carbon\Carbon::parse($validated['start_date']);
        $end   = \Carbon\Carbon::parse($validated['end_date']);
        $validated['days_count'] = $start->diffInWeekdays($end) + 1;

        LeaveRequest::create($validated);

        return redirect()->route('leaves.index')
                         ->with('success', 'Cerere concediu adăugată.');
    }

    public function show(LeaveRequest $leave)
    {
        $leave->load('employee');
        return view('leaves.show', compact('leave'));
    }

    public function edit(LeaveRequest $leave)
    {
        $employees = Employee::where('status', 'activ')->orderBy('last_name')->get();
        return view('leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, LeaveRequest $leave)
    {
        $validated = $request->validate([
            'type'       => 'required|in:CO,CM,fara_plata,maternitate,paternitate',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string',
            'status'     => 'required|in:pending,approved,rejected',
        ]);

        $start = \Carbon\Carbon::parse($validated['start_date']);
        $end   = \Carbon\Carbon::parse($validated['end_date']);
        $validated['days_count'] = $start->diffInWeekdays($end) + 1;

        $leave->update($validated);

        return redirect()->route('leaves.index')
                         ->with('success', 'Cerere actualizată.');
    }

    public function destroy(LeaveRequest $leave)
    {
        $leave->delete();
        return redirect()->route('leaves.index')
                         ->with('success', 'Cerere ștearsă.');
    }
}