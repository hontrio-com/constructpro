<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_type_id', 'employee_id', 'issued_by',
        'document_number', 'issued_date', 'data', 'pdf_path', 'status', 'notes',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'data'        => 'array',
    ];

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}