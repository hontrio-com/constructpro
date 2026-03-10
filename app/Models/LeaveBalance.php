<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    protected $fillable = [
        'employee_id', 'year', 'total_days_co', 'used_days_co', 'carried_over_days',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}