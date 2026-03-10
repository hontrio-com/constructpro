<x-app-layout>
    <x-slot name="title">{{ $employee->full_name }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-secondary">Editează</a>
        <form method="POST" action="{{ route('employees.destroy', $employee) }}" style="display:inline;" onsubmit="return confirm('Ești sigur?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-secondary" style="color:#dc2626">Șterge</button>
        </form>
    </x-slot>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
        <div style="display:flex;flex-direction:column;gap:16px;">

            <div class="card">
                <div class="card-header"><div class="card-title">Date Personale</div></div>
                <div class="card-body">
                    <div class="grid-2" style="gap:12px;">
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Nume Complet</div><div style="font-weight:600">{{ $employee->full_name }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">CNP</div><div>{{ $employee->cnp }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Telefon</div><div>{{ $employee->phone ?? '—' }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Email</div><div>{{ $employee->email ?? '—' }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Adresă</div><div>{{ $employee->address ?? '—' }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Județ</div><div>{{ $employee->county ?? '—' }}</div></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><div class="card-title">Date Contract</div></div>
                <div class="card-body">
                    <div class="grid-2" style="gap:12px;">
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Cod Angajat</div><div style="font-weight:600">{{ $employee->employee_code }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Status</div>
                            @if($employee->status === 'activ') <span class="badge badge-green">Activ</span>
                            @elseif($employee->status === 'suspendat') <span class="badge badge-yellow">Suspendat</span>
                            @else <span class="badge badge-red">Concediat</span>
                            @endif
                        </div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Funcție</div><div>{{ $employee->position->name ?? '—' }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Departament</div><div>{{ $employee->department->name ?? '—' }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Data Angajării</div><div>{{ $employee->hire_date->format('d.m.Y') }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Tip Contract</div><div>{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Salariu Brut</div><div style="font-weight:600">{{ number_format($employee->base_salary, 0, ',', '.') }} RON</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">IBAN</div><div style="font-size:12px">{{ $employee->iban ?? '—' }}</div></div>
                    </div>
                </div>
            </div>

            {{-- Documente --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Documente ({{ $employee->documents->count() }})</div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a href="{{ route('documents.create', ['employee_id' => $employee->id, 'type' => 'DISP_PLATA']) }}" class="btn btn-secondary btn-sm">+ Disp. Plată</a>
                        <a href="{{ route('documents.create', ['employee_id' => $employee->id, 'type' => 'ORD_DEPLASARE']) }}" class="btn btn-secondary btn-sm">+ Ord. Deplasare</a>
                        <a href="{{ route('documents.create', ['employee_id' => $employee->id, 'type' => 'ADEVERINTA']) }}" class="btn btn-secondary btn-sm">+ Adeverință</a>
                    </div>
                </div>
                @if($employee->documents->isEmpty())
                    <div class="empty-state" style="padding:24px">
                        <div class="empty-state-icon">📄</div>
                        <div class="empty-state-title">Niciun document emis</div>
                        <div class="empty-state-desc">Folosește butoanele de mai sus pentru a emite un document.</div>
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nr. Document</th>
                                    <th>Tip</th>
                                    <th>Data</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employee->documents as $doc)
                                <tr>
                                    <td style="font-weight:600;font-size:12px">{{ $doc->document_number }}</td>
                                    <td><span class="badge badge-gray" style="font-size:10px">{{ $doc->documentType->name ?? '—' }}</span></td>
                                    <td style="font-size:12px;color:var(--gray-400)">{{ $doc->issued_date->format('d.m.Y') }}</td>
                                    <td>
                                        @if($doc->status === 'issued') <span class="badge badge-green">Emis</span>
                                        @elseif($doc->status === 'cancelled') <span class="badge badge-red">Anulat</span>
                                        @else <span class="badge badge-gray">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:6px;">
                                            <a href="{{ route('documents.show', $doc) }}" class="btn btn-secondary btn-sm">Vezi</a>
                                            <a href="{{ route('documents.pdf', $doc) }}" class="btn btn-secondary btn-sm">PDF</a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">

            <div class="card">
                <div class="card-header"><div class="card-title">Carte de Identitate</div></div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Serie / Număr</div><div style="font-weight:600">{{ $employee->ci_series }} {{ $employee->ci_number }}</div></div>
                        <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Eliberat de</div><div>{{ $employee->ci_issued_by ?? '—' }}</div></div>
                        <div>
                            <div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Expiră</div>
                            <div>
                                {{ $employee->ci_expiry_date ? $employee->ci_expiry_date->format('d.m.Y') : '—' }}
                                @if($employee->isCiExpiringSoon())
                                    <span class="badge badge-red" style="margin-left:6px">Expiră curând!</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><div class="card-title">Concedii</div></div>
                @if($employee->leaveRequests->isEmpty())
                    <div class="empty-state" style="padding:20px">
                        <div class="empty-state-title">Nicio cerere de concediu</div>
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Tip</th><th>Zile</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($employee->leaveRequests->take(5) as $leave)
                                <tr>
                                    <td style="font-size:12px">{{ $leave->type }}</td>
                                    <td style="font-weight:600">{{ $leave->days_count }}</td>
                                    <td>
                                        @if($leave->status === 'approved') <span class="badge badge-green">Aprobat</span>
                                        @elseif($leave->status === 'rejected') <span class="badge badge-red">Respins</span>
                                        @else <span class="badge badge-yellow">În așteptare</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>