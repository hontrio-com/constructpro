<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimesheetMonth extends Model
{
    protected $fillable = [
        'employee_id', 'year', 'month',
        'total_hours', 'total_working_days', 'total_absences', 'total_overtime',
        'status', 'locked_by', 'locked_at',
    ];

    protected $casts = [
        'locked_at'     => 'datetime',
        'total_hours'   => 'decimal:2',
        'total_overtime'=> 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }
}