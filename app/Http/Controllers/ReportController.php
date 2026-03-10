<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\Employee;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function timesheet()
    {
        $month = request('month', Carbon::now()->month);
        $year  = request('year', Carbon::now()->year);

        $employees = Employee::with(['timesheets' => function ($q) use ($month, $year) {
            $q->whereMonth('date', $month)->whereYear('date', $year);
        }])->where('status', 'activ')->orderBy('last_name')->get();

        return view('reports.timesheet', compact('employees', 'month', 'year'));
    }
}