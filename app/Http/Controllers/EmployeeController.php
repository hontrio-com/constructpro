<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['position', 'department'])
                             ->orderBy('last_name')
                             ->paginate(20);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $positions   = Position::where('is_active', true)->get();

        return view('employees.create', compact('departments', 'positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'cnp'              => 'required|string|size:13|unique:employees',
            'hire_date'        => 'required|date',
            'employment_type'  => 'required|in:full_time,part_time,zilier',
            'status'           => 'required|in:activ,suspendat,concediat',
            'base_salary'      => 'nullable|numeric|min:0',
            'department_id'    => 'nullable|exists:departments,id',
            'position_id'      => 'nullable|exists:positions,id',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
            'address'          => 'nullable|string',
            'city'             => 'nullable|string|max:100',
            'county'           => 'nullable|string|max:100',
            'ci_series'        => 'nullable|string|max:5',
            'ci_number'        => 'nullable|string|max:10',
            'ci_expiry_date'   => 'nullable|date',
            'bank_name'        => 'nullable|string|max:100',
            'iban'             => 'nullable|string|max:34',
        ]);

        $validated['employee_code'] = Employee::generateCode();

        Employee::create($validated);

        return redirect()->route('employees.index')
                         ->with('success', 'Angajat adăugat cu succes.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['position', 'department', 'documents.documentType', 'leaveRequests']);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)->get();
        $positions   = Position::where('is_active', true)->get();
        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'cnp'              => 'required|string|size:13|unique:employees,cnp,' . $employee->id,
            'hire_date'        => 'required|date',
            'employment_type'  => 'required|in:full_time,part_time,zilier',
            'status'           => 'required|in:activ,suspendat,concediat',
            'base_salary'      => 'nullable|numeric|min:0',
            'department_id'    => 'nullable|exists:departments,id',
            'position_id'      => 'nullable|exists:positions,id',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
            'address'          => 'nullable|string',
            'city'             => 'nullable|string|max:100',
            'county'           => 'nullable|string|max:100',
            'ci_series'        => 'nullable|string|max:5',
            'ci_number'        => 'nullable|string|max:10',
            'ci_expiry_date'   => 'nullable|date',
            'bank_name'        => 'nullable|string|max:100',
            'iban'             => 'nullable|string|max:34',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.show', $employee)
                         ->with('success', 'Angajat actualizat cu succes.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
                         ->with('success', 'Angajat șters.');
    }
}