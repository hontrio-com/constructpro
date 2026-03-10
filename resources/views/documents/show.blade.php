<x-app-layout>
    <x-slot name="title">{{ $document->document_number }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('documents.preview', $document) }}" target="_blank" class="btn btn-secondary">👁️ Preview PDF</a>
        <a href="{{ route('documents.pdf', $document) }}" class="btn btn-primary">⬇ Descarcă PDF</a>
    </x-slot>

    <div style="max-width:600px;">
        <div class="card">
            <div class="card-header">
                <div class="card-title">{{ $document->documentType->name }}</div>
                <span class="badge badge-green">{{ ucfirst($document->status) }}</span>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
                <div class="grid-2">
                    <div><div style="font-size:11.5px;color:var(--gray-400)">Nr. Document</div><div style="font-weight:700;font-size:16px;">{{ $document->document_number }}</div></div>
                    <div><div style="font-size:11.5px;color:var(--gray-400)">Data Emiterii</div><div style="font-weight:600">{{ $document->issued_date->format('d.m.Y') }}</div></div>
                    <div><div style="font-size:11.5px;color:var(--gray-400)">Angajat</div><div style="font-weight:600">{{ $document->employee->full_name }}</div></div>
                    <div><div style="font-size:11.5px;color:var(--gray-400)">Emis de</div><div>{{ $document->issuedBy->name ?? '—' }}</div></div>
                </div>

                <div class="divider"></div>

                <div>
                    <div style="font-size:12px;font-weight:600;color:var(--gray-600);margin-bottom:8px;">Date document</div>
                    @foreach($document->data ?? [] as $key => $value)
                        @if($value)
                        <div style="display:flex;gap:8px;margin-bottom:4px;font-size:13px;">
                            <span style="color:var(--gray-400);min-width:140px;">{{ ucfirst(str_replace('_', ' ', $key)) }}</span>
                            <span style="font-weight:500">{{ $value }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div style="display:flex;gap:8px;margin-top:16px;">
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">← Înapoi</a>
            <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Anulezi documentul?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-secondary" style="color:#dc2626">Anulează Document</button>
            </form>
        </div>
    </div>
</x-app-layout>