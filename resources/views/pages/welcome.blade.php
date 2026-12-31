@extends('layout.template')

@section('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
<style>
/* ==========================================================================
   IBEKAMI DASHBOARD — WARM OBSIDIAN & GOLDEN AMBER GLASSMORPHISM
   (Matched to Ibekami Brand Logo Colors)
   Supports Light Mode (.theme-light on body)
   ========================================================================== */

:root {
    --bg-canvas: #0C0A09;
    --bg-card: #14110F;
    --bg-card-hover: #1A1613;
    --bg-subbox: #181412;
    --bg-track: #26201B;

    --border-glass: rgba(255, 255, 255, 0.08);
    --border-glass-strong: rgba(245, 158, 11, 0.36);
    --border-subtle: rgba(255, 255, 255, 0.06);

    --text-white: #FFFFFF;
    --text-primary: #FAFAFA;
    --text-secondary: #A1A1AA;
    --text-muted-custom: #71717A;

    --accent-brand: #F59E0B;
    --accent-brand-light: #FBBF24;
    --accent-brand-deep: #EA580C;
    --accent-emerald: #10B981;
    --accent-emerald-light: #34D399;
    --accent-amber: #F59E0B;
    --accent-amber-light: #FBBF24;
    --accent-danger: #EF4444;
    --accent-coral: #FCA5A5;

    --radius-card: 14px;
    --radius-kpi: 12px;
    --radius-box: 10px;
    --radius-pill: 8px;
}

/* ==========================================================================
   THEME LIGHT OVERRIDES (Sesuai Desain Referensi PDF Claude)
   ========================================================================== */
body.theme-light {
    color: #1E293B !important;
}

body.theme-light .ref-page-title {
    color: #0F172A !important;
}

body.theme-light .ref-page-subtitle {
    color: #64748B !important;
}

body.theme-light .ref-meta-timestamp {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    color: #64748B !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
}

/* Theme Toggle Button */
.ref-theme-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    height: 38px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #FBBF24;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: transform 160ms ease, background-color 160ms ease, border-color 160ms ease, color 160ms ease, box-shadow 160ms ease;
    outline: none;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
}
.ref-theme-toggle:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.22);
    transform: translateY(-1px);
    color: #FDE047;
}
body.theme-light .ref-theme-toggle {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    color: #1E293B !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06) !important;
}
body.theme-light .ref-theme-toggle:hover {
    background: #F8FAFC !important;
    color: #0F172A !important;
    border-color: #CBD5E1 !important;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08) !important;
}
body.theme-light .ref-theme-toggle #theme-toggle-icon {
    color: #1E293B !important;
}

/* Top Exec Cards in Light Mode */
body.theme-light .top-exec-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.03) !important;
}
body.theme-light .top-exec-card:hover {
    border-color: #CBD5E1 !important;
}
body.theme-light .top-exec-card--highlight {
    background: #FFFFFF !important;
    border-color: #FCD34D !important;
}
    border-color: #FDE68A !important;
}
body.theme-light .top-exec-label {
    color: #64748B !important;
}
body.theme-light .top-exec-val {
    color: #0F172A !important;
}
body.theme-light .top-exec-val--emerald {
    color: #059669 !important;
}
body.theme-light .top-exec-val--danger {
    color: #DC2626 !important;
}
body.theme-light .top-exec-sub {
    color: #94A3B8 !important;
}

/* Solid Structured Cards in Light Mode */
body.theme-light .ref-glass-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.03) !important;
}
body.theme-light .ref-glass-card:hover {
    border-color: #CBD5E1 !important;
}
body.theme-light .ref-card-title {
    color: #0F172A !important;
}
body.theme-light .ref-card-subtitle {
    color: #64748B !important;
}

/* Segmented Buttons in Light Mode */
body.theme-light .segmented-control,
body.theme-light .dash-segmented-group {
    background: #F1F5F9 !important;
    border: 1px solid #E2E8F0 !important;
}
body.theme-light .segmented-item,
body.theme-light .dash-btn-filter {
    color: #64748B !important;
}
body.theme-light .segmented-item:hover,
body.theme-light .dash-btn-filter:hover {
    color: #0F172A !important;
    background: #E2E8F0 !important;
}
body.theme-light .segmented-item.active,
body.theme-light .dash-btn-filter.active {
    background: #FFFFFF !important;
    color: #D97706 !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08) !important;
}
body.theme-light #btn-filter-belum-lunas.active {
    background: #FEF2F2 !important;
    color: #DC2626 !important;
    border: 1px solid #FECACA !important;
    box-shadow: 0 1px 2px rgba(239, 68, 68, 0.08) !important;
}

body.theme-light .btn-custom-filter {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    color: #64748B !important;
}
body.theme-light .btn-custom-filter:hover,
body.theme-light .btn-custom-filter.active,
body.theme-light .btn-custom-filter.open {
    background: #FFFBEB !important;
    border-color: #FCD34D !important;
    color: #D97706 !important;
}

/* Hero Section in Light Mode */
body.theme-light .ref-hero-overline {
    color: #64748B !important;
}
body.theme-light .ref-hero-amount {
    color: #0F172A !important;
}
body.theme-light .ref-summary-box {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
}
body.theme-light .ref-summary-box--net {
    background: #FFFBEB !important;
    border-color: #FDE68A !important;
}
body.theme-light .ref-summary-label {
    color: #64748B !important;
}
body.theme-light .ref-summary-val {
    color: #0F172A !important;
}
body.theme-light .ref-summary-val--expense {
    color: #DC2626 !important;
}

body.theme-light .ref-chart-title {
    color: #0F172A !important;
}
body.theme-light .ref-chart-unit,
body.theme-light .ref-legend-item {
    color: #64748B !important;
}

/* Right Donut Card in Light Mode */
body.theme-light .ref-period-pill {
    background: #F1F5F9 !important;
    border: 1px solid #E2E8F0 !important;
    color: #475569 !important;
}
body.theme-light .ref-status-row {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
}
body.theme-light .ref-status-left {
    color: #334155 !important;
}
body.theme-light .ref-status-amount {
    color: #0F172A !important;
}

/* Standalone KPI Cards in Light Mode */
body.theme-light .ref-kpi-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.03) !important;
}
body.theme-light .ref-kpi-card:hover {
    border-color: #CBD5E1 !important;
}
body.theme-light .ref-kpi-overline {
    color: #64748B !important;
}
body.theme-light .ref-kpi-value,
body.theme-light .ref-kpi-main-title {
    color: #0F172A !important;
}
body.theme-light .ref-kpi-sub-count {
    color: #64748B !important;
}
body.theme-light .ref-kpi-icon--stone {
    background: #F1F5F9 !important;
    border: 1px solid #E2E8F0 !important;
    color: #475569 !important;
}
body.theme-light .ref-kpi-icon--emerald {
    background: #ECFDF5 !important;
    border: 1px solid #A7F3D0 !important;
    color: #059669 !important;
}
body.theme-light .ref-kpi-icon--amber {
    background: #FEF3C7 !important;
    border: 1px solid #FCD34D !important;
    color: #B45309 !important;
}
body.theme-light .ref-kpi-icon--brand {
    background: #FFFBEB !important;
    border: 1px solid #FDE68A !important;
    color: #D97706 !important;
}

/* Jenis & Kategori in Light Mode */
body.theme-light .ref-jenis-name {
    color: #334155 !important;
}
body.theme-light .ref-jenis-track,
body.theme-light .ref-vendor-track {
    background: #E2E8F0 !important;
}
body.theme-light .ref-jenis-val {
    color: #0F172A !important;
}

body.theme-light .ref-teal-badge {
    background: #ECFDF5 !important;
    border: 1px solid #A7F3D0 !important;
    color: #059669 !important;
}

body.theme-light .ref-clean-table thead th {
    background: #F8FAFC !important;
    color: #64748B !important;
    border-bottom: 1px solid #E2E8F0 !important;
}
body.theme-light .ref-clean-table tbody tr:hover {
    background: #F8FAFC !important;
}
body.theme-light .ref-clean-table tbody td {
    border-bottom: 1px solid #F1F5F9 !important;
    color: #334155 !important;
}
body.theme-light .ref-clean-table tbody td .text-white {
    color: #0F172A !important;
}

/* Custom Filter Panels & Inputs in Light Mode */
body.theme-light .custom-filter-panel {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.08) !important;
}
body.theme-light .dash-input,
body.theme-light .dash-select {
    background: #F8FAFC !important;
    color: #0F172A !important;
    border: 1px solid #CBD5E1 !important;
    color-scheme: light !important;
    outline: none !important;
}
body.theme-light .dash-input:focus,
body.theme-light .dash-select:focus {
    outline: none !important;
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
}
body.theme-light .btn-dash-primary {
    background: linear-gradient(135deg, #EA580C 0%, #F59E0B 100%) !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.25) !important;
}

body.theme-light .ref-chart-scroll-wrapper {
    scrollbar-color: rgba(245, 158, 11, 0.45) #F1F5F9 !important;
}
body.theme-light .ref-chart-scroll-wrapper::-webkit-scrollbar-track {
    background: #F1F5F9 !important;
}
/* ApexCharts Tooltip, Center Text & Data Labels in Light Mode */
body.theme-light .apexcharts-text tspan {
    fill: #334155 !important;
}
body.theme-light .apexcharts-datalabel,
body.theme-light .apexcharts-datalabel-label,
body.theme-light .apexcharts-datalabel-value {
    fill: #0F172A !important;
}
body.theme-light .apexcharts-pie-label {
    fill: #0F172A !important;
}
body.theme-light .apexcharts-tooltip {
    background: #FFFFFF !important;
    color: #0F172A !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.1) !important;
}
body.theme-light .apexcharts-tooltip-title {
    background: #F8FAFC !important;
    border-bottom: 1px solid #E2E8F0 !important;
    color: #0F172A !important;
}
body.theme-light .apexcharts-tooltip-text,
body.theme-light .apexcharts-tooltip-text-label,
body.theme-light .apexcharts-tooltip-text-value {
    color: #0F172A !important;
}
body.theme-light .apexcharts-legend-text {
    color: #334155 !important;
}
body.theme-light .apexcharts-yaxis-label,
body.theme-light .apexcharts-xaxis-label {
    fill: #475569 !important;
    font-weight: 600 !important;
}
body.theme-light .apexcharts-gridline {
    stroke: #E2E8F0 !important;
}

/* Responsive Mobile Bottom-Sheet Tooltip for ALL ApexCharts (prevents right-edge clipping) */
@media (max-width: 575.98px) {
    .apexcharts-tooltip.apexcharts-active {
        position: fixed !important;
        left: 12px !important;
        right: 12px !important;
        top: auto !important;
        bottom: calc(14px + env(safe-area-inset-bottom, 0px)) !important;
        width: auto !important;
        max-width: calc(100vw - 24px) !important;
        transform: none !important;
        z-index: 1080 !important;
        max-height: 46vh !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 42px rgba(0, 0, 0, 0.35) !important;
        pointer-events: auto !important;
        white-space: normal !important;
    }
    .apexcharts-tooltip.apexcharts-active > div {
        min-width: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
        box-sizing: border-box !important;
        white-space: normal !important;
    }
    .apexcharts-tooltip-series-group {
        flex-wrap: wrap !important;
    }
}

/* Data Labels on top of bar charts in Light Mode */
body.theme-light .apexcharts-bar-area + text,
body.theme-light .apexcharts-data-labels text {
    fill: #1E293B !important;
    font-weight: 700 !important;
}

/* Ensure all table cells have high contrast in Light Mode */
body.theme-light .ref-clean-table tbody td {
    color: #1E293B !important;
}
body.theme-light .ref-clean-table tbody td span {
    color: #1E293B !important;
}
body.theme-light .ref-clean-table tbody td span.fw-bold,
body.theme-light .ref-clean-table tbody td span.fw-semibold {
    color: #0F172A !important;
}

/* Pills contrast in Light Mode */
body.theme-light .ref-status-pill--emerald {
    background: #ECFDF5 !important;
    color: #047857 !important;
    border: 1px solid #A7F3D0 !important;
}
body.theme-light .ref-status-pill--danger {
    background: #FEF2F2 !important;
    color: #B91C1C !important;
    border: 1px solid #FECACA !important;
}
body.theme-light .ref-status-pill--slate {
    background: #F1F5F9 !important;
    color: #475569 !important;
    border: 1px solid #CBD5E1 !important;
}
body.theme-light .ref-pct-pill {
    background: #FFFBEB !important;
    border: 1px solid #FDE68A !important;
    color: #B45309 !important;
}

/* Top Exec Pills in Light Mode */
body.theme-light .top-exec-pill--neutral {
    background: #F1F5F9 !important;
    border: 1px solid #E2E8F0 !important;
    color: #475569 !important;
}
body.theme-light .top-exec-pill--amber {
    background: #FFFBEB !important;
    border: 1px solid #FDE68A !important;
    color: #B45309 !important;
}
body.theme-light .top-exec-pill--emerald {
    background: #ECFDF5 !important;
    border: 1px solid #A7F3D0 !important;
    color: #047857 !important;
}
body.theme-light .top-exec-pill--danger {
    background: #FEF2F2 !important;
    border: 1px solid #FECACA !important;
    color: #B91C1C !important;
}
body.theme-light .top-exec-pill--sky {
    background: #F0F9FF !important;
    border: 1px solid #BAE6FD !important;
    color: #0369A1 !important;
}

/* Custom Tooltip in Donut Kategori in Light Mode */
body.theme-light .dash-custom-tooltip {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    color: #0F172A !important;
    box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.1) !important;
}

body.theme-light .ref-paid-pill {
    background: #ECFDF5 !important;
    border: 1px solid #A7F3D0 !important;
    color: #059669 !important;
}
body.theme-light .ref-debt-pill {
    background: #FEF2F2 !important;
    border: 1px solid #FECACA !important;
    color: #DC2626 !important;
}

/* Dropdown Menu & Popovers in Light Mode */
body.theme-light .shadcn-dropdown-menu,
body.theme-light .dropdown-menu {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}
body.theme-light .shadcn-dropdown-menu .shadcn-menu-inner,
body.theme-light .dropdown-menu:not(.shadcn-dropdown-menu) {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 16px 38px rgba(15, 23, 42, 0.12), 0 2px 6px rgba(15, 23, 42, 0.04) !important;
    border-radius: 12px !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
}
body.theme-light .shadcn-dropdown-menu .shadcn-menu-inner,
body.theme-light .shadcn-dropdown-menu .shadcn-menu-inner span,
body.theme-light .shadcn-dropdown-menu .shadcn-menu-inner div {
    color: #1E293B !important;
}
body.theme-light .user-dropdown-header,
body.theme-light .shadcn-dropdown-menu .border-bottom {
    border-bottom: 1px solid #F1F5F9 !important;
    border-color: #F1F5F9 !important;
}
body.theme-light .user-dropdown-header-name {
    color: #0F172A !important;
    font-weight: 700 !important;
}
body.theme-light .user-dropdown-header-role,
body.theme-light .shadcn-dropdown-menu .text-muted {
    color: #64748B !important;
}
body.theme-light .shadcn-dropdown-menu .dropdown-divider {
    border-top: 1px solid #F1F5F9 !important;
    border-color: #F1F5F9 !important;
    opacity: 1 !important;
}
body.theme-light .shadcn-dropdown-menu .shadcn-item,
body.theme-light .dropdown-menu .dropdown-item {
    color: #334155 !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    padding: 8px 12px !important;
}
body.theme-light .shadcn-dropdown-menu .shadcn-item:hover,
body.theme-light .dropdown-menu .dropdown-item:hover {
    background: #F1F5F9 !important;
    color: #0F172A !important;
}
body.theme-light .shadcn-dropdown-menu .shadcn-item.text-danger,
body.theme-light .dropdown-menu .dropdown-item.text-danger {
    color: #EF4444 !important;
}
body.theme-light .shadcn-dropdown-menu .shadcn-item.text-danger:hover,
body.theme-light .dropdown-menu .dropdown-item.text-danger:hover {
    background: #FEF2F2 !important;
    color: #DC2626 !important;
}
body.theme-light .footer {
    color: #94A3B8 !important;
    border-top: 1px solid #E2E8F0 !important;
}



/* 1. Deep Warm Obsidian Canvas (Solid & Focused, No AI Radial Orbs) */
body {
    font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    position: relative;
    min-height: 100vh;
}
html:not(.theme-light) body,
html.theme-dark body {
    background-color: var(--bg-canvas) !important;
    background-image: none !important;
    color: var(--text-primary) !important;
}

/* ==========================================================================
   VIEW TRANSITION API — CIRCULAR REVEAL THEME TRANSITION
   ========================================================================== */
::view-transition-old(root),
::view-transition-new(root) {
    animation: none !important;
    mix-blend-mode: normal !important;
}

::view-transition-old(root) {
    z-index: 1 !important;
}

::view-transition-new(root) {
    z-index: 9999 !important;
}

@media (prefers-reduced-motion: reduce) {
    ::view-transition-group(*),
    ::view-transition-old(*),
    ::view-transition-new(*) {
        animation: none !important;
    }
}

/* Light Theme Canvas Overrides (Clean Slate Ground Plane) */
body.theme-light,
html[data-theme="light"] body,
body.theme-light #layout-wrapper,
html[data-theme="light"] #layout-wrapper,
body.theme-light .main-content,
html[data-theme="light"] .main-content,
body.theme-light .page-content,
html[data-theme="light"] .page-content {
    background-color: #F8FAFC !important;
    background-image: none !important;
    color: #1E293B !important;
}

/* Theme Toggle Button & Micro-animation */
.ref-theme-toggle {
    cursor: pointer;
    user-select: none;
    transition: transform 160ms ease, background-color 160ms ease, border-color 160ms ease;
}
.ref-theme-toggle:active {
    transform: scale(0.96);
}
.ref-theme-toggle #theme-toggle-icon {
    display: inline-block;
    transition: transform 380ms cubic-bezier(0.34, 1.56, 0.64, 1), opacity 200ms ease;
}
.ref-theme-toggle.theme-switching #theme-toggle-icon {
    transform: rotate(180deg) scale(0.65);
    opacity: 0.2;
}

.footer {
    background-color: transparent !important;
    color: var(--text-muted-custom) !important;
    border-top: 1px solid var(--border-subtle) !important;
    box-shadow: none !important;
}

/* Tabular Numbers for Financial & Metric Alignment */
.tabular-nums {
    font-variant-numeric: tabular-nums !important;
    font-feature-settings: "tnum" 1 !important;
}

/* 2. Top Page Header ("Dashboard IBEKAMI") */
.ref-header-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
}
.ref-page-title {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--text-white);
    margin: 0 0 4px 0;
    line-height: 1.25;
}
.ref-page-subtitle {
    font-size: 13px;
    font-weight: 400;
    color: var(--text-secondary);
    margin: 0;
}
.ref-meta-timestamp {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.09);
    color: #CBD5E1;
    font-size: 12px;
    font-weight: 500;
}

/* 2b. Top 4 Executive Summary Cards (Clean Structural Solid Cards) */
.top-exec-card {
    background: #14110F;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 16px 18px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    transition: border-color 160ms ease;
}
.top-exec-card:hover {
    border-color: rgba(245, 158, 11, 0.35);
}
.top-exec-card--highlight {
    background: #191410;
    border-color: rgba(245, 158, 11, 0.32);
}
.top-exec-card--highlight:hover {
    border-color: rgba(251, 191, 36, 0.50);
}
.top-exec-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
}
.top-exec-label {
    font-size: 12px;
    font-weight: 500;
    text-transform: none;
    letter-spacing: normal;
    color: #94A3B8;
}
.top-exec-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.25;
    white-space: nowrap;
}
.top-exec-pill--neutral {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #CBD5E1;
}
.top-exec-pill--amber {
    background: rgba(245, 158, 11, 0.14);
    border: 1px solid rgba(245, 158, 11, 0.34);
    color: #FBBF24;
}
.top-exec-pill--emerald {
    background: rgba(16, 185, 129, 0.14);
    border: 1px solid rgba(16, 185, 129, 0.34);
    color: #34D399;
}
.top-exec-pill--danger {
    background: rgba(239, 68, 68, 0.16);
    border: 1px solid rgba(239, 68, 68, 0.36);
    color: #F87171;
}
.top-exec-pill--sky {
    background: rgba(56, 189, 248, 0.14);
    border: 1px solid rgba(56, 189, 248, 0.34);
    color: #38BDF8;
}
.top-exec-val {
    font-size: 24px;
    font-weight: 600;
    letter-spacing: -0.02em;
    line-height: 1.2;
    margin: 0 0 8px 0;
    color: #FFFFFF;
}
.top-exec-val--emerald {
    color: #10B981;
}
.top-exec-val--amber {
    color: #FBBF24;
}
.top-exec-val--danger {
    color: #EF4444;
}
.top-exec-sub {
    font-size: 12px;
    font-weight: 500;
    color: #64748B;
    margin: 0;
}

/* 3. Solid Structured Card Surface (Matte Obsidian) */
.ref-glass-card {
    background: #14110F !important;
    border: 1px solid var(--border-glass) !important;
    border-radius: var(--radius-card) !important;
    padding: 22px !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    transition: border-color 160ms ease;
}
.ref-glass-card:hover {
    border-color: rgba(255, 255, 255, 0.12) !important;
}

.ref-card-title {
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.015em;
    color: var(--text-white) !important;
    margin: 0;
}
.ref-card-subtitle {
    font-size: 12.5px;
    color: var(--text-secondary) !important;
    margin: 3px 0 0 0;
}

/* 4. Segmented Control with Crisp Solid Active State (No Glowing Halos) */
.segmented-control,
.dash-segmented-group {
    display: inline-flex;
    align-items: center;
    background: #100D0B;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    padding: 3px;
    gap: 3px;
    max-width: 100%;
    overflow-x: auto;
    scrollbar-width: none;
}
.segmented-control::-webkit-scrollbar,
.dash-segmented-group::-webkit-scrollbar {
    display: none;
}
.segmented-item,
.dash-btn-filter {
    background: transparent;
    border: 1px solid transparent;
    color: var(--text-secondary);
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
    cursor: pointer;
    white-space: nowrap;
    transition: all 140ms ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.segmented-item:hover,
.dash-btn-filter:hover {
    color: var(--text-white);
    background: rgba(255, 255, 255, 0.05);
}
.segmented-item.active,
.dash-btn-filter.active {
    background: #EA580C !important;
    color: #FFFFFF !important;
    border: 1px solid #EA580C !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
}
#btn-filter-belum-lunas.active {
    background: #DC2626 !important;
    color: #FFFFFF !important;
    border: 1px solid #DC2626 !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
}

/* Custom Filter Toggle Button */
.btn-custom-filter {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.04);
    color: var(--text-secondary);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 150ms ease;
}
.btn-custom-filter:hover,
.btn-custom-filter.open,
.btn-custom-filter.active {
    color: #FBBF24;
    border-color: rgba(245, 158, 11, 0.45);
    background: rgba(245, 158, 11, 0.14);
}

/* 5. Row 1 Left: Hero Pendapatan Akumulasi & 3 Summary Sub-Boxes */
.ref-hero-overline {
    font-size: 12px;
    font-weight: 500;
    text-transform: none;
    letter-spacing: normal;
    color: var(--text-secondary);
    margin-bottom: 4px;
}
.ref-hero-amount {
    font-size: 32px;
    font-weight: 600;
    letter-spacing: -0.02em;
    line-height: 1.15;
    color: var(--text-white);
    margin: 0 0 16px 0;
}

.ref-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 22px;
}
@media (max-width: 767.98px) {
    .ref-summary-grid {
        grid-template-columns: 1fr;
    }
    .ref-hero-amount {
        font-size: 28px;
    }
}
.ref-summary-box {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 12px;
    padding: 13px 16px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.ref-summary-box--net {
    background: linear-gradient(145deg, rgba(245, 158, 11, 0.16) 0%, rgba(234, 88, 12, 0.07) 100%);
    border-color: rgba(245, 158, 11, 0.32);
}
.ref-summary-label {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--text-secondary);
}
.ref-summary-val {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--text-white);
    letter-spacing: -0.01em;
}
.ref-summary-val--expense {
    color: var(--accent-coral) !important;
}

.ref-chart-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
}
.ref-chart-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--text-white);
}
.ref-chart-unit {
    font-size: 11.5px;
    font-weight: 400;
    color: var(--text-secondary);
}
.ref-legend-group {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 14px;
}
.ref-legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    white-space: nowrap;
    flex-shrink: 0;
}
.ref-legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}
.ref-chart-swipe-hint {
    display: none;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 500;
    color: var(--text-secondary);
    opacity: 0.85;
    margin-bottom: 4px;
}
.ref-chart-swipe-hint.is-scrollable {
    display: inline-flex;
}
.ref-chart-scroll-wrapper {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    padding-bottom: 6px;
    scrollbar-width: thin;
    scrollbar-color: rgba(245, 158, 11, 0.42) rgba(255, 255, 255, 0.03);
    cursor: grab;
    -webkit-overflow-scrolling: touch;
    touch-action: pan-x pan-y;
    overscroll-behavior-x: contain;
}
@media (max-width: 575.98px) {
    .ref-glass-card {
        padding: 16px 14px !important;
    }
    .ref-chart-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .ref-chart-title {
        font-size: 14px !important;
        line-height: 1.3;
    }
    .ref-legend-group {
        gap: 4px 12px;
    }
    .ref-legend-item {
        font-size: 11.5px;
    }
    .ref-chart-scroll-wrapper::-webkit-scrollbar {
        height: 5px;
    }
}
.ref-chart-scroll-wrapper:active {
    cursor: grabbing;
}
.ref-chart-scroll-wrapper::-webkit-scrollbar {
    height: 7px;
}
.ref-chart-scroll-wrapper::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 999px;
}
.ref-chart-scroll-wrapper::-webkit-scrollbar-thumb {
    background: rgba(245, 158, 11, 0.40);
    border-radius: 999px;
}
.ref-chart-scroll-wrapper::-webkit-scrollbar-thumb:hover {
    background: rgba(245, 158, 11, 0.68);
}

/* 6. Row 1 Right: Struktur Status Pembayaran */
.ref-period-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.09);
    font-size: 11.5px;
    font-weight: 600;
    color: #CBD5E1;
}
.ref-status-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin-top: 12px;
}
.ref-status-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 11px 15px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.032);
    border: 1px solid rgba(255, 255, 255, 0.06);
}
.ref-status-left {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    color: #E2E8F0;
}
.ref-status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}
.ref-status-right {
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.ref-status-amount {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--text-white);
}
.ref-status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    min-width: 44px;
}
.ref-status-pill--emerald {
    background: rgba(16, 185, 129, 0.16);
    color: #34D399;
    border: 1px solid rgba(52, 211, 153, 0.28);
}
.ref-status-pill--amber {
    background: rgba(245, 158, 11, 0.16);
    color: #FBBF24;
    border: 1px solid rgba(251, 191, 36, 0.28);
}
.ref-status-pill--danger {
    background: rgba(239, 68, 68, 0.16);
    color: #F87171;
    border: 1px solid rgba(248, 113, 113, 0.32);
}
.ref-status-pill--slate {
    background: rgba(148, 163, 184, 0.14);
    color: #94A3B8;
    border: 1px solid rgba(148, 163, 184, 0.22);
}

/* 7. Row 2: 4 Standalone Solid KPI Cards */
.ref-kpi-card {
    background: #14110F;
    border: 1px solid var(--border-glass);
    border-radius: var(--radius-kpi);
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    height: 100%;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    transition: border-color 160ms ease;
}
.ref-kpi-card:hover {
    border-color: rgba(255, 255, 255, 0.12);
}
.ref-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    flex-shrink: 0;
}
.ref-kpi-icon--stone {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.09);
    color: #CBD5E1;
}
.ref-kpi-icon--emerald {
    background: rgba(16, 185, 129, 0.12);
    border: 1px solid rgba(16, 185, 129, 0.25);
    color: #34D399;
}
.ref-kpi-icon--amber {
    background: rgba(245, 158, 11, 0.12);
    border: 1px solid rgba(245, 158, 11, 0.25);
    color: #FBBF24;
}
.ref-kpi-icon--brand {
    background: rgba(234, 88, 12, 0.12);
    border: 1px solid rgba(234, 88, 12, 0.25);
    color: #FB923C;
}
.ref-kpi-overline {
    font-size: 12px;
    font-weight: 500;
    text-transform: none;
    letter-spacing: normal;
    color: var(--text-secondary);
    margin-bottom: 3px;
    display: block;
}
.ref-kpi-value {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-white);
    margin: 0;
    line-height: 1.25;
    letter-spacing: -0.01em;
}
.ref-kpi-main-title {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-white);
}
.ref-kpi-sub-count {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    white-space: nowrap;
}
.ref-kpi-wrap {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    column-gap: 6px;
    row-gap: 2px;
    line-height: 1.25;
    min-width: 0;
    word-break: break-word;
}
.ref-kpi-card > .overflow-hidden {
    min-width: 0;
    flex: 1 1 auto;
}

/* 8. Row 3 Left: Custom Progress-Track Bars for Jenis Barang */
.ref-jenis-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
    padding-top: 8px;
}
.ref-jenis-row {
    display: grid;
    grid-template-columns: 115px 1fr 52px;
    align-items: center;
    gap: 14px;
}
.ref-jenis-row.ref-jenis-row--nominal {
    grid-template-columns: 115px 1fr 115px;
}
.ref-jenis-name {
    font-size: 12.5px;
    font-weight: 500;
    color: #CBD5E1;
}
.ref-jenis-track {
    width: 100%;
    height: 9px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.055);
    overflow: hidden;
    position: relative;
}
.ref-jenis-fill {
    height: 100%;
    border-radius: 999px;
    transition: width 950ms cubic-bezier(0.16, 1, 0.3, 1);
}
.ref-jenis-val {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-white);
    text-align: right;
    white-space: nowrap;
}

/* 9. Row 3 Right: Kategori Barang Donut & Table */
.ref-teal-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(16, 185, 129, 0.14);
    border: 1px solid rgba(52, 211, 153, 0.28);
    color: #34D399;
    font-size: 11px;
    font-weight: 700;
}
#table-kategori-container {
    position: relative;
    max-height: 210px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(148, 163, 184, 0.25) transparent;
}
#table-kategori-container::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
#table-kategori-container::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 999px;
}
#table-kategori-container::-webkit-scrollbar-thumb {
    background: rgba(148, 163, 184, 0.25);
    border-radius: 999px;
}
#table-kategori-container::-webkit-scrollbar-thumb:hover {
    background: rgba(148, 163, 184, 0.45);
}
.ref-clean-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.ref-clean-table thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    font-size: 12px;
    font-weight: 500;
    text-transform: none;
    letter-spacing: normal;
    color: var(--text-secondary);
    padding: 10px 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    background: #14110F !important;
    box-shadow: 0 1px 0 rgba(255, 255, 255, 0.06);
    white-space: nowrap;
}
.ref-clean-table tbody tr {
    transition: background-color 140ms ease;
}
.ref-clean-table tbody tr:hover {
    background: rgba(255, 255, 255, 0.03);
}
.ref-clean-table tbody td {
    padding: 10px 8px;
    font-size: 12.5px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    white-space: nowrap;
}
.ref-clean-table tbody tr:last-child td {
    border-bottom: none;
}
.ref-pct-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px 8px;
    border-radius: 6px;
    background: rgba(245, 158, 11, 0.14);
    border: 1px solid rgba(245, 158, 11, 0.28);
    color: #FBBF24;
    font-size: 11px;
    font-weight: 600;
}

/* 10. Row 4: Pembelian Belum Dibayar per Vendor (Inline Progress Table) */
.ref-vendor-track {
    width: 100%;
    height: 8px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.06);
    overflow: hidden;
}
.ref-vendor-fill {
    height: 100%;
    border-radius: 999px;
    background: #EA580C;
    box-shadow: none;
    transition: width 950ms cubic-bezier(0.16, 1, 0.3, 1);
}
.ref-debt-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 3px 10px;
    border-radius: 6px;
    background: rgba(239, 68, 68, 0.14);
    border: 1px solid rgba(239, 68, 68, 0.28);
    color: #FCA5A5;
    font-size: 12px;
    font-weight: 600;
}
.ref-paid-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 3px 10px;
    border-radius: 6px;
    background: rgba(16, 185, 129, 0.14);
    border: 1px solid rgba(16, 185, 129, 0.28);
    color: #6EE7B7;
    font-size: 12px;
    font-weight: 600;
}

/* Custom Filter Panel Controls */
.custom-filter-panel {
    background: #14110F !important;
    border: 1px solid var(--border-glass) !important;
    border-radius: 10px !important;
    max-width: 100%;
    min-width: 0;
}
@media (max-width: 575.98px) {
    .custom-filter-panel {
        width: 100% !important;
        flex-direction: column !important;
        align-items: stretch !important;
        padding: 10px !important;
        gap: 8px !important;
    }
    .custom-filter-panel .segmented-control {
        width: 100% !important;
        max-width: 100% !important;
        display: flex !important;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .custom-filter-panel .segmented-control::-webkit-scrollbar {
        display: none;
    }
    .custom-filter-panel .segmented-item {
        flex: 1 1 auto !important;
        justify-content: center !important;
        text-align: center !important;
        font-size: 11px !important;
        padding: 5px 6px !important;
        white-space: nowrap !important;
    }
    #payment-inputs-container,
    #barang-inputs-container,
    #inv-mgmt-custom-panel > .d-inline-flex {
        display: flex !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        gap: 6px !important;
    }
    #payment-ctrl-range,
    #barang-ctrl-range,
    #inv-mgmt-ctrl-range,
    #payment-ctrl-month,
    #barang-ctrl-month,
    #inv-mgmt-ctrl-month,
    #payment-ctrl-year,
    #barang-ctrl-year,
    #inv-mgmt-ctrl-year {
        width: 100% !important;
        max-width: 100% !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
    }
    #payment-input-date,
    #barang-input-date,
    #inv-mgmt-single-date {
        width: 100% !important;
        min-width: 0 !important;
    }
    #payment-range-start,
    #payment-range-end,
    #barang-range-start,
    #barang-range-end,
    #inv-mgmt-start-date,
    #inv-mgmt-end-date {
        flex: 1 1 calc(50% - 18px) !important;
        width: auto !important;
        min-width: 110px !important;
    }
    .custom-filter-panel .ibk-cs-wrap,
    .custom-filter-panel .dash-select {
        flex: 1 1 0 !important;
        width: auto !important;
        min-width: 0 !important;
    }
    #payment-ctrl-year .ibk-cs-wrap,
    #barang-ctrl-year .ibk-cs-wrap,
    #inv-mgmt-ctrl-year .ibk-cs-wrap {
        width: 100% !important;
        flex: 1 1 100% !important;
    }
    .custom-filter-panel .btn-dash-primary {
        width: 100% !important;
        justify-content: center !important;
        height: 36px !important;
    }
}
@media (max-width: 399.98px) {
    #payment-range-start,
    #payment-range-end,
    #barang-range-start,
    #barang-range-end,
    #inv-mgmt-start-date,
    #inv-mgmt-end-date {
        flex: 1 1 100% !important;
        width: 100% !important;
    }
    #payment-ctrl-range > span,
    #barang-ctrl-range > span,
    #inv-mgmt-ctrl-range > span {
        width: 100%;
        text-align: center;
        line-height: 1;
    }
}
.dash-input, .dash-select {
    background: #181512 !important;
    color: var(--text-white) !important;
    border: 1px solid var(--border-glass) !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    padding: 5px 10px !important;
}
.btn-dash-primary {
    background: #EA580C !important;
    color: #FFFFFF !important;
    border: 1px solid #EA580C !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    padding: 5px 14px !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
}
.payment-ctrl, .barang-ctrl {
    display: none !important;
}
.payment-ctrl.active, .barang-ctrl.active {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
}
input.payment-ctrl.active, input.barang-ctrl.active {
    display: inline-block !important;
}

/* ==========================================================================
   11. PURPOSEFUL UI MICRO-INTERACTIONS (Antislop: Restrained & Fast)
   ========================================================================== */
.ref-header-bar,
.top-exec-card,
.ref-glass-card,
.ref-kpi-card {
    transition: border-color 160ms ease, box-shadow 160ms ease;
}

@keyframes dashFilterSwap {
    0% {
        opacity: 0.55;
    }
    100% {
        opacity: 1;
    }
}

@keyframes dashRowSlide {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes dashPanelExpand {
    from {
        opacity: 0;
        transform: translateY(-4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Filter Transition Utility Classes */
.dash-filter-swap {
    animation: dashFilterSwap 720ms cubic-bezier(0.16, 1, 0.3, 1) both;
}
.dash-row-anim {
    animation: dashRowSlide 680ms cubic-bezier(0.16, 1, 0.3, 1) both;
}
.custom-filter-panel {
    animation: dashPanelExpand 520ms cubic-bezier(0.16, 1, 0.3, 1) both;
}
.dash-loading-dim {
    opacity: 0.45;
    transition: opacity 280ms ease;
}

/* Active Filter Button Micro-Press */
.segmented-item:active,
.dash-btn-filter:active,
.btn-custom-filter:active {
    transform: scale(0.96);
}

@media (prefers-reduced-motion: reduce) {
    .ref-header-bar,
    .top-exec-card,
    #card-aktivitas-pembayaran,
    .col-xl-5 > .ref-glass-card,
    .ref-kpi-card,
    #card-statistik-barang > div > .ref-glass-card,
    #card-hutang-vendor,
    .dash-filter-swap,
    .dash-row-anim,
    .custom-filter-panel {
        animation: none !important;
        transition: none !important;
    }
}

/* ==========================================================================
   12. RESPONSIVE POLISH (Mobile S 320px, Mobile M 375px, Mobile L, Tablet)
   ========================================================================== */
.ref-status-dot,
.ref-status-pill,
.ref-teal-badge,
.ref-period-pill {
    flex-shrink: 0;
    white-space: nowrap;
}
.ref-status-left {
    white-space: nowrap;
    flex-shrink: 0;
}
.ref-status-amount {
    white-space: nowrap;
}

@media (max-width: 991.98px) {
    .ref-header-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .ref-header-bar > .d-flex {
        flex-wrap: wrap;
        width: 100%;
    }
}

@media (max-width: 767.98px) {
    .ref-glass-card {
        padding: 16px !important;
    }
    .ref-card-title {
        font-size: 15px;
    }
    .ref-card-subtitle {
        font-size: 12px;
    }

    /* Card Kewajiban Tagihan per Vendor: ubah baris tabel menjadi kartu rapi */
    #card-hutang-vendor .table-responsive {
        overflow-x: visible;
    }
    #tableDaftarVendor thead {
        display: none;
    }
    #tableDaftarVendor,
    #tableDaftarVendor tbody {
        display: block;
        width: 100%;
    }
    #tableDaftarVendor tbody tr {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px 12px;
        padding: 12px 13px;
        margin-bottom: 10px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    body.theme-light #tableDaftarVendor tbody tr,
    html.theme-light #tableDaftarVendor tbody tr {
        background: #FAF9F7;
        border-color: #E7E5E4;
    }
    #tableDaftarVendor tbody tr:last-child {
        margin-bottom: 0;
    }
    #tableDaftarVendor tbody td {
        display: block;
        padding: 0;
        border-bottom: none !important;
        white-space: normal;
        width: auto !important;
    }
    #tableDaftarVendor tbody td[colspan="4"] {
        grid-column: 1 / -1;
        text-align: center !important;
        padding: 16px 8px !important;
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(1) {
        grid-column: 1 / -1;
        font-size: 13px;
        line-height: 1.35;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px 6px;
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(2) {
        grid-column: 1 / -1;
        padding: 2px 0 4px 0;
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(3) {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left !important;
        gap: 2px;
        font-size: 12px;
        white-space: nowrap;
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(3)::before {
        content: "Total beli";
        font-size: 10.5px;
        font-weight: 500;
        color: var(--text-secondary);
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(4) {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right !important;
        gap: 2px;
        white-space: nowrap;
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(4)::before {
        content: "Sisa tagihan";
        font-size: 10.5px;
        font-weight: 500;
        color: var(--text-secondary);
    }
    #tableDaftarVendor .ref-debt-pill,
    #tableDaftarVendor .ref-paid-pill {
        font-size: 11.5px;
        padding: 2px 8px;
    }
}

@media (max-width: 575.98px) {
    .ref-glass-card {
        padding: 14px !important;
    }

    /* Filter tabs di Kewajiban Tagihan per Vendor: grid 2x2 agar tidak terpotong */
    #card-hutang-vendor > .d-flex > .d-flex {
        width: 100%;
    }
    #card-hutang-vendor .dash-segmented-group {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        width: 100%;
        gap: 4px;
        overflow: visible;
    }
    #card-hutang-vendor .dash-btn-filter {
        justify-content: center;
        padding: 6px 8px;
        font-size: 11.5px;
        width: 100%;
    }

    /* Tabel Kontribusi Kategori Barang: ubah jadi kartu 2 baris rapi di mobile (<576px) agar teks tidak pernah terpotong */
    #table-kategori-container {
        max-height: 290px !important;
        overflow-x: hidden;
    }
    #table-kategori-container .ref-clean-table thead {
        display: none;
    }
    #table-kategori-container .ref-clean-table,
    #table-kategori-container .ref-clean-table tbody {
        display: block;
        width: 100%;
    }
    #table-kategori-container .ref-clean-table tbody tr {
        display: grid;
        grid-template-columns: 1fr auto;
        grid-template-rows: auto auto;
        align-items: center;
        gap: 4px 10px;
        padding: 10px 11px;
        margin-bottom: 8px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    body.theme-light #table-kategori-container .ref-clean-table tbody tr,
    html.theme-light #table-kategori-container .ref-clean-table tbody tr {
        background: #FAF9F7;
        border-color: #E7E5E4;
    }
    #table-kategori-container .ref-clean-table tbody tr:last-child {
        margin-bottom: 0;
    }
    #table-kategori-container .ref-clean-table tbody td {
        display: block;
        padding: 0;
        border-bottom: none !important;
        font-size: 12px;
        white-space: nowrap;
    }
    #table-kategori-container .ref-clean-table tbody td:nth-child(1) {
        grid-column: 1;
        grid-row: 1;
        white-space: normal;
        word-break: normal;
        overflow-wrap: break-word;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.3;
    }
    #table-kategori-container .ref-clean-table tbody td:nth-child(4) {
        grid-column: 2;
        grid-row: 1;
        justify-self: end;
    }
    #table-kategori-container .ref-clean-table tbody td:nth-child(2) {
        grid-column: 1;
        grid-row: 2;
        text-align: left !important;
        font-size: 11.5px;
        color: var(--text-secondary);
    }
    #table-kategori-container .ref-clean-table tbody td:nth-child(2)::before {
        content: "Qty: ";
        font-weight: 500;
    }
    #table-kategori-container .ref-clean-table tbody td:nth-child(3) {
        grid-column: 2;
        grid-row: 2;
        justify-self: end;
        font-size: 12px;
        font-weight: 700;
    }
    #table-kategori-container .ref-pct-pill {
        padding: 2px 7px;
        font-size: 10.5px;
    }

    /* Status Pembayaran: rapi tanpa wrap patah di layar kecil */
    .ref-status-row {
        padding: 10px 12px;
        gap: 6px 10px;
    }
    .ref-status-left {
        gap: 7px;
        font-size: 12.5px;
    }
    .ref-status-right {
        gap: 7px;
    }
    .ref-status-amount {
        font-size: 12.5px;
    }
    .ref-status-pill {
        font-size: 10.5px;
        padding: 2px 7px;
        min-width: 40px;
    }

    /* Jenis Barang progress bars di layar kecil */
    .ref-jenis-row {
        grid-template-columns: 92px 1fr 48px;
        gap: 8px;
    }
    .ref-jenis-row.ref-jenis-row--nominal {
        grid-template-columns: 92px 1fr 94px;
        gap: 8px;
    }
    .ref-jenis-name,
    .ref-jenis-val {
        font-size: 11.5px;
    }
}

@media (max-width: 400px) {
    /* Mobile S (320px - 400px): susun Status Pembayaran 2 baris rapi */
    .ref-status-row {
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
        padding: 10px 12px;
    }
    .ref-status-right {
        width: 100%;
        justify-content: space-between;
    }
    .ref-status-amount {
        font-size: 13px;
    }

    /* Mobile S: vendor card nominal tetap nyaman */
    #tableDaftarVendor tbody tr {
        padding: 10px 11px;
        gap: 5px 8px;
    }
    #tableDaftarVendor tbody td:not([colspan]):nth-child(3),
    #tableDaftarVendor .ref-debt-pill,
    #tableDaftarVendor .ref-paid-pill {
        font-size: 11px;
    }
}
/* ==========================================================================
   STATISTIK INVOICE MANAGEMENT (2-COLUMN EXECUTIVE LAYOUT MATCHING ARUS KAS)
   ========================================================================== */
.inv-mgmt-period-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
}
.inv-mgmt-seg {
    display: inline-flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 2px;
    padding: 3px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.inv-mgmt-seg::-webkit-scrollbar {
    display: none;
}
body.theme-light .inv-mgmt-seg {
    background: #F1F5F9;
    border-color: #E2E8F0;
}
.inv-mgmt-seg-btn {
    border: none;
    background: transparent;
    color: #94A3B8;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 7px;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.inv-mgmt-seg-btn:hover { color: #F8FAFC; }
body.theme-light .inv-mgmt-seg-btn { color: #475569; }
body.theme-light .inv-mgmt-seg-btn:hover { color: #0F172A; }
.inv-mgmt-seg-btn.is-active {
    background: rgba(245, 158, 11, 0.18);
    color: #FBBF24;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}
body.theme-light .inv-mgmt-seg-btn.is-active {
    background: #FFFFFF;
    color: #EA580C;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}
.inv-mgmt-custom-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    background: rgba(255, 255, 255, 0.04);
    color: #CBD5E1;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 9px;
    cursor: pointer;
    transition: all 0.15s ease;
}
body.theme-light .inv-mgmt-custom-btn {
    background: #FFFFFF;
    border-color: #E2E8F0;
    color: #475569;
}
.inv-mgmt-custom-btn.is-active {
    border-color: #F59E0B;
    color: #EA580C;
}
.inv-mgmt-hero-row {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 14px 28px;
    margin-bottom: 14px;
}
.inv-mgmt-hero-col {
    min-width: 0;
}
.inv-mgmt-hero-divider {
    width: 1px;
    align-self: stretch;
    background: rgba(255, 255, 255, 0.08);
    margin: 2px 0;
}
body.theme-light .inv-mgmt-hero-divider {
    background: #E2E8F0;
}
.inv-mgmt-hero-label {
    font-size: 12px;
    color: #94A3B8;
    font-weight: 500;
    margin-bottom: 3px;
}
body.theme-light .inv-mgmt-hero-label { color: #64748B; }
.inv-mgmt-hero-val {
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #F8FAFC;
    line-height: 1.2;
}
body.theme-light .inv-mgmt-hero-val { color: #0F172A; }
.inv-mgmt-hero-sub {
    font-size: 12px;
    font-weight: 600;
    color: #94A3B8;
    margin-top: 2px;
}
body.theme-light .inv-mgmt-hero-sub { color: #64748B; }
.inv-mgmt-month-caption {
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    color: #94A3B8;
    margin-top: 6px;
    letter-spacing: 0.01em;
}
body.theme-light .inv-mgmt-month-caption { color: #64748B; }
.inv-mgmt-kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}
.inv-mgmt-kpi-grid--2col {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}
.stok-dash-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}
@media (max-width: 767.98px) {
    .stok-dash-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
.inv-mgmt-kpi-box {
    padding: 11px 13px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.07);
}
body.theme-light .inv-mgmt-kpi-box {
    background: #FFFFFF;
    border-color: #E2E8F0;
}
.inv-mgmt-kpi-box--highlight {
    background: rgba(16, 185, 129, 0.06);
    border-color: rgba(16, 185, 129, 0.22);
}
body.theme-light .inv-mgmt-kpi-box--highlight {
    background: #F0FDF4;
    border-color: #BBF7D0;
}
.inv-mgmt-kpi-label {
    font-size: 11.5px;
    color: #94A3B8;
    font-weight: 500;
    margin-bottom: 4px;
}
body.theme-light .inv-mgmt-kpi-label { color: #64748B; }
.inv-mgmt-kpi-val {
    font-size: 15px;
    font-weight: 800;
    color: #F8FAFC;
    line-height: 1.25;
}
body.theme-light .inv-mgmt-kpi-val { color: #0F172A; }
.inv-mgmt-kpi-sub {
    font-size: 11.5px;
    font-weight: 600;
    color: #94A3B8;
    margin-top: 2px;
}
body.theme-light .inv-mgmt-kpi-sub { color: #64748B; }
.inv-mgmt-chart-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px 12px;
    margin-bottom: 10px;
    max-width: 100%;
    min-width: 0;
}
.inv-mgmt-mini-controls {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    max-width: 100%;
    min-width: 0;
}
.inv-mgmt-mini-seg {
    display: inline-flex;
    align-items: center;
    padding: 2px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.inv-mgmt-mini-seg::-webkit-scrollbar {
    display: none;
}
body.theme-light .inv-mgmt-mini-seg {
    background: #F1F5F9;
    border-color: #E2E8F0;
}
.inv-mgmt-mini-btn {
    border: none;
    background: transparent;
    color: #94A3B8;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 9px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
    flex-shrink: 0;
}
body.theme-light .inv-mgmt-mini-btn { color: #64748B; }
.inv-mgmt-mini-btn.is-active {
    background: rgba(245, 158, 11, 0.2);
    color: #FBBF24;
}
body.theme-light .inv-mgmt-mini-btn.is-active {
    background: #FFFFFF;
    color: #EA580C;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}
.inv-mgmt-legend {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 12px;
    font-size: 12px;
    font-weight: 500;
    color: #94A3B8;
}
body.theme-light .inv-mgmt-legend { color: #475569; }
.inv-mgmt-legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}
@media (max-width: 575.98px) {
    .inv-mgmt-chart-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }
    .inv-mgmt-mini-controls {
        width: 100%;
    }
    .inv-mgmt-mini-seg {
        display: flex;
        width: 100%;
    }
    .inv-mgmt-mini-btn {
        flex: 1 1 auto;
        justify-content: center;
        text-align: center;
        font-size: 10.5px;
        padding: 5px 6px;
    }
    #stok-dash-kat-wrap,
    #stok-dash-tinta-item-wrap {
        width: 100%;
    }
    #stok-dash-kat-wrap .dash-select,
    #stok-dash-tinta-item-wrap .dash-select,
    #stok-dash-kat-wrap .ibk-cs-wrap,
    #stok-dash-tinta-item-wrap .ibk-cs-wrap {
        width: 100% !important;
        min-width: 0 !important;
    }
    .inv-mgmt-legend {
        font-size: 11.5px;
        gap: 6px 12px;
    }
}
.inv-mgmt-legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.inv-mgmt-custom-panel {
    margin-bottom: 14px;
    padding: 12px 14px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.10);
}
body.theme-light .inv-mgmt-custom-panel {
    background: #F8FAFC;
    border-color: #E2E8F0;
}
.ref-status-pill--amber {
    background: rgba(245, 158, 11, 0.14);
    color: #D97706;
}
/* Crisp, Sharp Data Labels on Invoice Management Charts (No blur, No dark box) */
#invoice_mgmt_chart .apexcharts-data-labels text,
#invoice_mgmt_donut .apexcharts-data-labels text {
    filter: none !important;
    text-shadow: none !important;
}
body.theme-light #invoice_mgmt_chart .apexcharts-data-labels text {
    fill: #0F172A !important;
}
body:not(.theme-light) #invoice_mgmt_chart .apexcharts-data-labels text {
    fill: #F8FAFC !important;
}
@media (max-width: 767.98px) {
    .inv-mgmt-kpi-grid {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .inv-mgmt-seg {
        width: 100%;
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    .inv-mgmt-seg-btn {
        flex: 0 0 auto;
        padding: 6px 12px;
        font-size: 12px;
    }
    .inv-mgmt-custom-btn {
        width: auto;
    }
    .inv-mgmt-hero-val { font-size: 22px; }
}
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- TOP HEADER: Dashboard IBEKAMI -->
        <div class="ref-header-bar">
            <div>
                <h1 class="ref-page-title">Dashboard IBEKAMI</h1>
                <p class="ref-page-subtitle">Ringkasan keuangan, penjualan, dan hutang vendor</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme()" title="Beralih Mode Tampilan">
                    <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
                    <span id="theme-toggle-text">Mode Terang</span>
                </button>
                <span class="ref-meta-timestamp" title="Tanggal pembaruan data sistem">
                    <i class="ri-calendar-line fs-14"></i>
                    <span>Data per {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d M Y') }}</span>
                </span>
            </div>
        </div>

        @php
            $isRestrictedAdmin = isset($isRestrictedAdmin)
                ? (bool) $isRestrictedAdmin
                : (Auth::check() && !Auth::user()->isPemilikOrDev());

            $totalAkumulasiTahunTop = ($datasInYear[0] ?? 0) + ($datasInYear[1] ?? 0) + ($datasInYear[2] ?? 0);
            $totalAkumulasiLastYearTop = ($datasInLastYear[0] ?? 0) + ($datasInLastYear[1] ?? 0) + ($datasInLastYear[2] ?? 0);
            $pctTerbayarTop = $totalAkumulasiTahunTop > 0 ? number_format((($datasInYear[0] ?? 0) / $totalAkumulasiTahunTop) * 100, 1, ',', '.') : '0';
            $pctPiutangTop = $totalAkumulasiTahunTop > 0 ? number_format((($datasInYear[1] ?? 0) / $totalAkumulasiTahunTop) * 100, 1, ',', '.') : '0';

            // Real YoY comparison if previous year exists, otherwise honest period badge
            $hasLastYearData = $totalAkumulasiLastYearTop > 0;
            $realYoY = $hasLastYearData ? round((($totalAkumulasiTahunTop - $totalAkumulasiLastYearTop) / $totalAkumulasiLastYearTop) * 100, 1) : null;
        @endphp

        @if (!$isRestrictedAdmin)
        <!-- TOP 4 EXECUTIVE SUMMARY CARDS -->
        <div class="row g-3 mb-4">
            <!-- Card 1: Pendapatan Akumulasi -->
            <div class="col-xl-3 col-sm-6">
                <div class="top-exec-card top-exec-card--highlight">
                    <div class="top-exec-head">
                        <span class="top-exec-label">Pendapatan akumulasi</span>
                        @if($hasLastYearData)
                            <span class="top-exec-pill {{ $realYoY >= 0 ? 'top-exec-pill--emerald' : 'top-exec-pill--danger' }} tabular-nums" id="top-kpi-yoy-badge">
                                {{ ($realYoY >= 0 ? '+' : '') . $realYoY }}% vs Thn Lalu
                            </span>
                        @else
                            <span class="top-exec-pill top-exec-pill--neutral tabular-nums" id="top-kpi-yoy-badge">
                                Tahun {{ date('Y') }}
                            </span>
                        @endif
                    </div>
                    <h3 class="top-exec-val tabular-nums" id="top-kpi-akumulasi">
                        Rp {{ number_format($totalAkumulasiTahunTop, 0, ',', '.') }}
                    </h3>
                    <p class="top-exec-sub" id="top-kpi-akumulasi-sub">
                        Periode berjalan s/d {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d M Y') }}
                    </p>
                </div>
            </div>

            <!-- Card 2: Invoice Terbayar (Lunas) -->
            <div class="col-xl-3 col-sm-6">
                <div class="top-exec-card">
                    <div class="top-exec-head">
                        <span class="top-exec-label">Invoice terbayar (lunas)</span>
                        <span class="top-exec-pill top-exec-pill--emerald tabular-nums" id="top-kpi-terbayar-pct">
                            {{ $pctTerbayarTop }}%
                        </span>
                    </div>
                    <h3 class="top-exec-val top-exec-val--emerald tabular-nums" id="top-kpi-terbayar">
                        Rp {{ number_format($datasInYear[0] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="top-exec-sub" id="top-kpi-terbayar-sub">
                        {{ number_format($countLunasYear ?? 0, 0, ',', '.') }} transaksi selesai
                    </p>
                </div>
            </div>

            <!-- Card 3: Piutang Belum Lunas -->
            <div class="col-xl-3 col-sm-6">
                <div class="top-exec-card">
                    <div class="top-exec-head">
                        <span class="top-exec-label">Piutang belum lunas</span>
                        <span class="top-exec-pill top-exec-pill--danger tabular-nums" id="top-kpi-piutang-pct">
                            {{ $pctPiutangTop }}%
                        </span>
                    </div>
                    <h3 class="top-exec-val top-exec-val--danger tabular-nums" id="top-kpi-piutang">
                        Rp {{ number_format($datasInYear[1] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="top-exec-sub" id="top-kpi-piutang-sub">
                        {{ number_format($countBlmLunasYear ?? 0, 0, ',', '.') }} invoice menunggu pelunasan
                    </p>
                </div>
            </div>

            <!-- Card 4: Total Produk Terjual -->
            <div class="col-xl-3 col-sm-6">
                <div class="top-exec-card">
                    <div class="top-exec-head">
                        <span class="top-exec-label">Total produk terjual</span>
                    </div>
                    <h3 class="top-exec-val tabular-nums" id="top-kpi-produk-qty">
                        0 Pcs
                    </h3>
                    <p class="top-exec-sub" id="top-kpi-produk-sub">
                        Memuat data...
                    </p>
                </div>
            </div>
        </div>

        <!-- ROW 1: AKTIVITAS PEMBAYARAN (LEFT) & STRUKTUR STATUS PEMBAYARAN (RIGHT) -->
        <div class="row g-4 mb-4">
            <!-- Left Card: Aktivitas Pembayaran -->
            <div class="col-xl-7">
                <div class="ref-glass-card h-100 d-flex flex-column justify-content-between" id="card-aktivitas-pembayaran">
                    <div>
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                            <div>
                                <h4 class="ref-card-title">Arus Kas Masuk & Realisasi Pembayaran</h4>
                                <p class="ref-card-subtitle">Bagaimana tren pendapatan bersih dibandingkan beban operasional pada periode ini?</p>
                            </div>
                        </div>

                        <!-- Filter Segmented Bar -->
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                            <div class="segmented-control" role="group">
                                <button type="button" class="segmented-item tombol" onclick="timeFrame('day')" id="btn-day">Hari Ini</button>
                                <button type="button" class="segmented-item tombol" onclick="timeFrame('week')" id="btn-week">Minggu Ini</button>
                                <button type="button" class="segmented-item tombol" onclick="timeFrame('month')" id="btn-month">Bulan Ini</button>
                                <button type="button" class="segmented-item tombol active" onclick="timeFrame('year')" id="btn-year">Tahun Ini</button>
                                <button type="button" class="segmented-item tombol" onclick="timeFrame('lastYear')" id="btn-lastYear">Tahun Lalu</button>
                            </div>
                            <button type="button" class="btn-custom-filter" onclick="togglePaymentCustomFilter()" id="btn-payment-custom-toggle" title="Filter Kustom">
                                <i class="ri-equalizer-line"></i> Filter Kustom <i class="ri-arrow-down-s-line chevron-rotate" id="icon-toggle-payment-custom"></i>
                            </button>
                        </div>

                        <!-- Collapsible Custom Filter Panel -->
                        <div id="panel-custom-filter-payment" class="mb-3 custom-filter-panel d-flex flex-wrap align-items-center" style="display: none !important; padding: 10px 14px; gap: 10px;">
                            <div class="segmented-control payment-segmented-control" id="payment-submode-group" role="group">
                                <button type="button" class="segmented-item payment-submode active" data-mode="date" onclick="setPaymentSubmode('date')">Tanggal</button>
                                <button type="button" class="segmented-item payment-submode" data-mode="month" onclick="setPaymentSubmode('month')">Bulan</button>
                                <button type="button" class="segmented-item payment-submode" data-mode="year" onclick="setPaymentSubmode('year')">Tahun</button>
                                <button type="button" class="segmented-item payment-submode" data-mode="range" onclick="setPaymentSubmode('range')">Rentang</button>
                            </div>
                            <div class="d-inline-flex align-items-center gap-2" id="payment-inputs-container">
                                <input type="text" id="payment-input-date" class="form-control form-control-sm dash-input payment-ctrl active dash-flatpickr" style="width: 140px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-d') }}" readonly placeholder="Pilih Tanggal">
                                <div id="payment-ctrl-month" class="payment-ctrl">
                                    <select id="payment-input-bulan" class="form-select form-select-sm dash-select" style="width: 120px; height: 32px;">
                                        @for ($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                    <select id="payment-input-tahun-month" class="form-select form-select-sm dash-select" style="width: 86px; height: 32px;">
                                        @for ($y = (int)date('Y'); $y >= 2022; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div id="payment-ctrl-year" class="payment-ctrl">
                                    <select id="payment-input-year" class="form-select form-select-sm dash-select" style="width: 95px; height: 32px;">
                                        @for ($y = (int)date('Y'); $y >= 2022; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div id="payment-ctrl-range" class="payment-ctrl">
                                    <input type="text" id="payment-range-start" class="form-control form-control-sm dash-input dash-flatpickr" style="width: 130px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-01') }}" readonly placeholder="Dari Tanggal">
                                    <span class="text-secondary fs-12">s/d</span>
                                    <input type="text" id="payment-range-end" class="form-control form-control-sm dash-input dash-flatpickr" style="width: 130px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-d') }}" readonly placeholder="Sampai Tanggal">
                                </div>
                            </div>
                            <button type="button" class="btn btn-dash-primary" onclick="submitPaymentCustomFilter()">Tampilkan</button>
                        </div>

                        <!-- Hero Metric: Pendapatan Akumulasi -->
                        @php
                            $totalAkumulasiTahun = ($datasInYear[0] ?? 0) + ($datasInYear[1] ?? 0) + ($datasInYear[2] ?? 0);
                        @endphp
                        <div class="ref-hero-overline">Pendapatan akumulasi</div>
                        <h2 class="ref-hero-amount tabular-nums" id="hero-pendapatan-akumulasi">Rp {{ number_format($totalAkumulasiTahun, 0, ',', '.') }}</h2>

                        <!-- 3 Horizontal Sub-Cards (#harga) -->
                        <div id="harga">
                            <div class="ref-summary-grid">
                                <div class="ref-summary-box">
                                    <span class="ref-summary-label">Total Pendapatan</span>
                                    <span class="ref-summary-val tabular-nums">Rp {{ $jumlahPerTahun }}</span>
                                </div>
                                <div class="ref-summary-box">
                                    <span class="ref-summary-label">Total Beban</span>
                                    <span class="ref-summary-val ref-summary-val--expense tabular-nums">Rp 0</span>
                                </div>
                                <div class="ref-summary-box ref-summary-box--net">
                                    <span class="ref-summary-label">Pendapatan Bersih</span>
                                    <span class="ref-summary-val tabular-nums">Rp {{ $jumlahPerTahun }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bar Chart Section -->
                    <div class="mt-1">
                        <div class="ref-chart-header">
                            <span class="ref-chart-title" id="tren-arus-kas-title">
                                Tren Arus Kas {{ date('Y') }} <span class="ref-chart-unit">(Juta Rp)</span>
                            </span>
                            <span class="d-none" id="badge-payment-period-text">Tahun Ini</span>
                            <span class="d-none" id="tag-periode-kas">Tahun Ini</span>
                            <div class="ref-legend-group" id="payment-chart-legend">
                                <span class="ref-legend-item">
                                    <span class="ref-legend-dot" style="background: #F59E0B;"></span>
                                    Pendapatan Bersih
                                </span>
                                <span class="ref-legend-item">
                                    <span class="ref-legend-dot" style="background: #34D399;"></span>
                                    Pendapatan Asli
                                </span>
                            </div>
                        </div>
                        <div class="ref-chart-swipe-hint" id="payment_chart_swipe_hint" aria-hidden="true">
                            <i class="ri-arrow-left-right-line"></i>
                            <span>Geser ke samping untuk melihat bulan/tanggal lainnya</span>
                        </div>
                        <div class="ref-chart-scroll-wrapper" id="payment_chart_scroll_wrapper">
                            <div id="stacked_column_chart" class="apex-charts" data-colors='["#F59E0B", "#34D399"]' dir="ltr"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Card: Struktur Status Pembayaran -->
            <div class="col-xl-5">
                <div class="ref-glass-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h4 class="ref-card-title">Proporsi Pelunasan Tagihan</h4>
                            <span class="ref-period-pill" id="periode">Tahun Ini</span>
                        </div>
                        <p class="ref-card-subtitle mb-2">Berapa rasio invoice lunas dibandingkan piutang berjalan?</p>
                    </div>

                    <div class="my-auto py-2">
                        <div id="structure_widget" data-colors='["#34D399", "#EF4444", "#64748B"]' class="apex-charts" dir="ltr"></div>
                        <div id="structure_widget_empty" class="text-center py-5 text-secondary" style="display: none;">
                            <i class="ri-pie-chart-line fs-32 d-block mb-2 opacity-50"></i>
                            <span class="fs-13 fw-medium">Belum ada data pembayaran pada periode ini.</span>
                            <p class="fs-12 text-muted mb-0 mt-1">Ubah filter periode di atas untuk memuat catatan transaksi.</p>
                        </div>
                    </div>

                    <!-- 3 Individual Rounded Status Boxes -->
                    <div class="ref-status-list">
                        <div class="ref-status-row">
                            <div class="ref-status-left">
                                <span class="ref-status-dot" style="background: #34D399;"></span>
                                <span>Terbayar</span>
                            </div>
                            <div class="ref-status-right">
                                <span class="ref-status-amount tabular-nums" id="terbayar">Rp {{ number_format($datasInYear[0] ?? 0, 0, ',', '.') }}</span>
                                <span class="ref-status-pill ref-status-pill--emerald tabular-nums" id="persenTerbayar">94,7%</span>
                            </div>
                        </div>

                        <div class="ref-status-row">
                            <div class="ref-status-left">
                                <span class="ref-status-dot" style="background: #EF4444;"></span>
                                <span>Belum Bayar</span>
                            </div>
                            <div class="ref-status-right">
                                <span class="ref-status-amount tabular-nums" style="color: #F87171;" id="belumTerbayar">Rp {{ number_format($datasInYear[1] ?? 0, 0, ',', '.') }}</span>
                                <span class="ref-status-pill ref-status-pill--danger tabular-nums" id="persenBlmTerbayar">5,3%</span>
                            </div>
                        </div>

                        <div class="ref-status-row">
                            <div class="ref-status-left">
                                <span class="ref-status-dot" style="background: #64748B;"></span>
                                <span>Batal</span>
                            </div>
                            <div class="ref-status-right">
                                <span class="ref-status-amount tabular-nums" id="batal">Rp {{ number_format($datasInYear[2] ?? 0, 0, ',', '.') }}</span>
                                <span class="ref-status-pill ref-status-pill--slate tabular-nums" id="persenBatal">0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- ROW 1.5: STATISTIK INVOICE MANAGEMENT -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="ref-glass-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="ref-card-title mb-1">Statistik Invoice Management</h4>
                        <p class="ref-card-subtitle mb-3">{{ $isRestrictedAdmin ? 'Bagaimana tren invoice Belum Lunas dan Batal pada periode ini?' : 'Bagaimana tren invoice Lunas, Belum Lunas, dan Batal pada periode ini?' }}</p>

                        <!-- Period Filter Bar (100% identical classes to Arus Kas Masuk) -->
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                            <div class="segmented-control" role="group" aria-label="Filter Periode Invoice">
                                <button type="button" class="segmented-item" data-inv-filter="today">Hari Ini</button>
                                <button type="button" class="segmented-item" data-inv-filter="week">Minggu Ini</button>
                                <button type="button" class="segmented-item" data-inv-filter="month">Bulan Ini</button>
                                <button type="button" class="segmented-item active" data-inv-filter="year">Tahun Ini</button>
                                <button type="button" class="segmented-item" data-inv-filter="last_year">Tahun Lalu</button>
                            </div>
                            <button type="button" class="btn-custom-filter" id="inv-mgmt-custom-toggle" title="Filter Kustom">
                                <i class="ri-equalizer-line"></i> Filter Kustom <i class="ri-arrow-down-s-line"></i>
                            </button>
                        </div>

                        <!-- Filter Kustom Panel (Persis gaya Volume & Nilai Penjualan per Jenis) -->
                        <div id="inv-mgmt-custom-panel" class="mb-3 custom-filter-panel flex-wrap align-items-center" style="display: none; padding: 10px 14px; gap: 10px;">
                            <div class="segmented-control payment-segmented-control" id="inv-mgmt-submode-group" role="group">
                                <button type="button" class="segmented-item inv-mgmt-submode active" data-submode="date">Tanggal</button>
                                <button type="button" class="segmented-item inv-mgmt-submode" data-submode="month_year">Bulan</button>
                                <button type="button" class="segmented-item inv-mgmt-submode" data-submode="year_only">Tahun</button>
                                <button type="button" class="segmented-item inv-mgmt-submode" data-submode="range">Rentang</button>
                            </div>
                            <div class="d-inline-flex flex-wrap align-items-center gap-2">
                                <input type="text" id="inv-mgmt-single-date" class="form-control form-control-sm dash-input dash-flatpickr inv-mgmt-cf-ctrl" style="width: 138px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-d') }}" readonly placeholder="Pilih Tanggal">

                                <div id="inv-mgmt-ctrl-month" class="inv-mgmt-cf-ctrl align-items-center gap-2" style="display: none;">
                                    <select id="inv-mgmt-bulan" class="form-select form-select-sm dash-select" style="width: 115px; height: 32px;">
                                        @for ($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create(null, $m, 1)->locale('id')->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                    <select id="inv-mgmt-tahun-month" class="form-select form-select-sm dash-select" style="width: 84px; height: 32px;">
                                        @for ($y = (int)date('Y'); $y >= 2022; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div id="inv-mgmt-ctrl-year" class="inv-mgmt-cf-ctrl align-items-center" style="display: none;">
                                    <select id="inv-mgmt-tahun-only" class="form-select form-select-sm dash-select" style="width: 92px; height: 32px;">
                                        @for ($y = (int)date('Y'); $y >= 2022; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div id="inv-mgmt-ctrl-range" class="inv-mgmt-cf-ctrl align-items-center gap-2" style="display: none;">
                                    <input type="text" id="inv-mgmt-start-date" class="form-control form-control-sm dash-input dash-flatpickr" style="width: 128px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-01') }}" readonly placeholder="Dari Tanggal">
                                    <span class="text-secondary fs-12">s/d</span>
                                    <input type="text" id="inv-mgmt-end-date" class="form-control form-control-sm dash-input dash-flatpickr" style="width: 128px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-d') }}" readonly placeholder="Sampai Tanggal">
                                </div>
                            </div>
                            <button type="button" id="inv-mgmt-apply-custom" class="btn btn-dash-primary">Tampilkan</button>
                        </div>

                        @if (!$isRestrictedAdmin)
                        <!-- Total Akumulasi & Total Invoice (Sejajar 2 Kolom Rapi) -->
                        <div class="inv-mgmt-hero-row">
                            <div class="inv-mgmt-hero-col">
                                <div class="inv-mgmt-hero-label">Total Akumulasi Invoice <span style="opacity:0.7;">(Semua Status)</span></div>
                                <div class="inv-mgmt-hero-val tabular-nums" id="inv-mgmt-total-hero">0 Invoice</div>
                                <div class="inv-mgmt-hero-sub tabular-nums" id="inv-mgmt-total-hero-sub">Rp 0</div>
                            </div>
                            <div class="inv-mgmt-hero-divider d-none d-sm-block"></div>
                            <div class="inv-mgmt-hero-col">
                                <div class="inv-mgmt-hero-label">Total Invoice <span style="opacity:0.7;">(Lunas + Belum Lunas)</span></div>
                                <div class="inv-mgmt-hero-val tabular-nums" style="color: #10B981;" id="inv-mgmt-active-hero">0 Invoice</div>
                                <div class="inv-mgmt-hero-sub tabular-nums" id="inv-mgmt-active-hero-sub">Rp 0</div>
                            </div>
                        </div>
                        @endif

                        <div class="inv-mgmt-kpi-grid {{ $isRestrictedAdmin ? 'inv-mgmt-kpi-grid--2col' : '' }}">
                            @if (!$isRestrictedAdmin)
                            <div class="inv-mgmt-kpi-box inv-mgmt-kpi-box--highlight">
                                <div class="inv-mgmt-kpi-label">Lunas</div>
                                <div class="inv-mgmt-kpi-val tabular-nums" style="color: #10B981;" id="inv-mgmt-lunas-count">0 Invoice</div>
                                <div class="inv-mgmt-kpi-sub tabular-nums" id="inv-mgmt-lunas-amount">Rp 0</div>
                            </div>
                            @endif
                            <div class="inv-mgmt-kpi-box">
                                <div class="inv-mgmt-kpi-label">Belum Lunas</div>
                                <div class="inv-mgmt-kpi-val tabular-nums" style="color: #F59E0B;" id="inv-mgmt-belum-count">0 Invoice</div>
                                <div class="inv-mgmt-kpi-sub tabular-nums" id="inv-mgmt-belum-amount">Rp 0</div>
                            </div>
                            <div class="inv-mgmt-kpi-box">
                                <div class="inv-mgmt-kpi-label">Batal</div>
                                <div class="inv-mgmt-kpi-val tabular-nums" style="color: #EF4444;" id="inv-mgmt-batal-count">0 Invoice</div>
                                <div class="inv-mgmt-kpi-sub tabular-nums" id="inv-mgmt-batal-amount">Rp 0</div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart Header: Controls + Clear Status Legend -->
                    <div>
                        <div class="inv-mgmt-chart-bar">
                            <div class="inv-mgmt-mini-controls">
                                <div class="inv-mgmt-mini-seg" title="Urutan Periode">
                                    <button type="button" class="inv-mgmt-mini-btn is-active" data-inv-sort="normal">Normal</button>
                                    <button type="button" class="inv-mgmt-mini-btn" data-inv-sort="desc">Tertinggi &darr;</button>
                                    <button type="button" class="inv-mgmt-mini-btn" data-inv-sort="asc">Terendah &uarr;</button>
                                </div>

                                <div class="inv-mgmt-mini-seg" title="Satuan Nilai">
                                    <button type="button" class="inv-mgmt-mini-btn is-active" data-inv-metric="count">Qty (Jumlah)</button>
                                    <button type="button" class="inv-mgmt-mini-btn" data-inv-metric="amount">Nilai (Rp)</button>
                                </div>
                            </div>

                            <div class="inv-mgmt-legend">
                                @if (!$isRestrictedAdmin)
                                <span class="inv-mgmt-legend-item">
                                    <span class="inv-mgmt-legend-dot" style="background: #10B981;"></span> Lunas
                                </span>
                                @endif
                                <span class="inv-mgmt-legend-item">
                                    <span class="inv-mgmt-legend-dot" style="background: #F59E0B;"></span> Belum Lunas
                                </span>
                                <span class="inv-mgmt-legend-item">
                                    <span class="inv-mgmt-legend-dot" style="background: #EF4444;"></span> Batal
                                </span>
                            </div>
                        </div>

                        <div class="ref-chart-scroll-wrapper" style="position: relative; min-height: 275px;">
                            <div id="invoice_mgmt_chart" class="apex-charts" dir="ltr"></div>
                            <div id="invoice_mgmt_empty" class="text-center py-5 text-secondary" style="display: none;">
                                <i class="ri-bar-chart-box-line fs-32 d-block mb-2 opacity-50"></i>
                                <span class="fs-13 fw-medium">Belum ada data invoice pada periode ini.</span>
                            </div>
                        </div>
                        <div id="inv-mgmt-month-caption" class="inv-mgmt-month-caption" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>

        @if (!$isRestrictedAdmin)
        <!-- ROW 2: CUSTOMER PURCHASE ANALYTICS (PERINGKAT & TREN PELANGGAN) -->
            @include('pages.dashboard.partials.customer-purchase-analytics')
        @endif

        @if (!$isRestrictedAdmin)
        <!-- ROW 3: 4 STANDALONE KPI CARDS PENJUALAN BARANG (Brand Harmonious Palette) -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="ref-kpi-card">
                    <div class="ref-kpi-icon ref-kpi-icon--stone">
                        <i class="ri-shopping-bag-3-line"></i>
                    </div>
                    <div class="overflow-hidden">
                        <span class="ref-kpi-overline">Total kuantitas terjual</span>
                        <h3 class="ref-kpi-value tabular-nums text-truncate" id="summary-total-qty">0 Pcs</h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="ref-kpi-card">
                    <div class="ref-kpi-icon ref-kpi-icon--emerald">
                        <i class="ri-money-dollar-circle-line"></i>
                    </div>
                    <div class="overflow-hidden">
                        <span class="ref-kpi-overline">Nilai penjualan</span>
                        <h3 class="ref-kpi-value tabular-nums text-truncate" id="summary-total-nominal">Rp 0</h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="ref-kpi-card">
                    <div class="ref-kpi-icon ref-kpi-icon--brand">
                        <i class="ri-trophy-line"></i>
                    </div>
                    <div class="overflow-hidden">
                        <span class="ref-kpi-overline">Jenis terpopuler</span>
                        <div class="ref-kpi-wrap" id="summary-top-jenis">-</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="ref-kpi-card">
                    <div class="ref-kpi-icon ref-kpi-icon--amber">
                        <i class="ri-stack-line"></i>
                    </div>
                    <div class="overflow-hidden">
                        <span class="ref-kpi-overline">Kategori terlaris</span>
                        <div class="ref-kpi-wrap" id="summary-top-kategori">-</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 3: JENIS BARANG YANG DIBELI (LEFT) & KATEGORI BARANG (RIGHT) -->
        <div class="row g-4 mb-4" id="card-statistik-barang">
            <!-- Left Card: Jenis Barang yang Dibeli -->
            <div class="col-xl-6">
                <div class="ref-glass-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                            <div>
                                <h4 class="ref-card-title">Volume & Nilai Penjualan per Jenis</h4>
                                <p class="ref-card-subtitle" id="jenis-barang-subtitle">
                                    Barang apa yang mendominasi penjualan? · {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('F Y') }}
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="segmented-control" role="group">
                                    <button type="button" class="segmented-item active" id="btn-metric-qty" onclick="switchJenisMetric('qty')">Qty (Pcs)</button>
                                    <button type="button" class="segmented-item" id="btn-metric-nominal" onclick="switchJenisMetric('nominal')">Nilai (Rp)</button>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Period Filter Strip for Barang -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                            <div class="segmented-control" role="group">
                                <button type="button" class="segmented-item btn-filter-barang" onclick="filterBarang('today', this)" id="btn-barang-today">Hari Ini</button>
                                <button type="button" class="segmented-item btn-filter-barang" onclick="filterBarang('week', this)" id="btn-barang-week">Minggu Ini</button>
                                <button type="button" class="segmented-item btn-filter-barang active" onclick="filterBarang('month', this)" id="btn-barang-month">Bulan Ini</button>
                                <button type="button" class="segmented-item btn-filter-barang" onclick="filterBarang('year', this)" id="btn-barang-year">Tahun Ini</button>
                                <button type="button" class="segmented-item btn-filter-barang" onclick="filterBarang('last_year', this)" id="btn-barang-lastyear">Tahun Lalu</button>
                            </div>
                            <button type="button" class="btn-custom-filter" onclick="toggleCustomFilter()" id="btn-barang-custom">
                                <i class="ri-equalizer-line"></i> Filter Kustom
                            </button>
                        </div>

                        <!-- Collapsible Custom Filter Panel for Barang -->
                        <div id="panel-custom-filter" class="mb-3 custom-filter-panel d-flex flex-wrap align-items-center" style="display: none !important; padding: 10px 14px; gap: 10px;">
                            <div class="segmented-control payment-segmented-control" id="barang-submode-group" role="group">
                                <button type="button" class="segmented-item barang-submode active" data-mode="date" onclick="setBarangSubmode('date')">Tanggal</button>
                                <button type="button" class="segmented-item barang-submode" data-mode="month" onclick="setBarangSubmode('month')">Bulan</button>
                                <button type="button" class="segmented-item barang-submode" data-mode="year" onclick="setBarangSubmode('year')">Tahun</button>
                                <button type="button" class="segmented-item barang-submode" data-mode="range" onclick="setBarangSubmode('range')">Rentang</button>
                            </div>
                            <div class="d-inline-flex align-items-center gap-2" id="barang-inputs-container">
                                <input type="text" id="barang-input-date" class="form-control form-control-sm dash-input barang-ctrl active dash-flatpickr" style="width: 140px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-d') }}" readonly placeholder="Pilih Tanggal">
                                <div id="barang-ctrl-month" class="barang-ctrl">
                                    <select id="barang-input-bulan" class="form-select form-select-sm dash-select" style="width: 115px; height: 32px;">
                                        @for ($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                    <select id="barang-input-tahun-month" class="form-select form-select-sm dash-select" style="width: 84px; height: 32px;">
                                        @for ($y = (int)date('Y'); $y >= 2022; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div id="barang-ctrl-year" class="barang-ctrl">
                                    <select id="barang-input-year" class="form-select form-select-sm dash-select" style="width: 90px; height: 32px;">
                                        @for ($y = (int)date('Y'); $y >= 2022; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div id="barang-ctrl-range" class="barang-ctrl">
                                    <input type="text" id="barang-range-start" class="form-control form-control-sm dash-input dash-flatpickr" style="width: 130px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-01') }}" readonly placeholder="Dari Tanggal">
                                    <span class="text-secondary fs-12">s/d</span>
                                    <input type="text" id="barang-range-end" class="form-control form-control-sm dash-input dash-flatpickr" style="width: 130px; height: 32px; text-align: center; font-weight: 600; cursor: pointer;" value="{{ date('Y-m-d') }}" readonly placeholder="Sampai Tanggal">
                                </div>
                            </div>
                            <button type="button" class="btn btn-dash-primary" onclick="applyCustomFilter()">Tampilkan</button>
                        </div>
                        <span class="d-none" id="label-periode-barang"></span>

                        <!-- Custom Progress-Track Horizontal List -->
                        <div id="chart_jenis_empty" class="text-center py-5 text-secondary" style="display: none;">
                            <i class="ri-inbox-line fs-32 d-block mb-2 opacity-50"></i>
                            <span class="fs-13 fw-medium">Tidak ada transaksi penjualan barang pada rentang tanggal ini.</span>
                            <p class="fs-12 text-muted mb-0 mt-1">Ubah pilihan tanggal atau klik tombol filter periode untuk memuat data.</p>
                        </div>
                        <div id="chart_jenis_barang" class="pt-1"></div>
                    </div>
                </div>
            </div>

            <!-- Right Card: Kategori Barang -->
            <div class="col-xl-6">
                <div class="ref-glass-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h4 class="ref-card-title">Kontribusi Kategori Barang</h4>
                            <span class="ref-teal-badge" id="badge-total-kategori">0 Kategori</span>
                        </div>
                        <p class="ref-card-subtitle mb-2">Bagaimana distribusi penjualan antar kelompok kategori produk?</p>
                    </div>

                    <div id="chart_kategori_empty" class="text-center py-5 text-secondary" style="display: none;">
                        <i class="ri-pie-chart-line fs-32 d-block mb-2 opacity-50"></i>
                        <span class="fs-13 fw-medium">Belum ada transaksi kategori pada periode terpilih.</span>
                        <p class="fs-12 text-muted mb-0 mt-1">Pilih filter periode lain untuk melihat distribusi kategori.</p>
                    </div>
                    <div id="chart_kategori_barang" class="apex-charts my-1" style="min-height: 205px;"></div>

                    <!-- Table Rincian Kategori -->
                    <div class="table-responsive mt-2" id="table-kategori-container" style="max-height: 210px; overflow-y: auto;">
                        <table class="ref-clean-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-center">Kuantitas</th>
                                    <th class="text-end">Nilai (Rp)</th>
                                    <th class="text-end">Pangsa</th>
                                </tr>
                            </thead>
                            <tbody id="table-kategori-body">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @endif

        <!-- ROW 4: PEMBELIAN BELUM DIBAYAR PER VENDOR (FULL-WIDTH INLINE PROGRESS TABLE) -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="ref-glass-card" id="card-hutang-vendor">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                        <div>
                            <h4 class="ref-card-title" id="pembelian-chart-title">Kewajiban Tagihan per Vendor</h4>
                            <p class="ref-card-subtitle" id="pembelian-chart-subtitle">
                                Vendor mana yang memiliki sisa tagihan berjalan terbesar untuk segera dilunasi?
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="dash-segmented-group" aria-label="Filter status vendor">
                                <button type="button" class="dash-btn-filter active" id="btn-filter-belum-lunas" onclick="setVendorStatusFilter('belum_lunas')">Belum Lunas</button>
                                <button type="button" class="dash-btn-filter" id="btn-filter-pending" onclick="setVendorStatusFilter('pending')">Pending</button>
                                @if (!$isRestrictedAdmin)
                                <button type="button" class="dash-btn-filter" id="btn-filter-lunas" onclick="setVendorStatusFilter('lunas')">Lunas</button>
                                @endif
                                <button type="button" class="dash-btn-filter" id="btn-filter-semua-status" onclick="setVendorStatusFilter('all')">Semua</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="ref-clean-table align-middle mb-0" id="tableDaftarVendor">
                            <thead>
                                <tr>
                                    <th style="width: 24%;">Vendor</th>
                                    <th style="width: 44%;">Proporsi sisa hutang</th>
                                    <th class="text-end" style="width: 16%;">Total beli</th>
                                    <th class="text-end" style="width: 16%;">Sisa tagihan</th>
                                </tr>
                            </thead>
                            <tbody id="vendor-tagihan-tbody">
                                <!-- Dynamic rows injected by renderVendorTable() -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if (Auth::check() && Auth::user()->hasRole('Pemilik', 'Admin', 'AdminTKB', 'Developer'))
        <!-- ROW 5: GRAFIK STOK BARANG, MATERIAL, INVENTARIS & TINTA (OWNER & ADMIN) -->
        <div class="row g-3 mb-4" id="card-grafik-stok">
            <div class="col-12">
                <div class="ref-glass-card">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h4 class="ref-card-title mb-1">Grafik Stok Barang, Material, Inventaris &amp; Tinta</h4>
                            <p class="ref-card-subtitle mb-0" id="stok-dash-subtitle">Pantau ketersediaan stok, item menipis, dan item habis di gudang secara cepat.</p>
                        </div>

                        <!-- Tab Selector: Stok Barang | Stok Material | Stok Inventaris | Stok Tinta -->
                        <div class="segmented-control" role="group" aria-label="Pilih Jenis Stok">
                            <button type="button" class="segmented-item active" data-stok-tab="barang">Stok Barang</button>
                            <button type="button" class="segmented-item" data-stok-tab="material">Stok Material</button>
                            <button type="button" class="segmented-item" data-stok-tab="inventaris">Stok Inventaris</button>
                            <button type="button" class="segmented-item" data-stok-tab="tinta">Stok Tinta</button>
                        </div>
                    </div>

                    <!-- 4 KPI Summary Boxes -->
                    <div class="stok-dash-kpi-grid">
                        <div class="inv-mgmt-kpi-box inv-mgmt-kpi-box--highlight">
                            <div class="inv-mgmt-kpi-label" id="stok-dash-kpi1-label">Total Item Terdaftar</div>
                            <div class="inv-mgmt-kpi-val tabular-nums" id="stok-dash-total-items">0 Item</div>
                            <div class="inv-mgmt-kpi-sub" id="stok-dash-total-items-sub">Stok Barang aktif</div>
                        </div>
                        <div class="inv-mgmt-kpi-box">
                            <div class="inv-mgmt-kpi-label" id="stok-dash-kpi2-label">Total Kuantitas Stok</div>
                            <div class="inv-mgmt-kpi-val tabular-nums" style="color: #10B981;" id="stok-dash-total-qty">0</div>
                            <div class="inv-mgmt-kpi-sub tabular-nums" id="stok-dash-total-nilai">Nilai: Rp 0</div>
                        </div>
                        <div class="inv-mgmt-kpi-box">
                            <div class="inv-mgmt-kpi-label" id="stok-dash-kpi3-label">Stok Menipis (&lt; 5)</div>
                            <div class="inv-mgmt-kpi-val tabular-nums" style="color: #F59E0B;" id="stok-dash-low-count">0 Item</div>
                            <div class="inv-mgmt-kpi-sub" id="stok-dash-kpi3-sub">Perlu segera restok</div>
                        </div>
                        <div class="inv-mgmt-kpi-box">
                            <div class="inv-mgmt-kpi-label" id="stok-dash-kpi4-label">Stok Habis (0)</div>
                            <div class="inv-mgmt-kpi-val tabular-nums" style="color: #EF4444;" id="stok-dash-zero-count">0 Item</div>
                            <div class="inv-mgmt-kpi-sub" id="stok-dash-kpi4-sub">Stok kosong di gudang</div>
                        </div>
                    </div>

                    <!-- Controls + Legend -->
                    <div class="inv-mgmt-chart-bar">
                        <div class="inv-mgmt-mini-controls flex-wrap">
                            <div id="stok-dash-kat-wrap" style="display: inline-flex; align-items: center;">
                                <select id="stok-dash-kat-filter" class="form-select form-select-sm dash-select" style="height: 30px; min-width: 155px; font-size: 12px;">
                                    <option value="all">Semua Kategori</option>
                                </select>
                            </div>

                            <div class="inv-mgmt-mini-seg d-none" id="stok-dash-tinta-mode-seg" title="Mode Tampilan Stok Tinta">
                                <button type="button" class="inv-mgmt-mini-btn is-active" data-tinta-mode="track_record">Track Record</button>
                                <button type="button" class="inv-mgmt-mini-btn" data-tinta-mode="jumlah">Jumlah Tinta</button>
                            </div>

                            <div id="stok-dash-tinta-item-wrap" class="d-none" style="align-items: center;">
                                <select id="stok-dash-tinta-item-filter" class="form-select form-select-sm dash-select" style="height: 30px; min-width: 155px; font-size: 12px;">
                                    <option value="all">Semua Tinta</option>
                                </select>
                            </div>

                            <div class="inv-mgmt-mini-seg" id="stok-dash-sort-seg" title="Urutan Daftar">
                                <button type="button" class="inv-mgmt-mini-btn is-active" data-stok-sort="desc">Tertinggi &darr;</button>
                                <button type="button" class="inv-mgmt-mini-btn" data-stok-sort="asc">Terendah &uarr;</button>
                                <button type="button" class="inv-mgmt-mini-btn" data-stok-sort="low">Menipis &amp; Habis</button>
                            </div>

                            <div class="inv-mgmt-mini-seg" id="stok-dash-avail-seg" title="Filter Ketersediaan Stok">
                                <button type="button" class="inv-mgmt-mini-btn is-active" data-stok-avail="available">Tersedia</button>
                                <button type="button" class="inv-mgmt-mini-btn" data-stok-avail="unavailable">Tidak Tersedia</button>
                                <button type="button" class="inv-mgmt-mini-btn" data-stok-avail="all">Semua</button>
                            </div>
                        </div>

                        <div class="inv-mgmt-legend" id="stok-dash-legend">
                            <span class="inv-mgmt-legend-item">
                                <span class="inv-mgmt-legend-dot" style="background: #10B981;"></span> Normal (&ge; 5)
                            </span>
                            <span class="inv-mgmt-legend-item">
                                <span class="inv-mgmt-legend-dot" style="background: #F59E0B;"></span> Menipis (1–4)
                            </span>
                            <span class="inv-mgmt-legend-item">
                                <span class="inv-mgmt-legend-dot" style="background: #EF4444;"></span> Habis (0)
                            </span>
                        </div>
                    </div>

                    <!-- List Container (Stok Barang, Material, Inventaris) -->
                    <div id="stok_dash_list_wrap" class="table-responsive" style="max-height: 410px; overflow-y: auto;">
                        <table class="ref-clean-table align-middle mb-0" id="stok_dash_list_table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 46px;">No</th>
                                    <th style="min-width: 220px;">Nama Item</th>
                                    <th style="width: 28%; min-width: 140px;">Proporsi Stok</th>
                                    <th class="text-end" style="width: 16%; min-width: 115px;" id="stok-dash-col-meta">Harga Jual</th>
                                    <th class="text-end" style="width: 18%; min-width: 125px;">Stok</th>
                                </tr>
                            </thead>
                            <tbody id="stok_dash_list_tbody"></tbody>
                        </table>
                    </div>

                    <!-- Chart Container (Track Record Stok Tinta) -->
                    <div id="stok_dash_chart_wrap" class="ref-chart-scroll-wrapper" style="position: relative; min-height: 300px; display: none;">
                        <div id="stok_dash_chart" class="apex-charts" dir="ltr"></div>
                    </div>

                    <div id="stok_dash_empty" class="text-center py-5 text-secondary" style="display: none;">
                        <i class="ri-inbox-line fs-32 d-block mb-2 opacity-50"></i>
                        <span class="fs-13 fw-medium">Tidak ada data stok yang sesuai filter.</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@section('plugins')
    <!-- apexcharts -->
    <script src="{{asset('libs/apexcharts/apexcharts.min.js')}}"></script>

    <!-- Dashboard Data Injection (Isolated to prevent any script breakage) -->
    <script id="dashboard-data-init">
        window.hourArrayJS = {!! json_encode($hourArray ?? []) !!};
        window.dateArrayJS = {!! json_encode($dateArray ?? []) !!};
        window.dateArrayLastYearJS = {!! json_encode($dateArrayLastYear ?? []) !!};
        window.weekArrayJS = {!! json_encode($weekArray ?? []) !!};
        window.monthArrayJS = {!! json_encode($monthArray ?? []) !!};
        window.monthArrayLastYearJS = {!! json_encode($monthArrayLastYear ?? []) !!};
        window.totalJamArrayJS = {!! json_encode($totalJamArray ?? []) !!};
        window.totalHarianArrayJS = {!! json_encode($totalHarianArray ?? []) !!};
        window.totalHarianLastYearArrayJS = {!! json_encode($totalHarianArrayLastYear ?? []) !!};
        window.totalMingguanArrayJS = {!! json_encode($totalMingguanArray ?? []) !!};
        window.totalBulananArrayJS = {!! json_encode($totalBulananArray ?? []) !!};
        window.totalBulananArrayLastYearJS = {!! json_encode($totalBulananArrayLastYear ?? []) !!};
        window.totalPerHari = {!! json_encode($jumlahPerHari ?? []) !!};
        window.totalPerMinggu = {!! json_encode($jumlahPerMinggu ?? []) !!};
        window.totalPerBulan = {!! json_encode($jumlahPerBulan ?? []) !!};
        window.totalPerTahun = {!! json_encode($jumlahPerTahun ?? []) !!};

        // Week
        window.datasWeekJS = {!! json_encode($datasInWeek ?? []) !!};
        window.percentInWeekJS = {!! json_encode($percentageInWeek ?? []) !!};
        window.percentNotPaidWeekJS = {!! json_encode($percentageNotPaidWeek ?? []) !!};
        window.percentCanceledWeekJS = {!! json_encode($percentageCanceledWeek ?? []) !!};

        // Month
        window.datasMonthJS = {!! json_encode($datasInMonth ?? []) !!};
        window.percentInMonthJS = {!! json_encode($percentageInMonth ?? []) !!};
        window.percentNotPaidMonthJS = {!! json_encode($percentageNotPaidMonth ?? []) !!};
        window.percentCanceledMonthJS = {!! json_encode($percentageCanceledMonth ?? []) !!};

        // Year
        window.datasYearJS = {!! json_encode($datasInYear ?? []) !!};
        window.percentInYearJS = {!! json_encode($percentageInYear ?? []) !!};
        window.percentNotPaidYearJS = {!! json_encode($percentageNotPaidYear ?? []) !!};
        window.percentCanceledYearJS = {!! json_encode($percentageCanceledYear ?? []) !!};

        // Last Year
        window.datasLastYearJS = {!! json_encode($datasInLastYear ?? []) !!};
        window.percentInLastYearJS = {!! json_encode($percentageInLastYear ?? []) !!};
        window.percentNotPaidLastYearJS = {!! json_encode($percentageNotPaidLastYear ?? []) !!};
        window.percentCanceledLastYearJS = {!! json_encode($percentageCanceledLastYear ?? []) !!};

        // PO
        window.hourArrayJSPO = {!! json_encode($hourArrayPO ?? []) !!};
        window.dateArrayJSPO = {!! json_encode($dateArrayPO ?? []) !!};
        window.weekArrayJSPO = {!! json_encode($weekArrayPO ?? []) !!};
        window.monthArrayJSPO = {!! json_encode($monthArrayPO ?? []) !!};
        window.totalJamArrayJSPO = {!! json_encode($totalJamArrayPO ?? []) !!};
        window.totalHarianArrayJSPO = {!! json_encode($totalHarianArrayPO ?? []) !!};
        window.totalMingguanArrayJSPO = {!! json_encode($totalMingguanArrayPO ?? []) !!};
        window.totalBulananArrayJSPO = {!! json_encode($totalBulananArrayPO ?? []) !!};
        window.totalPerHariPO = {!! json_encode($jumlahPerHariPO ?? []) !!};
        window.totalPerMingguPO = {!! json_encode($jumlahPerMingguPO ?? []) !!};
        window.totalPerBulanPO = {!! json_encode($jumlahPerBulanPO ?? []) !!};
        window.totalPerTahunPO = {!! json_encode($jumlahPerTahunPO ?? []) !!};

        window.lunasTodayPO = {!! json_encode($jumlahPOLunasToday ?? 0) !!};
        window.blmLunasTodayPO = {!! json_encode($jumlahPOBlmLunasToday ?? 0) !!};
        window.lunasWeekPO = {!! json_encode($jumlahPOLunasWeek ?? 0) !!};
        window.blmLunasWeekPO = {!! json_encode($jumlahPOBlmLunasWeek ?? 0) !!};
        window.lunasMonthPO = {!! json_encode($jumlahPOLunasMonth ?? 0) !!};
        window.blmLunasMonthPO = {!! json_encode($jumlahPOBlmLunasMonth ?? 0) !!};
        window.lunasYearPO = {!! json_encode($jumlahPOLunasYear ?? 0) !!};
        window.blmLunasYearPO = {!! json_encode($jumlahPOBlmLunasYear ?? 0) !!};

        window.countLunasYearJS = {!! json_encode($countLunasYear ?? 0) !!};
        window.countBlmLunasYearJS = {!! json_encode($countBlmLunasYear ?? 0) !!};
        window.countLunasMonthJS = {!! json_encode($countLunasMonth ?? 0) !!};
        window.countBlmLunasMonthJS = {!! json_encode($countBlmLunasMonth ?? 0) !!};
        window.countLunasWeekJS = {!! json_encode($countLunasWeek ?? 0) !!};
        window.countBlmLunasWeekJS = {!! json_encode($countBlmLunasWeek ?? 0) !!};
        window.countLunasLastYearJS = {!! json_encode($countLunasLastYear ?? 0) !!};
        window.countBlmLunasLastYearJS = {!! json_encode($countBlmLunasLastYear ?? 0) !!};
        window.countLunasTodayJS = {!! json_encode($countLunasToday ?? 0) !!};
        window.countBlmLunasTodayJS = {!! json_encode($countBlmLunasToday ?? 0) !!};

        window.namaVendor = {!! json_encode($datavendor ?? []) !!};
        window.totalSisa = {!! json_encode($datasisa ?? []) !!};
        window.allVendorData = {!! json_encode($vendorList ?? []) !!};
        window.dataPembelianInvoiceJS = {!! json_encode($dataPembelianInvoice ?? []) !!};
        window.daftarTagihanVendorJS = {!! json_encode($daftarTagihanVendor ?? []) !!};

        // Aliases for global scope
        var hourArrayJS = window.hourArrayJS;
        var dateArrayJS = window.dateArrayJS;
        var dateArrayLastYearJS = window.dateArrayLastYearJS;
        var weekArrayJS = window.weekArrayJS;
        var monthArrayJS = window.monthArrayJS;
        var monthArrayLastYearJS = window.monthArrayLastYearJS;
        var totalJamArrayJS = window.totalJamArrayJS;
        var totalHarianArrayJS = window.totalHarianArrayJS;
        var totalHarianLastYearArrayJS = window.totalHarianLastYearArrayJS;
        var totalMingguanArrayJS = window.totalMingguanArrayJS;
        var totalBulananArrayJS = window.totalBulananArrayJS;
        var totalBulananArrayLastYearJS = window.totalBulananArrayLastYearJS;
        var totalPerHari = window.totalPerHari;
        var totalPerMinggu = window.totalPerMinggu;
        var totalPerBulan = window.totalPerBulan;
        var totalPerTahun = window.totalPerTahun;
        var datasWeekJS = window.datasWeekJS;
        var percentInWeekJS = window.percentInWeekJS;
        var percentNotPaidWeekJS = window.percentNotPaidWeekJS;
        var percentCanceledWeekJS = window.percentCanceledWeekJS;
        var datasMonthJS = window.datasMonthJS;
        var percentInMonthJS = window.percentInMonthJS;
        var percentNotPaidMonthJS = window.percentNotPaidMonthJS;
        var percentCanceledMonthJS = window.percentCanceledMonthJS;
        var datasYearJS = window.datasYearJS;
        var percentInYearJS = window.percentInYearJS;
        var percentNotPaidYearJS = window.percentNotPaidYearJS;
        var percentCanceledYearJS = window.percentCanceledYearJS;
        var datasLastYearJS = window.datasLastYearJS;
        var percentInLastYearJS = window.percentInLastYearJS;
        var percentNotPaidLastYearJS = window.percentNotPaidLastYearJS;
        var percentCanceledLastYearJS = window.percentCanceledLastYearJS;
        var hourArrayJSPO = window.hourArrayJSPO;
        var dateArrayJSPO = window.dateArrayJSPO;
        var weekArrayJSPO = window.weekArrayJSPO;
        var monthArrayJSPO = window.monthArrayJSPO;
        var totalJamArrayJSPO = window.totalJamArrayJSPO;
        var totalHarianArrayJSPO = window.totalHarianArrayJSPO;
        var totalMingguanArrayJSPO = window.totalMingguanArrayJSPO;
        var totalBulananArrayJSPO = window.totalBulananArrayJSPO;
        var totalPerHariPO = window.totalPerHariPO;
        var totalPerMingguPO = window.totalPerMingguPO;
        var totalPerBulanPO = window.totalPerBulanPO;
        var totalPerTahunPO = window.totalPerTahunPO;
        var lunasTodayPO = window.lunasTodayPO;
        var blmLunasTodayPO = window.blmLunasTodayPO;
        var lunasWeekPO = window.lunasWeekPO;
        var blmLunasWeekPO = window.blmLunasWeekPO;
        var lunasMonthPO = window.lunasMonthPO;
        var blmLunasMonthPO = window.blmLunasMonthPO;
        var lunasYearPO = window.lunasYearPO;
        var blmLunasYearPO = window.blmLunasYearPO;
        var countLunasYearJS = window.countLunasYearJS;
        var countBlmLunasYearJS = window.countBlmLunasYearJS;
        var countLunasMonthJS = window.countLunasMonthJS;
        var countBlmLunasMonthJS = window.countBlmLunasMonthJS;
        var countLunasWeekJS = window.countLunasWeekJS;
        var countBlmLunasWeekJS = window.countBlmLunasWeekJS;
        var countLunasLastYearJS = window.countLunasLastYearJS;
        var countBlmLunasLastYearJS = window.countBlmLunasLastYearJS;
        var countLunasTodayJS = window.countLunasTodayJS;
        var countBlmLunasTodayJS = window.countBlmLunasTodayJS;
        var namaVendor = window.namaVendor;
        var totalSisa = window.totalSisa;
        var allVendorData = window.allVendorData;
        var dataPembelianInvoiceJS = window.dataPembelianInvoiceJS;
        var daftarTagihanVendorJS = window.daftarTagihanVendorJS;
    </script>

    <!-- Dashboard UI & Theme Logic -->
    <script>
        window.isDashboardAdminOnly = {{ $isRestrictedAdmin ? 'true' : 'false' }};
        var vendorStatusFilter = 'belum_lunas';

        function setVendorStatusFilter(status) {
            if (window.isDashboardAdminOnly && status === 'lunas') {
                status = 'all';
            }
            vendorStatusFilter = status;
            ['belum-lunas', 'pending', 'lunas', 'semua-status'].forEach(function(name) {
                var button = document.getElementById('btn-filter-' + name);
                if (!button) return;
                var isActive = (name === 'belum-lunas' && status === 'belum_lunas') ||
                               (name === 'pending' && status === 'pending') ||
                               (name === 'lunas' && status === 'lunas') ||
                               (name === 'semua-status' && status === 'all');
                button.classList.toggle('active', isActive);
            });
            renderVendorTable();
        }

        function renderVendorTable() {
            var tbody = document.getElementById('vendor-tagihan-tbody');
            if (!tbody) return;

            var list = window.daftarTagihanVendorJS || [];
            var filteredVendors = list.filter(function(row) {
                var isLunas = Number(row.sisa_tagihan) <= 0;
                var hasPending = Number(row.pending_count || 0) > 0 || Number(row.pending_tagihan || 0) > 0;

                if (window.isDashboardAdminOnly) {
                    // Admin tidak bisa melihat status Lunas; "Semua" = gabungan Belum Lunas & Pending
                    if (isLunas && !hasPending) return false;
                    if (vendorStatusFilter === 'pending') return hasPending;
                    if (vendorStatusFilter === 'belum_lunas') return !isLunas;
                    return !isLunas || hasPending;
                }

                if (vendorStatusFilter === 'all') return true;
                if (vendorStatusFilter === 'pending') return hasPending;
                if (vendorStatusFilter === 'lunas') return isLunas && !hasPending;
                return !isLunas;
            });

            // Urutkan dari sisa tagihan (atau pending) terbesar ke terkecil
            var sortedVendors = filteredVendors.slice().sort(function(a, b) {
                if (vendorStatusFilter === 'pending') {
                    var diffPend = Number(b.pending_tagihan || 0) - Number(a.pending_tagihan || 0);
                    if (diffPend !== 0) return diffPend;
                }
                var diffSisa = Number(b.sisa_tagihan || 0) - Number(a.sisa_tagihan || 0);
                if (diffSisa !== 0) return diffSisa;
                return Number(b.total_pembelian || 0) - Number(a.total_pembelian || 0);
            });

            if (sortedVendors.length === 0) {
                var emptyMsg = vendorStatusFilter === 'pending'
                    ? 'Tidak ada tagihan vendor berstatus Pending saat ini.'
                    : (vendorStatusFilter === 'belum_lunas'
                        ? 'Semua tagihan vendor telah lunas atau tidak ada pembelian berjalan pada periode ini.'
                        : 'Tidak ada data pembelian vendor yang sesuai dengan filter yang dipilih.');
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-secondary">' +
                    '<i class="ri-file-list-3-line fs-24 d-block mb-1 opacity-50"></i>' +
                    '<span class="fs-13 fw-medium">' + emptyMsg + '</span>' +
                    '<p class="fs-12 text-muted mb-0 mt-1">Pilih filter status "Semua" di atas untuk melihat riwayat lengkap.</p>' +
                    '</td></tr>';
                return;
            }

            var maxSisa = Math.max.apply(Math, sortedVendors.map(function(r) {
                return vendorStatusFilter === 'pending' ? (Number(r.pending_tagihan) || 0) : (Number(r.sisa_tagihan) || 0);
            })) || 1;

            var html = '';
            sortedVendors.forEach(function(row) {
                var pendingVal = Number(row.pending_tagihan) || 0;
                var pendingCnt = Number(row.pending_count) || 0;
                var sisaVal = vendorStatusFilter === 'pending' ? pendingVal : (Number(row.sisa_tagihan) || 0);
                var totalVal = Number(row.total_pembelian) || 0;
                var formattedTotal = totalVal.toLocaleString('id-ID');
                var formattedSisa = sisaVal.toLocaleString('id-ID');
                var isLunas = sisaVal <= 0 && pendingCnt === 0;
                var pct = sisaVal <= 0 ? 0 : Math.max(1.8, Math.min(100, (sisaVal / maxSisa) * 100));
                var pendingBadge = pendingCnt > 0
                    ? ' <span class="badge ms-1" style="background: rgba(56, 189, 248, 0.16); color: #38BDF8; font-size: 10.5px; font-weight: 600;">' + pendingCnt + ' Pending</span>'
                    : '';

                html += '<tr class="dash-row-anim">' +
                    '<td><span class="fw-bold text-white">' + (row.nama_vendor || '-') + '</span>' + pendingBadge + '</td>' +
                    '<td><div class="ref-vendor-track"><div class="ref-vendor-fill" data-target-width="' + pct.toFixed(1) + '%" style="width: ' + pct.toFixed(1) + '%;"></div></div></td>' +
                    '<td class="text-end tabular-nums" style="color: #94A3B8;">Rp ' + formattedTotal + '</td>' +
                    '<td class="text-end">' +
                    (isLunas
                        ? '<span class="ref-paid-pill">Lunas</span>'
                        : '<span class="ref-debt-pill tabular-nums">Rp ' + formattedSisa + '</span>') +
                    '</td>' +
                '</tr>';
            });

            tbody.innerHTML = html;
        }

        // ==========================================================================
        // CIRCULAR REVEAL THEME TRANSITION (View Transitions API)
        // ==========================================================================
        var isThemeTransitioning = false;

        function setThemeDOM(theme) {
            var isLight = theme === 'light';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-layout-mode', theme);
            document.documentElement.setAttribute('data-sidebar', isLight ? 'light' : 'dark');
            document.documentElement.classList.toggle('theme-light', isLight);
            document.documentElement.classList.toggle('theme-dark', !isLight);
            if (document.body) {
                document.body.classList.toggle('theme-light', isLight);
                document.body.classList.toggle('theme-dark', !isLight);
            }
            try {
                localStorage.setItem('ibekami_dash_theme', theme);
                sessionStorage.setItem('data-layout-mode', theme);
                sessionStorage.setItem('data-sidebar', isLight ? 'light' : 'dark');
            } catch (e) {
                console.warn('Storage is not available:', e);
            }
        }

        function updateButtonUI(theme) {
            var isLight = theme === 'light';
            var btnText = document.getElementById('theme-toggle-text');
            var btnIcon = document.getElementById('theme-toggle-icon');
            if (btnText) btnText.textContent = isLight ? 'Mode Gelap' : 'Mode Terang';
            if (btnIcon) btnIcon.className = isLight ? 'ri-moon-line fs-14' : 'ri-sun-line fs-14';
        }

        function updateAllChartsTheme(theme) {
            var isLight = theme === 'light';
            var labelColor = isLight ? '#64748B' : '#94A3B8';
            var gridColor = isLight ? '#E2E8F0' : 'rgba(255, 255, 255, 0.05)';
            var promises = [];

            if (window.chart) {
                try {
                    var p1 = window.chart.updateOptions({
                        xaxis: { labels: { style: { colors: labelColor } } },
                        yaxis: { labels: { style: { colors: labelColor } } },
                        grid: { borderColor: gridColor },
                        tooltip: { theme: isLight ? 'light' : 'dark' }
                    }, false, false);
                    if (p1 && typeof p1.then === 'function') promises.push(p1);
                } catch (e) {}
            }

            if (window.chartKategori) {
                try {
                    var p2 = window.chartKategori.updateOptions({
                        legend: { labels: { colors: isLight ? '#334155' : '#CBD5E1' } },
                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        value: { color: isLight ? '#0F172A' : '#FFFFFF' },
                                        name: { color: isLight ? '#64748B' : '#94A3B8' },
                                        total: { color: isLight ? '#64748B' : '#94A3B8' }
                                    }
                                }
                            }
                        }
                    }, false, false);
                    if (p2 && typeof p2.then === 'function') promises.push(p2);
                } catch (e) {}
            }

            if (window.charts) {
                try {
                    var p3 = window.charts.updateOptions({
                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        value: { color: isLight ? '#0F172A' : '#FFFFFF' },
                                        name: { color: isLight ? '#64748B' : '#94A3B8' },
                                        total: { color: isLight ? '#64748B' : '#94A3B8' }
                                    }
                                }
                            }
                        }
                    }, false, false);
                    if (p3 && typeof p3.then === 'function') promises.push(p3);
                } catch (e) {}
            }

            if (typeof syncStickyPaymentYAxis === 'function') {
                syncStickyPaymentYAxis();
            }

            if (typeof window.renderInvoiceMgmtChart === 'function') {
                window.renderInvoiceMgmtChart();
            }

            if (typeof window.renderStokDashChart === 'function') {
                window.renderStokDashChart();
            }

            if (typeof window.updateCustomerAnalyticsTheme === 'function') {
                window.updateCustomerAnalyticsTheme(theme);
            }

            if (promises.length > 0) {
                return Promise.all(promises);
            }
            return Promise.resolve();
        }

        function toggleDashboardTheme(event) {
            if (isThemeTransitioning) return;
            isThemeTransitioning = true;

            var current = 'dark';
            try {
                current = localStorage.getItem('ibekami_dash_theme') || (document.body.classList.contains('theme-light') ? 'light' : 'dark');
            } catch (e) {
                current = document.body.classList.contains('theme-light') ? 'light' : 'dark';
            }
            var targetTheme = current === 'light' ? 'dark' : 'light';

            var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var supportsViewTransition = typeof document.startViewTransition === 'function';

            if (!supportsViewTransition || prefersReducedMotion) {
                setThemeDOM(targetTheme);
                updateAllChartsTheme(targetTheme);
                updateButtonUI(targetTheme);
                isThemeTransitioning = false;
                return;
            }

            var btn = document.getElementById('btn-theme-toggle');
            if (btn) btn.classList.add('theme-switching');

            var x = window.innerWidth / 2;
            var y = window.innerHeight / 2;
            if (btn) {
                var rect = btn.getBoundingClientRect();
                x = rect.left + rect.width / 2;
                y = rect.top + rect.height / 2;
            }
            var endRadius = Math.hypot(
                Math.max(x, window.innerWidth - x),
                Math.max(y, window.innerHeight - y)
            );

            try {
                var transition = document.startViewTransition(function() {
                    setThemeDOM(targetTheme);
                    updateAllChartsTheme(targetTheme);
                    updateButtonUI(targetTheme);
                });

                if (transition && typeof transition.ready !== 'undefined') {
                    Promise.resolve(transition.ready).then(function() {
                        var anim = document.documentElement.animate(
                            {
                                clipPath: [
                                    'circle(0px at ' + x + 'px ' + y + 'px)',
                                    'circle(' + endRadius + 'px at ' + x + 'px ' + y + 'px)'
                                ]
                            },
                            {
                                duration: 850,
                                easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
                                pseudoElement: '::view-transition-new(root)'
                            }
                        );

                        if (anim && typeof anim.finished !== 'undefined') {
                            Promise.resolve(anim.finished).then(function() {
                                if (btn) setTimeout(function() { btn.classList.remove('theme-switching'); }, 80);
                                isThemeTransitioning = false;
                            }).catch(function() {
                                if (btn) btn.classList.remove('theme-switching');
                                isThemeTransitioning = false;
                            });
                        } else {
                            setTimeout(function() {
                                if (btn) btn.classList.remove('theme-switching');
                                isThemeTransitioning = false;
                            }, 850);
                        }
                    }).catch(function() {
                        if (btn) btn.classList.remove('theme-switching');
                        isThemeTransitioning = false;
                    });
                } else {
                    if (btn) btn.classList.remove('theme-switching');
                    isThemeTransitioning = false;
                }
            } catch (err) {
                console.warn('View transition fallback:', err);
                setThemeDOM(targetTheme);
                updateAllChartsTheme(targetTheme);
                updateButtonUI(targetTheme);
                if (btn) btn.classList.remove('theme-switching');
                isThemeTransitioning = false;
            }
        }

        // Restore saved theme on page load (Default to light)
        document.addEventListener('DOMContentLoaded', function() {
            var saved = 'light';
            try {
                saved = localStorage.getItem('ibekami_dash_theme') || 'light';
            } catch (e) {
                saved = 'light';
            }
            setThemeDOM(saved);
            updateButtonUI(saved);
            updateAllChartsTheme(saved);
            renderVendorTable();

            // Initialize Modern Flatpickr on Dashboard Date Inputs
            if (typeof flatpickr !== 'undefined') {
                flatpickr('.dash-flatpickr', {
                    dateFormat: "Y-m-d",
                    disableMobile: true,
                    animate: true
                });
            }
        });
    </script>
    @if (!$isRestrictedAdmin)
    <script src="{{asset('js/halaman/dashboard.js')}}?v=20261226e"></script>
    <script src="{{asset('js/halaman/dashboard-barang.js')}}?v=20261226e"></script>
    <script src="{{asset('js/halaman/dashboard-customer-analytics.js')}}?v=20261231d"></script>
    @endif
    <script>
        (function () {
            var invMgmtState = {
                filter: 'year',
                customType: 'date',
                sort: 'normal',      // 'normal' | 'desc' | 'asc'
                chartType: 'bar',    // 'bar' | 'line'
                metric: 'count',     // 'count' | 'amount'
                data: null,
                barLineInstance: null,
                donutInstance: null
            };

            function formatRp(num) {
                var n = Math.round(Number(num) || 0);
                return 'Rp ' + n.toLocaleString('id-ID');
            }

            function formatShortRp(num) {
                var n = Number(num) || 0;
                if (n >= 1e9) return 'Rp ' + (n / 1e9).toFixed(1).replace('.', ',') + ' M';
                if (n >= 1e6) return 'Rp ' + (n / 1e6).toFixed(1).replace('.', ',') + ' Jt';
                if (n >= 1e3) return 'Rp ' + Math.round(n / 1e3) + ' Rb';
                return 'Rp ' + Math.round(n);
            }

            function fetchInvoiceMgmtData() {
                var params = new URLSearchParams({ filter: invMgmtState.filter });
                if (invMgmtState.filter === 'custom') {
                    params.set('custom_type', invMgmtState.customType);
                    if (invMgmtState.customType === 'month_year') {
                        params.set('bulan', document.getElementById('inv-mgmt-bulan').value);
                        params.set('tahun', document.getElementById('inv-mgmt-tahun-month').value);
                    } else if (invMgmtState.customType === 'year_only') {
                        params.set('tahun', document.getElementById('inv-mgmt-tahun-only').value);
                    } else if (invMgmtState.customType === 'date') {
                        var singleDate = document.getElementById('inv-mgmt-single-date').value;
                        params.set('start_date', singleDate);
                        params.set('end_date', singleDate);
                    } else {
                        params.set('start_date', document.getElementById('inv-mgmt-start-date').value);
                        params.set('end_date', document.getElementById('inv-mgmt-end-date').value);
                    }
                }

                fetch("{{ route('dashboard.data-invoice-management') }}?" + params.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || res.status !== 'success') return;
                    invMgmtState.data = res;
                    var lunasCntEl = document.getElementById('inv-mgmt-lunas-count');
                    var lunasAmtEl = document.getElementById('inv-mgmt-lunas-amount');
                    if (lunasCntEl) lunasCntEl.textContent = (res.summary.lunas.count || 0) + ' Invoice';
                    if (lunasAmtEl) lunasAmtEl.textContent = formatRp(res.summary.lunas.amount);
                    document.getElementById('inv-mgmt-belum-count').textContent = (res.summary.belum_lunas.count || 0) + ' Invoice';
                    document.getElementById('inv-mgmt-belum-amount').textContent = formatRp(res.summary.belum_lunas.amount);
                    document.getElementById('inv-mgmt-batal-count').textContent = (res.summary.batal.count || 0) + ' Invoice';
                    document.getElementById('inv-mgmt-batal-amount').textContent = formatRp(res.summary.batal.amount);
                    renderInvoiceMgmtChart();
                })
                .catch(function (err) {
                    console.error('Gagal memuat statistik invoice management:', err);
                });
            }

            function renderInvoiceMgmtChart() {
                var chartEl = document.getElementById('invoice_mgmt_chart');
                var emptyEl = document.getElementById('invoice_mgmt_empty');
                if (!chartEl || !invMgmtState.data || typeof ApexCharts === 'undefined') return;

                if (invMgmtState.barLineInstance) {
                    try { invMgmtState.barLineInstance.destroy(); } catch (e) {}
                    invMgmtState.barLineInstance = null;
                }

                var d = invMgmtState.data;
                var isAdminOnly = !!window.isDashboardAdminOnly;
                var isAmount = invMgmtState.metric === 'amount';
                var isLight = document.body.classList.contains('theme-light');
                var labelColor = isLight ? '#64748B' : '#94A3B8';
                var gridColor = isLight ? '#E2E8F0' : 'rgba(255, 255, 255, 0.06)';
                var valFormatter = function (v) {
                    return isAmount ? formatRp(v) : (Math.round(v) + ' Invoice');
                };

                // Update Hero Total
                var lunasVal = isAdminOnly ? 0 : (isAmount ? d.summary.lunas.amount : d.summary.lunas.count);
                var belumVal = isAmount ? d.summary.belum_lunas.amount : d.summary.belum_lunas.count;
                var batalVal = isAmount ? d.summary.batal.amount : d.summary.batal.count;
                var totalVal = lunasVal + belumVal + batalVal;

                var totalHeroEl = document.getElementById('inv-mgmt-total-hero');
                var totalHeroSubEl = document.getElementById('inv-mgmt-total-hero-sub');
                if (totalHeroEl) {
                    totalHeroEl.textContent = isAmount
                        ? formatRp(d.summary.total_amount)
                        : (d.summary.total_count + ' Invoice');
                }
                if (totalHeroSubEl) {
                    totalHeroSubEl.textContent = isAmount
                        ? (d.summary.total_count + ' Invoice')
                        : formatRp(d.summary.total_amount);
                }

                var activeCountVal = (typeof d.summary.active_count !== 'undefined')
                    ? d.summary.active_count
                    : ((d.summary.lunas.count || 0) + (d.summary.belum_lunas.count || 0));
                var activeAmountVal = (typeof d.summary.active_amount !== 'undefined')
                    ? d.summary.active_amount
                    : ((d.summary.lunas.amount || 0) + (d.summary.belum_lunas.amount || 0));
                var activeHeroEl = document.getElementById('inv-mgmt-active-hero');
                var activeHeroSubEl = document.getElementById('inv-mgmt-active-hero-sub');
                if (activeHeroEl) {
                    activeHeroEl.textContent = isAmount
                        ? formatRp(activeAmountVal)
                        : (activeCountVal + ' Invoice');
                }
                if (activeHeroSubEl) {
                    activeHeroSubEl.textContent = isAmount
                        ? (activeCountVal + ' Invoice')
                        : formatRp(activeAmountVal);
                }

                if (!totalVal || totalVal <= 0) {
                    chartEl.style.display = 'none';
                    emptyEl.style.display = 'block';
                    return;
                }
                chartEl.style.display = 'block';
                emptyEl.style.display = 'none';

                // BAR CHART (Lunas disembunyikan khusus untuk Admin)
                var periodRows = (d.periods || []).slice();
                if (invMgmtState.sort === 'desc') {
                    periodRows.sort(function (a, b) {
                        var aVal = isAdminOnly
                            ? (isAmount ? (a.belum_amount + a.batal_amount) : (a.belum_count + a.batal_count))
                            : (isAmount ? a.total_amount : a.total_count);
                        var bVal = isAdminOnly
                            ? (isAmount ? (b.belum_amount + b.batal_amount) : (b.belum_count + b.batal_count))
                            : (isAmount ? b.total_amount : b.total_count);
                        return bVal - aVal;
                    });
                } else if (invMgmtState.sort === 'asc') {
                    periodRows.sort(function (a, b) {
                        var aVal = isAdminOnly
                            ? (isAmount ? (a.belum_amount + a.batal_amount) : (a.belum_count + a.batal_count))
                            : (isAmount ? a.total_amount : a.total_count);
                        var bVal = isAdminOnly
                            ? (isAmount ? (b.belum_amount + b.batal_amount) : (b.belum_count + b.batal_count))
                            : (isAmount ? b.total_amount : b.total_count);
                        return aVal - bVal;
                    });
                }

                // Ensure well-spaced bars & non-overlapping X labels across ALL devices (320px HP, Tablet, Laptop)
                var xTitleText = d.xaxis_title || '';
                var perBarPx = xTitleText ? 28 : 44;
                var minChartW = (periodRows.length * perBarPx) + 54;
                chartEl.style.minWidth = (periodRows.length > 5) ? (minChartW + 'px') : '';
                var monthCapEl = document.getElementById('inv-mgmt-month-caption');
                if (monthCapEl) {
                    if (xTitleText) {
                        monthCapEl.textContent = xTitleText;
                        monthCapEl.style.display = 'block';
                    } else {
                        monthCapEl.style.display = 'none';
                    }
                }

                var chartSeries = isAdminOnly
                    ? [
                        { name: 'Belum Lunas', data: periodRows.map(function (r) { return isAmount ? r.belum_amount : r.belum_count; }) },
                        { name: 'Batal', data: periodRows.map(function (r) { return isAmount ? r.batal_amount : r.batal_count; }) }
                    ]
                    : [
                        { name: 'Lunas', data: periodRows.map(function (r) { return isAmount ? r.lunas_amount : r.lunas_count; }) },
                        { name: 'Belum Lunas', data: periodRows.map(function (r) { return isAmount ? r.belum_amount : r.belum_count; }) },
                        { name: 'Batal', data: periodRows.map(function (r) { return isAmount ? r.batal_amount : r.batal_count; }) }
                    ];
                var chartColors = isAdminOnly
                    ? ['#F59E0B', '#EF4444']
                    : ['#10B981', '#F59E0B', '#EF4444'];

                var leftOptions = {
                    chart: {
                        type: 'bar',
                        height: 275,
                        stacked: true,
                        toolbar: { show: false },
                        fontFamily: 'Plus Jakarta Sans, sans-serif',
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 420,
                            animateGradually: {
                                enabled: false
                            },
                            dynamicAnimation: {
                                enabled: true,
                                speed: 350
                            }
                        }
                    },
                    series: chartSeries,
                    xaxis: {
                        categories: periodRows.map(function (r) { return r.label; }),
                        labels: {
                            rotate: 0,
                            hideOverlappingLabels: false,
                            style: { colors: labelColor, fontSize: '11.5px', fontWeight: 600 }
                        },
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    yaxis: {
                        labels: {
                            style: { colors: labelColor, fontSize: '11.5px' },
                            formatter: function (v) { return isAmount ? formatShortRp(v) : Math.round(v); }
                        }
                    },
                    colors: chartColors,
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            borderRadiusApplication: 'end',
                            borderRadiusWhenStacked: 'last',
                            columnWidth: periodRows.length > 14 ? '58%' : '46%'
                        }
                    },
                    stroke: { show: false },
                    markers: { size: 0 },
                    dataLabels: { enabled: false },
                    legend: { show: false },
                    grid: { borderColor: gridColor, strokeDashArray: 4 },
                    tooltip: {
                        theme: isLight ? 'light' : 'dark',
                        shared: true,
                        intersect: false,
                        custom: function (opts) {
                            var row = periodRows[opts.dataPointIndex];
                            if (!row) return '';

                            var esc = function (s) {
                                return String(s || '')
                                    .replace(/&/g, '&amp;')
                                    .replace(/</g, '&lt;')
                                    .replace(/>/g, '&gt;')
                                    .replace(/"/g, '&quot;');
                            };

                            var title = xTitleText ? ('Tanggal ' + row.label + ' ' + xTitleText) : row.label;
                            var bg = isLight ? '#FFFFFF' : '#0F172A';
                            var fg = isLight ? '#0F172A' : '#F8FAFC';
                            var muted = isLight ? '#64748B' : '#94A3B8';
                            var border = isLight ? 'rgba(15,23,42,0.10)' : 'rgba(255,255,255,0.12)';
                            var subBg = isLight ? '#F8FAFC' : 'rgba(255,255,255,0.04)';

                            var buildDetailList = function (list, dotColor) {
                                if (!Array.isArray(list) || list.length === 0) return '';
                                var maxShow = 8;
                                var shown = list.slice(0, maxShow);
                                var extra = list.length - shown.length;
                                var htmlList = '<div style="margin:4px 0 6px 0;padding:6px 8px;border-radius:6px;background:' + subBg + ';border-left:2px solid ' + dotColor + ';">';
                                shown.forEach(function (item) {
                                    htmlList += '<div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:2px 8px;font-size:11px;line-height:1.45;margin-bottom:3px;">'
                                        + '<span style="color:' + fg + ';flex:1 1 130px;min-width:0;word-break:break-word;">• ' + esc(item.nama) + (item.invoice && item.invoice !== '-' ? ' <span style="color:' + muted + ';font-size:10px;">(' + esc(item.invoice) + ')</span>' : '') + '</span>'
                                        + '<span style="color:' + muted + ';font-weight:600;white-space:nowrap;flex-shrink:0;">' + formatRp(item.nominal) + '</span>'
                                        + '</div>';
                                });
                                if (extra > 0) {
                                    htmlList += '<div style="font-size:10.5px;color:' + muted + ';font-style:italic;margin-top:2px;">+ ' + extra + ' lainnya...</div>';
                                }
                                htmlList += '</div>';
                                return htmlList;
                            };

                            var bodyHtml = '';
                            if (!isAdminOnly) {
                                bodyHtml += '<div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:4px 12px;font-size:12px;margin-bottom:4px;">'
                                    + '<span style="display:inline-flex;align-items:center;gap:6px;color:' + muted + ';"><span style="width:8px;height:8px;border-radius:50%;background:#10B981;display:inline-block;"></span>Lunas</span>'
                                    + '<strong style="color:#10B981;white-space:nowrap;">' + (row.lunas_count || 0) + ' Inv (' + formatRp(row.lunas_amount) + ')</strong>'
                                    + '</div>';
                            }

                            bodyHtml += '<div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:4px 12px;font-size:12px;margin-bottom:3px;">'
                                + '<span style="display:inline-flex;align-items:center;gap:6px;color:' + muted + ';"><span style="width:8px;height:8px;border-radius:50%;background:#F59E0B;display:inline-block;"></span>Belum Lunas</span>'
                                + '<strong style="color:#F59E0B;white-space:nowrap;">' + (row.belum_count || 0) + ' Inv (' + formatRp(row.belum_amount) + ')</strong>'
                                + '</div>';
                            bodyHtml += buildDetailList(row.belum_details, '#F59E0B');

                            bodyHtml += '<div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:4px 12px;font-size:12px;margin-top:4px;margin-bottom:3px;">'
                                + '<span style="display:inline-flex;align-items:center;gap:6px;color:' + muted + ';"><span style="width:8px;height:8px;border-radius:50%;background:#EF4444;display:inline-block;"></span>Batal</span>'
                                + '<strong style="color:#EF4444;white-space:nowrap;">' + (row.batal_count || 0) + ' Inv (' + formatRp(row.batal_amount) + ')</strong>'
                                + '</div>';
                            bodyHtml += buildDetailList(row.batal_details, '#EF4444');

                            return '<div style="background:' + bg + ';color:' + fg + ';padding:10px 14px;border-radius:10px;width:100%;min-width:0;max-width:340px;box-sizing:border-box;border:1px solid ' + border + ';box-shadow:0 10px 25px rgba(0,0,0,0.22);font-family:Plus Jakarta Sans,sans-serif;white-space:normal;">'
                                + '<div style="font-weight:700;font-size:12.5px;padding-bottom:6px;margin-bottom:6px;border-bottom:1px solid ' + border + ';">' + esc(title) + '</div>'
                                + bodyHtml
                                + '</div>';
                        }
                    }
                };
                invMgmtState.barLineInstance = new ApexCharts(chartEl, leftOptions);
                invMgmtState.barLineInstance.render();
            }

            window.renderInvoiceMgmtChart = renderInvoiceMgmtChart;

            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-inv-filter]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-inv-filter]').forEach(function (b) { b.classList.remove('active'); });
                        btn.classList.add('active');
                        document.getElementById('inv-mgmt-custom-toggle').classList.remove('active');
                        document.getElementById('inv-mgmt-custom-panel').style.display = 'none';
                        invMgmtState.filter = btn.getAttribute('data-inv-filter');
                        fetchInvoiceMgmtData();
                    });
                });

                var customBtn = document.getElementById('inv-mgmt-custom-toggle');
                var customPanel = document.getElementById('inv-mgmt-custom-panel');
                if (customBtn && customPanel) {
                    customBtn.addEventListener('click', function () {
                        var isOpen = customPanel.style.display === 'flex';
                        customPanel.style.display = isOpen ? 'none' : 'flex';
                    });
                }
                document.querySelectorAll('.inv-mgmt-submode').forEach(function (subBtn) {
                    subBtn.addEventListener('click', function () {
                        document.querySelectorAll('.inv-mgmt-submode').forEach(function (b) { b.classList.remove('active'); });
                        subBtn.classList.add('active');
                        var v = subBtn.getAttribute('data-submode');
                        invMgmtState.customType = v;
                        document.getElementById('inv-mgmt-single-date').style.display = (v === 'date') ? '' : 'none';
                        document.getElementById('inv-mgmt-ctrl-month').style.display = (v === 'month_year') ? 'inline-flex' : 'none';
                        document.getElementById('inv-mgmt-ctrl-year').style.display = (v === 'year_only') ? 'inline-flex' : 'none';
                        document.getElementById('inv-mgmt-ctrl-range').style.display = (v === 'range') ? 'inline-flex' : 'none';
                    });
                });
                var applyCustomBtn = document.getElementById('inv-mgmt-apply-custom');
                if (applyCustomBtn) {
                    applyCustomBtn.addEventListener('click', function () {
                        document.querySelectorAll('[data-inv-filter]').forEach(function (b) { b.classList.remove('active'); });
                        customBtn.classList.add('active');
                        invMgmtState.filter = 'custom';
                        fetchInvoiceMgmtData();
                    });
                }

                document.querySelectorAll('[data-inv-sort]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-inv-sort]').forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');
                        invMgmtState.sort = btn.getAttribute('data-inv-sort');
                        renderInvoiceMgmtChart();
                    });
                });

                document.querySelectorAll('[data-inv-chart]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-inv-chart]').forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');
                        invMgmtState.chartType = btn.getAttribute('data-inv-chart');
                        renderInvoiceMgmtChart();
                    });
                });

                document.querySelectorAll('[data-inv-metric]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-inv-metric]').forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');
                        invMgmtState.metric = btn.getAttribute('data-inv-metric');
                        renderInvoiceMgmtChart();
                    });
                });

                fetchInvoiceMgmtData();
            });
        })();
    </script>
    @if (Auth::check() && Auth::user()->hasRole('Pemilik', 'Admin', 'AdminTKB', 'Developer'))
    <script>
        (function () {
            var stokState = {
                tab: 'barang',             // 'barang' | 'material' | 'inventaris' | 'tinta'
                kategori: 'all',
                sort: 'desc',              // 'desc' | 'asc' | 'low'
                avail: 'available',        // 'available' | 'unavailable' | 'all'
                tintaMode: 'track_record', // 'track_record' | 'jumlah'
                tintaItem: 'all',
                data: null,
                chartInstance: null
            };

            function formatRpStok(num) {
                var n = Math.round(Number(num) || 0);
                return 'Rp ' + n.toLocaleString('id-ID');
            }

            function truncateLabel(str, maxLen) {
                var s = String(str || '-').trim();
                return s.length > maxLen ? (s.slice(0, maxLen - 1) + '…') : s;
            }

            function escapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function fetchStokDashData() {
                fetch("{{ route('dashboard.data-stok') }}", {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || res.status !== 'success') return;
                    stokState.data = res;

                    // Populate kategori dropdown for Stok Barang
                    var katSelect = document.getElementById('stok-dash-kat-filter');
                    if (katSelect && res.barang && Array.isArray(res.barang.categories)) {
                        katSelect.innerHTML = '<option value="all">Semua Kategori (' + res.barang.summary.total_items + ')</option>';
                        res.barang.categories.forEach(function (kat) {
                            var opt = document.createElement('option');
                            opt.value = String(kat.id);
                            opt.textContent = kat.nama + ' (' + kat.count + ')';
                            katSelect.appendChild(opt);
                        });
                    }

                    // Populate dropdown pilih produk tinta (jika > 1 tinta)
                    var tintaSelect = document.getElementById('stok-dash-tinta-item-filter');
                    if (tintaSelect && res.tinta && Array.isArray(res.tinta.items)) {
                        tintaSelect.innerHTML = '<option value="all">Semua Tinta (' + res.tinta.items.length + ')</option>';
                        res.tinta.items.forEach(function (t) {
                            var opt = document.createElement('option');
                            opt.value = String(t.id);
                            opt.textContent = t.nama + ' (' + t.kode + ')';
                            tintaSelect.appendChild(opt);
                        });
                    }

                    renderStokDashChart();
                })
                .catch(function (err) {
                    console.error('Gagal memuat grafik stok:', err);
                });
            }

            function renderStokDashChart() {
                var chartWrapEl = document.getElementById('stok_dash_chart_wrap');
                var chartEl = document.getElementById('stok_dash_chart');
                var listWrapEl = document.getElementById('stok_dash_list_wrap');
                var listTbodyEl = document.getElementById('stok_dash_list_tbody');
                var emptyEl = document.getElementById('stok_dash_empty');
                if (!stokState.data) return;

                if (stokState.chartInstance) {
                    try { stokState.chartInstance.destroy(); } catch (e) {}
                    stokState.chartInstance = null;
                }

                var dataset = stokState.data[stokState.tab];
                if (!dataset) return;

                var katWrap = document.getElementById('stok-dash-kat-wrap');
                if (katWrap) {
                    var isBarangTab = (stokState.tab === 'barang');
                    katWrap.style.display = isBarangTab ? 'inline-flex' : 'none';
                    katWrap.classList.toggle('d-none', !isBarangTab);
                }

                var sortSeg = document.getElementById('stok-dash-sort-seg');
                var availSeg = document.getElementById('stok-dash-avail-seg');
                var tintaModeSeg = document.getElementById('stok-dash-tinta-mode-seg');
                var tintaItemWrap = document.getElementById('stok-dash-tinta-item-wrap');
                var legendEl = document.getElementById('stok-dash-legend');
                var subtitleEl = document.getElementById('stok-dash-subtitle');
                var isLight = document.body.classList.contains('theme-light');
                var labelColor = isLight ? '#64748B' : '#94A3B8';
                var gridColor = isLight ? '#E2E8F0' : 'rgba(255, 255, 255, 0.06)';

                var isTintaTab = (stokState.tab === 'tinta');
                if (tintaModeSeg) {
                    tintaModeSeg.classList.toggle('d-none', !isTintaTab);
                    tintaModeSeg.style.display = isTintaTab ? 'inline-flex' : 'none';
                }
                if (tintaItemWrap) {
                    var showTintaSelect = isTintaTab && stokState.tintaMode === 'track_record' && (dataset.items || []).length > 1;
                    tintaItemWrap.classList.toggle('d-none', !showTintaSelect);
                    tintaItemWrap.style.display = showTintaSelect ? 'inline-flex' : 'none';
                }

                // ==========================================================
                // MODE KHUSUS TAB "STOK TINTA" -> FILTER "TRACK RECORD"
                // ==========================================================
                if (isTintaTab && stokState.tintaMode === 'track_record') {
                    if (listWrapEl) listWrapEl.style.display = 'none';
                    if (sortSeg) sortSeg.style.display = 'none';
                    if (availSeg) availSeg.style.display = 'none';
                    if (subtitleEl) subtitleEl.textContent = 'Track record perubahan stok tinta dari waktu ke waktu berdasarkan riwayat pembaruan data.';
                    if (legendEl) {
                        legendEl.innerHTML = '<span class="inv-mgmt-legend-item"><span class="inv-mgmt-legend-dot" style="background: #0EA5E9;"></span> Track Record Stok Tinta</span>';
                    }

                    var tintaSummary = dataset.summary || {};
                    var tintaItems = dataset.items || [];
                    var historyList = (dataset.history || []).slice();
                    if (stokState.tintaItem !== 'all') {
                        historyList = historyList.filter(function (h) {
                            return String(h.tinta_id) === String(stokState.tintaItem);
                        });
                    }
                    var lastEntry = historyList.length > 0 ? historyList[historyList.length - 1] : null;
                    var lastDelta = lastEntry ? Number(lastEntry.selisih || 0) : 0;
                    var lastDeltaText = lastEntry
                        ? (lastDelta > 0 ? ('+' + lastDelta.toLocaleString('id-ID')) : lastDelta.toLocaleString('id-ID'))
                        : '0';
                    var lastDeltaColor = lastDelta > 0 ? '#10B981' : (lastDelta < 0 ? '#EF4444' : '#38BDF8');

                    document.getElementById('stok-dash-kpi1-label').textContent = 'Total Produk Tinta';
                    document.getElementById('stok-dash-total-items').textContent = (tintaSummary.total_items || tintaItems.length).toLocaleString('id-ID') + ' Item';
                    document.getElementById('stok-dash-total-items-sub').textContent = tintaItems.length === 1 ? tintaItems[0].nama : 'Produk tinta aktif';

                    document.getElementById('stok-dash-kpi2-label').textContent = 'Stok Tinta Saat Ini';
                    document.getElementById('stok-dash-total-qty').textContent = (tintaSummary.total_stok || 0).toLocaleString('id-ID') + ' ' + (tintaItems[0] ? (tintaItems[0].satuan || 'Pcs') : 'Pcs');
                    document.getElementById('stok-dash-total-nilai').textContent = 'Nilai Jual: ' + formatRpStok(tintaSummary.total_nilai || 0);

                    document.getElementById('stok-dash-kpi3-label').textContent = 'Riwayat Perubahan';
                    document.getElementById('stok-dash-low-count').textContent = historyList.length.toLocaleString('id-ID') + ' Catatan';
                    document.getElementById('stok-dash-low-count').style.color = '#0EA5E9';
                    document.getElementById('stok-dash-kpi3-sub').textContent = 'Total track record tercatat';

                    document.getElementById('stok-dash-kpi4-label').textContent = 'Perubahan Terakhir';
                    document.getElementById('stok-dash-zero-count').textContent = lastDeltaText;
                    document.getElementById('stok-dash-zero-count').style.color = lastDeltaColor;
                    document.getElementById('stok-dash-kpi4-sub').textContent = lastEntry ? lastEntry.tanggal_full : 'Belum ada perubahan';

                    if (historyList.length === 0 || !chartEl || typeof ApexCharts === 'undefined') {
                        if (chartWrapEl) chartWrapEl.style.display = 'none';
                        if (emptyEl) emptyEl.style.display = 'block';
                        return;
                    }
                    if (chartWrapEl) chartWrapEl.style.display = 'block';
                    chartEl.style.display = 'block';
                    if (emptyEl) emptyEl.style.display = 'none';

                    var tintaPalette = ['#0EA5E9', '#F97316', '#10B981', '#8B5CF6', '#EC4899', '#EAB308', '#14B8A6', '#EF4444'];
                    var seriesOrder = [];
                    var seriesMap = {};

                    historyList.forEach(function (h, idx) {
                        var key = String(h.tinta_id || h.kode || h.nama || 'tinta');
                        if (!seriesMap[key]) {
                            var colorIdx = seriesOrder.length % tintaPalette.length;
                            seriesMap[key] = {
                                key: key,
                                name: h.nama + (h.kode && h.kode !== '-' ? (' (' + h.kode + ')') : ''),
                                color: tintaPalette[colorIdx],
                                points: []
                            };
                            seriesOrder.push(seriesMap[key]);
                        }
                        var ts = Number(h.timestamp_ms) || (Date.now() + idx * 60000);
                        seriesMap[key].points.push({
                            x: ts,
                            y: Number(h.stok_baru) || 0,
                            meta: h
                        });
                    });

                    // Pastikan titik dalam masing-masing garis terurut kronologis
                    seriesOrder.forEach(function (sg) {
                        sg.points.sort(function (a, b) { return a.x - b.x; });
                    });

                    // Update legenda dengan warna tersendiri untuk setiap garis tinta
                    if (legendEl) {
                        legendEl.innerHTML = seriesOrder.map(function (sg) {
                            return '<span class="inv-mgmt-legend-item">'
                                + '<span class="inv-mgmt-legend-dot" style="background:' + sg.color + ';"></span> '
                                + escapeHtml(sg.name)
                                + '</span>';
                        }).join('');
                    }

                    var totalPoints = historyList.length;
                    chartEl.style.minWidth = '';

                    var tintaOptions = {
                        chart: {
                            type: 'line',
                            height: 310,
                            toolbar: { show: false },
                            zoom: { enabled: false },
                            fontFamily: 'Plus Jakarta Sans, sans-serif',
                            animations: { enabled: true, easing: 'easeinout', speed: 380 }
                        },
                        series: seriesOrder.map(function (sg) {
                            return {
                                name: sg.name,
                                data: sg.points.map(function (pt) { return { x: pt.x, y: pt.y }; })
                            };
                        }),
                        xaxis: {
                            type: 'datetime',
                            labels: {
                                datetimeUTC: false,
                                format: 'dd MMM',
                                style: { colors: labelColor, fontSize: '11px', fontWeight: 600 }
                            },
                            axisBorder: { show: false },
                            axisTicks: { show: false }
                        },
                        yaxis: {
                            min: 0,
                            labels: {
                                style: { colors: labelColor, fontSize: '11.5px' },
                                formatter: function (v) { return Math.round(v).toLocaleString('id-ID'); }
                            }
                        },
                        colors: seriesOrder.map(function (sg) { return sg.color; }),
                        stroke: { curve: 'straight', width: 3 },
                        markers: {
                            size: 6,
                            strokeColors: isLight ? '#FFFFFF' : '#0F172A',
                            strokeWidth: 2,
                            hover: { size: 8 }
                        },
                        dataLabels: {
                            enabled: totalPoints <= 24,
                            offsetY: -8,
                            style: {
                                fontSize: '10.5px',
                                fontWeight: 700
                            },
                            background: {
                                enabled: true,
                                foreColor: isLight ? '#0F172A' : '#F8FAFC',
                                borderRadius: 4,
                                padding: 3,
                                opacity: isLight ? 0.85 : 0.75,
                                borderWidth: 0
                            },
                            formatter: function (val) { return Math.round(val).toLocaleString('id-ID'); }
                        },
                        legend: { show: false },
                        grid: { borderColor: gridColor, strokeDashArray: 4 },
                        tooltip: {
                            enabled: true,
                            shared: false,
                            intersect: true,
                            custom: function (opts) {
                                var sg = seriesOrder[opts.seriesIndex];
                                var pt = sg && sg.points[opts.dataPointIndex];
                                var h = pt && pt.meta;
                                if (!h) return '';
                                var dNum = Number(h.selisih || 0);
                                var dColor = dNum > 0 ? '#10B981' : (dNum < 0 ? '#EF4444' : '#94A3B8');
                                var dLabel = dNum > 0 ? ('+' + dNum.toLocaleString('id-ID')) : dNum.toLocaleString('id-ID');
                                var stokChangeRow = h.stok_lama !== null && h.stok_lama !== undefined
                                    ? '<div style="display:flex;justify-content:space-between;gap:14px;font-size:12px;margin-bottom:3px;"><span style="color:#94A3B8;">Perubahan:</span><strong>' + Number(h.stok_lama).toLocaleString('id-ID') + ' &rarr; ' + Number(h.stok_baru).toLocaleString('id-ID') + ' <span style="color:' + dColor + ';">(' + dLabel + ')</span></strong></div>'
                                    : '<div style="display:flex;justify-content:space-between;gap:14px;font-size:12px;margin-bottom:3px;"><span style="color:#94A3B8;">Stok Tercatat:</span><strong style="color:' + sg.color + ';">' + Number(h.stok_baru).toLocaleString('id-ID') + ' ' + escapeHtml(h.satuan || 'Pcs') + '</strong></div>';

                                return '<div style="background:#0F172A;color:#F8FAFC;padding:10px 14px;border-radius:10px;min-width:225px;box-shadow:0 10px 25px rgba(0,0,0,0.28);font-family:Plus Jakarta Sans,sans-serif;border-top:3px solid ' + sg.color + ';">'
                                    + '<div style="font-weight:700;font-size:13px;padding-bottom:6px;margin-bottom:6px;border-bottom:1px solid rgba(255,255,255,0.12);">' + escapeHtml(h.nama) + ' <span style="color:#94A3B8;font-size:11px;font-weight:500;">(' + escapeHtml(h.kode) + ')</span></div>'
                                    + '<div style="display:flex;justify-content:space-between;gap:14px;font-size:12px;margin-bottom:3px;"><span style="color:#94A3B8;">Waktu:</span><strong>' + escapeHtml(h.tanggal_full) + '</strong></div>'
                                    + stokChangeRow
                                    + '<div style="display:flex;justify-content:space-between;gap:14px;font-size:12px;"><span style="color:#94A3B8;">Oleh:</span><strong>' + escapeHtml(h.oleh || '-') + '</strong></div>'
                                    + '</div>';
                            }
                        }
                    };

                    stokState.chartInstance = new ApexCharts(chartEl, tintaOptions);
                    stokState.chartInstance.render();
                    return;
                }

                // Restore UI controls & labels for Barang / Material / Inventaris
                if (sortSeg) sortSeg.style.display = 'inline-flex';
                if (availSeg) availSeg.style.display = 'inline-flex';
                if (subtitleEl) subtitleEl.textContent = 'Pantau ketersediaan stok, item menipis, dan item habis di gudang secara cepat.';
                if (legendEl) {
                    legendEl.innerHTML = '<span class="inv-mgmt-legend-item"><span class="inv-mgmt-legend-dot" style="background: #10B981;"></span> Normal (&ge; 5)</span>'
                        + '<span class="inv-mgmt-legend-item"><span class="inv-mgmt-legend-dot" style="background: #F59E0B;"></span> Menipis (1–4)</span>'
                        + '<span class="inv-mgmt-legend-item"><span class="inv-mgmt-legend-dot" style="background: #EF4444;"></span> Habis (0)</span>';
                }
                document.getElementById('stok-dash-kpi1-label').textContent = 'Total Item Terdaftar';
                document.getElementById('stok-dash-kpi2-label').textContent = 'Total Kuantitas Stok';
                document.getElementById('stok-dash-kpi3-label').textContent = 'Stok Menipis (< 5)';
                document.getElementById('stok-dash-low-count').style.color = '#F59E0B';
                document.getElementById('stok-dash-kpi3-sub').textContent = 'Perlu segera restok';
                document.getElementById('stok-dash-kpi4-label').textContent = 'Stok Habis (0)';
                document.getElementById('stok-dash-zero-count').style.color = '#EF4444';
                document.getElementById('stok-dash-kpi4-sub').textContent = 'Stok kosong di gudang';

                var items = (dataset.items || []).slice();
                if (stokState.tab === 'barang' && stokState.kategori !== 'all') {
                    items = items.filter(function (it) {
                        return String(it.kategori_id) === String(stokState.kategori);
                    });
                }

                // Compute summary based on active tab & category filter
                var totalItems = items.length;
                var totalQty = 0;
                var lowCount = 0;
                var zeroCount = 0;
                var totalNilai = 0;

                items.forEach(function (it) {
                    var s = Number(it.stok) || 0;
                    totalQty += s;
                    totalNilai += Number(it.nilai_stok || 0);
                    if (s <= 0) zeroCount++;
                    else if (s < 5) lowCount++;
                });

                var tabSubLabel = stokState.tab === 'barang'
                    ? 'Stok Barang aktif'
                    : (stokState.tab === 'material'
                        ? 'Stok Material terdaftar'
                        : (stokState.tab === 'tinta' ? 'Stok Tinta aktif' : 'Stok Inventaris terdaftar'));

                document.getElementById('stok-dash-total-items').textContent = totalItems.toLocaleString('id-ID') + ' Item';
                document.getElementById('stok-dash-total-items-sub').textContent = tabSubLabel;
                document.getElementById('stok-dash-total-qty').textContent = totalQty.toLocaleString('id-ID') + ' Unit';
                document.getElementById('stok-dash-total-nilai').textContent = stokState.tab === 'inventaris'
                    ? 'Total aset inventaris'
                    : ('Nilai Jual: ' + formatRpStok(totalNilai));
                document.getElementById('stok-dash-low-count').textContent = lowCount.toLocaleString('id-ID') + ' Item';
                document.getElementById('stok-dash-zero-count').textContent = zeroCount.toLocaleString('id-ID') + ' Item';

                // Filter & Sort items for list (Stok Barang, Material, Inventaris)
                if (chartWrapEl) chartWrapEl.style.display = 'none';

                var chartItems = items.slice();
                if (stokState.avail === 'available') {
                    chartItems = chartItems.filter(function (it) { return (Number(it.stok) || 0) > 0; });
                } else if (stokState.avail === 'unavailable') {
                    chartItems = chartItems.filter(function (it) { return (Number(it.stok) || 0) <= 0; });
                }

                if (stokState.sort === 'low') {
                    chartItems = chartItems.filter(function (it) { return (Number(it.stok) || 0) < 5; });
                    chartItems.sort(function (a, b) { return (a.stok - b.stok) || a.nama.localeCompare(b.nama); });
                } else if (stokState.sort === 'asc') {
                    chartItems.sort(function (a, b) { return (a.stok - b.stok) || a.nama.localeCompare(b.nama); });
                } else {
                    chartItems.sort(function (a, b) { return (b.stok - a.stok) || a.nama.localeCompare(b.nama); });
                }

                if (chartItems.length === 0 || !listTbodyEl) {
                    if (listWrapEl) listWrapEl.style.display = 'none';
                    if (emptyEl) emptyEl.style.display = 'block';
                    return;
                }
                if (listWrapEl) listWrapEl.style.display = 'block';
                if (emptyEl) emptyEl.style.display = 'none';

                var metaColEl = document.getElementById('stok-dash-col-meta');
                if (metaColEl) {
                    metaColEl.textContent = (stokState.tab === 'inventaris') ? 'Tgl Beli' : 'Harga Jual';
                }

                var maxStok = Math.max.apply(Math, chartItems.map(function (it) {
                    return Number(it.stok) || 0;
                })) || 1;

                var listHtml = '';
                chartItems.forEach(function (it, idx) {
                    var s = Number(it.stok) || 0;
                    var pct = s <= 0 ? 0 : Math.max(2, Math.min(100, (s / maxStok) * 100));
                    var barColor = s <= 0 ? '#EF4444' : (s < 5 ? '#F59E0B' : '#10B981');
                    var pillClass = s <= 0
                        ? 'ref-status-pill--danger'
                        : (s < 5 ? 'ref-status-pill--amber' : 'ref-status-pill--emerald');
                    var metaCell = (stokState.tab === 'inventaris')
                        ? escapeHtml(it.tgl_beli || '-')
                        : formatRpStok(it.harga_jual);
                    var subMetaParts = [];
                    if (it.kode && it.kode !== '-') {
                        subMetaParts.push('<span style="font-family:\'JetBrains Mono\',monospace;font-size:11px;opacity:0.8;">' + escapeHtml(it.kode) + '</span>');
                    }
                    if (stokState.tab === 'barang' && it.kategori) {
                        subMetaParts.push('<span style="font-size:11px;opacity:0.75;">' + escapeHtml(it.kategori) + '</span>');
                    }
                    var subMetaHtml = subMetaParts.length
                        ? '<div class="d-flex flex-wrap align-items-center gap-2 mt-1" style="color:' + labelColor + ';">' + subMetaParts.join('<span style="opacity:0.4;">•</span>') + '</div>'
                        : '';

                    listHtml += '<tr class="dash-row-anim">'
                        + '<td class="text-center tabular-nums" style="color:' + labelColor + ';font-size:12px;">' + (idx + 1) + '</td>'
                        + '<td><div class="fw-semibold" style="color:' + (isLight ? '#0F172A' : '#F8FAFC') + ';line-height:1.3;">' + escapeHtml(it.nama) + '</div>' + subMetaHtml + '</td>'
                        + '<td><div class="ref-vendor-track"><div class="ref-vendor-fill" style="width:' + pct.toFixed(1) + '%;background:' + barColor + ';"></div></div></td>'
                        + '<td class="text-end tabular-nums" style="color:' + labelColor + ';font-size:12.5px;">' + metaCell + '</td>'
                        + '<td class="text-end"><span class="ref-status-pill ' + pillClass + ' tabular-nums">' + s.toLocaleString('id-ID') + ' ' + escapeHtml(it.satuan || 'Pcs') + '</span></td>'
                        + '</tr>';
                });

                listTbodyEl.innerHTML = listHtml;
            }

            window.renderStokDashChart = renderStokDashChart;

            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-stok-tab]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-stok-tab]').forEach(function (b) { b.classList.remove('active'); });
                        btn.classList.add('active');
                        stokState.tab = btn.getAttribute('data-stok-tab');
                        renderStokDashChart();
                    });
                });

                var katSelect = document.getElementById('stok-dash-kat-filter');
                if (katSelect) {
                    katSelect.addEventListener('change', function () {
                        stokState.kategori = this.value;
                        renderStokDashChart();
                    });
                }

                document.querySelectorAll('[data-stok-sort]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-stok-sort]').forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');
                        stokState.sort = btn.getAttribute('data-stok-sort');
                        renderStokDashChart();
                    });
                });

                document.querySelectorAll('[data-stok-avail]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-stok-avail]').forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');
                        stokState.avail = btn.getAttribute('data-stok-avail');
                        renderStokDashChart();
                    });
                });

                document.querySelectorAll('[data-tinta-mode]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('[data-tinta-mode]').forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');
                        stokState.tintaMode = btn.getAttribute('data-tinta-mode');
                        renderStokDashChart();
                    });
                });

                var tintaItemSelect = document.getElementById('stok-dash-tinta-item-filter');
                if (tintaItemSelect) {
                    tintaItemSelect.addEventListener('change', function () {
                        stokState.tintaItem = this.value;
                        renderStokDashChart();
                    });
                }

                fetchStokDashData();
            });
        })();
    </script>
    @endif
@endsection
