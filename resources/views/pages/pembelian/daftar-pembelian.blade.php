@extends('layout.template')

@section('head')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

  <style>
    /* ==========================================================================
       TOKABE VENDOR PURCHASES — UNSLOPPED DUAL THEME DESIGN SYSTEM
       Matching Daftar Vendor, Daftar Barang, and Invoice standards
       ========================================================================== */

    :root {
      /* Mode Gelap (Default) — Dashboard Identical Warm Stone & Charcoal */
      --ibk-bg: #0C0A09;
      --ibk-surface: #14110F;
      --ibk-surface-hover: #1A1613;
      --ibk-card-bg: #14110F;
      --ibk-card-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
      --ibk-border: rgba(255, 255, 255, 0.08);
      --ibk-border-subtle: rgba(255, 255, 255, 0.04);
      --ibk-text: #FAFAFA;
      --ibk-text-muted: #A1A1AA;
      --ibk-text-dim: #71717A;

      /* Brand Accent — Golden Amber / Tokabe Orange */
      --ibk-brand: #F59E0B;
      --ibk-brand-deep: #EA580C;
      --ibk-brand-soft: rgba(245, 158, 11, 0.12);
      --ibk-brand-border: rgba(245, 158, 11, 0.24);
      --ibk-brand-text: #FBBF24;
      --ibk-brand-btn-bg: #EA580C;
      --ibk-brand-btn-text: #FFFFFF;

      /* Semantics — Identik Dashboard */
      --ibk-success: #10B981;
      --ibk-success-soft: rgba(16, 185, 129, 0.14);
      --ibk-success-border: rgba(16, 185, 129, 0.28);
      --ibk-danger: #EF4444;
      --ibk-danger-soft: rgba(239, 68, 68, 0.14);
      --ibk-danger-border: rgba(239, 68, 68, 0.28);

      /* Inputs & Dropdowns (No Blue Tint) */
      --ibk-input-bg: rgba(255, 255, 255, 0.04);
      --ibk-input-border: rgba(255, 255, 255, 0.12);
      --ibk-input-text: #FAFAFA;
      --ibk-input-placeholder: #71717A;
      --ibk-popover-bg: #181412;

      /* Table — Identik Dashboard ref-clean-table */
      --ibk-th-bg: #14110F;
      --ibk-th-text: #A1A1AA;
      --ibk-td-border: rgba(255, 255, 255, 0.06);
    }

    body.theme-light,
    html.theme-light,
    html[data-layout-mode="light"] {
      /* Mode Terang — Neutral Slate & Crisp Craft Surface */
      --ibk-bg: #F8FAFC;
      --ibk-surface: #FFFFFF;
      --ibk-surface-hover: #FFF7ED;
      --ibk-card-bg: #FFFFFF;
      --ibk-card-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
      --ibk-border: #E2E8F0;
      --ibk-border-subtle: #F1F5F9;
      --ibk-text: #0F172A;
      --ibk-text-muted: #64748B;
      --ibk-text-dim: #94A3B8;

      /* Brand Accent (Light) */
      --ibk-brand: #EA580C;
      --ibk-brand-deep: #C2410C;
      --ibk-brand-soft: #FFF7ED;
      --ibk-brand-border: #FED7AA;
      --ibk-brand-text: #EA580C;
      --ibk-brand-btn-bg: #EA580C;
      --ibk-brand-btn-text: #FFFFFF;

      /* Semantics (Light) */
      --ibk-success: #059669;
      --ibk-success-soft: #ECFDF5;
      --ibk-success-border: #A7F3D0;
      --ibk-danger: #DC2626;
      --ibk-danger-soft: #FEF2F2;
      --ibk-danger-border: #FECACA;

      /* Inputs & Dropdowns (Light) */
      --ibk-input-bg: #FFFFFF;
      --ibk-input-border: #CBD5E1;
      --ibk-input-text: #0F172A;
      --ibk-input-placeholder: #94A3B8;
      --ibk-popover-bg: #FFFFFF;

      /* Table (Light) */
      --ibk-th-bg: #F8FAFC;
      --ibk-th-text: #64748B;
      --ibk-td-border: #E2E8F0;
    }

    /* Tabular Numerics */
    .num, .price, .numeric, input.numeric {
      font-variant-numeric: tabular-nums !important;
      font-feature-settings: "tnum" 1, "cv11" 1 !important;
    }

    /* Page Wrapper with safe bottom clearance */
    .vendor-page-wrapper {
      position: relative;
      width: 100%;
      min-height: calc(100vh - 120px);
      padding-bottom: 85px !important;
      margin-bottom: 24px !important;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
      color: var(--ibk-text);
    }

    /* Header Section (Unified Pattern) */
    .ibk-page-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 24px;
    }
    .ibk-page-title h1 {
      font-size: 20px;
      font-weight: 600;
      color: var(--ibk-text);
      margin: 0;
      letter-spacing: -0.015em;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .ibk-page-subtitle {
      font-size: 13px;
      color: var(--ibk-text-muted);
      margin-top: 4px;
    }

    /* Secondary Back Button */
    .ibk-btn-back {
      background: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-border) !important;
      color: var(--ibk-text) !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      padding: 0 14px !important;
      height: 38px !important;
      border-radius: 8px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      text-decoration: none !important;
      transition: all 150ms ease !important;
    }
    .ibk-btn-back:hover {
      background: var(--ibk-surface-hover) !important;
      border-color: var(--ibk-brand-border) !important;
      color: var(--ibk-brand) !important;
    }

    /* Primary Craft Action Button */
    .ibk-btn-primary {
      background: #EA580C !important;
      border: 1px solid #EA580C !important;
      color: #FFFFFF !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      padding: 0 16px !important;
      height: 38px !important;
      border-radius: 8px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 8px !important;
      cursor: pointer !important;
      transition: background-color 150ms ease, border-color 150ms ease, transform 100ms ease, box-shadow 150ms ease !important;
      box-shadow: 0 1px 3px rgba(234, 88, 12, 0.25) !important;
      text-decoration: none !important;
    }
    .ibk-btn-primary:hover {
      background: #C2410C !important;
      border-color: #C2410C !important;
      color: #FFFFFF !important;
      transform: translateY(-1px) !important;
      box-shadow: 0 2px 6px rgba(234, 88, 12, 0.35) !important;
    }
    .ibk-btn-primary:active {
      transform: scale(0.98) !important;
    }

    /* Theme Toggle Button (Identik Dashboard) */
    .ref-theme-toggle {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 0 16px;
      height: 38px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      background: var(--ibk-input-bg);
      border: 1px solid var(--ibk-border);
      color: var(--ibk-text);
      transition: all 180ms ease;
      white-space: nowrap;
    }
    .ref-theme-toggle:hover {
      background: var(--ibk-surface-hover);
      border-color: var(--ibk-brand-border);
      transform: translateY(-1px);
      color: var(--ibk-brand);
    }
    .ref-theme-toggle:active {
      transform: scale(0.97);
    }
    .ref-theme-toggle #theme-toggle-icon {
      display: inline-block;
      font-size: 15px;
      line-height: 1;
      transition: transform 380ms cubic-bezier(0.34, 1.56, 0.64, 1), opacity 200ms ease;
    }
    .ref-theme-toggle.theme-switching #theme-toggle-icon {
      transform: rotate(180deg) scale(0.65);
      opacity: 0.2;
    }

    /* KPI Summary Cards (Unslopped: Editorial Numbers & Tactile Hierarchy) */
    .ibk-kpi-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      padding: 16px 20px;
      box-shadow: var(--ibk-card-shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: transform 150ms ease, border-color 150ms ease;
      height: 100%;
    }
    .ibk-kpi-card:hover {
      transform: translateY(-1px);
      border-color: var(--ibk-brand-border);
    }
    .kpi-title {
      font-size: 12px;
      font-weight: 500;
      color: var(--ibk-text-muted);
      margin-bottom: 4px;
    }
    .kpi-amount {
      font-size: 21px;
      font-weight: 700;
      letter-spacing: -0.015em;
      line-height: 1.2;
      margin-bottom: 0;
      color: var(--ibk-text);
    }
    .kpi-icon-box {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    .icon-box-amber {
      background-color: var(--ibk-brand-soft);
      color: var(--ibk-brand);
      border: 1px solid var(--ibk-brand-border);
    }
    .icon-box-emerald {
      background-color: var(--ibk-success-soft);
      color: var(--ibk-success);
      border: 1px solid var(--ibk-success-border);
    }
    .icon-box-rose {
      background-color: var(--ibk-danger-soft);
      color: var(--ibk-danger);
      border: 1px solid var(--ibk-danger-border);
    }

    /* Table Section Card */
    .ibk-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      box-shadow: var(--ibk-card-shadow);
      margin-bottom: 24px;
      overflow: hidden;
    }
    .ibk-card-header {
      background: transparent;
      border-bottom: 1px solid var(--ibk-border);
      padding: 14px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }
    .ibk-card-toolbar {
      padding: 14px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      border-bottom: 1px solid var(--ibk-border);
      background: transparent;
    }
    .ibk-card-title {
      font-size: 14.5px;
      font-weight: 600;
      color: var(--ibk-text);
      margin: 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .ibk-card-title i {
      font-size: 18px;
      color: var(--ibk-brand);
    }
    .badge-count-pill {
      background: var(--ibk-success-soft);
      color: var(--ibk-success);
      border: 1px solid var(--ibk-success-border);
      padding: 2px 8px;
      border-radius: 9999px;
      font-size: 11.5px;
      font-weight: 600;
    }

    /* Filters Bar Controls */
    .tokabe-search-wrapper {
      position: relative;
      width: 280px;
      max-width: 100%;
    }
    .tokabe-search-input {
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      font-size: 13px !important;
      height: 36px !important;
      padding-left: 36px !important;
      padding-right: 32px !important;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .tokabe-search-input::placeholder {
      color: var(--ibk-input-placeholder) !important;
    }
    .tokabe-search-input:focus {
      border-color: #EA580C !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2) !important;
      outline: none !important;
    }
    .tokabe-search-icon {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      color: var(--ibk-text-muted);
      font-size: 14px;
      pointer-events: none;
    }
    .form-select-tokabe {
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      font-size: 13px !important;
      height: 36px !important;
      padding: 6px 12px !important;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-select-tokabe:focus {
      border-color: #EA580C !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2) !important;
      outline: none !important;
    }
    .btn-reset-filter {
      background: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-text-muted) !important;
      border-radius: 8px !important;
      width: 36px !important;
      height: 36px !important;
      padding: 0 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: all 0.15s ease;
      cursor: pointer;
    }
    .btn-reset-filter:hover {
      background: var(--ibk-surface-hover) !important;
      color: var(--ibk-text) !important;
      border-color: var(--ibk-brand-border) !important;
    }

    /* Table Styles (Clean, Standard Tokabe Table) */
    .tokabe-table {
      width: 100% !important;
      border-collapse: separate !important;
      border-spacing: 0 !important;
      margin: 0 !important;
      background: transparent !important;
    }
    .tokabe-table thead th {
      background: var(--ibk-th-bg) !important;
      color: var(--ibk-th-text) !important;
      font-size: 11.5px !important;
      font-weight: 600 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.04em !important;
      border-top: none !important;
      border-bottom: 1px solid var(--ibk-td-border) !important;
      padding: 12px 18px !important;
      vertical-align: middle;
      white-space: nowrap;
    }
    .tokabe-table tbody td {
      border-bottom: 1px solid var(--ibk-td-border) !important;
      padding: 13px 18px !important;
      font-size: 13px !important;
      vertical-align: middle;
      color: var(--ibk-text) !important;
      background-color: transparent !important;
    }
    .tokabe-table tbody tr {
      transition: background-color 150ms ease;
    }
    .tokabe-table tbody tr:hover td {
      background-color: var(--ibk-surface-hover) !important;
    }
    .tokabe-table tbody tr.expanded td {
      background-color: rgba(249, 115, 22, 0.045) !important;
    }
    .tokabe-table tbody tr.expanded td:first-child {
      box-shadow: inset 3px 0 0 var(--ibk-brand);
    }
    body.theme-light .tokabe-table tbody tr.expanded td,
    html.theme-light .tokabe-table tbody tr.expanded td,
    html[data-layout-mode="light"] .tokabe-table tbody tr.expanded td {
      background-color: #FFFBEB !important;
    }

    /* Kolom Deskripsi — Expandable & Auto-Wrap */
    .tokabe-desc-wrap {
      min-width: 250px;
      max-width: 420px;
    }
    .tokabe-desc-item {
      white-space: normal;
      overflow-wrap: break-word;
      word-break: break-word;
      line-height: 1.45;
      padding-left: 10px;
      text-indent: -10px;
      margin-bottom: 2px;
      font-size: 12px;
      color: var(--ibk-text-muted);
    }
    body.theme-light .tokabe-desc-item,
    html.theme-light .tokabe-desc-item,
    html[data-layout-mode="light"] .tokabe-desc-item {
      color: #64748B !important;
    }
    .tokabe-desc-more,
    .tokabe-desc-less {
      font-size: 11px;
      color: var(--ibk-brand-text);
      font-weight: 600;
      cursor: pointer;
      margin-top: 3px;
      display: inline-block;
    }
    .tokabe-desc-more:hover,
    .tokabe-desc-less:hover {
      text-decoration: underline;
    }

    /* Invoice Text (Dashboard-Matched Clean Typography) */
    .tokabe-inv-text {
      color: var(--ibk-text) !important;
      font-size: 13.5px !important;
      font-weight: 700 !important;
      font-variant-numeric: tabular-nums !important;
      letter-spacing: -0.01em;
      background: transparent !important;
      border: none !important;
      padding: 0 !important;
      display: inline-block;
    }
    body.theme-light .tokabe-inv-text {
      color: #0F172A !important;
    }

    /* Badges — Identik Dashboard ref-paid-pill & ref-debt-pill */
    .badge-status-lunas {
      background: rgba(16, 185, 129, 0.14) !important;
      border: 1px solid rgba(16, 185, 129, 0.28) !important;
      color: #6EE7B7 !important;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 6px;
      font-size: 12px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    body.theme-light .badge-status-lunas {
      background: #ECFDF5 !important;
      border-color: #A7F3D0 !important;
      color: #059669 !important;
    }
    .badge-status-pending {
      background: rgba(239, 68, 68, 0.14) !important;
      border: 1px solid rgba(239, 68, 68, 0.28) !important;
      color: #FCA5A5 !important;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 6px;
      font-size: 12px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    body.theme-light .badge-status-pending {
      background: #FEF2F2 !important;
      border-color: #FECACA !important;
      color: #DC2626 !important;
    }
    .badge-status-waiting {
      background: rgba(56, 189, 248, 0.14) !important;
      border: 1px solid rgba(56, 189, 248, 0.35) !important;
      color: #38BDF8 !important;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 6px;
      font-size: 12px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    body.theme-light .badge-status-waiting {
      background: #F0F9FF !important;
      border-color: #BAE6FD !important;
      color: #0284C7 !important;
    }
    .badge-access-locked {
      background-color: rgba(245, 158, 11, 0.14) !important;
      border: 1px solid rgba(245, 158, 11, 0.28) !important;
      color: #FBBF24 !important;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 6px;
      font-size: 11.5px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }
    body.theme-light .badge-access-locked {
      background: #FFFBEB !important;
      border-color: #FDE68A !important;
      color: #D97706 !important;
    }
    .badge-access-unlocked {
      background-color: rgba(16, 185, 129, 0.14) !important;
      border: 1px solid rgba(16, 185, 129, 0.28) !important;
      color: #6EE7B7 !important;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 6px;
      font-size: 11.5px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }
    body.theme-light .badge-access-unlocked {
      background: #ECFDF5 !important;
      border-color: #A7F3D0 !important;
      color: #059669 !important;
    }

    /* Tabular Numerics */
    .tokabe-cell-nominal {
      color: var(--ibk-text) !important;
      font-weight: 600;
    }
    .tokabe-amount-terbayar {
      color: var(--ibk-success) !important;
      font-weight: 600;
    }
    .tokabe-amount-sisa-unpaid {
      color: var(--ibk-danger) !important;
      font-weight: 600;
    }
    .tokabe-amount-sisa-zero {
      color: var(--ibk-text-muted) !important;
      font-weight: 600;
    }

    /* Action Ghost Button & Dropdown */
    .btn-action-ghost {
      background: transparent !important;
      border: 1px solid var(--ibk-border) !important;
      color: var(--ibk-text-muted) !important;
      border-radius: 6px !important;
      width: 32px !important;
      height: 32px !important;
      padding: 0 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: all 150ms ease;
      cursor: pointer;
    }
    .btn-action-ghost:hover {
      background: var(--ibk-surface-hover) !important;
      color: var(--ibk-text) !important;
      border-color: var(--ibk-brand-border) !important;
    }
    .dropdown-menu {
      background: var(--ibk-popover-bg) !important;
      border: 1px solid var(--ibk-border) !important;
      border-radius: 8px !important;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25) !important;
      padding: 6px !important;
      z-index: 1050 !important;
    }
    .dropdown-item {
      color: var(--ibk-text) !important;
      border-radius: 6px !important;
      padding: 8px 12px !important;
      font-size: 13px !important;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 150ms ease;
      background: transparent;
      border: none;
      width: 100%;
      text-align: left;
    }
    .dropdown-item:hover {
      background: var(--ibk-surface-hover) !important;
      color: var(--ibk-text) !important;
    }
    .dropdown-item--danger {
      color: var(--ibk-danger) !important;
    }
    .dropdown-item--danger:hover {
      background: var(--ibk-danger-soft) !important;
      color: var(--ibk-danger) !important;
    }
    .dropdown-item-unlock,
    .dropdown-item-unlock i {
      color: #A78BFA !important;
    }
    .dropdown-item-unlock:hover,
    .dropdown-item-unlock:hover i {
      background: rgba(167, 139, 250, 0.14) !important;
      color: #C4B5FD !important;
    }
    body.theme-light .dropdown-item-unlock,
    html.theme-light .dropdown-item-unlock,
    html[data-layout-mode="light"] .dropdown-item-unlock,
    body.theme-light .dropdown-item-unlock i,
    html.theme-light .dropdown-item-unlock i,
    html[data-layout-mode="light"] .dropdown-item-unlock i {
      color: #7C3AED !important;
    }
    body.theme-light .dropdown-item-unlock:hover,
    html.theme-light .dropdown-item-unlock:hover,
    html[data-layout-mode="light"] .dropdown-item-unlock:hover,
    body.theme-light .dropdown-item-unlock:hover i,
    html.theme-light .dropdown-item-unlock:hover i,
    html[data-layout-mode="light"] .dropdown-item-unlock:hover i {
      background: #F5F3FF !important;
      color: #6D28D9 !important;
    }
    .dropdown-item-lunas,
    .dropdown-item-lunas i {
      color: #34D399 !important;
    }
    .dropdown-item-lunas:hover,
    .dropdown-item-lunas:hover i {
      background: rgba(52, 211, 153, 0.14) !important;
      color: #6EE7B7 !important;
    }
    body.theme-light .dropdown-item-lunas,
    html.theme-light .dropdown-item-lunas,
    html[data-layout-mode="light"] .dropdown-item-lunas,
    body.theme-light .dropdown-item-lunas i,
    html.theme-light .dropdown-item-lunas i,
    html[data-layout-mode="light"] .dropdown-item-lunas i {
      color: #059669 !important;
    }
    body.theme-light .dropdown-item-lunas:hover,
    html.theme-light .dropdown-item-lunas:hover,
    html[data-layout-mode="light"] .dropdown-item-lunas:hover,
    body.theme-light .dropdown-item-lunas:hover i,
    html.theme-light .dropdown-item-lunas:hover i,
    html[data-layout-mode="light"] .dropdown-item-lunas:hover i {
      background: #ECFDF5 !important;
      color: #047857 !important;
    }
    .dropdown-divider {
      border-color: var(--ibk-border) !important;
      margin: 4px 0 !important;
    }

    /* ==========================================
       IMPORT CSV MODAL (DUAL THEME --ibk-*)
       ========================================== */
    .ibk-btn-outline-brand {
      background: var(--ibk-brand-soft) !important;
      border: 1px solid var(--ibk-brand-border) !important;
      color: var(--ibk-brand-text) !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      padding: 0 14px !important;
      height: 38px !important;
      border-radius: 8px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      cursor: pointer;
      transition: all 150ms ease !important;
    }
    .ibk-btn-outline-brand:hover {
      background: var(--ibk-brand-btn-bg) !important;
      border-color: var(--ibk-brand-btn-bg) !important;
      color: #FFFFFF !important;
    }
    #modalImportCsvPembelian .modal-dialog {
      max-width: min(1360px, 95vw);
    }
    #modalImportCsvPembelian .modal-content {
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      color: var(--ibk-text);
      border-radius: 14px;
      overflow: hidden;
    }
    #modalImportCsvPembelian .modal-header {
      border-bottom: 1px solid var(--ibk-border);
      padding: 16px 22px;
    }
    #modalImportCsvPembelian .modal-footer {
      border-top: 1px solid var(--ibk-border);
      padding: 14px 22px;
    }
    .csv-dropzone {
      border: 2px dashed var(--ibk-border);
      background: var(--ibk-input-bg);
      border-radius: 12px;
      padding: 28px 20px;
      text-align: center;
      cursor: pointer;
      transition: border-color 160ms ease, background-color 160ms ease;
    }
    .csv-dropzone:hover,
    .csv-dropzone.is-dragover {
      border-color: var(--ibk-brand);
      background: var(--ibk-brand-soft);
    }
    .csv-guide-box {
      background: var(--ibk-input-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 10px;
      padding: 14px 16px;
      font-size: 12.5px;
      color: var(--ibk-text-muted);
    }
    .csv-guide-box code {
      color: var(--ibk-brand-text);
      background: var(--ibk-brand-soft);
      padding: 1px 5px;
      border-radius: 4px;
      font-size: 11.5px;
    }
    .csv-kpi-mini {
      background: var(--ibk-input-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 10px;
      padding: 12px 14px;
    }
    .csv-kpi-mini-label {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--ibk-text-muted);
      font-weight: 700;
    }
    .csv-kpi-mini-val {
      font-size: 17px;
      font-weight: 700;
      color: var(--ibk-text);
      margin-top: 2px;
      font-variant-numeric: tabular-nums;
    }
    .csv-budget-chip {
      background: var(--ibk-input-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 12.5px;
    }
    .csv-preview-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12.5px;
    }
    .csv-preview-table thead th {
      position: sticky;
      top: 0;
      z-index: 2;
      background: var(--ibk-th-bg);
      color: var(--ibk-th-text);
      border-bottom: 1px solid var(--ibk-border);
      padding: 9px 10px;
      font-size: 11px;
      text-transform: uppercase;
      white-space: nowrap;
    }
    .csv-preview-table tbody td {
      padding: 9px 10px;
      border-bottom: 1px solid var(--ibk-td-border);
      color: var(--ibk-text);
      vertical-align: top;
    }
    .csv-row-error td {
      background: var(--ibk-danger-soft);
    }
    .csv-badge-valid {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      background: var(--ibk-success-soft);
      color: var(--ibk-success);
      border: 1px solid var(--ibk-success-border);
    }
    .csv-badge-error {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      background: var(--ibk-danger-soft);
      color: var(--ibk-danger);
      border: 1px solid var(--ibk-danger-border);
    }
    body.theme-light #modalImportCsvPembelian .btn-close,
    html.theme-light #modalImportCsvPembelian .btn-close {
      filter: none;
    }
    html:not(.theme-light) #modalImportCsvPembelian .btn-close {
      filter: invert(1) grayscale(100%) brightness(200%);
    }
    #modalImportCsvPembelian .d-none {
      display: none !important;
    }
    @keyframes csvBtnSpin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    .csv-spin-icon {
      display: inline-block;
      width: 15px;
      height: 15px;
      font-size: 15px;
      line-height: 15px;
      animation: csvBtnSpin 0.8s linear infinite;
      flex-shrink: 0;
    }
    #modalImportCsvPembelian button:disabled {
      opacity: 0.45 !important;
      cursor: not-allowed !important;
      box-shadow: none !important;
    }
    .csv-row-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 7px;
      border: 1px solid var(--ibk-border);
      background: var(--ibk-surface);
      color: var(--ibk-text-muted);
      cursor: pointer;
      transition: all 140ms ease;
    }
    .csv-row-btn:hover {
      border-color: var(--ibk-brand);
      color: var(--ibk-brand);
      background: var(--ibk-brand-soft);
    }
    .csv-row-btn.danger:hover {
      border-color: var(--ibk-danger);
      color: var(--ibk-danger);
      background: var(--ibk-danger-soft);
    }
    .csv-row-btn.success {
      border-color: var(--ibk-success-border);
      color: var(--ibk-success);
      background: var(--ibk-success-soft);
    }
    .csv-inline-input,
    .csv-inline-select {
      width: 100%;
      min-width: 90px;
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-input-border);
      color: var(--ibk-text);
      border-radius: 6px;
      padding: 4px 7px;
      font-size: 12px;
    }
    .csv-inline-input:focus,
    .csv-inline-select:focus {
      outline: none;
      border-color: var(--ibk-brand);
    }
    .csv-edit-card-row td {
      padding: 14px 16px !important;
      background: var(--ibk-surface-hover) !important;
      border-bottom: 2px solid var(--ibk-brand-border) !important;
    }
    .csv-edit-card-label {
      display: block;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: var(--ibk-text-muted);
      margin-bottom: 4px;
    }
    .csv-edit-card-row textarea.csv-inline-input {
      resize: vertical;
      min-height: 54px;
      line-height: 1.45;
      padding: 7px 10px;
      font-size: 13px;
    }
    .csv-edit-card-row .csv-inline-input,
    .csv-edit-card-row .csv-inline-select {
      padding: 6px 10px;
      font-size: 12.5px;
    }
    .csv-bulk-btn {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 5px 11px;
      border-radius: 7px;
      font-size: 11.5px;
      font-weight: 600;
      border: 1px solid var(--ibk-danger-border);
      background: var(--ibk-surface);
      color: var(--ibk-danger);
      cursor: pointer;
      white-space: nowrap;
      transition: all 140ms ease;
    }
    .csv-bulk-btn:hover {
      background: var(--ibk-danger);
      color: #FFFFFF;
      border-color: var(--ibk-danger);
    }
  </style>
@endsection

@section('content')
<div class="page-content">
  <div class="container-fluid">
    <div class="vendor-page-wrapper">

      <!-- 1. Header & Quick Actions -->
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <span>Daftar Pembelian &mdash; {{ $vendor->nama_vendor }}</span>
          </h1>
          <div class="ibk-page-subtitle">Riwayat nota transaksi, status jatuh tempo, dan pelunasan tagihan supplier</div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <a href="{{ route('vendor.list') }}" class="ibk-btn-back" title="Kembali ke Daftar Vendor">
            <i class="ri-arrow-left-line"></i>
            <span>Daftar Vendor</span>
          </a>
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
          @if (Auth::check() && Auth::user()->isPemilikOrDev())
            <button type="button" class="ibk-btn-outline-brand" data-bs-toggle="modal" data-bs-target="#modalImportCsvPembelian" id="btnOpenImportCsv" aria-label="Import Excel atau CSV Pembelian">
              <i class="ri-file-excel-2-line fs-16" aria-hidden="true"></i>
              <span>Import Excel</span>
            </button>
          @endif
          <a href="{{ route('pembelian.add', ['uid' => $vendor->id]) }}" class="ibk-btn-primary" aria-label="Tambah Pembelian Baru">
            <i class="ri-add-line fs-16" aria-hidden="true"></i>
            <span>Tambah Pembelian</span>
          </a>
        </div>
      </div>

      {{-- Flash Messages --}}
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert" style="background: var(--ibk-success-soft); border: 1px solid var(--ibk-success-border); color: var(--ibk-success); border-radius: 8px;">
          <i class="ri-checkbox-circle-fill fs-18 me-2"></i>
          <div class="flex-grow-1 fs-13 fw-medium">{{ session('success') }}</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert" style="background: var(--ibk-danger-soft); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger); border-radius: 8px;">
          <i class="ri-error-warning-fill fs-18 me-2"></i>
          <div class="flex-grow-1 fs-13 fw-medium">{{ session('error') }}</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      <!-- 2. Summary KPI Cards (§12.4) -->
      <div class="row g-3 mb-4">
        <!-- KPI 1: Total Pembelian -->
        <div class="col-xl-3 col-md-6">
          <div class="ibk-kpi-card">
            <div>
              <div class="kpi-title">Total Pembelian</div>
              <h4 class="kpi-amount num" aria-label="Total Pembelian: Rp {{ number_format($totalTagihan, 0, ',', '.') }}">
                Rp {{ number_format($totalTagihan, 0, ',', '.') }}
              </h4>
            </div>
            <div class="kpi-icon-box icon-box-amber" aria-hidden="true">
              <i class="ri-file-list-3-line"></i>
            </div>
          </div>
        </div>

        <!-- KPI 2: Total Terbayar -->
        <div class="col-xl-3 col-md-6">
          <div class="ibk-kpi-card">
            <div>
              <div class="kpi-title">Total Terbayar</div>
              <h4 class="kpi-amount num" style="color: var(--ibk-success);" aria-label="Total Terbayar: Rp {{ number_format($totalTerbayar, 0, ',', '.') }}">
                Rp {{ number_format($totalTerbayar, 0, ',', '.') }}
              </h4>
            </div>
            <div class="kpi-icon-box icon-box-emerald" aria-hidden="true">
              <i class="ri-checkbox-circle-line"></i>
            </div>
          </div>
        </div>

        <!-- KPI 3: Sisa Belum Dibayar -->
        <div class="col-xl-3 col-md-6">
          <div class="ibk-kpi-card">
            <div>
              <div class="kpi-title">Sisa Belum Dibayar</div>
              <h4 class="kpi-amount num" style="color: {{ $totalSisa > 0 ? 'var(--ibk-danger)' : 'var(--ibk-text-muted)' }};" aria-label="Sisa Belum Dibayar: Rp {{ number_format($totalSisa, 0, ',', '.') }}">
                Rp {{ number_format($totalSisa, 0, ',', '.') }}
              </h4>
            </div>
            <div class="kpi-icon-box icon-box-rose" aria-hidden="true">
              <i class="ri-error-warning-line"></i>
            </div>
          </div>
        </div>

        <!-- KPI 4: Sisa Duit Kas -->
        <div class="col-xl-3 col-md-6">
          <div class="ibk-kpi-card">
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <div class="kpi-title mb-0">Sisa Duit Kas</div>
                @if(($sisaKas ?? 0) < 0)
                  <span class="badge py-0.5 px-2 fs-10 fw-semibold" style="background: var(--ibk-danger-soft); color: var(--ibk-danger); border: 1px solid var(--ibk-danger-border);">Minus</span>
                @else
                  <span class="badge py-0.5 px-2 fs-10 fw-semibold" style="background: var(--ibk-success-soft); color: var(--ibk-success); border: 1px solid var(--ibk-success-border);">Tersedia</span>
                @endif
              </div>
              <h4 class="kpi-amount num" style="color: {{ ($sisaKas ?? 0) >= 0 ? 'var(--ibk-success)' : 'var(--ibk-danger)' }};">
                @if(($sisaKas ?? 0) < 0)
                  -Rp {{ number_format(abs($sisaKas ?? 0), 0, ',', '.') }}
                @else
                  Rp {{ number_format($sisaKas ?? 0, 0, ',', '.') }}
                @endif
              </h4>
            </div>
            <div class="kpi-icon-box {{ ($sisaKas ?? 0) >= 0 ? 'icon-box-emerald' : 'icon-box-rose' }}" aria-hidden="true">
              <i class="ri-wallet-3-line"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Table Section: Riwayat Transaksi Pembelian -->
      <div class="ibk-card" id="cardDaftarPembelian">
        <!-- Card Header: Title on Top -->
        <div class="ibk-card-header">
          <div class="d-flex align-items-center gap-2">
            <div class="ibk-card-title">
              <i class="ri-history-line"></i>
              <span>Riwayat Transaksi &mdash; {{ $vendor->nama_vendor }}</span>
            </div>
            <span class="badge-count-pill" id="pembelianCountBadge">{{ count($pembelian) }} Nota</span>
          </div>
        </div>

        <!-- Card Toolbar: Search Bar on LEFT, Filters on RIGHT -->
        <div class="ibk-card-toolbar">
          <!-- Left: Search Box -->
          <div class="tokabe-search-wrapper">
            <i class="ri-search-line tokabe-search-icon"></i>
            <input type="text" id="searchPembelianInput" class="form-control tokabe-search-input" placeholder="Cari invoice, tanggal, barang, vendor, status, nominal...">
            <button type="button" id="clearPembelianSearch" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-muted p-0 me-2 d-none" style="text-decoration: none;" title="Hapus pencarian">
              <i class="ri-close-line fs-14"></i>
            </button>
          </div>

          <!-- Right: Filters & Actions -->
          <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
            <!-- Filter Status Pembayaran -->
            <select id="filterStatusPembelian" class="form-select form-select-tokabe" style="width: 170px;" title="Filter status tagihan">
              <option value="all">Semua Status</option>
              <option value="Lunas">Hanya Lunas</option>
              <option value="Belum Lunas">Hanya Belum Lunas</option>
              <option value="Pending">Hanya Pending</option>
            </select>

            <!-- Filter Status Akses Edit -->
            <select id="filterAksesPembelian" class="form-select form-select-tokabe" style="width: 170px;" title="Filter status akses edit">
              <option value="all">Semua Akses</option>
              <option value="Unlock">Akses Terbuka</option>
              <option value="Lock">Akses Terkunci</option>
            </select>

            <!-- Urutan / Sort Filter -->
            <select id="sortPembelianSelect" class="form-select form-select-tokabe" style="width: 210px;" title="Urutkan data nota">
              <option value="terbaru" selected>Terbaru (Default)</option>
              <option value="sisa_desc">Sisa Belum Dibayar (Tertinggi)</option>
              <option value="total_desc">Total Pembelian (Tertinggi)</option>
            </select>

            <button type="button" class="btn btn-reset-filter" id="btnResetPembelianFilter" title="Reset filter" onclick="resetPembelianFilters()">
              <i class="ri-refresh-line fs-15"></i>
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table align-middle mb-0 tokabe-table" id="pembelianTable" aria-label="Tabel Riwayat Pembelian">
            <thead>
              <tr>
                <th scope="col" class="text-center" style="width: 50px;">NO.</th>
                <th scope="col">NO. INVOICE</th>
                <th scope="col" class="text-center">TGL PEMBELIAN</th>
                <th scope="col" class="text-center">TGL JTO</th>
                <th scope="col" class="text-center">STATUS BAYAR</th>
                <th scope="col" class="text-center" style="width: 120px;">AKSES EDIT</th>
                <th scope="col" style="min-width: 320px;">DESKRIPSI</th>
                <th scope="col" class="text-end">TOTAL (RP)</th>
                <th scope="col" class="text-end">TERBAYAR (RP)</th>
                <th scope="col" class="text-end">SISA (RP)</th>
                <th scope="col" class="text-center" style="width: 70px;">AKSI</th>
              </tr>
            </thead>
            <tbody id="pembelianTableBody">
              @forelse ($pembelian as $item)
                @php
                  $roleUser   = Auth::user()->role ?? '';
                  $isOwner    = Auth::check() && Auth::user()->isPemilikOrDev();
                  $isAdmin    = $roleUser === 'Admin';
                  $isUnlocked = $item->approval === 'Unlock';
                  $canManage  = !$isAdmin || $isUnlocked;

                  // Kontak Owner
                  $waOwner1 = '628116029999';
                  $waOwner2 = '628116179999';
                  $waOwnerLunas1 = '628116179999';
                  $waOwnerLunas2 = '628116029999';

                  // Pesan Request Unlock ke Owner via WhatsApp
                  $pesanUnlock = urlencode("Halo, saya ingin meminta approval untuk membuka akses riwayat pembelian *#{$item->nomor_inv}* dari vendor *{$vendor->nama_vendor}*. Mohon untuk segera ditinjau.

Klik tautan berikut untuk membuka halaman persetujuan:
" . url("/pembelian-approval/{$item->id}"));

                  // Pesan Request Pelunasan Pembelian ke Owner via WhatsApp
                  $pesanLunas = urlencode("Halo, saya ingin Request perubahan status pelunasan untuk nota pembelian *#{$item->nomor_inv}* dari vendor *{$vendor->nama_vendor}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman ubah status pelunasan:\n" . url("/pembelian-pelunasan/{$item->id}"));
                  $tglStr = optional($item->tanggal)->translatedFormat('d M Y') . ' ' . optional($item->tanggal)->format('Y-m-d d/m/Y');
                  $jtoStr = optional($item->effective_tanggal_jto)->translatedFormat('d M Y') . ' ' . optional($item->effective_tanggal_jto)->format('Y-m-d d/m/Y');
                  $deskripsiItems = ($item->pembelian_barang ?? collect())
                      ->pluck('deskripsi')
                      ->map(fn($d) => trim((string) $d))
                      ->filter()
                      ->values();
                  $totalDeskripsiItems = $deskripsiItems->count();
                  $barangStr = $deskripsiItems->implode(' ');
                  $aksesStr = $isUnlocked ? 'terbuka unlock' : 'terkunci lock';
                  $nominalStr = implode(' ', [
                      (string) (int) $item->jumlah_harga,
                      number_format((float) $item->jumlah_harga, 0, ',', '.'),
                      (string) (int) $item->terbayar,
                      number_format((float) $item->terbayar, 0, ',', '.'),
                      (string) (int) $item->sisa,
                      number_format((float) $item->sisa, 0, ',', '.'),
                  ]);
                  $searchHaystack = strtolower(trim(implode(' ', [
                      $item->nomor_inv ?? '',
                      $tglStr,
                      $jtoStr,
                      $barangStr,
                      $vendor->nama_vendor ?? '',
                      $item->status ?? '',
                      $aksesStr,
                      $nominalStr,
                  ])));
                @endphp
                <tr class="pembelian-row"
                    data-inv="{{ strtolower($item->nomor_inv) }}"
                    data-search="{{ $searchHaystack }}"
                    data-status="{{ $item->status }}"
                    data-akses="{{ $item->approval ?? 'Lock' }}"
                    data-total="{{ (float) $item->jumlah_harga }}"
                    data-sisa="{{ (float) $item->sisa }}"
                    data-tanggal="{{ $item->tanggal ? strtotime($item->tanggal) : 0 }}">
                  <td class="text-center row-number num text-muted" style="font-size: 13px;">{{ $loop->iteration }}</td>
                  <td>
                    <span class="tokabe-inv-text fw-bold text-white">{{ $item->nomor_inv }}</span>
                  </td>
                  <td class="text-center text-muted" style="font-size: 12.5px;">
                    {{ optional($item->tanggal)->translatedFormat('d M Y') }}
                  </td>
                  <td class="text-center text-muted" style="font-size: 12.5px;">
                    {{ optional($item->effective_tanggal_jto)->translatedFormat('d M Y') ?: '-' }}
                  </td>
                  <td class="text-center">
                    @if($item->status === 'Lunas')
                      <span class="badge-status-lunas">
                        <i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i>
                        <span>Lunas</span>
                      </span>
                    @elseif($item->status === 'Pending')
                      <span class="badge-status-waiting">
                        <i class="ri-hourglass-fill fs-13" aria-hidden="true"></i>
                        <span>Pending</span>
                      </span>
                    @else
                      <span class="badge-status-pending">
                        <i class="ri-time-fill fs-13" aria-hidden="true"></i>
                        <span>Belum Lunas</span>
                      </span>
                    @endif
                  </td>
                  <td class="text-center">
                    @if($isUnlocked)
                      <span class="badge-access-unlocked" title="Akses edit terbuka">
                        <i class="ri-lock-unlock-fill fs-13" aria-hidden="true"></i>
                        <span>Terbuka</span>
                      </span>
                    @else
                      <span class="badge-access-locked" title="Akses edit terkunci">
                        <i class="ri-lock-2-fill fs-13 text-danger" aria-hidden="true"></i>
                        <span>Terkunci</span>
                      </span>
                    @endif
                  </td>
                  <td>
                    <div class="tokabe-desc-wrap">
                      @if($totalDeskripsiItems === 0)
                        <span class="text-muted fs-12">-</span>
                      @else
                        @foreach($deskripsiItems->take(2) as $descText)
                          <div class="tokabe-desc-item" title="{{ $descText }}">- {{ $descText }}</div>
                        @endforeach

                        @if($totalDeskripsiItems > 2)
                          <div class="tokabe-desc-extra" style="display: none;">
                            @foreach($deskripsiItems->slice(2) as $descText)
                              <div class="tokabe-desc-item" title="{{ $descText }}">- {{ $descText }}</div>
                            @endforeach
                          </div>
                          <div class="tokabe-desc-action-wrap">
                            <span class="tokabe-desc-more" role="button" title="Klik untuk melebarkan rincian">+ {{ $totalDeskripsiItems - 2 }} item lagi</span>
                            <span class="tokabe-desc-less" role="button" title="Klik untuk mengecilkan" style="display: none;"><i class="las la-angle-up"></i> Sembunyikan</span>
                          </div>
                        @endif
                      @endif
                    </div>
                  </td>
                  <td class="text-end tokabe-cell-nominal num">
                    {{ number_format($item->jumlah_harga, 0, ',', '.') }}
                  </td>
                  <td class="text-end num tokabe-amount-terbayar">
                    {{ number_format($item->terbayar, 0, ',', '.') }}
                  </td>
                  <td class="text-end num {{ $item->sisa > 0 ? 'tokabe-amount-sisa-unpaid' : 'tokabe-amount-sisa-zero' }}">
                    {{ number_format($item->sisa, 0, ',', '.') }}
                  </td>
                  <td class="text-center">
                    <div class="dropdown">
                      <button class="btn btn-action-ghost" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu Aksi Invoice {{ $item->nomor_inv }}">
                        <i class="ri-more-fill fs-16" aria-hidden="true"></i>
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end">
                        {{-- Menu Edit --}}
                        @if($canManage)
                          <li>
                            <a class="dropdown-item" href="{{ route('pembelian.edit', ['uid' => $item->id]) }}">
                              <i class="ri-edit-line fs-15 text-warning" aria-hidden="true"></i>
                              <span>Edit Pembelian</span>
                            </a>
                          </li>
                        @else
                          <li>
                            <span class="dropdown-item text-muted" style="cursor: not-allowed; opacity: 0.6;">
                              <i class="ri-lock-line fs-15 text-warning" aria-hidden="true"></i>
                              <span>Edit Terkunci</span>
                            </span>
                          </li>
                        @endif

                        {{-- ADMIN: Request Unlock via WA jika status masih Terkunci --}}
                        @if($isAdmin && !$isUnlocked)
                          <li>
                            <a class="dropdown-item dropdown-item-unlock fw-semibold" href="https://wa.me/{{ $waOwner1 }}?text={{ $pesanUnlock }}" target="_blank" rel="noopener">
                              <i class="lab la-whatsapp fs-16" aria-hidden="true"></i>
                              <span>Request Unlock (Owner 1)</span>
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item dropdown-item-unlock fw-semibold" href="https://wa.me/{{ $waOwner2 }}?text={{ $pesanUnlock }}" target="_blank" rel="noopener">
                              <i class="lab la-whatsapp fs-16" aria-hidden="true"></i>
                              <span>Request Unlock (Owner 2)</span>
                            </a>
                          </li>
                        @endif

                        {{-- OWNER: Lock & Unlock langsung --}}
                        @if($isOwner)
                          @if($isUnlocked)
                            <li>
                              <a class="dropdown-item" href="{{ route('pembelian.lock', $item->id) }}">
                                <i class="ri-lock-line fs-15 text-warning" aria-hidden="true"></i>
                                <span>Kunci Kembali (Lock)</span>
                              </a>
                            </li>
                          @else
                            <li>
                              <form action="{{ route('pembelian.unlock', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-success">
                                  <i class="ri-lock-unlock-line fs-15 text-success" aria-hidden="true"></i>
                                  <span>Buka Kunci (Unlock)</span>
                                </button>
                              </form>
                            </li>
                            <li>
                              <a class="dropdown-item" href="{{ route('pembelian.approval.page', $item->id) }}">
                                <i class="ri-shield-check-line fs-15 text-warning" aria-hidden="true"></i>
                                <span>Halaman Approval</span>
                              </a>
                            </li>
                          @endif
                        @endif

                        {{-- ADMIN: Request Pelunasan via WA jika status belum Lunas --}}
                        @if($isAdmin && $item->status !== 'Lunas')
                          <li>
                            <a class="dropdown-item dropdown-item-lunas fw-semibold" href="https://wa.me/{{ $waOwnerLunas1 }}?text={{ $pesanLunas }}" target="_blank" rel="noopener">
                              <i class="lab la-whatsapp fs-16" aria-hidden="true"></i>
                              <span>Request Pelunasan (Owner 1)</span>
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item dropdown-item-lunas fw-semibold" href="https://wa.me/{{ $waOwnerLunas2 }}?text={{ $pesanLunas }}" target="_blank" rel="noopener">
                              <i class="lab la-whatsapp fs-16" aria-hidden="true"></i>
                              <span>Request Pelunasan (Owner 2)</span>
                            </a>
                          </li>
                        @endif

                        {{-- OWNER: Lunasi Nota langsung (jika belum lunas) --}}
                        @if($isOwner && $item->status !== 'Lunas')
                          <li>
                            <a class="dropdown-item" href="{{ route('pembelian.lunas', ['uid' => $item->id]) }}" onclick="return confirm('Apakah Anda yakin ingin melunasi pembelian ini?')">
                              <i class="ri-check-line fs-15 text-success" aria-hidden="true"></i>
                              <span>Lunasi Nota</span>
                            </a>
                          </li>
                        @endif

                        {{-- Hapus (hanya jika memiliki hak kelola) --}}
                        @if($canManage)
                          <li class="dropdown-divider"></li>
                          <li>
                            <form action="{{ route('pembelian.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembelian ini?')">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="dropdown-item dropdown-item--danger">
                                <i class="ri-delete-bin-line fs-15 text-danger" aria-hidden="true"></i>
                                <span>Hapus Nota</span>
                              </button>
                            </form>
                          </li>
                        @endif
                      </ul>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="11" class="text-center py-5 text-muted">
                    <i class="ri-inbox-line fs-32 d-block mb-2 text-secondary" aria-hidden="true"></i>
                    <span class="fs-14">Belum ada transaksi pembelian untuk vendor ini.</span>
                  </td>
                </tr>
              @endforelse
              <tr id="noPembelianFoundRow" class="d-none">
                <td colspan="11" class="text-center py-5 text-muted">
                  <i class="ri-search-eye-line fs-28 d-block mb-2 text-secondary"></i>
                  <span class="fs-13">Tidak ada nota pembelian yang cocok dengan filter ini.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

@if (Auth::check() && Auth::user()->isPemilikOrDev())
<!-- Modal 2 Tahap: Import CSV Pembelian Vendor -->
<div class="modal fade" id="modalImportCsvPembelian" tabindex="-1" aria-labelledby="modalImportCsvLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="modalImportCsvLabel">
            <i class="ri-file-excel-2-line" style="color: var(--ibk-brand);"></i>
            <span>Import Excel Pembelian &mdash; {{ $vendor->nama_vendor }}</span>
          </h5>
          <div class="fs-12 mt-1" style="color: var(--ibk-text-muted);" id="csvStepSubtitle">
            Tahap 1 dari 2: Unduh template, isi data, lalu upload untuk validasi &amp; preview.
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body p-4">
        {{-- TAHAP 1: UPLOAD --}}
        <div id="csvStepUpload">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="fs-13 fw-semibold" style="color: var(--ibk-text);">
              <i class="ri-download-2-line me-1" style="color: var(--ibk-brand);"></i>
              Unduh template Excel (<code>.xlsx</code>) lengkap dengan tabel rapi, dropdown <code>nama_budget</code> &amp; <code>status</code>, serta subtotal otomatis.
            </div>
            <a href="{{ route('pembelian.import.template', ['uid' => $vendor->id]) }}" download class="ibk-btn-outline-brand text-decoration-none" id="btnDownloadTemplateExcel">
              <i class="ri-file-excel-2-line fs-15"></i>
              <span>Download Template Excel</span>
            </a>
          </div>

          <input type="file" id="csvFileInput" accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv" class="d-none">
          <label for="csvFileInput" class="csv-dropzone d-block w-100 mb-3" id="csvDropzone" tabindex="0" aria-label="Pilih atau tarik file Excel atau CSV ke sini">
            <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 38px; color: var(--ibk-brand);"></i>
            <div class="fw-semibold fs-14" style="color: var(--ibk-text);" id="csvDropzoneTitle">
              Tarik &amp; lepas file .xlsx / .csv ke sini, atau klik untuk memilih file
            </div>
            <div class="fs-12 mt-1" style="color: var(--ibk-text-muted);" id="csvDropzoneSub">
              Maksimal 5 MB &bull; Mendukung Excel (<code>.xlsx</code>, <code>.xls</code>) maupun <code>.csv</code>
            </div>
          </label>

          <div id="csvUploadError" class="alert d-none mb-3" style="background: var(--ibk-danger-soft); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger); border-radius: 10px;"></div>

          <div class="csv-guide-box">
            <div class="fw-bold mb-2" style="color: var(--ibk-text);">
              <i class="ri-information-line me-1" style="color: var(--ibk-brand);"></i> Isi 3 Sheet di Dalam Template Excel
            </div>
            <ul class="mb-0 ps-3" style="line-height: 1.65;">
              <li><strong>Input Pembelian:</strong> Tabel input utama mulai baris 4 dengan dropdown <code>nama_budget</code>, dropdown <code>status</code>, dan kolom subtotal otomatis.</li>
              <li><strong>Daftar Budget:</strong> Daftar referensi seluruh budget aktif &amp; sisa anggarannya (budget yang pernah dipakai vendor ini berada di atas).</li>
              <li><strong>Panduan:</strong> Penjelasan singkat aturan tiap kolom (wajib hapus baris contoh <code>CONTOH-INV-...</code> sebelum upload).</li>
              <li>Import bersifat <strong>All-or-Nothing</strong> (1 baris error/duplikat akan menonaktifkan tombol simpan).</li>
            </ul>
          </div>
        </div>

        {{-- TAHAP 2: PREVIEW & VALIDASI --}}
        <div id="csvStepPreview" class="d-none">
          <div id="csvPreviewBanner" class="alert d-flex align-items-center gap-2 mb-3" style="border-radius: 10px;"></div>

          <div class="row g-2 mb-3" id="csvSummaryGrid">
            <div class="col-6 col-md-3">
              <div class="csv-kpi-mini">
                <div class="csv-kpi-mini-label">Jumlah Transaksi</div>
                <div class="csv-kpi-mini-val" id="csvSumTrx">0</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="csv-kpi-mini">
                <div class="csv-kpi-mini-label">Total Baris Item</div>
                <div class="csv-kpi-mini-val" id="csvSumItems">0</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="csv-kpi-mini">
                <div class="csv-kpi-mini-label">Total Tagihan</div>
                <div class="csv-kpi-mini-val" id="csvSumTotal" style="color: var(--ibk-brand-text);">Rp 0</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="csv-kpi-mini">
                <div class="csv-kpi-mini-label">Error / Duplikat</div>
                <div class="csv-kpi-mini-val" id="csvSumErrors">0</div>
              </div>
            </div>
          </div>

          <div id="csvBudgetImpactsWrap" class="mb-3 d-none">
            <div class="fs-12 fw-bold text-uppercase mb-2" style="color: var(--ibk-text-muted); letter-spacing: 0.04em;">
              <i class="ri-wallet-3-line me-1"></i> Dampak Potongan per Budget
            </div>
            <div class="row g-2" id="csvBudgetImpactsGrid"></div>
          </div>

          <div id="csvHeaderErrorsWrap" class="alert d-none mb-3" style="background: var(--ibk-danger-soft); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger); border-radius: 10px;"></div>

          <div class="table-responsive rounded" style="max-height: 360px; border: 1px solid var(--ibk-border);">
            <table class="csv-preview-table">
              <thead>
                <tr>
                  <th class="text-center" style="width: 56px;">Baris</th>
                  <th class="text-center" style="width: 96px;">Status Validasi</th>
                  <th>No. Invoice</th>
                  <th>Tanggal</th>
                  <th>Budget</th>
                  <th>Status</th>
                  <th>Item &amp; Qty</th>
                  <th class="text-end">Subtotal</th>
                  <th>Catatan / Error</th>
                  <th class="text-center" style="width: 82px;">Aksi</th>
                </tr>
              </thead>
              <tbody id="csvPreviewBody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="fs-12" style="color: var(--ibk-text-muted);" id="csvFooterFileInfo">
          Belum ada file dipilih.
        </div>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="ibk-btn-back d-none" id="btnCsvBackToUpload">
            <i class="ri-arrow-left-line"></i> <span>Ganti File</span>
          </button>
          <button type="button" class="ibk-btn-back" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="ibk-btn-primary" id="btnCsvDoPreview" disabled>
            <i class="ri-search-eye-line fs-15"></i> <span>Validasi &amp; Preview</span>
          </button>
          <button type="button" class="ibk-btn-primary d-none" id="btnCsvConfirmImport" disabled>
            <i class="ri-check-double-line fs-15"></i> <span>Konfirmasi &amp; Simpan Import</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
@endif
@endsection

@section('plugins')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script>
  // ==========================================
  // Inisialisasi Tema (Dark / Light Mode)
  // ==========================================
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

  // ==========================================
  // Filter & Pencarian Live Tabel Pembelian
  // ==========================================
  const searchInput = document.getElementById('searchPembelianInput');
  const statusSelect = document.getElementById('filterStatusPembelian');
  const aksesSelect = document.getElementById('filterAksesPembelian');
  const sortSelect = document.getElementById('sortPembelianSelect');
  const clearBtn = document.getElementById('clearPembelianSearch');

  function applyPembelianFilterAndSort() {
    const tableBody = document.getElementById('pembelianTableBody');
    const noFoundRow = document.getElementById('noPembelianFoundRow');
    const badgeCount = document.getElementById('pembelianCountBadge');
    const totalNum = document.getElementById('pembelianTotalCountNum');

    if (!tableBody) return;

    const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const statusFilter = statusSelect ? statusSelect.value : 'all';
    const aksesFilter = aksesSelect ? aksesSelect.value : 'all';
    const sortBy = sortSelect ? sortSelect.value : 'terbaru';

    if (clearBtn) {
      clearBtn.classList.toggle('d-none', searchTerm === '');
    }

    const rows = Array.from(tableBody.querySelectorAll('tr.pembelian-row'));

    let visibleCount = 0;
    const searchDigits = searchTerm.replace(/\./g, '');
    rows.forEach(row => {
      const searchBlob = (row.dataset.search || row.dataset.inv || '').toLowerCase();
      const status = row.dataset.status || '';
      const akses = row.dataset.akses || '';

      const matchSearch = searchTerm === ''
        || searchBlob.includes(searchTerm)
        || (searchDigits !== '' && searchBlob.includes(searchDigits));
      const matchStatus = statusFilter === 'all' || status === statusFilter;
      const matchAkses = aksesFilter === 'all' || akses === aksesFilter;

      const isVisible = matchSearch && matchStatus && matchAkses;
      row.style.display = isVisible ? '' : 'none';
      if (isVisible) visibleCount++;
    });

    // Pengurutan baris tabel
    rows.sort((a, b) => {
      const totalA = parseFloat(a.dataset.total || '0');
      const totalB = parseFloat(b.dataset.total || '0');
      const sisaA = parseFloat(a.dataset.sisa || '0');
      const sisaB = parseFloat(b.dataset.sisa || '0');
      const tglA = parseInt(a.dataset.tanggal || '0');
      const tglB = parseInt(b.dataset.tanggal || '0');

      if (sortBy === 'terbaru') {
        return tglB - tglA;
      } else if (sortBy === 'sisa_desc') {
        return sisaB - sisaA;
      } else if (sortBy === 'total_desc') {
        return totalB - totalA;
      }
      return 0;
    });

    let rowNum = 1;
    rows.forEach(row => {
      tableBody.appendChild(row);
      if (row.style.display !== 'none') {
        const numCell = row.querySelector('.row-number');
        if (numCell) numCell.textContent = rowNum++;
      }
    });

    if (noFoundRow) {
      noFoundRow.classList.toggle('d-none', visibleCount > 0);
      tableBody.appendChild(noFoundRow);
    }

    if (badgeCount) {
      badgeCount.textContent = `${visibleCount} Nota`;
    }
    if (totalNum) {
      totalNum.textContent = visibleCount;
    }
  }

  function resetPembelianFilters() {
    if (searchInput) searchInput.value = '';
    if (statusSelect) statusSelect.value = 'all';
    if (aksesSelect) aksesSelect.value = 'all';
    if (sortSelect) sortSelect.value = 'terbaru';
    applyPembelianFilterAndSort();
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyPembelianFilterAndSort);
  }
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (searchInput) {
        searchInput.value = '';
        applyPembelianFilterAndSort();
        searchInput.focus();
      }
    });
  }
  if (statusSelect) {
    statusSelect.addEventListener('change', applyPembelianFilterAndSort);
  }
  if (aksesSelect) {
    aksesSelect.addEventListener('change', applyPembelianFilterAndSort);
  }
  if (sortSelect) {
    sortSelect.addEventListener('change', applyPembelianFilterAndSort);
  }

  function togglePembelianDesc(element) {
    var tr = $(element).closest('tr');
    if (!tr.length) return;

    var extraSections = tr.find('.tokabe-desc-extra');
    if (!extraSections.length) return;

    var isExpanded = tr.hasClass('expanded');
    var moreBtns = tr.find('.tokabe-desc-more');
    var lessBtns = tr.find('.tokabe-desc-less');

    if (isExpanded) {
      tr.removeClass('expanded shown');
      extraSections.stop(true, false).slideUp(180);
      lessBtns.hide();
      moreBtns.show();
    } else {
      tr.addClass('expanded shown');
      extraSections.stop(true, false).slideDown(200);
      moreBtns.hide();
      lessBtns.show();
    }
  }

  $(document).ready(function() {
    initPageTheme();
    applyPembelianFilterAndSort();

    $(document).on('click', '.tokabe-desc-more, .tokabe-desc-less', function(e) {
      e.stopPropagation();
      togglePembelianDesc(this);
    });

    $(document).on('click', '#pembelianTableBody tr.pembelian-row', function(e) {
      if ($(e.target).closest('a, button, select, input, textarea, .dropdown, .dropdown-menu').length) {
        return;
      }
      if (window.getSelection && window.getSelection().toString().length > 0) {
        return;
      }
      togglePembelianDesc(this);
    });

    @if (Auth::check() && Auth::user()->isPemilikOrDev())
    // ==========================================
    // Import Excel / CSV Pembelian Vendor (2 Tahap + Inline Edit/Hapus)
    // ==========================================
    var csvSelectedFile = null;
    var csvCanImport = false;
    var csvRows = [];
    var csvBudgets = [];
    var csvSourceType = 'xlsx';
    var csvFileName = 'import.xlsx';
    var csvHasInlineChanges = false;
    var csvEditingIdx = null;
    var csvPreviewUrl = @json(route('pembelian.import.preview', ['uid' => $vendor->id]));
    var csvStoreUrl = @json(route('pembelian.import.store', ['uid' => $vendor->id]));
    var csrfToken = @json(csrf_token());

    function escCsv(str) {
      return String(str === null || str === undefined ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function fmtRp(num) {
      var n = Math.round(Number(num) || 0);
      var sign = n < 0 ? '-' : '';
      return sign + 'Rp ' + Math.abs(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function resetCsvModal() {
      csvSelectedFile = null;
      csvCanImport = false;
      csvRows = [];
      csvBudgets = [];
      csvSourceType = 'xlsx';
      csvFileName = 'import.xlsx';
      csvHasInlineChanges = false;
      csvEditingIdx = null;
      $('#csvFileInput').val('');
      $('#csvDropzoneTitle').text('Tarik & lepas file .xlsx / .csv ke sini, atau klik untuk memilih file');
      $('#csvDropzoneSub').html('Maksimal 5 MB &bull; Mendukung Excel (<code>.xlsx</code>, <code>.xls</code>) maupun <code>.csv</code>');
      $('#csvUploadError').addClass('d-none').empty();
      $('#csvStepUpload').removeClass('d-none');
      $('#csvStepPreview').addClass('d-none');
      $('#csvStepSubtitle').text('Tahap 1 dari 2: Unduh template, isi data, lalu upload untuk validasi & preview.');
      $('#csvFooterFileInfo').text('Belum ada file dipilih.');
      $('#btnCsvBackToUpload').addClass('d-none');
      $('#btnCsvDoPreview').removeClass('d-none').prop('disabled', true).html('<i class="ri-search-eye-line fs-15"></i> <span>Validasi &amp; Preview</span>');
      $('#btnCsvConfirmImport').addClass('d-none').prop('disabled', true).html('<i class="ri-check-double-line fs-15"></i> <span>Konfirmasi &amp; Simpan Import</span>');
      $('#csvPreviewBody').empty();
      $('#csvBudgetImpactsGrid').empty();
      $('#csvBudgetImpactsWrap').addClass('d-none');
      $('#csvHeaderErrorsWrap').addClass('d-none').empty();
    }

    function selectCsvFile(file) {
      $('#csvUploadError').addClass('d-none').empty();
      if (!file) return;
      var lowerName = (file.name || '').toLowerCase();
      if (!lowerName.endsWith('.xlsx') && !lowerName.endsWith('.xls') && !lowerName.endsWith('.csv') && !lowerName.endsWith('.txt')) {
        $('#csvUploadError').removeClass('d-none').text('Format file tidak didukung. Pilih file berekstensi .xlsx, .xls, atau .csv.');
        return;
      }
      if (file.size > 5 * 1024 * 1024) {
        $('#csvUploadError').removeClass('d-none').text('Ukuran file melebihi batas maksimal 5 MB.');
        return;
      }
      csvSelectedFile = file;
      var sizeKb = (file.size / 1024).toFixed(1);
      $('#csvDropzoneTitle').text(file.name);
      $('#csvDropzoneSub').text('Ukuran: ' + sizeKb + ' KB — siap divalidasi.');
      $('#csvFooterFileInfo').text('File dipilih: ' + file.name + ' (' + sizeKb + ' KB)');
      $('#btnCsvDoPreview').prop('disabled', false);
    }

    $('#csvDropzone').on('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        document.getElementById('csvFileInput').click();
      }
    }).on('dragover dragenter', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).addClass('is-dragover');
    }).on('dragleave dragend drop', function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).removeClass('is-dragover');
    }).on('drop', function(e) {
      var files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
      if (files && files.length > 0) {
        selectCsvFile(files[0]);
      }
    });

    $('#csvFileInput').on('change', function() {
      if (this.files && this.files.length > 0) {
        selectCsvFile(this.files[0]);
      }
    });

    $('#modalImportCsvPembelian').on('hidden.bs.modal', function() {
      resetCsvModal();
    });

    $('#btnCsvBackToUpload').on('click', function() {
      $('#csvStepPreview').addClass('d-none');
      $('#csvStepUpload').removeClass('d-none');
      $('#csvStepSubtitle').text('Tahap 1 dari 2: Unduh template, isi data, lalu upload untuk validasi & preview.');
      $('#btnCsvBackToUpload').addClass('d-none');
      $('#btnCsvConfirmImport').addClass('d-none').prop('disabled', true).html('<i class="ri-check-double-line fs-15"></i> <span>Konfirmasi &amp; Simpan Import</span>');
      $('#btnCsvDoPreview').removeClass('d-none').prop('disabled', !csvSelectedFile).html('<i class="ri-search-eye-line fs-15"></i> <span>Validasi &amp; Preview</span>');
    });

    function renderCsvPreviewRows() {
      var rHtml = csvRows.map(function(row, idx) {
        if (csvEditingIdx === idx) {
          var budgetOpts = '';
          var matchedCurrent = false;
          csvBudgets.forEach(function(b) {
            var isSel = String(b.nama_budget).toLowerCase() === String(row.nama_budget || '').toLowerCase();
            if (isSel) matchedCurrent = true;
            budgetOpts += '<option value="' + escCsv(b.nama_budget) + '"' + (isSel ? ' selected' : '') + '>' + escCsv(b.nama_budget) + '</option>';
          });
          if (!matchedCurrent && row.nama_budget) {
            budgetOpts = '<option value="' + escCsv(row.nama_budget) + '" selected>' + escCsv(row.nama_budget) + ' (tidak valid)</option>' + budgetOpts;
          }
          var statuses = ['Lunas', 'Belum Lunas', 'Pending'];
          var statusOpts = statuses.map(function(s) {
            return '<option value="' + s + '"' + (String(row.status).toLowerCase() === s.toLowerCase() ? ' selected' : '') + '>' + s + '</option>';
          }).join('');

          return '<tr data-edit-idx="' + idx + '" class="csv-edit-card-row">' +
            '<td colspan="10">' +
              '<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">' +
                '<div class="d-flex align-items-center gap-2">' +
                  '<span class="badge" style="background: var(--ibk-brand-soft); color: var(--ibk-brand-text); border: 1px solid var(--ibk-brand-border); font-size: 11.5px; padding: 4px 10px;">' +
                    '<i class="ri-pencil-line me-1"></i> Edit Baris #' + escCsv(row.row_number) +
                  '</span>' +
                  '<span class="fs-12" style="color: var(--ibk-text-muted);">Subtotal live: <strong class="num" style="color: var(--ibk-brand-text);" id="csvEditLiveSubtotal">' + fmtRp(row.subtotal || 0) + '</strong></span>' +
                '</div>' +
                '<div class="d-flex align-items-center gap-2">' +
                  '<button type="button" class="ibk-btn-back btn-csv-cancel-row" style="height: 32px !important; padding: 0 12px !important; font-size: 12px !important;" data-idx="' + idx + '"><i class="ri-close-line"></i> Batal</button>' +
                  '<button type="button" class="ibk-btn-primary btn-csv-save-row" style="height: 32px !important; padding: 0 14px !important; font-size: 12px !important;" data-idx="' + idx + '"><i class="ri-check-line"></i> Simpan &amp; Validasi</button>' +
                '</div>' +
              '</div>' +
              '<div class="row g-2 mb-2">' +
                '<div class="col-md-3">' +
                  '<label class="csv-edit-card-label">No. Invoice *</label>' +
                  '<input type="text" class="csv-inline-input" data-field="nomor_inv" value="' + escCsv(row.nomor_inv || '') + '" placeholder="Contoh: INV-001">' +
                '</div>' +
                '<div class="col-md-2">' +
                  '<label class="csv-edit-card-label">Tanggal Nota *</label>' +
                  '<input type="text" class="csv-inline-input num" data-field="tanggal" value="' + escCsv(row.tanggal || '') + '" placeholder="YYYY-MM-DD">' +
                '</div>' +
                '<div class="col-md-2">' +
                  '<label class="csv-edit-card-label">Jatuh Tempo</label>' +
                  '<input type="text" class="csv-inline-input num" data-field="tanggal_jto" value="' + escCsv((row.tanggal_jto && row.tanggal_jto !== '-') ? row.tanggal_jto : '') + '" placeholder="YYYY-MM-DD">' +
                '</div>' +
                '<div class="col-md-3">' +
                  '<label class="csv-edit-card-label">Nama Budget *</label>' +
                  '<select class="csv-inline-select" data-field="nama_budget">' + budgetOpts + '</select>' +
                '</div>' +
                '<div class="col-md-2">' +
                  '<label class="csv-edit-card-label">Status *</label>' +
                  '<select class="csv-inline-select" data-field="status">' + statusOpts + '</select>' +
                '</div>' +
              '</div>' +
              '<div class="row g-2 align-items-start">' +
                '<div class="col-md-6">' +
                  '<label class="csv-edit-card-label">Deskripsi Item *</label>' +
                  '<textarea rows="2" class="csv-inline-input" data-field="deskripsi" placeholder="Tulis deskripsi barang / jasa lengkap...">' + escCsv(row.deskripsi || '') + '</textarea>' +
                '</div>' +
                '<div class="col-6 col-md-1">' +
                  '<label class="csv-edit-card-label">Qty *</label>' +
                  '<input type="number" min="1" class="csv-inline-input num text-center" data-field="qty" value="' + escCsv(row.qty || 1) + '">' +
                '</div>' +
                '<div class="col-6 col-md-1">' +
                  '<label class="csv-edit-card-label">Satuan</label>' +
                  '<input type="text" class="csv-inline-input" data-field="satuan" value="' + escCsv(row.satuan || '') + '" placeholder="pcs">' +
                '</div>' +
                '<div class="col-6 col-md-2">' +
                  '<label class="csv-edit-card-label">Harga Satuan (Rp) *</label>' +
                  '<input type="number" min="0" class="csv-inline-input num text-end" data-field="harga_barang" value="' + escCsv(row.harga_barang || 0) + '">' +
                '</div>' +
                '<div class="col-6 col-md-2">' +
                  '<label class="csv-edit-card-label">Terbayar Nota (Rp)</label>' +
                  '<input type="number" min="0" class="csv-inline-input num text-end" data-field="terbayar" value="' + escCsv(row.terbayar || 0) + '">' +
                '</div>' +
              '</div>' +
            '</td>' +
          '</tr>';
        }

        var badge = row.is_valid
          ? '<span class="csv-badge-valid"><i class="ri-check-line"></i> Valid</span>'
          : '<span class="csv-badge-error"><i class="ri-close-line"></i> ' + (row.is_duplicate ? 'Duplikat' : 'Error') + '</span>';
        var errs = (row.errors || []).map(function(e) {
          return '<div class="mb-1" style="color: var(--ibk-danger);">&bull; ' + escCsv(e) + '</div>';
        }).join('');
        return '<tr class="' + (row.is_valid ? '' : 'csv-row-error') + '">' +
          '<td class="text-center num" style="color: var(--ibk-text-muted);">#' + escCsv(row.row_number) + '</td>' +
          '<td class="text-center">' + badge + '</td>' +
          '<td class="fw-semibold">' + escCsv(row.nomor_inv || '-') + '</td>' +
          '<td class="num text-nowrap">' + escCsv(row.tanggal || '-') + '</td>' +
          '<td>' + escCsv(row.nama_budget || '-') + '</td>' +
          '<td>' + escCsv(row.status || '-') + '<div class="fs-11 num" style="color: var(--ibk-text-muted);">Bayar: ' + fmtRp(row.terbayar || 0) + '</div></td>' +
          '<td><div>' + escCsv(row.deskripsi || '-') + '</div><div class="fs-11" style="color: var(--ibk-text-muted);">' + escCsv(row.qty) + ' ' + escCsv(row.satuan || '') + ' &times; ' + fmtRp(row.harga_barang) + '</div></td>' +
          '<td class="text-end num text-nowrap fw-semibold">' + fmtRp(row.subtotal) + '</td>' +
          '<td class="fs-12" style="min-width: 210px;">' + (errs || '<span style="color: var(--ibk-success);">Siap diimport</span>') + '</td>' +
          '<td class="text-center text-nowrap">' +
            '<div class="d-inline-flex gap-1">' +
              '<button type="button" class="csv-row-btn btn-csv-edit-row" data-idx="' + idx + '" title="Edit Baris"><i class="ri-pencil-line fs-14"></i></button>' +
              '<button type="button" class="csv-row-btn danger btn-csv-delete-row" data-idx="' + idx + '" title="Hapus Baris"><i class="ri-delete-bin-line fs-14"></i></button>' +
            '</div>' +
          '</td>' +
        '</tr>';
      }).join('');
      $('#csvPreviewBody').html(rHtml || '<tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada baris tersisa. Klik Ganti File untuk mengunggah ulang.</td></tr>');
    }

    function renderCsvPreview(res) {
      var sum = res.summary || {};
      csvCanImport = Boolean(res.can_import);
      csvRows = Array.isArray(res.rows) ? res.rows : [];
      if (Array.isArray(res.budgets)) {
        csvBudgets = res.budgets;
      }
      csvSourceType = res.delimiter || csvSourceType || 'xlsx';
      csvFileName = res.file_name || csvFileName || 'import.xlsx';
      csvEditingIdx = null;

      $('#csvStepUpload').addClass('d-none');
      $('#csvStepPreview').removeClass('d-none');
      $('#csvStepSubtitle').text('Tahap 2 dari 2: Periksa, edit, atau hapus baris langsung sebelum menyimpan.');
      $('#btnCsvBackToUpload').removeClass('d-none');
      $('#btnCsvDoPreview').addClass('d-none');
      $('#btnCsvConfirmImport').removeClass('d-none').prop('disabled', !csvCanImport);

      $('#csvSumTrx').text(sum.transactions_count || 0);
      $('#csvSumItems').text(sum.items_count || 0);
      $('#csvSumTotal').text(fmtRp(sum.total_tagihan || 0));
      var errCount = (sum.error_rows_count || 0);
      var dupCount = (sum.duplicate_rows_count || 0);
      $('#csvSumErrors').text(errCount).css('color', errCount > 0 ? 'var(--ibk-danger)' : 'var(--ibk-success)');

      var banner = $('#csvPreviewBanner');
      if (csvCanImport) {
        banner.removeClass('justify-content-between flex-wrap').css({
          background: 'var(--ibk-success-soft)',
          border: '1px solid var(--ibk-success-border)',
          color: 'var(--ibk-success)'
        }).html('<i class="ri-checkbox-circle-fill fs-18"></i> <div><strong>Semua baris valid!</strong> Klik <em>Konfirmasi &amp; Simpan Import</em> untuk memasukkan <strong>' + escCsv(sum.transactions_count) + '</strong> transaksi (' + escCsv(sum.items_count) + ' item).</div>');
      } else {
        var bulkBtns = '';
        if (dupCount > 0) {
          bulkBtns += '<button type="button" class="csv-bulk-btn" id="btnCsvRemoveDuplicates"><i class="ri-delete-bin-line"></i> Hapus Semua Duplikat (' + dupCount + ')</button>';
        }
        if (errCount > dupCount) {
          bulkBtns += '<button type="button" class="csv-bulk-btn" id="btnCsvRemoveErrors"><i class="ri-delete-bin-6-line"></i> Hapus Semua Bermasalah (' + errCount + ')</button>';
        }
        banner.addClass('justify-content-between flex-wrap').css({
          background: 'var(--ibk-danger-soft)',
          border: '1px solid var(--ibk-danger-border)',
          color: 'var(--ibk-danger)'
        }).html(
          '<div class="d-flex align-items-center gap-2"><i class="ri-error-warning-fill fs-18"></i> <div><strong>Ditemukan ' + escCsv(errCount) + ' baris bermasalah / duplikat.</strong> Edit langsung atau hapus baris tersebut untuk melanjutkan.</div></div>' +
          (bulkBtns ? '<div class="d-flex align-items-center gap-2 flex-wrap">' + bulkBtns + '</div>' : '')
        );
      }

      if (res.header_errors && res.header_errors.length > 0) {
        $('#csvHeaderErrorsWrap').removeClass('d-none').html(res.header_errors.map(escCsv).join('<br>'));
      } else {
        $('#csvHeaderErrorsWrap').addClass('d-none').empty();
      }

      // Dampak potongan per budget
      var impacts = sum.budget_impacts || [];
      if (impacts.length > 0) {
        var bHtml = impacts.map(function(imp) {
          var neg = Number(imp.remaining_anggaran) < 0;
          return '<div class="col-md-4">' +
            '<div class="csv-budget-chip">' +
              '<div class="fw-semibold" style="color: var(--ibk-text);">' + escCsv(imp.nama_budget) + '</div>' +
              '<div class="d-flex justify-content-between mt-1" style="color: var(--ibk-text-muted);">' +
                '<span>Saldo saat ini:</span><span class="num">' + fmtRp(imp.current_anggaran) + '</span>' +
              '</div>' +
              '<div class="d-flex justify-content-between" style="color: var(--ibk-danger);">' +
                '<span>Potongan terbayar:</span><span class="num">-' + fmtRp(imp.deduction) + '</span>' +
              '</div>' +
              '<div class="d-flex justify-content-between fw-bold mt-1 pt-1" style="border-top: 1px solid var(--ibk-border); color: ' + (neg ? 'var(--ibk-danger)' : 'var(--ibk-success)') + ';">' +
                '<span>Sisa estimasi:</span><span class="num">' + fmtRp(imp.remaining_anggaran) + '</span>' +
              '</div>' +
            '</div>' +
          '</div>';
        }).join('');
        $('#csvBudgetImpactsGrid').html(bHtml);
        $('#csvBudgetImpactsWrap').removeClass('d-none');
      } else {
        $('#csvBudgetImpactsWrap').addClass('d-none');
      }

      renderCsvPreviewRows();

      var fileTypeLabel = csvSourceType === 'xlsx' ? 'Excel .xlsx/.xls' : (csvSourceType === ';' ? 'CSV titik koma ;' : 'CSV koma ,');
      var editedBadge = csvHasInlineChanges ? ' — telah diedit inline' : '';
      $('#csvFooterFileInfo').text('File: ' + csvFileName + ' (' + fileTypeLabel + editedBadge + ')');
    }

    function revalidateInlineRows() {
      csvHasInlineChanges = true;
      var btnConfirm = $('#btnCsvConfirmImport');
      btnConfirm.prop('disabled', true);
      $('#csvPreviewBody').css('opacity', '0.55');

      var formData = new FormData();
      formData.append('_token', csrfToken);
      formData.append('edited_rows', JSON.stringify(csvRows));
      formData.append('file_name', csvFileName);
      formData.append('source_type', csvSourceType);

      $.ajax({
        url: csvPreviewUrl,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
          $('#csvPreviewBody').css('opacity', '1');
          renderCsvPreview(res);
        },
        error: function(xhr) {
          $('#csvPreviewBody').css('opacity', '1');
          var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal memvalidasi ulang data.';
          if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: 'Validasi Gagal', text: msg, confirmButtonColor: '#EA580C' });
          } else {
            alert(msg);
          }
        }
      });
    }

    // Event inline edit / hapus baris preview
    $(document).on('click', '.btn-csv-edit-row', function() {
      csvEditingIdx = Number($(this).data('idx'));
      $('#btnCsvConfirmImport').prop('disabled', true);
      renderCsvPreviewRows();
    });

    $(document).on('click', '.btn-csv-cancel-row', function() {
      csvEditingIdx = null;
      $('#btnCsvConfirmImport').prop('disabled', !csvCanImport);
      renderCsvPreviewRows();
    });

    $(document).on('input', '.csv-edit-card-row [data-field="qty"], .csv-edit-card-row [data-field="harga_barang"]', function() {
      var tr = $(this).closest('.csv-edit-card-row');
      var qtyVal = Number(tr.find('[data-field="qty"]').val()) || 0;
      var hrgVal = Number(tr.find('[data-field="harga_barang"]').val()) || 0;
      tr.find('#csvEditLiveSubtotal').text(fmtRp(qtyVal * hrgVal));
    });

    $(document).on('click', '.btn-csv-save-row', function() {
      var idx = Number($(this).data('idx'));
      var tr = $('tr[data-edit-idx="' + idx + '"]');
      if (!tr.length || !csvRows[idx]) return;

      tr.find('[data-field]').each(function() {
        var field = $(this).data('field');
        csvRows[idx][field] = $(this).val();
      });
      csvEditingIdx = null;
      revalidateInlineRows();
    });

    $(document).on('click', '.btn-csv-delete-row', function() {
      var idx = Number($(this).data('idx'));
      if (!csvRows[idx]) return;
      csvRows.splice(idx, 1);
      csvEditingIdx = null;
      revalidateInlineRows();
    });

    $(document).on('click', '#btnCsvRemoveDuplicates', function() {
      csvRows = csvRows.filter(function(r) { return !r.is_duplicate; });
      csvEditingIdx = null;
      revalidateInlineRows();
    });

    $(document).on('click', '#btnCsvRemoveErrors', function() {
      csvRows = csvRows.filter(function(r) { return r.is_valid; });
      csvEditingIdx = null;
      revalidateInlineRows();
    });

    $('#btnCsvDoPreview').on('click', function() {
      if (!csvSelectedFile) return;
      var btn = $(this);
      var formData = new FormData();
      formData.append('_token', csrfToken);
      formData.append('file', csvSelectedFile);

      $('#csvUploadError').addClass('d-none').empty();
      csvHasInlineChanges = false;
      btn.prop('disabled', true).html('<i class="ri-loader-4-line csv-spin-icon" aria-hidden="true"></i> <span>Memvalidasi...</span>');

      $.ajax({
        url: csvPreviewUrl,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
          btn.html('<i class="ri-search-eye-line fs-15"></i> <span>Validasi &amp; Preview</span>');
          renderCsvPreview(res);
        },
        error: function(xhr) {
          var msg = 'Gagal membaca file CSV.';
          if (xhr.responseJSON) {
            if (xhr.responseJSON.errors && xhr.responseJSON.errors.file) {
              msg = xhr.responseJSON.errors.file[0];
            } else if (xhr.responseJSON.message) {
              msg = xhr.responseJSON.message;
            }
          }
          $('#csvUploadError').removeClass('d-none').text(msg);
          btn.prop('disabled', false).html('<i class="ri-search-eye-line fs-15"></i> <span>Validasi &amp; Preview</span>');
        }
      });
    });

    $('#btnCsvConfirmImport').on('click', function() {
      if (!csvCanImport || csvEditingIdx !== null) return;
      if (!csvHasInlineChanges && !csvSelectedFile) return;
      var btn = $(this);
      var formData = new FormData();
      formData.append('_token', csrfToken);
      if (csvHasInlineChanges) {
        formData.append('edited_rows', JSON.stringify(csvRows));
        formData.append('file_name', csvFileName);
        formData.append('source_type', csvSourceType);
      } else {
        formData.append('file', csvSelectedFile);
      }

      btn.prop('disabled', true).html('<i class="ri-loader-4-line csv-spin-icon" aria-hidden="true"></i> <span>Menyimpan...</span>');
      $('#btnCsvBackToUpload').prop('disabled', true);

      $.ajax({
        url: csvStoreUrl,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
          $('#modalImportCsvPembelian').modal('hide');
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'success',
              title: 'Import Berhasil',
              text: res.message || 'Data pembelian berhasil diimport.',
              confirmButtonColor: '#EA580C'
            }).then(function() {
              window.location.reload();
            });
          } else {
            alert(res.message || 'Data pembelian berhasil diimport.');
            window.location.reload();
          }
        },
        error: function(xhr) {
          $('#btnCsvBackToUpload').prop('disabled', false);
          var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan import CSV.';
          if (xhr.responseJSON && xhr.responseJSON.preview) {
            renderCsvPreview(xhr.responseJSON.preview);
          } else {
            btn.prop('disabled', false).html('<i class="ri-check-double-line fs-15"></i> <span>Konfirmasi &amp; Simpan Import</span>');
          }
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'error',
              title: 'Import Dibatalkan',
              text: msg,
              confirmButtonColor: '#EA580C'
            });
          } else {
            alert(msg);
          }
        }
      });
    });
    @endif
  });
</script>
@endsection
