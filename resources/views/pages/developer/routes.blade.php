@extends('layout.template')

@section('content')
<div class="page-content">
  <div class="container-fluid">
    @include('pages.developer._nav')

    <div class="dev-card">
      <div class="dev-card-header">
        <h2 class="dev-card-title"><i class="ri-route-line" style="color: var(--dev-accent);"></i> Routes Inspector ({{ $routes->count() }})</h2>
        <form method="GET" action="{{ route('developer.routes') }}" class="d-flex gap-2 flex-wrap">
          <select name="method" class="dev-select">
            @foreach(['ALL', 'GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $m)
              <option value="{{ $m }}" {{ $methodFilter === $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
          </select>
          <input type="text" name="q" value="{{ $search }}" class="dev-input" placeholder="Cari URI, nama, middleware..." style="min-width: 240px;">
          <button type="submit" class="dev-btn dev-btn-primary"><i class="ri-search-line"></i> Filter</button>
        </form>
      </div>
      <div class="table-responsive" style="max-height: 620px; overflow-y: auto;">
        <table class="dev-table">
          <thead>
            <tr>
              <th style="width: 115px;">Method</th>
              <th>URI</th>
              <th>Nama</th>
              <th>Action</th>
              <th>Middleware</th>
            </tr>
          </thead>
          <tbody>
            @forelse($routes as $r)
              <tr>
                <td>
                  <div class="d-flex flex-wrap gap-1">
                    @foreach($r['methods'] as $method)
                      @php
                        $mc = match($method) {
                          'GET' => 'dev-badge-ok',
                          'POST' => 'dev-badge-info',
                          'PUT', 'PATCH' => 'dev-badge-warn',
                          'DELETE' => 'dev-badge-err',
                          default => 'dev-badge-muted',
                        };
                      @endphp
                      <span class="dev-badge {{ $mc }} dev-mono" style="font-size: 10px;">{{ $method }}</span>
                    @endforeach
                  </div>
                </td>
                <td class="dev-mono fw-semibold" style="word-break: break-all;">{{ $r['uri'] }}</td>
                <td class="dev-mono" style="color: var(--dev-muted);">{{ $r['name'] }}</td>
                <td class="dev-mono" style="font-size: 11.5px; color: var(--dev-muted); word-break: break-all;">{{ str_replace('App\\Http\\Controllers\\', '', $r['action']) }}</td>
                <td class="dev-mono" style="font-size: 11px; color: var(--dev-muted);">{{ $r['middleware'] ?: '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-4" style="color: var(--dev-muted);">Tidak ada route yang cocok.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
