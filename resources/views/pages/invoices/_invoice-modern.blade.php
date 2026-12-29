@php
  $isCopy = strtolower(trim($type ?? 'asli')) === 'copy';
  $showMaterialCols = strtolower(trim((string) ($penjualan->lokasi_pengerjaan ?? 'internal'))) !== 'vendor';
  $requestedSize = strtolower(trim((string) request()->query('size', 'a4')));
  $defaultPrintSize = in_array($requestedSize, ['a4', 'a5', 'a6'], true) ? $requestedSize : 'a4';
  $requestedOrient = strtolower(trim((string) request()->query('orientation', '')));
  $defaultOrientation = in_array($requestedOrient, ['portrait', 'landscape'], true)
      ? $requestedOrient
      : ($defaultPrintSize === 'a6' ? 'landscape' : 'portrait');

  $norekRaw = $penjualan->norek_text ?? ($norek ?? 'BSI | A/N : Yusni Kurniasih | No. Rek : 2845999999');
  $norekParts = array_map('trim', explode('|', $norekRaw));
  $bankName = $norekParts[0] ?? 'BSI';
  if (stripos($bankName, 'bank') === false) {
      $bankName = 'Bank ' . $bankName;
  }
  $accountHolder = isset($norekParts[1]) ? trim(preg_replace('/^a\/n\s*:?\s*/i', '', $norekParts[1])) : 'Yusni Kurniasih';
  $accountNumber = isset($norekParts[2]) ? trim(preg_replace('/^no\.?\s*rek\.?\s*:?\s*/i', '', $norekParts[2])) : '';
  if ($accountNumber === '' && preg_match('/\d{6,}/', $norekRaw, $mAcc)) {
      $accountNumber = $mAcc[0];
  }

  $isCash = stripos($penjualan->jenis_pembayaran ?? '', 'Cash') !== false;
  $statusRaw = trim($penjualan->status ?? 'Belum Lunas');
  $statusLower = strtolower($statusRaw);
  $isLunas = $statusLower === 'lunas';
  $isBatal = $statusLower === 'batal' || !empty($penjualan->deleted_at);
  $statusBadgeClass = $isBatal ? 'pay-status-batal' : ($isLunas ? 'pay-status-lunas' : 'pay-status-belum');
  $statusDisplayText = !empty($penjualan->deleted_at) ? 'Dihapus' : ($isBatal ? 'Batal' : ($isLunas ? 'Lunas' : 'Belum Lunas'));
  $grandStatusClass = $isBatal ? 'is-batal' : ($isLunas ? 'is-lunas' : 'is-belum');

  // Selaraskan label metode pembayaran agar tidak bertentangan saat invoice sudah dilunasi
  $rawMetode = trim($penjualan->jenis_pembayaran ?? '');
  $metodeDisplay = $rawMetode;
  if ($isLunas && $rawMetode !== '') {
      if (stripos($rawMetode, 'Transfer') !== false) {
          $metodeDisplay = 'Transfer Lunas';
      } elseif (stripos($rawMetode, 'Cash') !== false) {
          $metodeDisplay = 'Cash Lunas';
      } elseif (strtoupper($rawMetode) === 'PO') {
          $metodeDisplay = 'PO (Lunas)';
      }
  }

  $totalHargaNum = (float) ($penjualan->total_harga ?? 0);
  $totalPemNum = (float) ($penjualan->total_pembayaran ?? $totalHargaNum);
  $dpNum = (float) ($penjualan->dp ?? 0);
  $sisaNum = $isLunas ? 0 : (float) ($penjualan->sisa_pembayaran ?? max(0, $totalPemNum - $dpNum));

  // Preload Material records referenced by penjualan_barang.material_id (1 query)
  $decodeMatField = function ($raw) {
      if (is_array($raw)) return array_values($raw);
      if (is_string($raw) && trim($raw) !== '') {
          $decoded = json_decode($raw, true);
          if (is_array($decoded)) return array_values($decoded);
          return [trim($raw)];
      }
      if (is_numeric($raw)) return [$raw];
      return [];
  };

  $allMatIds = [];
  foreach ($penjualan_barang as $pb) {
      foreach ($decodeMatField($pb->material_id ?? null) as $mid) {
          if (is_numeric($mid) && (int)$mid > 0) {
              $allMatIds[] = (int)$mid;
          }
      }
  }
  $materialsMap = !empty($allMatIds)
      ? \App\Models\Material::whereIn('id', array_unique($allMatIds))->get()->keyBy('id')
      : collect();

  // Consistent resolver for Bahan, Ukuran, and Deskripsi (uses Material DB first, then deskripsi_item fallback)
  $resolveItemDetails = function ($jual) use ($decodeMatField, $materialsMap) {
      $text = trim((string) ($jual->deskripsi_item ?? ''));
      $ukuran = '—';

      // 1) Extract Ukuran from deskripsi_item
      if ($text !== '' && preg_match('/(?:uk(?:uran)?\.?\s*[:=-]?\s*)?(\d+(?:[.,]\d+)?\s*[x×]\s*\d+(?:[.,]\d+)?(?:\s*(?:cm|mm|m|meter|inch|in|px))?)/iu', $text, $mUk)) {
          $ukuran = trim(preg_replace('/\s+/', ' ', $mUk[1]));
          $text = str_replace($mUk[0], '', $text);
      } elseif ($text !== '' && preg_match('/(?:uk(?:uran)?\.?\s*[:=-]?\s*)(\d+(?:[.,]\d+)?\s*(?:cm|mm|m|meter|inch|in))/iu', $text, $mUkSingle)) {
          $ukuran = trim(preg_replace('/\s+/', ' ', $mUkSingle[1]));
          $text = str_replace($mUkSingle[0], '', $text);
      }

      // 2) Extract Bahan from deskripsi_item
      $bahanFromDesc = '';
      if ($text !== '' && preg_match('/bahan\s*[:=-]?\s*([^,\n;|]+)/iu', $text, $mBah)) {
          $bahanFromDesc = trim($mBah[1]);
          $text = str_replace($mBah[0], '', $text);
      }

      // 3) Linked Material records from DB
      $matIds = $decodeMatField($jual->material_id ?? null);
      $matPanjangs = $decodeMatField($jual->material_panjang ?? null);
      $matLebars = $decodeMatField($jual->material_lebar ?? null);
      $dbMatNames = [];
      $dbUkuranParts = [];

      foreach ($matIds as $idx => $mid) {
          $matObj = $materialsMap->get((int)$mid);
          if ($matObj && !empty($matObj->jenis_material)) {
              $dbMatNames[] = trim($matObj->jenis_material);
          }
          $p = $matPanjangs[$idx] ?? null;
          $l = $matLebars[$idx] ?? null;
          if ($p !== null && $p !== '' && $l !== null && $l !== '') {
              $unitRaw = strtolower(trim($matObj->satuan ?? ''));
              $unitLen = '';
              if (str_contains($unitRaw, 'cm')) $unitLen = ' cm';
              elseif (str_contains($unitRaw, 'mm')) $unitLen = ' mm';
              elseif ($unitRaw === 'm' || str_contains($unitRaw, 'm²') || str_contains($unitRaw, 'm2')) $unitLen = ' m';
              $dbUkuranParts[] = rtrim(rtrim((string)$p, '0'), '.') . ' x ' . rtrim(rtrim((string)$l, '0'), '.') . $unitLen;
          }
      }

      $bahanList = [];
      if (!empty($dbMatNames)) {
          $bahanList = array_values(array_unique($dbMatNames));
      } elseif ($bahanFromDesc !== '') {
          $bahanList = [$bahanFromDesc];
      }

      $ukuranList = [];
      if ($ukuran !== '—') {
          $ukuranList = [$ukuran];
      } elseif (!empty($dbUkuranParts)) {
          $ukuranList = array_values(array_unique($dbUkuranParts));
      }

      // 4) Clean leftover punctuation from deskripsi
      $descClean = preg_replace('/\s*,\s*,\s*/', ', ', $text);
      $descClean = trim($descClean, " \t\n\r\0\x0B,-;|");
      $descClean = preg_replace('/\s{2,}/', ' ', $descClean);
      if ($descClean === '') {
          $descClean = '—';
      }

      return [
          'desc' => $descClean,
          'bahanList' => !empty($bahanList) ? $bahanList : ['—'],
          'ukuranList' => !empty($ukuranList) ? $ukuranList : ['—'],
      ];
  };

  // Precompute normalized item list so desktop table and mobile cards render identical data
  $normalizedItems = [];
  $totalDescLen = 0;
  foreach ($penjualan_barang as $index => $jual) {
      $itemObj = isset($barang[$index]) ? collect($barang[$index])->first() : null;
      $itemName = $itemObj->jenis_barang ?? '-';
      $parsed = $resolveItemDetails($jual);
      $hargaNum = (float) ($jual->hargaBarang ?? 0);
      $jumlahNum = (float) ($jual->jumlah_harga ?? ($hargaNum * (float) ($jual->qty ?? 0)));
      $descText = $showMaterialCols ? $parsed['desc'] : (trim((string) ($jual->deskripsi_item ?? '')) ?: '—');
      $totalDescLen += mb_strlen($descText);

      $normalizedItems[] = [
          'no' => $index + 1,
          'itemName' => $itemName,
          'desc' => $descText,
          'bahanList' => $parsed['bahanList'],
          'ukuranList' => $parsed['ukuranList'],
          'qtyText' => trim(($jual->qty ?? 0) . ' ' . ($jual->satuan ?? '')),
          'hargaNum' => $hargaNum,
          'jumlahNum' => $jumlahNum,
      ];
  }

  $itemCount = count($normalizedItems);
  if ($defaultPrintSize === 'a6') {
      $isMultiPage = $defaultOrientation === 'portrait'
          ? ($itemCount >= 6 || $totalDescLen > 300)
          : ($itemCount >= 5 || $totalDescLen > 240);
  } elseif ($defaultPrintSize === 'a5') {
      $isMultiPage = $defaultOrientation === 'landscape'
          ? ($itemCount >= 5 || $totalDescLen > 280)
          : ($itemCount >= 8 || $totalDescLen > 420);
  } else {
      $isMultiPage = $defaultOrientation === 'landscape'
          ? ($itemCount >= 9 || $totalDescLen > 520)
          : ($itemCount >= 14 || $totalDescLen > 850);
  }

  $pageTitle = trim(($namaInv ?? 'Invoice') . ' ' . ($penjualan->nomor_invoice ?? '') . ' - ' . ($penjualan->customer ?? ''));
  $ogDesc = 'Status: ' . $statusDisplayText
      . ' | Total: Rp ' . number_format($totalPemNum, 0, ',', '.')
      . (!$isLunas && !$isBatal ? ' | Sisa: Rp ' . number_format($sisaNum, 0, ',', '.') : '')
      . (!empty($penjualan->perusahaan) && $penjualan->perusahaan !== '-' ? ' | ' . $penjualan->perusahaan : '')
      . ' - IBEKAMI.ID';
  $pdfFileName = 'Invoice-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) ($penjualan->nomor_invoice ?? 'IBEKAMI'))
      . (!empty($penjualan->customer) ? '-' . \Illuminate\Support\Str::slug($penjualan->customer) : '')
      . '.pdf';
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
  <meta name="twitter:title" content="{{ $pageTitle }}">
  <meta name="twitter:description" content="{{ $ogDesc }}">
  <meta name="twitter:image" content="{{ asset('images/Ibekami.png') }}">

  <link rel="shortcut icon" href="{{ asset('images/Ibekami.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Dynamic @page size & orientation (A4/A5/A6, Portrait/Landscape) -->
  @php
    $initPageSizeCss = match ($defaultPrintSize) {
        'a6' => $defaultOrientation === 'portrait' ? '105mm 148mm' : '148mm 105mm',
        'a5' => 'A5 ' . $defaultOrientation,
        default => 'A4 ' . $defaultOrientation,
    };
    $initPageMarginCss = match ($defaultPrintSize) {
        'a6' => '4mm',
        'a5' => $defaultOrientation === 'landscape' ? '7mm' : '8mm',
        default => $defaultOrientation === 'landscape' ? '9mm' : '10mm',
    };
  @endphp
  <style id="dynamic-page-style">
    @page {
      size: {{ $initPageSizeCss }};
      margin: {{ $initPageMarginCss }};
    }
  </style>

  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html {
      width: 100%;
      max-width: 100%;
      overflow-x: clip;
      -webkit-text-size-adjust: 100%;
    }

    body {
      margin: 0;
      padding: 20px 16px 32px 16px;
      width: 100%;
      max-width: 100%;
      overflow-x: clip;
      background: #F1F5F9;
      color: #1C1917;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      font-size: 13px;
      line-height: 1.45;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* ACTION TOOLBAR (NON-PRINT) */
    .no-print-bar {
      width: 100%;
      max-width: 860px;
      margin: 0 auto 14px auto;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .no-print-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .no-print-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
    }
    .seg-control {
      display: inline-flex;
      align-items: center;
      background: #FFFFFF;
      border: 1px solid #CBD5E1;
      border-radius: 9px;
      padding: 3px;
      gap: 3px;
    }
    .seg-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 36px;
      padding: 0 12px;
      border-radius: 6px;
      border: none;
      background: transparent;
      color: #475569;
      font-family: inherit;
      font-size: 12.5px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.15s ease, color 0.15s ease;
      white-space: nowrap;
    }
    .seg-btn:hover {
      background: #FFF7ED;
      color: #C2410C;
    }
    .seg-btn.is-active {
      background: #F97316;
      color: #FFFFFF;
    }
    .btn-action {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      min-height: 44px;
      padding: 0 16px;
      border-radius: 9px;
      border: 1px solid #CBD5E1;
      background: #FFFFFF;
      color: #1C1917;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
      text-decoration: none;
      white-space: nowrap;
    }
    .btn-action:hover {
      background: #FFF7ED;
      border-color: #FDBA74;
      color: #C2410C;
    }
    .btn-action.is-primary,
    .btn-action.is-active {
      border-color: #EA580C;
      background: #F97316;
      color: #FFFFFF;
    }
    .btn-action.is-primary:hover,
    .btn-action.is-active:hover {
      background: #EA580C;
      color: #FFFFFF;
    }
    .btn-action.is-dark {
      border-color: #1C1917;
      background: #1C1917;
      color: #FFFFFF;
    }
    .btn-action.is-dark:hover {
      background: #292524;
      color: #FFFFFF;
    }
    .btn-action:disabled {
      opacity: 0.65;
      cursor: wait;
    }
    .no-print-hint {
      font-size: 12px;
      color: #64748B;
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 8px 12px;
      line-height: 1.45;
    }
    .no-print-hint strong {
      color: #334155;
    }
    .share-toast {
      position: fixed;
      left: 50%;
      bottom: 20px;
      transform: translateX(-50%) translateY(16px);
      background: #1C1917;
      color: #FFFFFF;
      padding: 10px 18px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 600;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.22);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s ease, transform 0.2s ease;
      z-index: 9999;
    }
    .share-toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    /* MAIN INVOICE SHEET */
    .invoice-sheet {
      position: relative;
      width: 100%;
      max-width: 860px;
      margin: 0 auto;
      background: #FFFFFF;
      border-radius: 8px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      min-height: 620px;
    }
    .watermark-bg {
      position: absolute;
      top: 48%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-24deg);
      font-size: clamp(54px, 12vw, 108px);
      font-weight: 800;
      color: rgba(15, 23, 42, 0.045);
      text-transform: uppercase;
      letter-spacing: 0.14em;
      pointer-events: none;
      z-index: 1;
      white-space: nowrap;
      user-select: none;
    }

    /* TOP HEADER */
    .inv-header {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: stretch;
      min-height: 82px;
      width: 100%;
    }
    .inv-brand-box {
      width: 210px;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 10px 14px 8px 16px;
      background: #FFFFFF;
    }
    .inv-brand-logo {
      height: 40px;
      max-width: 100%;
      width: auto;
      object-fit: contain;
    }
    .inv-brand-text {
      margin-top: 3px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.04em;
      line-height: 1.2;
      text-align: center;
      color: #111827;
    }
    .inv-brand-tagline {
      margin-top: 2px;
      font-size: 8px;
      font-weight: 600;
      letter-spacing: 0.005em;
      line-height: 1.25;
      text-align: center;
      color: #374151;
    }
    .inv-orange-banner {
      position: relative;
      flex: 1;
      min-width: 0;
      background: #F5821F;
      border-bottom-left-radius: 40px;
      display: flex;
      align-items: center;
      padding: 16px 32px 18px 36px;
      overflow: hidden;
    }
    .inv-orange-banner h1 {
      margin: 0;
      font-size: 34px;
      font-weight: 800;
      color: #FFFFFF;
      letter-spacing: -0.02em;
      position: relative;
      z-index: 2;
    }
    .banner-orb-1 {
      position: absolute;
      right: 12px;
      top: -28px;
      width: 68px;
      height: 68px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.16);
    }
    .banner-orb-2 {
      position: absolute;
      right: 14px;
      bottom: -32px;
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.72);
    }
    .banner-orb-3 {
      position: absolute;
      right: 98px;
      bottom: 16px;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.88);
    }

    /* BODY */
    .inv-body {
      position: relative;
      z-index: 2;
      padding: 20px 32px 24px 32px;
      flex: 1;
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    /* META ROW */
    .inv-meta-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
      gap: 16px 24px;
      margin-bottom: 20px;
    }
    .bill-to-wrap {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      flex: 1 1 280px;
      min-width: 0;
    }
    .bill-to-content {
      min-width: 0;
      flex: 1;
    }
    .bill-to-label {
      font-size: 12px;
      font-weight: 700;
      color: #A16207;
      padding-top: 3px;
      white-space: nowrap;
    }
    .bill-to-name {
      font-size: 17px;
      font-weight: 800;
      color: #111827;
      line-height: 1.25;
      margin-bottom: 6px;
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .bill-to-line {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      font-size: 12.5px;
      color: #374151;
      margin-bottom: 3px;
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .bill-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #F5821F;
      flex-shrink: 0;
      margin-top: 6px;
    }
    .inv-info-grid {
      display: grid;
      grid-template-columns: auto auto;
      gap: 5px 12px;
      font-size: 12.5px;
      padding-top: 2px;
      align-items: center;
      flex-shrink: 0;
    }
    .inv-info-label {
      color: #6B7280;
      white-space: nowrap;
    }
    .inv-info-val {
      font-weight: 700;
      color: #111827;
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .pay-status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 2px 10px;
      border-radius: 999px;
      font-size: 11.5px;
      font-weight: 700;
      line-height: 1.4;
      white-space: nowrap;
    }
    .pay-status-badge .dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
    }
    .pay-status-lunas {
      background: #DCFCE7;
      color: #15803D;
    }
    .pay-status-lunas .dot { background: #16A34A; }
    .pay-status-belum {
      background: #FEF3C7;
      color: #B45309;
    }
    .pay-status-belum .dot { background: #D97706; }
    .pay-status-batal {
      background: #FEE2E2;
      color: #B91C1C;
    }
    .pay-status-batal .dot { background: #DC2626; }

    /* DESKTOP TABLE */
    .inv-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 22px;
      table-layout: auto;
    }
    .inv-table thead tr {
      background: #FDF1E6;
    }
    .inv-table thead th {
      padding: 9px 10px;
      font-size: 12px;
      font-weight: 700;
      color: #1C1917;
      text-align: left;
      white-space: nowrap;
    }
    .inv-table thead th:first-child {
      border-top-left-radius: 8px;
      border-bottom-left-radius: 8px;
      width: 36px;
      text-align: center;
    }
    .inv-table thead th:last-child {
      border-top-right-radius: 8px;
      border-bottom-right-radius: 8px;
    }
    .inv-table tbody td {
      padding: 10px 10px;
      border-bottom: 1px solid #F1F5F9;
      font-size: 12px;
      color: #1F2937;
      vertical-align: top;
      overflow-wrap: break-word;
      word-break: normal;
    }
    .inv-table tbody td:first-child {
      text-align: center;
      color: #6B7280;
    }
    .inv-table .col-item {
      font-weight: 700;
      color: #111827;
    }
    .inv-table .col-num {
      text-align: right;
      white-space: nowrap;
    }
    .inv-table .col-total {
      text-align: right;
      font-weight: 700;
      color: #111827;
      white-space: nowrap;
    }
    .inv-table .col-center {
      text-align: center;
      white-space: nowrap;
    }

    /* MOBILE ITEM CARDS (shown only on screen < 640px) */
    .inv-cards-mobile {
      display: none;
    }
    .inv-m-card {
      border: 1px solid #E7E5E4;
      border-radius: 10px;
      background: #FFFFFF;
      padding: 13px 14px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      min-width: 0;
      max-width: 100%;
    }
    .inv-m-card-head {
      display: flex;
      align-items: flex-start;
      gap: 9px;
      min-width: 0;
    }
    .inv-m-no {
      flex-shrink: 0;
      min-width: 24px;
      height: 24px;
      padding: 0 6px;
      border-radius: 6px;
      background: #FDF1E6;
      color: #C2410C;
      font-size: 12px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .inv-m-title {
      font-size: 14.5px;
      font-weight: 800;
      color: #111827;
      line-height: 1.3;
      min-width: 0;
      flex: 1;
      overflow-wrap: break-word;
      word-break: normal;
    }
    .inv-m-desc {
      font-size: 13.5px;
      color: #374151;
      line-height: 1.5;
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .inv-m-specs {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      min-width: 0;
      max-width: 100%;
    }
    .inv-m-spec-pill {
      display: inline-block;
      max-width: 100%;
      padding: 4px 9px;
      border-radius: 6px;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      font-size: 12.5px;
      line-height: 1.45;
      color: #334155;
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .inv-m-spec-pill strong {
      color: #64748B;
      font-weight: 600;
      margin-right: 4px;
    }
    .inv-m-calc {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 10px;
      padding-top: 8px;
      border-top: 1px dashed #E7E5E4;
      flex-wrap: wrap;
    }
    .inv-m-qty-price {
      font-size: 13px;
      color: #57534E;
      font-weight: 500;
    }
    .inv-m-subtotal {
      font-size: 15px;
      font-weight: 800;
      color: #111827;
      white-space: nowrap;
    }

    /* BOTTOM 3-COL SECTION */
    .inv-bottom-grid {
      margin-top: auto;
      display: grid;
      grid-template-columns: minmax(195px, 235px) minmax(175px, 1fr) minmax(215px, 260px);
      gap: 18px;
      align-items: end;
      padding-top: 8px;
    }

    /* BANK CARD */
    .bank-card {
      background: #FDF5EC;
      border-radius: 0 14px 14px 0;
      padding: 14px 18px 14px 32px;
      margin-left: -32px;
    }
    .bank-label {
      font-size: 11px;
      color: #78716C;
      margin-bottom: 4px;
    }
    .bank-name {
      font-size: 13.5px;
      font-weight: 800;
      color: #1C1917;
      margin-bottom: 2px;
    }
    .bank-holder {
      font-size: 12px;
      color: #44403C;
      margin-bottom: 5px;
      overflow-wrap: anywhere;
    }
    .bank-number {
      font-size: 17px;
      font-weight: 800;
      color: #B45309;
      letter-spacing: 0.02em;
      overflow-wrap: anywhere;
    }

    /* SIGNATURES */
    .sig-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      align-items: start;
      padding: 0 4px 4px 4px;
    }
    .sig-box {
      text-align: center;
      min-width: 0;
    }
    .sig-space {
      position: relative;
      height: 62px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .sig-stamp {
      position: absolute;
      height: 56px;
      left: 50%;
      transform: translateX(-72%);
      opacity: 0.85;
      z-index: 1;
    }
    .sig-ttd {
      position: absolute;
      height: 58px;
      left: 50%;
      transform: translateX(-28%);
      z-index: 2;
    }
    .sig-paraf {
      height: 52px;
      width: auto;
      max-width: 120px;
      display: block;
      margin: 0 auto;
    }
    .sig-line {
      border-top: 1px solid #1C1917;
      margin: 0 auto 6px auto;
      width: 100%;
      max-width: 150px;
    }
    .sig-name {
      font-size: 12px;
      font-weight: 700;
      color: #111827;
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .sig-role {
      font-size: 11px;
      color: #6B7280;
      margin-top: 1px;
    }

    /* TOTALS */
    .totals-box {
      width: 100%;
    }
    .total-line {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 8px;
      padding: 4px 0;
      font-size: 12.5px;
      color: #1F2937;
    }
    .total-line-val {
      font-weight: 600;
      color: #111827;
      white-space: nowrap;
    }
    .total-divider {
      border: none;
      border-top: 2px solid #D97706;
      margin: 7px 0 9px 0;
    }
    .grand-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }
    .grand-label {
      font-size: 13px;
      font-weight: 800;
      color: #111827;
    }
    .grand-status {
      font-size: 11px;
      font-weight: 600;
      margin-top: 1px;
    }
    .grand-status.is-lunas { color: #15803D; }
    .grand-status.is-belum { color: #B45309; }
    .grand-status.is-batal { color: #DC2626; }
    .grand-amount {
      font-size: 21px;
      font-weight: 800;
      color: #B45309;
      letter-spacing: -0.02em;
      white-space: nowrap;
    }
    .grand-amount.is-lunas { color: #15803D; }
    .grand-amount.is-batal { color: #DC2626; }

    /* FOOTER BANNER */
    .inv-footer {
      position: relative;
      z-index: 2;
      background: #F5821F;
      color: #FFFFFF;
      padding: 14px 36px 15px 104px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
      overflow: hidden;
    }
    .footer-left {
      position: relative;
      z-index: 2;
      font-size: 11.5px;
      line-height: 1.5;
      overflow-wrap: anywhere;
    }
    .footer-wa {
      font-weight: 700;
      margin-top: 2px;
    }
    .footer-right {
      position: relative;
      z-index: 2;
      text-align: right;
      font-size: 11.5px;
      line-height: 1.5;
      padding-right: 40px;
    }
    .foot-orb-l1 {
      position: absolute;
      left: -18px;
      bottom: -36px;
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: rgba(180, 83, 9, 0.35);
    }
    .foot-orb-l2 {
      position: absolute;
      left: 56px;
      top: 14px;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.55);
    }
    .foot-orb-r1 {
      position: absolute;
      right: 14px;
      top: 10px;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.78);
    }
    .foot-orb-r2 {
      position: absolute;
      right: -12px;
      bottom: -14px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.25);
    }
    .foot-orb-r3 {
      position: absolute;
      right: 4px;
      bottom: 8px;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.92);
    }

    /* COPY MODE: OTOMATIS HITAM PUTIH (LAYAR & CETAK) */
    .invoice-sheet.is-copy {
      filter: grayscale(100%);
      -webkit-filter: grayscale(100%);
    }
    .invoice-sheet.is-copy .inv-orange-banner,
    .invoice-sheet.is-copy .inv-footer {
      background: #262626 !important;
      color: #FFFFFF !important;
    }
    .invoice-sheet.is-copy .foot-orb-l1 {
      background: rgba(255, 255, 255, 0.16) !important;
    }
    .invoice-sheet.is-copy .inv-table thead tr,
    .invoice-sheet.is-copy .bank-card,
    .invoice-sheet.is-copy .inv-m-no {
      background: #F3F4F6 !important;
      color: #111827 !important;
    }
    .invoice-sheet.is-copy .bill-to-label,
    .invoice-sheet.is-copy .bank-number,
    .invoice-sheet.is-copy .grand-amount,
    .invoice-sheet.is-copy .grand-amount.is-lunas,
    .invoice-sheet.is-copy .grand-amount.is-batal,
    .invoice-sheet.is-copy .grand-status,
    .invoice-sheet.is-copy .grand-status.is-lunas,
    .invoice-sheet.is-copy .grand-status.is-belum,
    .invoice-sheet.is-copy .grand-status.is-batal {
      color: #111827 !important;
    }
    .invoice-sheet.is-copy .bill-dot {
      background: #374151 !important;
    }
    .invoice-sheet.is-copy .total-divider {
      border-top-color: #1F2937 !important;
    }
    .invoice-sheet.is-copy .pay-status-badge {
      background: #F3F4F6 !important;
      color: #111827 !important;
      border: 1px solid #D1D5DB !important;
    }
    .invoice-sheet.is-copy .pay-status-badge .dot {
      background: #111827 !important;
    }
    .invoice-sheet.is-copy .inv-brand-logo,
    .invoice-sheet.is-copy .sig-stamp,
    .invoice-sheet.is-copy .sig-ttd {
      filter: grayscale(100%) contrast(1.1) !important;
      -webkit-filter: grayscale(100%) contrast(1.1) !important;
    }

    /* =======================================================
       RESPONSIVE: TABLET & HP LANDSCAPE (640px - 860px)
       ======================================================= */
    @media screen and (max-width: 860px) {
      body {
        padding: 14px 12px 24px 12px;
      }
      .inv-brand-box {
        width: 138px;
        padding: 10px 12px 8px 14px;
      }
      .inv-brand-logo {
        height: 40px;
      }
      .inv-orange-banner {
        padding: 14px 20px 16px 26px;
        border-bottom-left-radius: 30px;
      }
      .inv-orange-banner h1 {
        font-size: 28px;
      }
      .inv-body {
        padding: 16px 20px 20px 20px;
      }
      .inv-table thead th,
      .inv-table tbody td {
        padding: 8px 6px;
        font-size: 11.5px;
      }
      .inv-bottom-grid {
        grid-template-columns: minmax(160px, 1fr) minmax(150px, 1fr) minmax(185px, 1.15fr);
        gap: 14px;
      }
      .bank-card {
        margin-left: -20px;
        padding: 12px 14px 12px 20px;
      }
      .bank-number {
        font-size: 15px;
      }
      .grand-amount {
        font-size: 18px;
      }
      .inv-footer {
        padding: 14px 20px 14px 74px;
      }
      .footer-right {
        padding-right: 24px;
      }
    }

    /* =======================================================
       RESPONSIVE: HP PORTRAIT (< 640px: 360px - 430px)
       ======================================================= */
    @media screen and (max-width: 639.98px) {
      body {
        padding: 10px 10px 24px 10px;
        font-size: 14px;
      }
      .no-print-actions {
        flex-direction: column;
        align-items: stretch;
      }
      .no-print-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
      }
      .no-print-group.no-print-group-controls {
        display: flex;
        flex-direction: column;
        gap: 8px;
      }
      .seg-control {
        width: 100%;
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: 1fr;
      }
      .seg-btn {
        min-height: 40px;
        width: 100%;
      }
      .no-print-group.no-print-group-actions {
        grid-template-columns: 1fr 1fr;
      }
      .no-print-group.no-print-group-actions .btn-print-main {
        grid-column: 1 / -1;
      }
      .btn-action {
        width: 100%;
        padding: 0 12px;
        font-size: 13.5px;
      }
      .no-print-hint {
        font-size: 12.5px;
      }
      .invoice-sheet {
        min-height: 0;
        border-radius: 10px;
      }
      .inv-header {
        min-height: 68px;
      }
      .inv-brand-box {
        width: 148px;
        padding: 8px 10px 8px 12px;
      }
      .inv-brand-logo {
        height: 30px;
      }
      .inv-brand-text {
        font-size: 9.5px;
      }
      .inv-brand-tagline {
        font-size: 6.8px;
      }
      .inv-orange-banner {
        border-bottom-left-radius: 26px;
        padding: 12px 16px 14px 20px;
      }
      .inv-orange-banner h1 {
        font-size: 24px;
      }
      .banner-orb-1 { width: 42px; height: 42px; right: 6px; top: -18px; }
      .banner-orb-2 { width: 40px; height: 40px; right: 8px; bottom: -20px; }
      .banner-orb-3 { width: 12px; height: 12px; right: 56px; bottom: 10px; }

      .inv-body {
        padding: 16px 14px 18px 14px;
      }
      .inv-meta-row {
        flex-direction: column;
        gap: 14px;
        margin-bottom: 16px;
      }
      .bill-to-wrap {
        flex-direction: column;
        gap: 4px;
        flex: none;
        width: 100%;
      }
      .bill-to-label {
        font-size: 13px;
        padding-top: 0;
      }
      .bill-to-name {
        font-size: 18px;
      }
      .bill-to-line {
        font-size: 13.5px;
      }
      .inv-info-grid {
        width: 100%;
        grid-template-columns: auto 1fr;
        gap: 6px 12px;
        font-size: 13.5px;
        background: #FAFAF9;
        border: 1px solid #F1F5F9;
        border-radius: 10px;
        padding: 12px 14px;
      }
      .pay-status-badge {
        font-size: 12.5px;
      }

      /* Switch table -> stacked mobile cards */
      .inv-table {
        display: none !important;
      }
      .inv-cards-mobile {
        display: flex !important;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 18px;
      }

      /* Stack bottom blocks vertically */
      .inv-bottom-grid {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        padding-top: 4px;
      }
      .inv-bottom-totals {
        order: 1;
        background: #FFFBF7;
        border: 1px solid #FED7AA;
        border-radius: 12px;
        padding: 14px;
      }
      .inv-bottom-bank {
        order: 2;
      }
      .inv-bottom-sigs {
        order: 3;
      }
      .total-line {
        font-size: 14px;
      }
      .grand-label {
        font-size: 14.5px;
      }
      .grand-status {
        font-size: 12.5px;
      }
      .grand-amount {
        font-size: 20px;
      }
      .bank-card {
        margin-left: 0;
        border-radius: 12px;
        padding: 14px 16px;
      }
      .bank-label { font-size: 12.5px; }
      .bank-name { font-size: 14.5px; }
      .bank-holder { font-size: 13.5px; }
      .bank-number { font-size: 18px; }

      .sig-grid {
        gap: 14px;
        padding: 4px 0;
      }
      .sig-name { font-size: 13px; }
      .sig-role { font-size: 12px; }

      .inv-footer {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px 16px 18px 16px;
        gap: 8px;
      }
      .footer-left,
      .footer-right {
        font-size: 13px;
        text-align: left;
        padding-right: 0;
      }
      .foot-orb-l2,
      .foot-orb-r1,
      .foot-orb-r3 {
        display: none;
      }
    }

    /* =======================================================
       CLIENT-SIDE PDF EXPORT MODE (html2pdf.js)
       Forces desktop/print table layout even on mobile devices
       ======================================================= */
    html.pdf-export-html,
    .pdf-export-active {
      background: #FFFFFF !important;
      padding: 0 !important;
      margin: 0 !important;
      width: auto !important;
      max-width: none !important;
      overflow: visible !important;
    }
    .pdf-export-active .no-print,
    .pdf-export-active .no-print-bar {
      display: none !important;
    }
    .pdf-export-active .invoice-sheet {
      margin: 0 !important;
      box-shadow: none !important;
      border-radius: 0 !important;
      overflow: hidden !important;
      flex-direction: column !important;
    }
    .pdf-export-active .inv-header {
      min-height: 78px !important;
    }
    .pdf-export-active .inv-brand-box {
      width: 205px !important;
      padding: 8px 12px 6px 14px !important;
    }
    .pdf-export-active .inv-brand-logo {
      height: 38px !important;
    }
    .pdf-export-active .inv-brand-text {
      font-size: 10.5px !important;
    }
    .pdf-export-active .inv-brand-tagline {
      font-size: 7.5px !important;
    }
    .pdf-export-active .inv-orange-banner {
      border-bottom-left-radius: 36px !important;
      padding: 14px 28px 16px 32px !important;
    }
    .pdf-export-active .inv-orange-banner h1 {
      font-size: 32px !important;
    }
    .pdf-export-active .inv-body {
      flex: 1 1 auto !important;
      display: flex !important;
      flex-direction: column !important;
      padding: 16px 22px 18px 22px !important;
    }
    .pdf-export-active .invoice-sheet.is-multipage .inv-body {
      display: block !important;
      flex: none !important;
    }
    .pdf-export-active .bill-to-label { font-size: 12px !important; padding-top: 3px !important; }
    .pdf-export-active .bill-to-name { font-size: 17px !important; }
    .pdf-export-active .bill-to-line { font-size: 12.5px !important; }
    .pdf-export-active .inv-table {
      display: table !important;
      width: 100% !important;
    }
    .pdf-export-active .inv-table thead th,
    .pdf-export-active .inv-table tbody td {
      padding: 9px 8px !important;
      font-size: 12px !important;
    }
    .pdf-export-active .inv-table tbody td {
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .pdf-export-active .inv-cards-mobile {
      display: none !important;
    }
    .pdf-export-active .inv-meta-row {
      flex-direction: row !important;
      flex-wrap: nowrap !important;
      justify-content: space-between !important;
    }
    .pdf-export-active .bill-to-wrap {
      flex-direction: row !important;
      width: auto !important;
    }
    .pdf-export-active .inv-info-grid {
      width: auto !important;
      background: transparent !important;
      border: none !important;
      padding: 0 !important;
    }
    .pdf-export-active .inv-bottom-grid {
      display: grid !important;
      grid-template-columns: 30% 34% 32% !important;
      gap: 2% !important;
      align-items: end !important;
    }
    .pdf-export-active .inv-bottom-totals {
      order: initial !important;
      background: transparent !important;
      border: none !important;
      padding: 0 !important;
    }
    .pdf-export-active .inv-bottom-bank { order: initial !important; }
    .pdf-export-active .inv-bottom-sigs { order: initial !important; }
    .pdf-export-active .bank-card {
      margin-left: -22px !important;
      padding: 12px 14px 12px 22px !important;
      border-radius: 0 12px 12px 0 !important;
    }
    .pdf-export-active .inv-footer {
      flex-direction: row !important;
      align-items: center !important;
      padding: 12px 24px 12px 72px !important;
    }
    .pdf-export-active .footer-left,
    .pdf-export-active .footer-right {
      font-size: 11.5px !important;
    }
    .pdf-export-active .footer-right {
      text-align: right !important;
      padding-right: 26px !important;
    }

    /* Compact PDF export scaling for A5 & A6 so columns never overflow horizontally */
    html.print-a5.pdf-export-active .inv-brand-box { width: 150px !important; padding: 6px 8px !important; }
    html.print-a5.pdf-export-active .inv-brand-logo { height: 28px !important; }
    html.print-a5.pdf-export-active .inv-brand-text { font-size: 8.5px !important; }
    html.print-a5.pdf-export-active .inv-brand-tagline { font-size: 6px !important; }
    html.print-a5.pdf-export-active .inv-orange-banner { padding: 10px 18px 12px 22px !important; }
    html.print-a5.pdf-export-active .inv-orange-banner h1 { font-size: 22px !important; }
    html.print-a5.pdf-export-active .inv-body { padding: 12px 14px !important; }
    html.print-a5.pdf-export-active .bill-to-label,
    html.print-a5.pdf-export-active .bill-to-line,
    html.print-a5.pdf-export-active .inv-info-grid,
    html.print-a5.pdf-export-active .inv-table thead th,
    html.print-a5.pdf-export-active .inv-table tbody td { font-size: 9.5px !important; padding: 5px 4px !important; }
    html.print-a5.pdf-export-active .bill-to-name { font-size: 13px !important; }
    html.print-a5.pdf-export-active .bank-card { margin-left: -14px !important; padding: 8px 10px 8px 14px !important; }
    html.print-a5.pdf-export-active .bank-number { font-size: 12.5px !important; }
    html.print-a5.pdf-export-active .grand-amount { font-size: 15px !important; }
    html.print-a5.pdf-export-active .inv-footer { padding: 9px 16px 9px 44px !important; }
    html.print-a5.pdf-export-active .footer-left,
    html.print-a5.pdf-export-active .footer-right { font-size: 9px !important; }

    html.print-a6.pdf-export-active .inv-brand-box { width: 115px !important; padding: 5px 6px !important; }
    html.print-a6.pdf-export-active .inv-brand-logo { height: 22px !important; }
    html.print-a6.pdf-export-active .inv-brand-text { font-size: 7px !important; }
    html.print-a6.pdf-export-active .inv-brand-tagline { font-size: 5px !important; }
    html.print-a6.pdf-export-active .inv-orange-banner { padding: 8px 14px 8px 16px !important; }
    html.print-a6.pdf-export-active .inv-orange-banner h1 { font-size: 18px !important; }
    html.print-a6.pdf-export-active .inv-body { padding: 8px 10px !important; }
    html.print-a6.pdf-export-active .bill-to-label,
    html.print-a6.pdf-export-active .bill-to-line,
    html.print-a6.pdf-export-active .inv-info-grid,
    html.print-a6.pdf-export-active .inv-table thead th,
    html.print-a6.pdf-export-active .inv-table tbody td { font-size: 8px !important; padding: 3.5px 3px !important; }
    html.print-a6.pdf-export-active .bill-to-name { font-size: 11px !important; }
    html.print-a6.pdf-export-active .bank-card { margin-left: -10px !important; padding: 6px 8px 6px 10px !important; }
    html.print-a6.pdf-export-active .bank-label,
    html.print-a6.pdf-export-active .bank-holder,
    html.print-a6.pdf-export-active .sig-role,
    html.print-a6.pdf-export-active .total-line { font-size: 7.5px !important; }
    html.print-a6.pdf-export-active .bank-name,
    html.print-a6.pdf-export-active .sig-name,
    html.print-a6.pdf-export-active .grand-label { font-size: 8.5px !important; }
    html.print-a6.pdf-export-active .bank-number { font-size: 10.5px !important; }
    html.print-a6.pdf-export-active .grand-amount { font-size: 12.5px !important; }
    html.print-a6.pdf-export-active .sig-space { height: 34px !important; }
    html.print-a6.pdf-export-active .sig-stamp,
    html.print-a6.pdf-export-active .sig-ttd { height: 32px !important; }
    html.print-a6.pdf-export-active .inv-footer { padding: 7px 12px 7px 32px !important; }
    html.print-a6.pdf-export-active .footer-left,
    html.print-a6.pdf-export-active .footer-right { font-size: 7.5px !important; padding-right: 12px !important; }

    /* =======================================================
       PRINT CSS: FLUID A4 (DEFAULT) & A5
       Never uses fixed A6/px widths; fills 100% printable area
       ======================================================= */
    @media print {
      html, body {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
        background: #FFFFFF !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .no-print,
      .no-print-bar,
      .share-toast {
        display: none !important;
      }

      /* Always print desktop table layout, even from mobile */
      .inv-table {
        display: table !important;
        width: 100% !important;
        page-break-inside: auto;
        break-inside: auto;
      }
      .inv-cards-mobile {
        display: none !important;
      }
      .inv-table thead {
        display: table-header-group;
      }
      .inv-table tr {
        page-break-inside: avoid;
        break-inside: avoid;
      }

      /* Fluid full-width sheet — gunakan min-height mm sesuai ukuran kertas (aman dari overflow ke hal. 2, footer tetap nempel di bawah hal. 1) */
      .invoice-sheet {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        overflow: visible !important;
        display: flex !important;
        flex-direction: column !important;
        height: auto !important;
      }
      .invoice-sheet:not(.is-multipage) {
        min-height: 274mm !important;
      }
      html.print-a4.orient-landscape .invoice-sheet:not(.is-multipage) {
        min-height: 189mm !important;
      }
      html.print-a5 .invoice-sheet:not(.is-multipage) {
        min-height: 191mm !important;
      }
      html.print-a5.orient-landscape .invoice-sheet:not(.is-multipage) {
        min-height: 131mm !important;
      }
      html.print-a6 .invoice-sheet:not(.is-multipage) {
        min-height: 94mm !important;
      }
      html.print-a6.orient-portrait .invoice-sheet:not(.is-multipage) {
        min-height: 137mm !important;
      }
      .inv-body {
        flex: 1 0 auto !important;
        display: flex !important;
        flex-direction: column !important;
      }
      .invoice-sheet.is-multipage {
        display: block !important;
        min-height: 0 !important;
        height: auto !important;
      }
      .invoice-sheet.is-multipage .inv-body {
        display: block !important;
        flex: none !important;
      }

      .watermark-bg {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-24deg);
        font-size: 68pt;
        letter-spacing: 0.14em;
      }

      /* Force desktop horizontal structure even if printed from a narrow phone viewport */
      .inv-meta-row {
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: space-between !important;
        gap: 6mm;
        margin-bottom: 5mm;
      }
      .bill-to-wrap {
        flex-direction: row !important;
        gap: 4mm;
        flex: 1 1 auto !important;
        width: auto !important;
      }
      .inv-info-grid {
        width: auto !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        gap: 1.2mm 4mm;
      }

      /* Bottom block & footer stay intact and never split across pages */
      .inv-bottom-grid {
        display: grid !important;
        grid-template-columns: 30% 34% 32% !important;
        gap: 2% !important;
        align-items: end !important;
        padding-top: 3mm;
        page-break-inside: avoid;
        break-inside: avoid;
        page-break-after: avoid;
        break-after: avoid;
      }
      .inv-bottom-totals {
        order: initial !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
      }
      .inv-bottom-bank { order: initial !important; }
      .inv-bottom-sigs { order: initial !important; }

      .inv-footer {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        page-break-inside: avoid;
        break-inside: avoid;
        page-break-before: avoid;
        break-before: avoid;
      }
      .footer-right {
        text-align: right !important;
      }
      .foot-orb-l2,
      .foot-orb-r1,
      .foot-orb-r3 {
        display: block !important;
      }

      /* --- A4 PRINT SCALE (DEFAULT) --- */
      body {
        font-size: 9.5pt;
        line-height: 1.4;
      }
      .inv-header {
        min-height: 22mm;
      }
      .inv-brand-box {
        width: 54mm;
        padding: 2.5mm 3.5mm 2mm 4mm;
      }
      .inv-brand-logo {
        height: 11.5mm;
      }
      .inv-brand-text {
        font-size: 8.5pt;
      }
      .inv-brand-tagline {
        font-size: 6pt;
      }
      .inv-orange-banner {
        border-bottom-left-radius: 10mm;
        padding: 4mm 10mm 4mm 11mm;
      }
      .inv-orange-banner h1 {
        font-size: 24pt;
      }
      .inv-body {
        padding: 6mm 8mm 6mm 8mm;
      }
      .bill-to-label { font-size: 9pt; }
      .bill-to-name { font-size: 13.5pt; margin-bottom: 1.5mm; }
      .bill-to-line { font-size: 9pt; gap: 2mm; margin-bottom: 1mm; }
      .bill-dot { width: 1.8mm; height: 1.8mm; margin-top: 1.4mm; }
      .inv-info-grid { font-size: 9pt; }
      .pay-status-badge { font-size: 8.5pt; padding: 0.6mm 2.8mm; }
      .inv-table { margin-bottom: 6mm; }
      .inv-table thead th { padding: 2.4mm 2.2mm; font-size: 9pt; }
      .inv-table tbody td { padding: 2.4mm 2.2mm; font-size: 9pt; }
      .bank-card {
        margin-left: -8mm;
        padding: 3.5mm 4mm 3.5mm 8mm;
        border-radius: 0 3.5mm 3.5mm 0;
      }
      .bank-label { font-size: 8pt; }
      .bank-name { font-size: 10pt; }
      .bank-holder { font-size: 8.5pt; }
      .bank-number { font-size: 12.5pt; }
      .sig-space { height: 16mm; }
      .sig-stamp { height: 15mm; }
      .sig-ttd { height: 15.5mm; }
      .sig-paraf { height: 13.5mm; }
      .sig-name { font-size: 9pt; }
      .sig-role { font-size: 8pt; }
      .total-line { font-size: 9.5pt; padding: 1mm 0; }
      .grand-label { font-size: 10pt; }
      .grand-status { font-size: 8pt; }
      .grand-amount { font-size: 16pt; }
      .inv-footer {
        padding: 4mm 9mm 4mm 24mm;
      }
      .footer-left, .footer-right { font-size: 8.5pt; line-height: 1.45; }
      .footer-right { padding-right: 11mm; }

      /* --- A5 PRINT SCALE (when html.print-a5) --- */
      html.print-a5 body {
        font-size: 7.5pt;
        line-height: 1.32;
      }
      html.print-a5 .watermark-bg {
        font-size: 48pt;
      }
      html.print-a5 .inv-header {
        min-height: 15mm;
      }
      html.print-a5 .inv-brand-box {
        width: 39mm;
        padding: 1.8mm 2.5mm 1.5mm 3mm;
      }
      html.print-a5 .inv-brand-logo {
        height: 8.5mm;
      }
      html.print-a5 .inv-brand-text {
        font-size: 6.5pt;
      }
      html.print-a5 .inv-brand-tagline {
        font-size: 4.6pt;
      }
      html.print-a5 .inv-orange-banner {
        border-bottom-left-radius: 7mm;
        padding: 2.5mm 7mm 3mm 8mm;
      }
      html.print-a5 .inv-orange-banner h1 {
        font-size: 17pt;
      }
      html.print-a5 .banner-orb-1 { width: 34px; height: 34px; right: 5px; top: -14px; }
      html.print-a5 .banner-orb-2 { width: 30px; height: 30px; right: 6px; bottom: -15px; }
      html.print-a5 .banner-orb-3 { width: 9px; height: 9px; right: 44px; bottom: 7px; }
      html.print-a5 .inv-body {
        padding: 4mm 5mm 4mm 5mm;
      }
      html.print-a5 .inv-meta-row {
        gap: 3mm;
        margin-bottom: 3.5mm;
      }
      html.print-a5 .bill-to-wrap {
        gap: 2.5mm;
      }
      html.print-a5 .bill-to-label { font-size: 7pt; }
      html.print-a5 .bill-to-name { font-size: 10pt; margin-bottom: 1mm; }
      html.print-a5 .bill-to-line { font-size: 7pt; gap: 1.5mm; margin-bottom: 0.6mm; }
      html.print-a5 .bill-dot { width: 1.4mm; height: 1.4mm; margin-top: 1.1mm; }
      html.print-a5 .inv-info-grid { font-size: 7pt; gap: 0.8mm 2.5mm; }
      html.print-a5 .pay-status-badge { font-size: 6.5pt; padding: 0.4mm 2mm; }
      html.print-a5 .inv-table { margin-bottom: 4mm; }
      html.print-a5 .inv-table thead th { padding: 1.6mm 1.4mm; font-size: 7pt; }
      html.print-a5 .inv-table tbody td { padding: 1.6mm 1.4mm; font-size: 7pt; }
      html.print-a5 .inv-table thead th:first-child { width: 6mm; }
      html.print-a5 .bank-card {
        margin-left: -5mm;
        padding: 2.2mm 3mm 2.2mm 5mm;
        border-radius: 0 2.5mm 2.5mm 0;
      }
      html.print-a5 .bank-label { font-size: 6pt; }
      html.print-a5 .bank-name { font-size: 7.5pt; }
      html.print-a5 .bank-holder { font-size: 6.5pt; }
      html.print-a5 .bank-number { font-size: 9.5pt; }
      html.print-a5 .sig-grid { gap: 3mm; }
      html.print-a5 .sig-space { height: 12mm; }
      html.print-a5 .sig-stamp { height: 11mm; }
      html.print-a5 .sig-ttd { height: 11.5mm; }
      html.print-a5 .sig-paraf { height: 10mm; }
      html.print-a5 .sig-name { font-size: 7pt; }
      html.print-a5 .sig-role { font-size: 6pt; }
      html.print-a5 .total-line { font-size: 7pt; padding: 0.6mm 0; }
      html.print-a5 .total-divider { margin: 1.5mm 0 2mm 0; }
      html.print-a5 .grand-label { font-size: 7.5pt; }
      html.print-a5 .grand-status { font-size: 6pt; }
      html.print-a5 .grand-amount { font-size: 11.5pt; }
      html.print-a5 .inv-footer {
        padding: 2.8mm 6mm 2.8mm 14mm;
      }
      html.print-a5 .footer-left,
      html.print-a5 .footer-right { font-size: 6.5pt; line-height: 1.35; }
      html.print-a5 .footer-right { padding-right: 8mm; }
      html.print-a5 .foot-orb-l1 { width: 32px; height: 32px; left: -8px; bottom: -16px; }
      html.print-a5 .foot-orb-l2 { width: 10px; height: 10px; left: 26px; top: 6px; }
      html.print-a5 .foot-orb-r1 { width: 13px; height: 13px; right: 6px; top: 4px; }
      html.print-a5 .foot-orb-r2 { width: 15px; height: 15px; right: -5px; bottom: -6px; }
      html.print-a5 .foot-orb-r3 { width: 7px; height: 7px; right: 2px; bottom: 3px; }

      /* --- A6 LANDSCAPE PRINT SCALE (when html.print-a6) --- */
      html.print-a6 body {
        font-size: 6.5pt;
        line-height: 1.28;
      }
      html.print-a6 .watermark-bg {
        font-size: 42pt;
      }
      html.print-a6 .inv-header {
        min-height: 12.5mm;
      }
      html.print-a6 .inv-brand-box {
        width: 32mm;
        padding: 1.5mm 2mm 1.2mm 3mm;
      }
      html.print-a6 .inv-brand-logo {
        height: 7mm;
      }
      html.print-a6 .inv-brand-text {
        font-size: 5.5pt;
      }
      html.print-a6 .inv-brand-tagline {
        font-size: 3.9pt;
      }
      html.print-a6 .inv-orange-banner {
        border-bottom-left-radius: 5mm;
        padding: 2mm 6mm 2mm 7mm;
      }
      html.print-a6 .inv-orange-banner h1 {
        font-size: 14.5pt;
      }
      html.print-a6 .banner-orb-1 { width: 26px; height: 26px; right: 4px; top: -11px; }
      html.print-a6 .banner-orb-2 { width: 24px; height: 24px; right: 5px; bottom: -12px; }
      html.print-a6 .banner-orb-3 { width: 7px; height: 7px; right: 36px; bottom: 6px; }
      html.print-a6 .inv-body {
        padding: 2.5mm 4.5mm 2.5mm 4.5mm;
      }
      html.print-a6 .inv-meta-row {
        gap: 3mm;
        margin-bottom: 2.5mm;
      }
      html.print-a6 .bill-to-wrap { gap: 2.5mm; }
      html.print-a6 .bill-to-label { font-size: 6pt; }
      html.print-a6 .bill-to-name { font-size: 9pt; margin-bottom: 0.8mm; }
      html.print-a6 .bill-to-line { font-size: 6pt; gap: 1.2mm; margin-bottom: 0.4mm; }
      html.print-a6 .bill-dot { width: 1.2mm; height: 1.2mm; margin-top: 0.9mm; }
      html.print-a6 .inv-info-grid { font-size: 6pt; gap: 0.6mm 2mm; }
      html.print-a6 .pay-status-badge { font-size: 5.5pt; padding: 0.3mm 1.8mm; }
      html.print-a6 .inv-table { margin-bottom: 2.5mm; }
      html.print-a6 .inv-table thead th { padding: 1.2mm 1.2mm; font-size: 6pt; }
      html.print-a6 .inv-table tbody td { padding: 1.2mm 1.2mm; font-size: 6pt; }
      html.print-a6 .inv-table thead th:first-child { width: 5mm; }
      html.print-a6 .inv-bottom-grid { padding-top: 1mm; }
      html.print-a6 .bank-card {
        margin-left: -4.5mm;
        padding: 1.8mm 2.5mm 1.8mm 4.5mm;
        border-radius: 0 2mm 2mm 0;
      }
      html.print-a6 .bank-label { font-size: 5.2pt; }
      html.print-a6 .bank-name { font-size: 6.5pt; }
      html.print-a6 .bank-holder { font-size: 5.5pt; }
      html.print-a6 .bank-number { font-size: 8.5pt; }
      html.print-a6 .sig-grid { gap: 2.5mm; }
      html.print-a6 .sig-space { height: 10mm; }
      html.print-a6 .sig-stamp { height: 9.5mm; }
      html.print-a6 .sig-ttd { height: 10mm; }
      html.print-a6 .sig-paraf { height: 8.5mm; }
      html.print-a6 .sig-name { font-size: 6pt; }
      html.print-a6 .sig-role { font-size: 5.2pt; }
      html.print-a6 .total-line { font-size: 6pt; padding: 0.4mm 0; }
      html.print-a6 .total-divider { margin: 1mm 0 1.4mm 0; border-top-width: 1.2px; }
      html.print-a6 .grand-label { font-size: 6.5pt; }
      html.print-a6 .grand-status { font-size: 5.2pt; }
      html.print-a6 .grand-amount { font-size: 10.5pt; }
      html.print-a6 .inv-footer {
        padding: 2mm 5mm 2mm 10mm;
      }
      html.print-a6 .footer-left,
      html.print-a6 .footer-right { font-size: 5.5pt; line-height: 1.3; }
      html.print-a6 .footer-right { padding-right: 7mm; }
      html.print-a6 .foot-orb-l1 { width: 28px; height: 28px; left: -7px; bottom: -14px; }
      html.print-a6 .foot-orb-l2 { width: 9px; height: 9px; left: 22px; top: 5px; }
      html.print-a6 .foot-orb-r1 { width: 11px; height: 11px; right: 5px; top: 3px; }
      html.print-a6 .foot-orb-r2 { width: 13px; height: 13px; right: -4px; bottom: -5px; }
      html.print-a6 .foot-orb-r3 { width: 6px; height: 6px; right: 2px; bottom: 2px; }

      /* --- LANDSCAPE VERTICAL TUNING FOR A4 & A5 --- */
      html.print-a4.orient-landscape .inv-header { min-height: 18mm; }
      html.print-a4.orient-landscape .inv-brand-logo { height: 11mm; }
      html.print-a4.orient-landscape .inv-orange-banner h1 { font-size: 21pt; }
      html.print-a4.orient-landscape .inv-body { padding: 4.5mm 8mm 4.5mm 8mm; }
      html.print-a4.orient-landscape .inv-meta-row { margin-bottom: 4mm; }
      html.print-a4.orient-landscape .inv-table { margin-bottom: 4.5mm; }
      html.print-a4.orient-landscape .inv-table thead th,
      html.print-a4.orient-landscape .inv-table tbody td { padding: 2mm 2.2mm; }
      html.print-a4.orient-landscape .sig-space { height: 13mm; }
      html.print-a4.orient-landscape .sig-stamp { height: 12.5mm; }
      html.print-a4.orient-landscape .sig-ttd { height: 13mm; }
      html.print-a4.orient-landscape .inv-footer { padding: 3.2mm 9mm 3.2mm 22mm; }

      html.print-a5.orient-landscape .inv-header { min-height: 13.5mm; }
      html.print-a5.orient-landscape .inv-brand-logo { height: 8.5mm; }
      html.print-a5.orient-landscape .inv-orange-banner h1 { font-size: 15.5pt; }
      html.print-a5.orient-landscape .inv-body { padding: 3mm 5mm 3mm 5mm; }
      html.print-a5.orient-landscape .inv-meta-row { margin-bottom: 2.8mm; }
      html.print-a5.orient-landscape .inv-table { margin-bottom: 3mm; }
      html.print-a5.orient-landscape .inv-table thead th,
      html.print-a5.orient-landscape .inv-table tbody td { padding: 1.4mm 1.5mm; }
      html.print-a5.orient-landscape .sig-space { height: 10.5mm; }
      html.print-a5.orient-landscape .sig-stamp { height: 10mm; }
      html.print-a5.orient-landscape .sig-ttd { height: 10.5mm; }
      html.print-a5.orient-landscape .inv-footer { padding: 2.2mm 6mm 2.2mm 13mm; }
    }
  </style>
</head>
<body>

@include('partials.print-toolbar', [
  'defaultPrintSize' => $defaultPrintSize,
  'defaultOrientation' => $defaultOrientation,
])

<div id="invoice-sheet" class="invoice-sheet {{ $isCopy ? 'is-copy' : '' }} {{ $isMultiPage ? 'is-multipage' : '' }}" data-item-count="{{ $itemCount }}" data-desc-len="{{ $totalDescLen }}">
  <div class="watermark-bg" aria-hidden="true">{{ strtoupper($type ?? 'ASLI') }}</div>

  <!-- HEADER -->
  <header class="inv-header">
    <div class="inv-brand-box">
      <img src="{{ asset('images/Ibekami.png') }}" alt="Logo IBEKAMI" class="inv-brand-logo" onerror="this.src='{{ asset('images/Logo IBEKAMI.png') }}'">
      <div class="inv-brand-text">IBEKAMI.ID</div>
      <div class="inv-brand-tagline">
        <div>Ikhtiar Berkah</div>
        <div>Ekonomi Kreatif Asli Medan Indonesia</div>
      </div>
    </div>
    <div class="inv-orange-banner">
      <h1>Invoice</h1>
      <div class="banner-orb-1" aria-hidden="true"></div>
      <div class="banner-orb-2" aria-hidden="true"></div>
      <div class="banner-orb-3" aria-hidden="true"></div>
    </div>
  </header>

  <!-- BODY -->
  <main class="inv-body">
    <section class="inv-meta-row">
      <div class="bill-to-wrap">
        <div class="bill-to-label">Ditagihkan kepada</div>
        <div class="bill-to-content">
          <div class="bill-to-name">{{ $penjualan->customer ?: '-' }}</div>
          @if(!empty($penjualan->perusahaan) && $penjualan->perusahaan !== '-')
            <div class="bill-to-line"><span class="bill-dot"></span><span>Perusahaan: {{ $penjualan->perusahaan }}</span></div>
          @endif
          <div class="bill-to-line"><span class="bill-dot"></span><span>{{ $penjualan->no_telepon ?: '-' }}</span></div>
          @if (($penjualan->pengantaran ?? '') === 'Dikirim' && !empty($penjualan->alamat_pengiriman))
            <div class="bill-to-line"><span class="bill-dot"></span><span>Alamat Kirim: {{ $penjualan->alamat_pengiriman }}</span></div>
          @endif
        </div>
      </div>

      <div class="inv-info-grid">
        <div class="inv-info-label">Nomor invoice :</div>
        <div class="inv-info-val">{{ $penjualan->nomor_invoice }}</div>
        <div class="inv-info-label">Tanggal :</div>
        <div class="inv-info-val">Medan, {{ $formatTanggal }}</div>
        <div class="inv-info-label">Status :</div>
        <div>
          <span class="pay-status-badge {{ $statusBadgeClass }}">
            <span class="dot"></span>{{ $statusDisplayText }}
          </span>
        </div>
        @if(!empty($metodeDisplay))
          <div class="inv-info-label">Pembayaran :</div>
          <div class="inv-info-val">{{ $metodeDisplay }}</div>
        @endif
        <div class="inv-info-label">Layanan :</div>
        <div class="inv-info-val" @if(($penjualan->layanan ?? 'Reguler') === 'Express') style="color: #EA580C;" @endif>{{ $penjualan->layanan ?: 'Reguler' }}</div>
      </div>
    </section>

    <!-- DESKTOP & PRINT TABLE (>= 640px & @media print) -->
    <table class="inv-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Item</th>
          <th>Deskripsi</th>
          @if($showMaterialCols)
            <th>Bahan</th>
            <th>Ukuran</th>
          @endif
          <th class="col-center">Qty</th>
          <th class="col-num">Harga</th>
          <th class="col-num">Jumlah</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($normalizedItems as $row)
          <tr>
            <td>{{ $row['no'] }}</td>
            <td class="col-item">{{ $row['itemName'] }}</td>
            <td>{{ $row['desc'] }}</td>
            @if($showMaterialCols)
              <td>
                @foreach($row['bahanList'] as $bItem)
                  <div style="{{ !$loop->last ? 'margin-bottom: 3px;' : '' }}">{{ $bItem }}</div>
                @endforeach
              </td>
              <td style="white-space: nowrap;">
                @foreach($row['ukuranList'] as $uItem)
                  <div style="{{ !$loop->last ? 'margin-bottom: 3px;' : '' }}">{{ $uItem }}</div>
                @endforeach
              </td>
            @endif
            <td class="col-center">{{ $row['qtyText'] }}</td>
            <td class="col-num">Rp {{ number_format($row['hargaNum'], 0, ',', '.') }}</td>
            <td class="col-total">Rp {{ number_format($row['jumlahNum'], 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <!-- MOBILE CARD LIST (< 640px screen only) -->
    <div class="inv-cards-mobile" aria-label="Daftar Item Invoice">
      @foreach ($normalizedItems as $row)
        <article class="inv-m-card">
          <div class="inv-m-card-head">
            <span class="inv-m-no">{{ $row['no'] }}</span>
            <div class="inv-m-title">{{ $row['itemName'] }}</div>
          </div>
          @if($row['desc'] !== '—')
            <div class="inv-m-desc">{{ $row['desc'] }}</div>
          @endif
          @if($showMaterialCols)
            <div class="inv-m-specs">
              @if(implode(', ', $row['bahanList']) !== '—')
                <span class="inv-m-spec-pill"><strong>Bahan:</strong> {{ implode(', ', $row['bahanList']) }}</span>
              @endif
              @if(implode(', ', $row['ukuranList']) !== '—')
                <span class="inv-m-spec-pill"><strong>Ukuran:</strong> {{ implode(', ', $row['ukuranList']) }}</span>
              @endif
            </div>
          @endif
          <div class="inv-m-calc">
            <span class="inv-m-qty-price">{{ $row['qtyText'] }} &times; Rp {{ number_format($row['hargaNum'], 0, ',', '.') }}</span>
            <span class="inv-m-subtotal">Rp {{ number_format($row['jumlahNum'], 0, ',', '.') }}</span>
          </div>
        </article>
      @endforeach
    </div>

    <!-- BOTTOM 3-COL -->
    <section class="inv-bottom-grid">
      <div class="inv-bottom-bank">
        @if (!$isCash)
          <div class="bank-card">
            <div class="bank-label">Pembayaran via transfer</div>
            <div class="bank-name">{{ $bankName }}</div>
            <div class="bank-holder">a.n. {{ $accountHolder }}</div>
            <div class="bank-number">{{ $accountNumber }}</div>
          </div>
        @endif
      </div>

      <div class="inv-bottom-sigs sig-grid">
        <div class="sig-box">
          <div class="sig-space"></div>
          <div class="sig-line"></div>
          <div class="sig-name">{{ $penjualan->customer ?: '-' }}</div>
          <div class="sig-role">Diterima oleh</div>
        </div>

        <div class="sig-box">
          <div class="sig-space">
            @if($isLunas)
              <img src="{{ asset('images/stempel-ibekami.png') }}" class="sig-stamp" alt="Stempel Lunas">
              @php $signatureUrl = $penjualan->tanda_tangan_url ?? null; @endphp
              @if($signatureUrl)
                <img src="{{ $signatureUrl }}" class="sig-ttd" onerror="this.style.display='none'" alt="TTD {{ $admin }}">
              @else
                <svg class="sig-ttd" viewBox="0 0 160 72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Paraf {{ $admin }}">
                  <path d="M20 48 C34 18, 52 14, 54 32 C56 48, 44 56, 62 42 C78 28, 94 18, 100 32 C104 42, 92 50, 112 42 C126 36, 138 28, 148 34" stroke="#1E293B" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              @endif
            @endif
          </div>
          <div class="sig-line"></div>
          <div class="sig-name">{{ $admin ?: 'Admin' }}</div>
          <div class="sig-role">Hormat kami</div>
        </div>
      </div>

      <div class="inv-bottom-totals totals-box">
        <div class="total-line">
          <span>Total</span>
          <span class="total-line-val">Rp {{ number_format($totalHargaNum, 0, ',', '.') }}</span>
        </div>

        @if (!empty($penjualan->biaya_express) && (float)$penjualan->biaya_express > 0)
          <div class="total-line">
            <span>Biaya Express</span>
            <span class="total-line-val">+ Rp {{ number_format((float)$penjualan->biaya_express, 0, ',', '.') }}</span>
          </div>
        @endif

        @if (($penjualan->pengantaran ?? '') === 'Dikirim' && !empty($penjualan->ongkir) && (float)$penjualan->ongkir > 0)
          <div class="total-line">
            <span>Ongkir</span>
            <span class="total-line-val">+ Rp {{ number_format((float)$penjualan->ongkir, 0, ',', '.') }}</span>
          </div>
        @endif

        @if (!empty($penjualan->diskon) && (float)$penjualan->diskon > 0)
          <div class="total-line">
            <span>Diskon ({{ $penjualan->diskon }}%)</span>
            <span class="total-line-val">- {{ $biayaLain ?? '' }}</span>
          </div>
        @elseif (!empty($penjualan->potongan) && (float)$penjualan->potongan > 0)
          <div class="total-line">
            <span>Potongan</span>
            <span class="total-line-val">- Rp {{ number_format((float)$penjualan->potongan, 0, ',', '.') }}</span>
          </div>
        @elseif (!empty($penjualan->ppn) && (float)$penjualan->ppn > 0)
          <div class="total-line">
            <span>PPN ({{ $penjualan->ppn }}%)</span>
            <span class="total-line-val">+ {{ $biayaLain ?? '' }}</span>
          </div>
        @endif

        @if ($dpNum > 0 || !$isLunas)
          <div class="total-line">
            <span>DP</span>
            <span class="total-line-val">Rp {{ number_format($dpNum, 0, ',', '.') }}</span>
          </div>
        @endif

        <hr class="total-divider">

        <div class="grand-row">
          <div>
            <div class="grand-label">{{ $isLunas ? 'Total bayar' : ($isBatal ? 'Total tagihan' : 'Sisa bayar') }}</div>
            <div class="grand-status {{ $grandStatusClass }}">
              {{ $statusDisplayText }}
            </div>
          </div>
          <div class="grand-amount {{ $grandStatusClass }}">
            Rp {{ number_format($isLunas || $isBatal ? $totalPemNum : $sisaNum, 0, ',', '.') }}
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="inv-footer">
    <div class="foot-orb-l1" aria-hidden="true"></div>
    <div class="foot-orb-l2" aria-hidden="true"></div>
    <div class="foot-orb-r1" aria-hidden="true"></div>
    <div class="foot-orb-r2" aria-hidden="true"></div>
    <div class="foot-orb-r3" aria-hidden="true"></div>

    <div class="footer-left">
      <div>Jl. Setia Budi Komp. Setia Budi Point No. D-10, Kota Medan 20132</div>
      <div class="footer-wa">WhatsApp 0817 0769 999</div>
    </div>
    <div class="footer-right">
      <div>Kunjungi website kami: <strong>ibekami.id</strong></div>
      <div><strong>Ikhtiar Berkah</strong>, member of KADIN SUMUT</div>
      <div>Terima kasih telah mendukung UMKM kami.</div>
    </div>
  </footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" defer></script>
<script src="{{ asset('js/print-toolbar.js') }}?v=20261226a"></script>
<script>
  window.initIbkPrintToolbar({
    docType: 'invoice',
    sheetId: 'invoice-sheet',
    defaultSize: @json($defaultPrintSize),
    defaultOrientation: @json($defaultOrientation),
    hasQuerySize: @json(request()->has('size')),
    hasQueryOrient: @json(request()->has('orientation')),
    pdfFilename: @json($pdfFileName),
    shareTitle: @json($pageTitle),
    shareText: @json($ogDesc),
    pageMarginMode: 'standard',
    pdfFillPage: true,
    autoPrint: @json(!empty($autoPrint)),
    onConfigChange: function (size, orient) {
      var sheet = document.getElementById('invoice-sheet');
      if (!sheet) return;
      var count = parseInt(sheet.getAttribute('data-item-count') || '0', 10);
      var descLen = parseInt(sheet.getAttribute('data-desc-len') || '0', 10);
      var multi = false;
      if (size === 'a6') {
        multi = orient === 'portrait' ? (count >= 6 || descLen > 300) : (count >= 5 || descLen > 240);
      } else if (size === 'a5') {
        multi = orient === 'landscape' ? (count >= 5 || descLen > 280) : (count >= 8 || descLen > 420);
      } else {
        multi = orient === 'landscape' ? (count >= 9 || descLen > 520) : (count >= 14 || descLen > 850);
      }
      sheet.classList.toggle('is-multipage', multi);
    }
  });
</script>
</body>
</html>
