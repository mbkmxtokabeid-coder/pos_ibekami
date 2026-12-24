<style>
  :root {
    --dev-bg: #0C0A09;
    --dev-surface: #161311;
    --dev-surface-soft: #1E1A17;
    --dev-border: #2C2622;
    --dev-text: #F5F5F4;
    --dev-muted: #A8A29E;
    --dev-accent: #06B6D4;
    --dev-accent-soft: rgba(6, 182, 212, 0.14);
    --dev-warn: #F59E0B;
    --dev-danger: #EF4444;
    --dev-success: #10B981;
  }
  body.theme-light {
    --dev-bg: #F7F6F2;
    --dev-surface: #FFFFFF;
    --dev-surface-soft: #FAF9F6;
    --dev-border: #E7E5E0;
    --dev-text: #1C1917;
    --dev-muted: #78716C;
    --dev-accent: #0891B2;
    --dev-accent-soft: rgba(8, 145, 178, 0.10);
  }

  .dev-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .dev-title {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: var(--dev-text);
    letter-spacing: -0.02em;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .dev-subtitle {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--dev-muted);
  }
  .dev-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    border-radius: 999px;
    background: var(--dev-accent-soft);
    color: var(--dev-accent);
    border: 1px solid rgba(6, 182, 212, 0.30);
    font-size: 12px;
    font-weight: 700;
  }
  .dev-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--dev-border);
    padding-bottom: 12px;
  }
  .dev-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 15px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: var(--dev-muted);
    background: var(--dev-surface);
    border: 1px solid var(--dev-border);
    text-decoration: none !important;
    transition: all 0.15s ease;
  }
  .dev-tab:hover {
    color: var(--dev-text);
    border-color: var(--dev-accent);
  }
  .dev-tab.active {
    background: var(--dev-accent-soft);
    color: var(--dev-accent);
    border-color: rgba(6, 182, 212, 0.45);
  }
  .dev-card {
    background: var(--dev-surface);
    border: 1px solid var(--dev-border);
    border-radius: 14px;
    overflow: hidden;
  }
  .dev-card-header {
    padding: 15px 20px;
    border-bottom: 1px solid var(--dev-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .dev-card-title {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--dev-text);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .dev-card-body {
    padding: 18px 20px;
  }
  .dev-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
  }
  @media (max-width: 991px) {
    .dev-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 576px) {
    .dev-kpi-grid { grid-template-columns: 1fr; }
  }
  .dev-kpi-card {
    background: var(--dev-surface);
    border: 1px solid var(--dev-border);
    border-radius: 14px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .dev-kpi-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--dev-muted);
    margin-bottom: 4px;
  }
  .dev-kpi-val {
    font-size: 21px;
    font-weight: 800;
    color: var(--dev-text);
    line-height: 1.15;
  }
  .dev-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .dev-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
    border: 1px solid var(--dev-border);
    background: var(--dev-surface-soft);
    color: var(--dev-text);
    cursor: pointer;
    text-decoration: none !important;
    transition: all 0.15s ease;
  }
  .dev-btn:hover { border-color: var(--dev-accent); color: var(--dev-accent); }
  .dev-btn-primary {
    background: #0891B2;
    border-color: #0891B2;
    color: #fff !important;
  }
  .dev-btn-primary:hover { background: #0E7490; border-color: #0E7490; color: #fff !important; }
  .dev-btn-danger {
    background: rgba(239, 68, 68, 0.14);
    border-color: rgba(239, 68, 68, 0.35);
    color: #EF4444 !important;
  }
  .dev-btn-danger:hover { background: rgba(239, 68, 68, 0.24); }
  .dev-btn-warning {
    background: rgba(245, 158, 11, 0.14);
    border-color: rgba(245, 158, 11, 0.35);
    color: #F59E0B !important;
  }
  .dev-btn-warning:hover { background: rgba(245, 158, 11, 0.24); }
  .dev-input, .dev-select {
    background: var(--dev-surface-soft);
    border: 1px solid var(--dev-border);
    color: var(--dev-text);
    border-radius: 9px;
    padding: 8px 12px;
    font-size: 13px;
  }
  .dev-input:focus, .dev-select:focus {
    outline: none;
    border-color: var(--dev-accent);
  }
  table.dev-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
  }
  table.dev-table thead th {
    background: var(--dev-surface-soft);
    color: var(--dev-muted);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 11px 16px;
    border-bottom: 1px solid var(--dev-border);
    white-space: nowrap;
  }
  table.dev-table tbody td {
    padding: 11px 16px;
    border-bottom: 1px solid var(--dev-border);
    color: var(--dev-text);
    font-size: 13px;
    vertical-align: middle;
  }
  table.dev-table tbody tr:last-child td { border-bottom: none; }
  .dev-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
  }
  .dev-badge-ok { background: rgba(16, 185, 129, 0.14); color: #10B981; }
  .dev-badge-warn { background: rgba(245, 158, 11, 0.14); color: #F59E0B; }
  .dev-badge-err { background: rgba(239, 68, 68, 0.14); color: #EF4444; }
  .dev-badge-info { background: rgba(6, 182, 212, 0.14); color: #06B6D4; }
  .dev-badge-muted { background: rgba(168, 162, 158, 0.16); color: var(--dev-muted); }
  .dev-mono {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 12px;
  }
</style>

<div class="dev-header">
  <div>
    <h1 class="dev-title">
      <i class="ri-terminal-box-line" style="color: var(--dev-accent);"></i>
      <span>Developer Panel</span>
    </h1>
    <p class="dev-subtitle">Kontrol sistem, inspeksi log &amp; database, manajemen cache, dan debugging khusus role Developer</p>
  </div>
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <span class="dev-pill">
      <i class="ri-code-s-slash-line"></i> Akses Khusus Developer
    </span>
    <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
      <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
      <span id="theme-toggle-text">Mode Terang</span>
    </button>
  </div>
</div>

@if(app()->isDownForMaintenance())
  <div class="alert d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3" style="background: rgba(245, 158, 11, 0.14); border: 1px solid rgba(245, 158, 11, 0.4); color: #F59E0B; border-radius: 12px;">
    <div class="d-flex align-items-center gap-2">
      <i class="ri-tools-line fs-18"></i>
      <div>
        <strong>Maintenance Mode Aktif!</strong> Pengunjung non-bypass melihat halaman 503.
        @if(session('maintenance_bypass_url'))
          <div class="small dev-mono mt-1">URL Bypass: <a href="{{ session('maintenance_bypass_url') }}" class="text-warning">{{ session('maintenance_bypass_url') }}</a></div>
        @endif
      </div>
    </div>
    <form action="{{ route('developer.maintenance') }}" method="POST" class="m-0">
      @csrf
      <button type="submit" class="dev-btn dev-btn-primary btn-sm">
        <i class="ri-play-circle-line"></i> Online-kan Website
      </button>
    </form>
  </div>
@endif

<nav class="dev-tabs" aria-label="Navigasi Developer Panel">
  <a href="{{ route('developer.index') }}" class="dev-tab {{ ($activeTab ?? '') === 'overview' ? 'active' : '' }}">
    <i class="ri-cpu-line"></i> Overview &amp; Tools
  </a>
  <a href="{{ route('developer.logs') }}" class="dev-tab {{ ($activeTab ?? '') === 'logs' ? 'active' : '' }}">
    <i class="ri-file-text-line"></i> Log Viewer
  </a>
  <a href="{{ route('developer.database') }}" class="dev-tab {{ ($activeTab ?? '') === 'database' ? 'active' : '' }}">
    <i class="ri-database-2-line"></i> Database &amp; Migrasi
  </a>
  <a href="{{ route('developer.routes') }}" class="dev-tab {{ ($activeTab ?? '') === 'routes' ? 'active' : '' }}">
    <i class="ri-route-line"></i> Routes Inspector
  </a>
  <a href="{{ route('activity-logs.index') }}" class="dev-tab">
    <i class="ri-history-line"></i> Audit Activity Log
  </a>
</nav>
