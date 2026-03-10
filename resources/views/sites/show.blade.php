<x-app-layout>
    <x-slot name="title">{{ $site->name }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('sites.edit', $site) }}" class="btn btn-secondary">Editează</a>
    </x-slot>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
        <div class="card">
            <div class="card-header"><div class="card-title">Angajați pe Șantier ({{ $site->employees->count() }})</div></div>
            @if($site->employees->isEmpty())
                <div class="empty-state" style="padding:24px">
                    <div class="empty-state-title">Niciun angajat alocat</div>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Angajat</th><th>Funcție</th><th>Rol pe Șantier</th><th>De la</th></tr></thead>
                        <tbody>
                            @foreach($site->employees as $emp)
                            <tr>
                                <td><a href="{{ route('employees.show', $emp) }}" style="font-weight:600;color:var(--gray-900);text-decoration:none;">{{ $emp->full_name }}</a></td>
                                <td>{{ $emp->position->name ?? '—' }}</td>
                                <td>{{ $emp->pivot->role_on_site ?? '—' }}</td>
                                <td style="color:var(--gray-400);font-size:12px">{{ $emp->pivot->assigned_from ?? '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header"><div class="card-title">Detalii</div></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
                <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Client</div><div style="font-weight:600">{{ $site->client_name ?? '—' }}</div></div>
                <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Locație</div><div>{{ $site->address ?? '—' }}, {{ $site->city }}</div></div>
                <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Perioadă</div><div>{{ $site->start_date?->format('d.m.Y') }} — {{ $site->estimated_end_date?->format('d.m.Y') ?? '?' }}</div></div>
                <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Manager</div><div>{{ $site->manager?->full_name ?? '—' }}</div></div>
                <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Status</div>
                    @if($site->status === 'activ') <span class="badge badge-green">Activ</span>
                    @elseif($site->status === 'planificat') <span class="badge badge-yellow">Planificat</span>
                    @elseif($site->status === 'finalizat') <span class="badge badge-blue">Finalizat</span>
                    @else <span class="badge badge-gray">Suspendat</span>
                    @endif
                </div>
                @if($site->notes)
                <div><div style="font-size:11.5px;color:var(--gray-400);margin-bottom:2px;">Note</div><div style="font-size:12.5px">{{ $site->notes }}</div></div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>