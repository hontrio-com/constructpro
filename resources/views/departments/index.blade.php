<x-app-layout>
    <x-slot name="title">Departamente</x-slot>
    <x-slot name="actions">
        <a href="{{ route('departments.create') }}" class="btn btn-primary">+ Departament Nou</a>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $departments->count() }} departamente</div>
        </div>
        @if($departments->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">🏢</div>
                <div class="empty-state-title">Niciun departament</div>
                <div class="empty-state-desc">Adaugă departamente pentru a organiza angajații.</div>
                <a href="{{ route('departments.create') }}" class="btn btn-primary" style="margin-top:12px;display:inline-flex;">+ Departament Nou</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nume</th>
                            <th>Descriere</th>
                            <th>Angajați</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $dept)
                        <tr>
                            <td style="font-weight:600;color:var(--gray-900)">{{ $dept->name }}</td>
                            <td style="color:var(--gray-500)">{{ $dept->description ?? '—' }}</td>
                            <td>
                                <span class="badge badge-blue">{{ $dept->employees_count }} angajați</span>
                            </td>
                            <td>
                                @if($dept->is_active)
                                    <span class="badge badge-green">Activ</span>
                                @else
                                    <span class="badge badge-gray">Inactiv</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('departments.edit', $dept) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('departments.destroy', $dept) }}" onsubmit="return confirm('Ești sigur?')">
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