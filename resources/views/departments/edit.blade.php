<x-app-layout>
    <x-slot name="title">Editează — {{ $department->name }}</x-slot>

    <form method="POST" action="{{ route('departments.update', $department) }}">
        @csrf @method('PUT')
        <div style="max-width:500px;">
            <div class="card">
                <div class="card-header"><div class="card-title">Detalii Departament</div></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Nume Departament *</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name', $department->name) }}" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Descriere</label>
                        <textarea name="description" class="form-input" rows="3">{{ old('description', $department->description) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $department->is_active) ? 'checked' : '' }}>
                            <span class="form-label" style="margin:0">Departament Activ</span>
                        </label>
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:16px;">
                <button type="submit" class="btn btn-primary">Salvează</button>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </div>
    </form>
</x-app-layout>