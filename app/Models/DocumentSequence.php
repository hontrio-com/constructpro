<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentSequence extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'document_type_id',
        'year',
        'last_number',
    ];

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }
}