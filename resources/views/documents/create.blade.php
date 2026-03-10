<x-app-layout>
    <x-slot name="title">Document Nou — {{ $type->name }}</x-slot>

    <form method="POST" action="{{ route('documents.store') }}">
        @csrf
        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
        <input type="hidden" name="type_code" value="{{ $type->code }}">

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

            <div style="display:flex;flex-direction:column;gap:16px;">

                {{-- Date angajat (readonly) --}}
                <div class="card">
                    <div class="card-header"><div class="card-title">Angajat</div></div>
                    <div class="card-body">
                        <div class="grid-2" style="gap:10px;">
                            <div><div style="font-size:11.5px;color:var(--gray-400)">Nume</div><div style="font-weight:600">{{ $employee->full_name }}</div></div>
                            <div><div style="font-size:11.5px;color:var(--gray-400)">CNP</div><div>{{ $employee->cnp }}</div></div>
                            <div><div style="font-size:11.5px;color:var(--gray-400)">Funcție</div><div>{{ $employee->position->name ?? '—' }}</div></div>
                            <div><div style="font-size:11.5px;color:var(--gray-400)">Salariu Brut</div><div>{{ number_format($employee->base_salary, 0, ',', '.') }} RON</div></div>
                        </div>
                    </div>
                </div>

                {{-- Câmpuri specifice tipului de document --}}
                @if($type->code === 'DISP_PLATA')
                    <div class="card">
                        <div class="card-header"><div class="card-title">Detalii Dispoziție de Plată</div></div>
                        <div class="card-body">
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Suma (RON) *</label>
                                    <input type="number" name="suma" class="form-input" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Suma în litere *</label>
                                    <input type="text" name="suma_litere" class="form-input" required placeholder="ex: Una mie două sute RON">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Scopul plății *</label>
                                <input type="text" name="scop" class="form-input" required placeholder="ex: Avans salariu, deplasare, etc.">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Document justificativ</label>
                                <input type="text" name="document_justificativ" class="form-input" placeholder="ex: Stat de plată nr. ...">
                            </div>
                        </div>
                    </div>

                @elseif($type->code === 'ORD_DEPLASARE')
                    <div class="card">
                        <div class="card-header"><div class="card-title">Detalii Ordin de Deplasare</div></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Destinație *</label>
                                <input type="text" name="destinatie" class="form-input" required placeholder="ex: București, str. ...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Scopul deplasării *</label>
                                <input type="text" name="scop" class="form-input" required>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Data Plecare *</label>
                                    <input type="date" name="data_plecare" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Data Întoarcere *</label>
                                    <input type="date" name="data_intoarcere" class="form-input" required>
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Nr. Zile *</label>
                                    <input type="number" name="nr_zile" class="form-input" required min="1">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Diurnă/zi (RON)</label>
                                    <input type="number" name="diurna_zi" class="form-input" step="0.01" value="35">
                                </div>
                            </div>
                            <div class="grid-2">
                                <div class="form-group">
                                    <label class="form-label">Mijloc Transport *</label>
                                    <select name="transport" class="form-input form-select">
                                        <option value="Auto propriu">Auto propriu</option>
                                        <option value="Auto firmă">Auto firmă</option>
                                        <option value="Tren">Tren</option>
                                        <option value="Autocar">Autocar</option>
                                        <option value="Avion">Avion</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nr. Auto</label>
                                    <input type="text" name="nr_auto" class="form-input" placeholder="ex: GJ-01-ABC">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Avans acordat (RON)</label>
                                <input type="number" name="avans" class="form-input" step="0.01" value="0">
                            </div>
                        </div>
                    </div>

                @elseif($type->code === 'ADEVERINTA')
                    <div class="card">
                        <div class="card-header"><div class="card-title">Detalii Adeverință</div></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Scopul adeverinței *</label>
                                <input type="text" name="scop" class="form-input" required placeholder="ex: Obținere credit bancar, prezentare la ...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Include salariu net</label>
                                <input type="number" name="salariu_net" class="form-input" step="0.01" placeholder="Lasă gol dacă nu se include">
                            </div>
                        </div>
                    </div>
                @endif

            </div>

            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="card">
                    <div class="card-header"><div class="card-title">{{ $type->name }}</div></div>
                    <div class="card-body">
                        <div style="font-size:12px;color:var(--gray-500);margin-bottom:12px;">
                            Documentul va fi generat automat cu număr de serie și datat cu ziua de azi.
                        </div>
                        <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:8px;padding:12px;font-size:12px;">
                            <div style="color:var(--gray-400);margin-bottom:4px;">Prefix serie</div>
                            <div style="font-weight:700;font-size:16px;">{{ $type->prefix }}-{{ date('Y') }}-XXX</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="justify-content:center;">
                    Emite Document & Generează PDF
                </button>
                <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary" style="justify-content:center;">
                    Anulează
                </a>
            </div>

        </div>
    </form>
</x-app-layout>