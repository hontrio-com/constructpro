<x-app-layout>
    <x-slot name="title">Editează Cerere Concediu</x-slot>

    <form method="POST" action="{{ route('leaves.update', $leave) }}">
        @csrf @method('PUT')
        <div style="max-width:600px;">
            <div class="card">
                <div class="card-header"><div class="card-title">{{ $leave->employee->full_name }}</div></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Tip Concediu *</label>
                        <select name="type" class="form-input form-select" required>
                            <option value="CO" {{ $leave->type === 'CO' ? 'selected' : '' }}>Concediu Odihnă</option>
                            <option value="CM" {{ $leave->type === 'CM' ? 'selected' : '' }}>Concediu Medical</option>
                            <option value="fara_plata" {{ $leave->type === 'fara_plata' ? 'selected' : '' }}>Fără Plată</option>
                            <option value="maternitate" {{ $leave->type === 'maternitate' ? 'selected' : '' }}>Maternitate</option>
                            <option value="paternitate" {{ $leave->type === 'paternitate' ? 'selected' : '' }}>Paternitate</option>
                        </select>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Data Start *</label>
                            <input type="date" name="start_date" class="form-input" value="{{ old('start_date', $leave->start_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data End *</label>
                            <input type="date" name="end_date" class="form-input" value="{{ old('end_date', $leave->end_date->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input form-select">
                            <option value="pending" {{ $leave->status === 'pending' ? 'selected' : '' }}>În așteptare</option>
                            <option value="approved" {{ $leave->status === 'approved' ? 'selected' : '' }}>Aprobat</option>
                            <option value="rejected" {{ $leave->status === 'rejected' ? 'selected' : '' }}>Respins</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Motiv</label>
                        <textarea name="reason" class="form-input" rows="3">{{ old('reason', $leave->reason) }}</textarea>
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:16px;">
                <button type="submit" class="btn btn-primary">Salvează</button>
                <a href="{{ route('leaves.index') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </div>
    </form>
</x-app-layout>