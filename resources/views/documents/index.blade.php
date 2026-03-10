<x-app-layout>
    <x-slot name="title">Documente</x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Toate Documentele</div>
        </div>
        @if($documents->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">📄</div>
                <div class="empty-state-title">Niciun document emis</div>
                <div class="empty-state-desc">Documentele se emit din fișa fiecărui angajat.</div>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nr. Document</th>
                            <th>Tip</th>
                            <th>Angajat</th>
                            <th>Emis de</th>
                            <th>Data</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $doc)
                        <tr>
                            <td style="font-weight:600">{{ $doc->document_number }}</td>
                            <td><span class="badge badge-gray">{{ $doc->documentType->name ?? '—' }}</span></td>
                            <td>{{ $doc->employee->full_name ?? '—' }}</td>
                            <td style="color:var(--gray-400);font-size:12px">{{ $doc->issuedBy->name ?? '—' }}</td>
                            <td style="color:var(--gray-400);font-size:12px">{{ $doc->issued_date->format('d.m.Y') }}</td>
                            <td>
                                @if($doc->status === 'issued') <span class="badge badge-green">Emis</span>
                                @elseif($doc->status === 'cancelled') <span class="badge badge-red">Anulat</span>
                                @else <span class="badge badge-gray">Draft</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding:14px 18px;border-top:1px solid var(--gray-100)">
                {{ $documents->links() }}
            </div>
        @endif
    </div>
</x-app-layout>