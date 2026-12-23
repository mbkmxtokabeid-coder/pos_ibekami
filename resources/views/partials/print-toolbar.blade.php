{{-- Shared Print Toolbar Partial (reused by Invoice & SPB print pages) --}}
<style>
  .no-print-bar {
    width: 100%;
    max-width: 860px;
    margin: 0 auto 14px auto;
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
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
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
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
  .quick-date-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 6px 12px;
  }
  .quick-date-box {
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .quick-date-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    white-space: nowrap;
  }
  .quick-date-input {
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    padding: 4px 8px;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    color: #1C1917;
    background: #F8FAFC;
    min-height: 32px;
  }
  .quick-date-save {
    border: none;
    border-radius: 6px;
    background: #1C1917;
    color: #FFFFFF;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    padding: 0 12px;
    min-height: 32px;
    cursor: pointer;
    white-space: nowrap;
  }
  .quick-date-save:hover {
    background: #EA580C;
  }
  .quick-date-save:disabled {
    opacity: 0.6;
    cursor: wait;
  }
  .quick-date-note {
    font-size: 11.5px;
    color: #64748B;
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

  @media screen and (max-width: 639.98px) {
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
      grid-template-columns: 1fr;
    }
    .no-print-group.no-print-group-actions .btn-print-main {
      grid-column: 1 / -1;
    }
    .btn-action {
      width: 100%;
      padding: 0 12px;
      font-size: 13.5px;
    }
    .quick-date-bar {
      padding: 10px 12px;
    }
    .quick-date-box {
      display: grid;
      grid-template-columns: 1fr auto;
      width: 100%;
      gap: 8px;
      align-items: center;
    }
    .quick-date-label {
      grid-column: 1 / -1;
      font-size: 12.5px;
    }
    .quick-date-input {
      width: 100%;
      min-width: 0;
      height: 40px;
      font-size: 13.5px;
      padding: 6px 10px;
    }
    .quick-date-save {
      height: 40px;
      padding: 0 14px;
      font-size: 13px;
    }
    .no-print-hint {
      font-size: 12.5px;
    }
  }

  @media print {
    .no-print,
    .no-print-bar,
    .share-toast {
      display: none !important;
    }
  }
</style>

<div class="no-print-bar no-print">
  <div class="no-print-actions">
    <div class="no-print-group no-print-group-controls">
      <div class="seg-control" role="group" aria-label="Pilih Ukuran Kertas">
        <button type="button" id="btn-size-a4" class="seg-btn {{ $defaultPrintSize === 'a4' ? 'is-active' : '' }}" onclick="selectPaperSize('a4')">A4</button>
        <button type="button" id="btn-size-a5" class="seg-btn {{ $defaultPrintSize === 'a5' ? 'is-active' : '' }}" onclick="selectPaperSize('a5')">A5</button>
        <button type="button" id="btn-size-a6" class="seg-btn {{ $defaultPrintSize === 'a6' ? 'is-active' : '' }}" onclick="selectPaperSize('a6')">A6</button>
      </div>
      <div class="seg-control" role="group" aria-label="Pilih Orientasi Kertas">
        <button type="button" id="btn-orient-portrait" class="seg-btn {{ $defaultOrientation === 'portrait' ? 'is-active' : '' }}" onclick="selectOrientation('portrait')">Portrait</button>
        <button type="button" id="btn-orient-landscape" class="seg-btn {{ $defaultOrientation === 'landscape' ? 'is-active' : '' }}" onclick="selectOrientation('landscape')">Landscape</button>
      </div>
    </div>
    <div class="no-print-group no-print-group-actions">
      <button type="button" id="btn-print-now" class="btn-action is-primary btn-print-main" onclick="printCurrentConfig()">
        Cetak {{ strtoupper($defaultPrintSize) }} {{ ucfirst($defaultOrientation) }}
      </button>
      <button type="button" id="btn-download-pdf" class="btn-action is-dark" onclick="downloadDocumentPdf()">
        Download PDF
      </button>
    </div>
  </div>
  @if(!empty($quickDate))
    <div class="quick-date-bar">
      <div class="quick-date-box">
        <label for="spb-quick-date" class="quick-date-label">Tanggal SPB:</label>
        <input type="date" id="spb-quick-date" class="quick-date-input" value="{{ $quickDate['value'] ?? date('Y-m-d') }}">
        <button type="button" id="btn-save-quick-date" class="quick-date-save" data-url="{{ $quickDate['updateUrl'] ?? '' }}" data-csrf="{{ csrf_token() }}" onclick="saveSpbQuickDate()">Simpan Tanggal</button>
      </div>
      <span class="quick-date-note">Ubah tanggal cepat tanpa perlu kembali ke halaman Edit SPB.</span>
    </div>
  @endif
  <div class="no-print-hint">
    <strong>Tips cetak:</strong> Pilih ukuran (<strong>A4 / A5 / A6</strong>) &amp; orientasi (<strong>Portrait / Landscape</strong>), lalu klik Cetak. Untuk hasil terbaik: <strong>Margins = Default/None</strong>, <strong>Scale = 100</strong>, centang <strong>Background graphics</strong>.
  </div>
</div>

<div id="share-toast" class="share-toast no-print" role="status" aria-live="polite"></div>
