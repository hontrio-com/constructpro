<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\Employee;
use App\Models\ConstructionSite;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TimesheetController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $employees = Employee::where('status', 'activ')->orderBy('last_name')->get();
        $timesheets = Timesheet::with(['employee', 'site'])
                               ->whereDate('date', $today)
                               ->get()
                               ->keyBy('employee_id');

        return view('timesheets.index', compact('employees', 'timesheets', 'today'));
    }

    public function bulk()
    {
        $month = request('month', Carbon::now()->month);
        $year  = request('year', Carbon::now()->year);

        $employees = Employee::where('status', 'activ')->orderBy('last_name')->get();
        $sites     = ConstructionSite::where('status', 'activ')->get();

        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;

        $timesheets = Timesheet::whereMonth('date', $month)
                               ->whereYear('date', $year)
                               ->get()
                               ->groupBy('employee_id');

        return view('timesheets.bulk', compact(
            'employees', 'sites', 'timesheets',
            'month', 'year', 'daysInMonth'
        ));
    }

    public function storeBulk(Request $request)
    {
        $data = $request->input('pontaj', []);

        foreach ($data as $employeeId => $days) {
            foreach ($days as $date => $values) {
                if (empty($values['hours_worked']) && empty($values['absence_type'])) {
                    continue;
                }

                Timesheet::updateOrCreate(
                    ['employee_id' => $employeeId, 'date' => $date],
                    [
                        'hours_worked'          => $values['hours_worked'] ?? 0,
                        'absence_type'          => $values['absence_type'] ?? null,
                        'construction_site_id'  => $values['site_id'] ?? null,
                        'status'                => 'draft',
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Pontaj salvat cu succes.');
    }
}