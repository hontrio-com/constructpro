<x-app-layout>
    <x-slot name="title">Pontaj Masă</x-slot>

    <form method="POST" action="{{ route('timesheets.bulk.store') }}">
        @csrf

        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
            <select name="month" class="form-input form-select" style="width:140px" onchange="this.form.submit()">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-input form-select" style="width:100px" onchange="this.form.submit()">
                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>

        <div class="card" style="overflow-x:auto;">
            <table style="min-width:800px;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="position:sticky;left:0;background:white;z-index:10;min-width:160px;padding:9px 16px;font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;border-bottom:1px solid var(--gray-100);">Angajat</th>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $date = \Carbon\Carbon::createFromDate($year, $month, $d);
                                $isWeekend = $date->isWeekend();
                            @endphp
                            <th style="text-align:center;padding:6px 4px;font-size:10px;min-width:36px;border-bottom:1px solid var(--gray-100);{{ $isWeekend ? 'color:var(--gray-300)' : 'color:var(--gray-500)' }}">
                                <div>{{ $d }}</div>
                                <div>{{ $date->format('D')[0] }}</div>
                            </th>
                        @endfor
                        <th style="padding:9px 16px;font-size:11px;font-weight:600;color:var(--gray-500);text-transform:uppercase;border-bottom:1px solid var(--gray-100);">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                    @php $empTs = $timesheets->get($emp->id, collect()); @endphp
                    <tr>
                        <td style="position:sticky;left:0;background:white;z-index:5;padding:8px 16px;border-bottom:1px solid var(--gray-100);font-weight:600;font-size:13px;">
                            {{ $emp->full_name }}
                        </td>
                        @php $totalOre = 0; @endphp
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $date = \Carbon\Carbon::createFromDate($year, $month, $d)->format('Y-m-d');
                                $ts = $empTs->firstWhere('date', $date);
                                $isWeekend = \Carbon\Carbon::parse($date)->isWeekend();
                                $totalOre += $ts?->hours_worked ?? 0;
                            @endphp
                            <td style="padding:3px;border-bottom:1px solid var(--gray-100);text-align:center;{{ $isWeekend ? 'background:var(--gray-50)' : '' }}">
                                @if($isWeekend)
                                    <span style="color:var(--gray-300);font-size:11px;">—</span>
                                @else
                                    <input
                                        type="number"
                                        name="pontaj[{{ $emp->id }}][{{ $date }}][hours_worked]"
                                        value="{{ $ts?->hours_worked ?? '' }}"
                                        min="0" max="24" step="0.5"
                                        style="width:34px;padding:3px 2px;border:1px solid var(--gray-200);border-radius:4px;font-size:11px;text-align:center;outline:none;"
                                        placeholder="—"
                                    >
                                @endif
                            </td>
                        @endfor
                        <td style="padding:8px 16px;border-bottom:1px solid var(--gray-100);font-weight:700;font-size:13px;">
                            {{ $totalOre }}h
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px;display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary">Salvează Pontaj</button>
            <a href="{{ route('timesheets.index') }}" class="btn btn-secondary">Anulează</a>
        </div>
    </form>
</x-app-layout>