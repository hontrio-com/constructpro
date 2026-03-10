<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Document;
use App\Models\Timesheet;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {


        $today = Carbon::today();

        $totalEmployees = Employee::where('status', 'activ')->count();
        $pontatiAzi = Timesheet::whereDate('date', $today)->count();
        $documenteLuna = Document::whereMonth('issued_date', $today->month)
                                 ->whereYear('issued_date', $today->year)
                                 ->count();
        $ciExpirate = Employee::where('status', 'activ')
                              ->where('ci_expiry_date', '<=', $today->addDays(30))
                              ->count();

        $angajati = Employee::with(['position', 'department'])
                            ->where('status', 'activ')
                            ->latest()
                            ->take(5)
                            ->get();

        $documente = Document::with(['employee', 'documentType'])
                             ->latest()
                             ->take(5)
                             ->get();

        return view('dashboard', compact(
            'totalEmployees', 'pontatiAzi', 'documenteLuna',
            'ciExpirate', 'angajati', 'documente'
        ));
    }
}