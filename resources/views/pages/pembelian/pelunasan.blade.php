@extends('layout.template')

@section('head')
<style>
  /* Warm Stone Dual-Theme — Konfirmasi Pelunasan Pembelian (identik dengan Pelunasan Invoice) */
  :root {
    --pel-bg: #0C0A09;
    --pel-surface: #161311;
    --pel-surface-soft: #1E1A17;
    --pel-border: #2C2622;
    --pel-text: #F5F5F4;
    --pel-muted: #A8A29E;
    --pel-accent: #EA580C;
    --pel-success: #10B981;
    --pel-success-soft: rgba(16, 185, 129, 0.14);
    --pel-success-border: rgba(16, 185, 129, 0.30);
  }
  body.theme-light,
  html.theme-light,
  html[data-layout-mode="light"] {
    --pel-bg: #F7F6F2;
    --pel-surface: #FFFFFF;
    --pel-surface-soft: #FAF9F6;
    --pel-border: #E7E5E0;
    --pel-text: #1C1917;
    --pel-muted: #78716C;
    --pel-accent: #EA580C;
    --pel-success: #059669;
    --pel-success-soft: #ECFDF5;
    --pel-success-border: #A7F3D0;
  }

  .pel-wrap {
    max-width: 740px;
    margin: 0 auto;
    padding: 8px 0 36px;
  }

  .pel-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
    flex-wrap: wrap;
  }
  .pel-back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: var(--pel-muted);
    text-decoration: none;
    transition: color 0.15s ease;
  }
  .pel-back-link:hover {
    color: var(--pel-accent);
  }
  .pel-breadcrumb {
    font-size: 12.5px;
    color: var(--pel-muted);
  }
  .pel-breadcrumb strong {
    color: var(--pel-text);
    font-weight: 600;
  }

  .pel-card {
    background: var(--pel-surface);
    border: 1px solid var(--pel-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
  }

  .pel-card-header {
    padding: 22px 26px;
    border-bottom: 1px solid var(--pel-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
  }
  .pel-header-left {
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .pel-icon-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--pel-success-soft);
    border: 1px solid var(--pel-success-border);
    color: var(--pel-success);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
  }
  .pel-title {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--pel-text);
    letter-spacing: -0.01em;
  }
  .pel-subtitle {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--pel-muted);
  }
  .pel-req-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    background: var(--pel-success-soft);
    color: var(--pel-success);
    border: 1px solid var(--pel-success-border);
  }

  .pel-card-body {
    padding: 24px 26px;
  }

  .pel-meta-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 22px;
  }
  .pel-meta-box {
    background: var(--pel-surface-soft);
    border: 1px solid var(--pel-border);
    border-radius: 12px;
    padding: 13px 16px;
  }
  .pel-meta-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--pel-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
  }
  .pel-meta-value {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--pel-text);
    word-break: break-word;
  }
  .pel-meta-value.is-accent {
    color: var(--pel-accent);
    font-family: 'JetBrains Mono', monospace;
  }
  .pel-meta-value.is-total {
    font-size: 17px;
    color: var(--pel-success);
    font-variant-numeric: tabular-nums;
  }
  .pel-meta-sub {
    font-size: 12px;
    color: var(--pel-muted);
    margin-top: 3px;
  }

  .pel-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
  }
  .pel-status-lunas { background: rgba(16, 185, 129, 0.14); color: #10B981; }
  .pel-status-belum { background: rgba(239, 68, 68, 0.14); color: #EF4444; }
  .pel-status-pending { background: rgba(56, 189, 248, 0.14); color: #38BDF8; }

  .pel-section-title {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--pel-muted);
    margin-bottom: 10px;
  }

  .pel-items-wrap {
    border: 1px solid var(--pel-border);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 22px;
  }
  .pel-items-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }
  .pel-items-table thead th {
    background: var(--pel-surface-soft);
    color: var(--pel-muted);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 10px 14px;
    text-align: left;
    border-bottom: 1px solid var(--pel-border);
  }
  .pel-items-table tbody td {
    padding: 12px 14px;
    color: var(--pel-text);
    border-bottom: 1px solid var(--pel-border);
    vertical-align: top;
  }
  .pel-items-table tbody tr:last-child td {
    border-bottom: none;
  }
  .pel-item-name {
    font-weight: 700;
    color: var(--pel-text);
  }
  .pel-item-desc {
    font-size: 12px;
    color: var(--pel-muted);
    margin-top: 2px;
    word-break: break-word;
  }
  .pel-item-mobile-meta {
    display: none;
  }

  .pel-summary-box {
    background: var(--pel-surface-soft);
    border: 1px solid var(--pel-border);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 22px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .pel-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    color: var(--pel-muted);
  }
  .pel-summary-row strong {
    color: var(--pel-text);
    font-variant-numeric: tabular-nums;
  }
  .pel-summary-divider {
    border-top: 1px dashed var(--pel-border);
    margin: 2px 0;
  }
  .pel-summary-row.is-grand {
    font-size: 15px;
    font-weight: 700;
    color: var(--pel-text);
  }
  .pel-summary-row.is-grand strong {
    font-size: 17px;
    color: var(--pel-success);
  }

  .pel-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .pel-btn {
    width: 100%;
    min-height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: transform 0.12s ease, opacity 0.15s ease;
  }
  .pel-btn:hover {
    opacity: 0.94;
    transform: translateY(-1px);
  }
  .pel-btn-lunas {
    background: #10B981;
    color: #FFFFFF;
    box-shadow: 0 6px 18px rgba(16, 185, 129, 0.25);
  }
  .pel-btn-disabled {
    background: var(--pel-surface-soft);
    color: var(--pel-muted);
    border: 1px solid var(--pel-border);
    cursor: not-allowed;
    opacity: 0.8;
  }
  .pel-btn-disabled:hover {
    transform: none;
    opacity: 0.8;
  }
  .pel-btn-secondary {
    background: var(--pel-surface-soft);
    color: var(--pel-text);
    border: 1px solid var(--pel-border);
    font-weight: 600;
    font-size: 13.5px;
  }
  .pel-btn-secondary:hover {
    color: var(--pel-accent);
    border-color: var(--pel-accent);
  }

  /* MOBILE RESPONSIVE (360px - 576px) */
  @media (max-width: 576px) {
    .pel-wrap { padding: 4px 0 24px; }
    .pel-topbar { gap: 6px; margin-bottom: 12px; }
    .pel-card { border-radius: 14px; }
    .pel-card-header { padding: 16px; gap: 10px; }
    .pel-card-body { padding: 16px; }
    .pel-meta-grid { grid-template-columns: 1fr; gap: 10px; }
    .pel-items-table thead { display: none; }
    .pel-items-table tbody,
    .pel-items-table tr,
    .pel-items-table td { display: block; width: 100%; }
    .pel-items-table tbody tr {
      padding: 12px 14px;
      border-bottom: 1px solid var(--pel-border);
    }
    .pel-items-table tbody tr:last-child { border-bottom: none; }
    .pel-items-table tbody td {
      padding: 0;
      border: none;
    }
    .pel-col-desktop { display: none !important; }
    .pel-item-mobile-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 8px;
      padding-top: 8px;
      border-top: 1px dashed var(--pel-border);
      font-size: 12.5px;
      color: var(--pel-muted);
    }
    .pel-item-mobile-meta strong {
      color: var(--pel-text);
      font-size: 13.5px;
      font-variant-numeric: tabular-nums;
    }
  }
</style>
@endsection

@section('content')
@php
  \Carbon\Carbon::setLocale('id');
  $tglFormatted = $pembelian->tanggal ? \Carbon\Carbon::parse($pembelian->tanggal)->translatedFormat('d F Y') : '-';
  $jtoFormatted = $pembelian->effective_tanggal_jto ? \Carbon\Carbon::parse($pembelian->effective_tanggal_jto)->translatedFormat('d F Y') : '-';
  $isLunas = strtolower(trim($pembelian->status ?? '')) === 'lunas';
  $isPending = strtolower(trim($pembelian->status ?? '')) === 'pending';
  $statusClass = $isLunas ? 'pel-status-lunas' : ($isPending ? 'pel-status-pending' : 'pel-status-belum');
  $totalTagihan = (float) ($pembelian->jumlah_harga ?? 0);
  $terbayarVal = (float) ($pembelian->terbayar ?? 0);
  $sisaVal = $isLunas ? 0 : (float) ($pembelian->sisa ?? max(0, $totalTagihan - $terbayarVal));
@endphp

<div class="page-content">
  <div class="container-fluid">
    <div class="pel-wrap">

      <!-- Topbar -->
      <div class="pel-topbar">
        <a href="{{ route('pembelian.list', ['uid' => $pembelian->id_vendor]) }}" class="pel-back-link">
          <i class="ri-arrow-left-line"></i>
          <span>Kembali ke Daftar Pembelian</span>
        </a>
        <div class="pel-breadcrumb">
          Pembelian &rsaquo; <strong>Konfirmasi Pelunasan</strong>
        </div>
      </div>

      <!-- Main Card -->
      <div class="pel-card">
        <div class="pel-card-header">
          <div class="pel-header-left">
            <div class="pel-icon-box">
              <i class="ri-checkbox-circle-line"></i>
            </div>
            <div>
              <h1 class="pel-title">Konfirmasi Pelunasan Pembelian</h1>
              <p class="pel-subtitle">Verifikasi rincian nota pembelian sebelum menandai transaksi sebagai Lunas</p>
            </div>
          </div>
          <span class="pel-req-pill">
            <i class="ri-money-dollar-circle-line"></i>
            {{ $isLunas ? 'Sudah Lunas' : 'Request: Pelunasan' }}
          </span>
        </div>

        <div class="pel-card-body">
          <!-- Meta Grid -->
          <div class="pel-meta-grid">
            <div class="pel-meta-box">
              <div class="pel-meta-label">No. Invoice Vendor</div>
              <div class="pel-meta-value is-accent">#{{ $pembelian->nomor_inv }}</div>
              <div class="pel-meta-sub">{{ $tglFormatted }}</div>
            </div>

            <div class="pel-meta-box">
              <div class="pel-meta-label">Status Pembayaran</div>
              <div>
                <span class="pel-status-badge {{ $statusClass }}">
                  &bull; {{ $pembelian->status }}
                </span>
              </div>
              <div class="pel-meta-sub">Jatuh Tempo: {{ $jtoFormatted }}</div>
            </div>

            <div class="pel-meta-box">
              <div class="pel-meta-label">Vendor / Supplier</div>
              <div class="pel-meta-value">{{ $pembelian->vendor->nama_vendor ?? '-' }}</div>
              <div class="pel-meta-sub">{{ $pembelian->jenis_invoice ?: 'Tanpa Pajak' }}</div>
            </div>

            <div class="pel-meta-box">
              <div class="pel-meta-label">Total Tagihan</div>
              <div class="pel-meta-value is-total">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
              <div class="pel-meta-sub">{{ count($pembelian->barang) }} item tercatat</div>
            </div>
          </div>

          <!-- Items List -->
          <div class="pel-section-title">Rincian Item Pembelian</div>
          <div class="pel-items-wrap">
            <table class="pel-items-table">
              <thead>
                <tr>
                  <th>Deskripsi Item</th>
                  <th style="width: 90px; text-align: center;">Qty</th>
                  <th style="width: 140px; text-align: right;">Jumlah</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($pembelian->barang as $item)
                  <tr>
                    <td>
                      <div class="pel-item-name">{{ $item->deskripsi }}</div>
                      <div class="pel-item-desc">
                        Harga Satuan: Rp {{ number_format((float) ($item->harga_barang ?? 0), 0, ',', '.') }}
                        @if(!empty($item->satuan))
                          / {{ $item->satuan }}
                        @endif
                      </div>
                      <div class="pel-item-mobile-meta">
                        <span>Qty: {{ $item->qty }} {{ $item->satuan ?? '' }}</span>
                        <strong>Rp {{ number_format((float) ($item->total ?? 0), 0, ',', '.') }}</strong>
                      </div>
                    </td>
                    <td class="pel-col-desktop" style="text-align: center; white-space: nowrap;">
                      {{ $item->qty }} {{ $item->satuan ?? '' }}
                    </td>
                    <td class="pel-col-desktop" style="text-align: right; font-weight: 700; white-space: nowrap;">
                      Rp {{ number_format((float) ($item->total ?? 0), 0, ',', '.') }}
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="3" style="text-align: center; color: var(--pel-muted); padding: 18px;">
                      Tidak ada rincian item.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Payment Summary -->
          <div class="pel-summary-box">
            <div class="pel-summary-row">
              <span>Total Tagihan</span>
              <strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>
            </div>
            <div class="pel-summary-row">
              <span>Sudah Terbayar</span>
              <strong>Rp {{ number_format($terbayarVal, 0, ',', '.') }}</strong>
            </div>
            <div class="pel-summary-divider"></div>
            <div class="pel-summary-row is-grand">
              <span>{{ $isLunas ? 'Status Pelunasan' : 'Sisa yang Dilunasi' }}</span>
              <strong>{{ $isLunas ? 'LUNAS' : 'Rp ' . number_format($sisaVal, 0, ',', '.') }}</strong>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="pel-actions">
            @if($isLunas)
              <button type="button" class="pel-btn pel-btn-disabled" disabled>
                <i class="ri-checkbox-circle-fill"></i>
                <span>Nota Pembelian Sudah Lunas</span>
              </button>
            @else
              <form action="{{ route('pembelian.lunas', ['uid' => $pembelian->id]) }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="pel-btn pel-btn-lunas">
                  <i class="ri-check-double-line"></i>
                  <span>Konfirmasi &amp; Tandai Lunas</span>
                </button>
              </form>
            @endif

            <a href="{{ route('pembelian.list', ['uid' => $pembelian->id_vendor]) }}" class="pel-btn pel-btn-secondary">
              Kembali ke Daftar Pembelian
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
