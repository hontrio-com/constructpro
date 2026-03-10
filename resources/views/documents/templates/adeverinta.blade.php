<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #000; }
  .page { padding: 25mm 20mm; }
  .header { text-align: center; margin-bottom: 10mm; }
  .company-name { font-size: 14px; font-weight: bold; }
  .company-details { font-size: 10px; color: #555; margin-top: 3px; }
  .title { font-size: 18px; font-weight: bold; text-align: center; margin: 10mm 0; text-transform: uppercase; letter-spacing: 3px; }
  .doc-number { text-align: center; font-size: 11px; margin-bottom: 10mm; color: #555; }
  .body-text { line-height: 2; text-align: justify; margin-bottom: 5mm; }
  .highlight { font-weight: bold; text-decoration: underline; }
  .purpose { margin: 8mm 0; font-style: italic; }
  .signatures { display: flex; justify-content: space-between; margin-top: 20mm; }
  .sig-box { text-align: center; min-width: 60mm; }
  .sig-line { border-top: 1px solid #000; margin-top: 20mm; padding-top: 2mm; font-size: 11px; }
  .stamp-area { width: 40mm; height: 40mm; border: 1px dashed #ccc; display: inline-block; margin-top: 5mm; text-align: center; line-height: 40mm; font-size: 10px; color: #ccc; }
</style>
</head>
<body>
<div class="page">

  <div class="header">
    <div class="company-name">{{ strtoupper($company->company_name ?? 'DENUMIRE FIRMĂ') }}</div>
    <div class="company-details">
      CUI: {{ $company->cui ?? '—' }} | Reg. Com.: {{ $company->reg_com ?? '—' }}<br>
      {{ $company->address ?? '' }}, {{ $company->city ?? '' }}, {{ $company->county ?? '' }}<br>
      Tel: {{ $company->contact_phone ?? '—' }} | Email: {{ $company->contact_email ?? '—' }}
    </div>
  </div>

  <div class="title">Adeverință</div>
  <div class="doc-number">Nr. {{ $document->document_number }} / {{ $document->issued_date->format('d.m.Y') }}</div>

  <div class="body-text">
    Prin prezenta, <span class="highlight">{{ strtoupper($company->company_name ?? '') }}</span>,
    cu sediul în {{ $company->address ?? '' }}, {{ $company->city ?? '' }},
    CUI {{ $company->cui ?? '' }}, certificăm că numitul(a)
    <span class="highlight">{{ strtoupper($employee->full_name) }}</span>,
    CNP <span class="highlight">{{ $employee->cnp }}</span>,
    este angajat(ă) al societății noastre în funcția de
    <span class="highlight">{{ strtoupper($employee->position->name ?? '—') }}</span>,
    cu contract de muncă cu normă
    <span class="highlight">{{ $employee->employment_type === 'full_time' ? 'întreagă' : 'parțială' }}</span>,
    începând cu data de <span class="highlight">{{ $employee->hire_date->format('d.m.Y') }}</span>.
  </div>

  @if(!empty($data['salariu_net']))
  <div class="body-text">
    Salariul net al acestuia/acesteia este de
    <span class="highlight">{{ number_format($data['salariu_net'], 0, ',', '.') }} RON</span>
    pe lună.
  </div>
  @endif

  <div class="purpose">
    Prezenta adeverință se eliberează pentru a servi la: <strong>{{ $data['scop'] ?? '—' }}</strong>
  </div>

  <div class="signatures">
    <div class="sig-box">
      <div class="stamp-area">Ștampilă</div>
      <div class="sig-line">Director General<br><strong>{{ $company->director_name ?? '' }}</strong></div>
    </div>
    <div class="sig-box">
      <div class="sig-line">Responsabil HR<br>{{ $document->issuedBy->name ?? '' }}</div>
    </div>
  </div>

</div>
</body>
</html>