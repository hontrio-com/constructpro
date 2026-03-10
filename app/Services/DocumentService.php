<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\DocumentSequence;
use App\Models\Employee;
use App\Models\CompanySetting;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentService
{
    public function generateNumber(DocumentType $type): string
    {
        $year = date('Y');

        $sequence = DocumentSequence::firstOrCreate(
            ['document_type_id' => $type->id, 'year' => $year],
            ['last_number' => 0]
        );

        $sequence->increment('last_number');
        $sequence->refresh();

        return $type->prefix . '-' . $year . '-' . str_pad($sequence->last_number, 3, '0', STR_PAD_LEFT);
    }

    public function create(string $typeCode, Employee $employee, array $data, int $issuedBy): Document
    {
        $type = DocumentType::where('code', $typeCode)->firstOrFail();
        $number = $this->generateNumber($type);

        return Document::create([
            'document_type_id' => $type->id,
            'employee_id'      => $employee->id,
            'issued_by'        => $issuedBy,
            'document_number'  => $number,
            'issued_date'      => now()->toDateString(),
            'data'             => $data,
            'status'           => 'issued',
        ]);
    }

    public function generatePdf(Document $document): \Barryvdh\DomPDF\PDF
    {
        $document->load(['employee.position', 'employee.department', 'documentType', 'issuedBy']);
        $company = CompanySetting::first();

        $pdf = Pdf::loadView($document->documentType->template_view, [
            'document' => $document,
            'employee' => $document->employee,
            'company'  => $company,
            'data'     => $document->data,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }
}