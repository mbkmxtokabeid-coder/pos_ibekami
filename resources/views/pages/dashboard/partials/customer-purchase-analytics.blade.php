{{-- ========================================================================
     SECTION: CUSTOMER PURCHASE ANALYTICS (Khusus Pemilik & Developer)
     ======================================================================== --}}
<style>
    .cpa-section {
        margin-top: 0;
        margin-bottom: 1.5rem;
    }

    .cpa-header-wrap {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .cpa-title-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .cpa-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .cpa-period-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.14);
        color: #10B981;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .cpa-filter-bar {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.07);
        margin-bottom: 16px;
    }

    body.theme-light .cpa-filter-bar {
        background: #F8FAFC;
        border-color: #E2E8F0;
    }

    .cpa-filter-main-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px 14px;
    }

    .cpa-filter-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 14px;
    }

    .cpa-custom-date-bar {
        display: none;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        padding-top: 10px;
        border-top: 1px dashed rgba(255, 255, 255, 0.09);
    }

    body.theme-light .cpa-custom-date-bar {
        border-top-color: #E2E8F0;
    }

    .cpa-custom-date-inputs {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .cpa-date-input {
        width: 132px;
        height: 34px;
        text-align: center;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        border-radius: 8px;
    }

    .cpa-apply-btn {
        height: 34px;
        padding: 0 16px;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .cpa-filter-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .cpa-filter-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        white-space: nowrap;
    }

    body.theme-light .cpa-filter-label {
        color: #64748B;
    }

    .cpa-select {
        min-width: 120px;
        height: 32px;
        padding: 0 28px 0 10px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 8px;
        background-color: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #F1F5F9;
    }

    body.theme-light .cpa-select {
        background-color: #FFFFFF;
        border-color: #CBD5E1;
        color: #0F172A;
    }

    .cpa-select:focus {
        outline: none;
        border-color: #10B981;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.18);
    }

    .cpa-select-customer {
        min-width: 175px;
        max-width: 230px;
    }

    .cpa-breakdown-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px dashed rgba(255, 255, 255, 0.08);
        font-size: 11.5px;
    }

    body.theme-light .cpa-breakdown-row {
        border-top-color: #E2E8F0;
    }

    .cpa-breakdown-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 8px;
        border-radius: 6px;
        font-weight: 600;
    }

    .cpa-breakdown-chip--paid {
        background: rgba(16, 185, 129, 0.12);
        color: #10B981;
    }

    .cpa-breakdown-chip--unpaid {
        background: rgba(245, 158, 11, 0.14);
        color: #F59E0B;
    }

    .cpa-breakdown-chip--muted {
        background: rgba(148, 163, 184, 0.14);
        color: #94A3B8;
    }

    body.theme-light .cpa-breakdown-chip--muted {
        color: #475569;
    }

    .cpa-rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        padding: 0 6px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.14);
        color: #CBD5E1;
    }

    body.theme-light .cpa-rank-badge {
        background: #F1F5F9;
        color: #334155;
    }

    .cpa-rank-badge--1 {
        background: rgba(245, 158, 11, 0.2);
        color: #F59E0B;
    }

    .cpa-rank-badge--2 {
        background: rgba(148, 163, 184, 0.25);
        color: #E2E8F0;
    }

    body.theme-light .cpa-rank-badge--2 {
        color: #475569;
    }

    .cpa-rank-badge--3 {
        background: rgba(217, 119, 6, 0.2);
        color: #FB923C;
    }

    .cpa-cust-name {
        font-weight: 600;
        font-size: 13px;
        line-height: 1.3;
    }

    .cpa-cust-company {
        font-size: 11.5px;
        color: #94A3B8;
        margin-top: 2px;
    }

    body.theme-light .cpa-cust-company {
        color: #64748B;
    }

    .cpa-sub-money {
        font-size: 11px;
        line-height: 1.4;
        margin-top: 2px;
    }

    .cpa-error-box {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 12px 16px;
        border-radius: 10px;
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #FCA5A5;
        margin-bottom: 16px;
        font-size: 13px;
    }

    body.theme-light .cpa-error-box {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #B91C1C;
    }

    .cpa-loading-dim {
        opacity: 0.68;
        pointer-events: none;
        transition: opacity 0.2s ease;
    }

    .cpa-card-shell {
        position: relative;
        overflow: hidden;
    }

    .cpa-progress-track {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2.5px;
        background: transparent;
        overflow: hidden;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.18s ease;
        z-index: 5;
    }

    .cpa-progress-track.is-loading {
        opacity: 1;
    }

    .cpa-progress-bar {
        position: absolute;
        top: 0;
        left: -40%;
        width: 40%;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, transparent, #10B981, #38BDF8, transparent);
        animation: cpaProgressSlide 1.05s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    @keyframes cpaProgressSlide {
        0% { left: -40%; }
        100% { left: 100%; }
    }

    .cpa-loading-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(148, 163, 184, 0.14);
        color: #94A3B8;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.15s ease, visibility 0.15s ease;
    }

    body.theme-light .cpa-loading-pill {
        background: #F1F5F9;
        color: #475569;
    }

    .cpa-loading-pill.is-loading {
        opacity: 1;
        visibility: visible;
    }

    .cpa-mini-ring {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid rgba(16, 185, 129, 0.25);
        border-top-color: #10B981;
        animation: cpaSpin 0.7s linear infinite;
        flex-shrink: 0;
    }

    @keyframes cpaSpin {
        to { transform: rotate(360deg); }
    }

    .cpa-pagination-wrap {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        font-size: 12px;
    }

    body.theme-light .cpa-pagination-wrap {
        border-top-color: #E2E8F0;
    }

    .cpa-page-btns {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 4px 6px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04), 0 4px 14px rgba(0, 0, 0, 0.25);
    }

    .cpa-page-btns::-webkit-scrollbar {
        display: none;
    }

    .cpa-page-btns:empty {
        display: none;
    }

    body.theme-light .cpa-page-btns {
        background: #F8FAFC;
        border-color: #E2E8F0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }

    .cpa-page-btn {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 10px;
        border: 1px solid transparent;
        background: transparent;
        color: #B5AC9F;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(.2, .8, .2, 1);
        user-select: none;
    }

    .cpa-page-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 2px;
        flex-shrink: 0;
        user-select: none;
    }

    body.theme-light .cpa-page-btn {
        color: #475569;
    }

    .cpa-page-btn:hover:not(:disabled):not(.is-active) {
        background: rgba(249, 115, 22, 0.14);
        border-color: rgba(249, 115, 22, 0.35);
        color: #FB923C;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2);
    }

    body.theme-light .cpa-page-btn:hover:not(:disabled):not(.is-active) {
        color: #EA580C;
    }

    .cpa-page-btn.is-active,
    .cpa-page-btn.is-active:disabled {
        background: linear-gradient(135deg, #F97316 0%, #F59E0B 100%);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #1A0F05;
        font-weight: 700;
        opacity: 1;
        cursor: default;
        box-shadow: 0 4px 14px rgba(249, 115, 22, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.35);
    }

    .cpa-page-btn:disabled:not(.is-active) {
        opacity: 0.32;
        cursor: not-allowed;
        pointer-events: none;
    }

    .cpa-empty-box {
        text-align: center;
        padding: 28px 16px;
        color: #94A3B8;
        font-size: 13px;
    }

    body.theme-light .cpa-empty-box {
        color: #64748B;
    }

    .cpa-search-input {
        min-width: 210px;
        height: 32px;
        font-size: 12.5px;
    }

    .cpa-clickable-row {
        cursor: pointer;
        transition: background-color 0.16s ease;
    }

    .cpa-clickable-row:hover {
        background-color: rgba(16, 185, 129, 0.08) !important;
    }

    body.theme-light .cpa-clickable-row:hover {
        background-color: rgba(16, 185, 129, 0.09) !important;
    }

    .cpa-clickable-row:hover .cpa-cust-name {
        color: #10B981;
    }

    .cpa-row-link-icon {
        font-size: 12px;
        opacity: 0.45;
        margin-left: 4px;
        transition: opacity 0.16s ease, transform 0.16s ease;
    }

    .cpa-clickable-row:hover .cpa-row-link-icon {
        opacity: 1;
        color: #10B981;
        transform: translateX(2px);
    }

    .cpa-modal-content {
        background: #141417;
        color: #F1F5F9;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        overflow: hidden;
    }

    body.theme-light .cpa-modal-content {
        background: #FFFFFF;
        color: #0F172A;
        border-color: #E2E8F0;
    }

    .cpa-modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    body.theme-light .cpa-modal-header {
        border-bottom-color: #E2E8F0;
    }

    .cpa-modal-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    @media (max-width: 767.98px) {
        .cpa-modal-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .cpa-modal-stat {
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.07);
    }

    body.theme-light .cpa-modal-stat {
        background: #F8FAFC;
        border-color: #E2E8F0;
    }

    .cpa-modal-stat-label {
        font-size: 11px;
        color: #94A3B8;
        margin-bottom: 2px;
    }

    body.theme-light .cpa-modal-stat-label {
        color: #64748B;
    }

    .cpa-modal-stat-val {
        font-size: 14px;
        font-weight: 700;
    }

    .cpa-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .cpa-status-badge--lunas {
        background: rgba(16, 185, 129, 0.14);
        color: #10B981;
    }

    .cpa-status-badge--belum {
        background: rgba(245, 158, 11, 0.16);
        color: #F59E0B;
    }

    .cpa-inv-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 7px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #E2E8F0;
        transition: all 0.15s ease;
    }

    body.theme-light .cpa-inv-action-btn {
        border-color: #CBD5E1;
        color: #334155;
    }

    .cpa-inv-action-btn:hover {
        border-color: #10B981;
        color: #10B981;
        background: rgba(16, 185, 129, 0.08);
    }

    @media (max-width: 575.98px) {
        .cpa-select,
        .cpa-select-customer,
        .cpa-search-input {
            width: 100%;
            max-width: 100%;
        }
        .cpa-filter-item {
            width: 100%;
        }
        #cpa_bar_chart,
        #cpa_trend_chart {
            width: 100%;
            min-width: 0;
            overflow: hidden;
        }
        .cpa-pagination-wrap {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
        }
        .cpa-page-btns {
            gap: 4px;
            padding: 4px 5px;
            justify-content: center;
        }
        .cpa-page-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 7px;
            font-size: 12px;
            border-radius: 9px;
        }
    }

    @media (max-width: 400px) {
        .cpa-page-btns {
            gap: 2px;
            padding: 3px 4px;
            border-radius: 12px;
        }
        .cpa-page-btn {
            min-width: 26px;
            height: 28px;
            padding: 0 5px;
            font-size: 11.5px;
            border-radius: 8px;
        }
        .cpa-page-ellipsis {
            padding: 0 1px;
            font-size: 11px;
        }
    }
</style>

<div class="cpa-section" id="customer-purchase-analytics-section"
     data-endpoint="{{ route('dashboard.data-customer-analytics', [], false) }}"
     data-invoices-endpoint="{{ route('dashboard.data-customer-analytics.invoices', [], false) }}"
     data-list-invoice-url="{{ route('daftar_invoice', [], false) }}">
    <div class="ref-glass-card cpa-card-shell">
        <div class="cpa-progress-track" id="cpa-progress-track" aria-hidden="true">
            <div class="cpa-progress-bar"></div>
        </div>
        {{-- Header --}}
        <div class="cpa-header-wrap">
            <div class="cpa-title-group">
                <div class="cpa-title-row">
                    <h4 class="ref-card-title mb-0">
                        <i class="ri-user-star-line me-1" style="color: #10B981;"></i>
                        Customer Purchase Analytics
                    </h4>
                    <span class="cpa-period-pill" id="cpa-period-badge">
                        <i class="ri-calendar-2-line"></i>
                        <span id="cpa-period-label">Memuat...</span>
                    </span>
                    <span id="cpa-loading-spinner" class="cpa-loading-pill" role="status" aria-live="polite">
                        <span class="cpa-mini-ring" aria-hidden="true"></span>
                        <span>Memuat...</span>
                    </span>
                </div>
                <p class="ref-card-subtitle mb-0">
                    Peringkat &amp; analisis nilai pembelian customer berdasarkan invoice penjualan valid (tidak termasuk Batal, Draft, Soft-Delete, dan Tanpa Harga).
                </p>
            </div>
            <button type="button" class="dash-btn-filter" id="cpa-reset-filters" title="Reset semua filter ke default">
                <i class="ri-refresh-line me-1"></i>Reset Filter
            </button>
        </div>

        {{-- Filter Bar Terpadu --}}
        <div class="cpa-filter-bar" role="region" aria-label="Filter Customer Purchase Analytics">
            <div class="cpa-filter-main-row">
                <div class="dash-segmented-group" id="cpa-period-buttons" aria-label="Pilihan periode cepat">
                    <button type="button" class="dash-btn-filter" data-cpa-period="today">Hari Ini</button>
                    <button type="button" class="dash-btn-filter" data-cpa-period="month">Bulan Ini</button>
                    <button type="button" class="dash-btn-filter active" data-cpa-period="year">Tahun Ini</button>
                    <button type="button" class="dash-btn-filter" data-cpa-period="all">Semua Periode</button>
                    <button type="button" class="dash-btn-filter" data-cpa-period="custom">Kustom</button>
                </div>

                <div class="cpa-filter-controls">
                    <div class="cpa-filter-item">
                        <label for="cpa-year-select" class="cpa-filter-label">Tahun</label>
                        <select id="cpa-year-select" class="form-select form-select-sm cpa-select">
                            <option value="">Semua Tahun</option>
                        </select>
                    </div>

                    <div class="cpa-filter-item">
                        <label for="cpa-customer-select" class="cpa-filter-label">Customer</label>
                        <select id="cpa-customer-select" class="form-select form-select-sm cpa-select cpa-select-customer">
                            <option value="">Semua Customer</option>
                        </select>
                    </div>

                    <div class="cpa-filter-item">
                        <label for="cpa-status-select" class="cpa-filter-label">Status</label>
                        <select id="cpa-status-select" class="form-select form-select-sm cpa-select">
                            <option value="all" selected>Semua (Valid)</option>
                            <option value="lunas">Lunas</option>
                            <option value="belum_lunas">Belum Lunas</option>
                        </select>
                    </div>

                    <div class="cpa-filter-item">
                        <label for="cpa-sort-select" class="cpa-filter-label">Urutan</label>
                        <select id="cpa-sort-select" class="form-select form-select-sm cpa-select" style="min-width: 195px;">
                            <option value="desc" selected>Total Pembelian (Tertinggi)</option>
                            <option value="asc">Total Pembelian (Terendah)</option>
                            <option value="sisa_desc">Sisa Belum Dibayar (Tertinggi)</option>
                            <option value="sisa_asc">Sisa Belum Dibayar (Terendah)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="cpa-custom-date-bar" id="cpa-custom-date-wrap" style="display: none;">
                <span class="cpa-filter-label">
                    <i class="ri-calendar-event-line me-1"></i>Rentang Tanggal:
                </span>
                <div class="cpa-custom-date-inputs">
                    <input type="text" id="cpa-start-date" class="form-control form-control-sm dash-input dash-flatpickr cpa-date-input" value="{{ date('Y-m-01') }}" readonly placeholder="Dari Tanggal">
                    <span class="text-secondary fs-12 fw-medium">s/d</span>
                    <input type="text" id="cpa-end-date" class="form-control form-control-sm dash-input dash-flatpickr cpa-date-input" value="{{ date('Y-m-d') }}" readonly placeholder="Sampai Tanggal">
                    <button type="button" id="cpa-apply-custom" class="btn btn-dash-primary btn-sm cpa-apply-btn">
                        <i class="ri-check-line"></i>Terapkan
                    </button>
                </div>
            </div>
        </div>

        {{-- Error State --}}
        <div class="cpa-error-box" id="cpa-error-banner" role="alert">
            <div>
                <i class="ri-error-warning-line me-1"></i>
                <span id="cpa-error-message">Gagal memuat data Customer Purchase Analytics.</span>
            </div>
            <button type="button" class="btn btn-sm btn-danger" id="cpa-retry-btn">
                <i class="ri-refresh-line me-1"></i>Muat Ulang
            </button>
        </div>

        {{-- Content Wrapper (dimmed while loading) --}}
        <div id="cpa-content-body">
            {{-- 1. Empat Summary Card --}}
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="top-exec-card top-exec-card--highlight h-100">
                        <div class="top-exec-head">
                            <span class="top-exec-label">Total Pembelian</span>
                            <span class="top-exec-pill top-exec-pill--emerald">Invoice Valid</span>
                        </div>
                        <h3 class="top-exec-val tabular-nums" id="cpa-kpi-total-pembelian">Rp 0</h3>
                        <div class="cpa-breakdown-row tabular-nums">
                            <span class="cpa-breakdown-chip cpa-breakdown-chip--paid" title="Nominal Terbayar (Lunas + DP)">
                                <i class="ri-checkbox-circle-line"></i> Terbayar: <span id="cpa-kpi-terbayar">Rp 0</span>
                            </span>
                            <span class="cpa-breakdown-chip cpa-breakdown-chip--unpaid" title="Sisa Piutang Belum Lunas">
                                <i class="ri-time-line"></i> Belum Lunas: <span id="cpa-kpi-belum-lunas">Rp 0</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="top-exec-card h-100">
                        <div class="top-exec-head">
                            <span class="top-exec-label">Total Customer</span>
                            <span class="top-exec-pill top-exec-pill--neutral">Terdaftar</span>
                        </div>
                        <h3 class="top-exec-val tabular-nums" id="cpa-kpi-total-customer">0</h3>
                        <div class="cpa-breakdown-row tabular-nums">
                            <span class="cpa-breakdown-chip cpa-breakdown-chip--paid">
                                Bertransaksi: <span id="cpa-kpi-transacting">0</span>
                            </span>
                            <span class="cpa-breakdown-chip cpa-breakdown-chip--muted">
                                Tanpa Transaksi: <span id="cpa-kpi-nontransacting">0</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="top-exec-card h-100">
                        <div class="top-exec-head">
                            <span class="top-exec-label">Total Transaksi</span>
                            <span class="top-exec-pill top-exec-pill--neutral">Aktif</span>
                        </div>
                        <h3 class="top-exec-val tabular-nums" id="cpa-kpi-total-transaksi">0</h3>
                        <p class="top-exec-sub mb-0" id="cpa-kpi-transaksi-sub">
                            Jumlah invoice valid pada filter aktif
                        </p>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="top-exec-card h-100">
                        <div class="top-exec-head">
                            <span class="top-exec-label">Rata-rata Pembelian</span>
                            <span class="top-exec-pill top-exec-pill--emerald">Per Customer</span>
                        </div>
                        <h3 class="top-exec-val top-exec-val--emerald tabular-nums" id="cpa-kpi-avg-pembelian">Rp 0</h3>
                        <p class="top-exec-sub mb-0">
                            Total pembelian &divide; customer bertransaksi
                        </p>
                    </div>
                </div>
            </div>

            {{-- 2. Grafik Bar (Top 10 Customer) & Line (Tren Pembelian) --}}
            <div class="row g-3 mb-4">
                <div class="col-xl-6">
                    <div class="ref-glass-card h-100 mb-0" style="padding: 18px;">
                        <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap mb-3">
                            <div>
                                <h5 class="ref-card-title mb-1" style="font-size: 15px;" id="cpa-bar-title">
                                    10 Customer Teratas
                                </h5>
                                <p class="ref-card-subtitle mb-0" id="cpa-bar-subtitle">
                                    Perbandingan total pembelian customer pada filter aktif
                                </p>
                            </div>
                        </div>
                        <div style="position: relative; min-height: 310px;">
                            <div id="cpa_bar_chart" class="apex-charts" dir="ltr"></div>
                            <div id="cpa-bar-empty" class="cpa-empty-box" style="display: none;">
                                <i class="ri-bar-chart-horizontal-line fs-28 d-block mb-1 opacity-50"></i>
                                Belum ada transaksi customer pada filter ini.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="ref-glass-card h-100 mb-0" style="padding: 18px;">
                        <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap mb-3">
                            <div>
                                <h5 class="ref-card-title mb-1" style="font-size: 15px;">
                                    Tren Pembelian Customer
                                </h5>
                                <p class="ref-card-subtitle mb-0" id="cpa-trend-subtitle">
                                    Perkembangan total pembelian &amp; terbayar
                                </p>
                            </div>
                            <div class="dash-segmented-group" id="cpa-granularity-buttons" aria-label="Granularitas tren pembelian">
                                <button type="button" class="dash-btn-filter" data-cpa-granularity="daily">Harian</button>
                                <button type="button" class="dash-btn-filter active" data-cpa-granularity="monthly">Bulanan</button>
                                <button type="button" class="dash-btn-filter" data-cpa-granularity="yearly">Tahunan</button>
                            </div>
                        </div>
                        <div style="position: relative; min-height: 310px;">
                            <div id="cpa_trend_chart" class="apex-charts" dir="ltr"></div>
                            <div id="cpa-trend-empty" class="cpa-empty-box" style="display: none;">
                                <i class="ri-line-chart-line fs-28 d-block mb-1 opacity-50"></i>
                                Belum ada data tren pembelian pada filter ini.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Top 5 Customer Tertinggi & Top 5 Customer Terendah --}}
            <div class="row g-3 mb-4">
                <div class="col-xl-6">
                    <div class="ref-glass-card h-100 mb-0" style="padding: 18px;">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <h5 class="ref-card-title mb-1" style="font-size: 15px;">
                                    <i class="ri-trophy-line me-1" style="color: #F59E0B;"></i>Top 5 Customer Tertinggi
                                </h5>
                                <p class="ref-card-subtitle mb-0">Pembelian terbesar pada filter aktif</p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="ref-clean-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 48px;">#</th>
                                        <th>Customer</th>
                                        <th class="text-end">Total Pembelian</th>
                                        <th class="text-center">Invoice</th>
                                        <th class="text-end">Terakhir</th>
                                    </tr>
                                </thead>
                                <tbody id="cpa-top-highest-tbody">
                                    <tr><td colspan="5" class="cpa-empty-box">Memuat data...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="ref-glass-card h-100 mb-0" style="padding: 18px;">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <h5 class="ref-card-title mb-1" style="font-size: 15px;">
                                    <i class="ri-arrow-down-circle-line me-1" style="color: #38BDF8;"></i>Top 5 Customer Terendah
                                </h5>
                                <p class="ref-card-subtitle mb-0">Khusus dari customer yang bertransaksi pada filter aktif</p>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="ref-clean-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 48px;">#</th>
                                        <th>Customer</th>
                                        <th class="text-end">Total Pembelian</th>
                                        <th class="text-center">Invoice</th>
                                        <th class="text-end">Terakhir</th>
                                    </tr>
                                </thead>
                                <tbody id="cpa-top-lowest-tbody">
                                    <tr><td colspan="5" class="cpa-empty-box">Memuat data...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. Tabel Peringkat Seluruh Customer (Search + Pagination Server-Side) --}}
            <div class="ref-glass-card mb-4" style="padding: 18px;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="ref-card-title mb-1" style="font-size: 15px;">
                            Peringkat Seluruh Customer
                        </h5>
                        <p class="ref-card-subtitle mb-0" id="cpa-ranking-subtitle">
                            Daftar lengkap customer bertransaksi pada filter aktif
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <input type="text" id="cpa-ranking-search" class="form-control form-control-sm dash-input cpa-search-input" placeholder="Cari nama, perusahaan, atau telepon...">
                        <select id="cpa-ranking-perpage" class="form-select form-select-sm cpa-select" style="min-width: 92px;">
                            <option value="10" selected>10 / hal</option>
                            <option value="25">25 / hal</option>
                            <option value="50">50 / hal</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="ref-clean-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">Rank</th>
                                <th>Customer &amp; Perusahaan</th>
                                <th class="text-end">Total Pembelian</th>
                                <th class="text-end">Terbayar / Belum Lunas</th>
                                <th class="text-center">Jumlah Invoice</th>
                                <th class="text-end">Transaksi Terakhir</th>
                            </tr>
                        </thead>
                        <tbody id="cpa-ranking-tbody">
                            <tr><td colspan="6" class="cpa-empty-box">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="cpa-pagination-wrap">
                    <span class="text-secondary" id="cpa-ranking-info">Menampilkan 0 data</span>
                    <div class="cpa-page-btns" id="cpa-ranking-pagination"></div>
                </div>
            </div>

            {{-- 5. Daftar Terpisah Customer Tanpa Transaksi pada Periode Terpilih --}}
            <div class="ref-glass-card mb-0" style="padding: 18px;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="ref-card-title mb-0" style="font-size: 15px;">
                                <i class="ri-user-unfollow-line me-1" style="color: #94A3B8;"></i>Customer Tanpa Transaksi
                            </h5>
                            <span class="top-exec-pill top-exec-pill--neutral tabular-nums" id="cpa-notx-count-badge">0 Customer</span>
                        </div>
                        <p class="ref-card-subtitle mb-0 mt-1">
                            Customer historis yang belum melakukan transaksi valid pada periode/filter terpilih (menampilkan transaksi valid terakhir di luar periode bila ada).
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <input type="text" id="cpa-notx-search" class="form-control form-control-sm dash-input cpa-search-input" placeholder="Cari customer tanpa transaksi...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="ref-clean-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 54px;">No</th>
                                <th>Customer &amp; Perusahaan</th>
                                <th>Kontak</th>
                                <th class="text-center">Total Invoice Historis</th>
                                <th class="text-end">Transaksi Valid Terakhir</th>
                            </tr>
                        </thead>
                        <tbody id="cpa-notx-tbody">
                            <tr><td colspan="5" class="cpa-empty-box">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="cpa-pagination-wrap">
                    <span class="text-secondary" id="cpa-notx-info">Menampilkan 0 data</span>
                    <div class="cpa-page-btns" id="cpa-notx-pagination"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Drill-Down Daftar Invoice per Customer --}}
    <div class="modal fade" id="cpaCustomerInvoicesModal" tabindex="-1" aria-labelledby="cpaModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content cpa-modal-content">
                <div class="cpa-modal-header">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" id="cpaModalTitle" style="font-size: 16px;">Daftar Invoice Customer</h5>
                            <span class="cpa-period-pill" id="cpaModalPeriodBadge">-</span>
                        </div>
                        <div class="cpa-cust-company mt-1" id="cpaModalSubtitle">-</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup" id="cpaModalCloseBtn"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="cpa-modal-summary tabular-nums">
                        <div class="cpa-modal-stat">
                            <div class="cpa-modal-stat-label">Jumlah Invoice</div>
                            <div class="cpa-modal-stat-val" id="cpaModalCount">0 Invoice</div>
                        </div>
                        <div class="cpa-modal-stat">
                            <div class="cpa-modal-stat-label">Total Pembelian</div>
                            <div class="cpa-modal-stat-val" id="cpaModalTotal">Rp 0</div>
                        </div>
                        <div class="cpa-modal-stat">
                            <div class="cpa-modal-stat-label">Terbayar</div>
                            <div class="cpa-modal-stat-val" style="color: #10B981;" id="cpaModalPaid">Rp 0</div>
                        </div>
                        <div class="cpa-modal-stat">
                            <div class="cpa-modal-stat-label">Sisa Belum Dibayar</div>
                            <div class="cpa-modal-stat-val" style="color: #F59E0B;" id="cpaModalUnpaid">Rp 0</div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="ref-clean-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No. Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Terbayar / Sisa</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cpaModalInvoicesTbody">
                                <tr><td colspan="7" class="cpa-empty-box">Memuat daftar invoice...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-top: 1px solid rgba(148,163,184,0.16);">
                    <a href="{{ route('daftar_invoice', [], false) }}" id="cpaModalListInvoiceLink" class="btn btn-dash-primary btn-sm" target="_blank" rel="noopener">
                        <i class="ri-external-link-line me-1"></i>Buka di Halaman Daftar Invoice
                    </a>
                    <button type="button" class="dash-btn-filter" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
