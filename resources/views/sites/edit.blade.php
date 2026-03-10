<x-app-layout>
    <x-slot name="title">Editează — {{ $site->name }}</x-slot>

    <form method="POST" action="{{ route('sites.update', $site) }}">
        @csrf @method('PUT')
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">
            <div class="card">
                <div class="card-header"><div class="card-title">Detalii Șantier</div></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Nume Șantier *</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name', $site->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <input type="text" name="client_name" class="form-input" value="{{ old('client_name', $site->client_name) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adresă</label>
                        <input type="text" name="address" class="form-input" value="{{ old('address', $site->address) }}">
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Oraș</label>
                            <input type="text" name="city" class="form-input" value="{{ old('city', $site->city) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Județ</label>
                            <input type="text" name="county" class="form-input" value="{{ old('county', $site->county) }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Data Start</label>
                            <input type="date" name="start_date" class="form-input" value="{{ old('start_date', $site->start_date?->format('Y-m-d')) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data Estimată Finalizare</label>
                            <input type="date" name="estimated_end_date" class="form-input" value="{{ old('estimated_end_date', $site->estimated_end_date?->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-input form-select" required>
                                <option value="planificat" {{ old('status', $site->status) === 'planificat' ? 'selected' : '' }}>Planificat</option>
                                <option value="activ" {{ old('status', $site->status) === 'activ' ? 'selected' : '' }}>Activ</option>
                                <option value="finalizat" {{ old('status', $site->status) === 'finalizat' ? 'selected' : '' }}>Finalizat</option>
                                <option value="suspendat" {{ old('status', $site->status) === 'suspendat' ? 'selected' : '' }}>Suspendat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Manager Șantier</label>
                            <select name="manager_id" class="form-input form-select">
                                <option value="">— Selectează —</option>
                                @foreach($managers as $mgr)
                                    <option value="{{ $mgr->id }}" {{ old('manager_id', $site->manager_id) == $mgr->id ? 'selected' : '' }}>{{ $mgr->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Note</label>
                        <textarea name="notes" class="form-input" rows="3">{{ old('notes', $site->notes) }}</textarea>
                    </div>
                </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="submit" class="btn btn-primary" style="justify-content:center;">Salvează</button>
                <a href="{{ route('sites.show', $site) }}" class="btn btn-secondary" style="justify-content:center;">Anulează</a>
            </div>
        </div>
    </form>
</x-app-layout>