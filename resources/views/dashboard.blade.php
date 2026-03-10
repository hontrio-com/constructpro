<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Angajați</div>
            <div class="stat-value">{{ $totalEmployees }}</div>
            <div class="stat-sub">angajați activi</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pontați Azi</div>
            <div class="stat-value">{{ $pontatiAzi }}</div>
            <div class="stat-sub">{{ \Carbon\Carbon::today()->format('d M Y') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Documente Luna</div>
            <div class="stat-value">{{ $documenteLuna }}</div>
            <div class="stat-sub">{{ \Carbon\Carbon::now()->format('F Y') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">CI Expirate / Expirând</div>
            <div class="stat-value" style="{{ $ciExpirate > 0 ? 'color:#dc2626' : '' }}">{{ $ciExpirate }}</div>
            <div class="stat-sub">în următoarele 30 zile</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;">

        <div class="card">
            <div class="card-header">
                <div class="card-title">Angajați Recenți</div>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Vezi toți</a>
            </div>
            @if($angajati->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">👷</div>
                    <div class="empty-state-title">Niciun angajat</div>
                    <div class="empty-state-desc">Adaugă primul angajat pentru a începe.</div>
                    <a href="{{ route('employees.create') }}" class="btn btn-primary" style="margin-top:12px;display:inline-flex;">+ Angajat Nou</a>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Angajat</th>
                                <th>Funcție</th>
                                <th>Tip Contract</th>
                                <th>Status</th>
                                <th>Data Angajării</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($angajati as $emp)
                            <tr>
                                <td>
                                    <div style="font-weight:600;color:var(--gray-900)">{{ $emp->full_name }}</div>
                                    <div style="font-size:11.5px;color:var(--gray-400)">{{ $emp->employee_code }}</div>
                                </td>
                                <td>{{ $emp->position->name ?? '—' }}</td>
                                <td>
                                    @if($emp->employment_type === 'full_time') <span class="badge badge-blue">Full Time</span>
                                    @elseif($emp->employment_type === 'part_time') <span class="badge badge-yellow">Part Time</span>
                                    @else <span class="badge badge-gray">Zilier</span>
                                    @endif
                                </td>
                                <td>
                                    @if($emp->status === 'activ') <span class="badge badge-green">Activ</span>
                                    @elseif($emp->status === 'suspendat') <span class="badge badge-yellow">Suspendat</span>
                                    @else <span class="badge badge-red">Concediat</span>
                                    @endif
                                </td>
                                <td style="color:var(--gray-500)">{{ $emp->hire_date->format('d.m.Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Documente Recente</div>
                    <a href="{{ route('documents.index') }}" class="btn btn-secondary btn-sm">Vezi toate</a>
                </div>
                @if($documente->isEmpty())
                    <div class="empty-state" style="padding:24px">
                        <div class="empty-state-title">Niciun document</div>
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th>Nr.</th><th>Tip</th><th>Angajat</th></tr>
                            </thead>
                            <tbody>
                                @foreach($documente as $doc)
                                <tr>
                                    <td style="font-weight:600;font-size:12px">{{ $doc->document_number }}</td>
                                    <td><span class="badge badge-gray" style="font-size:10px">{{ $doc->documentType->name ?? '—' }}</span></td>
                                    <td style="font-size:12px">{{ $doc->employee->full_name ?? '—' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Acțiuni Rapide</div>
                </div>
                <div style="padding:12px;display:flex;flex-direction:column;gap:6px;">
                    <a href="{{ route('employees.create') }}" class="btn btn-secondary" style="justify-content:flex-start">👷 Angajat Nou</a>
                    <a href="{{ route('timesheets.bulk') }}" class="btn btn-secondary" style="justify-content:flex-start">⏱️ Completează Pontaj</a>
                    <a href="{{ route('leaves.create') }}" class="btn btn-secondary" style="justify-content:flex-start">📅 Cerere Concediu</a>
                    <a href="{{ route('sites.create') }}" class="btn btn-secondary" style="justify-content:flex-start">🏗️ Șantier Nou</a>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>