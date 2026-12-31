@section('head')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ==========================================================================
       IBEKAMI EMAIL BROADCAST — WARM STONE DUAL-THEME SYSTEM
       ========================================================================== */
    :root {
      --ibk-bg: #0C0A09;
      --ibk-surface: #14110F;
      --ibk-surface-hover: #1C1917;
      --ibk-card-bg: #14110F;
      --ibk-card-shadow: 0 1px 3px rgba(0, 0, 0, 0.28);
      --ibk-border: rgba(255, 255, 255, 0.08);
      --ibk-border-subtle: rgba(255, 255, 255, 0.05);
      --ibk-text: #F5F5F4;
      --ibk-text-muted: #A8A29E;
      --ibk-text-dim: #78716C;

      --ibk-brand: #EA580C;
      --ibk-brand-hover: #C2410C;
      --ibk-brand-soft: rgba(234, 88, 12, 0.14);
      --ibk-brand-border: rgba(234, 88, 12, 0.30);
      --ibk-brand-text: #FDBA74;

      --ibk-input-bg: #1C1917;
      --ibk-input-border: rgba(255, 255, 255, 0.12);
      --ibk-input-text: #F5F5F4;
      --ibk-th-bg: #181412;
      --ibk-th-text: #A8A29E;
      --ibk-td-border: rgba(255, 255, 255, 0.06);

      --ibk-success-bg: rgba(16, 185, 129, 0.14);
      --ibk-success-border: rgba(16, 185, 129, 0.32);
      --ibk-success-text: #6EE7B7;

      --ibk-danger-bg: rgba(239, 68, 68, 0.14);
      --ibk-danger-border: rgba(239, 68, 68, 0.32);
      --ibk-danger-text: #FCA5A5;

      --ibk-warn-bg: rgba(245, 158, 11, 0.14);
      --ibk-warn-border: rgba(245, 158, 11, 0.32);
      --ibk-warn-text: #FCD34D;

      --ibk-info-bg: rgba(59, 130, 246, 0.14);
      --ibk-info-border: rgba(59, 130, 246, 0.32);
      --ibk-info-text: #93C5FD;
    }

    body.theme-light,
    html.theme-light,
    html[data-layout-mode="light"] {
      --ibk-bg: #F7F6F2;
      --ibk-surface: #FFFFFF;
      --ibk-surface-hover: #FAF8F5;
      --ibk-card-bg: #FFFFFF;
      --ibk-card-shadow: 0 1px 3px rgba(28, 25, 23, 0.05);
      --ibk-border: #E6E1D8;
      --ibk-border-subtle: #F0ECE3;
      --ibk-text: #1C1917;
      --ibk-text-muted: #57534E;
      --ibk-text-dim: #78716C;

      --ibk-brand: #EA580C;
      --ibk-brand-hover: #C2410C;
      --ibk-brand-soft: #FFF7ED;
      --ibk-brand-border: #FED7AA;
      --ibk-brand-text: #C2410C;

      --ibk-input-bg: #FFFFFF;
      --ibk-input-border: #D6D0C4;
      --ibk-input-text: #1C1917;
      --ibk-th-bg: #F3EFE6;
      --ibk-th-text: #57534E;
      --ibk-td-border: #EAE4DC;

      --ibk-success-bg: #ECFDF5;
      --ibk-success-border: #A7F3D0;
      --ibk-success-text: #047857;

      --ibk-danger-bg: #FEF2F2;
      --ibk-danger-border: #FECACA;
      --ibk-danger-text: #B91C1C;

      --ibk-warn-bg: #FFFBEB;
      --ibk-warn-border: #FDE68A;
      --ibk-warn-text: #B45309;

      --ibk-info-bg: #EFF6FF;
      --ibk-info-border: #BFDBFE;
      --ibk-info-text: #1D4ED8;
    }

    .eb-wrapper {
      width: 100%;
      padding-bottom: 48px;
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
      color: var(--ibk-text);
    }

    /* Header */
    .eb-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 20px;
    }
    .eb-title h1 {
      font-size: 20px;
      font-weight: 700;
      color: var(--ibk-text);
      margin: 0;
      letter-spacing: -0.015em;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .eb-title h1 i {
      color: var(--ibk-brand);
      font-size: 22px;
    }
    .eb-subtitle {
      font-size: 13px;
      color: var(--ibk-text-muted);
      margin-top: 4px;
    }
    .eb-header-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    /* Baris Aksi Utama (Kiri) + Card SMTP Ringkas (Kanan dengan gap di tengah) */
    .eb-top-control-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 18px;
    }
    .eb-top-action-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-start;
      gap: 10px;
      flex-shrink: 0;
    }
    .eb-btn-lg {
      height: 44px !important;
      padding: 0 20px !important;
      font-size: 14px !important;
      border-radius: 10px !important;
      gap: 8px !important;
    }
    .eb-btn-lg i {
      font-size: 17px !important;
    }

    /* SMTP Card (Ringkas di Kanan, sejajar tinggi dengan tombol, teks ringkas) */
    .eb-smtp-strip {
      flex: 0 1 auto;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      min-height: 44px;
      padding: 6px 14px;
      border-radius: 10px;
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      box-shadow: var(--ibk-card-shadow);
      font-size: 13px;
      color: var(--ibk-text-muted);
    }
    .eb-smtp-top {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }
    .eb-smtp-bottom {
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }
    @media (max-width: 767.98px) {
      .eb-top-action-bar {
        width: 100%;
      }
      .eb-top-action-bar > button {
        flex: 1 1 auto;
      }
      .eb-smtp-strip {
        width: 100%;
      }
    }

    /* Tab Switcher */
    .eb-tab-switch {
      display: inline-flex;
      align-items: center;
      padding: 3px;
      border-radius: 10px;
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      gap: 3px;
    }
    .eb-tab-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      border-radius: 7px;
      border: none;
      background: transparent;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--ibk-text-muted);
      cursor: pointer;
      transition: background-color 150ms ease, color 150ms ease;
      white-space: nowrap;
    }
    .eb-tab-btn:hover {
      background: var(--ibk-surface-hover);
      color: var(--ibk-text);
    }
    .eb-tab-btn.is-active {
      background: var(--ibk-brand);
      color: #FFFFFF;
      box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
    }
    .eb-tab-badge {
      font-size: 11px;
      padding: 1px 7px;
      border-radius: 9999px;
      background: rgba(255, 255, 255, 0.14);
      font-variant-numeric: tabular-nums;
    }
    .eb-tab-btn:not(.is-active) .eb-tab-badge {
      background: var(--ibk-brand-soft);
      color: var(--ibk-brand-text);
    }
    @media (max-width: 575.98px) {
      #ebPaneInbox .eb-card-header {
        padding: 12px 14px;
        gap: 10px;
      }
      .eb-card-header > div {
        width: 100%;
        min-width: 0;
      }
      .eb-tab-switch {
        width: 100%;
        max-width: 100%;
        display: flex;
        flex-wrap: wrap;
        box-sizing: border-box;
      }
      .eb-tab-switch.eb-inbox-subtabs {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 4px;
        padding: 4px;
      }
      .eb-tab-btn {
        flex: 1 1 100%;
        justify-content: center;
        text-align: center;
        white-space: normal;
        line-height: 1.25;
        min-height: 38px;
        padding: 8px 10px;
        font-size: 12.5px;
      }
      .eb-tab-switch.eb-inbox-subtabs .eb-tab-btn {
        white-space: nowrap;
        padding: 7px 6px;
        gap: 5px;
        font-size: 12px;
        min-height: 36px;
        width: 100%;
        min-width: 0;
      }
      .eb-tab-switch.eb-inbox-subtabs .eb-tab-badge {
        font-size: 10.5px;
        padding: 1px 6px;
        flex-shrink: 0;
      }
      #badgeInboxUnreadPill {
        font-size: 11.5px;
        padding: 3px 10px;
      }
      #inboxIncomingTools,
      #inboxSentTools {
        width: 100%;
        display: grid !important;
        grid-template-columns: 1fr;
        gap: 8px;
      }
      #inboxIncomingTools.d-none,
      #inboxSentTools.d-none {
        display: none !important;
      }
      #searchInboxInput,
      #searchHistoryInput,
      #filterHistoryStatus,
      #btnSyncInbox {
        width: 100% !important;
        max-width: 100% !important;
        height: 38px !important;
      }
      #btnSyncInbox {
        justify-content: center;
      }
      /* Rapikan pesan tabel kosong di HP agar tetap di tengah layar */
      #historyTableBody td[colspan],
      #inboxIncomingBody td[colspan] {
        text-align: left !important;
        padding: 20px 14px !important;
        white-space: normal !important;
      }
    }
    @media (min-width: 481px) and (max-width: 575.98px) {
      .eb-tab-switch:not(.eb-inbox-subtabs) .eb-tab-btn {
        flex: 1 1 calc(50% - 4px);
      }
    }
    @media (max-width: 359.98px) {
      .eb-tab-switch.eb-inbox-subtabs .eb-tab-btn {
        font-size: 11.5px;
        padding: 7px 4px;
        gap: 4px;
      }
      .eb-tab-switch.eb-inbox-subtabs .eb-tab-btn i {
        font-size: 13px;
      }
    }

    .eb-smtp-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px;
      border-radius: 9999px;
      font-size: 11.5px;
      font-weight: 600;
    }
    .eb-smtp-pill.is-ready {
      background: var(--ibk-success-bg);
      color: var(--ibk-success-text);
      border: 1px solid var(--ibk-success-border);
    }
    .eb-smtp-pill.is-local {
      background: var(--ibk-warn-bg);
      color: var(--ibk-warn-text);
      border: 1px solid var(--ibk-warn-border);
    }

    /* KPI Cards */
    .eb-kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 20px;
    }
    @media (max-width: 991.98px) {
      .eb-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575.98px) {
      .eb-kpi-grid { grid-template-columns: 1fr; }
    }
    .eb-kpi-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      padding: 15px 18px;
      box-shadow: var(--ibk-card-shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .eb-kpi-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--ibk-text-muted);
      margin-bottom: 4px;
    }
    .eb-kpi-value {
      font-size: 20px;
      font-weight: 700;
      color: var(--ibk-text);
      font-variant-numeric: tabular-nums;
      line-height: 1.2;
    }
    .eb-kpi-sub {
      font-size: 11.5px;
      color: var(--ibk-text-dim);
      margin-top: 2px;
    }
    .eb-kpi-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 19px;
      flex-shrink: 0;
    }
    .eb-kpi-icon.brand { background: var(--ibk-brand-soft); border: 1px solid var(--ibk-brand-border); color: var(--ibk-brand); }
    .eb-kpi-icon.success { background: var(--ibk-success-bg); border: 1px solid var(--ibk-success-border); color: var(--ibk-success-text); }
    .eb-kpi-icon.danger { background: var(--ibk-danger-bg); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger-text); }
    .eb-kpi-icon.info { background: var(--ibk-info-bg); border: 1px solid var(--ibk-info-border); color: var(--ibk-info-text); }

    /* Cards & Layout */
    .eb-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      box-shadow: var(--ibk-card-shadow);
      overflow: hidden;
    }
    .eb-card-header {
      padding: 15px 20px;
      border-bottom: 1px solid var(--ibk-border);
      background: var(--ibk-surface);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .eb-card-title {
      font-size: 14.5px;
      font-weight: 700;
      color: var(--ibk-text);
      margin: 0;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .eb-card-title i {
      color: var(--ibk-brand);
      font-size: 17px;
    }
    .eb-card-body {
      padding: 20px;
    }

    .eb-compose-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
      gap: 18px;
      align-items: start;
    }
    @media (max-width: 1199.98px) {
      .eb-compose-grid { grid-template-columns: 1fr; }
    }

    /* Form Controls */
    .eb-label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--ibk-text-muted);
      margin-bottom: 6px;
    }
    .eb-input,
    .eb-select,
    .eb-textarea {
      width: 100%;
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      padding: 8px 12px !important;
      font-size: 13px !important;
      font-family: inherit !important;
      transition: border-color 150ms ease, box-shadow 150ms ease;
    }
    .eb-input:focus,
    .eb-select:focus,
    .eb-textarea:focus {
      border-color: var(--ibk-brand) !important;
      box-shadow: 0 0 0 3px var(--ibk-brand-soft) !important;
      outline: none !important;
    }
    .eb-input::placeholder,
    .eb-textarea::placeholder {
      color: var(--ibk-text-dim) !important;
    }

    /* Variable Helper Chips */
    .eb-var-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 6px;
      margin-top: 6px;
    }
    .eb-var-chip {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 9px;
      border-radius: 6px;
      background: var(--ibk-brand-soft);
      border: 1px solid var(--ibk-brand-border);
      color: var(--ibk-brand-text);
      font-size: 11.5px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 150ms ease, transform 100ms ease;
    }
    .eb-var-chip:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }

    /* Rich Editor */
    .eb-editor-box {
      border: 1px solid var(--ibk-input-border);
      border-radius: 10px;
      overflow: hidden;
      background: var(--ibk-input-bg);
    }
    .eb-editor-box:focus-within {
      border-color: var(--ibk-brand);
      box-shadow: 0 0 0 3px var(--ibk-brand-soft);
    }
    .eb-editor-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 4px;
      padding: 8px 10px;
      background: var(--ibk-surface-hover);
      border-bottom: 1px solid var(--ibk-border);
    }
    .eb-tool-btn {
      width: 30px;
      height: 30px;
      border-radius: 6px;
      border: 1px solid transparent;
      background: transparent;
      color: var(--ibk-text-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 140ms ease, color 140ms ease;
    }
    .eb-tool-btn:hover {
      background: var(--ibk-brand-soft);
      color: var(--ibk-brand-text);
      border-color: var(--ibk-brand-border);
    }
    .eb-tool-sep {
      width: 1px;
      height: 18px;
      background: var(--ibk-border);
      margin: 0 4px;
    }
    .eb-editor-area {
      min-height: 240px;
      max-height: 460px;
      overflow-y: auto;
      padding: 14px 16px;
      font-size: 13.5px;
      line-height: 1.65;
      color: var(--ibk-input-text);
      outline: none;
    }
    .eb-editor-area:empty::before {
      content: attr(data-placeholder);
      color: var(--ibk-text-dim);
      pointer-events: none;
    }

    /* Buttons */
    .eb-btn-primary {
      background: var(--ibk-brand);
      border: 1px solid var(--ibk-brand);
      color: #FFFFFF;
      font-size: 13px;
      font-weight: 600;
      height: 38px;
      padding: 0 16px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      cursor: pointer;
      transition: background-color 150ms ease, transform 100ms ease;
      white-space: nowrap;
    }
    .eb-btn-primary:hover {
      background: var(--ibk-brand-hover);
      border-color: var(--ibk-brand-hover);
      color: #FFFFFF;
    }
    .eb-btn-primary:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }
    .eb-btn-secondary {
      background: var(--ibk-surface-hover);
      border: 1px solid var(--ibk-border);
      color: var(--ibk-text);
      font-size: 13px;
      font-weight: 600;
      height: 38px;
      padding: 0 14px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      cursor: pointer;
      transition: border-color 150ms ease, background-color 150ms ease;
      white-space: nowrap;
    }
    .eb-btn-secondary:hover {
      border-color: var(--ibk-brand-border);
      color: var(--ibk-brand-text);
    }
    .eb-btn-sm {
      height: 30px;
      padding: 0 10px;
      font-size: 12px;
      border-radius: 7px;
    }
    .eb-btn-danger-soft {
      background: var(--ibk-danger-bg);
      border: 1px solid var(--ibk-danger-border);
      color: var(--ibk-danger-text);
    }
    .eb-btn-danger-soft:hover {
      background: #DC2626;
      border-color: #DC2626;
      color: #FFFFFF;
    }
    .eb-btn-success-soft {
      background: var(--ibk-success-bg);
      border: 1px solid var(--ibk-success-border);
      color: var(--ibk-success-text);
    }
    .eb-btn-success-soft:hover {
      background: #059669;
      border-color: #059669;
      color: #FFFFFF;
    }

    /* Recipients Chips */
    .eb-chip-box {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      max-height: 128px;
      overflow-y: auto;
      padding: 10px;
      border-radius: 8px;
      background: var(--ibk-surface-hover);
      border: 1px dashed var(--ibk-border);
      min-height: 46px;
    }
    .eb-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 9px;
      border-radius: 9999px;
      font-size: 12px;
      font-weight: 500;
      max-width: 100%;
    }
    .eb-chip.is-customer {
      background: var(--ibk-brand-soft);
      border: 1px solid var(--ibk-brand-border);
      color: var(--ibk-brand-text);
    }
    .eb-chip.is-manual {
      background: var(--ibk-info-bg);
      border: 1px solid var(--ibk-info-border);
      color: var(--ibk-info-text);
    }
    .eb-chip-remove {
      border: none;
      background: transparent;
      color: inherit;
      padding: 0;
      line-height: 1;
      cursor: pointer;
      font-size: 14px;
      opacity: 0.75;
    }
    .eb-chip-remove:hover { opacity: 1; }

    /* Customer Picker List */
    .eb-customer-list {
      max-height: 330px;
      overflow-y: auto;
      border: 1px solid var(--ibk-border);
      border-radius: 9px;
      background: var(--ibk-surface);
    }
    .eb-customer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 10px 12px;
      border-bottom: 1px solid var(--ibk-td-border);
      transition: background-color 120ms ease;
    }
    .eb-customer-row:last-child { border-bottom: none; }
    .eb-customer-row:hover { background: var(--ibk-surface-hover); }
    .eb-customer-left {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      min-width: 0;
      flex: 1;
    }
    .eb-customer-checkbox {
      width: 16px;
      height: 16px;
      margin-top: 3px;
      accent-color: var(--ibk-brand);
      cursor: pointer;
      flex-shrink: 0;
    }
    .eb-customer-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--ibk-text);
      line-height: 1.3;
    }
    .eb-customer-meta {
      font-size: 11.5px;
      color: var(--ibk-text-muted);
      margin-top: 2px;
      word-break: break-word;
    }
    .eb-customer-email-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 11.5px;
      color: var(--ibk-success-text);
      margin-top: 3px;
    }
    .eb-customer-no-email {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 11.5px;
      color: var(--ibk-text-dim);
      font-style: italic;
      margin-top: 3px;
    }

    /* Template Cards */
    .eb-template-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }
    @media (max-width: 767.98px) {
      .eb-template-grid { grid-template-columns: 1fr; }
    }
    .eb-template-card {
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      border-radius: 11px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
      transition: border-color 150ms ease;
    }
    .eb-template-card:hover {
      border-color: var(--ibk-brand-border);
    }
    .eb-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 9px;
      border-radius: 9999px;
      font-size: 11.5px;
      font-weight: 600;
      white-space: nowrap;
    }
    .eb-badge.brand { background: var(--ibk-brand-soft); color: var(--ibk-brand-text); border: 1px solid var(--ibk-brand-border); }
    .eb-badge.success { background: var(--ibk-success-bg); color: var(--ibk-success-text); border: 1px solid var(--ibk-success-border); }
    .eb-badge.danger { background: var(--ibk-danger-bg); color: var(--ibk-danger-text); border: 1px solid var(--ibk-danger-border); }
    .eb-badge.warn { background: var(--ibk-warn-bg); color: var(--ibk-warn-text); border: 1px solid var(--ibk-warn-border); }
    .eb-badge.info { background: var(--ibk-info-bg); color: var(--ibk-info-text); border: 1px solid var(--ibk-info-border); }

    /* History Table */
    .eb-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 0;
    }
    .eb-table thead th {
      background: var(--ibk-th-bg);
      color: var(--ibk-th-text);
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      padding: 11px 16px;
      border-bottom: 1px solid var(--ibk-td-border);
      white-space: nowrap;
    }
    .eb-table tbody td {
      padding: 12px 16px;
      font-size: 13px;
      color: var(--ibk-text);
      border-bottom: 1px solid var(--ibk-td-border);
      vertical-align: middle;
    }
    .eb-table tbody tr:hover td {
      background: var(--ibk-surface-hover);
    }

    /* Modals Dark/Light Support */
    .eb-modal .modal-content {
      background: var(--ibk-surface);
      color: var(--ibk-text);
      border: 1px solid var(--ibk-border);
      border-radius: 14px;
    }
    .eb-modal .modal-header {
      border-bottom: 1px solid var(--ibk-border);
      padding: 16px 20px;
    }
    .eb-modal .modal-footer {
      border-top: 1px solid var(--ibk-border);
      padding: 14px 20px;
    }
    .eb-modal .btn-close {
      filter: invert(1) grayscale(100%) brightness(200%);
    }
    body.theme-light .eb-modal .btn-close,
    html.theme-light .eb-modal .btn-close {
      filter: none;
    }

    /* Preview Iframe Frame */
    .eb-preview-stage {
      background: #E5E7EB;
      border-radius: 10px;
      padding: 14px;
      display: flex;
      justify-content: center;
      min-height: 460px;
    }
    .eb-preview-iframe {
      width: 100%;
      height: 500px;
      border: none;
      border-radius: 8px;
      background: #FFFFFF;
      transition: width 220ms ease;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.14);
    }
    .eb-preview-iframe.is-mobile {
      width: 375px;
      max-width: 100%;
    }

    /* Optional File Attachment Dropzone */
    .eb-attach-zone {
      border: 1.5px dashed var(--ibk-input-border);
      border-radius: 10px;
      background: var(--ibk-surface-hover);
      padding: 12px 14px;
      transition: border-color 150ms ease, background-color 150ms ease;
    }
    .eb-attach-zone.is-dragover {
      border-color: var(--ibk-brand);
      background: var(--ibk-brand-soft);
    }
    .eb-attach-list {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-top: 10px;
    }
    .eb-attach-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 10px;
      border-radius: 8px;
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      color: var(--ibk-text);
      font-size: 12px;
      font-weight: 500;
      max-width: 100%;
    }
    .eb-attach-chip i {
      color: var(--ibk-brand);
      font-size: 14px;
      flex-shrink: 0;
    }
    .eb-attach-size {
      font-size: 11px;
      color: var(--ibk-text-dim);
      white-space: nowrap;
    }
  </style>
@endsection

@extends('layout.template')

@section('content')
@php
  $isLocalMailer = in_array(strtolower((string) $mailConfig['host']), ['mailpit', 'localhost', '127.0.0.1', 'mailhog', ''], true)
      || in_array(strtolower((string) $mailConfig['mailer']), ['log', 'array'], true);
@endphp

<div class="page-content">
  <div class="container-fluid">
    <div class="eb-wrapper">

      <!-- 1. Page Header (Judul di Kiri, Toggle Tema di Kanan Atas) -->
      <div class="eb-header">
        <div class="eb-title">
          <h1>
            <i class="ri-inbox-archive-line" id="ebHeaderIcon" aria-hidden="true"></i>
            <span id="ebHeaderTitle">Inbox Email Broadcast</span>
          </h1>
          <div class="eb-subtitle" id="ebHeaderSubtitle">Pantau balasan customer yang masuk ke {{ $mailConfig['from_address'] ?: 'email POS' }} serta riwayat email broadcast terkirim</div>
        </div>

        <div class="eb-header-actions">
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon" aria-hidden="true"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
        </div>
      </div>

      <!-- 2. Baris Aksi Utama (Kiri) & Card Status SMTP Ringkas (Kanan) -->
      <div class="eb-top-control-row">
        <div class="eb-top-action-bar">
          <button type="button" class="eb-btn-secondary eb-btn-lg {{ $activeTab === 'inbox' ? 'd-none' : '' }}" id="btnBackToInbox" onclick="switchEbTab('inbox')">
            <i class="ri-arrow-left-line"></i>
            <span>Kembali ke Inbox</span>
          </button>

          <button type="button" class="eb-btn-primary eb-btn-lg {{ $activeTab === 'compose' ? 'd-none' : '' }}" id="btnOpenComposeView" onclick="switchEbTab('compose')">
            <i class="ri-edit-box-line"></i>
            <span>Tulis Broadcast</span>
          </button>

          <button type="button" class="eb-btn-secondary eb-btn-lg {{ $activeTab === 'templates' ? 'd-none' : '' }}" id="btnOpenTemplatesView" onclick="switchEbTab('templates')">
            <i class="ri-layout-2-line"></i>
            <span>Kelola Template</span>
            <span class="eb-tab-badge" id="badgeTemplateCount">{{ $templates->count() }}</span>
          </button>
        </div>

        <div class="eb-smtp-strip">
          <div class="eb-smtp-top">
            <span class="eb-smtp-pill {{ $isLocalMailer ? 'is-local' : 'is-ready' }}">
              <i class="{{ $isLocalMailer ? 'ri-information-line' : 'ri-checkbox-circle-line' }}"></i>
              {{ $isLocalMailer ? 'Mode Lokal' : 'SMTP Aktif' }}
            </span>
            <span class="text-truncate">
              <strong style="color: var(--ibk-text);">{{ $mailConfig['from_address'] ?: 'Email belum diatur' }}</strong>
            </span>
          </div>
          <div class="eb-smtp-bottom">
            @if ($isLocalMailer)
              <span style="font-size: 12px; color: var(--ibk-warn-text);">
                <i class="ri-settings-3-line"></i> Atur SMTP di <code>.env</code>
              </span>
            @else
              <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnTestSmtp">
                <i class="ri-plug-line"></i> Tes Koneksi
              </button>
            @endif
          </div>
        </div>
      </div>

      <!-- 3. KPI Summary Cards -->
      <div class="eb-kpi-grid">
        <div class="eb-kpi-card">
          <div>
            <div class="eb-kpi-label">Total Broadcast</div>
            <div class="eb-kpi-value" id="kpiTotalBroadcast">{{ number_format($stats['total_broadcasts'], 0, ',', '.') }}</div>
            <div class="eb-kpi-sub">Kampanye tercatat</div>
          </div>
          <span class="eb-kpi-icon brand"><i class="ri-send-plane-2-line"></i></span>
        </div>

        <div class="eb-kpi-card">
          <div>
            <div class="eb-kpi-label">Email Berhasil</div>
            <div class="eb-kpi-value" id="kpiTotalBerhasil">{{ number_format($stats['total_berhasil'], 0, ',', '.') }}</div>
            <div class="eb-kpi-sub">Terkirim ke penerima</div>
          </div>
          <span class="eb-kpi-icon success"><i class="ri-mail-check-line"></i></span>
        </div>

        <div class="eb-kpi-card">
          <div>
            <div class="eb-kpi-label">Email Gagal</div>
            <div class="eb-kpi-value" id="kpiTotalGagal">{{ number_format($stats['total_gagal'], 0, ',', '.') }}</div>
            <div class="eb-kpi-sub">Dapat dikirim ulang</div>
          </div>
          <span class="eb-kpi-icon danger"><i class="ri-mail-close-line"></i></span>
        </div>

        <div class="eb-kpi-card">
          <div>
            <div class="eb-kpi-label">Customer Punya Email</div>
            <div class="eb-kpi-value">
              <span id="kpiCustomersWithEmail">{{ number_format($stats['customers_with_email'], 0, ',', '.') }}</span>
              <span style="font-size: 13px; font-weight: 500; color: var(--ibk-text-muted);">/ {{ number_format($stats['total_customers'], 0, ',', '.') }}</span>
            </div>
            <div class="eb-kpi-sub">Dari data customer sistem</div>
          </div>
          <span class="eb-kpi-icon info"><i class="ri-contacts-book-2-line"></i></span>
        </div>
      </div>

      <!-- =================================================================== -->
      <!-- TAB 1: TULIS & KIRIM BROADCAST                                      -->
      <!-- =================================================================== -->
      <div class="eb-tab-pane {{ $activeTab === 'compose' ? '' : 'd-none' }}" id="ebPaneCompose">
        <div class="eb-compose-grid">

          <!-- Left Column: Editor & Message -->
          <div class="eb-card">
            <div class="eb-card-header">
              <h2 class="eb-card-title">
                <i class="ri-mail-add-line"></i>
                <span>Komposer Email Broadcast</span>
              </h2>
              <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnResetCompose">
                <i class="ri-refresh-line"></i> Reset Form
              </button>
            </div>

            <div class="eb-card-body">
              <!-- Pilih Template -->
              <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <label class="eb-label mb-0" for="selectTemplate">Gunakan Template Email (Opsional)</label>
                  <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size: 12px; color: var(--ibk-brand-text);" onclick="switchEbTab('templates')">
                    <i class="ri-settings-4-line"></i> Kelola Template
                  </button>
                </div>
                <select id="selectTemplate" class="eb-select">
                  <option value="">-- Tulis manual atau pilih template --</option>
                  @foreach ($templates as $tpl)
                    <option value="{{ $tpl->id }}">[{{ $tpl->kategori }}] {{ $tpl->nama_template }}</option>
                  @endforeach
                </select>
              </div>

              <!-- Subjek Email -->
              <div class="mb-3">
                <label class="eb-label" for="inputSubjek">Subjek Email <span class="text-danger">*</span></label>
                <input type="text" id="inputSubjek" class="eb-input" placeholder="Contoh: Promo Spesial Ibekami untuk @{{nama_customer}}!" maxlength="255">
                <div class="eb-var-bar">
                  <span style="font-size: 11.5px; color: var(--ibk-text-dim);">Sisipkan variabel otomatis:</span>
                  <button type="button" class="eb-var-chip" data-insert-var="@{{nama_customer}}"><i class="ri-user-line"></i> @{{nama_customer}}</button>
                  <button type="button" class="eb-var-chip" data-insert-var="@{{perusahaan}}"><i class="ri-building-line"></i> @{{perusahaan}}</button>
                  <button type="button" class="eb-var-chip" data-insert-var="@{{tanggal}}"><i class="ri-calendar-line"></i> @{{tanggal}}</button>
                </div>
              </div>

              <!-- Isi Pesan Rich Editor -->
              <div class="mb-3">
                <label class="eb-label">Isi Pesan Email <span class="text-danger">*</span></label>
                <div class="eb-editor-box">
                  <div class="eb-editor-toolbar" role="toolbar" aria-label="Format Pesan">
                    <button type="button" class="eb-tool-btn" data-cmd="bold" title="Tebal (Bold)"><i class="ri-bold"></i></button>
                    <button type="button" class="eb-tool-btn" data-cmd="italic" title="Miring (Italic)"><i class="ri-italic"></i></button>
                    <button type="button" class="eb-tool-btn" data-cmd="underline" title="Garis Bawah"><i class="ri-underline"></i></button>
                    <span class="eb-tool-sep"></span>
                    <button type="button" class="eb-tool-btn" data-cmd="formatBlock" data-val="H3" title="Judul"><i class="ri-h-3"></i></button>
                    <button type="button" class="eb-tool-btn" data-cmd="insertUnorderedList" title="Daftar Poin"><i class="ri-list-unordered"></i></button>
                    <button type="button" class="eb-tool-btn" data-cmd="insertOrderedList" title="Daftar Nomor"><i class="ri-list-ordered"></i></button>
                    <span class="eb-tool-sep"></span>
                    <button type="button" class="eb-tool-btn" id="btnInsertLink" title="Sisipkan Tautan"><i class="ri-link"></i></button>
                    <button type="button" class="eb-tool-btn" data-cmd="insertHorizontalRule" title="Garis Pemisah"><i class="ri-separator"></i></button>
                    <button type="button" class="eb-tool-btn" data-cmd="removeFormat" title="Hapus Format"><i class="ri-format-clear"></i></button>
                  </div>
                  <div id="emailEditor" class="eb-editor-area" contenteditable="true" data-placeholder="Tulis pesan email broadcast Anda di sini... Anda dapat menggunakan tombol format di atas atau memilih template."></div>
                </div>
              </div>

              <!-- Lampiran File (Opsional) -->
              <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <label class="eb-label mb-0" for="inputAttachments">
                    <i class="ri-attachment-2" style="color: var(--ibk-brand);"></i> Lampiran File <span style="font-weight: 400; color: var(--ibk-text-dim);">(Opsional, maks. 5 file &bull; 10 MB/file)</span>
                  </label>
                  <button type="button" class="eb-btn-secondary eb-btn-sm d-none" id="btnClearAttachments">
                    <i class="ri-close-line"></i> Hapus Semua
                  </button>
                </div>
                <div class="eb-attach-zone" id="attachDropZone">
                  <input type="file" id="inputAttachments" class="d-none" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.gif,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.txt,.zip">
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div style="font-size: 12.5px; color: var(--ibk-text-muted);">
                      Tarik &amp; lepas file ke sini atau klik <strong>Pilih File</strong> (PDF, Gambar, Word, Excel, PPT, ZIP)
                    </div>
                    <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnPickAttachments">
                      <i class="ri-upload-2-line"></i> Pilih File
                    </button>
                  </div>
                  <div class="eb-attach-list d-none" id="attachmentChipsList"></div>
                </div>
              </div>

              <!-- Action Bar -->
              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top" style="border-color: var(--ibk-border) !important;">
                <div style="font-size: 12.5px; color: var(--ibk-text-muted);">
                  Penerima terpilih: <strong id="composeRecipientSummary" style="color: var(--ibk-brand-text);">0 email</strong>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                  <button type="button" class="eb-btn-secondary" id="btnPreviewEmail">
                    <i class="ri-eye-line"></i> Preview Email
                  </button>
                  <button type="button" class="eb-btn-primary" id="btnSendBroadcast">
                    <i class="ri-send-plane-fill"></i> Kirim Broadcast
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Recipients (Manual + System Customers) -->
          <div class="eb-card">
            <div class="eb-card-header">
              <h2 class="eb-card-title">
                <i class="ri-group-line"></i>
                <span>Penerima Email</span>
              </h2>
              <div class="d-flex align-items-center gap-2">
                <span class="eb-badge brand" id="badgeSelectedTotal">0 dipilih</span>
                <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnClearRecipients" title="Hapus semua penerima terpilih">
                  <i class="ri-delete-bin-6-line"></i>
                </button>
              </div>
            </div>

            <div class="eb-card-body">
              <!-- Selected Chips -->
              <div class="mb-3">
                <label class="eb-label">Daftar Penerima Terpilih</label>
                <div class="eb-chip-box" id="selectedRecipientsChips">
                  <span style="font-size: 12px; color: var(--ibk-text-dim); align-self: center;">Belum ada penerima dipilih. Tambahkan email manual atau centang customer di bawah.</span>
                </div>
              </div>

              <!-- Manual Email Input -->
              <div class="mb-3 pb-3 border-bottom" style="border-color: var(--ibk-border) !important;">
                <label class="eb-label" for="inputManualEmails">
                  <i class="ri-keyboard-box-line" style="color: var(--ibk-brand);"></i> Input Penerima Manual
                </label>
                <div class="d-flex gap-2">
                  <textarea id="inputManualEmails" rows="2" class="eb-textarea" placeholder="Ketik satu atau beberapa email (pisahkan dengan koma, titik koma, atau baris baru)&#10;Contoh: budi@gmail.com, cs@mitra.co.id"></textarea>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2">
                  <span style="font-size: 11.5px; color: var(--ibk-text-dim);">Validasi otomatis &amp; anti duplikat</span>
                  <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnAddManualEmails">
                    <i class="ri-add-line"></i> Tambah Manual
                  </button>
                </div>
              </div>

              <!-- System Customer Picker -->
              <div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                  <label class="eb-label mb-0">
                    <i class="ri-database-2-line" style="color: var(--ibk-brand);"></i> Data Customer Sistem POS
                  </label>
                  <div class="d-flex align-items-center gap-1">
                    <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnSelectAllCustomers">
                      <i class="ri-checkbox-multiple-line"></i> Pilih Semua
                    </button>
                  </div>
                </div>

                <!-- Filters -->
                <div class="row g-2 mb-2">
                  <div class="col-7">
                    <input type="text" id="searchCustomerInput" class="eb-input" placeholder="Cari nama / instansi / email...">
                  </div>
                  <div class="col-5">
                    <select id="filterCustomerInvoice" class="eb-select">
                      <option value="">Semua Kategori</option>
                      @foreach ($invoices as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->nama_invoice }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <div class="form-check mb-2">
                  <input class="form-check-input" type="checkbox" id="toggleOnlyWithEmail" style="accent-color: var(--ibk-brand);">
                  <label class="form-check-label" for="toggleOnlyWithEmail" style="font-size: 12px; color: var(--ibk-text-muted); cursor: pointer;">
                    Tampilkan hanya customer yang sudah memiliki email
                  </label>
                </div>

                <!-- Customer List -->
                <div class="eb-customer-list" id="systemCustomerList">
                  <!-- Rendered dynamically by JS -->
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- =================================================================== -->
      <!-- TAB 2: TEMPLATE EMAIL                                               -->
      <!-- =================================================================== -->
      <div class="eb-tab-pane {{ $activeTab === 'templates' ? '' : 'd-none' }}" id="ebPaneTemplates">
        <div class="eb-card">
          <div class="eb-card-header">
            <h2 class="eb-card-title">
              <i class="ri-layout-2-line"></i>
              <span>Daftar Template Email</span>
            </h2>
            <button type="button" class="eb-btn-primary eb-btn-sm" id="btnOpenNewTemplate">
              <i class="ri-add-line"></i> Tambah Template
            </button>
          </div>
          <div class="eb-card-body">
            <div class="eb-template-grid" id="templateCardsGrid">
              <!-- Rendered dynamically by JS -->
            </div>
          </div>
        </div>
      </div>

      <!-- =================================================================== -->
      <!-- VIEW 1 (DEFAULT): INBOX (KOTAK MASUK BALASAN & TERKIRIM BROADCAST)  -->
      <!-- =================================================================== -->
      <div class="eb-tab-pane {{ $activeTab === 'inbox' ? '' : 'd-none' }}" id="ebPaneInbox">
        <div class="eb-card">
          <div class="eb-card-header">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <div class="eb-tab-switch eb-inbox-subtabs" role="tablist" aria-label="Submenu Inbox">
                <button type="button" class="eb-tab-btn is-active" data-inbox-sub="incoming" id="btnInboxSubIncoming">
                  <i class="ri-mail-unread-line"></i>
                  <span>Kotak Masuk<span class="d-none d-sm-inline"> (Balasan)</span></span>
                  <span class="eb-tab-badge" id="badgeInboxIncomingCount">{{ $stats['inbox_total'] }}</span>
                </button>
                <button type="button" class="eb-tab-btn" data-inbox-sub="sent" id="btnInboxSubSent">
                  <i class="ri-send-plane-2-line"></i>
                  <span>Terkirim<span class="d-none d-sm-inline"> (Broadcast)</span></span>
                  <span class="eb-tab-badge" id="badgeHistoryCount">{{ $stats['total_broadcasts'] }}</span>
                </button>
              </div>
              <span class="eb-badge warn {{ $stats['inbox_unread'] > 0 ? '' : 'd-none' }}" id="badgeInboxUnreadPill">
                <span id="inboxUnreadNum">{{ $stats['inbox_unread'] }}</span> belum dibaca
              </span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
              <!-- Toolbar Kotak Masuk -->
              <div id="inboxIncomingTools" class="d-flex flex-wrap align-items-center gap-2">
                <input type="text" id="searchInboxInput" class="eb-input" style="width: 210px; height: 34px;" placeholder="Cari pengirim / subjek...">
                <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnSyncInbox" title="Tarik email balasan terbaru dari server">
                  <i class="ri-refresh-line" id="iconSyncInbox"></i>
                  <span>Sinkronkan Inbox</span>
                </button>
              </div>

              <!-- Toolbar Terkirim -->
              <div id="inboxSentTools" class="d-none d-flex flex-wrap align-items-center gap-2">
                <input type="text" id="searchHistoryInput" class="eb-input" style="width: 210px; height: 34px;" placeholder="Cari subjek / pengirim...">
                <select id="filterHistoryStatus" class="eb-select" style="width: 155px; height: 34px;">
                  <option value="">Semua Status</option>
                  <option value="berhasil">Berhasil</option>
                  <option value="sebagian_gagal">Sebagian Gagal</option>
                  <option value="gagal">Gagal</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Sub-pane A: Kotak Masuk (Balasan Customer / Email Masuk) -->
          <div id="inboxSubIncomingPane">
            <div class="table-responsive">
              <table class="eb-table" id="inboxIncomingTable">
                <thead>
                  <tr>
                    <th style="width: 165px;">Waktu Masuk</th>
                    <th>Pengirim</th>
                    <th>Subjek &amp; Cuplikan Pesan</th>
                    <th class="text-center" style="width: 110px;">Status</th>
                    <th class="text-center" style="width: 165px;">Aksi</th>
                  </tr>
                </thead>
                <tbody id="inboxIncomingBody">
                  <!-- Rendered dynamically by JS -->
                </tbody>
              </table>
            </div>
          </div>

          <!-- Sub-pane B: Terkirim (Riwayat Broadcast) -->
          <div id="inboxSubSentPane" class="d-none">
            <div class="table-responsive">
              <table class="eb-table" id="historyTable">
                <thead>
                  <tr>
                    <th>Waktu Kirim</th>
                    <th>Subjek &amp; Template</th>
                    <th>Pengirim</th>
                    <th class="text-center">Penerima</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 165px;">Aksi</th>
                  </tr>
                </thead>
                <tbody id="historyTableBody">
                  <!-- Rendered dynamically by JS -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: PREVIEW EMAIL                                                      -->
<!-- ========================================================================= -->
<div class="modal fade eb-modal" id="modalPreviewEmail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0"><i class="ri-eye-line me-1" style="color: var(--ibk-brand);"></i> Preview Email Broadcast</h5>
          <div style="font-size: 12px; color: var(--ibk-text-muted); margin-top: 2px;">
            Subjek: <strong id="previewRenderedSubject" style="color: var(--ibk-text);">-</strong>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2 ms-auto me-3">
          <div class="btn-group btn-group-sm" role="group" aria-label="Ukuran Layar Preview">
            <button type="button" class="eb-btn-secondary eb-btn-sm is-viewport-active" id="btnPreviewDesktop" onclick="setPreviewViewport('desktop')">
              <i class="ri-computer-line"></i> Desktop
            </button>
            <button type="button" class="eb-btn-secondary eb-btn-sm" id="btnPreviewMobile" onclick="setPreviewViewport('mobile')">
              <i class="ri-smartphone-line"></i> Mobile
            </button>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div id="previewAttachmentsBar" class="d-none mb-2 p-2 px-3 rounded-3" style="background: var(--ibk-surface-hover); border: 1px solid var(--ibk-border); font-size: 12.5px;">
          <span style="color: var(--ibk-text-muted); font-weight: 600;"><i class="ri-attachment-2" style="color: var(--ibk-brand);"></i> Lampiran:</span>
          <span id="previewAttachmentsList" class="ms-1"></span>
        </div>
        <div class="eb-preview-stage">
          <iframe id="previewEmailIframe" class="eb-preview-iframe" sandbox="allow-same-origin" title="Preview Email"></iframe>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <span style="font-size: 12px; color: var(--ibk-text-muted);">
          <i class="ri-information-line"></i> Variabel seperti <code>@{{nama_customer}}</code> akan otomatis disesuaikan untuk tiap penerima saat dikirim.
        </span>
        <button type="button" class="eb-btn-secondary" data-bs-dismiss="modal">Tutup Preview</button>
      </div>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: SIMPAN / EDIT EMAIL CUSTOMER                                       -->
<!-- ========================================================================= -->
<div class="modal fade eb-modal" id="modalCustomerEmail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold mb-0"><i class="ri-mail-add-line me-1" style="color: var(--ibk-brand);"></i> Simpan Email Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form id="formCustomerEmail">
        <div class="modal-body">
          <input type="hidden" id="ceCustomerName">
          <input type="hidden" id="cePerusahaan">
          <input type="hidden" id="ceNoTelepon">
          <div class="mb-3 p-3 rounded-3" style="background: var(--ibk-surface-hover); border: 1px solid var(--ibk-border);">
            <div style="font-weight: 700; font-size: 14px;" id="ceDisplayName">-</div>
            <div style="font-size: 12px; color: var(--ibk-text-muted);" id="ceDisplayMeta">-</div>
          </div>
          <div class="mb-2">
            <label class="eb-label" for="ceEmailInput">Alamat Email Customer <span class="text-danger">*</span></label>
            <input type="email" id="ceEmailInput" class="eb-input" placeholder="nama@domain.com" required>
          </div>
          <div style="font-size: 11.5px; color: var(--ibk-text-dim);">
            Email yang disimpan akan otomatis terhubung dengan data customer ini untuk broadcast berikutnya.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="eb-btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="eb-btn-primary" id="btnSaveCustomerEmail">
            <i class="ri-save-line"></i> Simpan &amp; Pilih
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: TAMBAH / EDIT TEMPLATE EMAIL                                       -->
<!-- ========================================================================= -->
<div class="modal fade eb-modal" id="modalTemplateForm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold mb-0" id="templateModalTitle"><i class="ri-layout-2-line me-1" style="color: var(--ibk-brand);"></i> Tambah Template Email</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form id="formTemplate">
        <div class="modal-body">
          <input type="hidden" id="tplId">
          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label class="eb-label" for="tplNama">Nama Template <span class="text-danger">*</span></label>
              <input type="text" id="tplNama" class="eb-input" placeholder="Contoh: Promo Akhir Tahun Ibekami" required>
            </div>
            <div class="col-md-5">
              <label class="eb-label" for="tplKategori">Kategori <span class="text-danger">*</span></label>
              <select id="tplKategori" class="eb-select" required>
                <option value="Promo">Promo</option>
                <option value="Pengumuman">Pengumuman</option>
                <option value="Follow Up">Follow Up</option>
                <option value="Apresiasi">Apresiasi</option>
                <option value="Tagihan">Tagihan</option>
                <option value="Umum">Umum</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="eb-label" for="tplSubjek">Subjek Email <span class="text-danger">*</span></label>
            <input type="text" id="tplSubjek" class="eb-input" placeholder="Subjek email..." required>
          </div>
          <div class="mb-2">
            <label class="eb-label" for="tplIsiPesan">Isi Pesan (Mendukung HTML dasar &amp; variabel @{{nama_customer}}, @{{perusahaan}}, @{{tanggal}}) <span class="text-danger">*</span></label>
            <textarea id="tplIsiPesan" rows="8" class="eb-textarea" placeholder="<p>Halo <strong>@{{nama_customer}}</strong>,</p><p>Tulis isi template di sini...</p>" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="eb-btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="eb-btn-primary" id="btnSaveTemplate">
            <i class="ri-save-line"></i> Simpan Template
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: BACA PESAN MASUK (INBOX REPLY)                                     -->
<!-- ========================================================================= -->
<div class="modal fade eb-modal" id="modalInboxMessage" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0" id="imSubject">-</h5>
          <div style="font-size: 12px; color: var(--ibk-text-muted); margin-top: 3px;" id="imMeta">-</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div id="imBounceNotice" class="d-none mb-3 p-3 rounded-3" style="background: var(--ibk-danger-bg); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger-text); font-size: 12.5px;">
          <i class="ri-error-warning-line me-1"></i>
          <strong>Notifikasi Bounce / Pengiriman Gagal:</strong> Server email melaporkan pesan tidak dapat diterima oleh alamat tujuan.
        </div>
        <div id="imBodyContainer" class="p-3 rounded-3" style="background: var(--ibk-surface-hover); border: 1px solid var(--ibk-border); font-size: 13.5px; line-height: 1.65; white-space: pre-wrap; word-break: break-word;"></div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="eb-btn-primary" id="btnReplyFromInboxModal">
          <i class="ri-reply-line"></i> Balas Email Ini
        </button>
        <button type="button" class="eb-btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: DETAIL RIWAYAT PENGIRIMAN                                          -->
<!-- ========================================================================= -->
<div class="modal fade eb-modal" id="modalHistoryDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0"><i class="ri-file-list-3-line me-1" style="color: var(--ibk-brand);"></i> Detail Pengiriman Email Broadcast</h5>
          <div style="font-size: 12px; color: var(--ibk-text-muted); margin-top: 2px;" id="historyDetailMeta">-</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <div class="p-3 rounded-3" style="background: var(--ibk-surface-hover); border: 1px solid var(--ibk-border);">
              <div style="font-size: 11.5px; color: var(--ibk-text-muted);">Total Penerima</div>
              <div style="font-size: 18px; font-weight: 700;" id="hdTotalPenerima">0</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 rounded-3" style="background: var(--ibk-success-bg); border: 1px solid var(--ibk-success-border);">
              <div style="font-size: 11.5px; color: var(--ibk-success-text);">Berhasil Terkirim</div>
              <div style="font-size: 18px; font-weight: 700; color: var(--ibk-success-text);" id="hdTotalBerhasil">0</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 rounded-3" style="background: var(--ibk-danger-bg); border: 1px solid var(--ibk-danger-border);">
              <div style="font-size: 11.5px; color: var(--ibk-danger-text);">Gagal Terkirim</div>
              <div style="font-size: 18px; font-weight: 700; color: var(--ibk-danger-text);" id="hdTotalGagal">0</div>
            </div>
          </div>
        </div>

        <div id="hdAttachmentsBox" class="d-none mb-3 p-3 rounded-3" style="background: var(--ibk-surface-hover); border: 1px solid var(--ibk-border);">
          <div style="font-size: 12px; font-weight: 600; color: var(--ibk-text-muted); margin-bottom: 6px;">
            <i class="ri-attachment-2" style="color: var(--ibk-brand);"></i> File Lampiran Terkirim
          </div>
          <div class="d-flex flex-wrap gap-2" id="hdAttachmentsList"></div>
        </div>

        <div class="mb-3">
          <div class="eb-label">Daftar Status Per Penerima</div>
          <div class="table-responsive" style="border: 1px solid var(--ibk-border); border-radius: 10px; max-height: 360px; overflow-y: auto;">
            <table class="eb-table">
              <thead>
                <tr>
                  <th>Email Penerima</th>
                  <th>Nama / Instansi</th>
                  <th>Sumber</th>
                  <th>Status</th>
                  <th>Waktu</th>
                  <th>Keterangan / Error</th>
                </tr>
              </thead>
              <tbody id="hdRecipientsBody"></tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="eb-btn-primary d-none" id="btnRetryFailedFromModal">
          <i class="ri-refresh-line"></i> Kirim Ulang Penerima Gagal
        </button>
        <button type="button" class="eb-btn-secondary ms-auto" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('plugins')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  function getModal(id) {
    const el = document.getElementById(id);
    if (!el || typeof window.bootstrap === 'undefined') return null;
    return window.bootstrap.Modal.getOrCreateInstance(el);
  }

  const ROUTES = {
    saveCustomerEmail: @json(route('email-broadcast.customers.save-email')),
    preview: @json(route('email-broadcast.preview')),
    send: @json(route('email-broadcast.send')),
    testSmtp: @json(route('email-broadcast.test-smtp')),
    inboxSync: @json(route('email-broadcast.inbox.sync')),
    inboxBase: @json(url('/email-broadcast/inbox')),
    historyShowBase: @json(url('/email-broadcast/history')),
    templatesStore: @json(route('email-broadcast.templates.store')),
    templatesBase: @json(url('/email-broadcast/templates')),
  };

  // Initial state from server
  let state = {
    customers: @json($customers),
    templates: @json($templates),
    broadcasts: @json($broadcasts),
    inboxMessages: @json($inboxMessages),
    selectedRecipients: new Map(), // key: lowercased email -> { email, nama, perusahaan, source }
    selectedFiles: [], // Array<File> (opsional)
    activeHistoryId: null,
    activeInboxMessage: null,
    activeInboxSub: 'incoming', // 'incoming' | 'sent'
    lastFocusedField: 'editor', // 'subjek' | 'editor'
  };

  function formatFileSize(bytes) {
    const b = Number(bytes || 0);
    if (b < 1024) return b + ' B';
    if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
    return (b / (1024 * 1024)).toFixed(2) + ' MB';
  }

  // Utility: Escape HTML
  function esc(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  // =========================================================================
  // VIEW SWITCHING (INBOX DEFAULT | TULIS BROADCAST | KELOLA TEMPLATE)
  // =========================================================================
  window.switchEbTab = function(tab, inboxSub) {
    if (tab === 'history') tab = 'inbox';

    document.getElementById('ebPaneInbox').classList.toggle('d-none', tab !== 'inbox');
    document.getElementById('ebPaneCompose').classList.toggle('d-none', tab !== 'compose');
    document.getElementById('ebPaneTemplates').classList.toggle('d-none', tab !== 'templates');

    document.getElementById('btnBackToInbox').classList.toggle('d-none', tab === 'inbox');
    document.getElementById('btnOpenTemplatesView').classList.toggle('d-none', tab === 'templates');
    document.getElementById('btnOpenComposeView').classList.toggle('d-none', tab === 'compose');

    const titleEl = document.getElementById('ebHeaderTitle');
    const subEl = document.getElementById('ebHeaderSubtitle');
    const iconEl = document.getElementById('ebHeaderIcon');

    if (tab === 'inbox') {
      iconEl.className = 'ri-inbox-archive-line';
      titleEl.textContent = 'Inbox Email Broadcast';
      subEl.textContent = 'Pantau balasan customer yang masuk serta riwayat email broadcast terkirim';
      if (inboxSub) switchInboxSubTab(inboxSub);
    } else if (tab === 'compose') {
      iconEl.className = 'ri-mail-send-line';
      titleEl.textContent = 'Tulis Email Broadcast';
      subEl.textContent = 'Tulis dan kirim email massal atau personal dengan template, lampiran, dan preview langsung';
    } else if (tab === 'templates') {
      iconEl.className = 'ri-layout-2-line';
      titleEl.textContent = 'Kelola Template Email';
      subEl.textContent = 'Buat, ubah, dan kelola template email agar pengiriman broadcast lebih cepat';
    }
  };

  window.switchInboxSubTab = function(sub) {
    state.activeInboxSub = sub;
    document.getElementById('btnInboxSubIncoming').classList.toggle('is-active', sub === 'incoming');
    document.getElementById('btnInboxSubSent').classList.toggle('is-active', sub === 'sent');
    document.getElementById('inboxSubIncomingPane').classList.toggle('d-none', sub !== 'incoming');
    document.getElementById('inboxSubSentPane').classList.toggle('d-none', sub !== 'sent');
    document.getElementById('inboxIncomingTools').classList.toggle('d-none', sub !== 'incoming');
    document.getElementById('inboxSentTools').classList.toggle('d-none', sub !== 'sent');
  };

  document.getElementById('btnInboxSubIncoming').addEventListener('click', () => switchInboxSubTab('incoming'));
  document.getElementById('btnInboxSubSent').addEventListener('click', () => switchInboxSubTab('sent'));

  // =========================================================================
  // RICH EDITOR & VARIABLE CHIPS
  // =========================================================================
  const inputSubjek = document.getElementById('inputSubjek');
  const emailEditor = document.getElementById('emailEditor');

  inputSubjek.addEventListener('focus', () => { state.lastFocusedField = 'subjek'; });
  emailEditor.addEventListener('focus', () => { state.lastFocusedField = 'editor'; });

  document.querySelectorAll('.eb-tool-btn[data-cmd]').forEach(btn => {
    btn.addEventListener('click', () => {
      emailEditor.focus();
      document.execCommand(btn.dataset.cmd, false, btn.dataset.val || null);
    });
  });

  document.getElementById('btnInsertLink').addEventListener('click', async () => {
    const { value: url } = await Swal.fire({
      title: 'Sisipkan Tautan (Link)',
      input: 'url',
      inputPlaceholder: 'https://ibekami.com',
      showCancelButton: true,
      confirmButtonText: 'Sisipkan',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#EA580C',
    });
    if (url) {
      emailEditor.focus();
      document.execCommand('createLink', false, url);
    }
  });

  document.querySelectorAll('[data-insert-var]').forEach(chip => {
    chip.addEventListener('click', () => {
      const token = chip.dataset.insertVar;
      if (state.lastFocusedField === 'subjek') {
        const start = inputSubjek.selectionStart ?? inputSubjek.value.length;
        const end = inputSubjek.selectionEnd ?? inputSubjek.value.length;
        inputSubjek.value = inputSubjek.value.slice(0, start) + token + inputSubjek.value.slice(end);
        inputSubjek.focus();
        inputSubjek.setSelectionRange(start + token.length, start + token.length);
      } else {
        emailEditor.focus();
        document.execCommand('insertText', false, token);
      }
    });
  });

  document.getElementById('btnResetCompose').addEventListener('click', () => {
    document.getElementById('selectTemplate').value = '';
    inputSubjek.value = '';
    emailEditor.innerHTML = '';
    state.selectedFiles = [];
    renderAttachmentsList();
  });

  // =========================================================================
  // OPTIONAL FILE ATTACHMENTS
  // =========================================================================
  const MAX_ATTACH_FILES = 5;
  const MAX_ATTACH_SIZE = 10 * 1024 * 1024; // 10 MB
  const inputAttachments = document.getElementById('inputAttachments');
  const attachDropZone = document.getElementById('attachDropZone');

  function renderAttachmentsList() {
    const listEl = document.getElementById('attachmentChipsList');
    const clearBtn = document.getElementById('btnClearAttachments');

    if (!state.selectedFiles.length) {
      listEl.classList.add('d-none');
      listEl.innerHTML = '';
      clearBtn.classList.add('d-none');
      return;
    }

    listEl.classList.remove('d-none');
    clearBtn.classList.remove('d-none');
    listEl.innerHTML = state.selectedFiles.map((file, idx) => `
      <span class="eb-attach-chip" title="${esc(file.name)}">
        <i class="ri-file-text-line"></i>
        <span class="text-truncate" style="max-width: 210px;">${esc(file.name)}</span>
        <span class="eb-attach-size">(${formatFileSize(file.size)})</span>
        <button type="button" class="eb-chip-remove" onclick="removeAttachmentAt(${idx})" aria-label="Hapus lampiran">&times;</button>
      </span>
    `).join('');
  }

  function addFilesToAttachments(fileList) {
    const incoming = Array.from(fileList || []);
    const rejected = [];

    incoming.forEach(file => {
      if (state.selectedFiles.length >= MAX_ATTACH_FILES) {
        rejected.push(`${file.name} (maksimal ${MAX_ATTACH_FILES} file)`);
        return;
      }
      if (file.size > MAX_ATTACH_SIZE) {
        rejected.push(`${file.name} (melebihi 10 MB)`);
        return;
      }
      const dup = state.selectedFiles.some(f => f.name === file.name && f.size === file.size);
      if (!dup) {
        state.selectedFiles.push(file);
      }
    });

    renderAttachmentsList();
    if (rejected.length) {
      Swal.fire({
        icon: 'warning',
        title: 'Sebagian File Tidak Ditambahkan',
        text: rejected.join(', '),
      });
    }
  }

  window.removeAttachmentAt = function(index) {
    state.selectedFiles.splice(index, 1);
    renderAttachmentsList();
  };

  document.getElementById('btnPickAttachments').addEventListener('click', () => {
    inputAttachments.value = '';
    inputAttachments.click();
  });

  inputAttachments.addEventListener('change', (e) => {
    addFilesToAttachments(e.target.files);
  });

  document.getElementById('btnClearAttachments').addEventListener('click', () => {
    state.selectedFiles = [];
    renderAttachmentsList();
  });

  ['dragenter', 'dragover'].forEach(ev => {
    attachDropZone.addEventListener(ev, (e) => {
      e.preventDefault();
      attachDropZone.classList.add('is-dragover');
    });
  });
  ['dragleave', 'drop'].forEach(ev => {
    attachDropZone.addEventListener(ev, (e) => {
      e.preventDefault();
      attachDropZone.classList.remove('is-dragover');
    });
  });
  attachDropZone.addEventListener('drop', (e) => {
    if (e.dataTransfer?.files?.length) {
      addFilesToAttachments(e.dataTransfer.files);
    }
  });

  // =========================================================================
  // TEMPLATE SELECTION & MANAGEMENT
  // =========================================================================
  function syncTemplateSelect() {
    const sel = document.getElementById('selectTemplate');
    const prev = sel.value;
    sel.innerHTML = '<option value="">-- Tulis manual atau pilih template --</option>';
    state.templates.forEach(t => {
      const opt = document.createElement('option');
      opt.value = t.id;
      opt.textContent = `[${t.kategori}] ${t.nama_template}`;
      sel.appendChild(opt);
    });
    if ([...sel.options].some(o => o.value === prev)) {
      sel.value = prev;
    }
    document.getElementById('badgeTemplateCount').textContent = state.templates.length;
  }

  function applyTemplateById(id) {
    const tpl = state.templates.find(t => String(t.id) === String(id));
    if (!tpl) return;
    document.getElementById('selectTemplate').value = tpl.id;
    inputSubjek.value = tpl.subjek;
    emailEditor.innerHTML = tpl.isi_pesan;
  }

  document.getElementById('selectTemplate').addEventListener('change', function() {
    if (this.value) {
      applyTemplateById(this.value);
    }
  });

  function renderTemplatesGrid() {
    const grid = document.getElementById('templateCardsGrid');
    if (!state.templates.length) {
      grid.innerHTML = '<div class="text-center py-5" style="grid-column: 1/-1; color: var(--ibk-text-muted);">Belum ada template email. Klik <strong>Tambah Template</strong> untuk membuat template baru.</div>';
      return;
    }

    grid.innerHTML = state.templates.map(t => {
      const plainText = (t.isi_pesan || '').replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
      const snippet = plainText.length > 150 ? plainText.slice(0, 150) + '...' : plainText;
      return `
        <div class="eb-template-card">
          <div>
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <span class="eb-badge brand">${esc(t.kategori)}</span>
              ${t.is_default ? '<span class="eb-badge info">Bawaan</span>' : ''}
            </div>
            <div style="font-weight: 700; font-size: 14.5px; color: var(--ibk-text); margin-bottom: 4px;">${esc(t.nama_template)}</div>
            <div style="font-size: 12.5px; color: var(--ibk-brand-text); margin-bottom: 8px;">Subjek: ${esc(t.subjek)}</div>
            <div style="font-size: 12.5px; color: var(--ibk-text-muted); line-height: 1.55;">${esc(snippet)}</div>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top" style="border-color: var(--ibk-border) !important;">
            <button type="button" class="eb-btn-primary eb-btn-sm" onclick="useTemplateAndCompose(${t.id})">
              <i class="ri-check-line"></i> Gunakan
            </button>
            <div class="d-flex align-items-center gap-1">
              <button type="button" class="eb-btn-secondary eb-btn-sm" onclick="openEditTemplate(${t.id})">
                <i class="ri-edit-line"></i> Edit
              </button>
              <button type="button" class="eb-btn-secondary eb-btn-sm eb-btn-danger-soft" onclick="deleteTemplate(${t.id})">
                <i class="ri-delete-bin-line"></i>
              </button>
            </div>
          </div>
        </div>
      `;
    }).join('');
  }

  window.useTemplateAndCompose = function(id) {
    applyTemplateById(id);
    switchEbTab('compose');
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: 'Template diterapkan ke editor',
      showConfirmButton: false,
      timer: 1800,
    });
  };

  document.getElementById('btnOpenNewTemplate').addEventListener('click', () => {
    document.getElementById('templateModalTitle').innerHTML = '<i class="ri-layout-2-line me-1" style="color: var(--ibk-brand);"></i> Tambah Template Email';
    document.getElementById('tplId').value = '';
    document.getElementById('tplNama').value = '';
    document.getElementById('tplKategori').value = 'Promo';
    document.getElementById('tplSubjek').value = '';
    document.getElementById('tplIsiPesan').value = '';
    getModal('modalTemplateForm')?.show();
  });

  window.openEditTemplate = function(id) {
    const tpl = state.templates.find(t => String(t.id) === String(id));
    if (!tpl) return;
    document.getElementById('templateModalTitle').innerHTML = '<i class="ri-edit-line me-1" style="color: var(--ibk-brand);"></i> Edit Template Email';
    document.getElementById('tplId').value = tpl.id;
    document.getElementById('tplNama').value = tpl.nama_template;
    document.getElementById('tplKategori').value = tpl.kategori || 'Umum';
    document.getElementById('tplSubjek').value = tpl.subjek;
    document.getElementById('tplIsiPesan').value = tpl.isi_pesan;
    getModal('modalTemplateForm')?.show();
  };

  document.getElementById('formTemplate').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('tplId').value;
    const payload = {
      nama_template: document.getElementById('tplNama').value.trim(),
      kategori: document.getElementById('tplKategori').value,
      subjek: document.getElementById('tplSubjek').value.trim(),
      isi_pesan: document.getElementById('tplIsiPesan').value.trim(),
    };

    const btn = document.getElementById('btnSaveTemplate');
    btn.disabled = true;

    try {
      const url = id ? `${ROUTES.templatesBase}/${id}` : ROUTES.templatesStore;
      const method = id ? 'PUT' : 'POST';
      const res = await fetch(url, {
        method,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
        },
        body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (!res.ok || !json.success) {
        throw new Error(json.message || 'Gagal menyimpan template.');
      }

      if (id) {
        const idx = state.templates.findIndex(t => String(t.id) === String(id));
        if (idx !== -1) state.templates[idx] = json.data;
      } else {
        state.templates.push(json.data);
      }

      syncTemplateSelect();
      renderTemplatesGrid();
      getModal('modalTemplateForm')?.hide();
      Swal.fire({ icon: 'success', title: 'Berhasil', text: json.message, timer: 1800, showConfirmButton: false });
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    } finally {
      btn.disabled = false;
    }
  });

  window.deleteTemplate = async function(id) {
    const confirm = await Swal.fire({
      title: 'Hapus Template?',
      text: 'Template yang dihapus tidak dapat dikembalikan.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#DC2626',
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
    });
    if (!confirm.isConfirmed) return;

    try {
      const res = await fetch(`${ROUTES.templatesBase}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus template.');

      state.templates = state.templates.filter(t => String(t.id) !== String(id));
      syncTemplateSelect();
      renderTemplatesGrid();
      Swal.fire({ icon: 'success', title: 'Terhapus', text: json.message, timer: 1600, showConfirmButton: false });
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    }
  };

  // =========================================================================
  // RECIPIENTS MANAGEMENT (MANUAL + SYSTEM CUSTOMERS)
  // =========================================================================
  function renderSelectedChips() {
    const box = document.getElementById('selectedRecipientsChips');
    const count = state.selectedRecipients.size;
    document.getElementById('badgeSelectedTotal').textContent = `${count} dipilih`;
    document.getElementById('composeRecipientSummary').textContent = `${count} email`;

    if (count === 0) {
      box.innerHTML = '<span style="font-size: 12px; color: var(--ibk-text-dim); align-self: center;">Belum ada penerima dipilih. Tambahkan email manual atau centang customer di bawah.</span>';
      return;
    }

    const items = [];
    state.selectedRecipients.forEach((rec, emailKey) => {
      const cls = rec.source === 'customer' ? 'is-customer' : 'is-manual';
      const label = rec.nama ? `${rec.nama} (${rec.email})` : rec.email;
      items.push(`
        <span class="eb-chip ${cls}" title="${esc(label)}">
          <i class="${rec.source === 'customer' ? 'ri-user-line' : 'ri-mail-line'}"></i>
          <span class="text-truncate" style="max-width: 220px;">${esc(label)}</span>
          <button type="button" class="eb-chip-remove" onclick="removeSelectedRecipient('${esc(emailKey)}')" aria-label="Hapus">&times;</button>
        </span>
      `);
    });
    box.innerHTML = items.join('');
  }

  window.removeSelectedRecipient = function(emailKey) {
    state.selectedRecipients.delete(emailKey);
    renderSelectedChips();
    renderCustomerList();
  };

  document.getElementById('btnClearRecipients').addEventListener('click', () => {
    state.selectedRecipients.clear();
    renderSelectedChips();
    renderCustomerList();
  });

  // Add manual emails
  document.getElementById('btnAddManualEmails').addEventListener('click', () => {
    const textarea = document.getElementById('inputManualEmails');
    const raw = textarea.value.trim();
    if (!raw) return;

    const tokens = raw.split(/[\s,;]+/).map(s => s.trim().toLowerCase()).filter(Boolean);
    let added = 0;
    const invalid = [];

    tokens.forEach(email => {
      if (!isValidEmail(email)) {
        invalid.push(email);
        return;
      }
      if (!state.selectedRecipients.has(email)) {
        state.selectedRecipients.set(email, {
          email,
          nama: '',
          perusahaan: '',
          source: 'manual',
        });
        added++;
      }
    });

    renderSelectedChips();
    if (invalid.length > 0) {
      textarea.value = invalid.join(', ');
      Swal.fire({
        icon: 'warning',
        title: 'Sebagian Email Tidak Valid',
        text: `${added} email ditambahkan. Format tidak valid: ${invalid.join(', ')}`,
      });
    } else {
      textarea.value = '';
      if (added > 0) {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: `${added} penerima manual ditambahkan`,
          showConfirmButton: false,
          timer: 1600,
        });
      }
    }
  });

  // Filter & render system customers
  function getFilteredCustomers() {
    const q = document.getElementById('searchCustomerInput').value.trim().toLowerCase();
    const invId = document.getElementById('filterCustomerInvoice').value;
    const onlyEmail = document.getElementById('toggleOnlyWithEmail').checked;

    return state.customers.filter(c => {
      if (invId && String(c.invoice_id) !== String(invId)) return false;
      if (onlyEmail && !c.email) return false;
      if (q) {
        const hay = `${c.customer} ${c.perusahaan || ''} ${c.no_telepon || ''} ${c.email || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });
  }

  function renderCustomerList() {
    const container = document.getElementById('systemCustomerList');
    const list = getFilteredCustomers();

    if (!list.length) {
      container.innerHTML = '<div class="text-center py-4 px-3" style="font-size: 12.5px; color: var(--ibk-text-muted);">Tidak ada customer yang cocok dengan filter.</div>';
      return;
    }

    container.innerHTML = list.slice(0, 150).map((c, idx) => {
      const hasEmail = !!c.email;
      const emailKey = hasEmail ? c.email.toLowerCase() : '';
      const isChecked = hasEmail && state.selectedRecipients.has(emailKey);
      const custKeyEsc = esc(c.customer_key);

      return `
        <div class="eb-customer-row">
          <div class="eb-customer-left">
            <input type="checkbox"
              class="eb-customer-checkbox"
              ${hasEmail ? '' : 'disabled'}
              ${isChecked ? 'checked' : ''}
              onchange="toggleSystemCustomer('${custKeyEsc}', this.checked)">
            <div style="min-width: 0;">
              <div class="eb-customer-name">${esc(c.customer)}</div>
              <div class="eb-customer-meta">
                ${c.perusahaan && c.perusahaan !== '-' ? esc(c.perusahaan) + ' &bull; ' : ''}${esc(c.no_telepon || '-')}
                ${c.kategori_invoice && c.kategori_invoice !== '-' ? ' &bull; ' + esc(c.kategori_invoice) : ''}
              </div>
              ${hasEmail
                ? `<div class="eb-customer-email-pill"><i class="ri-mail-check-line"></i> ${esc(c.email)}</div>`
                : `<div class="eb-customer-no-email"><i class="ri-mail-forbid-line"></i> Belum ada email</div>`
              }
            </div>
          </div>
          <button type="button" class="eb-btn-secondary eb-btn-sm" onclick="openCustomerEmailModal('${custKeyEsc}')" title="${hasEmail ? 'Ubah Email' : 'Tambah Email'}">
            <i class="${hasEmail ? 'ri-edit-line' : 'ri-mail-add-line'}"></i>
            ${hasEmail ? '' : 'Email'}
          </button>
        </div>
      `;
    }).join('') + (list.length > 150
      ? `<div class="text-center py-2" style="font-size: 11.5px; color: var(--ibk-text-dim);">Menampilkan 150 dari ${list.length} customer. Gunakan kolom pencarian untuk mempersempit hasil.</div>`
      : '');
  }

  window.toggleSystemCustomer = function(customerKey, checked) {
    const c = state.customers.find(x => x.customer_key === customerKey);
    if (!c || !c.email) return;
    const key = c.email.toLowerCase();
    if (checked) {
      state.selectedRecipients.set(key, {
        email: key,
        nama: c.customer,
        perusahaan: c.perusahaan && c.perusahaan !== '-' ? c.perusahaan : '',
        source: 'customer',
      });
    } else {
      state.selectedRecipients.delete(key);
    }
    renderSelectedChips();
  };

  document.getElementById('btnSelectAllCustomers').addEventListener('click', () => {
    const filtered = getFilteredCustomers().filter(c => !!c.email);
    if (!filtered.length) {
      Swal.fire({
        icon: 'info',
        title: 'Belum Ada Email Customer',
        text: 'Customer pada filter ini belum memiliki alamat email. Klik tombol "+ Email" di sebelah nama customer untuk menyimpannya terlebih dahulu.',
      });
      return;
    }

    const allAlreadySelected = filtered.every(c => state.selectedRecipients.has(c.email.toLowerCase()));
    filtered.forEach(c => {
      const key = c.email.toLowerCase();
      if (allAlreadySelected) {
        state.selectedRecipients.delete(key);
      } else {
        state.selectedRecipients.set(key, {
          email: key,
          nama: c.customer,
          perusahaan: c.perusahaan && c.perusahaan !== '-' ? c.perusahaan : '',
          source: 'customer',
        });
      }
    });
    renderSelectedChips();
    renderCustomerList();
  });

  document.getElementById('searchCustomerInput').addEventListener('input', renderCustomerList);
  document.getElementById('filterCustomerInvoice').addEventListener('change', renderCustomerList);
  document.getElementById('toggleOnlyWithEmail').addEventListener('change', renderCustomerList);

  // Modal: Save Customer Email
  window.openCustomerEmailModal = function(customerKey) {
    const c = state.customers.find(x => x.customer_key === customerKey);
    if (!c) return;
    document.getElementById('ceCustomerName').value = c.customer;
    document.getElementById('cePerusahaan').value = c.perusahaan && c.perusahaan !== '-' ? c.perusahaan : '';
    document.getElementById('ceNoTelepon').value = c.no_telepon && c.no_telepon !== '-' ? c.no_telepon : '';
    document.getElementById('ceDisplayName').textContent = c.customer;
    document.getElementById('ceDisplayMeta').textContent = `${c.perusahaan || '-'} • ${c.no_telepon || '-'}`;
    document.getElementById('ceEmailInput').value = c.email || '';
    getModal('modalCustomerEmail')?.show();
    setTimeout(() => document.getElementById('ceEmailInput').focus(), 200);
  };

  document.getElementById('formCustomerEmail').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('btnSaveCustomerEmail');
    btn.disabled = true;

    const payload = {
      customer_name: document.getElementById('ceCustomerName').value,
      perusahaan: document.getElementById('cePerusahaan').value,
      no_telepon: document.getElementById('ceNoTelepon').value,
      email: document.getElementById('ceEmailInput').value.trim(),
    };

    try {
      const res = await fetch(ROUTES.saveCustomerEmail, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
        },
        body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (!res.ok || !json.success) {
        throw new Error(json.message || 'Gagal menyimpan email customer.');
      }

      const saved = json.data;
      const target = state.customers.find(x => x.customer_key === saved.customer_key);
      if (target) {
        if (target.email && target.email.toLowerCase() !== saved.email.toLowerCase()) {
          state.selectedRecipients.delete(target.email.toLowerCase());
        }
        target.email = saved.email;
      }

      // Auto-select customer
      state.selectedRecipients.set(saved.email.toLowerCase(), {
        email: saved.email.toLowerCase(),
        nama: saved.customer,
        perusahaan: saved.perusahaan && saved.perusahaan !== '-' ? saved.perusahaan : '',
        source: 'customer',
      });

      const withEmailCount = state.customers.filter(c => !!c.email).length;
      document.getElementById('kpiCustomersWithEmail').textContent = withEmailCount.toLocaleString('id-ID');

      renderSelectedChips();
      renderCustomerList();
      getModal('modalCustomerEmail')?.hide();

      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Email customer disimpan & dipilih',
        showConfirmButton: false,
        timer: 1800,
      });
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    } finally {
      btn.disabled = false;
    }
  });

  // =========================================================================
  // PREVIEW EMAIL
  // =========================================================================
  window.setPreviewViewport = function(mode) {
    const iframe = document.getElementById('previewEmailIframe');
    iframe.classList.toggle('is-mobile', mode === 'mobile');
  };

  document.getElementById('btnPreviewEmail').addEventListener('click', async () => {
    const subjek = inputSubjek.value.trim();
    const isiPesan = emailEditor.innerHTML.trim();

    if (!subjek && !isiPesan) {
      Swal.fire({ icon: 'info', title: 'Form Masih Kosong', text: 'Isi subjek atau pesan email terlebih dahulu untuk melihat preview.' });
      return;
    }

    // Use first selected recipient as preview sample if available
    const firstRec = state.selectedRecipients.values().next().value;

    try {
      const res = await fetch(ROUTES.preview, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
        },
        body: JSON.stringify({
          subjek,
          isi_pesan: isiPesan,
          sample_name: firstRec?.nama || 'Budi Santoso',
          sample_perusahaan: firstRec?.perusahaan || 'PT Contoh Mitra Ibekami',
        }),
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat preview email.');

      document.getElementById('previewRenderedSubject').textContent = json.subject;
      document.getElementById('previewEmailIframe').srcdoc = json.html;

      const attBar = document.getElementById('previewAttachmentsBar');
      const attList = document.getElementById('previewAttachmentsList');
      if (state.selectedFiles.length > 0) {
        attBar.classList.remove('d-none');
        attList.innerHTML = state.selectedFiles.map(f => `<span class="eb-badge brand me-1">${esc(f.name)} (${formatFileSize(f.size)})</span>`).join('');
      } else {
        attBar.classList.add('d-none');
        attList.innerHTML = '';
      }

      setPreviewViewport('desktop');
      getModal('modalPreviewEmail')?.show();
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal Preview', text: err.message });
    }
  });

  // =========================================================================
  // SEND BROADCAST
  // =========================================================================
  document.getElementById('btnSendBroadcast').addEventListener('click', async () => {
    const subjek = inputSubjek.value.trim();
    const isiPesan = emailEditor.innerHTML.trim();
    const recipients = Array.from(state.selectedRecipients.values());

    if (!subjek) {
      Swal.fire({ icon: 'warning', title: 'Subjek Kosong', text: 'Silakan isi subjek email terlebih dahulu.' });
      inputSubjek.focus();
      return;
    }
    if (!emailEditor.textContent.trim()) {
      Swal.fire({ icon: 'warning', title: 'Isi Pesan Kosong', text: 'Silakan tulis isi pesan email terlebih dahulu.' });
      emailEditor.focus();
      return;
    }
    if (recipients.length === 0) {
      Swal.fire({ icon: 'warning', title: 'Belum Ada Penerima', text: 'Tambahkan minimal 1 penerima email (manual atau dari data customer sistem).' });
      return;
    }

    const attachNote = state.selectedFiles.length > 0
      ? `<br><span style="font-size: 13px;">Disertai <strong>${state.selectedFiles.length} file lampiran</strong>.</span>`
      : '';

    const confirm = await Swal.fire({
      title: 'Kirim Email Broadcast?',
      html: `Email dengan subjek <strong>${esc(subjek)}</strong> akan dikirim ke <strong>${recipients.length} penerima</strong>.${attachNote}`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#EA580C',
      confirmButtonText: 'Ya, Kirim Sekarang',
      cancelButtonText: 'Batal',
    });

    if (!confirm.isConfirmed) return;

    const btn = document.getElementById('btnSendBroadcast');
    btn.disabled = true;

    Swal.fire({
      title: 'Mengirim Email Broadcast...',
      html: `Mohon tunggu, sedang memproses pengiriman ke <strong>${recipients.length}</strong> penerima.`,
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => Swal.showLoading(),
    });

    try {
      const templateId = document.getElementById('selectTemplate').value || '';
      const formData = new FormData();
      formData.append('subjek', subjek);
      formData.append('isi_pesan', isiPesan);
      if (templateId) formData.append('template_id', templateId);
      formData.append('recipients', JSON.stringify(recipients));
      state.selectedFiles.forEach(file => {
        formData.append('attachments[]', file);
      });

      const res = await fetch(ROUTES.send, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
        },
        body: formData,
      });
      const json = await res.json();
      if (!res.ok || !json.success) {
        throw new Error(json.message || 'Gagal mengirim email broadcast.');
      }

      // Prepend to history & update KPIs
      if (json.broadcast) {
        state.broadcasts.unshift(json.broadcast);
        renderHistoryTable();
        updateHistoryKpis();
      }

      const icon = json.status === 'berhasil' ? (json.is_simulation ? 'info' : 'success') : (json.status === 'sebagian_gagal' ? 'warning' : 'error');
      const title = json.status === 'berhasil'
        ? (json.is_simulation ? 'Tersimpan di Mode Simulasi (LOG)' : 'Broadcast Diterima Server SMTP!')
        : (json.status === 'sebagian_gagal' ? 'Sebagian Email Tidak Terkirim' : 'Email Gagal Terkirim!');

      let detailHtml = `<p style="margin: 0 0 10px 0;">${esc(json.message)}</p>`;
      if (Array.isArray(json.failed_items) && json.failed_items.length > 0) {
        const listRows = json.failed_items.slice(0, 6).map(item => `
          <div style="text-align: left; padding: 8px 10px; margin-bottom: 6px; border-radius: 8px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.28); font-size: 12.5px;">
            <div style="font-weight: 700; color: #DC2626;">${esc(item.email)}</div>
            <div style="margin-top: 2px; opacity: 0.9;">${esc(item.error)}</div>
          </div>
        `).join('');
        const extraNote = json.failed_items.length > 6
          ? `<div style="font-size: 12px; opacity: 0.75; margin-top: 4px;">...dan ${json.failed_items.length - 6} email gagal lainnya. Klik Lihat Detail Riwayat untuk daftar lengkap.</div>`
          : '';
        detailHtml += `<div style="max-height: 220px; overflow-y: auto; margin-top: 10px;">${listRows}${extraNote}</div>`;
      } else if (json.status === 'berhasil' && !json.is_simulation) {
        detailHtml += `<div style="font-size: 12px; opacity: 0.8; margin-top: 6px;">Catatan: Jika alamat tujuan tidak aktif atau ditolak oleh provider penerima, notifikasi bounce otomatis dikirim ke inbox <strong>{{ $mailConfig['from_address'] ?: 'pengirim' }}</strong>.</div>`;
      }

      const result = await Swal.fire({
        icon,
        title,
        html: detailHtml,
        showCancelButton: true,
        confirmButtonColor: '#EA580C',
        confirmButtonText: 'Lihat Detail Riwayat',
        cancelButtonText: 'Tutup',
      });

      if (result.isConfirmed && json.broadcast?.id) {
        switchEbTab('inbox', 'sent');
        openHistoryDetail(json.broadcast.id);
      }
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal Mengirim', text: err.message });
    } finally {
      btn.disabled = false;
    }
  });

  // =========================================================================
  // HISTORY TABLE & DETAIL MODAL
  // =========================================================================
  function updateHistoryKpis() {
    const total = state.broadcasts.length;
    const berhasil = state.broadcasts.reduce((sum, b) => sum + Number(b.total_berhasil || 0), 0);
    const gagal = state.broadcasts.reduce((sum, b) => sum + Number(b.total_gagal || 0), 0);
    document.getElementById('kpiTotalBroadcast').textContent = total.toLocaleString('id-ID');
    document.getElementById('kpiTotalBerhasil').textContent = berhasil.toLocaleString('id-ID');
    document.getElementById('kpiTotalGagal').textContent = gagal.toLocaleString('id-ID');
    document.getElementById('badgeHistoryCount').textContent = total;
  }

  function formatDateTimeId(isoStr) {
    if (!isoStr) return '-';
    const d = new Date(isoStr);
    if (isNaN(d.getTime())) return isoStr;
    return d.toLocaleString('id-ID', {
      day: '2-digit', month: 'short', year: 'numeric',
      hour: '2-digit', minute: '2-digit',
    });
  }

  function renderStatusBadge(status) {
    if (status === 'berhasil') return '<span class="eb-badge success"><i class="ri-checkbox-circle-line"></i> Berhasil</span>';
    if (status === 'sebagian_gagal') return '<span class="eb-badge warn"><i class="ri-error-warning-line"></i> Sebagian Gagal</span>';
    if (status === 'gagal') return '<span class="eb-badge danger"><i class="ri-close-circle-line"></i> Gagal</span>';
    return '<span class="eb-badge info"><i class="ri-loader-4-line"></i> Diproses</span>';
  }

  function renderHistoryTable() {
    const tbody = document.getElementById('historyTableBody');
    const q = document.getElementById('searchHistoryInput').value.trim().toLowerCase();
    const statusFilter = document.getElementById('filterHistoryStatus').value;

    const filtered = state.broadcasts.filter(b => {
      if (statusFilter && b.status !== statusFilter) return false;
      if (q) {
        const hay = `${b.subjek || ''} ${b.sender_name || ''} ${b.template_name || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    if (!filtered.length) {
      tbody.innerHTML = '<tr><td colspan="6" class="text-center py-5" style="color: var(--ibk-text-muted);">Belum ada riwayat pengiriman email broadcast.</td></tr>';
      return;
    }

    tbody.innerHTML = filtered.map(b => `
      <tr>
        <td style="white-space: nowrap; font-variant-numeric: tabular-nums;">
          ${esc(formatDateTimeId(b.sent_at || b.created_at))}
        </td>
        <td>
          <div style="font-weight: 600; color: var(--ibk-text);">${esc(b.subjek)}</div>
          <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
            ${b.template_name ? `<span style="font-size: 11.5px; color: var(--ibk-text-muted);">Template: ${esc(b.template_name)}</span>` : ''}
            ${Array.isArray(b.attachments) && b.attachments.length > 0 ? `<span class="eb-badge brand" style="font-size: 11px; padding: 1px 7px;"><i class="ri-attachment-2"></i> ${b.attachments.length} file</span>` : ''}
          </div>
        </td>
        <td>${esc(b.sender_name || '-')}</td>
        <td class="text-center" style="white-space: nowrap;">
          <span class="eb-badge info">${b.total_penerima} Total</span>
          <span class="eb-badge success">${b.total_berhasil} Ok</span>
          ${Number(b.total_gagal) > 0 ? `<span class="eb-badge danger">${b.total_gagal} Gagal</span>` : ''}
        </td>
        <td class="text-center">${renderStatusBadge(b.status)}</td>
        <td class="text-center" style="white-space: nowrap;">
          <div class="d-inline-flex align-items-center justify-content-center gap-1">
            <button type="button" class="eb-btn-secondary eb-btn-sm" onclick="openHistoryDetail(${b.id})">
              <i class="ri-eye-line"></i> Detail
            </button>
            ${Number(b.total_gagal) > 0 ? `
              <button type="button" class="eb-btn-secondary eb-btn-sm eb-btn-success-soft" onclick="retryFailedBroadcast(${b.id})" title="Kirim ulang yang gagal">
                <i class="ri-refresh-line"></i>
              </button>
            ` : ''}
            <button type="button" class="eb-btn-secondary eb-btn-sm eb-btn-danger-soft" onclick="deleteHistory(${b.id})" title="Hapus riwayat">
              <i class="ri-delete-bin-line"></i>
            </button>
          </div>
        </td>
      </tr>
    `).join('');
  }

  document.getElementById('searchHistoryInput').addEventListener('input', renderHistoryTable);
  document.getElementById('filterHistoryStatus').addEventListener('change', renderHistoryTable);

  window.openHistoryDetail = async function(id) {
    state.activeHistoryId = id;
    try {
      const res = await fetch(`${ROUTES.historyShowBase}/${id}`, {
        headers: { 'Accept': 'application/json' },
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal memuat detail riwayat.');

      const d = json.data;
      document.getElementById('historyDetailMeta').textContent = `${d.subjek} • Pengirim: ${d.sender_name} • ${d.sent_at_formatted}`;
      document.getElementById('hdTotalPenerima').textContent = d.total_penerima;
      document.getElementById('hdTotalBerhasil').textContent = d.total_berhasil;
      document.getElementById('hdTotalGagal').textContent = d.total_gagal;

      const retryBtn = document.getElementById('btnRetryFailedFromModal');
      retryBtn.classList.toggle('d-none', Number(d.total_gagal) === 0);

      const hdAttBox = document.getElementById('hdAttachmentsBox');
      const hdAttList = document.getElementById('hdAttachmentsList');
      if (Array.isArray(d.attachments) && d.attachments.length > 0) {
        hdAttBox.classList.remove('d-none');
        hdAttList.innerHTML = d.attachments.map(f => `
          <span class="eb-attach-chip">
            <i class="ri-file-text-line"></i>
            <span>${esc(f.name)}</span>
            <span class="eb-attach-size">(${formatFileSize(f.size)})</span>
          </span>
        `).join('');
      } else {
        hdAttBox.classList.add('d-none');
        hdAttList.innerHTML = '';
      }

      const tbody = document.getElementById('hdRecipientsBody');
      tbody.innerHTML = d.recipients.map(r => `
        <tr>
          <td style="font-weight: 600;">${esc(r.email)}</td>
          <td>
            <div>${esc(r.nama_penerima)}</div>
            ${r.perusahaan && r.perusahaan !== '-' ? `<div style="font-size: 11.5px; color: var(--ibk-text-muted);">${esc(r.perusahaan)}</div>` : ''}
          </td>
          <td>
            <span class="eb-badge ${r.source === 'customer' ? 'brand' : 'info'}">
              ${r.source === 'customer' ? 'Customer' : 'Manual'}
            </span>
          </td>
          <td>
            ${r.status === 'berhasil'
              ? '<span class="eb-badge success"><i class="ri-check-line"></i> Berhasil</span>'
              : '<span class="eb-badge danger"><i class="ri-close-line"></i> Gagal</span>'
            }
          </td>
          <td style="white-space: nowrap; font-size: 12px;">${esc(r.sent_at_formatted)}</td>
          <td style="font-size: 12px; color: ${r.error_message ? 'var(--ibk-danger-text)' : 'var(--ibk-text-dim)'}; max-width: 280px; word-break: break-word;">
            ${r.error_message ? esc(r.error_message) : 'Terkirim'}
          </td>
        </tr>
      `).join('');

      getModal('modalHistoryDetail')?.show();
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    }
  };

  window.retryFailedBroadcast = async function(id) {
    const confirm = await Swal.fire({
      title: 'Kirim Ulang Penerima Gagal?',
      text: 'Sistem akan mencoba mengirim ulang email hanya ke penerima yang sebelumnya berstatus gagal.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#EA580C',
      confirmButtonText: 'Ya, Kirim Ulang',
      cancelButtonText: 'Batal',
    });
    if (!confirm.isConfirmed) return;

    Swal.fire({
      title: 'Mengirim Ulang...',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    try {
      const res = await fetch(`${ROUTES.historyShowBase}/${id}/retry`, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal mengirim ulang.');

      const idx = state.broadcasts.findIndex(b => String(b.id) === String(id));
      if (idx !== -1 && json.broadcast) {
        state.broadcasts[idx] = json.broadcast;
      }
      renderHistoryTable();
      updateHistoryKpis();

      Swal.fire({ icon: 'success', title: 'Selesai', text: json.message });
      if (state.activeHistoryId === id && document.getElementById('modalHistoryDetail').classList.contains('show')) {
        openHistoryDetail(id);
      }
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    }
  };

  document.getElementById('btnRetryFailedFromModal').addEventListener('click', () => {
    if (state.activeHistoryId) {
      retryFailedBroadcast(state.activeHistoryId);
    }
  });

  window.deleteHistory = async function(id) {
    const confirm = await Swal.fire({
      title: 'Hapus Riwayat Broadcast?',
      text: 'Data riwayat dan log penerima pada broadcast ini akan dihapus permanen.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#DC2626',
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
    });
    if (!confirm.isConfirmed) return;

    try {
      const res = await fetch(`${ROUTES.historyShowBase}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus riwayat.');

      state.broadcasts = state.broadcasts.filter(b => String(b.id) !== String(id));
      renderHistoryTable();
      updateHistoryKpis();
      Swal.fire({ icon: 'success', title: 'Terhapus', text: json.message, timer: 1600, showConfirmButton: false });
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    }
  };

  // =========================================================================
  // TEST KONEKSI SMTP
  // =========================================================================
  const btnTestSmtp = document.getElementById('btnTestSmtp');
  if (btnTestSmtp) {
    btnTestSmtp.addEventListener('click', async () => {
      btnTestSmtp.disabled = true;
      const origHtml = btnTestSmtp.innerHTML;
      btnTestSmtp.innerHTML = '<i class="ri-loader-4-line"></i> Menguji...';
      try {
        const res = await fetch(ROUTES.testSmtp, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        });
        const json = await res.json();
        Swal.fire({
          icon: json.success ? 'success' : 'error',
          title: json.success ? 'Koneksi SMTP Normal' : 'Koneksi SMTP Bermasalah',
          text: json.message,
          confirmButtonColor: '#EA580C',
        });
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Gagal Menguji SMTP', text: err.message });
      } finally {
        btnTestSmtp.disabled = false;
        btnTestSmtp.innerHTML = origHtml;
      }
    });
  }

  // =========================================================================
  // INBOX KOTAK MASUK (BALASAN CUSTOMER VIA IMAP)
  // =========================================================================
  function updateInboxBadges(unreadCount) {
    document.getElementById('badgeInboxIncomingCount').textContent = state.inboxMessages.length;
    const unread = typeof unreadCount === 'number'
      ? unreadCount
      : state.inboxMessages.filter(m => !m.is_read).length;
    const pill = document.getElementById('badgeInboxUnreadPill');
    document.getElementById('inboxUnreadNum').textContent = unread;
    pill.classList.toggle('d-none', unread === 0);
  }

  function renderInboxIncomingTable() {
    const tbody = document.getElementById('inboxIncomingBody');
    const q = document.getElementById('searchInboxInput').value.trim().toLowerCase();

    const filtered = state.inboxMessages.filter(m => {
      if (!q) return true;
      const hay = `${m.from_name || ''} ${m.from_email || ''} ${m.subjek || ''} ${m.snippet || ''}`.toLowerCase();
      return hay.includes(q);
    });

    if (!filtered.length) {
      tbody.innerHTML = '<tr><td colspan="5" class="text-center py-5" style="color: var(--ibk-text-muted);">Belum ada balasan / email masuk di Inbox. Klik <strong>Sinkronkan Inbox</strong> untuk menarik email terbaru dari server.</td></tr>';
      return;
    }

    tbody.innerHTML = filtered.map(m => {
      const unreadWeight = m.is_read ? '500' : '700';
      const senderLabel = m.from_name ? `${m.from_name}` : m.from_email;
      return `
        <tr style="${m.is_read ? '' : 'background: var(--ibk-brand-soft);'}">
          <td style="white-space: nowrap; font-variant-numeric: tabular-nums; font-size: 12.5px;">
            ${esc(formatDateTimeId(m.received_at || m.created_at))}
          </td>
          <td>
            <div style="font-weight: ${unreadWeight}; color: var(--ibk-text);">${esc(senderLabel)}</div>
            <div style="font-size: 11.5px; color: var(--ibk-text-muted);">${esc(m.from_email)}</div>
          </td>
          <td style="cursor: pointer;" onclick="openInboxMessage(${m.id})">
            <div style="font-weight: ${unreadWeight}; color: var(--ibk-text);">${esc(m.subjek)}</div>
            <div style="font-size: 12px; color: var(--ibk-text-muted); max-width: 420px;" class="text-truncate">${esc(m.snippet || '')}</div>
          </td>
          <td class="text-center">
            ${m.is_bounce
              ? '<span class="eb-badge danger"><i class="ri-error-warning-line"></i> Bounce</span>'
              : (m.is_read
                ? '<span class="eb-badge info">Dibaca</span>'
                : '<span class="eb-badge brand">Baru</span>')
            }
          </td>
          <td class="text-center" style="white-space: nowrap;">
            <div class="d-inline-flex align-items-center justify-content-center gap-1">
              <button type="button" class="eb-btn-secondary eb-btn-sm" onclick="openInboxMessage(${m.id})">
                <i class="ri-mail-open-line"></i> Baca
              </button>
              <button type="button" class="eb-btn-secondary eb-btn-sm" onclick="replyToInboxEmail('${esc(m.from_email)}', '${esc(m.from_name || '')}', '${esc(m.subjek)}')" title="Balas email ini">
                <i class="ri-reply-line"></i>
              </button>
              <button type="button" class="eb-btn-secondary eb-btn-sm eb-btn-danger-soft" onclick="deleteInboxMessage(${m.id})" title="Hapus dari Inbox POS">
                <i class="ri-delete-bin-line"></i>
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  document.getElementById('searchInboxInput').addEventListener('input', renderInboxIncomingTable);

  window.openInboxMessage = async function(id) {
    try {
      const res = await fetch(`${ROUTES.inboxBase}/${id}`, {
        headers: { 'Accept': 'application/json' },
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal membuka pesan.');

      const d = json.data;
      state.activeInboxMessage = d;
      const localItem = state.inboxMessages.find(x => String(x.id) === String(id));
      if (localItem) localItem.is_read = true;
      updateInboxBadges(json.unread_count);
      renderInboxIncomingTable();

      document.getElementById('imSubject').textContent = d.subjek;
      document.getElementById('imMeta').textContent = `Dari: ${d.from_name} <${d.from_email}> • ${d.received_at_formatted}`;
      document.getElementById('imBounceNotice').classList.toggle('d-none', !d.is_bounce);

      const bodyContainer = document.getElementById('imBodyContainer');
      if (d.body_html) {
        bodyContainer.style.whiteSpace = 'normal';
        bodyContainer.innerHTML = d.body_html;
      } else {
        bodyContainer.style.whiteSpace = 'pre-wrap';
        bodyContainer.textContent = d.body_text || '(Tidak ada isi pesan)';
      }

      getModal('modalInboxMessage')?.show();
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    }
  };

  window.replyToInboxEmail = function(email, name, subject) {
    getModal('modalInboxMessage')?.hide();
    const cleanEmail = (email || '').trim().toLowerCase();
    if (cleanEmail && isValidEmail(cleanEmail)) {
      state.selectedRecipients.clear();
      state.selectedRecipients.set(cleanEmail, {
        email: cleanEmail,
        nama: name || '',
        perusahaan: '',
        source: 'manual',
      });
      renderSelectedChips();
      renderCustomerList();
    }
    const cleanSubj = (subject || '').trim();
    inputSubjek.value = /^re:/i.test(cleanSubj) ? cleanSubj : `Re: ${cleanSubj}`;
    emailEditor.innerHTML = `<p>Halo ${esc(name || 'Bapak/Ibu')},</p><p><br></p>`;
    switchEbTab('compose');
    setTimeout(() => emailEditor.focus(), 120);
  };

  document.getElementById('btnReplyFromInboxModal').addEventListener('click', () => {
    if (state.activeInboxMessage) {
      replyToInboxEmail(
        state.activeInboxMessage.from_email,
        state.activeInboxMessage.from_name,
        state.activeInboxMessage.subjek
      );
    }
  });

  window.deleteInboxMessage = async function(id) {
    const confirm = await Swal.fire({
      title: 'Hapus Pesan dari Inbox POS?',
      text: 'Pesan hanya dihapus dari daftar Inbox di POS (tidak menghapus email asli di server Hostinger).',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#DC2626',
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
    });
    if (!confirm.isConfirmed) return;

    try {
      const res = await fetch(`${ROUTES.inboxBase}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      });
      const json = await res.json();
      if (!res.ok || !json.success) throw new Error(json.message || 'Gagal menghapus pesan.');

      state.inboxMessages = state.inboxMessages.filter(m => String(m.id) !== String(id));
      updateInboxBadges(json.unread_count);
      renderInboxIncomingTable();
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
    }
  };

  async function syncInboxFromServer(silent) {
    const btn = document.getElementById('btnSyncInbox');
    if (btn) btn.disabled = true;
    try {
      const res = await fetch(ROUTES.inboxSync, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
      });
      const json = await res.json();
      if (Array.isArray(json.messages)) {
        state.inboxMessages = json.messages;
        updateInboxBadges(json.unread_count);
        renderInboxIncomingTable();
      }
      if (!silent) {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: json.success ? 'success' : 'warning',
          title: json.message || 'Sinkronisasi selesai',
          showConfirmButton: false,
          timer: 2600,
        });
      }
    } catch (err) {
      if (!silent) {
        Swal.fire({ icon: 'error', title: 'Gagal Sinkronisasi', text: err.message });
      }
    } finally {
      if (btn) btn.disabled = false;
    }
  }

  document.getElementById('btnSyncInbox').addEventListener('click', () => syncInboxFromServer(false));

  // =========================================================================
  // INITIAL RENDER
  // =========================================================================
  renderCustomerList();
  renderSelectedChips();
  renderTemplatesGrid();
  renderInboxIncomingTable();
  renderHistoryTable();
  updateInboxBadges();

  // Sinkronisasi ringan otomatis di background saat membuka Inbox (jika SMTP live)
  @if (!$isLocalMailer)
  if (@json($activeTab) === 'inbox') {
    setTimeout(() => syncInboxFromServer(true), 600);
  }
  @endif
});
</script>
@endsection
