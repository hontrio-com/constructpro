<x-app-layout>
    <x-slot name="title">Raport Pontaj</x-slot>

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
        <form method="GET" style="display:flex;gap:8px;">
            <select name="month" class="form-input form-select" style="width:140px">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-input form-select" style="width:100px">
                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary">Filtrează</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Pontaj {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Angajat</th>
                        <th>Funcție</th>
                        <th>Zile Lucrate</th>
                        <th>Total Ore</th>
                        <th>Ore Suplimentare</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                    @php
                        $totalOre = $emp->timesheets->sum('hours_worked');
                        $zileLucrate = $emp->timesheets->whereNull('absence_type')->count();
                        $oreSuplimentare = $emp->timesheets->sum('overtime_hours');
                    @endphp
                    <tr>
                        <td style="font-weight:600">{{ $emp->full_name }}</td>
                        <td style="color:var(--gray-500)">{{ $emp->position->name ?? '—' }}</td>
                        <td>{{ $zileLucrate }}</td>
                        <td style="font-weight:600">{{ number_format($totalOre, 1) }}h</td>
                        <td>{{ $oreSuplimentare > 0 ? number_format($oreSuplimentare, 1).'h' : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>