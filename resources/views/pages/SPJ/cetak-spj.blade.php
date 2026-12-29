@php
  $requestedSize = strtolower(trim((string) request()->query('size', 'a4')));
  $defaultPrintSize = in_array($requestedSize, ['a4', 'a5', 'a6'], true) ? $requestedSize : 'a4';
  $requestedOrient = strtolower(trim((string) request()->query('orientation', 'portrait')));
  $defaultOrientation = in_array($requestedOrient, ['portrait', 'landscape'], true) ? $requestedOrient : 'portrait';

  $storeAlamat = 'Jl. Setia Budi Komp. Setia Budi Point No. D-10, Kota Medan 20132';
  $storeWa = '0817 0769 999';

  $spjNomor = $spj->nomor_spj ?? ('SPJ-' . ($spj->id ?? '0'));
  $pageTitle = 'Surat Perintah Jalan (' . $spjNomor . ')';
  $ogDesc = 'SPJ ' . $spjNomor . ' | Petugas: ' . ($spj->nama_kurir ?? '-') . ' | Tujuan: ' . ($spj->tujuan ?? '-') . ' - IBEKAMI.ID';
  $pdfFileName = 'SPJ-' . \Illuminate\Support\Str::slug($spjNomor . '-' . ($spj->nama_kurir ?: 'IBEKAMI')) . '.pdf';

  $initPageSizeCss = 'A4 ' . $defaultOrientation;
  $initPageBottomMargin = '6mm';
  $initPageRightPad = '9mm';
  $initPageNumSize = '8.5pt';

  $isTerbayar = strtolower(trim((string) ($spj->status ?? ''))) === 'terbayar';
@endphp
<!doctype html>
<html lang="id" class="print-{{ $defaultPrintSize }} orient-{{ $defaultOrientation }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $ogDesc }}">

  <link rel="shortcut icon" href="{{ asset('images/Ibekami.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Dynamic @page size, orientation & bottom-right page indicator -->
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
      --doc-scale: 1;
      --doc-fit: 1;
      --safe-pad-x: 9mm;
      --safe-pad-y: 8mm;
      --page-margin-bottom: 6mm;
    }

    html.print-a4.orient-portrait { --paper-w: 210mm; --paper-h: 297mm; --doc-scale: 1; --safe-pad-x: 9mm; --safe-pad-y: 8mm; --page-margin-bottom: 6mm; }
    html.print-a4.orient-landscape { --paper-w: 297mm; --paper-h: 210mm; --doc-scale: 0.96; --safe-pad-x: 9mm; --safe-pad-y: 7mm; --page-margin-bottom: 6mm; }
    html.print-a5.orient-portrait { --paper-w: 148mm; --paper-h: 210mm; --doc-scale: 0.72; --safe-pad-x: 6.5mm; --safe-pad-y: 6mm; --page-margin-bottom: 5mm; }
    html.print-a5.orient-landscape { --paper-w: 210mm; --paper-h: 148mm; --doc-scale: 0.70; --safe-pad-x: 6.5mm; --safe-pad-y: 5.5mm; --page-margin-bottom: 5mm; }
    html.print-a6.orient-portrait { --paper-w: 105mm; --paper-h: 148mm; --doc-scale: 0.52; --safe-pad-x: 4.5mm; --safe-pad-y: 4.5mm; --page-margin-bottom: 4mm; }
    html.print-a6.orient-landscape { --paper-w: 148mm; --paper-h: 105mm; --doc-scale: 0.50; --safe-pad-x: 4.5mm; --safe-pad-y: 4mm; --page-margin-bottom: 4mm; }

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

    .paper-stage {
      width: 100%;
      max-width: 860px;
      margin: 0 auto;
    }

    .doc-sheet {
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

    .doc-sheet.is-multipage {
      height: auto !important;
      min-height: var(--paper-h);
      display: block !important;
      overflow: visible !important;
    }

    /* HEADER (Identik dengan SPB) */
    .doc-header {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: stretch;
      flex-shrink: 0;
      min-height: 5.4em;
    }
    .doc-brand-box {
      width: 15.5em;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 0.6em 0.9em 0.5em 1.1em;
      background: #FFFFFF;
    }
    .doc-brand-logo {
      height: 3.1em;
      width: auto;
      object-fit: contain;
    }
    .doc-brand-text {
      margin-top: 0.2em;
      font-size: 0.82em;
      font-weight: 800;
      letter-spacing: 0.04em;
      line-height: 1.2;
      text-align: center;
      color: #111827;
    }
    .doc-brand-tagline {
      margin-top: 0.18em;
      font-size: 0.58em;
      font-weight: 600;
      letter-spacing: 0.005em;
      line-height: 1.25;
      text-align: center;
      color: #374151;
    }
    .doc-orange-banner {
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
    .doc-orange-banner h1 {
      margin: 0;
      font-size: 2.05em;
      font-weight: 800;
      color: #FFFFFF;
      letter-spacing: -0.02em;
      position: relative;
      z-index: 2;
      line-height: 1.15;
    }
    .doc-banner-sub {
      position: relative;
      z-index: 2;
      font-size: 0.88em;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.92);
      margin-top: 0.15em;
    }
    .banner-orb-1 {
      position: absolute;
      right: -0.9em;
      top: -1.4em;
      width: 4.6em;
      height: 4.6em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.16);
      pointer-events: none;
      z-index: 0;
    }
    .banner-orb-2 {
      position: absolute;
      right: 0.8em;
      bottom: -2.0em;
      width: 3.6em;
      height: 3.6em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.28);
      pointer-events: none;
      z-index: 0;
    }
    .banner-orb-3 {
      position: absolute;
      right: 4.8em;
      top: 0.9em;
      bottom: auto;
      width: 0.8em;
      height: 0.8em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.45);
      pointer-events: none;
      z-index: 0;
    }

    /* BODY */
    .doc-body {
      position: relative;
      z-index: 2;
      padding: 1.45em 2.2em 1.55em 2.2em;
      flex: 1 0 auto;
      display: flex;
      flex-direction: column;
      min-height: 0;
    }

    /* META ROW (Identik dengan SPB) */
    .spj-meta-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 1.5em;
      margin-bottom: 1.15em;
      flex-shrink: 0;
    }
    .spj-dest-wrap {
      display: flex;
      align-items: flex-start;
      gap: 1em;
      flex: 1 1 54%;
      min-width: 0;
    }
    .spj-dest-label {
      font-size: 0.9em;
      font-weight: 700;
      color: #A16207;
      padding-top: 0.18em;
      white-space: nowrap;
    }
    .spj-dest-content {
      min-width: 0;
      flex: 1;
    }
    .spj-dest-name {
      font-size: 1.3em;
      font-weight: 800;
      color: #111827;
      line-height: 1.2;
      margin-bottom: 0.25em;
      overflow-wrap: break-word;
    }
    .spj-dest-line {
      display: flex;
      align-items: flex-start;
      gap: 0.5em;
      font-size: 0.92em;
      color: #374151;
      margin-bottom: 0.15em;
      overflow-wrap: break-word;
    }
    .spj-dot {
      width: 0.45em;
      height: 0.45em;
      border-radius: 50%;
      background: #F5821F;
      flex-shrink: 0;
      margin-top: 0.48em;
    }
    .spj-info-grid {
      display: grid;
      grid-template-columns: auto auto auto;
      gap: 0.28em 0.45em;
      font-size: 0.92em;
      padding-top: 0.12em;
      flex-shrink: 0;
      align-items: baseline;
    }
    .spj-info-label {
      color: #6B7280;
      white-space: nowrap;
    }
    .spj-info-colon {
      color: #6B7280;
      font-weight: 600;
      text-align: center;
      padding: 0 0.1em;
    }
    .spj-info-val {
      font-weight: 700;
      color: #111827;
      white-space: nowrap;
    }

    /* TABLE DATA (Warm Cream & Orange Accent identik SPB) */
    .spj-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-size: 0.94em;
      border: 1px solid #DFB995;
      border-bottom: 0;
      border-radius: 0.5em;
      overflow: hidden;
    }
    .spj-table th,
    .spj-table td {
      padding: 0.62em 0.9em;
      border-bottom: 1px solid #DFB995 !important;
      text-align: left;
      vertical-align: top;
      overflow-wrap: break-word;
    }
    .spj-table th {
      width: 34%;
      background: #FDF1E6;
      color: #44403C;
      font-weight: 700;
      border-right: 1px solid #DFB995;
    }
    .spj-table td {
      background: #FFFFFF;
      color: #111827;
      font-weight: 500;
    }
    .spj-val-strong {
      font-weight: 800;
      color: #111827;
    }
    .badge-status-paid {
      color: #047857;
      background: #ECFDF5;
      border: 1px solid #A7F3D0;
      font-weight: 700;
      padding: 0.18em 0.7em;
      border-radius: 0.35em;
      display: inline-block;
      font-size: 0.9em;
    }
    .badge-status-unpaid {
      color: #C2410C;
      background: #FFF7ED;
      border: 1px solid #FED7AA;
      font-weight: 700;
      padding: 0.18em 0.7em;
      border-radius: 0.35em;
      display: inline-block;
      font-size: 0.9em;
    }

    /* FOOTER BANNER (Identik dengan SPB) */
    .doc-footer {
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
      left: -1.4em;
      bottom: -2.4em;
      width: 4.4em;
      height: 4.4em;
      border-radius: 50%;
      background: rgba(180, 83, 9, 0.30);
      pointer-events: none;
      z-index: 0;
    }
    .foot-orb-l2 {
      position: absolute;
      left: 1.55em;
      top: 0.7em;
      width: 1.05em;
      height: 1.05em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.38);
      pointer-events: none;
      z-index: 0;
    }
    .foot-orb-r1 {
      position: absolute;
      right: 0.8em;
      top: 0.55em;
      width: 1.25em;
      height: 1.25em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.42);
      pointer-events: none;
      z-index: 0;
    }
    .foot-orb-r2 {
      position: absolute;
      right: -0.8em;
      bottom: -0.9em;
      width: 2.1em;
      height: 2.1em;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.22);
      pointer-events: none;
      z-index: 0;
    }

    /* LANDSCAPE COMPACT TUNING */
    html.orient-landscape .doc-orange-banner { padding: 0.62em 1.8em 0.68em 2em; }
    html.orient-landscape .doc-orange-banner h1 { font-size: 1.8em; }
    html.orient-landscape .doc-brand-logo { height: 2.9em; }
    html.orient-landscape .doc-body { padding-top: 0.9em; padding-bottom: 0.9em; }
    html.orient-landscape .spj-meta-row { margin-bottom: 0.75em; }
    html.orient-landscape .spj-table th,
    html.orient-landscape .spj-table td { padding: 0.42em 0.75em; }
    html.orient-landscape .doc-footer { padding: 0.62em 2.2em 0.66em 5em; }

    @media screen and (max-width: 640px) {
      .doc-header {
        flex-direction: column;
      }
      .doc-brand-box {
        width: 100%;
        padding: 0.9em 1em;
      }
      .doc-orange-banner {
        border-bottom-left-radius: 0;
        padding: 1em 3.6em 1em 1.25em;
      }
      .doc-orange-banner h1 {
        font-size: clamp(1.35em, 5.2vw, 1.85em);
      }
      .doc-banner-sub {
        font-size: clamp(0.76em, 3vw, 0.88em);
      }
      .banner-orb-1 {
        width: 3.5em;
        height: 3.5em;
        right: -1.1em;
        top: -1.3em;
        background: rgba(255, 255, 255, 0.16);
      }
      .banner-orb-2 {
        width: 2.8em;
        height: 2.8em;
        right: 0.3em;
        bottom: -1.6em;
        background: rgba(255, 255, 255, 0.26);
      }
      .banner-orb-3 {
        width: 0.65em;
        height: 0.65em;
        right: 3.2em;
        top: 0.7em;
        bottom: auto;
        background: rgba(255, 255, 255, 0.44);
      }
      .doc-body {
        padding: 1.1em 1.1em 1.25em 1.1em;
      }
      .spj-meta-row {
        flex-direction: column;
        gap: 0.9em;
      }
      .spj-info-grid {
        width: 100%;
        background: #FFF9F3;
        border: 1px solid #F3E4D5;
        border-radius: 0.5em;
        padding: 0.65em 0.85em;
        grid-template-columns: max-content auto minmax(0, 1fr);
        gap: 0.35em 0.5em;
      }
      .spj-info-val {
        white-space: normal;
        overflow-wrap: anywhere;
      }
      .doc-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.55em;
        padding: 1em 2.8em 1em 1.25em;
      }
      .footer-right {
        text-align: left;
        padding-right: 0;
      }
      .foot-orb-l1 {
        width: 3.8em;
        height: 3.8em;
        left: -1.9em;
        bottom: -2.2em;
        background: rgba(180, 83, 9, 0.28);
      }
      .foot-orb-l2 {
        width: 0.75em;
        height: 0.75em;
        left: 0.35em;
        top: 0.45em;
        background: rgba(255, 255, 255, 0.34);
      }
      .foot-orb-r1 {
        width: 1.05em;
        height: 1.05em;
        right: 0.6em;
        top: 0.5em;
        background: rgba(255, 255, 255, 0.34);
      }
      .foot-orb-r2 {
        width: 2.1em;
        height: 2.1em;
        right: -0.9em;
        bottom: -0.9em;
        background: rgba(255, 255, 255, 0.22);
      }
    }

    .doc-sheet.is-measuring {
      position: fixed !important;
      left: -9999px !important;
      top: 0 !important;
      width: 210mm !important;
      max-width: none !important;
      min-height: 0 !important;
      height: 291mm !important;
      padding: 8mm 9mm 2mm 9mm !important;
      font-size: calc(10.5pt * var(--doc-fit)) !important;
      line-height: 1.4 !important;
      visibility: hidden !important;
    }
    html.orient-landscape .doc-sheet.is-measuring {
      width: 297mm !important;
      height: 204mm !important;
      padding: 7mm 9mm 2mm 9mm !important;
      font-size: calc(10.08pt * var(--doc-fit)) !important;
    }
    .doc-sheet.is-measuring .doc-body {
      padding: 1.15em 0 0.95em 0 !important;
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
    .pdf-export-active .doc-sheet {
      width: var(--paper-w) !important;
      max-width: none !important;
      min-height: 0 !important;
      height: auto !important;
      padding: var(--safe-pad-y) var(--safe-pad-x) !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      margin: 0 !important;
      font-size: calc(10.5pt * var(--doc-scale) * var(--doc-fit)) !important;
      line-height: 1.4 !important;
    }
    .pdf-export-active .doc-body {
      padding: 1.15em 0 0.95em 0 !important;
    }
    .pdf-export-active .doc-footer {
      padding: 0.85em 2.2em 0.9em 4.2em !important;
    }

    /* PRINT MEDIA */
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
      .doc-sheet {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 0 !important;
        height: auto !important;
        padding: 8mm 9mm 2mm 9mm !important;
        margin: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        transform: none !important;
        display: flex !important;
        flex-direction: column !important;
        font-size: calc(10.5pt * var(--doc-fit)) !important;
        line-height: 1.4 !important;
      }
      .doc-sheet:not(.is-multipage) {
        min-height: 288mm !important;
      }
      html.orient-landscape .doc-sheet {
        width: 100% !important;
        padding: 7mm 9mm 2mm 9mm !important;
        font-size: calc(10.08pt * var(--doc-fit)) !important;
      }
      html.orient-landscape .doc-sheet:not(.is-multipage) {
        min-height: 201mm !important;
      }
      .doc-body {
        padding: 1.15em 0 0.95em 0 !important;
        flex: 1 0 auto !important;
      }
      .doc-footer {
        margin-top: auto !important;
        flex-shrink: 0 !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 0.85em 2.2em 0.9em 5em !important;
        page-break-inside: avoid;
        break-inside: avoid;
      }
      .footer-right {
        text-align: right !important;
        padding-right: 2.2em !important;
      }
      .spj-meta-row {
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: space-between !important;
      }
      .spj-info-grid {
        width: auto !important;
        background: transparent !important;
        border: none !important;
        padding: 0.12em 0 0 0 !important;
        grid-template-columns: auto auto auto !important;
        gap: 0.28em 0.45em !important;
      }
      .spj-info-val {
        white-space: nowrap !important;
      }
      .spj-table {
        border-collapse: collapse !important;
        overflow: visible !important;
        border-radius: 0 !important;
        border: 1.5pt solid #D4A97E !important;
      }
      .spj-table tr:first-child th,
      .spj-table tr:first-child td {
        border-top: 1.5pt solid #D4A97E !important;
      }
      .spj-table th,
      .spj-table td {
        border-bottom: 1.5pt solid #D4A97E !important;
      }
      .spj-table tr:last-child th,
      .spj-table tr:last-child td {
        border-bottom: 1.5pt solid #D4A97E !important;
      }
      .spj-table th {
        border-right: 1.5pt solid #D4A97E !important;
      }
      .spj-table tr {
        page-break-inside: avoid;
        break-inside: avoid;
      }
    }
  </style>
</head>
<body>

@include('partials.print-toolbar', [
  'defaultPrintSize' => $defaultPrintSize,
  'defaultOrientation' => $defaultOrientation,
])

<div class="paper-stage" id="paper-stage">
  <div class="doc-sheet" id="spj-sheet">
    <!-- HEADER -->
    <header class="doc-header">
      <div class="doc-brand-box">
        <img src="{{ asset('images/Ibekami.png') }}" alt="Ibekami" class="doc-brand-logo" onerror="this.src='{{ asset('images/Logo IBEKAMI.png') }}'">
        <div class="doc-brand-text">IBEKAMI.ID</div>
        <div class="doc-brand-tagline">
          <div>Ikhtiar Berkah</div>
          <div>Ekonomi Kreatif Asli Medan Indonesia</div>
        </div>
      </div>
      <div class="doc-orange-banner">
        <h1>Surat Perintah Jalan</h1>
        <div class="doc-banner-sub">Dokumen Penugasan Kurir &amp; Operasional (SPJ)</div>
        <div class="banner-orb-1" aria-hidden="true"></div>
        <div class="banner-orb-2" aria-hidden="true"></div>
        <div class="banner-orb-3" aria-hidden="true"></div>
      </div>
    </header>

    <!-- BODY -->
    <main class="doc-body">
      <section class="spj-meta-row">
        <div class="spj-dest-wrap">
          <div class="spj-dest-label">Tujuan</div>
          <div class="spj-dest-content">
            <div class="spj-dest-name">{{ $spj->tujuan ?: '-' }}</div>
            <div class="spj-dest-line"><span class="spj-dot"></span><span>Kurir / Petugas: <strong>{{ $spj->nama_kurir ?: '-' }}</strong></span></div>
            <div class="spj-dest-line"><span class="spj-dot"></span><span>Pemberi Tugas: {{ $spj->nama_pemberi_tugas ?: '-' }}</span></div>
          </div>
        </div>

        <div class="spj-info-grid">
          <div class="spj-info-label">Nomor SPJ</div>
          <div class="spj-info-colon">:</div>
          <div class="spj-info-val">{{ $spj->nomor_spj }}</div>
          <div class="spj-info-label">SPJ</div>
          <div class="spj-info-colon">:</div>
          <div class="spj-info-val">{{ $spj->perusahaan ?: '-' }}</div>
          <div class="spj-info-label">Tanggal Cetak</div>
          <div class="spj-info-colon">:</div>
          <div class="spj-info-val">{{ $current_date }}</div>
        </div>
      </section>

      <table class="spj-table">
        <tbody>
        <tr>
          <th>Tanggal Tugas</th>
          <td>{{ $spj->tanggal_tugas ?: '-' }}</td>
        </tr>
        <tr>
          <th>Waktu Berangkat</th>
          <td>{{ $spj->waktu_berangkat }} WIB</td>
        </tr>
        <tr>
          <th>Biaya Bahan Bakar</th>
          <td><span class="spj-val-strong">Rp {{ $spj->biaya_bahan_bakar }}</span></td>
        </tr>
        <tr>
          <th>Jarak Tempuh</th>
          <td>{{ $spj->jarak_tempuh }} Km</td>
        </tr>
        <tr>
          <th>Deskripsi Barang</th>
          <td>{{ $spj->deskripsi_barang ?: '-' }}</td>
        </tr>
        <tr>
          <th>Deskripsi Tugas</th>
          <td>{{ $spj->deskripsi_tugas ?: '-' }}</td>
        </tr>
        <tr>
          <th>Jam Kembali</th>
          <td>{{ $spj->jam_kembali }} WIB</td>
        </tr>
        <tr>
          <th>Status</th>
          <td>
            @if($isTerbayar)
              <span class="badge-status-paid">{{ $spj->status }}</span>
            @else
              <span class="badge-status-unpaid">{{ $spj->status ?: '-' }}</span>
            @endif
          </td>
        </tr>
        </tbody>
      </table>
    </main>

    <!-- FOOTER -->
    <footer class="doc-footer">
      <div class="foot-orb-l1" aria-hidden="true"></div>
      <div class="foot-orb-l2" aria-hidden="true"></div>
      <div class="foot-orb-r1" aria-hidden="true"></div>
      <div class="foot-orb-r2" aria-hidden="true"></div>

      <div class="footer-left">
        <div>{{ $storeAlamat }}</div>
        <div class="footer-wa">WhatsApp {{ $storeWa }}</div>
      </div>
      <div class="footer-right">
        <div>Kunjungi website kami: <strong>ibekami.id</strong></div>
        <div>Ikhtiar Berkah, member of KADIN SUMUT</div>
      </div>
    </footer>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" defer></script>
<script src="{{ asset('js/print-toolbar.js') }}?v=20261229a"></script>
<script>
  (function () {
    function fitSpjSheetToPaper() {
      var sheet = document.getElementById('spj-sheet');
      if (!sheet) return;
      var bodyEl = sheet.querySelector('.doc-body');

      function isOverflowing() {
        return (sheet.scrollHeight > sheet.clientHeight + 2)
          || (bodyEl && bodyEl.scrollHeight > bodyEl.clientHeight + 2);
      }

      sheet.classList.remove('is-multipage');
      sheet.classList.add('is-measuring');
      sheet.style.setProperty('--doc-fit', '1');

      var fit = 1.0;
      var minFit = 0.55;
      var step = 0.05;

      while (isOverflowing() && fit > minFit) {
        fit = Math.max(minFit, +(fit - step).toFixed(2));
        sheet.style.setProperty('--doc-fit', String(fit));
      }

      var needsMulti = isOverflowing();
      if (needsMulti) {
        sheet.style.setProperty('--doc-fit', '1');
      }
      sheet.classList.remove('is-measuring');
      sheet.classList.toggle('is-multipage', needsMulti);
    }

    window.addEventListener('beforeprint', fitSpjSheetToPaper);

    window.initIbkPrintToolbar({
      docType: 'spj',
      sheetId: 'spj-sheet',
      defaultSize: @json($defaultPrintSize),
      defaultOrientation: @json($defaultOrientation),
      hasQuerySize: @json(request()->has('size')),
      hasQueryOrient: @json(request()->has('orientation')),
      pdfFilename: @json($pdfFileName),
      shareTitle: @json($pageTitle),
      shareText: @json($ogDesc),
      pageMarginMode: 'zero',
      pdfFillPage: true,
      forceA4Print: true,
      showPageNumbers: true,
      autoPrint: false,
      onConfigChange: function () {
        requestAnimationFrame(fitSpjSheetToPaper);
      }
    });

    window.addEventListener('load', function () {
      fitSpjSheetToPaper();
      if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(fitSpjSheetToPaper);
      }
    });
  })();
</script>
</body>
</html>
