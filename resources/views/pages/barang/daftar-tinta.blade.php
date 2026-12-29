@section('head')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
  <link rel="stylesheet" href="{{ asset('libs/flatpickr/flatpickr.min.css') }}">

  <style>
    /* ==========================================================================
       IBEKAMI DAFTAR TINTA — WARM STONE DUAL-THEME SYSTEM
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
      --ibk-brand-soft: rgba(234, 88, 12, 0.12);
      --ibk-brand-border: rgba(234, 88, 12, 0.28);
      --ibk-brand-text: #FDBA74;
      --ibk-brand-btn-bg: #EA580C;
      --ibk-brand-btn-text: #FFFFFF;

      --ibk-success: #10B981;
      --ibk-success-soft: rgba(16, 185, 129, 0.14);
      --ibk-success-border: rgba(16, 185, 129, 0.28);
      --ibk-success-text: #6EE7B7;

      --ibk-warning: #F59E0B;
      --ibk-warning-soft: rgba(245, 158, 11, 0.14);
      --ibk-warning-border: rgba(245, 158, 11, 0.3);
      --ibk-warning-text: #FCD34D;

      --ibk-danger: #EF4444;
      --ibk-danger-soft: rgba(239, 68, 68, 0.14);
      --ibk-danger-border: rgba(239, 68, 68, 0.3);
      --ibk-danger-text: #FCA5A5;

      --ibk-info-soft: rgba(14, 165, 233, 0.14);
      --ibk-info-border: rgba(14, 165, 233, 0.3);
      --ibk-info-text: #7DD3FC;

      --ibk-input-bg: #1C1917;
      --ibk-input-border: rgba(255, 255, 255, 0.12);
      --ibk-input-text: #F5F5F4;
      --ibk-addon-bg: #262220;
      --ibk-select-arrow: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23A8A29E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");

      --ibk-th-bg: #181412;
      --ibk-th-text: #A8A29E;
      --ibk-td-border: rgba(255, 255, 255, 0.06);

      --ibk-modal-bg: #181412;
      --ibk-modal-header-bg: #14110F;
      --ibk-modal-border: rgba(255, 255, 255, 0.08);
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
      --ibk-brand-btn-bg: #EA580C;
      --ibk-brand-btn-text: #FFFFFF;

      --ibk-success: #059669;
      --ibk-success-soft: #ECFDF5;
      --ibk-success-border: #A7F3D0;
      --ibk-success-text: #047857;

      --ibk-warning: #D97706;
      --ibk-warning-soft: #FFFBEB;
      --ibk-warning-border: #FDE68A;
      --ibk-warning-text: #B45309;

      --ibk-danger: #DC2626;
      --ibk-danger-soft: #FEF2F2;
      --ibk-danger-border: #FECACA;
      --ibk-danger-text: #B91C1C;

      --ibk-info-soft: #F0F9FF;
      --ibk-info-border: #BAE6FD;
      --ibk-info-text: #0369A1;

      --ibk-input-bg: #FFFFFF;
      --ibk-input-border: #D6D0C4;
      --ibk-input-text: #1C1917;
      --ibk-addon-bg: #F3EFE6;
      --ibk-select-arrow: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2357534E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");

      --ibk-th-bg: #F3EFE6;
      --ibk-th-text: #57534E;
      --ibk-td-border: #EAE4DC;

      --ibk-modal-bg: #FFFFFF;
      --ibk-modal-header-bg: #FAF8F5;
      --ibk-modal-border: #E6E1D8;
    }

    .num {
      font-variant-numeric: tabular-nums !important;
    }

    .tinta-page-wrapper {
      position: relative;
      width: 100%;
      padding-bottom: 48px;
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
      color: var(--ibk-text);
    }

    /* Header Section */
    .ibk-page-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 20px;
    }
    .ibk-page-title h1 {
      font-size: 20px;
      font-weight: 700;
      color: var(--ibk-text);
      margin: 0;
      letter-spacing: -0.015em;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .ibk-page-title h1 i {
      color: var(--ibk-brand);
      font-size: 22px;
    }
    .ibk-page-subtitle {
      font-size: 13px;
      color: var(--ibk-text-muted);
      margin-top: 4px;
    }
    .ibk-header-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .ibk-btn-primary {
      background: var(--ibk-brand-btn-bg) !important;
      border: 1px solid var(--ibk-brand-btn-bg) !important;
      color: var(--ibk-brand-btn-text) !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      padding: 0 16px !important;
      height: 38px !important;
      border-radius: 8px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      cursor: pointer !important;
      transition: background-color 150ms ease, box-shadow 150ms ease !important;
      box-shadow: 0 1px 3px rgba(234, 88, 12, 0.25) !important;
      text-decoration: none !important;
      white-space: nowrap;
    }
    .ibk-btn-primary:hover {
      background: var(--ibk-brand-hover) !important;
      border-color: var(--ibk-brand-hover) !important;
      color: #FFFFFF !important;
    }
    .ibk-btn-primary:focus-visible,
    .ref-theme-toggle:focus-visible,
    .btn-action-edit-sm:focus-visible,
    .btn-action-delete-sm:focus-visible,
    .btn-tokabe-modal-cancel:focus-visible,
    .btn-tokabe-modal-delete:focus-visible {
      outline: 2px solid var(--ibk-brand) !important;
      outline-offset: 2px !important;
    }

    /* 3 Compact KPI Summary Cards */
    .ibk-kpi-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 20px;
    }
    @media (max-width: 767.98px) {
      .ibk-kpi-grid {
        grid-template-columns: 1fr;
      }
    }
    .ibk-kpi-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      padding: 16px 20px;
      box-shadow: var(--ibk-card-shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      transition: border-color 150ms ease;
    }
    .ibk-kpi-card:hover {
      border-color: var(--ibk-brand-border);
    }
    .ibk-kpi-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--ibk-text-muted);
      margin-bottom: 4px;
    }
    .ibk-kpi-value-row {
      display: flex;
      align-items: baseline;
      gap: 6px;
      flex-wrap: wrap;
    }
    .ibk-kpi-value {
      font-size: 22px;
      font-weight: 700;
      color: var(--ibk-text);
      font-variant-numeric: tabular-nums;
      line-height: 1.2;
    }
    .ibk-kpi-value--danger {
      color: var(--ibk-danger-text);
    }
    .ibk-kpi-value--success {
      color: var(--ibk-success-text);
    }
    .ibk-kpi-unit {
      font-size: 12.5px;
      font-weight: 500;
      color: var(--ibk-text-dim);
    }
    .ibk-kpi-meta {
      margin-top: 8px;
    }
    .ibk-kpi-icon {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      background: var(--ibk-brand-soft);
      border: 1px solid var(--ibk-brand-border);
      color: var(--ibk-brand);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    .ibk-kpi-icon--info {
      background: var(--ibk-info-soft);
      border-color: var(--ibk-info-border);
      color: var(--ibk-info-text);
    }
    .ibk-kpi-icon--success {
      background: var(--ibk-success-soft);
      border-color: var(--ibk-success-border);
      color: var(--ibk-success-text);
    }
    .ibk-kpi-icon--danger {
      background: var(--ibk-danger-soft);
      border-color: var(--ibk-danger-border);
      color: var(--ibk-danger-text);
    }

    /* Main Card */
    .ibk-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      box-shadow: var(--ibk-card-shadow);
      overflow: hidden;
    }
    .ibk-card-header {
      padding: 16px 20px;
      border-bottom: 1px solid var(--ibk-border);
      background: var(--ibk-surface);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }
    .ibk-card-heading {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .ibk-card-title {
      font-size: 15px;
      font-weight: 600;
      color: var(--ibk-text);
      margin: 0;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .ibk-card-title i {
      color: var(--ibk-brand);
      font-size: 18px;
    }
    .badge-count-pill {
      background: var(--ibk-brand-soft);
      color: var(--ibk-brand-text);
      border: 1px solid var(--ibk-brand-border);
      padding: 2px 10px;
      border-radius: 9999px;
      font-size: 11.5px;
      font-weight: 600;
      font-variant-numeric: tabular-nums;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .badge-pill-info {
      background: var(--ibk-info-soft);
      color: var(--ibk-info-text);
      border: 1px solid var(--ibk-info-border);
    }
    .badge-pill-success {
      background: var(--ibk-success-soft);
      color: var(--ibk-success-text);
      border: 1px solid var(--ibk-success-border);
    }
    .badge-pill-danger {
      background: var(--ibk-danger-soft);
      color: var(--ibk-danger-text);
      border: 1px solid var(--ibk-danger-border);
    }

    /* Table Styling */
    .table-responsive {
      width: 100% !important;
      display: block !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      border-top: 1px solid var(--ibk-border) !important;
      border-bottom: 1px solid var(--ibk-border) !important;
      scrollbar-width: thin;
      scrollbar-color: var(--ibk-text-dim) transparent;
    }
    .table-responsive::-webkit-scrollbar {
      height: 8px;
    }
    .table-responsive::-webkit-scrollbar-track {
      background: var(--ibk-surface);
    }
    .table-responsive::-webkit-scrollbar-thumb {
      background: rgba(120, 113, 108, 0.45);
      border-radius: 9999px;
    }
    .table-responsive::-webkit-scrollbar-thumb:hover {
      background: var(--ibk-brand);
    }

    #tintaTable {
      min-width: 820px !important;
      width: 100% !important;
      margin: 0 !important;
      border-collapse: separate !important;
      border-spacing: 0 !important;
      background: transparent !important;
    }
    .tokabe-table thead th {
      background: var(--ibk-th-bg) !important;
      color: var(--ibk-th-text) !important;
      font-size: 11px !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.04em !important;
      border-top: none !important;
      border-bottom: 1px solid var(--ibk-td-border) !important;
      padding: 11px 16px !important;
      vertical-align: middle !important;
      white-space: nowrap;
      height: 44px !important;
    }
    .tokabe-table tbody tr {
      height: 58px !important;
    }
    .tokabe-table tbody td {
      border-bottom: 1px solid var(--ibk-td-border) !important;
      padding: 10px 16px !important;
      font-size: 13px !important;
      vertical-align: middle !important;
      color: var(--ibk-text) !important;
      background-color: transparent !important;
    }
    .tokabe-table tbody tr:hover td {
      background-color: var(--ibk-surface-hover) !important;
    }

    /* Badges */
    .badge-kode-barang {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 12px;
      font-weight: 600;
      color: var(--ibk-info-text);
      background: var(--ibk-info-soft);
      border: 1px solid var(--ibk-info-border);
      padding: 3px 9px;
      border-radius: 6px;
      display: inline-block;
      letter-spacing: 0.03em;
    }
    .badge-stock-zero {
      color: var(--ibk-danger-text);
      background-color: var(--ibk-danger-soft);
      border: 1px solid var(--ibk-danger-border);
      padding: 3px 10px;
      border-radius: 9999px;
      font-size: 12px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      white-space: nowrap;
    }
    .badge-stock-low {
      color: var(--ibk-warning-text);
      background-color: var(--ibk-warning-soft);
      border: 1px solid var(--ibk-warning-border);
      padding: 3px 10px;
      border-radius: 9999px;
      font-size: 12px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      white-space: nowrap;
    }
    .badge-stock-safe {
      color: var(--ibk-success-text);
      background-color: var(--ibk-success-soft);
      border: 1px solid var(--ibk-success-border);
      padding: 3px 10px;
      border-radius: 9999px;
      font-size: 12px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      white-space: nowrap;
    }

    /* Action Buttons */
    .btn-action-edit-sm {
      background: var(--ibk-warning-soft) !important;
      color: var(--ibk-warning-text) !important;
      border: 1px solid var(--ibk-warning-border) !important;
      border-radius: 8px;
      padding: 5px 12px;
      height: 32px;
      font-size: 12.5px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
      cursor: pointer;
      text-decoration: none !important;
    }
    .btn-action-edit-sm:hover {
      background: #D97706 !important;
      color: #FFFFFF !important;
      border-color: #D97706 !important;
    }

    .btn-action-delete-sm {
      background: var(--ibk-danger-soft) !important;
      color: var(--ibk-danger-text) !important;
      border: 1px solid var(--ibk-danger-border) !important;
      border-radius: 8px;
      padding: 5px 12px;
      height: 32px;
      font-size: 12.5px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
      cursor: pointer;
    }
    .btn-action-delete-sm:hover {
      background: #DC2626 !important;
      color: #FFFFFF !important;
      border-color: #DC2626 !important;
    }

    /* DataTables Controls & Standard Footer Pagination */
    .dataTables_wrapper {
      color: var(--ibk-text-muted) !important;
      padding: 0 !important;
      width: 100% !important;
    }
    .dataTables_wrapper > .row {
      margin-left: 0 !important;
      margin-right: 0 !important;
    }
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
      display: inline-flex !important;
      align-items: center !important;
      gap: 8px !important;
      margin: 0 !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      color: var(--ibk-text-muted) !important;
    }
    .dataTables_wrapper .dataTables_length select {
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      padding: 4px 28px 4px 10px !important;
      font-size: 13px !important;
      height: 36px !important;
      cursor: pointer;
      background-image: var(--ibk-select-arrow) !important;
      background-repeat: no-repeat !important;
      background-position: right 8px center !important;
      background-size: 12px 9px !important;
      -webkit-appearance: none !important;
      appearance: none !important;
    }
    .dataTables_wrapper .dataTables_filter input {
      background: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      padding: 6px 14px !important;
      margin-left: 0 !important;
      font-size: 13px !important;
      height: 36px !important;
      width: 240px !important;
      max-width: 100% !important;
      transition: border-color 150ms ease, box-shadow 150ms ease;
    }
    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
      border-color: var(--ibk-brand) !important;
      box-shadow: 0 0 0 3px var(--ibk-brand-soft) !important;
      outline: none !important;
    }

    .ibk-table-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      padding: 16px 24px;
      background: var(--ibk-surface);
    }
    #tokabeCustomInfo,
    #tokabeCustomInfo .dataTables_info {
      font-size: 13px !important;
      font-weight: 500 !important;
      color: var(--ibk-text-muted) !important;
      padding: 0 !important;
      margin: 0 !important;
    }
    #tokabeCustomPaginate,
    #tokabeCustomPaginate .dataTables_paginate {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-end !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    #tokabeCustomPaginate ul.pagination,
    .dataTables_paginate ul.pagination {
      display: inline-flex !important;
      align-items: center !important;
      gap: 4px !important;
      margin: 0 !important;
      padding: 4px !important;
      background: var(--ibk-surface) !important;
      border: 1px solid var(--ibk-border) !important;
      border-radius: 12px !important;
      box-shadow: var(--ibk-card-shadow) !important;
    }
    .dataTables_paginate ul.pagination li.page-item .page-link {
      min-width: 34px !important;
      height: 34px !important;
      padding: 0 10px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      border-radius: 8px !important;
      border: 1px solid transparent !important;
      background: transparent !important;
      color: var(--ibk-text-muted) !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      font-variant-numeric: tabular-nums;
      box-shadow: none !important;
      transition: all 0.15s ease !important;
    }
    .dataTables_paginate ul.pagination li.page-item:not(.active):not(.disabled) .page-link:hover {
      background: var(--ibk-surface-hover) !important;
      color: var(--ibk-text) !important;
      border-color: var(--ibk-border) !important;
    }
    .dataTables_paginate ul.pagination li.page-item.active .page-link {
      background: var(--ibk-brand-btn-bg, #EA580C) !important;
      border-color: var(--ibk-brand-btn-bg, #EA580C) !important;
      color: var(--ibk-brand-btn-text, #FFFFFF) !important;
      font-weight: 600 !important;
      box-shadow: 0 4px 12px rgba(234, 88, 12, 0.28) !important;
    }
    .dataTables_paginate ul.pagination li.page-item.disabled .page-link {
      opacity: 0.4 !important;
      background: transparent !important;
      border-color: transparent !important;
      color: var(--ibk-text-dim) !important;
      cursor: not-allowed !important;
    }

    /* Dual-Theme Modal Styles */
    .modal-content.tokabe-modal {
      background-color: var(--ibk-modal-bg) !important;
      border: 1px solid var(--ibk-modal-border) !important;
      border-radius: 14px !important;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35) !important;
      overflow: hidden;
      color: var(--ibk-text);
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
    .tokabe-modal-header {
      border-bottom: 1px solid var(--ibk-modal-border) !important;
      padding: 16px 22px !important;
      background-color: var(--ibk-modal-header-bg) !important;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
    }
    .tokabe-modal-header > div {
      min-width: 0;
      flex: 1 1 auto;
      padding-right: 4px;
    }
    .tokabe-modal-header .btn-close {
      flex-shrink: 0 !important;
      margin: 2px 0 0 auto !important;
      padding: 6px !important;
    }
    .flatpickr-calendar { max-width: calc(100vw - 24px) !important; z-index: 2060 !important; }
    @media (max-width: 575.98px) {
      .tokabe-modal-header { padding: 14px 16px !important; }
      .tokabe-modal-body { padding: 16px !important; }
      .tokabe-modal-footer { padding: 12px 16px !important; flex-direction: column-reverse !important; align-items: stretch !important; }
      .tokabe-modal-footer > div { width: 100% !important; display: flex !important; flex-direction: column-reverse !important; align-items: stretch !important; }
      .tokabe-modal-footer .btn,
      .tokabe-modal-footer .btn-tokabe-modal-cancel,
      .tokabe-modal-footer .btn-tokabe-modal-delete,
      .tokabe-modal-footer .ibk-btn-primary { width: 100% !important; justify-content: center !important; }
      .flatpickr-calendar { width: 300px !important; font-size: 12.5px !important; }
      .flatpickr-days, .dayContainer { width: 100% !important; min-width: 0 !important; max-width: 100% !important; }
    }
    .tokabe-modal-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--ibk-brand-soft);
      border: 1px solid var(--ibk-brand-border);
      color: var(--ibk-brand);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }
    .tokabe-modal-icon--warning {
      background: var(--ibk-warning-soft);
      border-color: var(--ibk-warning-border);
      color: var(--ibk-warning-text);
    }
    .tokabe-modal-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--ibk-text);
      margin: 0;
    }
    .tokabe-modal-subtitle {
      font-size: 12px;
      color: var(--ibk-text-muted);
      display: block;
      margin-top: 2px;
    }
    html:not(.theme-light) .tokabe-modal .btn-close {
      filter: invert(1) grayscale(100%) brightness(200%);
    }
    .tokabe-modal-body {
      padding: 20px 22px !important;
      background-color: var(--ibk-modal-bg) !important;
    }
    .tokabe-modal-footer {
      border-top: 1px solid var(--ibk-modal-border) !important;
      padding: 14px 22px !important;
      background-color: var(--ibk-modal-header-bg) !important;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .tokabe-modal-footer--end {
      justify-content: flex-end;
    }
    .form-label-modern {
      font-size: 13px;
      font-weight: 600;
      color: var(--ibk-text);
      margin-bottom: 6px;
      display: block;
    }
    .form-label-modern .required-star {
      color: var(--ibk-danger);
      margin-left: 2px;
    }
    .form-control-modern {
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      height: 40px !important;
      font-size: 13.5px !important;
      padding: 8px 12px !important;
      transition: border-color 150ms ease, box-shadow 150ms ease;
      text-overflow: ellipsis !important;
      overflow: hidden !important;
      white-space: nowrap !important;
    }
    .form-control-modern::placeholder,
    .form-control-modern::-webkit-input-placeholder,
    .form-control-modern::-moz-placeholder {
      color: var(--ibk-text-dim) !important;
      text-overflow: ellipsis !important;
      overflow: hidden !important;
      white-space: nowrap !important;
      text-transform: none !important;
    }
    .form-control-modern:focus {
      border-color: var(--ibk-brand) !important;
      box-shadow: 0 0 0 3px var(--ibk-brand-soft) !important;
      color: var(--ibk-text) !important;
      outline: none !important;
    }
    .input-addon-modern {
      background-color: var(--ibk-addon-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-text-muted) !important;
      font-size: 12.5px !important;
      font-weight: 600 !important;
      padding: 0 12px !important;
      display: flex;
      align-items: center;
    }
    .input-group .form-control-modern {
      border-top-right-radius: 0 !important;
      border-bottom-right-radius: 0 !important;
    }
    .input-group .input-addon-modern:last-child {
      border-top-right-radius: 8px !important;
      border-bottom-right-radius: 8px !important;
      border-left: none !important;
    }
    .form-help-text {
      font-size: 11.5px;
      color: var(--ibk-text-dim);
      margin-top: 5px;
      margin-bottom: 0;
    }
    .btn-tokabe-modal-cancel {
      background-color: var(--ibk-surface) !important;
      border: 1px solid var(--ibk-border) !important;
      color: var(--ibk-text-muted) !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      border-radius: 8px !important;
      height: 38px !important;
      padding: 0 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      cursor: pointer;
      transition: background-color 150ms ease, color 150ms ease !important;
    }
    .btn-tokabe-modal-cancel:hover {
      background-color: var(--ibk-surface-hover) !important;
      color: var(--ibk-text) !important;
    }
    .btn-tokabe-modal-delete {
      background-color: var(--ibk-danger-soft) !important;
      border: 1px solid var(--ibk-danger-border) !important;
      color: var(--ibk-danger-text) !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      border-radius: 8px !important;
      height: 38px !important;
      padding: 0 14px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      cursor: pointer;
      transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease !important;
    }
    .btn-tokabe-modal-delete:hover {
      background-color: #DC2626 !important;
      border-color: #DC2626 !important;
      color: #FFFFFF !important;
    }

    @media (max-width: 575.98px) {
      .ibk-table-footer {
        padding: 14px 16px;
        justify-content: center;
      }
      .dataTables_wrapper .dataTables_filter input {
        width: 100% !important;
      }
      .tokabe-modal-header {
        padding: 14px 16px !important;
      }
      .tokabe-modal-body {
        padding: 16px !important;
      }
      .tokabe-modal-footer {
        padding: 12px 16px !important;
        flex-direction: column-reverse;
        align-items: stretch;
      }
      .form-control-modern {
        font-size: 13px !important;
      }
      .tokabe-modal-footer > div {
        width: 100%;
        display: flex;
        gap: 8px;
      }
      .tokabe-modal-footer .ibk-btn-primary,
      .tokabe-modal-footer .btn-tokabe-modal-cancel,
      .tokabe-modal-footer .btn-tokabe-modal-delete {
        flex: 1;
      }
    }
  </style>
@endsection

@extends('layout.template')

@section('content')
@php
  $totalVarian = $tinta->count();
  $totalStok = $tinta->sum('stok');
  $stokAman = $tinta->where('stok', '>', 5)->count();
  $stokKritis = $tinta->where('stok', '<=', 5)->count();
@endphp

<div class="page-content">
  <div class="container-fluid">
    <div class="tinta-page-wrapper">

      <!-- 1. Header & Actions -->
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <i class="ri-drop-line" aria-hidden="true"></i>
            <span>Daftar Tinta</span>
          </h1>
          <div class="ibk-page-subtitle">Kelola stok tinta produksi, kode inventori, dan pemantauan stok menipis</div>
        </div>
        <div class="ibk-header-actions">
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon" aria-hidden="true"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
          <button type="button" class="ibk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahTinta">
            <i class="ri-add-line fs-16" aria-hidden="true"></i>
            <span>Tambah Tinta</span>
          </button>
        </div>
      </div>

      <!-- 2. 3 Compact KPI Summary Cards -->
      <div class="ibk-kpi-grid">
        <div class="ibk-kpi-card">
          <div>
            <div class="ibk-kpi-label">Total Varian Tinta</div>
            <div class="ibk-kpi-value-row">
              <span class="ibk-kpi-value">{{ $totalVarian }}</span>
              <span class="ibk-kpi-unit">Jenis Varian</span>
            </div>
            <div class="ibk-kpi-meta">
              <span class="badge-count-pill badge-pill-info">
                <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                <span>Katalog Produksi</span>
              </span>
            </div>
          </div>
          <span class="ibk-kpi-icon ibk-kpi-icon--info" aria-hidden="true">
            <i class="ri-drop-line"></i>
          </span>
        </div>

        <div class="ibk-kpi-card">
          <div>
            <div class="ibk-kpi-label">Total Volume Fisik</div>
            <div class="ibk-kpi-value-row">
              <span class="ibk-kpi-value">{{ number_format($totalStok, 0, ',', '.') }}</span>
              <span class="ibk-kpi-unit">Unit / Botol</span>
            </div>
            <div class="ibk-kpi-meta">
              <span class="badge-count-pill badge-pill-success">
                <i class="ri-store-2-line" aria-hidden="true"></i>
                <span>Stok Gudang</span>
              </span>
            </div>
          </div>
          <span class="ibk-kpi-icon ibk-kpi-icon--success" aria-hidden="true">
            <i class="ri-stack-line"></i>
          </span>
        </div>

        <div class="ibk-kpi-card">
          <div>
            <div class="ibk-kpi-label">Perlu Pengadaan / Habis</div>
            <div class="ibk-kpi-value-row">
              <span class="ibk-kpi-value {{ $stokKritis > 0 ? 'ibk-kpi-value--danger' : 'ibk-kpi-value--success' }}">{{ $stokKritis }}</span>
              <span class="ibk-kpi-unit">Varian</span>
            </div>
            <div class="ibk-kpi-meta">
              @if ($stokKritis > 0)
                <span class="badge-count-pill badge-pill-danger">
                  <i class="ri-notification-3-line" aria-hidden="true"></i>
                  <span>Stok Menipis / Kosong</span>
                </span>
              @else
                <span class="badge-count-pill badge-pill-success">
                  <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                  <span>Semua Stok Aman</span>
                </span>
              @endif
            </div>
          </div>
          <span class="ibk-kpi-icon {{ $stokKritis > 0 ? 'ibk-kpi-icon--danger' : 'ibk-kpi-icon--success' }}" aria-hidden="true">
            <i class="{{ $stokKritis > 0 ? 'ri-alert-line' : 'ri-shield-check-line' }}"></i>
          </span>
        </div>
      </div>

      <!-- 3. Main Table Card -->
      <div class="ibk-card">
        <div class="ibk-card-header">
          <div class="ibk-card-heading">
            <h2 class="ibk-card-title">
              <i class="ri-list-check-2" aria-hidden="true"></i>
              <span>Daftar Stok Tinta Produksi</span>
            </h2>
            <span class="badge-count-pill">{{ $totalVarian }} Data</span>
          </div>
        </div>

        <div class="card-body p-0">
          <table id="tintaTable" class="table align-middle tokabe-table w-100">
            <thead>
              <tr>
                <th class="text-center" style="width: 60px;">No.</th>
                <th style="width: 140px;">Kode Tinta</th>
                <th>Nama / Jenis Tinta</th>
                <th class="text-center" style="width: 130px;">Jumlah Stok</th>
                <th class="text-center" style="width: 120px;">Status</th>
                <th style="width: 180px;">Terakhir Diperbarui</th>
                <th class="text-center" style="width: 180px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($tinta as $ink)
                @php
                  $stockVal = (float)$ink->stok;
                  $tglFormatted = $ink->tgl_masuk ? date('d/m/Y', strtotime($ink->tgl_masuk)) : date('d/m/Y', strtotime($ink->updated_at));
                @endphp
                <tr>
                  <td class="text-center num" style="color: var(--ibk-text-muted); font-weight: 500;">{{ $loop->iteration }}</td>

                  <td>
                    <span class="badge-kode-barang">{{ $ink->kode_barang }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold" style="color: var(--ibk-text);">{{ $ink->jenis_barang }}</span>
                  </td>

                  <td class="text-center num">
                    @if ($stockVal <= 0)
                      <span class="badge-stock-zero">0 Unit</span>
                    @elseif ($stockVal <= 5)
                      <span class="badge-stock-low">{{ number_format($stockVal, 0, ',', '.') }} Unit</span>
                    @else
                      <span class="badge-stock-safe">{{ number_format($stockVal, 0, ',', '.') }} Unit</span>
                    @endif
                  </td>

                  <td class="text-center">
                    @if ($stockVal == 0)
                      <span class="badge-stock-zero">Habis</span>
                    @elseif ($stockVal <= 5)
                      <span class="badge-stock-low">Menipis</span>
                    @else
                      <span class="badge-stock-safe">Aman</span>
                    @endif
                  </td>

                  <td style="color: var(--ibk-text-muted); font-size: 12.5px;">
                    {{ $ink->tgl_masuk ? \Carbon\Carbon::parse($ink->tgl_masuk)->locale('id')->translatedFormat('d M Y') : date('d M Y, H:i', strtotime($ink->updated_at)) }}
                  </td>

                  <td class="text-center">
                    <div class="d-inline-flex align-items-center justify-content-center gap-2">
                      <button type="button" class="btn-action-edit-sm btn-edit-tinta"
                        data-id="{{ $ink->id }}"
                        data-nama="{{ $ink->jenis_barang }}"
                        data-kode="{{ $ink->kode_barang }}"
                        data-stok="{{ $stockVal }}"
                        data-tgl="{{ $tglFormatted }}"
                        title="Edit Data Tinta">
                        <i class="ri-pencil-line" aria-hidden="true"></i>
                        <span>Edit</span>
                      </button>
                      <button type="button" class="btn-action-delete-sm" title="Hapus Tinta" onclick="confirmDeleteTinta('{{ $ink->id }}', '{{ addslashes($ink->jenis_barang) }}')">
                        <i class="ri-delete-bin-line" aria-hidden="true"></i>
                        <span>Hapus</span>
                      </button>
                      <form id="delete-form-{{ $ink->id }}" action="{{ route('delete.tinta', ['id' => $ink->id]) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center py-5">
                    <div class="py-3">
                      <div class="ibk-kpi-icon mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px;">
                        <i class="ri-drop-line" aria-hidden="true"></i>
                      </div>
                      <h5 class="fw-semibold mb-1" style="color: var(--ibk-text);">Belum Ada Data Tinta</h5>
                      <p class="fs-13 mb-3" style="color: var(--ibk-text-muted);">Stok tinta produksi belum terdata di inventori.</p>
                      <button type="button" class="ibk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahTinta">
                        <i class="ri-add-line" aria-hidden="true"></i>
                        <span>Tambah Tinta Sekarang</span>
                      </button>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>

          <!-- Table Footer matching Ibekami standard -->
          <div class="ibk-table-footer">
            <div id="tokabeCustomInfo"></div>
            <div id="tokabeCustomPaginate"></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ========================================================
     MODAL POPUP 1: TAMBAH TINTA BARU
     ======================================================== -->
<div class="modal fade" id="modalTambahTinta" tabindex="-1" aria-labelledby="modalTambahTintaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content tokabe-modal">
      <div class="tokabe-modal-header">
        <div class="d-flex align-items-center gap-3">
          <div class="tokabe-modal-icon" aria-hidden="true">
            <i class="ri-add-circle-line"></i>
          </div>
          <div>
            <h5 class="tokabe-modal-title" id="modalTambahTintaLabel">Tambah Tinta Baru</h5>
            <span class="tokabe-modal-subtitle">Daftarkan varian tinta baru ke inventori produksi</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <form action="{{ route('store.tinta') }}" method="POST" id="formTambahTinta">
        @csrf
        <input name="harga_modal" type="hidden" value="0">
        <input name="harga_jual" type="hidden" value="0">
        <input name="kategori" type="hidden" value="7">

        <div class="tokabe-modal-body">
          <!-- Nama Tinta -->
          <div class="mb-3">
            <label class="form-label-modern" for="tambah_nama_tinta">
              Nama / Jenis Tinta <span class="required-star">*</span>
            </label>
            <input type="text" name="nama_tinta" id="tambah_nama_tinta" class="form-control form-control-modern" placeholder="Contoh: Tinta Warna Eco-Solvent, Tinta Putih DTF" required>
            <p class="form-help-text">Nama varian atau warna tinta yang digunakan.</p>
          </div>

          <!-- Kode Tinta & Stok -->
          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label-modern" for="tambah_kode_tinta">
                Kode Tinta <span class="required-star">*</span>
              </label>
              <input type="text" name="kode_tinta" id="tambah_kode_tinta" class="form-control form-control-modern" placeholder="Contoh: TTW, TTB" required style="text-transform: uppercase;">
              <p class="form-help-text">Kode unik inventori barang.</p>
            </div>

            <div class="col-sm-6">
              <label class="form-label-modern" for="tambah_stok">
                Stok Awal <span class="required-star">*</span>
              </label>
              <div class="input-group">
                <input type="number" name="stok" id="tambah_stok" class="form-control form-control-modern num" placeholder="0" value="0" min="0" required>
                <span class="input-addon-modern">Unit</span>
              </div>
              <p class="form-help-text">Jumlah fisik botol/kaleng tersedia.</p>
            </div>
          </div>

          <!-- Tanggal Masuk -->
          <div class="mb-1">
            <label class="form-label-modern" for="tambah_tgl_masuk">
              Tanggal Masuk / Penerimaan
            </label>
            <input type="text" name="tgl_masuk" id="tambah_tgl_masuk" class="form-control form-control-modern tinta-datepicker" placeholder="DD/MM/YYYY" value="{{ date('d/m/Y') }}" required>
            <p class="form-help-text">Tanggal pencatatan barang masuk ke gudang.</p>
          </div>
        </div>

        <div class="tokabe-modal-footer tokabe-modal-footer--end">
          <button type="button" class="btn-tokabe-modal-cancel" data-bs-dismiss="modal">
            <i class="ri-close-line fs-16" aria-hidden="true"></i>
            <span>Batal</span>
          </button>
          <button type="submit" class="ibk-btn-primary">
            <i class="ri-save-3-line fs-16" aria-hidden="true"></i>
            <span>Simpan Tinta</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ========================================================
     MODAL POPUP 2: EDIT DATA TINTA
     ======================================================== -->
<div class="modal fade" id="modalEditTinta" tabindex="-1" aria-labelledby="modalEditTintaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content tokabe-modal">
      <div class="tokabe-modal-header">
        <div class="d-flex align-items-center gap-3">
          <div class="tokabe-modal-icon tokabe-modal-icon--warning" aria-hidden="true">
            <i class="ri-pencil-line"></i>
          </div>
          <div>
            <h5 class="tokabe-modal-title" id="modalEditTintaLabel">Edit Data Tinta</h5>
            <span class="tokabe-modal-subtitle">Perbarui spesifikasi atau volume fisik tinta produksi</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <form action="" method="POST" id="formEditTinta">
        @csrf
        @method('PUT')
        <input name="harga_modal" type="hidden" value="0">
        <input name="harga_jual" type="hidden" value="0">
        <input name="kategori" type="hidden" value="7">
        <input type="hidden" id="edit_tinta_id" value="">

        <div class="tokabe-modal-body">
          <!-- Nama Tinta -->
          <div class="mb-3">
            <label class="form-label-modern" for="edit_nama_tinta">
              Nama / Jenis Tinta <span class="required-star">*</span>
            </label>
            <input type="text" name="nama_tinta" id="edit_nama_tinta" class="form-control form-control-modern" placeholder="Contoh: Tinta Warna Eco-Solvent" required>
            <p class="form-help-text">Nama lengkap varian atau warna tinta.</p>
          </div>

          <!-- Kode Tinta & Stok -->
          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label-modern" for="edit_kode_tinta">
                Kode Tinta <span class="required-star">*</span>
              </label>
              <input type="text" name="kode_tinta" id="edit_kode_tinta" class="form-control form-control-modern" placeholder="Contoh: TTW" required style="text-transform: uppercase;">
              <p class="form-help-text">Kode unik inventori barang.</p>
            </div>

            <div class="col-sm-6">
              <label class="form-label-modern" for="edit_stok">
                Jumlah Stok <span class="required-star">*</span>
              </label>
              <div class="input-group">
                <input type="number" name="stok" id="edit_stok" class="form-control form-control-modern num" placeholder="0" min="0" required>
                <span class="input-addon-modern">Unit</span>
              </div>
              <p class="form-help-text">Volume fisik stok terkini di gudang.</p>
            </div>
          </div>

          <!-- Tanggal Masuk -->
          <div class="mb-1">
            <label class="form-label-modern" for="edit_tgl_masuk">
              Tanggal Masuk / Update Terakhir
            </label>
            <input type="text" name="tgl_masuk" id="edit_tgl_masuk" class="form-control form-control-modern tinta-datepicker" placeholder="DD/MM/YYYY" required>
            <p class="form-help-text">Tanggal pembaruan inventori stok.</p>
          </div>
        </div>

        <div class="tokabe-modal-footer">
          <div>
            <button type="button" class="btn-tokabe-modal-delete" id="btnDeleteFromEditModal">
              <i class="ri-delete-bin-line fs-15" aria-hidden="true"></i>
              <span>Hapus Tinta</span>
            </button>
          </div>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-tokabe-modal-cancel" data-bs-dismiss="modal">
              Batal
            </button>
            <button type="submit" class="ibk-btn-primary">
              <i class="ri-save-3-line fs-16" aria-hidden="true"></i>
              <span>Simpan Perubahan</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('plugins')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('libs/flatpickr/flatpickr.min.js') }}"></script>

<script>
  function initPageTheme() {
    var isLight = document.body.classList.contains('theme-light') || document.documentElement.classList.contains('theme-light');
    var icon = document.getElementById('theme-toggle-icon');
    var text = document.getElementById('theme-toggle-text');
    if (icon) {
      icon.className = isLight ? 'ri-moon-line fs-14' : 'ri-sun-line fs-14';
    }
    if (text) {
      text.textContent = isLight ? 'Mode Gelap' : 'Mode Terang';
    }
  }

  $(document).ready(function () {
    initPageTheme();

    // Pindahkan modal langsung ke <body> agar terhindar dari stacking context issue
    $('#modalTambahTinta').appendTo('body');
    $('#modalEditTinta').appendTo('body');

    function syncCustomFooter(tableId) {
      var wrapper = $(tableId + '_wrapper');
      if (!wrapper.length) return;
      var infoEl = wrapper.find('.dataTables_info');
      var paginateEl = wrapper.find('.dataTables_paginate');

      if (infoEl.length && $('#tokabeCustomInfo').length) {
        if ($('#tokabeCustomInfo').children().first()[0] !== infoEl[0]) {
          $('#tokabeCustomInfo').empty().append(infoEl);
        }
      }
      if (paginateEl.length && $('#tokabeCustomPaginate').length) {
        if ($('#tokabeCustomPaginate').children().first()[0] !== paginateEl[0]) {
          $('#tokabeCustomPaginate').empty().append(paginateEl);
        }
      }
      wrapper.children('.row:last-child').each(function () {
        if ($(this).find('.dataTables_info, .dataTables_paginate').length === 0) {
          $(this).hide();
        }
      });
    }

    // Inisialisasi DataTables (hanya jika ada baris data, agar empty state tetap rapi)
    @if ($tinta->count() > 0)
      if ($.fn.DataTable.isDataTable('#tintaTable')) {
        $('#tintaTable').DataTable().destroy();
      }

      $('#tintaTable').DataTable({
        paging: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        ordering: true,
        order: [[0, 'asc']],
        autoWidth: false,
        scrollX: false,
        deferRender: true,
        orderClasses: false,
        columnDefs: [
          { orderable: false, targets: [6] }
        ],
        dom: "<'row p-3 pb-2 align-items-center'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 d-flex justify-content-md-end'f>>" +
             "<'table-responsive'tr>" +
             "<'row d-none'<'col-sm-6'i><'col-sm-6'p>>",
        drawCallback: function () {
          syncCustomFooter('#tintaTable');
        },
        language: {
          search: "",
          searchPlaceholder: "Cari nama / kode tinta...",
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          infoEmpty: "Tidak ada data tinta",
          infoFiltered: "(disaring dari _MAX_ total data)",
          zeroRecords: "Tidak ada data tinta yang cocok",
          paginate: {
            first: '<i class="ri-skip-back-line"></i>',
            previous: '<i class="ri-arrow-left-s-line"></i>',
            next: '<i class="ri-arrow-right-s-line"></i>',
            last: '<i class="ri-skip-forward-line"></i>'
          }
        }
      });

      setTimeout(function () { syncCustomFooter('#tintaTable'); }, 50);
      setTimeout(function () { syncCustomFooter('#tintaTable'); }, 200);
    @endif

    // Inisialisasi Flatpickr secara terpisah agar tanggal tersinkronisasi dengan benar
    var tambahTintaPicker = null;
    var editTintaPicker = null;
    if (typeof flatpickr !== 'undefined') {
      var tambahEl = document.getElementById('tambah_tgl_masuk');
      var editEl = document.getElementById('edit_tgl_masuk');
      if (tambahEl) {
        tambahTintaPicker = flatpickr(tambahEl, {
          dateFormat: "d/m/Y",
          allowInput: true,
          disableMobile: true,
          position: "auto center"
        });
      }
      if (editEl) {
        editTintaPicker = flatpickr(editEl, {
          dateFormat: "d/m/Y",
          allowInput: true,
          disableMobile: true,
          position: "auto center"
        });
      }
    }

    // Event Handler saat tombol Edit Tinta diklik
    $(document).on('click', '.btn-edit-tinta', function () {
      var id = $(this).data('id');
      var nama = $(this).data('nama');
      var kode = $(this).data('kode');
      var stok = $(this).data('stok');
      var tgl = $(this).data('tgl');

      $('#edit_tinta_id').val(id);
      $('#edit_nama_tinta').val(nama);
      $('#edit_kode_tinta').val(kode);
      $('#edit_stok').val(stok);
      if (editTintaPicker && tgl) {
        editTintaPicker.setDate(tgl, true, "d/m/Y");
      } else {
        $('#edit_tgl_masuk').val(tgl);
      }

      // Set URL action formulir update
      var updateUrl = "{{ url('tinta/update') }}/" + id;
      $('#formEditTinta').attr('action', updateUrl);

      // Hubungkan tombol hapus di dalam modal edit
      $('#btnDeleteFromEditModal').off('click').on('click', function () {
        var editModalEl = document.getElementById('modalEditTinta');
        var modalInstance = bootstrap.Modal.getInstance(editModalEl);
        if (modalInstance) {
          modalInstance.hide();
        }
        confirmDeleteTinta(id, nama);
      });

      // Tampilkan modal edit
      var editModal = new bootstrap.Modal(document.getElementById('modalEditTinta'));
      editModal.show();
    });
  });

  // Konfirmasi Hapus Tinta dengan SweetAlert (Dual-Theme)
  function confirmDeleteTinta(id, name) {
    var isLight = document.body.classList.contains('theme-light') || document.documentElement.classList.contains('theme-light');
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Hapus Tinta?',
        text: 'Apakah Anda yakin ingin menghapus "' + name + '"? Data stok yang dihapus tidak dapat dipulihkan kembali.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        cancelButtonColor: isLight ? '#64748B' : '#44403C',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        background: isLight ? '#FFFFFF' : '#181412',
        color: isLight ? '#1C1917' : '#F5F5F4'
      }).then(function (result) {
        if (result.isConfirmed) {
          document.getElementById('delete-form-' + id).submit();
        }
      });
    } else {
      if (confirm('Apakah Anda yakin ingin menghapus "' + name + '"?')) {
        document.getElementById('delete-form-' + id).submit();
      }
    }
  }
</script>
@endsection
