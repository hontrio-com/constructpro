<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Employee;
use App\Services\DocumentService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct(protected DocumentService $service) {}

    public function index()
    {
        $documents = Document::with(['employee', 'documentType', 'issuedBy'])
                             ->orderBy('created_at', 'desc')
                             ->paginate(20);

        $types = DocumentType::where('is_active', true)->get();

        return view('documents.index', compact('documents', 'types'));
    }

    public function create(Request $request)
    {
        $employee = Employee::findOrFail($request->employee_id);
        $type     = DocumentType::where('code', $request->type)->firstOrFail();
        $company  = \App\Models\CompanySetting::first();

        return view('documents.create', compact('employee', 'type', 'company'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'   => 'required|exists:employees,id',
            'type_code'     => 'required|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $data     = $request->except(['_token', 'employee_id', 'type_code']);

        $document = $this->service->create(
            $request->type_code,
            $employee,
            $data,
            auth()->id()
        );

        return redirect()->route('documents.show', $document)
                         ->with('success', 'Document emis cu succes.');
    }

    public function show(Document $document)
    {
        $document->load(['employee', 'documentType', 'issuedBy']);
        return view('documents.show', compact('document'));
    }

    public function downloadPdf(Document $document)
    {
        $pdf = $this->service->generatePdf($document);

        return $pdf->download($document->document_number . '.pdf');
    }

    public function previewPdf(Document $document)
    {
        $pdf = $this->service->generatePdf($document);

        return $pdf->stream($document->document_number . '.pdf');
    }

    public function destroy(Document $document)
    {
        $document->update(['status' => 'cancelled']);
        return redirect()->route('documents.index')
                         ->with('success', 'Document anulat.');
    }
}