<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ConstructionSiteController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\RegisterTenantController;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/register-company', [RegisterTenantController::class, 'create'])->name('register.company');
Route::post('/register-company', [RegisterTenantController::class, 'store'])->name('register.company.store');
Route::get('/register-success', [RegisterTenantController::class, 'success'])->name('register.success');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('employees', EmployeeController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('positions', PositionController::class);

    Route::resource('sites', ConstructionSiteController::class);

    Route::prefix('timesheets')->name('timesheets.')->group(function () {
        Route::get('/', [TimesheetController::class, 'index'])->name('index');
        Route::get('/bulk', [TimesheetController::class, 'bulk'])->name('bulk');
        Route::post('/bulk', [TimesheetController::class, 'storeBulk'])->name('bulk.store');
    });

    Route::resource('leaves', LeaveRequestController::class);

   Route::prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [DocumentController::class, 'index'])->name('index');
    Route::get('/create', [DocumentController::class, 'create'])->name('create');
    Route::post('/', [DocumentController::class, 'store'])->name('store');
    Route::get('/{document}', [DocumentController::class, 'show'])->name('show');
    Route::get('/{document}/pdf', [DocumentController::class, 'downloadPdf'])->name('pdf');
    Route::get('/{document}/preview', [DocumentController::class, 'previewPdf'])->name('preview');
    Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
});

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/timesheet', [ReportController::class, 'timesheet'])->name('timesheet');
    });

  Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::put('/', [SettingsController::class, 'update'])->name('update');
});

});

require __DIR__.'/auth.php';