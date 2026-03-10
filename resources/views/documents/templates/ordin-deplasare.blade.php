<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #000; }
  .page { padding: 20mm 15mm; }
  .header { text-align: center; margin-bottom: 8mm; }
  .company-name { font-size: 13px; font-weight: bold; }
  .company-details { font-size: 10px; color: #555; margin-top: 2px; }
  .title { font-size: 16px; font-weight: bold; text-align: center; margin: 8mm 0 6mm; text-transform: uppercase; letter-spacing: 2px; }
  .doc-number { text-align: center; font-size: 11px; margin-bottom: 8mm; }
  .row { display: flex; margin-bottom: 3mm; align-items: baseline; }
  .label { min-width: 65mm; font-weight: bold; }
  .value { flex: 1; border-bottom: 1px solid #000; padding-bottom: 1px; }
  table { width: 100%; border-collapse: collapse; margin: 5mm 0; }
  td, th { border: 1px solid #000; padding: 2mm 3mm; font-size: 10px; }
  th { background: #f5f5f5; font-weight: bold; text-align: center; }
  .signatures { display: flex; justify-content: space-between; margin-top: 15mm; }
  .sig-box { text-align: center; min-width: 50mm; }
  .sig-line { border-top: 1px solid #000; margin-top: 15mm; padding-top: 2mm; font-size: 10px; }
</style>
</head>
<body>
<div class="page">

  <div class="header">
    <div class="company-name">{{ $company->company_name ?? 'DENUMIRE FIRMĂ' }}</div>
    <div class="company-details">CUI: {{ $company->cui ?? '—' }} | {{ $company->address ?? '' }}, {{ $company->city ?? '' }}</div>
  </div>

  <div class="title">Ordin de Deplasare</div>
  <div class="doc-number">
    Nr. <strong>{{ $document->document_number }}</strong>
    din data de <strong>{{ $document->issued_date->format('d.m.Y') }}</strong>
  </div>

  <div class="row">
    <span class="label">Salariat:</span>
    <span class="value"><strong>{{ $employee->full_name }}</strong></span>
  </div>
  <div class="row">
    <span class="label">Funcția:</span>
    <span class="value">{{ $employee->position->name ?? '—' }}</span>
  </div>
  <div class="row">
    <span class="label">Se deplasează la:</span>
    <span class="value">{{ $data['destinatie'] ?? '—' }}</span>
  </div>
  <div class="row">
    <span class="label">Scopul deplasării:</span>
    <span class="value">{{ $data['scop'] ?? '—' }}</span>
  </div>
  <div class="row">
    <span class="label">Mijloc de transport:</span>
    <span class="value">{{ $data['transport'] ?? '—' }}</span>
  </div>
  @if(!empty($data['nr_auto']))
  <div class="row">
    <span class="label">Nr. auto:</span>
    <span class="value">{{ $data['nr_auto'] }}</span>
  </div>
  @endif

  <table>
    <tr>
      <th>Data Plecare</th>
      <th>Data Întoarcere</th>
      <th>Nr. Zile</th>
      <th>Diurnă/zi (RON)</th>
      <th>Total Diurnă (RON)</th>
    </tr>
    <tr>
      <td style="text-align:center">{{ $data['data_plecare'] ?? '—' }}</td>
      <td style="text-align:center">{{ $data['data_intoarcere'] ?? '—' }}</td>
      <td style="text-align:center">{{ $data['nr_zile'] ?? '—' }}</td>
      <td style="text-align:center">{{ number_format($data['diurna_zi'] ?? 0, 2, ',', '.') }}</td>
      <td style="text-align:center"><strong>{{ number_format(($data['nr_zile'] ?? 0) * ($data['diurna_zi'] ?? 0), 2, ',', '.') }}</strong></td>
    </tr>
  </table>

  <div class="row">
    <span class="label">Avans acordat (RON):</span>
    <span class="value">{{ number_format($data['avans'] ?? 0, 2, ',', '.') }}</span>
  </div>

  <div class="signatures">
    <div class="sig-box">
      <div class="sig-line">Aprobat<br>{{ $company->director_name ?? '' }}</div>
    </div>
    <div class="sig-box">
      <div class="sig-line">Întocmit<br>{{ $document->issuedBy->name ?? '' }}</div>
    </div>
    <div class="sig-box">
      <div class="sig-line">Salariat<br>{{ $employee->full_name }}</div>
    </div>
  </div>

</div>
</body>
</html>