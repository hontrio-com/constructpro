<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    protected $fillable = [
        'employee_id', 'construction_site_id', 'date',
        'check_in', 'check_out', 'hours_worked', 'overtime_hours',
        'absence_type', 'notes', 'status', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'date'         => 'date',
        'hours_worked' => 'decimal:2',
        'overtime_hours'=> 'decimal:2',
        'approved_at'  => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if ($model->check_in && $model->check_out) {
                $in    = \Carbon\Carbon::parse($model->check_in);
                $out   = \Carbon\Carbon::parse($model->check_out);
                $hours = $in->diffInMinutes($out) / 60;
                $model->hours_worked   = round($hours, 2);
                $model->overtime_hours = max(0, round($hours - 8, 2));
            }
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function site()
    {
        return $this->belongsTo(ConstructionSite::class, 'construction_site_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}