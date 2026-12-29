@section('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<link rel="stylesheet" href="{{ asset('libs/apexcharts/apexcharts.css') }}" />
<script src="{{ asset('libs/apexcharts/apexcharts.min.js') }}"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<script>
  setTimeout(function () {
    location.reload();
  }, 600000);

  Pusher.logToConsole = false;
  var pusher = new Pusher('55bca2ab4a2ee71bf08f', {
    cluster: 'ap1'
  });

  var channel = pusher.subscribe('spk-channel');
  channel.bind('spk-created', function(data) {
    toastr.options = {
      "closeButton": true,
      "progressBar": true,
      "positionClass": "toast-top-right",
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "6000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    };
    toastr.info('SPK baru telah dibuat', {
      onclick: function() {
        var spkId = data.spk.id;
        redirectToSPK(spkId);
      }
    });
  });

  function redirectToSPK(id) {
    var url = '/invoice/lihat-spk/' + id;
    window.location.href = url;
  }
</script>

@if(session('reload'))
  <script>
    setTimeout(function () {
      location.reload();
    }, 1000);
  </script>
@endif

<style>
  /* ==========================================================================
     TOKABE SPK (SURAT PERINTAH KERJA) — DUAL THEME WARM STONE SYSTEM
     ========================================================================== */

  :root {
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

    --ibk-brand: #F59E0B;
    --ibk-brand-deep: #EA580C;
    --ibk-brand-soft: rgba(245, 158, 11, 0.12);
    --ibk-brand-border: rgba(245, 158, 11, 0.24);
    --ibk-brand-text: #FBBF24;
    --ibk-brand-btn-bg: #EA580C;
    --ibk-brand-btn-text: #FFFFFF;

    --ibk-success: #10B981;
    --ibk-success-soft: rgba(16, 185, 129, 0.14);
    --ibk-success-border: rgba(16, 185, 129, 0.28);
    --ibk-danger: #EF4444;
    --ibk-danger-soft: rgba(239, 68, 68, 0.14);
    --ibk-danger-border: rgba(239, 68, 68, 0.28);

    --ibk-input-bg: rgba(255, 255, 255, 0.04);
    --ibk-input-border: rgba(255, 255, 255, 0.12);
    --ibk-input-text: #FAFAFA;
    --ibk-input-placeholder: #71717A;
    --ibk-popover-bg: #181412;

    --ibk-th-bg: #14110F;
    --ibk-th-text: #A1A1AA;
    --ibk-td-border: rgba(255, 255, 255, 0.06);

    --ibk-modal-bg: #181412;
    --ibk-modal-border: rgba(255, 255, 255, 0.08);
  }

  body.theme-light,
  html.theme-light,
  html[data-layout-mode="light"] {
    --ibk-bg: #F7F6F2;
    --ibk-surface: #FFFFFF;
    --ibk-surface-hover: #FAF7F2;
    --ibk-card-bg: #FFFFFF;
    --ibk-card-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    --ibk-border: #EAE4DC;
    --ibk-border-subtle: #F5EFEB;
    --ibk-text: #0F172A;
    --ibk-text-muted: #64748B;
    --ibk-text-dim: #94A3B8;

    --ibk-brand: #EA580C;
    --ibk-brand-deep: #C2410C;
    --ibk-brand-soft: #FFF7ED;
    --ibk-brand-border: #FED7AA;
    --ibk-brand-text: #EA580C;
    --ibk-brand-btn-bg: #EA580C;
    --ibk-brand-btn-text: #FFFFFF;

    --ibk-success: #059669;
    --ibk-success-soft: #ECFDF5;
    --ibk-success-border: #A7F3D0;
    --ibk-danger: #DC2626;
    --ibk-danger-soft: #FEF2F2;
    --ibk-danger-border: #FECACA;

    --ibk-input-bg: #FFFFFF;
    --ibk-input-border: #DDD6CE;
    --ibk-input-text: #0F172A;
    --ibk-input-placeholder: #94A3B8;
    --ibk-popover-bg: #FFFFFF;

    --ibk-th-bg: #F3EFE6;
    --ibk-th-text: #64748B;
    --ibk-td-border: #EAE4DC;

    --ibk-modal-bg: #FFFFFF;
    --ibk-modal-border: #E2E8F0;
  }

  .num, .price, .numeric, input.numeric {
    font-variant-numeric: tabular-nums !important;
    font-feature-settings: "tnum" 1, "cv11" 1 !important;
  }

  .surat-page-wrapper {
    position: relative;
    width: 100%;
    min-height: calc(100vh - 120px);
    padding-bottom: 85px !important;
    margin-bottom: 24px !important;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    color: var(--ibk-text);
  }

  /* Header Section */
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
  .ibk-page-title h1 i {
    color: var(--ibk-brand);
    font-size: 22px;
  }
  .ibk-page-subtitle {
    font-size: 13px;
    color: var(--ibk-text-muted);
    margin-top: 4px;
  }

  /* Action Buttons */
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
    transition: background-color 150ms ease, transform 100ms ease, box-shadow 150ms ease !important;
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

  /* KPI Summary Cards */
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
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  .kpi-amount {
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.015em;
    line-height: 1.2;
    margin-bottom: 0;
    color: var(--ibk-text);
  }
  .kpi-icon-box {
    width: 42px;
    height: 42px;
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
  .icon-box-rose {
    background-color: var(--ibk-danger-soft);
    color: var(--ibk-danger);
    border: 1px solid var(--ibk-danger-border);
  }
  .icon-box-emerald {
    background-color: var(--ibk-success-soft);
    color: var(--ibk-success);
    border: 1px solid var(--ibk-success-border);
  }

  /* Section Card & Header */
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
    background: var(--ibk-brand-soft);
    color: var(--ibk-brand-text);
    border: 1px solid var(--ibk-brand-border);
    padding: 2px 8px;
    border-radius: 9999px;
    font-size: 11.5px;
    font-weight: 600;
  }

  /* Timeframe Filter Buttons */
  .btn-time-filter {
    background-color: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-border) !important;
    color: var(--ibk-text-muted) !important;
    font-weight: 600;
    font-size: 12px;
    padding: 4px 12px;
    border-radius: 6px;
    transition: all 150ms ease;
  }
  .btn-time-filter:hover {
    background-color: var(--ibk-surface-hover) !important;
    color: var(--ibk-text) !important;
  }
  .btn-time-filter.active {
    background-color: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
  }


  #column_chart,
  .apex-charts,
  .apexcharts-canvas,
  .apexcharts-canvas svg,
  .apexcharts-svg {
    background: transparent !important;
  }

  /* Table Styles */
  .tokabe-table {
    width: 100% !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    margin: 0 !important;
    background: transparent !important;
  }
  body.theme-light .tokabe-table thead th,
  html.theme-light .tokabe-table thead th,
  html[data-layout-mode="light"] .tokabe-table thead th {
    background: var(--ibk-th-bg) !important;
    color: var(--ibk-th-text) !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em;
    border-bottom: 1px solid var(--ibk-td-border) !important;
    padding: 10px 14px !important;
    vertical-align: middle !important;
    white-space: nowrap;
    height: 44px !important;
  }
  .table-responsive {
    width: 100% !important;
    display: block !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    border-top: 1px solid var(--ibk-border) !important;
    border-bottom: 1px solid var(--ibk-border) !important;
    scrollbar-width: thin;
    scrollbar-color: var(--ibk-text-dim, #78716C) transparent;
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
    background: var(--ibk-brand, #EA580C);
  }
  #table-spk {
    min-width: 1420px !important;
  }
  #table-spk.spk-owner-compact {
    min-width: 100% !important;
    width: 100% !important;
  }
  #table-spk.spk-owner-compact thead th:nth-child(5),
  #table-spk.spk-owner-compact tbody td:nth-child(5) {
    min-width: 70px !important;
    width: 75px !important;
    max-width: 80px !important;
  }
  .tokabe-table tbody tr {
    content-visibility: auto;
    contain-intrinsic-size: 0 64px;
    height: 64px !important;
  }
  .tokabe-table tbody tr,
  .tokabe-table tbody td {
    transition: none !important;
  }
  .tokabe-table tbody td {
    border-bottom: 1px solid var(--ibk-td-border) !important;
    padding: 8px 14px !important;
    font-size: 12.5px !important;
    vertical-align: middle !important;
    color: var(--ibk-text) !important;
    background-color: transparent !important;
    height: 64px !important;
  }
  .tokabe-table tbody tr:hover td {
    background-color: var(--ibk-surface-hover) !important;
  }
  .spk-pekerjaan-clamp {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.35;
    max-height: 36px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--ibk-text);
    word-break: break-word;
  }
  .tokabe-table tbody tr {
    content-visibility: visible;
  }
  .tokabe-table tbody tr,
  .tokabe-table tbody td {
    transition: none !important;
  }
  .tokabe-table tbody tr:hover td {
    background-color: var(--ibk-surface-hover) !important;
  }

  /* Sticky Right Action Column (Ultra-Slim across Mobile, Tablet, & Desktop) */
  #table-spk thead th.tokabe-th-aksi,
  #table-spk tbody td.tokabe-col-aksi {
    width: 44px !important;
    min-width: 44px !important;
    max-width: 44px !important;
    padding: 8px 2px !important;
    text-align: center !important;
    position: sticky !important;
    right: 0 !important;
    background-color: var(--ibk-card-bg) !important;
    border-left: 1px solid var(--ibk-border) !important;
    box-shadow: -5px 0 10px -4px rgba(0, 0, 0, 0.20) !important;
  }
  #table-spk thead th.tokabe-th-aksi {
    z-index: 6 !important;
    font-size: 9.5px !important;
    letter-spacing: 0 !important;
    background-color: var(--ibk-th-bg, var(--ibk-card-bg)) !important;
  }
  body.theme-light #table-spk thead th.tokabe-th-aksi,
  html.theme-light #table-spk thead th.tokabe-th-aksi {
    background-color: var(--ibk-th-bg, #F8FAFC) !important;
    box-shadow: -5px 0 10px -4px rgba(15, 23, 42, 0.08) !important;
  }
  #table-spk tbody td.tokabe-col-aksi {
    z-index: 4 !important;
  }
  body.theme-light #table-spk tbody td.tokabe-col-aksi,
  html.theme-light #table-spk tbody td.tokabe-col-aksi {
    box-shadow: -5px 0 10px -4px rgba(15, 23, 42, 0.06) !important;
  }
  #table-spk tbody tr:hover td.tokabe-col-aksi {
    background-color: var(--ibk-surface-hover) !important;
  }
  #table-spk tbody tr.tokabe-dropdown-open,
  #table-spk tbody td.tokabe-col-aksi.tokabe-dropdown-open {
    z-index: 30 !important;
  }
  #table-spk .tokabe-col-aksi .btn-action-ghost {
    width: 28px !important;
    height: 28px !important;
    padding: 0 !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border: 1px solid transparent !important;
    color: var(--ibk-text-muted) !important;
    background: transparent !important;
  }
  .tokabe-col-aksi .btn-action-ghost:hover,
  .tokabe-col-aksi .btn-action-ghost.show,
  .tokabe-col-aksi .btn-action-ghost[aria-expanded="true"] {
    background: rgba(245, 158, 11, 0.14) !important;
    border-color: rgba(245, 158, 11, 0.45) !important;
    color: #EA580C !important;
  }
  .spk-action-menu {
    min-width: 210px !important;
    max-width: calc(100vw - 20px) !important;
    padding: 8px !important;
    border-radius: 12px !important;
    background: #1A1614 !important;
    border: 1px solid rgba(255, 255, 255, 0.10) !important;
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.45) !important;
  }
  body.theme-light .spk-action-menu,
  html.theme-light .spk-action-menu {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12) !important;
  }
  .spk-action-menu .dropdown-item {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 8px 10px !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    transition: background-color 120ms ease !important;
  }
  .spk-action-menu .dropdown-item i {
    font-size: 16px !important;
    flex-shrink: 0;
  }
  .spk-action-menu .dropdown-divider {
    margin: 6px 4px !important;
    opacity: 0.7;
  }
  .spk-action-menu .item-orange,
  .spk-action-menu .item-orange i { color: #EA580C !important; }
  .spk-action-menu .item-orange:hover { background: rgba(234, 88, 12, 0.10) !important; }
  .spk-action-menu .item-amber,
  .spk-action-menu .item-amber i { color: #D97706 !important; }
  .spk-action-menu .item-amber:hover { background: rgba(245, 158, 11, 0.12) !important; }
  .spk-action-menu .item-blue,
  .spk-action-menu .item-blue i { color: #2563EB !important; }
  .spk-action-menu .item-blue:hover { background: rgba(37, 99, 235, 0.10) !important; }
  .spk-action-menu .item-green,
  .spk-action-menu .item-green i { color: #16A34A !important; }
  .spk-action-menu .item-green:hover { background: rgba(22, 163, 74, 0.10) !important; }
  .spk-action-menu .item-muted,
  .spk-action-menu .item-muted i { color: #64748B !important; }
  .spk-action-menu .item-muted:hover { background: rgba(100, 116, 139, 0.12) !important; }
  .spk-action-menu .item-red,
  .spk-action-menu .item-red i { color: #DC2626 !important; }
  .spk-action-menu .item-red:hover { background: rgba(220, 38, 38, 0.10) !important; }
  .spk-action-menu .dropdown-item.is-current {
    background: rgba(245, 158, 11, 0.12) !important;
    font-weight: 700 !important;
  }
  html:not(.theme-light) .spk-action-menu .item-orange,
  html:not(.theme-light) .spk-action-menu .item-orange i { color: #FB923C !important; }
  html:not(.theme-light) .spk-action-menu .item-amber,
  html:not(.theme-light) .spk-action-menu .item-amber i { color: #FBBF24 !important; }
  html:not(.theme-light) .spk-action-menu .item-blue,
  html:not(.theme-light) .spk-action-menu .item-blue i { color: #60A5FA !important; }
  html:not(.theme-light) .spk-action-menu .item-green,
  html:not(.theme-light) .spk-action-menu .item-green i { color: #4ADE80 !important; }
  html:not(.theme-light) .spk-action-menu .item-muted,
  html:not(.theme-light) .spk-action-menu .item-muted i { color: #CBD5E1 !important; }
  html:not(.theme-light) .spk-action-menu .item-red,
  html:not(.theme-light) .spk-action-menu .item-red i { color: #F87171 !important; }

  /* Row Highlights */
  .row-accent-danger td {
    background-color: rgba(239, 68, 68, 0.04) !important;
  }
  .row-accent-warning td {
    background-color: rgba(245, 158, 11, 0.04) !important;
  }

  /* Status Badges */
  .badge-status-selesai {
    background: var(--ibk-success-soft) !important;
    border: 1px solid var(--ibk-success-border) !important;
    color: var(--ibk-success) !important;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .badge-status-belum {
    background: var(--ibk-danger-soft) !important;
    border: 1px solid var(--ibk-danger-border) !important;
    color: var(--ibk-danger) !important;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .btn-badge-action {
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
    box-shadow: none !important;
  }
  .btn-badge-action::after {
    display: none !important;
  }
  .btn-wa-mini {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    background: rgba(16, 185, 129, 0.14);
    border: 1px solid rgba(16, 185, 129, 0.35);
    color: #059669;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    text-decoration: none;
    transition: all 150ms ease;
    flex-shrink: 0;
  }
  .btn-wa-mini:hover {
    background: #059669;
    border-color: #059669;
    color: #FFFFFF;
  }
  .badge-invoice-no {
    color: var(--ibk-text) !important;
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .badge-timeline-overdue {
    background: var(--ibk-danger-soft);
    border: 1px solid var(--ibk-danger-border);
    color: var(--ibk-danger);
    font-weight: 600;
    font-size: 11.5px;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .badge-timeline-ontime {
    background: var(--ibk-success-soft);
    border: 1px solid var(--ibk-success-border);
    color: var(--ibk-success);
    font-weight: 600;
    font-size: 11.5px;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .badge-stage-design {
    background: rgba(245, 158, 11, 0.12);
    border: 1px solid rgba(245, 158, 11, 0.24);
    color: #FBBF24;
    font-weight: 600;
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .badge-stage-production {
    background: rgba(234, 88, 12, 0.14);
    border: 1px solid rgba(234, 88, 12, 0.28);
    color: #FB923C;
    font-weight: 600;
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .badge-stage-owner {
    background: rgba(14, 165, 233, 0.14);
    border: 1px solid rgba(14, 165, 233, 0.28);
    color: #38BDF8;
    font-weight: 600;
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .theme-light .badge-stage-owner {
    background: rgba(2, 132, 199, 0.10);
    border: 1px solid rgba(2, 132, 199, 0.26);
    color: #0369A1;
  }
  .badge-stage-pending {
    background: var(--ibk-input-bg);
    border: 1px solid var(--ibk-border);
    color: var(--ibk-text-muted);
    font-weight: 600;
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  /* Action Ghost & Dropdown */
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
  .dropdown-divider {
    border-color: var(--ibk-border) !important;
    margin: 4px 0 !important;
  }

  /* DataTables Styling */
  .dataTables_wrapper {
    color: var(--ibk-text-muted) !important;
    padding: 0 !important;
    width: 100% !important;
  }
  .dataTables_wrapper > .row {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
  .dataTables_wrapper .dataTables_length,
  .dataTables_wrapper .dataTables_filter,
  .dataTables_wrapper .dataTables_info,
  .dataTables_wrapper .dataTables_paginate {
    color: var(--ibk-text-muted) !important;
    font-size: 13px !important;
  }
  .dataTables_wrapper::after {
    content: "";
    display: table;
    clear: both;
  }
  .dataTables_wrapper .dataTables_length {
    margin-bottom: 0 !important;
  }
  .dataTables_wrapper .dataTables_length label {
    margin-bottom: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px;
  }
  .dataTables_wrapper .dataTables_filter {
    margin-bottom: 0 !important;
  }
  .dataTables_wrapper .dataTables_filter label {
    margin-bottom: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
  }
  .dataTables_wrapper .dataTables_length select {
    background-color: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-input-border) !important;
    color: var(--ibk-input-text) !important;
    border-radius: 6px !important;
    height: 34px !important;
    padding: 3px 24px 3px 10px !important;
    outline: none !important;
  }
  .dataTables_wrapper .dataTables_filter input {
    background-color: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-input-border) !important;
    color: var(--ibk-input-text) !important;
    border-radius: 8px !important;
    padding: 6px 12px !important;
    margin-left: 0 !important;
    outline: none !important;
    height: 36px !important;
  }
  .dataTables_wrapper .dataTables_filter input:focus,
  .dataTables_wrapper .dataTables_length select:focus {
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2) !important;
  }
  /* Table Footer & Pagination (Standard Invoice Layout) */
  .ibk-table-footer {
    padding: 16px 24px !important;
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    border-top: 1px solid var(--ibk-border) !important;
    position: relative !important;
    z-index: 5 !important;
    min-height: 64px !important;
    box-sizing: border-box !important;
    background: transparent !important;
  }
  body.theme-light .ibk-table-footer,
  html.theme-light .ibk-table-footer,
  html[data-layout-mode="light"] .ibk-table-footer {
    border-top: 1px solid #EAE4DC !important;
    background: transparent !important;
  }
  #tokabeCustomInfo {
    display: flex !important;
    align-items: center !important;
    min-height: 38px !important;
  }
  #tokabeCustomPaginate {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    margin-left: auto !important;
  }
  .dataTables_info {
    color: var(--ibk-text-muted) !important;
    border-radius: 6px !important;
    font-size: 13px !important;
    padding: 0 !important;
    margin: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
  }
  .dataTables_paginate {
    display: inline-flex !important;
    align-items: center !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  .dataTables_paginate ul.pagination {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 4px 6px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 14px !important;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04), 0 4px 14px rgba(0, 0, 0, 0.25) !important;
  }
  .dataTables_paginate li.page-item {
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
    display: inline-flex !important;
  }
  .dataTables_paginate .page-link,
  .dataTables_paginate .paginate_button {
    min-width: 36px !important;
    height: 36px !important;
    padding: 0 10px !important;
    margin: 0 !important;
    border-radius: 10px !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    text-decoration: none !important;
    cursor: pointer !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    padding: 4px 10px !important;
    color: #B5AC9F !important;
    box-shadow: none !important;
    outline: none !important;
    transition: all 0.2s cubic-bezier(.2,.8,.2,1) !important;
    user-select: none !important;
  }
  .dataTables_paginate li.page-item:not(.active):not(.disabled) .page-link:hover,
  .dataTables_paginate .paginate_button:not(.current):not(.disabled):hover {
    background: rgba(249, 115, 22, 0.14) !important;
    border-color: rgba(249, 115, 22, 0.35) !important;
    color: #FB923C !important;
    transform: translateY(-2px) scale(1.05) !important;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2) !important;
  }
  .dataTables_paginate li.page-item:not(.active):not(.disabled) .page-link:active,
  .dataTables_paginate .paginate_button:not(.current):not(.disabled):active {
    transform: scale(0.94) !important;
  }
  .dataTables_paginate li.page-item.active .page-link,
  .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #F97316 0%, #F59E0B 100%) !important;
    color: #1A0F05 !important;
    font-weight: 700 !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    box-shadow: 0 4px 16px rgba(249, 115, 22, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.35) !important;
    transform: translateY(-1px) scale(1.06) !important;
    animation: ibkPageActivePop 260ms cubic-bezier(.2,.8,.2,1) !important;
    z-index: 2 !important;
  }
  @keyframes ibkPageActivePop {
    0% { transform: scale(0.88); opacity: 0.7; }
    60% { transform: scale(1.1); }
    100% { transform: translateY(-1px) scale(1.06); opacity: 1; }
  }
  .dataTables_paginate li.page-item.previous .page-link,
  .dataTables_paginate li.page-item.next .page-link,
  .dataTables_paginate .paginate_button.previous,
  .dataTables_paginate .paginate_button.next {
    font-size: 16px !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    background: rgba(255, 255, 255, 0.04) !important;
  }
  .dataTables_paginate li.page-item.disabled .page-link,
  .dataTables_paginate .paginate_button.disabled {
    opacity: 0.3 !important;
    cursor: not-allowed !important;
    pointer-events: none !important;
    background: transparent !important;
    border-color: transparent !important;
    color: #71717A !important;
    box-shadow: none !important;
    transform: none !important;
  }

  /* Light Mode Overrides for Table Footer & Pagination */
  body.theme-light .dataTables_info,
  html.theme-light .dataTables_info,
  html[data-layout-mode="light"] .dataTables_info {
    color: #64748B !important;
  }
  body.theme-light .dataTables_paginate ul.pagination,
  html.theme-light .dataTables_paginate ul.pagination,
  html[data-layout-mode="light"] .dataTables_paginate ul.pagination {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
  }
  body.theme-light .dataTables_paginate .page-link,
  body.theme-light .dataTables_paginate .paginate_button,
  html.theme-light .dataTables_paginate .page-link,
  html.theme-light .dataTables_paginate .paginate_button,
  html[data-layout-mode="light"] .dataTables_paginate .page-link,
  html[data-layout-mode="light"] .dataTables_paginate .paginate_button {
    color: #475569 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
  }
  body.theme-light .dataTables_paginate li.page-item:not(.active):not(.disabled) .page-link:hover,
  body.theme-light .dataTables_paginate .paginate_button:not(.current):not(.disabled):hover,
  html.theme-light .dataTables_paginate li.page-item:not(.active):not(.disabled) .page-link:hover,
  html.theme-light .dataTables_paginate .paginate_button:not(.current):not(.disabled):hover,
  html[data-layout-mode="light"] .dataTables_paginate li.page-item:not(.active):not(.disabled) .page-link:hover,
  html[data-layout-mode="light"] .dataTables_paginate .paginate_button:not(.current):not(.disabled):hover {
    background: #FFF7ED !important;
    border-color: #FDBA74 !important;
    color: #C2410C !important;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.12) !important;
  }
  body.theme-light .dataTables_paginate li.page-item.active .page-link,
  body.theme-light .dataTables_paginate .paginate_button.current,
  html.theme-light .dataTables_paginate li.page-item.active .page-link,
  html.theme-light .dataTables_paginate .paginate_button.current,
  html[data-layout-mode="light"] .dataTables_paginate li.page-item.active .page-link,
  html[data-layout-mode="light"] .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #EA580C 0%, #F59E0B 100%) !important;
    color: #FFFFFF !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35) !important;
  }
  body.theme-light .dataTables_paginate li.page-item.previous .page-link,
  body.theme-light .dataTables_paginate li.page-item.next .page-link,
  body.theme-light .dataTables_paginate .paginate_button.previous,
  body.theme-light .dataTables_paginate .paginate_button.next,
  html.theme-light .dataTables_paginate li.page-item.previous .page-link,
  html.theme-light .dataTables_paginate li.page-item.next .page-link,
  html.theme-light .dataTables_paginate .paginate_button.previous,
  html.theme-light .dataTables_paginate .paginate_button.next,
  html[data-layout-mode="light"] .dataTables_paginate li.page-item.previous .page-link,
  html[data-layout-mode="light"] .dataTables_paginate li.page-item.next .page-link,
  html[data-layout-mode="light"] .dataTables_paginate .paginate_button.previous,
  html[data-layout-mode="light"] .dataTables_paginate .paginate_button.next {
    border: 1px solid #E2E8F0 !important;
    background: #FFFFFF !important;
    color: #475569 !important;
  }
  body.theme-light .dataTables_paginate li.page-item.disabled .page-link,
  body.theme-light .dataTables_paginate .paginate_button.disabled,
  html.theme-light .dataTables_paginate li.page-item.disabled .page-link,
  html.theme-light .dataTables_paginate .paginate_button.disabled,
  html[data-layout-mode="light"] .dataTables_paginate li.page-item.disabled .page-link,
  html[data-layout-mode="light"] .dataTables_paginate .paginate_button.disabled {
    opacity: 0.35 !important;
    background: transparent !important;
    border-color: transparent !important;
    color: #94A3B8 !important;
  }

  /* Modal */
  .modal-content {
    background-color: var(--ibk-modal-bg) !important;
    border: 1px solid var(--ibk-modal-border) !important;
    color: var(--ibk-text) !important;
    border-radius: 12px !important;
  }
  .btn-form-cancel {
    background: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-border) !important;
    color: var(--ibk-text-muted) !important;
    border-radius: 8px !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    padding: 8px 18px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 150ms ease;
  }
  .btn-form-cancel:hover {
    background: var(--ibk-surface-hover) !important;
    color: var(--ibk-text) !important;
  }

  /* Filter Tab Jenis SPK (Semua / Produksi / Pengrajin / Owner) */
  #table-spk_wrapper > .row:first-child > div.spk-toolbar-filter-col,
  .spk-toolbar-filter-col {
    max-width: none !important;
    flex: 1 1 auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    flex-wrap: wrap !important;
    gap: 10px 12px !important;
  }
  #table-spk_wrapper .dataTables_filter {
    flex: 0 0 auto !important;
    width: auto !important;
  }
  #table-spk_wrapper .dataTables_filter label {
    width: auto !important;
  }
  #table-spk_wrapper .dataTables_filter input {
    width: 260px !important;
    min-width: 220px !important;
  }
  #table-spk_wrapper .spk-toolbar-filter-col .spk-jenis-tabs,
  .spk-toolbar-filter-col .spk-jenis-tabs {
    order: 2 !important;
    flex: 0 1 auto !important;
  }
  .spk-jenis-tabs {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px;
    border-radius: 10px;
    background: var(--ibk-input-bg);
    border: 1px solid var(--ibk-border);
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }
  .spk-jenis-tabs::-webkit-scrollbar {
    display: none;
  }
  .spk-jenis-tab {
    border: none;
    background: transparent;
    color: var(--ibk-text-muted);
    font-size: 12.5px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 150ms ease, color 150ms ease, box-shadow 150ms ease;
    flex-shrink: 0;
  }
  .spk-jenis-tab:hover {
    color: var(--ibk-text);
    background: var(--ibk-surface-hover);
  }
  .spk-jenis-tab.active {
    background: #EA580C;
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
  }
  .spk-jenis-count {
    font-size: 11px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 9999px;
    background: rgba(120, 113, 108, 0.16);
    color: inherit;
    font-variant-numeric: tabular-nums;
  }
  .spk-jenis-tab.active .spk-jenis-count {
    background: rgba(255, 255, 255, 0.24);
    color: #FFFFFF;
  }
</style>
@endsection

@extends('layout.template')

@section('content')
<!-- Delete Modal -->
<div class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" id="deleteModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-body text-center p-4">
        <input type="hidden" name="spk_delete_id" id="spk_id">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; border-radius: 50%; background: var(--ibk-danger-soft); border: 1px solid var(--ibk-danger-border);">
          <i class="ri-delete-bin-line fs-24 text-danger"></i>
        </div>
        <h5 class="fw-bold mb-2" style="color: var(--ibk-text);">Hapus Data SPK?</h5>
        <p class="fs-13 mb-4" style="color: var(--ibk-text-muted);">
          Apakah Anda yakin ingin menghapus data Surat Perintah Kerja ini? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn-form-cancel" data-bs-dismiss="modal">
            <i class="ri-close-line fs-16"></i>
            <span>Batal</span>
          </button>
          <form id="deleteForm" action="{{ url('/delete-spk') }}" method="POST">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold" style="border-radius: 8px;">
              <i class="ri-delete-bin-line fs-16"></i>
              <span>Ya, Hapus</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="page-content">
  <div class="container-fluid">
    <div class="surat-page-wrapper">

      <!-- 1. Header & Actions -->
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <i class="ri-mail-settings-line"></i>
            <span>Daftar SPK (Surat Perintah Kerja)</span>
          </h1>
          <div class="ibk-page-subtitle">Monitoring tahapan pengerjaan, respon desain & produksi, serta timeline target penyelesaian</div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
          @if (Auth::check() && Auth::user()->hasRole('Admin', 'Pemilik', 'Developer'))
            <a href="{{ url('/tambah-spk') }}" class="ibk-btn-primary" aria-label="Tambah SPK Baru">
              <i class="ri-add-line fs-16" aria-hidden="true"></i>
              <span>Buat SPK Baru</span>
            </a>
          @endif
        </div>
      </div>

      <!-- Alert WA Otomatis setelah SPK Selesai -->
      @if(session('auto_wa_url'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center flex-wrap gap-2 mb-4" role="alert" style="background: var(--ibk-success-soft); border: 1px solid var(--ibk-success-border); color: var(--ibk-success); border-radius: 10px;">
          <i class="ri-whatsapp-line fs-20"></i>
          <div class="flex-grow-1 fs-13 fw-medium">
            <strong>{{ session('auto_wa_label', 'SPK') }}</strong> telah selesai! Silakan klik tombol di kanan untuk langsung mengabari Admin lewat WhatsApp jika belum terbuka otomatis.
          </div>
          <a href="{{ session('auto_wa_url') }}" target="_blank" rel="noopener" class="btn btn-sm text-white fw-semibold px-3 py-1" style="background: #059669; border-radius: 6px;">
            <i class="ri-whatsapp-line me-1"></i>Kabari WA Admin
          </a>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      <!-- 2. Summary KPI Cards -->
      <div class="row g-3 mb-4">
        <!-- KPI 1: SPK Belum Selesai -->
        <div class="col-md-4">
          <div class="ibk-kpi-card">
            <div>
              <div class="kpi-title">SPK Belum Selesai</div>
              <h4 class="kpi-amount num" style="color: var(--ibk-brand-text);" aria-label="SPK Belum Selesai: {{ $belum_selesai }}">
                {{ $belum_selesai }}
              </h4>
              <span class="fs-12 mt-1 d-block text-muted">Pesanan dalam tahapan pengerjaan</span>
            </div>
            <div class="kpi-icon-box icon-box-amber" aria-hidden="true">
              <i class="ri-tools-line"></i>
            </div>
          </div>
        </div>

        <!-- KPI 2: SPK Belum Diproses -->
        <div class="col-md-4">
          <div class="ibk-kpi-card">
            <div>
              <div class="kpi-title">SPK Belum Diproses</div>
              <h4 class="kpi-amount num" style="color: var(--ibk-danger);" aria-label="SPK Belum Diproses: {{ $belum_proses }}">
                {{ $belum_proses }}
              </h4>
              <span class="fs-12 mt-1 d-block text-muted">Menunggu respon tim kerja</span>
            </div>
            <div class="kpi-icon-box icon-box-rose" aria-hidden="true">
              <i class="ri-time-line"></i>
            </div>
          </div>
        </div>

        <!-- KPI 3: Total Berkas SPK -->
        <div class="col-md-4">
          <div class="ibk-kpi-card">
            <div>
              <div class="kpi-title">Total Berkas SPK</div>
              <h4 class="kpi-amount num" aria-label="Total Berkas SPK: {{ count($spk) }}">
                {{ count($spk) }}
              </h4>
              <span class="fs-12 mt-1 d-block text-muted">Seluruh data riwayat berkas SPK</span>
            </div>
            <div class="kpi-icon-box icon-box-emerald" aria-hidden="true">
              <i class="ri-file-list-3-line"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Timeline Chart Card -->
      <div class="ibk-card mb-4">
        <div class="ibk-card-header">
          <div>
            <div class="ibk-card-title">
              <i class="ri-bar-chart-grouped-line"></i>
              <span>Analisis Timeline Pengerjaan SPK</span>
            </div>
            <div class="fs-12 text-muted mt-1">Durasi pengerjaan per SPK (Waktu Desain, Waktu Produksi, dan Total)</div>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-time-filter tombol active" onclick="timeFrame('week')" id="btn-week" aria-label="Tampilkan timeframe 1 minggu">
              1W
            </button>
            <button type="button" class="btn btn-time-filter tombol" onclick="timeFrame('month')" id="btn-month" aria-label="Tampilkan timeframe 1 bulan">
              1M
            </button>
          </div>
        </div>
        <div class="p-3">
          <div id="spk-chart-empty" style="display: none; min-height: 200px; padding: 24px 16px; border: 1px dashed var(--ibk-border); border-radius: 10px; background: var(--ibk-surface-hover); flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 8px;">
            <i class="ri-bar-chart-line" style="font-size: 30px; color: var(--ibk-text-dim);" aria-hidden="true"></i>
            <div class="fw-semibold" style="font-size: 13.5px; color: var(--ibk-text);">Belum ada data timeline SPK</div>
            <div style="font-size: 12px; color: var(--ibk-text-muted); max-width: 340px;">
              Grafik akan tampil otomatis setelah ada SPK yang selesai dikerjakan pada periode ini.
            </div>
          </div>
          <div id="column_chart" class="apex-charts" dir="ltr"></div>
        </div>
      </div>

      <!-- Render SPK Chart IMMEDIATELY before browser parses the large table below -->
      <script>
        const nomorInvWeek = {!! json_encode($noInvWeek) !!};
        const tlDesignsWeek = {!! json_encode($tlDesgnWeek) !!};
        const tlProductionsWeek = {!! json_encode($tlProdWeek) !!};
        const tlKeseluruhanWeek = {!! json_encode($tlWeek) !!};
        const nomorInvMonth = {!! json_encode($noInvMonth) !!};
        const tlDesignsMonth = {!! json_encode($tlDesgnMonth) !!};
        const tlKeseluruhanMonth = {!! json_encode($tlMonth) !!};
        const tlProductionsMonth = {!! json_encode($tlProdMonth) !!};
      </script>
      <script src="{{ asset('js/halaman/spk.js') }}?v=20261229a"></script>

      <!-- 4. Table Section -->
      @php
        $showJenisFilter = Auth::check() && Auth::user()->hasRole('Admin', 'AdminTKB', 'Pemilik', 'Developer', 'Magang');
        $countSpkAll = count($spk);
        $countSpkProduksi = $spk->filter(fn($s) => !in_array(strtolower(trim((string) ($s->jenis_spk ?: 'Produksi'))), ['pengrajin', 'owner'], true))->count();
        $countSpkPengrajin = $spk->filter(fn($s) => strtolower(trim((string) ($s->jenis_spk ?? ''))) === 'pengrajin')->count();
        $countSpkOwner = $spk->filter(fn($s) => strtolower(trim((string) ($s->jenis_spk ?? ''))) === 'owner')->count();
      @endphp
      <div class="ibk-card">
        <div class="ibk-card-header">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="ibk-card-title">
              <i class="ri-history-line"></i>
              <span>Daftar Riwayat SPK</span>
            </div>
            <span class="badge-count-pill" id="spk-header-count-pill">{{ $countSpkAll }} Berkas</span>
          </div>
        </div>

        @if($showJenisFilter)
          <div id="spkJenisTabsTemplate" class="d-none">
            <div class="spk-jenis-tabs" id="spkJenisTabs" role="tablist" aria-label="Filter Jenis SPK">
              <button type="button" class="spk-jenis-tab active" data-jenis="" data-count="{{ $countSpkAll }}" role="tab" aria-selected="true">
                <span>Semua</span>
                <span class="spk-jenis-count">{{ $countSpkAll }}</span>
              </button>
              <button type="button" class="spk-jenis-tab" data-jenis="Produksi" data-count="{{ $countSpkProduksi }}" role="tab" aria-selected="false">
                <i class="ri-settings-3-line fs-13" aria-hidden="true"></i>
                <span>SPK Produksi</span>
                <span class="spk-jenis-count">{{ $countSpkProduksi }}</span>
              </button>
              <button type="button" class="spk-jenis-tab" data-jenis="Pengrajin" data-count="{{ $countSpkPengrajin }}" role="tab" aria-selected="false">
                <i class="ri-hammer-line fs-13" aria-hidden="true"></i>
                <span>SPK Pengrajin</span>
                <span class="spk-jenis-count">{{ $countSpkPengrajin }}</span>
              </button>
              <button type="button" class="spk-jenis-tab" data-jenis="Owner" data-count="{{ $countSpkOwner }}" role="tab" aria-selected="false">
                <i class="ri-user-star-line fs-13" aria-hidden="true"></i>
                <span>SPK Owner</span>
                <span class="spk-jenis-count">{{ $countSpkOwner }}</span>
              </button>
            </div>
          </div>
        @endif

        <div class="card-body p-0">
          <table class="table align-middle mb-0 tokabe-table" id="table-spk" aria-label="Tabel Riwayat SPK">
            <thead>
              <tr>
                <th scope="col" class="text-center text-nowrap" style="width: 45px;">NO.</th>
                <th scope="col" class="text-center text-nowrap" style="width: 115px;">ID SPK</th>
                <th scope="col" class="text-center text-nowrap" style="width: 135px;">JENIS SPK</th>
                <th scope="col" class="text-center text-nowrap" style="width: 115px;">TANGGAL SPK</th>
                <th scope="col" style="min-width: 240px;">PEKERJAAN</th>
                <th scope="col" class="text-center text-nowrap" style="width: 130px;">PELANGGAN</th>
                <th scope="col" class="text-nowrap" style="width: 120px;">JENIS BAHAN</th>
                <th scope="col" class="text-center text-nowrap" style="width: 115px;">TARGET SELESAI</th>
                <th scope="col" class="text-center" style="width: 165px;">TIMELINE</th>
                <th scope="col" class="text-center text-nowrap" style="width: 145px;">STATUS KERJA</th>
                <th scope="col" class="text-center text-nowrap tokabe-th-aksi">AKSI</th>
              </tr>
            </thead>
            <tbody>
              @php
                $authUser = Auth::user();
                $authRole = $authUser ? strtolower(trim((string) $authUser->role)) : '';
                $authId = $authUser ? (int) $authUser->id : 0;
                $canManageSpk = $authUser && $authUser->hasRole('Admin', 'AdminTKB', 'Pemilik', 'Developer');
                $isAdminActor = $authUser && $authUser->isAdmin();
                $baseUrl = rtrim(url('/'), '/');
              @endphp
              @foreach ($spk as $surat)
                @php
                  $statusNorm = $surat->status_kerja_norm ?? ($surat->status_kerja === 'Selesai' ? 'Selesai' : (in_array($surat->status_kerja, ['Diproses', 'Proses Design', 'Proses Produksi'], true) ? 'Diproses' : 'Belum Diproses'));
                  $isLate = ($surat->color == 'red' && $statusNorm !== 'Selesai');
                  $isExpress = ($surat->express == 'Y' && $statusNorm !== 'Selesai');
                  $tglMulaiTs = $surat->tgl_mulai ? strtotime((string) $surat->tgl_mulai) : false;
                  $tglTargetTs = $surat->target_selesai ? strtotime((string) $surat->target_selesai) : false;
                  $jenisSpk = $surat->jenis_spk ?: 'Produksi';
                  $canProcessThis = $authUser && (
                    $canManageSpk
                    || ($authRole === 'produksi' && $jenisSpk === 'Produksi')
                    || ($authRole === 'pengrajin' && $jenisSpk === 'Pengrajin' && (empty($surat->assigned_user_id) || (int)$surat->assigned_user_id === $authId))
                  );
                @endphp
                <tr class="{{ $isLate ? 'row-accent-danger' : ($isExpress ? 'row-accent-warning' : '') }}">
                  {{-- No --}}
                  <td class="text-center num text-muted fw-semibold" style="font-size: 12.5px;">{{ $loop->iteration }}</td>

                  {{-- ID SPK --}}
                  <td class="text-center text-nowrap">
                    <div class="d-inline-flex align-items-center gap-1">
                      <span class="badge-invoice-no">
                        <i class="ri-file-list-2-line text-muted" aria-hidden="true"></i>
                        <span>#{{ $surat->nomor_tampil }}</span>
                      </span>
                      @if($surat->express == 'Y')
                        <span class="badge py-0.5 px-1.5 fs-10 fw-bold" style="background: rgba(234, 88, 12, 0.16); color: #EA580C; border: 1px solid rgba(234, 88, 12, 0.3); border-radius: 4px;">KILAT</span>
                      @endif
                    </div>
                  </td>

                  {{-- Jenis SPK (Produksi / Pengrajin / Owner) --}}
                  <td class="text-center text-nowrap">
                    @if($jenisSpk === 'Pengrajin')
                      <span class="badge-stage-design">
                        <i class="ri-hammer-line fs-12" aria-hidden="true"></i>
                        <span>Pengrajin</span>
                      </span>
                      @if($surat->assignedUser)
                        <div class="fs-11 text-muted mt-1 text-truncate" style="max-width: 130px; margin: 0 auto;" title="{{ $surat->assignedUser->nama }}">{{ $surat->assignedUser->nama }}</div>
                      @endif
                    @elseif($jenisSpk === 'Owner')
                      <span class="badge-stage-owner">
                        <i class="ri-user-star-line fs-12" aria-hidden="true"></i>
                        <span>Owner</span>
                      </span>
                    @else
                      <span class="badge-stage-production">
                        <i class="ri-settings-3-line fs-12" aria-hidden="true"></i>
                        <span>Produksi</span>
                      </span>
                    @endif
                  </td>

                  {{-- Tanggal SPK --}}
                  <td class="text-nowrap text-center num">
                    @if($tglMulaiTs)
                      <div class="fw-semibold" style="font-size: 12px; color: var(--ibk-text); line-height: 1.2;">{{ date('d/m/Y', $tglMulaiTs) }}</div>
                      <small class="text-muted" style="font-size: 11px;">{{ date('H:i', $tglMulaiTs) }} WIB</small>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>

                  {{-- Pekerjaan --}}
                  <td>
                    <div class="spk-pekerjaan-clamp" title="{{ $surat->pekerjaan }}">
                      {{ $surat->pekerjaan }}
                    </div>
                  </td>

                  {{-- Pelanggan --}}
                  <td class="text-center text-nowrap">
                    @if($jenisSpk === 'Owner' && (empty($surat->customer) || trim((string) $surat->customer) === '-'))
                      <span class="text-muted">-</span>
                    @else
                      <div class="fw-bold text-truncate" style="max-width: 125px; margin: 0 auto; color: var(--ibk-text); font-size: 12.5px;" title="{{ $surat->customer }}">
                        <i class="ri-user-3-line text-muted fs-12 me-1" aria-hidden="true"></i>{{ $surat->customer }}
                      </div>
                    @endif
                  </td>

                  {{-- Jenis Bahan --}}
                  <td class="text-nowrap">
                    <div class="text-muted text-truncate" style="max-width: 120px; font-size: 12.5px;" title="{{ $surat->jenis_bahan ?: '-' }}">
                      {{ $surat->jenis_bahan ?: '-' }}
                    </div>
                  </td>

                  {{-- Target Penyelesaian --}}
                  <td class="text-center text-nowrap num">
                    @if($tglTargetTs)
                      <div class="fw-semibold" style="font-size: 12px; color: var(--ibk-text); line-height: 1.2;">{{ date('d/m/Y', $tglTargetTs) }}</div>
                      <small class="text-muted" style="font-size: 11px;">{{ date('H:i', $tglTargetTs) }} WIB</small>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>

                  {{-- Timeline --}}
                  <td class="text-center text-nowrap">
                    <div class="d-flex align-items-center justify-content-center" style="height: 36px;" title="{{ $isLate ? 'Melewati batas target penyelesaian' : 'Status waktu pengerjaan' }}">
                      @if($isLate)
                        <span class="badge-timeline-overdue">
                          <i class="ri-alarm-warning-fill" aria-hidden="true"></i>{{ $surat->timeline }}
                        </span>
                      @else
                        <span class="badge-timeline-ontime">
                          <i class="ri-check-line" aria-hidden="true"></i>{{ $surat->timeline ?: 'Tepat waktu' }}
                        </span>
                      @endif
                    </div>
                  </td>

                  {{-- Status Kerja (Admin: Belum Selesai / Tandai Selesai tanpa WA; Produksi/Pengrajin: 3 Tahap + WA Admin) --}}
                  <td class="text-center text-nowrap">
                    @php
                      $rowWaUrl = ($canProcessThis && !$isAdminActor && $statusNorm === 'Selesai')
                        ? \App\Http\Controllers\SpkController::buildAdminWaUrl($surat, $authUser)
                        : null;
                    @endphp
                    @if ($canProcessThis && $isAdminActor)
                      <div class="dropdown d-inline-block">
                        <button class="btn btn-badge-action dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-label="Ubah Status Kerja SPK #{{ $surat->id }}">
                          @if($statusNorm === 'Selesai')
                            <span class="badge-status-selesai">
                              <i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i>
                              <span>Selesai</span>
                              <i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i>
                            </span>
                          @else
                            <span class="badge-stage-pending">
                              <i class="ri-time-line fs-13" aria-hidden="true"></i>
                              <span>Belum Selesai</span>
                              <i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i>
                            </span>
                          @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          @if($statusNorm === 'Selesai')
                            <li>
                              <a class="dropdown-item" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Belum%20Diproses' }}">
                                <i class="ri-time-line fs-15 text-secondary" aria-hidden="true"></i>
                                <span>Ubah ke Belum Selesai</span>
                              </a>
                            </li>
                          @else
                            <li>
                              <a class="dropdown-item text-success" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Selesai' }}">
                                <i class="ri-checkbox-circle-line fs-15 text-success" aria-hidden="true"></i>
                                <span>Tandai Selesai</span>
                              </a>
                            </li>
                          @endif
                        </ul>
                      </div>
                    @elseif ($canProcessThis)
                      <div class="d-inline-flex align-items-center justify-content-center gap-1">
                        <div class="dropdown d-inline-block">
                          <button class="btn btn-badge-action dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-label="Ubah Status Kerja SPK #{{ $surat->id }}">
                            @if($statusNorm === 'Selesai')
                              <span class="badge-status-selesai">
                                <i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i>
                                <span>Selesai</span>
                                <i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i>
                              </span>
                            @elseif($statusNorm === 'Diproses')
                              <span class="badge-stage-production">
                                <i class="ri-loader-4-line fs-13" aria-hidden="true"></i>
                                <span>Diproses</span>
                                <i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i>
                              </span>
                            @else
                              <span class="badge-stage-pending">
                                <i class="ri-time-line fs-13" aria-hidden="true"></i>
                                <span>Belum Diproses</span>
                                <i class="ri-arrow-down-s-line fs-14 ms-1" aria-hidden="true"></i>
                              </span>
                            @endif
                          </button>
                          <ul class="dropdown-menu dropdown-menu-end">
                            @if($statusNorm === 'Belum Diproses')
                              <li>
                                <a class="dropdown-item" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Diproses' }}">
                                  <i class="ri-play-circle-line fs-15 text-warning" aria-hidden="true"></i>
                                  <span>Ubah ke Diproses</span>
                                </a>
                              </li>
                            @elseif($statusNorm === 'Diproses')
                              <li>
                                <a class="dropdown-item" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Belum%20Diproses' }}">
                                  <i class="ri-time-line fs-15 text-secondary" aria-hidden="true"></i>
                                  <span>Ubah ke Belum Diproses</span>
                                </a>
                              </li>
                              <li>
                                <a class="dropdown-item text-success" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Selesai' }}">
                                  <i class="ri-checkbox-circle-line fs-15 text-success" aria-hidden="true"></i>
                                  <span>Tandai Selesai (Kirim WA)</span>
                                </a>
                              </li>
                            @else
                              <li>
                                <a class="dropdown-item" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Diproses' }}">
                                  <i class="ri-play-circle-line fs-15 text-warning" aria-hidden="true"></i>
                                  <span>Ubah ke Diproses</span>
                                </a>
                              </li>
                              <li>
                                <a class="dropdown-item" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Belum%20Diproses' }}">
                                  <i class="ri-time-line fs-15 text-secondary" aria-hidden="true"></i>
                                  <span>Ubah ke Belum Diproses</span>
                                </a>
                              </li>
                              @if($rowWaUrl)
                                <li class="dropdown-divider"></li>
                                <li>
                                  <a class="dropdown-item text-success" href="{{ $rowWaUrl }}" target="_blank" rel="noopener">
                                    <i class="ri-whatsapp-line fs-15 text-success" aria-hidden="true"></i>
                                    <span>Kabari Admin via WA</span>
                                  </a>
                                </li>
                              @endif
                            @endif
                          </ul>
                        </div>
                        @if($statusNorm === 'Selesai' && $rowWaUrl)
                          <a href="{{ $rowWaUrl }}" target="_blank" rel="noopener" class="btn-wa-mini" title="Kabari Admin via WhatsApp" aria-label="Kabari Admin via WhatsApp untuk SPK #{{ $surat->id }}">
                            <i class="ri-whatsapp-line" aria-hidden="true"></i>
                          </a>
                        @endif
                      </div>
                    @else
                      @if($statusNorm === 'Selesai')
                        <span class="badge-status-selesai">
                          <i class="ri-checkbox-circle-fill fs-13" aria-hidden="true"></i>
                          <span>Selesai</span>
                        </span>
                      @elseif($statusNorm === 'Diproses')
                        <span class="badge-stage-production">
                          <i class="ri-loader-4-line fs-13" aria-hidden="true"></i>
                          <span>Diproses</span>
                        </span>
                      @else
                        <span class="badge-stage-pending">
                          <i class="ri-time-line fs-13" aria-hidden="true"></i>
                          <span>Belum Diproses</span>
                        </span>
                      @endif
                    @endif
                  </td>

                  {{-- Aksi (Sticky Right + Invoice-style Action Menu) --}}
                  <td class="text-center text-nowrap tokabe-col-aksi">
                    <div class="dropdown tokabe-action-dropdown">
                      <button class="btn btn-action-ghost" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-label="Menu Aksi SPK #{{ $surat->id }}">
                        <i class="ri-more-2-fill fs-16" aria-hidden="true"></i>
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end spk-action-menu">
                        <li>
                          <a class="dropdown-item item-orange" href="{{ $baseUrl . '/lihat-spk/' . $surat->id }}">
                            <i class="ri-eye-line" aria-hidden="true"></i>
                            <span>Lihat SPK</span>
                          </a>
                        </li>

                        @if ($canProcessThis)
                          <li class="dropdown-divider"></li>
                          @if ($isAdminActor)
                            @if($statusNorm === 'Selesai')
                              <li>
                                <a class="dropdown-item item-muted" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Belum%20Diproses' }}">
                                  <i class="ri-time-line" aria-hidden="true"></i>
                                  <span>Belum Selesai</span>
                                </a>
                              </li>
                            @else
                              <li>
                                <a class="dropdown-item item-green" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Selesai' }}">
                                  <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                                  <span>Tandai Selesai</span>
                                </a>
                              </li>
                            @endif
                          @else
                            @if($statusNorm === 'Belum Diproses')
                              <li>
                                <a class="dropdown-item item-amber" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Diproses' }}">
                                  <i class="ri-play-circle-line" aria-hidden="true"></i>
                                  <span>Ubah ke Diproses</span>
                                </a>
                              </li>
                            @elseif($statusNorm === 'Diproses')
                              <li>
                                <a class="dropdown-item item-muted" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Belum%20Diproses' }}">
                                  <i class="ri-time-line" aria-hidden="true"></i>
                                  <span>Ubah ke Belum Diproses</span>
                                </a>
                              </li>
                              <li>
                                <a class="dropdown-item item-green" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Selesai' }}">
                                  <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                                  <span>Selesai &amp; Kirim WA</span>
                                </a>
                              </li>
                            @else
                              <li>
                                <a class="dropdown-item item-amber" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Diproses' }}">
                                  <i class="ri-play-circle-line" aria-hidden="true"></i>
                                  <span>Ubah ke Diproses</span>
                                </a>
                              </li>
                              <li>
                                <a class="dropdown-item item-muted" href="{{ $baseUrl . '/ubah-proses-spk/' . $surat->id . '?status=Belum%20Diproses' }}">
                                  <i class="ri-time-line" aria-hidden="true"></i>
                                  <span>Ubah ke Belum Diproses</span>
                                </a>
                              </li>
                              @if($rowWaUrl)
                                <li>
                                  <a class="dropdown-item item-green" href="{{ $rowWaUrl }}" target="_blank" rel="noopener">
                                    <i class="ri-whatsapp-line" aria-hidden="true"></i>
                                    <span>Kabari Admin (WA)</span>
                                  </a>
                                </li>
                              @endif
                            @endif
                          @endif
                        @endif

                        @if ($canManageSpk)
                          <li class="dropdown-divider"></li>
                          <li>
                            <a class="dropdown-item item-blue" href="{{ $baseUrl . '/edit-spk/' . $surat->id }}">
                              <i class="ri-pencil-line" aria-hidden="true"></i>
                              <span>Edit SPK</span>
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item item-amber" target="_blank" href="{{ $baseUrl . '/cetak-spk/' . $surat->id }}">
                              <i class="ri-printer-line" aria-hidden="true"></i>
                              <span>Cetak SPK</span>
                            </a>
                          </li>
                        @endif
                        <li>
                          <button type="button" class="dropdown-item btn-share-spk"
                            data-nomor="{{ $surat->nomor_tampil }}"
                            data-jenis="{{ $jenisSpk }}"
                            data-pelanggan="{{ $surat->customer }}"
                            data-pekerjaan="{{ $surat->pekerjaan }}"
                            data-target="{{ $tglTargetTs ? date('d/m/Y H:i', $tglTargetTs) . ' WIB' : '-' }}"
                            data-status="{{ $statusNorm }}"
                            data-timeline="{{ $surat->timeline ?: '-' }}"
                            data-url="{{ $baseUrl . '/lihat-spk/' . $surat->id }}">
                            <i class="ri-whatsapp-line fs-15 text-success" aria-hidden="true"></i>
                            <span>Share SPK</span>
                          </button>
                        </li>
                        @if ($canManageSpk)
                          <li class="dropdown-divider"></li>
                          <li>
                            <button type="button" data-bs-toggle="modal" data-bs-target="#deleteModal" class="dropdown-item item-red hapus-btn" value="{{ $surat->id }}" data-url="{{ $baseUrl . '/delete-spk/' . $surat->id }}">
                              <i class="ri-delete-bin-line" aria-hidden="true"></i>
                              <span>Hapus SPK</span>
                            </button>
                          </li>
                        @endif
                      </ul>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Table Footer matching Invoice standard -->
        <div class="ibk-table-footer">
          <div id="tokabeCustomInfo"></div>
          <div id="tokabeCustomPaginate"></div>
        </div>
      </div>

    </div>
  </div>
</div>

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

  $(document).ready(function() {
    initPageTheme();
  });
</script>
@endsection

@section('plugins')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function() {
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
      wrapper.children('.row:last-child').each(function() {
        if ($(this).find('.dataTables_info, .dataTables_paginate').length === 0) {
          $(this).hide();
        }
      });
    }

    if ($.fn.DataTable.isDataTable('#table-spk')) {
      $('#table-spk').DataTable().destroy();
    }
    var spkTable = $('#table-spk').DataTable({
      paging: true,
      pageLength: 10,
      lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
      ordering: false,
      autoWidth: false,
      scrollX: false,
      deferRender: true,
      orderClasses: false,
      dom: "<'row p-3 pb-2 align-items-center'<'col-sm-12 col-md-auto'l><'col-sm-12 col-md spk-toolbar-filter-col'f>>" +
           "<'table-responsive'tr>" +
           "<'row d-none'<'col-sm-6'i><'col-sm-6'p>>",
      drawCallback: function() {
        syncCustomFooter('#table-spk');
      },
      language: {
        search: "",
        searchPlaceholder: "Cari SPK / pelanggan...",
        lengthMenu: "Tampilkan _MENU_ entri",
        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ berkas",
        infoEmpty: "Tidak ada data berkas",
        infoFiltered: "(disaring dari _MAX_ total berkas)",
        paginate: {
          first: '<i class="ri-skip-back-line"></i>',
          previous: '<i class="ri-arrow-left-s-line"></i>',
          next: '<i class="ri-arrow-right-s-line"></i>',
          last: '<i class="ri-skip-forward-line"></i>'
        }
      }
    });

    // Pindahkan Filter Tab Jenis SPK ke samping input Cari SPK / pelanggan
    var jenisTabsEl = $('#spkJenisTabs');
    var filterColEl = $('#table-spk_wrapper .spk-toolbar-filter-col');
    if (jenisTabsEl.length && filterColEl.length) {
      filterColEl.append(jenisTabsEl);
      $('#spkJenisTabsTemplate').remove();
    }

    requestAnimationFrame(function() { syncCustomFooter('#table-spk'); });

    // Tombol Share SPK via WhatsApp sesuai jenis SPK
    $(document).on('click', '.btn-share-spk', function() {
      var btn = $(this);
      var nomor = btn.data('nomor') || '';
      var jenis = String(btn.data('jenis') || 'Produksi').trim();
      var jenisLower = jenis.toLowerCase();
      var pelanggan = String(btn.data('pelanggan') || '').trim();
      var pekerjaan = btn.data('pekerjaan') || '-';
      var target = btn.data('target') || '-';
      var status = btn.data('status') || 'Belum Diproses';
      var timeline = btn.data('timeline') || '-';
      var detailUrl = btn.data('url') || window.location.href;

      var targetPhone = (jenisLower === 'pengrajin' || jenisLower === 'owner')
        ? '628170769999'
        : '6282213873270';

      var jenisLabel = jenisLower === 'pengrajin'
        ? 'SPK Pengrajin'
        : (jenisLower === 'owner' ? 'SPK Owner' : 'SPK Produksi');

      var lines = [
        'Halo, berikut update progress *' + jenisLabel + ' #' + nomor + '*:',
        '• Jenis SPK: ' + jenisLabel
      ];
      if (jenisLower !== 'owner' || (pelanggan !== '' && pelanggan !== '-')) {
        lines.push('• Pelanggan: ' + (pelanggan || '-'));
      }
      lines.push('• Pekerjaan: ' + pekerjaan);
      lines.push('• Target Selesai: ' + target);
      lines.push('• Status Kerja: ' + status);
      if (timeline && timeline !== '-') {
        lines.push('• Timeline: ' + timeline);
      }
      lines.push('• Link SPK: ' + detailUrl);

      var waUrl = 'https://wa.me/' + targetPhone + '?text=' + encodeURIComponent(lines.join('\n'));
      window.open(waUrl, '_blank', 'noopener');
    });

    // Elevate active action dropdown row & sticky cell above sibling rows
    $(document).on('show.bs.dropdown', '.tokabe-action-dropdown', function () {
      $('#table-spk tbody tr, #table-spk tbody td.tokabe-col-aksi').removeClass('tokabe-dropdown-open');
      $(this).closest('tr').addClass('tokabe-dropdown-open');
      $(this).closest('td').addClass('tokabe-dropdown-open');
    });
    $(document).on('hidden.bs.dropdown', '.tokabe-action-dropdown', function () {
      $(this).closest('tr').removeClass('tokabe-dropdown-open');
      $(this).closest('td').removeClass('tokabe-dropdown-open');
    });

    // Filter Tab Jenis SPK (Semua / SPK Produksi / SPK Pengrajin / SPK Owner)
    $(document).on('click', '.spk-jenis-tab', function() {
      var jenis = $(this).data('jenis') || '';
      var count = $(this).data('count');
      var isOwnerTab = (jenis === 'Owner');
      $('.spk-jenis-tab').removeClass('active').attr('aria-selected', 'false');
      $(this).addClass('active').attr('aria-selected', 'true');
      // Khusus Filter SPK Owner: sembunyikan kolom Pelanggan (5) & Jenis Bahan (6) dan rapikan lebar tabel
      $('#table-spk').toggleClass('spk-owner-compact', isOwnerTab);
      spkTable.column(5).visible(!isOwnerTab, false);
      spkTable.column(6).visible(!isOwnerTab, false);
      spkTable.columns.adjust();
      spkTable.column(2).search(jenis).draw();
      if (typeof count !== 'undefined') {
        $('#spk-header-count-pill').text(count + ' Berkas');
      }
    });

    @if(session('auto_wa_url'))
      var waAutoUrl = @json(session('auto_wa_url'));
      var waAutoLabel = @json(session('auto_wa_label', 'SPK'));
      // Coba buka tab WhatsApp otomatis
      setTimeout(function() {
        window.open(waAutoUrl, '_blank', 'noopener');
      }, 250);
      // Tampilkan modal SweetAlert agar tetap bisa diklik 1x jika pop-up diblokir browser
      if (typeof Swal !== 'undefined') {
        var isLight = document.body.classList.contains('theme-light') || document.documentElement.classList.contains('theme-light');
        Swal.fire({
          icon: 'success',
          title: waAutoLabel + ' Selesai!',
          html: 'Status berhasil diubah ke <b>Selesai</b>.<br>Klik tombol di bawah untuk langsung mengabari Admin lewat WhatsApp.',
          showCancelButton: true,
          confirmButtonText: '<i class="ri-whatsapp-line me-1"></i> Kabari WA Admin',
          cancelButtonText: 'Tutup',
          confirmButtonColor: '#059669',
          cancelButtonColor: isLight ? '#64748B' : '#44403C',
          background: isLight ? '#FFFFFF' : '#181412',
          color: isLight ? '#1C1917' : '#F5F5F4'
        }).then(function(result) {
          if (result.isConfirmed) {
            window.open(waAutoUrl, '_blank', 'noopener');
          }
        });
      }
    @endif
  });
</script>
@endsection
