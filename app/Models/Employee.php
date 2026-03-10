<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'department_id', 'position_id', 'employee_code',
        'first_name', 'last_name', 'cnp', 'birth_date', 'birth_place',
        'address', 'city', 'county', 'phone', 'email', 'photo_path',
        'contract_number', 'contract_date', 'employment_type',
        'hire_date', 'termination_date', 'status',
        'base_salary', 'hourly_rate', 'bank_name', 'iban', 'meal_tickets',
        'ci_series', 'ci_number', 'ci_issued_by', 'ci_issued_date', 'ci_expiry_date',
    ];

    protected $casts = [
        'birth_date'      => 'date',
        'contract_date'   => 'date',
        'hire_date'       => 'date',
        'termination_date'=> 'date',
        'ci_issued_date'  => 'date',
        'ci_expiry_date'  => 'date',
        'base_salary'     => 'decimal:2',
        'hourly_rate'     => 'decimal:2',
        'meal_tickets'    => 'boolean',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function constructionSites()
    {
        return $this->belongsToMany(ConstructionSite::class, 'construction_site_employee')
                    ->withPivot('role_on_site', 'assigned_from', 'assigned_until')
                    ->withTimestamps();
    }

    public static function generateCode(): string
    {
        $last = static::withTrashed()->orderBy('id', 'desc')->first();
        $number = $last ? (intval(substr($last->employee_code, 4)) + 1) : 1;
        return 'EMP-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function isCiExpiringSoon(): bool
    {
        return $this->ci_expiry_date && $this->ci_expiry_date->diffInDays(now()) <= 30;
    }
}