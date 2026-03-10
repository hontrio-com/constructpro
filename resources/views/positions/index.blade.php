<x-app-layout>
    <x-slot name="title">Funcții</x-slot>
    <x-slot name="actions">
        <a href="{{ route('positions.create') }}" class="btn btn-primary">+ Funcție Nouă</a>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $positions->count() }} funcții</div>
        </div>
        @if($positions->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">💼</div>
                <div class="empty-state-title">Nicio funcție adăugată</div>
                <a href="{{ route('positions.create') }}" class="btn btn-primary" style="margin-top:12px;display:inline-flex;">+ Funcție Nouă</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Funcție</th>
                            <th>Cod COR</th>
                            <th>Angajați</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($positions as $pos)
                        <tr>
                            <td style="font-weight:600;color:var(--gray-900)">{{ $pos->name }}</td>
                            <td style="color:var(--gray-400);font-size:12px;font-family:monospace">{{ $pos->cor_code ?? '—' }}</td>
                            <td><span class="badge badge-blue">{{ $pos->employees_count }} angajați</span></td>
                            <td>
                                @if($pos->is_active)
                                    <span class="badge badge-green">Activ</span>
                                @else
                                    <span class="badge badge-gray">Inactiv</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('positions.edit', $pos) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('positions.destroy', $pos) }}" onsubmit="return confirm('Ești sigur?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-secondary btn-sm" style="color:#dc2626">Șterge</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>