<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #000; }
  .page { padding: 10mm 10mm; }

  .firm-header { font-size: 10px; font-weight: bold; margin-bottom: 6mm; }
  .firm-header div { font-weight: normal; font-size: 9px; }

  .main-table {
    width: 100%;
    border-collapse: collapse;
    border: 1.5px solid #000;
  }
  .main-table td, .main-table th {
    border: 1px solid #000;
    padding: 2mm 3mm;
    vertical-align: top;
  }

  .title-cell {
    text-align: center;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 1px;
    padding: 4mm 3mm 2mm;
  }

  .right-header {
    font-size: 9px;
    font-weight: bold;
    text-transform: uppercase;
  }

  .field-row {
    display: table;
    width: 100%;
    margin-bottom: 1.5mm;
  }
  .field-label {
    font-size: 9px;
    font-style: italic;
    display: inline;
  }
  .field-value {
    font-size: 10px;
    font-weight: bold;
    display: inline;
    margin-left: 2mm;
  }
  .field-value-lg {
    font-size: 12px;
    font-weight: bold;
  }

  .bottom-table {
    width: 100%;
    border-collapse: collapse;
    border-left: 1.5px solid #000;
    border-right: 1.5px solid #000;
    border-bottom: 1.5px solid #000;
  }
  .bottom-table td {
    border: 1px solid #000;
    padding: 1.5mm 3mm;
    font-size: 9px;
    vertical-align: top;
  }

  .semnatura-col {
    width: 18mm;
    border-right: 1px solid #000;
    text-align: center;
    vertical-align: middle;
  }
  .semnatura-rotit {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    font-size: 9px;
    font-weight: bold;
    letter-spacing: 2px;
    text-align: center;
  }

  .underline {
    border-bottom: 1px solid #000;
    display: inline-block;
    min-width: 30mm;
  }
  .spacer { height: 6mm; }
  .spacer-sm { height: 3mm; }
</style>
</head>
<body>
<div class="page">

  {{-- Header firmă --}}
  <div class="firm-header">
    {{ strtoupper($company->company_name ?? 'DENUMIRE FIRMĂ') }} / {{ $company->cui ?? '' }}
    <div>{{ strtoupper($company->address ?? '') }}, {{ strtoupper($company->city ?? '') }}</div>
  </div>

  {{-- Tabel principal cu două coloane --}}
  <table class="main-table">
    <tr>
      {{-- Coloana stânga --}}
      <td style="width:55%;border-right:1.5px solid #000;">

        <div class="title-cell">DISPOZITIE DE PLATA</div>

        <div style="margin-top:2mm;">
          <span class="field-label">Nr.</span>
          <span class="field-value-lg">{{ $document->document_number }}</span>
          <span class="field-label" style="margin-left:4mm;">din</span>
          <span class="field-value" style="margin-left:2mm;">{{ $document->issued_date->format('d F Y') }}</span>
        </div>

        <div class="spacer-sm"></div>

        <div>
          <span class="field-label">Numele si prenumele</span>
          <span class="field-value-lg" style="margin-left:2mm;">{{ strtoupper($employee->full_name) }}</span>
        </div>

        <div style="margin-top:1mm;">
          <span class="field-label">Functia (calitatea)</span>
          <span class="field-value" style="margin-left:2mm;">{{ strtoupper($employee->position->name ?? '—') }}</span>
        </div>

        <div style="margin-top:1mm;">
          <span class="field-label">Suma</span>
          <span class="field-value-lg" style="margin-left:2mm;">{{ number_format($data['suma'] ?? 0, 0, ',', '') }}</span>
          <span class="field-label" style="margin-left:2mm;">Lei, adica</span>
        </div>

        <div style="margin-top:1mm;font-weight:bold;font-size:10px;text-align:center;">
          {{ $data['suma_litere'] ?? '' }}
        </div>

        <div style="margin-top:1mm;">
          <span class="field-label">Scopul</span>
          <span class="field-value" style="margin-left:2mm;">{{ $data['scop'] ?? '—' }}</span>
        </div>

        <div class="spacer"></div>

      </td>

      {{-- Coloana dreapta --}}
      <td style="width:45%;">

        <div class="right-header">DATE SUPLIMENTARE PRIVIND BENEFICIARUL SUMEI:</div>

        <div style="margin-top:3mm;">
          <span class="field-label">Act de indentitate</span>
          <span class="field-value" style="margin-left:2mm;">CI</span>
          <span class="field-label" style="margin-left:3mm;">seria</span>
          <span class="field-value" style="margin-left:2mm;">{{ $employee->ci_series }}</span>
          <span class="field-label" style="margin-left:3mm;">nr</span>
          <span class="field-value" style="margin-left:2mm;">{{ $employee->ci_number }}</span>
        </div>

        <div style="margin-top:1mm;">
          <span class="field-label">Am primit suma</span>
          <span class="field-value-lg" style="margin-left:3mm;">{{ number_format($data['suma'] ?? 0, 0, ',', '') }}</span>
          <span class="field-label" style="margin-left:2mm;">Lei</span>
        </div>

        <div class="spacer"></div>

        <div style="margin-top:1mm;">
          <span class="field-label">Data</span>
          <span class="field-value" style="margin-left:2mm;">{{ $document->issued_date->format('d.m.Y') }}</span>
        </div>

        <div style="margin-top:1mm;">
          <span class="field-label">Semnatura</span>
          <span style="display:inline-block;border-bottom:1px solid #000;min-width:35mm;margin-left:2mm;">&nbsp;</span>
        </div>

        <div class="spacer"></div>

        <div style="margin-top:1mm;">
          <span class="field-label">Casier</span>
          <span style="display:inline-block;border-bottom:1px solid #000;min-width:40mm;margin-left:2mm;">&nbsp;</span>
        </div>

        <div class="spacer"></div>

        <div style="margin-top:1mm;">
          <span class="field-label">Am platit suma de</span>
          <span class="field-value-lg" style="margin-left:2mm;">{{ number_format($data['suma'] ?? 0, 0, ',', '') }}</span>
          <span class="field-label" style="margin-left:2mm;">Lei</span>
        </div>

        <div style="margin-top:1mm;">
          <span class="field-label">Data</span>
          <span class="field-value" style="margin-left:2mm;">{{ $document->issued_date->format('d.m.Y') }}</span>
          <span class="field-label" style="margin-left:8mm;">Semnatura</span>
          <span style="display:inline-block;border-bottom:1px solid #000;min-width:20mm;margin-left:2mm;">&nbsp;</span>
        </div>

        <div class="spacer"></div>

      </td>
    </tr>
  </table>

  {{-- Rândul de jos cu semnături --}}
  <table class="bottom-table">
    <tr>

      {{-- Coloana Semnatura rotită --}}
      <td style="width:10mm;border-right:1.5px solid #000;text-align:center;vertical-align:middle;padding:2mm;" rowspan="2">
        <div class="semnatura-rotit">Semnatura</div>
      </td>

      <td style="width:30%;">
        <div style="font-size:9px;">Conducatorul Unitatii</div>
        <div style="height:12mm;">&nbsp;</div>
      </td>

      <td style="width:30%;">
        <div style="font-size:9px;font-weight:bold;">VIZA DE CONTROL<br>FINANCIAR PREVENTIV</div>
        <div style="height:12mm;">&nbsp;</div>
      </td>

      <td style="width:30%;">
        <div style="font-size:9px;">Compartiment<br>financiar-contabil</div>
        <div style="height:12mm;">&nbsp;</div>
      </td>

    </tr>
  </table>

</div>
</body>
</html>