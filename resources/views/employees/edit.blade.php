<x-app-layout>
    <x-slot name="title">Editează — {{ $employee->full_name }}</x-slot>

    <form method="POST" action="{{ route('employees.update', $employee) }}">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="card">
                    <div class="card-header"><div class="card-title">Date Personale</div></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Prenume *</label>
                                <input type="text" name="first_name" class="form-input" value="{{ old('first_name', $employee->first_name) }}" required>
                                @error('first_name')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nume *</label>
                                <input type="text" name="last_name" class="form-input" value="{{ old('last_name', $employee->last_name) }}" required>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">CNP *</label>
                                <input type="text" name="cnp" class="form-input" value="{{ old('cnp', $employee->cnp) }}" maxlength="13" required>
                                @error('cnp')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Telefon</label>
                                <input type="text" name="phone" class="form-input" value="{{ old('phone', $employee->phone) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email', $employee->email) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Adresă</label>
                            <input type="text" name="address" class="form-input" value="{{ old('address', $employee->address) }}">
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Oraș</label>
                                <input type="text" name="city" class="form-input" value="{{ old('city', $employee->city) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Județ</label>
                                <input type="text" name="county" class="form-input" value="{{ old('county', $employee->county) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><div class="card-title">Date Contract</div></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Data Angajării *</label>
                                <input type="date" name="hire_date" class="form-input" value="{{ old('hire_date', $employee->hire_date->format('Y-m-d')) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tip Contract *</label>
                                <select name="employment_type" class="form-input form-select" required>
                                    <option value="full_time" {{ old('employment_type', $employee->employment_type) === 'full_time' ? 'selected' : '' }}>Full Time</option>
                                    <option value="part_time" {{ old('employment_type', $employee->employment_type) === 'part_time' ? 'selected' : '' }}>Part Time</option>
                                    <option value="zilier" {{ old('employment_type', $employee->employment_type) === 'zilier' ? 'selected' : '' }}>Zilier</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Departament</label>
                                <select name="department_id" class="form-input form-select">
                                    <option value="">— Selectează —</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Funcție</label>
                                <select name="position_id" class="form-input form-select">
                                    <option value="">— Selectează —</option>
                                    @foreach($positions as $pos)
                                        <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Salariu Brut (RON)</label>
                                <input type="number" name="base_salary" class="form-input" value="{{ old('base_salary', $employee->base_salary) }}" step="0.01">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-input form-select" required>
                                    <option value="activ" {{ old('status', $employee->status) === 'activ' ? 'selected' : '' }}>Activ</option>
                                    <option value="suspendat" {{ old('status', $employee->status) === 'suspendat' ? 'selected' : '' }}>Suspendat</option>
                                    <option value="concediat" {{ old('status', $employee->status) === 'concediat' ? 'selected' : '' }}>Concediat</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Bancă</label>
                                <input type="text" name="bank_name" class="form-input" value="{{ old('bank_name', $employee->bank_name) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">IBAN</label>
                                <input type="text" name="iban" class="form-input" value="{{ old('iban', $employee->iban) }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div style="display:flex;flex-direction:column;gap:16px;">
                <div class="card">
                    <div class="card-header"><div class="card-title">Carte de Identitate</div></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Serie CI</label>
                                <input type="text" name="ci_series" class="form-input" value="{{ old('ci_series', $employee->ci_series) }}" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nr. CI</label>
                                <input type="text" name="ci_number" class="form-input" value="{{ old('ci_number', $employee->ci_number) }}" maxlength="10">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Eliberat de</label>
                            <input type="text" name="ci_issued_by" class="form-input" value="{{ old('ci_issued_by', $employee->ci_issued_by) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data Expirare CI</label>
                            <input type="date" name="ci_expiry_date" class="form-input" value="{{ old('ci_expiry_date', $employee->ci_expiry_date?->format('Y-m-d')) }}">
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">Salvează</button>
                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">Anulează</a>
                </div>
            </div>

        </div>
    </form>
</x-app-layout>