@extends('layout.template')

@section('content')
<div class="page-content">
  <div class="container-fluid">
    @include('pages.developer._nav')

    <!-- KPI Ringkas -->
    <div class="dev-kpi-grid">
      <div class="dev-kpi-card">
        <div>
          <div class="dev-kpi-label">Laravel / PHP</div>
          <div class="dev-kpi-val">v{{ $systemInfo['laravel_version'] }}</div>
          <div class="small mt-1" style="color: var(--dev-muted);">PHP {{ $systemInfo['php_version'] }}</div>
        </div>
        <div class="dev-kpi-icon" style="background: rgba(6, 182, 212, 0.14); color: #06B6D4;">
          <i class="ri-code-box-line"></i>
        </div>
      </div>

      <div class="dev-kpi-card">
        <div>
          <div class="dev-kpi-label">Database</div>
          <div class="dev-kpi-val">{{ $systemInfo['db_status'] === 'Terhubung' ? 'Online' : 'Issue' }}</div>
          <div class="small mt-1" style="color: var(--dev-muted);">{{ strtoupper($systemInfo['db_driver']) }} &bull; {{ $systemInfo['db_name'] }}</div>
        </div>
        <div class="dev-kpi-icon" style="background: rgba(16, 185, 129, 0.14); color: #10B981;">
          <i class="ri-database-2-line"></i>
        </div>
      </div>

      <div class="dev-kpi-card">
        <div>
          <div class="dev-kpi-label">Total Routes</div>
          <div class="dev-kpi-val">{{ number_format($stats['routes_count']) }}</div>
          <div class="small mt-1" style="color: var(--dev-muted);">{{ number_format($stats['users_count']) }} pengguna terdaftar</div>
        </div>
        <div class="dev-kpi-icon" style="background: rgba(124, 58, 237, 0.14); color: #A78BFA;">
          <i class="ri-route-line"></i>
        </div>
      </div>

      <div class="dev-kpi-card">
        <div>
          <div class="dev-kpi-label">Ukuran Log</div>
          <div class="dev-kpi-val">{{ $stats['log_total_size'] }}</div>
          <div class="small mt-1" style="color: var(--dev-muted);">{{ $stats['log_files_count'] }} file log</div>
        </div>
        <div class="dev-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: #F59E0B;">
          <i class="ri-file-warning-line"></i>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <!-- Kiri: Cache & Optimization + Maintenance + Impersonate -->
      <div class="col-lg-5 d-flex flex-column gap-3">
        <!-- Cache & Optimization -->
        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-refresh-line" style="color: var(--dev-accent);"></i> Cache &amp; Optimasi</h2>
            <a href="{{ route('developer.clear-cache') }}" class="small" style="color: var(--dev-muted);">Quick URL</a>
          </div>
          <div class="dev-card-body">
            <p class="small mb-3" style="color: var(--dev-muted);">
              Bersihkan atau bangun ulang cache Laravel secara aman (tercatat di Audit Log).
            </p>
            <div class="d-grid gap-2">
              <form action="{{ route('developer.cache') }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="optimize_clear">
                <button type="submit" class="dev-btn dev-btn-primary w-100">
                  <i class="ri-delete-bin-6-line"></i> Optimize Clear (Reset Semua Cache)
                </button>
              </form>
              <div class="row g-2">
                <div class="col-6">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="view_clear">
                    <button type="submit" class="dev-btn w-100"><i class="ri-eye-off-line"></i> Clear View</button>
                  </form>
                </div>
                <div class="col-6">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="cache_clear">
                    <button type="submit" class="dev-btn w-100"><i class="ri-stack-line"></i> Clear App</button>
                  </form>
                </div>
                <div class="col-6">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="config_clear">
                    <button type="submit" class="dev-btn w-100"><i class="ri-settings-3-line"></i> Clear Config</button>
                  </form>
                </div>
                <div class="col-6">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="route_clear">
                    <button type="submit" class="dev-btn w-100"><i class="ri-route-line"></i> Clear Route</button>
                  </form>
                </div>
              </div>
              <hr style="border-color: var(--dev-border); margin: 8px 0;">
              <div class="row g-2">
                <div class="col-4">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="config_cache">
                    <button type="submit" class="dev-btn w-100" style="font-size:11.5px;">Config Cache</button>
                  </form>
                </div>
                <div class="col-4">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="route_cache">
                    <button type="submit" class="dev-btn w-100" style="font-size:11.5px;">Route Cache</button>
                  </form>
                </div>
                <div class="col-4">
                  <form action="{{ route('developer.cache') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="view_cache">
                    <button type="submit" class="dev-btn w-100" style="font-size:11.5px;">View Cache</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Maintenance Mode -->
        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-tools-line" style="color: var(--dev-warn);"></i> Maintenance Mode</h2>
            @if($systemInfo['is_down'])
              <span class="dev-badge dev-badge-warn">Aktif (503)</span>
            @else
              <span class="dev-badge dev-badge-ok">Website Online</span>
            @endif
          </div>
          <div class="dev-card-body">
            <p class="small mb-3" style="color: var(--dev-muted);">
              Saat diaktifkan, sistem otomatis membuat URL bypass rahasia dan mengarahkan browser Anda ke sana agar tidak terkunci keluar.
            </p>
            <form action="{{ route('developer.maintenance') }}" method="POST" onsubmit="return confirm('{{ $systemInfo['is_down'] ? 'Aktifkan kembali website untuk semua pengguna?' : 'Aktifkan Maintenance Mode? Pengunjung biasa akan melihat halaman 503.' }}');">
              @csrf
              @if($systemInfo['is_down'])
                <button type="submit" class="dev-btn dev-btn-primary w-100">
                  <i class="ri-play-circle-line"></i> Nonaktifkan Maintenance (Online-kan)
                </button>
              @else
                <button type="submit" class="dev-btn dev-btn-warning w-100">
                  <i class="ri-pause-circle-line"></i> Aktifkan Maintenance Mode
                </button>
              @endif
            </form>
          </div>
        </div>

        <!-- Login Sebagai (Impersonate) -->
        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-user-shared-line" style="color: #A78BFA;"></i> Login Sebagai User (Impersonate)</h2>
          </div>
          <div class="dev-card-body">
            <p class="small mb-3" style="color: var(--dev-muted);">
              Uji tampilan &amp; hak akses sebagai role lain tanpa perlu tahu password. Anda dapat kembali ke akun Developer kapan saja lewat banner di bagian atas.
            </p>
            <div class="d-flex flex-column gap-2" style="max-height: 260px; overflow-y: auto;">
              @forelse($impersonateUsers as $u)
                <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded" style="background: var(--dev-surface-soft); border: 1px solid var(--dev-border);">
                  <div class="overflow-hidden">
                    <div class="fw-semibold text-truncate" style="color: var(--dev-text); font-size: 13px;">{{ $u->nama }}</div>
                    <div class="small text-truncate" style="color: var(--dev-muted);">{{ $u->role }} &bull; {{ $u->status }}</div>
                  </div>
                  <form action="{{ route('developer.impersonate', $u->id) }}" method="POST" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="dev-btn py-1 px-2" style="font-size: 11.5px;">
                      <i class="ri-login-box-line"></i> Masuk
                    </button>
                  </form>
                </div>
              @empty
                <div class="small" style="color: var(--dev-muted);">Tidak ada akun lain untuk di-impersonate.</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <!-- Kanan: Environment & PHP Health -->
      <div class="col-lg-7 d-flex flex-column gap-3">
        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-server-line" style="color: var(--dev-accent);"></i> Informasi Lingkungan (Aman)</h2>
            <span class="dev-badge {{ $systemInfo['app_debug'] ? 'dev-badge-warn' : 'dev-badge-ok' }}">
              APP_DEBUG: {{ $systemInfo['app_debug'] ? 'TRUE' : 'FALSE' }}
            </span>
          </div>
          <div class="table-responsive">
            <table class="dev-table">
              <tbody>
                <tr><td style="width: 38%; color: var(--dev-muted);">Environment</td><td class="fw-semibold dev-mono">{{ $systemInfo['app_env'] }}</td></tr>
                <tr><td style="color: var(--dev-muted);">App URL</td><td class="dev-mono">{{ $systemInfo['app_url'] }}</td></tr>
                <tr><td style="color: var(--dev-muted);">Waktu Server / Timezone</td><td class="dev-mono">{{ $systemInfo['server_time'] }} ({{ $systemInfo['app_timezone'] }})</td></tr>
                <tr><td style="color: var(--dev-muted);">PHP SAPI / Memory / Upload</td><td class="dev-mono">{{ $systemInfo['php_sapi'] }} &bull; {{ $systemInfo['memory_limit'] }} &bull; Upload {{ $systemInfo['upload_max_filesize'] }} (POST {{ $systemInfo['post_max_size'] }})</td></tr>
                <tr><td style="color: var(--dev-muted);">Database</td><td class="dev-mono">{{ $systemInfo['db_status'] }} &bull; {{ $systemInfo['db_driver'] }} ({{ $systemInfo['db_version'] }})</td></tr>
                <tr><td style="color: var(--dev-muted);">Driver (Cache / Session / Queue / Mail)</td><td class="dev-mono">{{ $systemInfo['cache_driver'] }} / {{ $systemInfo['session_driver'] }} / {{ $systemInfo['queue_driver'] }} / {{ $systemInfo['mail_mailer'] }}</td></tr>
                <tr>
                  <td style="color: var(--dev-muted);">Kapasitas Disk</td>
                  <td class="dev-mono">
                    Tersedia {{ $systemInfo['disk_free'] }} dari {{ $systemInfo['disk_total'] }}
                    @if($systemInfo['disk_used_pct'] !== null)
                      <span class="dev-badge {{ $systemInfo['disk_used_pct'] > 85 ? 'dev-badge-err' : 'dev-badge-ok' }} ms-1">{{ $systemInfo['disk_used_pct'] }}% terpakai</span>
                    @endif
                  </td>
                </tr>
                <tr>
                  <td style="color: var(--dev-muted);">Izin Folder &amp; Storage</td>
                  <td class="d-flex gap-2 flex-wrap">
                    <span class="dev-badge {{ $systemInfo['storage_writable'] ? 'dev-badge-ok' : 'dev-badge-err' }}">storage/: {{ $systemInfo['storage_writable'] ? 'Writable' : 'Read-only' }}</span>
                    <span class="dev-badge {{ $systemInfo['cache_writable'] ? 'dev-badge-ok' : 'dev-badge-err' }}">bootstrap/cache: {{ $systemInfo['cache_writable'] ? 'Writable' : 'Read-only' }}</span>
                    <span class="dev-badge {{ $systemInfo['storage_linked'] ? 'dev-badge-ok' : 'dev-badge-warn' }}">storage:link {{ $systemInfo['storage_linked'] ? 'OK' : 'Belum' }}</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-puzzle-line" style="color: var(--dev-accent);"></i> Ekstensi PHP Penting</h2>
          </div>
          <div class="dev-card-body">
            <div class="d-flex flex-wrap gap-2">
              @foreach($extensionStatus as $ext => $loaded)
                <span class="dev-badge {{ $loaded ? 'dev-badge-ok' : 'dev-badge-err' }} dev-mono">
                  <i class="{{ $loaded ? 'ri-check-line' : 'ri-close-line' }}"></i> {{ $ext }}
                </span>
              @endforeach
            </div>
          </div>
        </div>

        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-links-line" style="color: var(--dev-accent);"></i> Pintasan Debug</h2>
          </div>
          <div class="dev-card-body d-flex flex-wrap gap-2">
            <a href="{{ route('developer.logs') }}" class="dev-btn"><i class="ri-file-text-line"></i> Buka Log Viewer</a>
            <a href="{{ route('developer.database') }}" class="dev-btn"><i class="ri-database-2-line"></i> Inspeksi Tabel &amp; Migrasi</a>
            <a href="{{ route('developer.routes') }}" class="dev-btn"><i class="ri-route-line"></i> Daftar Route</a>
            <a href="{{ route('developer.test') }}" target="_blank" class="dev-btn"><i class="ri-flask-line"></i> Test PDF View</a>
            <a href="{{ route('activity-logs.index') }}" class="dev-btn"><i class="ri-history-line"></i> Audit Activity Log</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
