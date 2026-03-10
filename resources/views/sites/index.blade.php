<x-app-layout>
    <x-slot name="title">Șantiere</x-slot>
    <x-slot name="actions">
        <a href="{{ route('sites.create') }}" class="btn btn-primary">+ Șantier Nou</a>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $sites->total() }} șantiere</div>
        </div>
        @if($sites->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">🏗️</div>
                <div class="empty-state-title">Niciun șantier adăugat</div>
                <a href="{{ route('sites.create') }}" class="btn btn-primary" style="margin-top:12px;display:inline-flex;">+ Șantier Nou</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nume</th>
                            <th>Client</th>
                            <th>Locație</th>
                            <th>Angajați</th>
                            <th>Perioadă</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sites as $site)
                        <tr>
                            <td>
                                <a href="{{ route('sites.show', $site) }}" style="font-weight:600;color:var(--gray-900);text-decoration:none;">{{ $site->name }}</a>
                            </td>
                            <td>{{ $site->client_name ?? '—' }}</td>
                            <td style="color:var(--gray-500)">{{ $site->city }}{{ $site->city && $site->county ? ', ' : '' }}{{ $site->county }}</td>
                            <td>{{ $site->employees_count }}</td>
                            <td style="font-size:12px;color:var(--gray-400)">
                                {{ $site->start_date?->format('d.m.Y') }} — {{ $site->estimated_end_date?->format('d.m.Y') ?? '?' }}
                            </td>
                            <td>
                                @if($site->status === 'activ') <span class="badge badge-green">Activ</span>
                                @elseif($site->status === 'planificat') <span class="badge badge-yellow">Planificat</span>
                                @elseif($site->status === 'finalizat') <span class="badge badge-blue">Finalizat</span>
                                @else <span class="badge badge-gray">Suspendat</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('sites.show', $site) }}" class="btn btn-secondary btn-sm">Vezi</a>
                                    <a href="{{ route('sites.edit', $site) }}" class="btn btn-secondary btn-sm">Edit</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding:14px 18px;border-top:1px solid var(--gray-100)">
                {{ $sites->links() }}
            </div>
        @endif
    </div>
</x-app-layout>