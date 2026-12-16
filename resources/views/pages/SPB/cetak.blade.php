@php
  $requestedSize = strtolower(trim((string) request()->query('size', 'a4')));
  $defaultPrintSize = in_array($requestedSize, ['a4', 'a5', 'a6'], true) ? $requestedSize : 'a4';
  $requestedOrient = strtolower(trim((string) request()->query('orientation', 'portrait')));
  $defaultOrientation = in_array($requestedOrient, ['portrait', 'landscape'], true) ? $requestedOrient : 'portrait';

  $signerName = !empty($spb->nama_penandatangan)
      ? $spb->nama_penandatangan
      : ($spb->nama_spb == 1 ? (auth()->user()->nama ?? 'Admin') : 'Oky Irawan');

  $signerUser = null;
  if (!empty($signerName)) {
      $signerUser = \App\Models\User::whereRaw('LOWER(TRIM(nama)) = ?', [strtolower(trim($signerName))])->first()
          ?? \App\Models\User::where('nama', 'LIKE', '%' . trim($signerName) . '%')->first();
  }
  $spbSignatureUrl = \App\Models\User::resolveSignatureUrl(
      $signerUser->tanda_tangan ?? null,
      $signerUser->id ?? null,
      $signerName
  );

  $spbNomor = 'SPB-' . str_pad((string) ($spb->id ?? 0), 4, '0', STR_PAD_LEFT);
  $tanggalFormatted = $formatTanggal ?? ($spb->tanggal_spb_formatted ?? now()->locale('id')->translatedFormat('d F Y'));
  $tanggalInput = $spb->tanggal_spb_input ?? now()->format('Y-m-d');

  $storeKota = $storeInfo['kota'] ?? 'Medan';
  $storeAlamat = $storeInfo['alamat'] ?? 'Jl. Setia Budi Komp. Setia Budi Point No. D-10, Kota Medan 20132';
  $storeWa = $storeInfo['whatsapp'] ?? '0817 0769 999';

  $pageTitle = 'Surat Pengantar Barang (' . $spbNomor . ') - ' . ($spb->customer ?? '');
  $ogDesc = $spbNomor . ' | Dikirim kepada: ' . ($spb->customer ?? '-')
      . (!empty($spb->perusahaan) && $spb->perusahaan !== '-' ? ' (' . $spb->perusahaan . ')' : '')
      . ' | ' . $storeKota . ', ' . $tanggalFormatted . ' - IBEKAMI.ID';
  $pdfFileName = $spbNomor . '-' . \Illuminate\Support\Str::slug($spb->customer ?: 'IBEKAMI') . '.pdf';

  $initPageSizeCss = match ($defaultPrintSize) {
      'a6' => $defaultOrientation === 'landscape' ? '148mm 105mm' : '105mm 148mm',
      'a5' => 'A5 ' . $defaultOrientation,
      default => 'A4 ' . $defaultOrientation,
  };
  $initPageBottomMargin = match ($defaultPrintSize) {
      'a6' => '4mm',
      'a5' => '5mm',
      default => '6mm',
  };
  $initPageRightPad = match ($defaultPrintSize) {
      'a6' => '4.5mm',
      'a5' => '6.5mm',
      default => '9mm',
  };
  $initPageNumSize = match ($defaultPrintSize) {
      'a6' => '6.5pt',
      'a5' => '7.5pt',
      default => '8.5pt',
  };
@endphp
<!doctype html>
<html lang="id" class="print-{{ $defaultPrintSize }} orient-{{ $defaultOrientation }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $ogDesc }}">

  <!-- Open Graph / WhatsApp Link Preview -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="IBEKAMI.ID">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $ogDesc }}">
  <meta property="og:image" content="{{ asset('images/Ibekami.png') }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta name="twitter:card" content="summary">

  <link rel="shortcut icon" href="{{ asset('images/Ibekami.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Dynamic @page size, orientation & bottom-right page indicator (1/3, 2/3, 3/3) -->
  <style id="dynamic-page-style">
    @page {
      size: {{ $initPageSizeCss }};
      margin: 0 0 {{ $initPageBottomMargin }} 0;
      @bottom-right {
        content: counter(page) "/" counter(pages);
        font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: {{ $initPageNumSize }};
        font-weight: 600;
        color: #6B7280;
        padding-right: {{ $initPageRightPad }};
        vertical-align: middle;
      }
    }
  </style>

  <style>
    :root {
      --paper-w: 210mm;
      --paper-h: 297mm;
      --spb-scale: 1;
      --spb-fit: 1;
      --safe-pad-x: 9mm;
      --safe-pad-y: 8mm;
      --page-margin-bottom: 6mm;
    }

    /* Paper size + orientation dimensions & base scale */
    html.print-a4.orient-portrait { --paper-w: 210mm; --paper-h: 297mm; --spb-scale: 1; --safe-pad-x: 9mm; --safe-pad-y: 8mm; --page-margin-bottom: 6mm; }
    html.print-a4.orient-landscape { --paper-w: 297mm; --paper-h: 210mm; --spb-scale: 0.96; --safe-pad-x: 9mm; --safe-pad-y: 7mm; --page-margin-bottom: 6mm; }
    html.print-a5.orient-portrait { --paper-w: 148mm; --paper-h: 210mm; --spb-scale: 0.72; --safe-pad-x: 6.5mm; --safe-pad-y: 6mm; --page-margin-bottom: 5mm; }
    html.print-a5.orient-landscape { --paper-w: 210mm; --paper-h: 148mm; --spb-scale: 0.70; --safe-pad-x: 6.5mm; --safe-pad-y: 5.5mm; --page-margin-bottom: 5mm; }
    html.print-a6.orient-portrait { --paper-w: 105mm; --paper-h: 148mm; --spb-scale: 0.52; --safe-pad-x: 4.5mm; --safe-pad-y: 4.5mm; --page-margin-bottom: 4mm; }
    html.print-a6.orient-landscape { --paper-w: 148mm; --paper-h: 105mm; --spb-scale: 0.50; --safe-pad-x: 4.5mm; --safe-pad-y: 4mm; --page-margin-bottom: 4mm; }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html {
      width: 100%;
      max-width: 100%;
      overflow-x: clip;
    }

    body {
      margin: 0;
      padding: 20px 16px 32px 16px;
      background: #F1F5F9;
      color: #1C1917;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* Screen Preview Container (matches Invoice sheet cleanly) */
    .paper-stage {
      width: 100%;
      max-width: 860px;
      margin: 0 auto;
    }

    /* ADAPTIVE SHEET: full-width crisp card on screen like Invoice; exact paper dimensions on print */
    .spb-sheet {
      position: relative;
      width: 100%;
      max-width: 860px;
      min-height: 0;
      margin: 0 auto;
      background: #FFFFFF;
      border-radius: 8px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      font-size: 13px;
      line-height: 1.45;
    }

    .spb-sheet.is-multipage {
      height: auto !important;
      min-height: var(--paper-h);
      display: block !important;
      overflow: visible !important;
    }
    .spb-sheet.is-multipage .spb-body {
      display: block !important;
      flex: none !important;
    }
    .spb-sheet.is-multipage .spb-table-wrap {
      flex: none !important;
      height: auto !important;
      overflow: visible !important;
    }

    /* HEADER (full-bleed top-right orange banner identical to Invoice) */
    .spb-header {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: stretch;
      flex-shrink: 0;
      min-height: 5.4em;
    }
    .spb-brand-box {
      width: 15.5em;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 0.6em 0.9em 0.5em 1.1em;
      background: #FFFFFF;
    }
    .spb-brand-logo {
      height: 3.1em;
      width: auto;
      object-fit: contain;
    }
    .spb-brand-text {
      margin-top: 0.2em;
      font-size: 0.82em;
      font-weight: 800;
      letter-spacing: 0.04em;
      line-height: 1.2;
      text-align: center;
      color: #111827;
    }
    .spb-brand-tagline {
      margin-top: 0.18em;
      font-size: 0.58em;
      font-weight: 600;
      letter-spacing: 0.005em;
      line-height: 1.25;
      text-align: center;
      color: #374151;
    }
    .spb-orange-banner {
      position: relative;
      flex: 1;
      min-width: 0;
      background: #F5821F;
      border-bottom-left-radius: 2.6em;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 0.85em 2.2em 0.95em 2.4em;
      overflow: hidden;
    }
    .spb-orange-banner h1 {
      margin: 0;
      font-size: 2.05em;
      font-weight: 800;
      color: #FFFFFF;
      letter-spacing: -0.02em;
      position: relative;
      z-index: 2;
      line-height: 1.15;
    }
    .spb-banner-sub {
      position: relative;
      z-index: 2;
      font-size: 0.88em;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.92);
      margin-top: 0.15em;
    }
    .banner-orb-1 {
      position: absolute;
      right: 0.7em;
      top: -1.8em;
      width: 4.5em;
      height: 4.5em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.16);
    }
    .banner-orb-2 {
      position: absolute;
      right: 0.9em;
      bottom: -2.2em;
      width: 4.2em;
      height: 4.2em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.72);
    }
    .banner-orb-3 {
      position: absolute;
      right: 6.4em;
      bottom: 0.9em;
      width: 1.1em;
      height: 1.1em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.88);
    }

    /* BODY */
    .spb-body {
      position: relative;
      z-index: 2;
      padding: 1.45em 2.2em 1.5em 2.2em;
      flex: 0 0 auto;
      display: flex;
      flex-direction: column;
      min-height: 0;
    }

    /* META */
    .spb-meta-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 1.5em;
      margin-bottom: 1.05em;
      flex-shrink: 0;
    }
    .ship-to-wrap {
      display: flex;
      align-items: flex-start;
      gap: 1.1em;
      flex: 1 1 56%;
      min-width: 0;
    }
    .ship-to-content {
      min-width: 0;
      flex: 1;
    }
    .ship-to-label {
      font-size: 0.9em;
      font-weight: 700;
      color: #A16207;
      padding-top: 0.18em;
      white-space: nowrap;
    }
    .ship-to-name {
      font-size: 1.35em;
      font-weight: 800;
      color: #111827;
      line-height: 1.2;
      margin-bottom: 0.3em;
      overflow-wrap: break-word;
      word-break: normal;
    }
    .ship-to-line {
      display: flex;
      align-items: flex-start;
      gap: 0.5em;
      font-size: 0.92em;
      color: #374151;
      margin-bottom: 0.18em;
      overflow-wrap: break-word;
    }
    .ship-dot {
      width: 0.45em;
      height: 0.45em;
      border-radius: 50%;
      background: #F5821F;
      flex-shrink: 0;
      margin-top: 0.48em;
    }
    .spb-info-grid {
      display: grid;
      grid-template-columns: auto auto;
      gap: 0.28em 0.9em;
      font-size: 0.92em;
      padding-top: 0.12em;
      flex-shrink: 0;
    }
    .spb-info-label {
      color: #6B7280;
      white-space: nowrap;
    }
    .spb-info-val {
      font-weight: 700;
      color: #111827;
      white-space: nowrap;
    }

    /* TABLE AREA */
    .spb-table-wrap {
      flex: 0 0 auto;
      min-height: 0;
    }
    .spb-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 0.9em;
      table-layout: fixed;
    }
    .spb-table thead tr {
      background: #FDF1E6;
    }
    .spb-table thead th {
      padding: 0.6em 0.7em;
      font-size: 0.92em;
      font-weight: 700;
      color: #1C1917;
      text-align: left;
      white-space: nowrap;
    }
    .spb-table thead th.col-no {
      width: 7%;
      text-align: center;
      border-top-left-radius: 0.5em;
      border-bottom-left-radius: 0.5em;
    }
    .spb-table thead th.col-desc {
      width: 55%;
    }
    .spb-table thead th.col-qty {
      width: 14%;
      text-align: center;
    }
    .spb-table thead th.col-ket {
      width: 24%;
      border-top-right-radius: 0.5em;
      border-bottom-right-radius: 0.5em;
    }
    .spb-table tbody td {
      padding: 0.62em 0.7em;
      border-bottom: 1px solid #F1F5F9;
      font-size: 0.92em;
      color: #1F2937;
      vertical-align: top;
      overflow-wrap: break-word;
      word-break: normal;
    }
    .spb-table tbody td:first-child {
      text-align: center;
      color: #6B7280;
    }
    .spb-item-title {
      font-weight: 700;
      color: #111827;
    }
    .spb-col-center {
      text-align: center;
      white-space: nowrap;
    }

    /* BOTTOM BLOCK (Note + Signatures) */
    .spb-bottom-grid {
      margin-top: 1.1em;
      display: grid;
      grid-template-columns: 38% 1fr;
      gap: 1.5em;
      align-items: end;
      padding-top: 0.6em;
      flex-shrink: 0;
    }
    .spb-note-card {
      background: #FDF5EC;
      border-radius: 0 0.85em 0.85em 0;
      padding: 0.95em 1.2em 0.95em 2.2em;
      margin-left: -2.2em;
    }
    .spb-note-title {
      font-size: 0.82em;
      font-weight: 800;
      color: #A16207;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 0.25em;
    }
    .spb-note-text {
      font-size: 0.88em;
      color: #44403C;
      line-height: 1.42;
    }

    .sig-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.6em;
      align-items: start;
      padding: 0 0.4em 0.15em 0.4em;
    }
    .sig-box {
      text-align: center;
      min-width: 0;
    }
    .sig-space {
      position: relative;
      height: 3.8em;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .sig-stamp {
      position: absolute;
      height: 3.4em;
      width: auto;
      left: 50%;
      transform: translateX(-72%);
      opacity: 0.85;
      object-fit: contain;
      z-index: 1;
    }
    .sig-stamp.sig-stamp-only {
      position: static;
      left: auto;
      transform: none;
    }
    .sig-ttd {
      position: absolute;
      height: 3.6em;
      width: auto;
      left: 50%;
      transform: translateX(-28%);
      object-fit: contain;
      mix-blend-mode: multiply;
      z-index: 2;
    }
    .sig-line {
      border-top: 1px solid #1C1917;
      margin: 0 auto 0.4em auto;
      width: 100%;
      max-width: 13em;
    }
    .sig-name {
      font-size: 0.94em;
      font-weight: 700;
      color: #111827;
      overflow-wrap: break-word;
    }
    .sig-role {
      font-size: 0.8em;
      color: #6B7280;
      margin-top: 0.1em;
    }

    /* FOOTER BANNER (full-bleed bottom orange bar identical to Invoice) */
    .spb-footer {
      position: relative;
      z-index: 2;
      background: #F5821F;
      color: #FFFFFF;
      margin: 0;
      padding: 1em 2.6em 1.05em 6.5em;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1.4em;
      overflow: hidden;
      flex-shrink: 0;
    }
    .footer-left {
      position: relative;
      z-index: 2;
      font-size: 0.85em;
      line-height: 1.45;
    }
    .footer-wa {
      font-weight: 700;
      margin-top: 0.1em;
    }
    .footer-right {
      position: relative;
      z-index: 2;
      text-align: right;
      font-size: 0.85em;
      line-height: 1.45;
      padding-right: 1.8em;
    }
    .foot-orb-l1 {
      position: absolute;
      left: -1.1em;
      bottom: -2.2em;
      width: 4.6em;
      height: 4.6em;
      border-radius: 50%;
      background: rgba(180, 83, 9, 0.35);
    }
    .foot-orb-l2 {
      position: absolute;
      left: 3.4em;
      top: 0.8em;
      width: 1.3em;
      height: 1.3em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.55);
    }
    .foot-orb-r1 {
      position: absolute;
      right: 0.8em;
      top: 0.55em;
      width: 1.65em;
      height: 1.65em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.78);
    }
    .foot-orb-r2 {
      position: absolute;
      right: -0.7em;
      bottom: -0.85em;
      width: 2em;
      height: 2em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.25);
    }

    /* LANDSCAPE COMPACT VERTICAL TUNING */
    html.orient-landscape .spb-orange-banner { padding: 0.62em 1.8em 0.68em 2em; }
    html.orient-landscape .spb-orange-banner h1 { font-size: 1.8em; }
    html.orient-landscape .spb-brand-logo { height: 2.9em; }
    html.orient-landscape .spb-body { padding-top: 0.85em; padding-bottom: 0.65em; }
    html.orient-landscape .spb-meta-row { margin-bottom: 0.75em; }
    html.orient-landscape .spb-table thead th,
    html.orient-landscape .spb-table tbody td { padding: 0.45em 0.65em; }
    html.orient-landscape .spb-bottom-grid {
      grid-template-columns: 34% 1fr;
      gap: 1.4em;
      padding-top: 0.4em;
    }
    html.orient-landscape .sig-space { height: 2.8em; }
    html.orient-landscape .sig-stamp { height: 2.6em; }
    html.orient-landscape .sig-ttd { height: 2.8em; }
    html.orient-landscape .spb-footer { padding: 0.62em 2em 0.66em 4em; }

    .spb-sheet.is-measuring {
      position: fixed !important;
      left: -9999px !important;
      top: 0 !important;
      width: var(--paper-w) !important;
      max-width: none !important;
      min-height: 0 !important;
      height: calc(var(--paper-h) - var(--page-margin-bottom)) !important;
      padding: var(--safe-pad-y) var(--safe-pad-x) 2mm var(--safe-pad-x) !important;
      font-size: calc(10.5pt * var(--spb-scale) * var(--spb-fit)) !important;
      line-height: 1.4 !important;
      visibility: hidden !important;
    }
    .spb-sheet.is-measuring .spb-body {
      padding: 1.15em 0 0.9em 0 !important;
    }

    /* PDF EXPORT MODE */
    html.pdf-export-html,
    .pdf-export-active {
      background: #FFFFFF !important;
      padding: 0 !important;
      margin: 0 !important;
      width: auto !important;
      max-width: none !important;
      overflow: visible !important;
    }
    .pdf-export-active .paper-stage {
      max-width: none !important;
      padding: 0 !important;
      margin: 0 !important;
    }
    .pdf-export-active .spb-sheet {
      width: var(--paper-w) !important;
      max-width: none !important;
      min-height: 0 !important;
      height: auto !important;
      padding: var(--safe-pad-y) var(--safe-pad-x) !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      margin: 0 !important;
      font-size: calc(10.5pt * var(--spb-scale) * var(--spb-fit)) !important;
      line-height: 1.4 !important;
    }
    .pdf-export-active .spb-body {
      padding: 1.15em 0 0.9em 0 !important;
    }
    .pdf-export-active .spb-note-card {
      margin-left: 0 !important;
      padding: 0.85em 1.05em !important;
      border-radius: 0.65em !important;
    }
    .pdf-export-active .spb-footer {
      padding: 0.85em 2.2em 0.9em 4.2em !important;
    }
    .pdf-export-active .spb-sheet.is-multipage {
      height: auto !important;
      min-height: 0 !important;
      display: block !important;
      overflow: visible !important;
    }

    /* PRINT MEDIA (exact paper dimensions + relative em scaling + auto-fit) */
    @media print {
      html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #FFFFFF !important;
        width: 100% !important;
        height: auto !important;
        overflow: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .paper-stage {
        max-width: none !important;
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: visible !important;
      }
      .spb-sheet {
        width: var(--paper-w) !important;
        max-width: none !important;
        min-height: 0 !important;
        height: auto !important;
        padding: var(--safe-pad-y) var(--safe-pad-x) 2mm var(--safe-pad-x) !important;
        margin: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        transform: none !important;
        font-size: calc(10.5pt * var(--spb-scale) * var(--spb-fit)) !important;
        line-height: 1.4 !important;
      }
      .spb-body {
        padding: 1.15em 0 0.9em 0 !important;
      }
      .spb-note-card {
        margin-left: 0 !important;
        padding: 0.85em 1.05em !important;
        border-radius: 0.65em !important;
      }
      .spb-footer {
        padding: 0.85em 2.2em 0.9em 4.2em !important;
      }
      .spb-sheet.is-multipage {
        height: auto !important;
        min-height: 0 !important;
        display: block !important;
        overflow: visible !important;
      }
      .spb-table {
        page-break-inside: auto;
        break-inside: auto;
      }
      .spb-table thead {
        display: table-header-group;
      }
      .spb-table tr {
        page-break-inside: avoid;
        break-inside: avoid;
      }
      .spb-bottom-grid {
        page-break-inside: avoid;
        break-inside: avoid;
        page-break-after: avoid;
        break-after: avoid;
      }
      .spb-footer {
        page-break-inside: avoid;
        break-inside: avoid;
        page-break-before: avoid;
        break-before: avoid;
      }
    }
  </style>
</head>
<body>

@include('partials.print-toolbar', [
  'defaultPrintSize' => $defaultPrintSize,
  'defaultOrientation' => $defaultOrientation,
  'quickDate' => [
    'value' => $tanggalInput,
    'updateUrl' => url('/spb/' . $spb->id . '/tanggal'),
  ],
])

<div class="paper-stage" id="paper-stage">
  <div class="spb-sheet" id="spb-sheet">
    <!-- HEADER -->
    <header class="spb-header">
      <div class="spb-brand-box">
        <img src="{{ asset('images/Ibekami.png') }}" alt="Ibekami" class="spb-brand-logo" onerror="this.src='{{ asset('images/Logo IBEKAMI.png') }}'">
        <div class="spb-brand-text">IBEKAMI.ID</div>
        <div class="spb-brand-tagline">
          <div>Ikhtiar Berkah</div>
          <div>Ekonomi Kreatif Asli Medan Indonesia</div>
        </div>
      </div>
      <div class="spb-orange-banner">
        <h1>Surat Pengantar Barang</h1>
        <div class="spb-banner-sub">Tanda Terima Pengiriman Barang (SPB)</div>
        <div class="banner-orb-1" aria-hidden="true"></div>
        <div class="banner-orb-2" aria-hidden="true"></div>
        <div class="banner-orb-3" aria-hidden="true"></div>
      </div>
    </header>

    <!-- BODY -->
    <main class="spb-body">
      <section class="spb-meta-row">
        <div class="ship-to-wrap">
          <div class="ship-to-label">Dikirim kepada</div>
          <div class="ship-to-content">
            <div class="ship-to-name">{{ $spb->customer ?: '-' }}</div>
            @if(!empty($spb->perusahaan) && $spb->perusahaan !== '-')
              <div class="ship-to-line"><span class="ship-dot"></span><span>Perusahaan: {{ $spb->perusahaan }}</span></div>
            @endif
            @if(!empty($spb->alamat) && $spb->alamat !== '-')
              <div class="ship-to-line"><span class="ship-dot"></span><span>{{ $spb->alamat }}</span></div>
            @endif
            <div class="ship-to-line"><span class="ship-dot"></span><span>{{ $spb->nomor_telepon ?: '-' }}</span></div>
          </div>
        </div>

        <div class="spb-info-grid">
          <div class="spb-info-label">Nomor SPB :</div>
          <div class="spb-info-val">{{ $spbNomor }}</div>
          <div class="spb-info-label">Tanggal :</div>
          <div class="spb-info-val">{{ $storeKota }}, <span class="js-spb-tanggal-text">{{ $tanggalFormatted }}</span></div>
          <div class="spb-info-label">Pengantar :</div>
          <div class="spb-info-val">{{ $signerName }}</div>
        </div>
      </section>

      <!-- TABLE -->
      <div class="spb-table-wrap">
        <table class="spb-table">
          <thead>
            <tr>
              <th class="col-no">No</th>
              <th class="col-desc">Deskripsi Barang</th>
              <th class="col-qty">Qty</th>
              <th class="col-ket">Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($brg_spb as $index => $brg)
              @php
                $katObj = isset($barangs[$index]) ? collect($barangs[$index])->first() : null;
                $katName = $katObj->nama_kategori ?? '';
                $ketText = trim((string) ($brg->keterangan ?? ''));
              @endphp
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                  @if($katName !== '')
                    <span class="spb-item-title">{{ $katName }}</span>
                    @if(!empty($brg->deskripsi))
                      <span> &mdash; {{ $brg->deskripsi }}</span>
                    @endif
                  @else
                    <span class="spb-item-title">{{ $brg->deskripsi ?: '-' }}</span>
                  @endif
                </td>
                <td class="spb-col-center">{{ $brg->qty }} {{ $brg->satuan ?? '' }}</td>
                <td>{{ ($ketText !== '' && !preg_match('/^-+$/', $ketText)) ? $ketText : '—' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- BOTTOM -->
      <section class="spb-bottom-grid">
        <div class="spb-note-card">
          <div class="spb-note-title">Tanda Terima Barang</div>
          <div class="spb-note-text">
            Dokumen-dokumen / barang-barang tersebut di atas telah diterima dalam kondisi baik dan lengkap.
          </div>
        </div>

        <div class="sig-grid">
          <div class="sig-box">
            <div class="sig-space"></div>
            <div class="sig-line"></div>
            <div class="sig-name">{{ $spb->customer ?: '( .......................... )' }}</div>
            <div class="sig-role">Diterima oleh (Tanda Tangan &amp; Nama)</div>
          </div>

          <div class="sig-box">
            <div class="sig-space">
              <img src="{{ asset('images/stempel-ibekami.png') }}?v=20261216" class="sig-stamp {{ empty($spbSignatureUrl) ? 'sig-stamp-only' : '' }}" alt="Stempel IBEKAMI" onerror="this.style.display='none'">
              @if(!empty($spbSignatureUrl))
                <img src="{{ $spbSignatureUrl . (str_contains($spbSignatureUrl, '?') ? '&' : '?') . 'v=20261216' }}" class="sig-ttd" alt="TTD {{ $signerName }}" onerror="this.style.display='none'">
              @endif
            </div>
            <div class="sig-line"></div>
            <div class="sig-name">{{ $signerName }}</div>
            <div class="sig-role">Hormat kami &middot; {{ $storeKota }}, <span class="js-spb-tanggal-text">{{ $tanggalFormatted }}</span></div>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER -->
    <footer class="spb-footer">
      <div class="foot-orb-l1" aria-hidden="true"></div>
      <div class="foot-orb-l2" aria-hidden="true"></div>
      <div class="foot-orb-r1" aria-hidden="true"></div>
      <div class="foot-orb-r2" aria-hidden="true"></div>

      <div class="footer-left">
        <div>{{ $storeAlamat }}</div>
        <div class="footer-wa">WhatsApp {{ $storeWa }}</div>
      </div>
      <div class="footer-right">
        @if($spb->nama_spb == 1)
          <div>Kunjungi website kami: <strong>ibekami.id</strong></div>
          <div>Ikhtiar Berkah, member of KADIN SUMUT</div>
        @else
          <div>Terima kasih telah mendukung UMKM kami.</div>
          <div>Dengan senang hati melayani.</div>
        @endif
      </div>
    </footer>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" defer></script>
<script src="{{ asset('js/print-toolbar.js') }}?v=20261215b"></script>
<script>
  (function () {
    function fitSpbSheetToPaper() {
      var sheet = document.getElementById('spb-sheet');
      if (!sheet) return;
      var bodyEl = sheet.querySelector('.spb-body');
      var tableWrap = sheet.querySelector('.spb-table-wrap');

      function isOverflowing() {
        return (sheet.scrollHeight > sheet.clientHeight + 2)
          || (bodyEl && bodyEl.scrollHeight > bodyEl.clientHeight + 2)
          || (tableWrap && tableWrap.scrollHeight > tableWrap.clientHeight + 2);
      }

      // Measure against exact target paper size off-screen without disturbing clean 860px screen card
      sheet.classList.remove('is-multipage');
      sheet.classList.add('is-measuring');
      sheet.style.setProperty('--spb-fit', '1');

      var fit = 1.0;
      var minFit = 0.55;
      var step = 0.02;

      while (isOverflowing() && fit > minFit) {
        fit = Math.max(minFit, +(fit - step).toFixed(2));
        sheet.style.setProperty('--spb-fit', String(fit));
      }

      var needsMulti = isOverflowing();
      if (needsMulti) {
        sheet.style.setProperty('--spb-fit', '1');
      }
      sheet.classList.remove('is-measuring');
      sheet.classList.toggle('is-multipage', needsMulti);
    }

    window.addEventListener('beforeprint', fitSpbSheetToPaper);

    window.initIbkPrintToolbar({
      docType: 'spb',
      sheetId: 'spb-sheet',
      defaultSize: @json($defaultPrintSize),
      defaultOrientation: @json($defaultOrientation),
      hasQuerySize: @json(request()->has('size')),
      hasQueryOrient: @json(request()->has('orientation')),
      pdfFilename: @json($pdfFileName),
      shareTitle: @json($pageTitle),
      shareText: @json($ogDesc),
      pageMarginMode: 'zero',
      showPageNumbers: true,
      autoPrint: false,
      onConfigChange: function () {
        requestAnimationFrame(fitSpbSheetToPaper);
      }
    });

    window.addEventListener('load', function () {
      fitSpbSheetToPaper();
      if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(fitSpbSheetToPaper);
      }
    });
  })();
</script>
</body>
</html>
