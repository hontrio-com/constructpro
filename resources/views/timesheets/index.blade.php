<x-app-layout>
    <x-slot name="title">Pontaj Zilnic — {{ $today->format('d F Y') }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('timesheets.bulk') }}" class="btn btn-secondary">Pontaj Masă</a>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $employees->count() }} angajați activi</div>
        </div>
        @if($employees->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">⏱️</div>
                <div class="empty-state-title">Niciun angajat activ</div>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Angajat</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Ore Lucrate</th>
                            <th>Absență</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                        @php $ts = $timesheets->get($emp->id); @endphp
                        <tr>
                            <td>
                                <div style="font-weight:600">{{ $emp->full_name }}</div>
                                <div style="font-size:11.5px;color:var(--gray-400)">{{ $emp->position->name ?? '' }}</div>
                            </td>
                            <td>{{ $ts?->check_in ?? '—' }}</td>
                            <td>{{ $ts?->check_out ?? '—' }}</td>
                            <td>
                                @if($ts?->hours_worked)
                                    <span style="font-weight:600">{{ $ts->hours_worked }}h</span>
                                @else — @endif
                            </td>
                            <td>
                                @if($ts?->absence_type)
                                    <span class="badge badge-yellow">{{ $ts->absence_type }}</span>
                                @else — @endif
                            </td>
                            <td>
                                @if($ts)
                                    @if($ts->status === 'approved') <span class="badge badge-green">Aprobat</span>
                                    @else <span class="badge badge-gray">Draft</span>
                                    @endif
                                @else
                                    <span class="badge badge-red">Necompletat</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>