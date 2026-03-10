<x-app-layout>
    <x-slot name="title">Funcție Nouă</x-slot>

    <form method="POST" action="{{ route('positions.store') }}">
        @csrf
        <div style="max-width:500px;">
            <div class="card">
                <div class="card-header"><div class="card-title">Detalii Funcție</div></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Denumire Funcție *</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name') }}" required placeholder="ex: Zidar, Electrician, Inginer">
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cod COR</label>
                        <input type="text" name="cor_code" class="form-input" value="{{ old('cor_code') }}" placeholder="ex: 711101">
                        <div style="font-size:11.5px;color:var(--gray-400);margin-top:4px;">Clasificarea Ocupațiilor din România</div>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span class="form-label" style="margin:0">Funcție Activă</span>
                        </label>
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:16px;">
                <button type="submit" class="btn btn-primary">Salvează</button>
                <a href="{{ route('positions.index') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </div>
    </form>
</x-app-layout>