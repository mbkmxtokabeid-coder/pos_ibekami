@extends('layout.template')

@section('content')
<div class="page-content">
  <div class="container-fluid">
    @include('pages.developer._nav')

    <div class="dev-card mb-3">
      <div class="dev-card-header">
        <h2 class="dev-card-title"><i class="ri-file-text-line" style="color: var(--dev-accent);"></i> Laravel Log Viewer</h2>
        @if($activeFileInfo)
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="dev-badge dev-badge-info dev-mono">{{ $activeFileInfo['size'] }} &bull; {{ $activeFileInfo['modified'] }}</span>
            <a href="{{ route('developer.logs.download', $activeFileInfo['name']) }}" download class="dev-btn py-1 px-2">
              <i class="ri-download-2-line"></i> Download
            </a>
            <form action="{{ route('developer.logs.clear', $activeFileInfo['name']) }}" method="POST" onsubmit="return confirm('Kosongkan isi file {{ $activeFileInfo['name'] }}?');" class="m-0">
              @csrf
              <input type="hidden" name="mode" value="truncate">
              <button type="submit" class="dev-btn dev-btn-warning py-1 px-2"><i class="ri-eraser-line"></i> Kosongkan</button>
            </form>
            <form action="{{ route('developer.logs.clear', $activeFileInfo['name']) }}" method="POST" onsubmit="return confirm('Hapus permanen file {{ $activeFileInfo['name'] }}?');" class="m-0">
              @csrf
              <input type="hidden" name="mode" value="delete">
              <button type="submit" class="dev-btn dev-btn-danger py-1 px-2"><i class="ri-delete-bin-line"></i> Hapus</button>
            </form>
          </div>
        @endif
      </div>

      <div class="dev-card-body border-bottom" style="border-color: var(--dev-border) !important;">
        <form method="GET" action="{{ route('developer.logs') }}" class="row g-2 align-items-end">
          <div class="col-md-3">
            <label class="small mb-1 d-block" style="color: var(--dev-muted);">File Log</label>
            <select name="file" class="dev-select w-100">
              @forelse($logFiles as $lf)
                <option value="{{ $lf['name'] }}" {{ $selectedFile === $lf['name'] ? 'selected' : '' }}>
                  {{ $lf['name'] }} ({{ $lf['size'] }})
                </option>
              @empty
                <option value="">Tidak ada file log</option>
              @endforelse
            </select>
          </div>
          <div class="col-md-2">
            <label class="small mb-1 d-block" style="color: var(--dev-muted);">Level</label>
            <select name="level" class="dev-select w-100">
              @foreach(['ALL', 'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY', 'WARNING', 'INFO', 'DEBUG'] as $lvl)
                <option value="{{ $lvl }}" {{ $level === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <label class="small mb-1 d-block" style="color: var(--dev-muted);">Jumlah Entry</label>
            <select name="lines" class="dev-select w-100">
              @foreach([100, 250, 500, 1000] as $lim)
                <option value="{{ $lim }}" {{ (int) $maxLines === $lim ? 'selected' : '' }}>{{ $lim }} terakhir</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="small mb-1 d-block" style="color: var(--dev-muted);">Cari Kata Kunci</label>
            <input type="text" name="q" value="{{ $search }}" class="dev-input w-100" placeholder="SQLSTATE, Exception, route...">
          </div>
          <div class="col-md-2">
            <button type="submit" class="dev-btn dev-btn-primary w-100"><i class="ri-filter-3-line"></i> Terapkan</button>
          </div>
        </form>
      </div>

      <div class="table-responsive">
        <table class="dev-table">
          <thead>
            <tr>
              <th style="width: 165px;">Waktu</th>
              <th style="width: 105px;">Level</th>
              <th>Pesan</th>
              <th style="width: 90px;" class="text-end">Detail</th>
            </tr>
          </thead>
          <tbody>
            @forelse($entries as $idx => $entry)
              @php
                $badgeClass = match($entry['level']) {
                  'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY' => 'dev-badge-err',
                  'WARNING', 'NOTICE' => 'dev-badge-warn',
                  'INFO' => 'dev-badge-info',
                  default => 'dev-badge-muted',
                };
              @endphp
              <tr>
                <td class="dev-mono" style="white-space: nowrap; color: var(--dev-muted);">{{ $entry['timestamp'] }}</td>
                <td><span class="dev-badge {{ $badgeClass }}">{{ $entry['level'] }}</span></td>
                <td class="dev-mono" style="word-break: break-word;">{{ $entry['message'] }}</td>
                <td class="text-end">
                  <button type="button" class="dev-btn py-1 px-2" data-bs-toggle="collapse" data-bs-target="#log-detail-{{ $idx }}" aria-expanded="false">
                    Trace
                  </button>
                </td>
              </tr>
              <tr class="collapse" id="log-detail-{{ $idx }}">
                <td colspan="4" style="background: var(--dev-bg); padding: 14px 18px;">
                  <pre class="dev-mono m-0" style="color: var(--dev-text); white-space: pre-wrap; word-break: break-word; max-height: 360px; overflow-y: auto;">{{ $entry['full'] }}</pre>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-5" style="color: var(--dev-muted);">
                  Tidak ada entry log yang cocok dengan filter saat ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
