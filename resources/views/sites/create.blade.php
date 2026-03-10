<x-app-layout>
    <x-slot name="title">Șantier Nou</x-slot>

    <form method="POST" action="{{ route('sites.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">
            <div class="card">
                <div class="card-header"><div class="card-title">Detalii Șantier</div></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Nume Șantier *</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Client</label>
                        <input type="text" name="client_name" class="form-input" value="{{ old('client_name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adresă</label>
                        <input type="text" name="address" class="form-input" value="{{ old('address') }}">
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Oraș</label>
                            <input type="text" name="city" class="form-input" value="{{ old('city') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Județ</label>
                            <input type="text" name="county" class="form-input" value="{{ old('county') }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Data Start</label>
                            <input type="date" name="start_date" class="form-input" value="{{ old('start_date') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data Estimată Finalizare</label>
                            <input type="date" name="estimated_end_date" class="form-input" value="{{ old('estimated_end_date') }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-input form-select" required>
                                <option value="planificat">Planificat</option>
                                <option value="activ">Activ</option>
                                <option value="finalizat">Finalizat</option>
                                <option value="suspendat">Suspendat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Manager Șantier</label>
                            <select name="manager_id" class="form-input form-select">
                                <option value="">— Selectează —</option>
                                @foreach($managers as $mgr)
                                    <option value="{{ $mgr->id }}">{{ $mgr->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Note</label>
                        <textarea name="notes" class="form-input" rows="3">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="submit" class="btn btn-primary" style="justify-content:center;">Salvează Șantier</button>
                <a href="{{ route('sites.index') }}" class="btn btn-secondary" style="justify-content:center;">Anulează</a>
            </div>
        </div>
    </form>
</x-app-layout>