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

  $initPageSizeCss = $defaultOrientation;
  $initPageBottomMargin = '6mm';
  $initPageRightPad = '9mm';
  $initPageNumSize = '8.5pt';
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
      @top-left { content: ""; }
      @top-center { content: ""; }
      @top-right { content: ""; }
      @bottom-left { content: ""; }
      @bottom-center { content: ""; }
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
      grid-template-columns: auto auto auto;
      gap: 0.28em 0.45em;
      font-size: 0.92em;
      padding-top: 0.12em;
      flex-shrink: 0;
    }
    .spb-info-label {
      color: #6B7280;
      white-space: nowrap;
    }
    .spb-info-colon {
      color: #6B7280;
      white-space: nowrap;
      text-align: center;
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
      left: 1.8em;
      top: 0.55em;
      width: 1.15em;
      height: 1.15em;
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
    html.orient-landscape .spb-footer { padding: 0.62em 2em 0.66em 5em; }

    .spb-sheet.is-measuring {
      position: fixed !important;
      left: -9999px !important;
      top: 0 !important;
      width: 210mm !important;
      max-width: none !important;
      min-height: 0 !important;
      height: 291mm !important;
      padding: 8mm 9mm 2mm 9mm !important;
      font-size: calc(10.5pt * var(--spb-fit)) !important;
      line-height: 1.4 !important;
      visibility: hidden !important;
    }
    html.orient-landscape .spb-sheet.is-measuring {
      width: 297mm !important;
      height: 204mm !important;
      padding: 7mm 9mm 2mm 9mm !important;
      font-size: calc(10.08pt * var(--spb-fit)) !important;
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
      padding: var(--safe-pad-y) var(--safe-pad-x) 2mm var(--safe-pad-x) !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      margin: 0 !important;
      display: block !important;
      font-size: calc(10.5pt * var(--spb-scale) * var(--spb-fit)) !important;
      line-height: 1.4 !important;
    }
    .pdf-export-active .spb-body {
      padding: 1.15em 0 0.9em 0 !important;
      display: block !important;
    }
    .pdf-export-active .spb-bottom-grid {
      margin-top: 14px !important;
    }
    .pdf-export-active .spb-note-card {
      margin-left: 0 !important;
      padding: 0.85em 1.05em !important;
      border-radius: 0.65em !important;
    }
    .pdf-export-active .spb-footer {
      padding: 0.85em 2.2em 0.9em 6.2em !important;
    }
    .pdf-export-active .spb-sheet.is-multipage {
      height: auto !important;
      min-height: 0 !important;
      display: block !important;
      overflow: visible !important;
    }
    .pdf-export-active .spb-sheet.is-multipage .spb-body {
      display: block !important;
      flex: none !important;
    }

    /* MOBILE CARD LIST (hidden on desktop/tablet/print; shown on < 640px) */
    .spb-cards-mobile {
      display: none;
    }

    /* =======================================================
       RESPONSIVE: TABLET & HP LANDSCAPE (640px - 860px)
       ======================================================= */
    @media screen and (max-width: 860px) {
      body {
        padding: 14px 12px 24px 12px;
      }
      .spb-brand-box {
        width: 148px;
        padding: 10px 12px 8px 14px;
      }
      .spb-brand-logo {
        height: 36px;
      }
      .spb-orange-banner {
        padding: 14px 20px 16px 24px;
        border-bottom-left-radius: 28px;
      }
      .spb-orange-banner h1 {
        font-size: 22px;
      }
      .spb-body {
        padding: 16px 20px 20px 20px;
      }
      .spb-meta-row {
        flex-wrap: wrap;
        gap: 14px 18px;
      }
      .spb-table thead th,
      .spb-table tbody td {
        padding: 8px 6px;
        font-size: 12px;
      }
      .spb-bottom-grid {
        grid-template-columns: 36% 1fr;
        gap: 14px;
      }
      .spb-note-card {
        margin-left: -20px;
        padding: 12px 14px 12px 20px;
      }
      .spb-footer {
        padding: 14px 20px 14px 58px;
      }
      .footer-right {
        padding-right: 18px;
      }
    }

    /* =======================================================
       RESPONSIVE: HP PORTRAIT (< 640px: semua tipe HP)
       ======================================================= */
    @media screen and (max-width: 639.98px) {
      body {
        padding: 10px 10px 24px 10px;
      }
      .spb-sheet {
        border-radius: 10px;
        font-size: 13px;
      }
      .spb-header {
        min-height: 70px;
      }
      .spb-brand-box {
        width: 118px;
        padding: 8px 8px 8px 10px;
      }
      .spb-brand-logo {
        height: 28px;
      }
      .spb-brand-text {
        font-size: 9.5px;
      }
      .spb-brand-tagline {
        font-size: 6.5px;
      }
      .spb-orange-banner {
        border-bottom-left-radius: 22px;
        padding: 11px 14px 12px 16px;
      }
      .spb-orange-banner h1 {
        font-size: 17px;
        line-height: 1.2;
      }
      .spb-banner-sub {
        font-size: 10.5px;
        margin-top: 3px;
      }
      .banner-orb-1 { width: 38px; height: 38px; right: 4px; top: -16px; }
      .banner-orb-2 { width: 34px; height: 34px; right: 6px; bottom: -18px; }
      .banner-orb-3 { width: 10px; height: 10px; right: 44px; bottom: 8px; }

      .spb-body {
        padding: 16px 14px 18px 14px;
      }
      .spb-meta-row {
        flex-direction: column;
        gap: 12px;
        margin-bottom: 16px;
      }
      .ship-to-wrap {
        flex-direction: column;
        gap: 4px;
        flex: none;
        width: 100%;
      }
      .ship-to-label {
        font-size: 12.5px;
        padding-top: 0;
      }
      .ship-to-name {
        font-size: 17px;
        word-break: break-word;
      }
      .ship-to-line {
        font-size: 13px;
      }
      .spb-info-grid {
        width: 100%;
        grid-template-columns: auto auto 1fr;
        gap: 6px 8px;
        font-size: 13px;
        background: #FAFAF9;
        border: 1px solid #F1F5F9;
        border-radius: 10px;
        padding: 12px 14px;
      }
      .spb-info-val {
        white-space: normal;
        overflow-wrap: break-word;
      }

      /* Switch table to clean mobile cards on phone screens */
      .spb-table {
        display: none;
      }
      .spb-cards-mobile {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 16px;
      }
      .spb-m-card {
        background: #FFFFFF;
        border: 1px solid #F1F5F9;
        border-radius: 10px;
        padding: 12px 13px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
      }
      .spb-m-card-head {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 6px;
      }
      .spb-m-no {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        border-radius: 6px;
        background: #FDF1E6;
        color: #C2410C;
        font-size: 11.5px;
        font-weight: 800;
        flex-shrink: 0;
      }
      .spb-m-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        overflow-wrap: break-word;
      }
      .spb-m-desc {
        font-weight: 400;
        color: #4B5563;
      }
      .spb-m-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 8px;
        border-top: 1px dashed #E7E5E4;
        font-size: 12.5px;
        flex-wrap: wrap;
      }
      .spb-m-qty {
        font-weight: 700;
        color: #111827;
        background: #FFF7ED;
        color: #C2410C;
        padding: 2px 9px;
        border-radius: 999px;
      }
      .spb-m-ket {
        color: #6B7280;
        overflow-wrap: break-word;
      }

      .spb-bottom-grid {
        grid-template-columns: 1fr;
        gap: 16px;
        margin-top: 4px;
        padding-top: 4px;
      }
      .spb-note-card {
        margin-left: 0;
        border-radius: 10px;
        padding: 12px 14px;
      }
      .sig-grid {
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        padding: 4px 0 0 0;
      }
      .sig-name {
        font-size: 12.5px;
      }
      .sig-role {
        font-size: 11px;
      }

      .spb-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        padding: 14px 16px;
      }
      .footer-left,
      .footer-right {
        text-align: left;
        padding-right: 0;
        font-size: 11.5px;
      }
      .foot-orb-l2,
      .foot-orb-r1 {
        display: none;
      }
    }

    /* Force desktop layout during PDF export & paper measurement even on mobile screens */
    .pdf-export-active .spb-meta-row,
    .spb-sheet.is-measuring .spb-meta-row {
      flex-direction: row !important;
      flex-wrap: nowrap !important;
      justify-content: space-between !important;
    }
    .pdf-export-active .ship-to-wrap,
    .spb-sheet.is-measuring .ship-to-wrap {
      flex-direction: row !important;
      flex: 1 1 56% !important;
      width: auto !important;
    }
    .pdf-export-active .spb-info-grid,
    .spb-sheet.is-measuring .spb-info-grid {
      width: auto !important;
      grid-template-columns: auto auto auto !important;
      gap: 0.28em 0.45em !important;
      font-size: 0.92em !important;
      background: transparent !important;
      border: none !important;
      padding: 0.12em 0 0 0 !important;
    }
    .pdf-export-active .spb-info-val,
    .spb-sheet.is-measuring .spb-info-val {
      white-space: nowrap !important;
    }
    .pdf-export-active .spb-table,
    .spb-sheet.is-measuring .spb-table {
      display: table !important;
      width: 100% !important;
    }
    .pdf-export-active .spb-cards-mobile,
    .spb-sheet.is-measuring .spb-cards-mobile {
      display: none !important;
    }
    .pdf-export-active .spb-bottom-grid,
    .spb-sheet.is-measuring .spb-bottom-grid {
      grid-template-columns: 38% 1fr !important;
    }
    .pdf-export-active .spb-footer,
    .spb-sheet.is-measuring .spb-footer {
      flex-direction: row !important;
      align-items: center !important;
      justify-content: space-between !important;
    }
    .pdf-export-active .footer-right,
    .spb-sheet.is-measuring .footer-right {
      text-align: right !important;
      padding-right: 1.8em !important;
    }
    .pdf-export-active .foot-orb-l2,
    .pdf-export-active .foot-orb-r1,
    .spb-sheet.is-measuring .foot-orb-l2,
    .spb-sheet.is-measuring .foot-orb-r1 {
      display: block !important;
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
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        padding: 8mm 9mm 2mm 9mm !important;
        margin: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        transform: none !important;
        display: flex !important;
        flex-direction: column !important;
        font-size: calc(10.5pt * var(--spb-fit)) !important;
        line-height: 1.4 !important;
      }
      .spb-sheet:not(.is-multipage) {
        min-height: 268mm !important;
      }
      html.orient-landscape .spb-sheet {
        width: 100% !important;
        padding: 7mm 9mm 2mm 9mm !important;
        font-size: calc(10.08pt * var(--spb-fit)) !important;
      }
      html.orient-landscape .spb-sheet:not(.is-multipage) {
        min-height: 196mm !important;
      }
      .spb-body {
        padding: 1.15em 0 0.9em 0 !important;
        flex: 1 0 auto !important;
        display: flex !important;
        flex-direction: column !important;
      }
      /* Force desktop horizontal structure even if printed from mobile */
      .spb-meta-row {
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: space-between !important;
      }
      .ship-to-wrap {
        flex-direction: row !important;
        flex: 1 1 56% !important;
        width: auto !important;
      }
      .spb-info-grid {
        width: auto !important;
        grid-template-columns: auto auto auto !important;
        gap: 0.28em 0.45em !important;
        font-size: 0.92em !important;
        background: transparent !important;
        border: none !important;
        padding: 0.12em 0 0 0 !important;
      }
      .spb-info-val {
        white-space: nowrap !important;
      }
      .spb-table {
        display: table !important;
        width: 100% !important;
        page-break-inside: auto;
        break-inside: auto;
      }
      .spb-cards-mobile {
        display: none !important;
      }
      .spb-bottom-grid {
        margin-top: auto !important;
        grid-template-columns: 38% 1fr !important;
        page-break-inside: avoid;
        break-inside: avoid;
        page-break-after: avoid;
        break-after: avoid;
      }
      .spb-note-card {
        margin-left: 0 !important;
        padding: 0.85em 1.05em !important;
        border-radius: 0.65em !important;
      }
      .spb-footer {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 0.85em 2.2em 0.9em 6.2em !important;
        page-break-inside: avoid;
        break-inside: avoid;
        page-break-before: avoid;
        break-before: avoid;
      }
      .footer-right {
        text-align: right !important;
        padding-right: 1.8em !important;
      }
      .foot-orb-l2,
      .foot-orb-r1 {
        display: block !important;
      }
      .spb-sheet.is-multipage {
        height: auto !important;
        min-height: 0 !important;
        display: block !important;
        overflow: visible !important;
      }
      .spb-sheet.is-multipage .spb-body {
        display: block !important;
        flex: none !important;
      }
      .spb-table thead {
        display: table-header-group;
      }
      .spb-table tr {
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
          <div class="spb-info-label">Nomor SPB</div>
          <div class="spb-info-colon">:</div>
          <div class="spb-info-val">{{ $spbNomor }}</div>
          <div class="spb-info-label">Tanggal</div>
          <div class="spb-info-colon">:</div>
          <div class="spb-info-val">{{ $storeKota }}, <span class="js-spb-tanggal-text">{{ $tanggalFormatted }}</span></div>
          <div class="spb-info-label">Pengantar</div>
          <div class="spb-info-colon">:</div>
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

        <!-- MOBILE CARD LIST (< 640px screen only) -->
        <div class="spb-cards-mobile" aria-label="Daftar Barang SPB">
          @foreach ($brg_spb as $index => $brg)
            @php
              $katObj = isset($barangs[$index]) ? collect($barangs[$index])->first() : null;
              $katName = $katObj->nama_kategori ?? '';
              $ketText = trim((string) ($brg->keterangan ?? ''));
              $ketDisplay = ($ketText !== '' && !preg_match('/^-+$/', $ketText)) ? $ketText : '—';
            @endphp
            <article class="spb-m-card">
              <div class="spb-m-card-head">
                <span class="spb-m-no">{{ $index + 1 }}</span>
                <div class="spb-m-title">
                  @if($katName !== '')
                    {{ $katName }}
                    @if(!empty($brg->deskripsi))
                      <span class="spb-m-desc"> &mdash; {{ $brg->deskripsi }}</span>
                    @endif
                  @else
                    {{ $brg->deskripsi ?: '-' }}
                  @endif
                </div>
              </div>
              <div class="spb-m-meta">
                <span class="spb-m-qty">Qty: {{ $brg->qty }} {{ $brg->satuan ?? '' }}</span>
                <span class="spb-m-ket">Ket: {{ $ketDisplay }}</span>
              </div>
            </article>
          @endforeach
        </div>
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
<script src="{{ asset('js/print-toolbar.js') }}?v=20261223f"></script>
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
      pdfFillPage: true,
      fullPagePrint: true,
      showPageNumbers: true,
      autoPrint: false,
      onConfigChange: function () {
        requestAnimationFrame(fitSpbSheetToPaper);
      }
    });

    // Self-contained SPB PDF generator: renders A4/A5/A6 at crisp ISO 216 proportions with footer ALWAYS anchored at page bottom
    window.downloadDocumentPdf = function () {
      var btn = document.getElementById('btn-download-pdf');
      var sheet = document.getElementById('spb-sheet');
      if (!sheet) return;

      var h2c = window.html2canvas;
      var JsPdfCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
      if (typeof h2c !== 'function' || typeof JsPdfCtor !== 'function') {
        window.print();
        return;
      }

      var origText = btn ? btn.textContent : 'Download PDF';
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Membuat PDF...';
      }

      var rootCls = document.documentElement.classList;
      var isA6 = rootCls.contains('print-a6');
      var isA5 = rootCls.contains('print-a5');
      var isLand = rootCls.contains('orient-landscape');
      var orient = isLand ? 'landscape' : 'portrait';
      var sizeLabel = isA6 ? 'A6' : (isA5 ? 'A5' : 'A4');
      var basePdfName = @json($pdfFileName);
      var pdfFilename = basePdfName.replace(/\.pdf$/i, '') + '-' + sizeLabel + '.pdf';

      // Always render at crisp A4 pixel geometry (ISO 216 ratio 1 : 1.4142 matches A4, A5, and A6 identically)
      var pxPerMm = 3.7795275591;
      var baseWmm = isLand ? 297 : 210;
      var baseHmm = isLand ? 210 : 297;
      var designW = Math.round(baseWmm * pxPerMm);
      var targetPagePx = Math.floor((baseHmm - 20) * pxPerMm);

      var origScrollX = window.scrollX || window.pageXOffset || 0;
      var origScrollY = window.scrollY || window.pageYOffset || 0;

      var stage = document.createElement('div');
      stage.className = 'ibk-pdf-stage pdf-export-active';
      stage.style.cssText = 'position:absolute;left:0;top:0;width:' + designW + 'px;margin:0;padding:0;background:#FFFFFF;z-index:99990;overflow:visible;pointer-events:none;';

      var clone = sheet.cloneNode(true);
      clone.id = 'spb-sheet-pdf-clone';
      clone.classList.remove('is-multipage', 'is-measuring');
      clone.style.setProperty('width', designW + 'px', 'important');
      clone.style.setProperty('min-width', designW + 'px', 'important');
      clone.style.setProperty('max-width', designW + 'px', 'important');
      clone.style.setProperty('min-height', '0', 'important');
      clone.style.setProperty('height', 'auto', 'important');
      clone.style.setProperty('display', 'block', 'important');
      clone.style.setProperty('padding', isLand ? '7mm 9mm 2mm 9mm' : '8mm 9mm 2mm 9mm', 'important');
      clone.style.setProperty('font-size', isLand ? '10.08pt' : '10.5pt', 'important');
      clone.style.setProperty('margin', '0', 'important');
      clone.style.setProperty('box-shadow', 'none', 'important');
      clone.style.setProperty('border-radius', '0', 'important');
      clone.style.setProperty('transform', 'none', 'important');

      var bodyClone = clone.querySelector('.spb-body');
      var bottomClone = clone.querySelector('.spb-bottom-grid');
      var footerClone = clone.querySelector('.spb-footer');
      var orbL2Clone = clone.querySelector('.foot-orb-l2');
      if (bodyClone) {
        bodyClone.style.setProperty('display', 'block', 'important');
        bodyClone.style.setProperty('flex', 'none', 'important');
      }
      if (bottomClone) {
        bottomClone.style.setProperty('margin-top', '14px', 'important');
      }
      if (footerClone) {
        footerClone.style.setProperty('padding', '0.95em 2.2em 1.15em 6.2em', 'important');
        footerClone.style.setProperty('min-height', '4.2em', 'important');
      }
      if (orbL2Clone) {
        orbL2Clone.style.setProperty('left', '1.8em', 'important');
        orbL2Clone.style.setProperty('top', '0.55em', 'important');
        orbL2Clone.style.setProperty('width', '1.15em', 'important');
        orbL2Clone.style.setProperty('height', '1.15em', 'important');
      }

      stage.appendChild(clone);
      document.documentElement.classList.add('pdf-export-html');
      document.body.classList.add('pdf-export-active');
      document.body.appendChild(stage);
      window.scrollTo(0, 0);

      function waitImages(root) {
        var imgs = Array.prototype.slice.call(root.querySelectorAll('img'));
        return Promise.all(imgs.map(function (img) {
          if (img.complete) return Promise.resolve();
          return new Promise(function (resolve) {
            img.onload = resolve;
            img.onerror = resolve;
            setTimeout(resolve, 1500);
          });
        }));
      }

      var waitFonts = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
      Promise.all([waitFonts, waitImages(clone)]).then(function () {
        return new Promise(function (resolve) {
          requestAnimationFrame(function () { requestAnimationFrame(resolve); });
        });
      }).then(function () {
        var naturalH = Math.ceil(Math.max(clone.scrollHeight, clone.getBoundingClientRect().height));
        if (bottomClone && bottomClone.parentNode && naturalH < targetPagePx) {
          var gapPx = targetPagePx - naturalH;
          var spacer = document.createElement('div');
          spacer.className = 'ibk-pdf-spacer';
          spacer.innerHTML = '&nbsp;';
          spacer.style.cssText = 'display:block;width:100%;height:' + gapPx + 'px;min-height:' + gapPx + 'px;margin:0;padding:0;font-size:1px;line-height:1px;color:transparent;';
          bottomClone.parentNode.insertBefore(spacer, bottomClone);
        }
        return new Promise(function (resolve) {
          requestAnimationFrame(function () { requestAnimationFrame(resolve); });
        });
      }).then(function () {
        var actualW = designW;
        var actualH = Math.ceil(Math.max(clone.scrollHeight, clone.getBoundingClientRect().height)) + 18;

        return h2c(clone, {
          scale: 2,
          useCORS: true,
          backgroundColor: '#FFFFFF',
          logging: false,
          width: actualW,
          height: actualH,
          windowWidth: Math.max(actualW, 1024),
          windowHeight: actualH,
          scrollX: 0,
          scrollY: 0
        }).then(function (canvas) {
          var pdf = new JsPdfCtor({
            unit: 'mm',
            format: isA6 ? [105, 148] : (isA5 ? 'a5' : 'a4'),
            orientation: orient,
            compress: true
          });

          var pdfPageW = pdf.internal.pageSize.getWidth();
          var pdfPageH = pdf.internal.pageSize.getHeight();
          var totalImgHmm = (canvas.height / canvas.width) * pdfPageW;

          if (totalImgHmm <= pdfPageH + 1) {
            var fitScale = Math.min(1, pdfPageH / totalImgHmm);
            var drawW = pdfPageW * fitScale;
            var drawH = totalImgHmm * fitScale;
            var drawX = (pdfPageW - drawW) / 2;
            pdf.addImage(canvas.toDataURL('image/jpeg', 0.96), 'JPEG', drawX, 0, drawW, drawH, undefined, 'FAST');
          } else {
            var maxSlicePx = Math.floor(canvas.width * (pdfPageH / pdfPageW));
            var srcY = 0;
            var pageIdx = 0;
            while (srcY < canvas.height - 2) {
              var sliceH = Math.min(maxSlicePx, canvas.height - srcY);
              var pageCanvas = document.createElement('canvas');
              pageCanvas.width = canvas.width;
              pageCanvas.height = sliceH;
              var ctx = pageCanvas.getContext('2d');
              ctx.fillStyle = '#FFFFFF';
              ctx.fillRect(0, 0, pageCanvas.width, pageCanvas.height);
              ctx.drawImage(canvas, 0, srcY, canvas.width, sliceH, 0, 0, canvas.width, sliceH);
              if (pageIdx > 0) pdf.addPage();
              var sliceHmm = (sliceH / canvas.width) * pdfPageW;
              pdf.addImage(pageCanvas.toDataURL('image/jpeg', 0.96), 'JPEG', 0, 0, pdfPageW, sliceHmm, undefined, 'FAST');
              srcY += sliceH;
              pageIdx++;
            }
          }

          var totalPages = pdf.getNumberOfPages();
          var rightPadMm = isA6 ? 4.5 : (isA5 ? 6.5 : 9);
          var botTextY = pdfPageH - (isA6 ? 1.8 : (isA5 ? 2.4 : 2.8));
          var numFontSize = isA6 ? 6.5 : (isA5 ? 7.5 : 8.5);
          for (var p = 1; p <= totalPages; p++) {
            pdf.setPage(p);
            pdf.setFont('helvetica', 'bold');
            pdf.setFontSize(numFontSize);
            pdf.setTextColor(107, 114, 128);
            pdf.text(p + '/' + totalPages, pdfPageW - rightPadMm, botTextY, { align: 'right' });
          }

          pdf.save(pdfFilename);
          if (typeof window.ibkShowToast === 'function') {
            window.ibkShowToast('PDF ' + sizeLabel + ' berhasil diunduh');
          }
        });
      }).catch(function () {
        window.print();
      }).finally(function () {
        if (stage.parentNode) stage.parentNode.removeChild(stage);
        document.documentElement.classList.remove('pdf-export-html');
        document.body.classList.remove('pdf-export-active');
        window.scrollTo(origScrollX, origScrollY);
        if (btn) {
          btn.disabled = false;
          btn.textContent = origText;
        }
      });
    };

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
