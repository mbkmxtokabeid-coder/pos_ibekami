@extends('layout.template')

@section('head')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  /* ==========================================================================
     TOKABE LIHAT DETAIL SPK — DUAL THEME WARM STONE SYSTEM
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
    --ibk-th-bg: #181412;
    --ibk-th-text: #A1A1AA;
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
    --ibk-th-bg: #F3EFE6;
    --ibk-th-text: #64748B;
  }

  .num, .price, .numeric, input.numeric {
    font-variant-numeric: tabular-nums !important;
    font-feature-settings: "tnum" 1, "cv11" 1 !important;
  }

  .detail-page-wrapper {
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
  .ibk-page-title p {
    font-size: 13px;
    color: var(--ibk-text-muted);
    margin: 4px 0 0 0;
  }

  .header-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }

  .btn-ref-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid var(--ibk-border);
    background: var(--ibk-surface);
    color: var(--ibk-text);
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .btn-ref-back:hover {
    background: var(--ibk-surface-hover);
    color: var(--ibk-brand);
    border-color: var(--ibk-brand-border);
  }

  .btn-print-cta {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--ibk-brand-btn-bg);
    color: var(--ibk-brand-btn-text);
    border: none;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    transition: all 0.15s ease;
  }
  .btn-print-cta:hover {
    filter: brightness(1.08);
    transform: translateY(-1px);
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
  }

  .btn-edit-cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid var(--ibk-brand-border);
    background: var(--ibk-brand-soft);
    color: var(--ibk-brand-text);
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .btn-edit-cta:hover {
    background: var(--ibk-brand-border);
    color: var(--ibk-brand);
  }

  /* Detail Card Containers */
  .ibk-detail-card {
    background: var(--ibk-card-bg);
    border: 1px solid var(--ibk-border);
    border-radius: 12px;
    box-shadow: var(--ibk-card-shadow);
    overflow: hidden;
    margin-bottom: 24px;
  }

  .ibk-card-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--ibk-border);
    background: var(--ibk-surface);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .ibk-card-header-title {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--ibk-text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ibk-card-header-title i {
    color: var(--ibk-brand);
    font-size: 18px;
  }

  .ibk-card-body {
    padding: 20px;
  }

  /* Specifications Table */
  .spec-table {
    width: 100%;
    border-collapse: collapse;
  }
  .spec-table tr {
    border-bottom: 1px solid var(--ibk-border-subtle);
  }
  .spec-table tr:last-child {
    border-bottom: none;
  }
  .spec-table th,
  .spec-table td {
    padding: 12px 14px;
    font-size: 13.5px;
    vertical-align: top;
  }
  .spec-table th {
    width: 32%;
    color: var(--ibk-text-dim);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 11.5px;
    letter-spacing: 0.04em;
    background: var(--ibk-th-bg) !important;
    color: var(--ibk-th-text) !important;
  }
  .spec-table td {
    color: var(--ibk-text);
    font-weight: 500;
  }

  /* Status Badges */
  .badge-express-yes {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: var(--ibk-danger-soft);
    color: var(--ibk-danger);
    border: 1px solid var(--ibk-danger-border);
    border-radius: 6px;
    padding: 3px 8px;
    font-size: 11.5px;
    font-weight: 700;
  }
  .badge-express-no {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: rgba(255, 255, 255, 0.06);
    color: var(--ibk-text-muted);
    border: 1px solid var(--ibk-border);
    border-radius: 6px;
    padding: 3px 8px;
    font-size: 11.5px;
    font-weight: 500;
  }

  /* Design Preview Card */
  .design-preview-box {
    text-align: center;
    padding: 16px;
    border-radius: 8px;
    background: var(--ibk-surface);
    border: 1px solid var(--ibk-border);
  }
  .design-preview-box img {
    max-width: 100%;
    max-height: 380px;
    border-radius: 8px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    border: 1px solid var(--ibk-border);
    object-fit: contain;
  }

  .design-empty-state {
    padding: 40px 20px;
    text-align: center;
    color: var(--ibk-text-dim);
  }
  .design-empty-state i {
    font-size: 48px;
    display: block;
    margin-bottom: 12px;
    opacity: 0.4;
  }

  @media print {
    .ibk-page-header, .ref-theme-toggle, .btn-print-cta, .btn-ref-back, .btn-edit-cta {
      display: none !important;
    }
    body, .detail-page-wrapper {
      background: #FFFFFF !important;
      color: #000000 !important;
      padding: 0 !important;
      margin: 0 !important;
    }
    .ibk-detail-card {
      border: 1px solid #000000 !important;
      box-shadow: none !important;
    }
  }
</style>
@endsection

@section('content')
<div class="page-content">
  <div class="container-fluid">
    <div class="detail-page-wrapper">

      {{-- Page Header --}}
      @if(session('auto_wa_url'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center flex-wrap gap-2 mb-3" role="alert" style="background: var(--ibk-success-soft); border: 1px solid var(--ibk-success-border); color: var(--ibk-success); border-radius: 10px;">
          <i class="ri-whatsapp-line fs-20"></i>
          <div class="flex-grow-1 fs-13 fw-medium">
            SPK #{{ $spk->nomor_tampil }} telah selesai! Klik tombol di kanan jika WhatsApp Admin belum terbuka otomatis.
          </div>
          <a href="{{ session('auto_wa_url') }}" target="_blank" rel="noopener" class="btn btn-sm text-white fw-semibold px-3 py-1" style="background: #059669; border-radius: 6px;">
            <i class="ri-whatsapp-line me-1"></i>Kirim WA ke Admin
          </a>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <i class="ri-file-text-line"></i>
            Detail SPK #{{ $spk->nomor_tampil }}
          </h1>
          <p>Surat Perintah Kerja ({{ $spk->jenis_spk_label }}) dan teknis pengerjaan.</p>
        </div>
        <div class="header-actions">
          <a href="{{ url('/daftar-spk') }}" class="btn-ref-back">
            <i class="ri-arrow-left-line"></i>
            <span>Kembali ke Daftar</span>
          </a>
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Ganti Mode Tampilan" aria-label="Ganti Mode Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
          @if(!empty($canWork))
            @php
              $isAdminActor = Auth::check() && Auth::user()->isAdmin();
              $detailStatus = $statusKerjaNorm ?? ($spk->status_kerja === 'Selesai' ? 'Selesai' : (in_array($spk->status_kerja, ['Diproses', 'Proses Design', 'Proses Produksi'], true) ? 'Diproses' : 'Belum Diproses'));
              $detailWaUrl = !$isAdminActor ? \App\Http\Controllers\SpkController::buildAdminWaUrl($spk, Auth::user()) : null;
            @endphp
            @if($isAdminActor)
              <div class="dropdown d-inline-block">
                <button type="button" class="btn-edit-cta dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="ri-refresh-line"></i>
                  <span>{{ $detailStatus === 'Selesai' ? 'Selesai' : 'Belum Selesai' }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  @if($detailStatus === 'Selesai')
                    <li>
                      <a class="dropdown-item" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Belum Diproses') }}">
                        <i class="ri-time-line text-secondary me-1"></i> Ubah ke Belum Selesai
                      </a>
                    </li>
                  @else
                    <li>
                      <a class="dropdown-item text-success" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Selesai') }}">
                        <i class="ri-checkbox-circle-line text-success me-1"></i> Tandai Selesai
                      </a>
                    </li>
                  @endif
                </ul>
              </div>
            @else
              <div class="dropdown d-inline-block">
                <button type="button" class="btn-edit-cta dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="ri-refresh-line"></i>
                  <span>Ubah Status</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  @if($detailStatus === 'Belum Diproses')
                    <li>
                      <a class="dropdown-item" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Diproses') }}">
                        <i class="ri-play-circle-line text-warning me-1"></i> Ubah ke Diproses
                      </a>
                    </li>
                  @elseif($detailStatus === 'Diproses')
                    <li>
                      <a class="dropdown-item" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Belum Diproses') }}">
                        <i class="ri-time-line text-secondary me-1"></i> Ubah ke Belum Diproses
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item text-success" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Selesai') }}">
                        <i class="ri-checkbox-circle-line text-success me-1"></i> Tandai Selesai (Kirim WA)
                      </a>
                    </li>
                  @else
                    <li>
                      <a class="dropdown-item" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Diproses') }}">
                        <i class="ri-play-circle-line text-warning me-1"></i> Ubah ke Diproses
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ url('/ubah-proses-spk/' . $spk->id . '?status=Belum Diproses') }}">
                        <i class="ri-time-line text-secondary me-1"></i> Ubah ke Belum Diproses
                      </a>
                    </li>
                  @endif
                </ul>
              </div>
              @if($detailStatus === 'Selesai' && $detailWaUrl)
                <a href="{{ $detailWaUrl }}" target="_blank" rel="noopener" class="btn-print-cta" style="background: #059669;">
                  <i class="ri-whatsapp-line"></i>
                  <span>Kabari WA Admin</span>
                </a>
              @endif
            @endif
          @endif
          <a href="{{ \App\Http\Controllers\SpkController::buildShareSpkWaUrl($spk, $statusKerjaNorm ?? null) }}" target="_blank" rel="noopener" class="btn-print-cta" style="background: #059669;">
            <i class="ri-whatsapp-line"></i>
            <span>Share SPK</span>
          </a>
          @if(Auth::check() && Auth::user()->hasRole('Admin', 'AdminTKB', 'Pemilik', 'Developer'))
            <a href="{{ url('/edit-spk/' . $spk->id) }}" class="btn-edit-cta">
              <i class="ri-edit-line"></i>
              <span>Edit SPK</span>
            </a>
            <a href="{{ url('/cetak-spk/' . $spk->id) }}" target="_blank" class="btn-print-cta">
              <i class="ri-printer-line"></i>
              <span>Cetak Dokumen SPK</span>
            </a>
          @endif
        </div>
      </div>

      <div class="row g-4">
        {{-- Left / Top: Specifications Table --}}
        <div class="{{ $spk->is_owner ? 'col-12' : 'col-lg-7' }}">
          <div class="ibk-detail-card">
            <div class="ibk-card-header">
              <h2 class="ibk-card-header-title">
                <i class="ri-information-line"></i>
                Informasi & Spesifikasi Pengerjaan
              </h2>
              @if($spk->express === 'Y')
                <span class="badge-express-yes">
                  <i class="ri-flashlight-line"></i> EXPRES (PRIORITAS)
                </span>
              @else
                <span class="badge-express-no">
                  <i class="ri-time-line"></i> Normal
                </span>
              @endif
            </div>
            <div class="ibk-card-body p-0">
              <table class="spec-table">
                <tbody>
                  <tr>
                    <th>ID SPK</th>
                    <td class="fw-bold" style="color: var(--ibk-brand-text);">#{{ $spk->nomor_tampil }}</td>
                  </tr>
                  <tr>
                    <th>Jenis SPK</th>
                    <td>
                      <span class="badge" style="background: var(--ibk-brand-soft); color: var(--ibk-brand-text); border: 1px solid var(--ibk-brand-border); padding: 4px 8px; border-radius: 6px;">
                        {{ $spk->jenis_spk_label }}
                      </span>
                      @if($spk->jenis_spk === 'Pengrajin' && $spk->assignedUser)
                        <span class="ms-2 fw-semibold">{{ $spk->assignedUser->nama }}</span>
                      @endif
                    </td>
                  </tr>
                  <tr>
                    <th>Tanggal Terbit</th>
                    <td class="num">{{ $tanggal }}</td>
                  </tr>
                  @if(!$spk->is_owner || (!empty($spk->customer) && trim((string) $spk->customer) !== '-'))
                  <tr>
                    <th>Pelanggan</th>
                    <td class="fw-semibold">{{ $spk->customer }}</td>
                  </tr>
                  @endif
                  <tr>
                    <th>Jenis Pekerjaan</th>
                    <td>
                      <span class="badge" style="background: var(--ibk-brand-soft); color: var(--ibk-brand-text); border: 1px solid var(--ibk-brand-border); padding: 4px 8px; border-radius: 6px;">
                        {{ $spk->pekerjaan }}
                      </span>
                    </td>
                  </tr>
                  @if(!$spk->is_owner)
                  <tr>
                    <th>Jumlah Pesanan</th>
                    <td class="num fw-bold">
                      {{ $spk->jumlah }} {{ $spk->satuan }}
                    </td>
                  </tr>
                  <tr>
                    <th>Jenis Bahan</th>
                    <td>{{ $spk->jenis_bahan ?: '-' }}</td>
                  </tr>
                  <tr>
                    <th>Ketebalan Bahan</th>
                    <td>{{ $spk->ketebalan ?: '-' }}</td>
                  </tr>
                  <tr>
                    <th>Ukuran</th>
                    <td>{{ $spk->ukuran ?: '-' }}</td>
                  </tr>
                  <tr>
                    <th>Catatan Lainnya</th>
                    <td style="white-space: pre-line;">{{ $spk->lain ?: '-' }}</td>
                  </tr>
                  @endif
                  @if($spk->is_owner && !empty($spk->deskripsi))
                  <tr>
                    <th>Deskripsi</th>
                    <td>
                      <div class="spk-owner-richtext" style="background: #FFFFFF; color: #111827; padding: 14px 16px; border-radius: 8px; border: 1px solid var(--ibk-border); overflow-x: auto;">
                        <style>
                          .spk-owner-richtext table { width: 100%; border-collapse: collapse; margin: 8px 0; }
                          .spk-owner-richtext th, .spk-owner-richtext td { border: 1px solid #374151; padding: 6px 8px; vertical-align: top; }
                          .spk-owner-richtext th { background: #F9FAFB; font-weight: 700; text-align: center; }
                        </style>
                        {!! $spk->deskripsi !!}
                      </div>
                    </td>
                  </tr>
                  @endif
                  <tr>
                    <th>Target Penyelesaian</th>
                    <td class="num fw-semibold" style="color: var(--ibk-brand-text);">
                      <i class="ri-calendar-check-line me-1"></i>{{ $target }}
                    </td>
                  </tr>
                  <tr>
                    <th>Status Pengerjaan</th>
                    <td>
                      @php $sNorm = $statusKerjaNorm ?? ($spk->status_kerja === 'Selesai' ? 'Selesai' : (in_array($spk->status_kerja, ['Diproses', 'Proses Design', 'Proses Produksi'], true) ? 'Diproses' : 'Belum Diproses')); @endphp
                      @if($sNorm === 'Selesai')
                        <span class="badge" style="background: var(--ibk-success-soft); color: var(--ibk-success); border: 1px solid var(--ibk-success-border); padding: 4px 8px; border-radius: 6px;">
                          <i class="ri-checkbox-circle-line me-1"></i>Selesai
                        </span>
                      @elseif($sNorm === 'Diproses')
                        <span class="badge" style="background: rgba(234, 88, 12, 0.14); color: #FB923C; border: 1px solid rgba(234, 88, 12, 0.28); padding: 4px 8px; border-radius: 6px;">
                          <i class="ri-loader-4-line me-1"></i>Diproses
                        </span>
                      @else
                        <span class="badge" style="background: var(--ibk-brand-soft); color: var(--ibk-brand-text); border: 1px solid var(--ibk-brand-border); padding: 4px 8px; border-radius: 6px;">
                          <i class="ri-time-line me-1"></i>Belum Diproses
                        </span>
                      @endif
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        {{-- Right / Bottom: Design or Document File Preview --}}
        @php
          $hasUploadedFile = !empty($spk->gambar) && $spk->gambar !== 'noImage.jpg';
          $fileExt = $hasUploadedFile ? strtolower(pathinfo($spk->gambar, PATHINFO_EXTENSION)) : '';
          $isImageFile = in_array($fileExt, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'], true);
        @endphp
        <div class="{{ $spk->is_owner ? 'col-12' : 'col-lg-5' }}">
          <div class="ibk-detail-card">
            <div class="ibk-card-header">
              <h2 class="ibk-card-header-title">
                <i class="{{ $spk->is_owner ? 'ri-folder-open-line' : 'ri-image-line' }}"></i>
                {{ $spk->is_owner ? 'Dokumen / Gambar' : 'Lampiran Desain Pengerjaan' }}
              </h2>
              @if($hasUploadedFile)
                <a href="{{ asset('images/spk/' . $spk->gambar) }}" target="_blank" class="btn-ref-back" style="padding: 4px 10px; font-size: 11.5px;">
                  <i class="ri-external-link-line"></i> Buka Asli
                </a>
              @endif
            </div>
            <div class="ibk-card-body">
              @if($hasUploadedFile)
                <div class="design-preview-box">
                  @if($isImageFile)
                    <a href="{{ asset('images/spk/' . $spk->gambar) }}" target="_blank">
                      <img src="{{ asset('images/spk/' . $spk->gambar) }}" alt="{{ $spk->is_owner ? 'Dokumen / Gambar' : 'Desain' }} SPK #{{ $spk->id }}">
                    </a>
                  @else
                    <div class="py-3">
                      <i class="ri-file-text-line" style="font-size: 44px; color: var(--ibk-brand-text);"></i>
                      <div class="fw-semibold mt-2" style="color: var(--ibk-text); word-break: break-all;">{{ $spk->gambar }}</div>
                      <div class="small text-muted mt-1">Lampiran dokumen ({{ strtoupper($fileExt ?: 'FILE') }})</div>
                    </div>
                  @endif
                  <div class="mt-3">
                    <a href="{{ asset('images/spk/' . $spk->gambar) }}" download class="btn-print-cta" style="font-size: 12px; padding: 6px 14px;">
                      <i class="ri-download-2-line"></i> {{ $spk->is_owner ? 'Unduh Dokumen / Gambar' : 'Unduh File Desain' }}
                    </a>
                  </div>
                </div>
              @else
                <div class="design-empty-state">
                  <i class="{{ $spk->is_owner ? 'ri-folder-open-line' : 'ri-image-line' }}"></i>
                  <div class="fw-semibold">{{ $spk->is_owner ? 'Tidak Ada Dokumen / Gambar' : 'Tidak Ada File Desain' }}</div>
                  <div class="small mt-1">{{ $spk->is_owner ? 'SPK ini tidak menyertakan lampiran dokumen atau gambar tambahan.' : 'Order ini tidak menyertakan file visual desain tambahan saat dibuat.' }}</div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@section('plugins')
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

  document.addEventListener('DOMContentLoaded', function () {
    initPageTheme();
    @if(session('auto_wa_url'))
      var waAutoUrl = @json(session('auto_wa_url'));
      setTimeout(function () {
        window.open(waAutoUrl, '_blank', 'noopener');
      }, 250);
      if (typeof Swal !== 'undefined') {
        var isLight = document.body.classList.contains('theme-light') || document.documentElement.classList.contains('theme-light');
        Swal.fire({
          icon: 'success',
          title: 'SPK #{{ $spk->id }} Selesai!',
          html: 'Status berhasil diubah ke <b>Selesai</b>.<br>Klik tombol di bawah untuk langsung mengabari Admin lewat WhatsApp.',
          showCancelButton: true,
          confirmButtonText: '<i class="ri-whatsapp-line me-1"></i> Kabari WA Admin',
          cancelButtonText: 'Tutup',
          confirmButtonColor: '#059669',
          cancelButtonColor: isLight ? '#64748B' : '#44403C',
          background: isLight ? '#FFFFFF' : '#181412',
          color: isLight ? '#1C1917' : '#F5F5F4'
        }).then(function (result) {
          if (result.isConfirmed) {
            window.open(waAutoUrl, '_blank', 'noopener');
          }
        });
      }
    @endif
  });
</script>
@endsection
