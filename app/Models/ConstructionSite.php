<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConstructionSite extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'manager_id', 'name', 'address', 'city', 'county',
        'client_name', 'start_date', 'estimated_end_date', 'status', 'notes',
    ];

    protected $casts = [
        'start_date'          => 'date',
        'estimated_end_date'  => 'date',
    ];

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'construction_site_employee')
                    ->withPivot('role_on_site', 'assigned_from', 'assigned_until')
                    ->withTimestamps();
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class);
    }
}