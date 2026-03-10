<x-app-layout>
    <x-slot name="title">Cerere Concediu Nouă</x-slot>

    <form method="POST" action="{{ route('leaves.store') }}">
        @csrf
        <div style="max-width:600px;">
            <div class="card">
                <div class="card-header"><div class="card-title">Detalii Cerere</div></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Angajat *</label>
                        <select name="employee_id" class="form-input form-select" required>
                            <option value="">— Selectează angajat —</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tip Concediu *</label>
                        <select name="type" class="form-input form-select" required>
                            <option value="CO">Concediu Odihnă</option>
                            <option value="CM">Concediu Medical</option>
                            <option value="fara_plata">Fără Plată</option>
                            <option value="maternitate">Maternitate</option>
                            <option value="paternitate">Paternitate</option>
                        </select>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Data Start *</label>
                            <input type="date" name="start_date" class="form-input" value="{{ old('start_date') }}" required>
                            @error('start_date')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data End *</label>
                            <input type="date" name="end_date" class="form-input" value="{{ old('end_date') }}" required>
                            @error('end_date')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Motiv</label>
                        <textarea name="reason" class="form-input" rows="3">{{ old('reason') }}</textarea>
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:16px;">
                <button type="submit" class="btn btn-primary">Salvează Cererea</button>
                <a href="{{ route('leaves.index') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </div>
    </form>
</x-app-layout>