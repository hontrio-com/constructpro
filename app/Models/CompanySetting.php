<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'cui',
        'reg_com',
        'address',
        'city',
        'county',
        'contact_phone',
        'contact_email',
        'bank_name',
        'iban',
        'director_name',
        'hr_name',
        'logo_path',
    ];
}