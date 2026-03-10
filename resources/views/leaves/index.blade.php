<x-app-layout>
    <x-slot name="title">Concedii & Absențe</x-slot>
    <x-slot name="actions">
        <a href="{{ route('leaves.create') }}" class="btn btn-primary">+ Cerere Nouă</a>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $leaves->total() }} cereri</div>
        </div>
        @if($leaves->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">📅</div>
                <div class="empty-state-title">Nicio cerere de concediu</div>
                <a href="{{ route('leaves.create') }}" class="btn btn-primary" style="margin-top:12px;display:inline-flex;">+ Cerere Nouă</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Angajat</th>
                            <th>Tip</th>
                            <th>Perioadă</th>
                            <th>Zile</th>
                            <th>Status</th>
                            <th>Data Cererii</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaves as $leave)
                        <tr>
                            <td style="font-weight:600">{{ $leave->employee->full_name ?? '—' }}</td>
                            <td>
                                @php $types = ['CO'=>'Concediu Odihnă','CM'=>'Concediu Medical','fara_plata'=>'Fără Plată','maternitate'=>'Maternitate','paternitate'=>'Paternitate']; @endphp
                                <span class="badge badge-blue">{{ $types[$leave->type] ?? $leave->type }}</span>
                            </td>
                            <td style="font-size:12px">{{ $leave->start_date->format('d.m.Y') }} — {{ $leave->end_date->format('d.m.Y') }}</td>
                            <td style="font-weight:600">{{ $leave->days_count }}</td>
                            <td>
                                @if($leave->status === 'approved') <span class="badge badge-green">Aprobat</span>
                                @elseif($leave->status === 'rejected') <span class="badge badge-red">Respins</span>
                                @else <span class="badge badge-yellow">În așteptare</span>
                                @endif
                            </td>
                            <td style="color:var(--gray-400);font-size:12px">{{ $leave->created_at->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('leaves.edit', $leave) }}" class="btn btn-secondary btn-sm">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding:14px 18px;border-top:1px solid var(--gray-100)">
                {{ $leaves->links() }}
            </div>
        @endif
    </div>
</x-app-layout>