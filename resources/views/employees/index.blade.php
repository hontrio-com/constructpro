<x-app-layout>
    <x-slot name="title">Angajați</x-slot>
    <x-slot name="actions">
        <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Angajat Nou</a>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $employees->total() }} angajați</div>
        </div>
        @if($employees->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">👷</div>
                <div class="empty-state-title">Niciun angajat adăugat</div>
                <div class="empty-state-desc">Adaugă primul angajat pentru a începe.</div>
                <a href="{{ route('employees.create') }}" class="btn btn-primary" style="margin-top:12px;display:inline-flex;">+ Angajat Nou</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Cod</th>
                            <th>Nume</th>
                            <th>Funcție</th>
                            <th>Departament</th>
                            <th>Tip</th>
                            <th>Salariu Brut</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                        <tr>
                            <td style="font-size:12px;color:var(--gray-400)">{{ $emp->employee_code }}</td>
                            <td>
                                <a href="{{ route('employees.show', $emp) }}" style="font-weight:600;color:var(--gray-900);text-decoration:none;">
                                    {{ $emp->full_name }}
                                </a>
                                @if($emp->isCiExpiringSoon())
                                    <span class="badge badge-red" style="margin-left:6px;font-size:10px">CI Expiră</span>
                                @endif
                            </td>
                            <td>{{ $emp->position->name ?? '—' }}</td>
                            <td>{{ $emp->department->name ?? '—' }}</td>
                            <td>
                                @if($emp->employment_type === 'full_time') <span class="badge badge-blue">Full Time</span>
                                @elseif($emp->employment_type === 'part_time') <span class="badge badge-yellow">Part Time</span>
                                @else <span class="badge badge-gray">Zilier</span>
                                @endif
                            </td>
                            <td>{{ number_format($emp->base_salary, 0, ',', '.') }} RON</td>
                            <td>
                                @if($emp->status === 'activ') <span class="badge badge-green">Activ</span>
                                @elseif($emp->status === 'suspendat') <span class="badge badge-yellow">Suspendat</span>
                                @else <span class="badge badge-red">Concediat</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('employees.show', $emp) }}" class="btn btn-secondary btn-sm">Vezi</a>
                                    <a href="{{ route('employees.edit', $emp) }}" class="btn btn-secondary btn-sm">Edit</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding:14px 18px;border-top:1px solid var(--gray-100)">
                {{ $employees->links() }}
            </div>
        @endif
    </div>
</x-app-layout>