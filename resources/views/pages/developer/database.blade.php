@extends('layout.template')

@section('content')
<div class="page-content">
  <div class="container-fluid">
    @include('pages.developer._nav')

    @if($dbError)
      <div class="alert alert-danger">{{ $dbError }}</div>
    @endif

    <div class="row g-3">
      <!-- Tabel Database -->
      <div class="col-lg-6">
        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-table-line" style="color: var(--dev-accent);"></i> Tabel Database ({{ count($tables) }})</h2>
            <span class="dev-badge dev-badge-info dev-mono">{{ strtoupper($driver) }} &bull; {{ $totalDbSize }}</span>
          </div>
          <div class="table-responsive" style="max-height: 580px; overflow-y: auto;">
            <table class="dev-table">
              <thead>
                <tr>
                  <th>Nama Tabel</th>
                  <th>Engine</th>
                  <th class="text-end">Estimasi Baris</th>
                  <th class="text-end">Ukuran</th>
                </tr>
              </thead>
              <tbody>
                @forelse($tables as $table)
                  <tr>
                    <td class="dev-mono fw-semibold">{{ $table['name'] }}</td>
                    <td style="color: var(--dev-muted);">{{ $table['engine'] }}</td>
                    <td class="text-end dev-mono">{{ number_format($table['rows']) }}</td>
                    <td class="text-end dev-mono">{{ $table['size'] }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center py-4" style="color: var(--dev-muted);">Tidak ada data tabel.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Status Migrasi -->
      <div class="col-lg-6">
        <div class="dev-card">
          <div class="dev-card-header">
            <h2 class="dev-card-title"><i class="ri-git-branch-line" style="color: var(--dev-accent);"></i> Status Migrasi ({{ count($migrations) }})</h2>
            @if($pendingCount > 0)
              <span class="dev-badge dev-badge-warn">{{ $pendingCount }} Pending</span>
            @else
              <span class="dev-badge dev-badge-ok">Semua Sinkron</span>
            @endif
          </div>
          <div class="table-responsive" style="max-height: 580px; overflow-y: auto;">
            <table class="dev-table">
              <thead>
                <tr>
                  <th>File Migrasi</th>
                  <th class="text-center" style="width: 90px;">Batch</th>
                  <th class="text-center" style="width: 100px;">Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($migrations as $m)
                  <tr>
                    <td class="dev-mono" style="word-break: break-all;">{{ $m['name'] }}</td>
                    <td class="text-center dev-mono" style="color: var(--dev-muted);">{{ $m['batch'] ?? '-' }}</td>
                    <td class="text-center">
                      @if($m['status'] === 'Ran')
                        <span class="dev-badge dev-badge-ok">Ran</span>
                      @else
                        <span class="dev-badge dev-badge-warn">Pending</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="text-center py-4" style="color: var(--dev-muted);">Tidak ada file migrasi.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
