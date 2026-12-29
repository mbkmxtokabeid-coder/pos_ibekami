@extends('layout.template')

@section('head')
<link rel="stylesheet" href="{{ asset('libs/dropzone/dropzone.css') }}" type="text/css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  /* ==========================================================================
     TOKABE EDIT SPK — DUAL THEME WARM STONE SYSTEM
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
  }

  .num, .price, .numeric, input.numeric {
    font-variant-numeric: tabular-nums !important;
    font-feature-settings: "tnum" 1, "cv11" 1 !important;
  }

  .form-page-wrapper {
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

  /* Form Card Container */
  .ibk-form-card {
    background: var(--ibk-card-bg);
    border: 1px solid var(--ibk-border);
    border-radius: 12px;
    box-shadow: var(--ibk-card-shadow);
    overflow: visible;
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
    padding: 24px 20px;
  }

  /* Form Controls */
  .form-label-custom {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--ibk-text-dim);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
  }
  .form-label-custom .required-star {
    color: var(--ibk-danger);
  }

  .input-custom {
    width: 100%;
    background: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-input-border) !important;
    border-radius: 8px !important;
    color: var(--ibk-input-text) !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    padding: 9px 13px !important;
    outline: none !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .input-custom:focus {
    border-color: var(--ibk-brand) !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
  }
  .input-custom::placeholder {
    color: var(--ibk-input-placeholder) !important;
    font-weight: 400 !important;
  }
  .input-custom[readonly] {
    opacity: 0.75;
    cursor: not-allowed;
    background: rgba(255, 255, 255, 0.02) !important;
  }

  select.input-custom {
    cursor: pointer;
  }
  select.input-custom option {
    background: var(--ibk-surface);
    color: var(--ibk-text);
  }

  textarea.input-custom {
    min-height: 42px;
    resize: vertical;
  }

  .field-hint {
    font-size: 11.5px;
    color: var(--ibk-text-dim);
    margin-top: 4px;
  }

  /* Image Preview Box */
  .existing-image-box {
    padding: 10px;
    border-radius: 8px;
    background: var(--ibk-surface-hover);
    border: 1px solid var(--ibk-border);
    margin-bottom: 10px;
    display: inline-flex;
    align-items: center;
    gap: 12px;
  }
  .existing-image-box img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid var(--ibk-border);
  }

  /* Section Title Divider */
  .section-divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0 16px 0;
    padding-bottom: 8px;
    border-bottom: 1px dashed var(--ibk-border);
  }
  .section-divider span {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ibk-brand);
  }

  /* Action Footer */
  .form-actions-bar {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding-top: 20px;
    margin-top: 10px;
    border-top: 1px solid var(--ibk-border);
  }

  .btn-submit-spk {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--ibk-brand-btn-bg);
    color: var(--ibk-brand-btn-text);
    border: none;
    border-radius: 8px;
    padding: 10px 22px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    transition: all 0.15s ease;
  }
  .btn-submit-spk:hover {
    filter: brightness(1.08);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
  }

  .btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 500;
    color: var(--ibk-text-muted);
    background: transparent;
    border: 1px solid var(--ibk-border);
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .btn-cancel:hover {
    color: var(--ibk-text);
    border-color: var(--ibk-border);
    background: var(--ibk-surface-hover);
  }

  .error-help-block {
    color: var(--ibk-danger) !important;
    font-size: 11.5px !important;
    margin-top: 4px !important;
  }

  /* Input + Satuan Menyatu (Spesifikasi Produksi & Bahan) */
  .spec-vertical-stack {
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .input-unit-group {
    display: flex;
    align-items: stretch;
    width: 100%;
    border: 1px solid var(--ibk-input-border);
    border-radius: 8px;
    background: var(--ibk-input-bg);
    overflow: visible;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .input-unit-group:focus-within {
    border-color: var(--ibk-brand);
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
  }
  .input-unit-group .input-unit-field {
    flex: 1 1 auto;
    min-width: 0;
    border: none !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    padding: 9px 13px !important;
    color: var(--ibk-input-text) !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    outline: none !important;
  }
  .input-unit-group .input-unit-field::placeholder {
    color: var(--ibk-input-placeholder) !important;
    font-weight: 400 !important;
  }
  .input-unit-group .input-unit-select,
  .input-unit-group .input-unit-static {
    flex: 0 0 auto;
    min-width: 96px;
    border: none !important;
    border-left: 1px solid var(--ibk-input-border) !important;
    border-radius: 0 !important;
    background-color: var(--ibk-surface-hover) !important;
    color: var(--ibk-text) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    padding: 9px 12px !important;
    outline: none !important;
    box-shadow: none !important;
  }
  .input-unit-group .input-unit-select {
    cursor: pointer;
    padding-right: 28px !important;
  }
  .input-unit-group .input-unit-select option {
    background: var(--ibk-surface);
    color: var(--ibk-text);
  }
  .input-unit-group .input-unit-static {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 72px;
    color: var(--ibk-text-muted) !important;
    user-select: none;
  }

  /* Custom Responsive Dropdown (replaces giant native Android radio popup) */
  .spk-cs-wrap {
    position: relative;
    width: 100%;
  }
  .input-unit-group > .spk-cs-wrap {
    flex: 0 0 auto;
    width: auto;
    min-width: 96px;
  }
  .spk-cs-native {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
    margin: 0 !important;
    padding: 0 !important;
  }
  .spk-cs-trigger {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 8px;
    border: 1px solid var(--ibk-input-border);
    background: var(--ibk-input-bg);
    color: var(--ibk-input-text);
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    cursor: pointer;
    text-align: left;
    transition: border-color 150ms ease, box-shadow 150ms ease;
  }
  .input-unit-group > .spk-cs-wrap .spk-cs-trigger {
    border: none;
    border-left: 1px solid var(--ibk-input-border);
    border-radius: 0 7px 7px 0;
    background: var(--ibk-surface-hover);
    font-weight: 600;
    padding: 0 10px 0 12px;
  }
  .spk-cs-trigger:focus,
  .spk-cs-wrap.is-open .spk-cs-trigger {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.14);
    outline: none;
  }
  .input-unit-group > .spk-cs-wrap.is-open .spk-cs-trigger {
    box-shadow: inset 0 0 0 1px #EA580C;
  }
  .spk-cs-label {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    min-width: 0;
  }
  .spk-cs-arrow {
    font-size: 16px;
    color: var(--ibk-text-muted);
    flex-shrink: 0;
    transition: transform 150ms ease;
  }
  .spk-cs-wrap.is-open .spk-cs-arrow {
    transform: rotate(180deg);
    color: #EA580C;
  }
  .spk-cs-menu {
    position: absolute;
    left: 0;
    right: 0;
    top: calc(100% + 5px);
    min-width: 150px;
    max-height: 240px;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    background: var(--ibk-popover-bg, var(--ibk-surface));
    border: 1px solid var(--ibk-border);
    border-radius: 10px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
    padding: 5px;
    z-index: 1060;
    display: none;
  }
  .input-unit-group > .spk-cs-wrap .spk-cs-menu {
    left: auto;
    right: 0;
    min-width: 155px;
  }
  .spk-cs-wrap.is-open .spk-cs-menu {
    display: block;
  }
  .spk-cs-wrap.open-up .spk-cs-menu {
    top: auto;
    bottom: calc(100% + 5px);
  }
  .spk-cs-group-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--ibk-text-dim);
    padding: 6px 10px 3px 10px;
  }
  .spk-cs-option {
    width: 100%;
    border: none;
    background: transparent;
    color: var(--ibk-text);
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    padding: 8px 10px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    text-align: left;
    cursor: pointer;
    transition: background-color 120ms ease, color 120ms ease;
  }
  .spk-cs-option:hover {
    background: var(--ibk-surface-hover);
  }
  .spk-cs-option.is-selected {
    background: var(--ibk-brand-soft);
    color: var(--ibk-brand-text);
    font-weight: 600;
  }
  .spk-cs-option:disabled {
    opacity: 0.45;
    cursor: not-allowed;
  }

  /* Custom Responsive File Picker & Fallback Thumbnail */
  .spk-img-fallback {
    width: 56px;
    height: 56px;
    border-radius: 6px;
    border: 1px solid var(--ibk-border);
    background: var(--ibk-input-bg);
    color: var(--ibk-text-dim);
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
  }
  .spk-file-picker {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 10px 6px 6px;
    min-height: 44px;
    border-radius: 10px;
    border: 1px dashed var(--ibk-input-border);
    background: var(--ibk-input-bg);
    cursor: pointer;
    transition: border-color 150ms ease, background-color 150ms ease;
  }
  .spk-file-picker:hover {
    border-color: #EA580C;
    background: var(--ibk-surface-hover);
  }
  .spk-file-picker input[type="file"] {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
  }
  .spk-file-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 7px;
    background: var(--ibk-brand-soft);
    border: 1px solid var(--ibk-brand-border);
    color: var(--ibk-brand-text);
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .spk-file-name {
    font-size: 12.5px;
    color: var(--ibk-text-muted);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    min-width: 0;
    flex: 1;
  }
  .spk-file-name.has-file {
    color: var(--ibk-text);
    font-weight: 500;
  }

  /* Responsive Flatpickr Calendar */
  .flatpickr-calendar {
    max-width: calc(100vw - 24px) !important;
    z-index: 1080 !important;
  }

  @media (max-width: 575.98px) {
    .existing-image-box {
      display: flex !important;
      width: 100% !important;
    }
    .form-actions-bar {
      flex-direction: column-reverse !important;
      align-items: stretch !important;
      gap: 10px !important;
    }
    .form-actions-bar .btn-submit-spk,
    .form-actions-bar .btn-cancel {
      width: 100% !important;
      justify-content: center !important;
      white-space: nowrap !important;
    }
    .flatpickr-calendar {
      width: 300px !important;
      font-size: 12.5px !important;
    }
    .flatpickr-days,
    .dayContainer {
      width: 100% !important;
      min-width: 0 !important;
      max-width: 100% !important;
    }
  }
</style>
@endsection

@section('content')
<div class="page-content">
  <div class="container-fluid">
    <div class="form-page-wrapper">

      {{-- Page Header --}}
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <i class="ri-edit-line"></i>
            Edit SPK #{{ $spk->id }}
          </h1>
          <p>Perbarui informasi surat perintah kerja dan spesifikasi produksi barang.</p>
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
        </div>
      </div>

      {{-- Form Card --}}
      <div class="ibk-form-card">
        <div class="ibk-card-header">
          <h2 class="ibk-card-header-title">
            <i class="ri-file-settings-line"></i>
            Formulir Pembaruan SPK
          </h2>
          <span class="badge" style="background: var(--ibk-brand-soft); color: var(--ibk-brand-text); border: 1px solid var(--ibk-brand-border); padding: 5px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 600;">
            <i class="ri-building-line me-1"></i>Ikhtiar Berkah
          </span>
        </div>

        <div class="ibk-card-body">
          <form action="{{ url('/update-spk/' . $spk->id) }}" class="needs-validation" novalidate method="POST" enctype="multipart/form-data" id="formEditSPK">
            @csrf
            @method('put')

            {{-- Hidden fields --}}
            <input type="hidden" name="jam_buat" value="{{ $waktu }}">

            <div class="row g-3">
              {{-- Jenis SPK & Pekerjaan --}}
              <div class="col-md-6">
                <label class="form-label-custom">
                  Jenis SPK <span class="required-star">*</span>
                </label>
                <select class="input-custom" name="jenis_spk" id="jenisSpkSelect" required>
                  <option value="Produksi" {{ old('jenis_spk', $spk->jenis_spk ?? 'Produksi') === 'Produksi' ? 'selected' : '' }}>SPK Produksi</option>
                  <option value="Pengrajin" {{ old('jenis_spk', $spk->jenis_spk ?? 'Produksi') === 'Pengrajin' ? 'selected' : '' }}>SPK Pengrajin</option>
                  @if((Auth::check() && Auth::user()->hasRole('Pemilik', 'Developer')) || ($spk->jenis_spk === 'Owner'))
                    <option value="Owner" {{ old('jenis_spk', $spk->jenis_spk ?? 'Produksi') === 'Owner' ? 'selected' : '' }}>SPK Owner</option>
                  @endif
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">
                  Jenis Pekerjaan <span class="required-star">*</span>
                </label>
                <select class="input-custom" name="pekerjaan" required>
                  <option disabled value="">Pilih Pekerjaan</option>
                  @php
                    $defaultPekerjaan = ['Plakat', 'Stempel', 'Tumbler', 'Cutting/Grafir', 'Print UV', 'Reklame', 'Cetakan Umum', 'Souvenir', 'Customized', 'Material', 'Administrasi'];
                  @endphp
                  @if(!in_array($spk->pekerjaan, $defaultPekerjaan) && !empty($spk->pekerjaan))
                    <option value="{{ $spk->pekerjaan }}" selected>{{ $spk->pekerjaan }}</option>
                  @endif
                  @foreach($defaultPekerjaan as $pek)
                    <option value="{{ $pek }}" {{ $spk->pekerjaan == $pek ? 'selected' : '' }}>{{ $pek }}</option>
                  @endforeach
                </select>
              </div>

              {{-- Section Divider 1 --}}
              <div class="col-12">
                <div class="section-divider">
                  <i class="ri-file-list-3-line" style="color: var(--ibk-brand);"></i>
                  <span>Data Dokumen & Pelanggan</span>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">
                  Tanggal SPK
                </label>
                <input type="text" class="input-custom num" name="tgl_buat" value="{{ $today }}" readonly>
                <div class="field-hint">Diambil dari tanggal pembuatan sistem</div>
              </div>

              @php
                $isOwnerJenis = old('jenis_spk', $spk->jenis_spk ?? 'Produksi') === 'Owner';
                $customerInputVal = old('customer', ($spk->customer === '-' && $isOwnerJenis) ? '' : $spk->customer);
              @endphp
              <div class="col-md-6 {{ $isOwnerJenis ? 'd-none' : '' }}" id="customerFieldWrapper">
                <label class="form-label-custom">
                  Pelanggan / Customer <span class="required-star">*</span>
                </label>
                <input type="text" class="input-custom" id="pelanggan" name="customer" list="customer" value="{{ $customerInputVal }}" placeholder="Nama Customer" {{ $isOwnerJenis ? 'disabled' : 'required' }}>
                <datalist id="customer">
                  @foreach ($customer as $cust)
                    <option value="{{ $cust }}"></option>
                  @endforeach
                </datalist>
              </div>

              {{-- Section Divider 2 --}}
              <div class="col-12 {{ $isOwnerJenis ? 'd-none' : '' }}" id="editSpecSectionDivider">
                <div class="section-divider">
                  <i class="ri-tools-line" style="color: var(--ibk-brand);"></i>
                  <span>Spesifikasi Produksi & Bahan</span>
                </div>
              </div>

              @php
                $satuanOptions = ['Set', 'Pcs', 'Und', 'Blok', 'Rim', 'Lbr', 'Kotak'];
                $currentSatuan = trim((string) ($spk->satuan ?? ''));
                if ($currentSatuan !== '' && !in_array($currentSatuan, $satuanOptions, true)) {
                  array_unshift($satuanOptions, $currentSatuan);
                }

                // Parse Ketebalan (hapus akhiran mm bila sudah ada agar tidak dobel)
                $rawKetebalan = trim((string) ($spk->ketebalan ?? ''));
                $ketebalanVal = preg_replace('/\s*mm$/i', '', $rawKetebalan);
                if ($ketebalanVal === '-') {
                  $ketebalanVal = '';
                }

                // Parse Ukuran & Satuan Ukuran
                $ukuranUnits = ['cm', 'mm', 'm', 'cm²', 'm²', 'A3', 'A3+', 'A4', 'A5', 'A6', 'F4'];
                $rawUkuran = trim((string) ($spk->ukuran ?? ''));
                $ukuranVal = $rawUkuran === '-' ? '' : $rawUkuran;
                $ukuranUnitSelected = 'cm';

                if ($ukuranVal !== '') {
                  foreach ($ukuranUnits as $u) {
                    if (strcasecmp($ukuranVal, $u) === 0) {
                      $ukuranUnitSelected = $u;
                      $ukuranVal = '';
                      break;
                    }
                    $pattern = '/\s+' . preg_quote($u, '/') . '$/iu';
                    $patternTight = '/' . preg_quote($u, '/') . '$/iu';
                    if (preg_match($pattern, $ukuranVal)) {
                      $ukuranUnitSelected = $u;
                      $ukuranVal = trim(preg_replace($pattern, '', $ukuranVal));
                      break;
                    } elseif (in_array($u, ['cm', 'mm', 'cm²', 'm²'], true) && preg_match($patternTight, $ukuranVal)) {
                      $ukuranUnitSelected = $u;
                      $ukuranVal = trim(preg_replace($patternTight, '', $ukuranVal));
                      break;
                    }
                  }
                }
              @endphp

              <div class="col-12 {{ $isOwnerJenis ? 'd-none' : '' }}" id="editSpecFieldsWrapper">
                <div class="spec-vertical-stack">
                  {{-- 1. Jumlah + Satuan menyatu --}}
                  <div>
                    <label class="form-label-custom" for="cleave-numeral">
                      Jumlah <span class="required-star">*</span>
                    </label>
                    <div class="input-unit-group">
                      <input type="text" class="input-unit-field num" id="cleave-numeral" name="jumlah" value="{{ $spk->jumlah }}" placeholder="Contoh: 100" required>
                      <select class="input-unit-select" id="satuanSelect" name="satuan" aria-label="Satuan Jumlah" required>
                        @foreach($satuanOptions as $option)
                          <option value="{{ $option }}" {{ $currentSatuan === $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  {{-- 2. Jenis Bahan --}}
                  <div>
                    <label class="form-label-custom" for="jenisBahanInput">
                      Jenis Bahan
                    </label>
                    <textarea class="input-custom" id="jenisBahanInput" rows="2" placeholder="Contoh: Akrilik Bening 3mm, Kayu Jati, Kuningan..." name="jenis_bahan">{{ $spk->jenis_bahan }}</textarea>
                  </div>

                  {{-- 3. Ketebalan + Satuan mm --}}
                  <div>
                    <label class="form-label-custom" for="ketebalanValueInput">
                      Ketebalan
                    </label>
                    <div class="input-unit-group">
                      <input type="text" class="input-unit-field num" id="ketebalanValueInput" value="{{ $ketebalanVal }}" placeholder="Contoh: 2 / 3 / 5">
                      <select class="input-unit-select" id="ketebalanUnitSelect" aria-label="Satuan Ketebalan">
                        <option value="mm" selected>mm</option>
                      </select>
                    </div>
                    <input type="hidden" name="ketebalan" id="ketebalanHiddenInput" value="{{ $spk->ketebalan }}">
                  </div>

                  {{-- 4. Ukuran + Satuan (cm, mm, m, cm², m², A3, A3+, A4, A5, A6, F4) --}}
                  <div>
                    <label class="form-label-custom" for="ukuranValueInput">
                      Ukuran
                    </label>
                    <div class="input-unit-group">
                      <input type="text" class="input-unit-field" id="ukuranValueInput" value="{{ $ukuranVal }}" placeholder="Contoh: 12x23 (atau kosongkan jika langsung pilih ukuran kertas)">
                      <select class="input-unit-select" id="ukuranUnitSelect" aria-label="Satuan Ukuran">
                        <optgroup label="Satuan Ukuran">
                          <option value="cm" {{ $ukuranUnitSelected === 'cm' ? 'selected' : '' }}>cm</option>
                          <option value="mm" {{ $ukuranUnitSelected === 'mm' ? 'selected' : '' }}>mm</option>
                          <option value="m" {{ $ukuranUnitSelected === 'm' ? 'selected' : '' }}>m</option>
                          <option value="cm²" {{ $ukuranUnitSelected === 'cm²' ? 'selected' : '' }}>cm²</option>
                          <option value="m²" {{ $ukuranUnitSelected === 'm²' ? 'selected' : '' }}>m²</option>
                        </optgroup>
                        <optgroup label="Ukuran Kertas">
                          <option value="A3" {{ $ukuranUnitSelected === 'A3' ? 'selected' : '' }}>A3</option>
                          <option value="A3+" {{ $ukuranUnitSelected === 'A3+' ? 'selected' : '' }}>A3+</option>
                          <option value="A4" {{ $ukuranUnitSelected === 'A4' ? 'selected' : '' }}>A4</option>
                          <option value="A5" {{ $ukuranUnitSelected === 'A5' ? 'selected' : '' }}>A5</option>
                          <option value="A6" {{ $ukuranUnitSelected === 'A6' ? 'selected' : '' }}>A6</option>
                          <option value="F4" {{ $ukuranUnitSelected === 'F4' ? 'selected' : '' }}>F4</option>
                        </optgroup>
                      </select>
                    </div>
                    <input type="hidden" name="ukuran" id="ukuranHiddenInput" value="{{ $spk->ukuran }}">
                  </div>

                  {{-- 5. Lain-Lain --}}
                  <div>
                    <label class="form-label-custom" for="lainLainInput">
                      Lain-Lain
                    </label>
                    <textarea class="input-custom" id="lainLainInput" rows="2" placeholder="Catatan tambahan pengerjaan..." name="lain">{{ $spk->lain }}</textarea>
                  </div>
                </div>
              </div>

              {{-- Section Divider 3 --}}
              <div class="col-12 {{ $isOwnerJenis ? 'd-none' : '' }}" id="editTargetSectionDivider">
                <div class="section-divider">
                  <i class="ri-time-line" style="color: var(--ibk-brand);"></i>
                  <span>Target Waktu & Desain</span>
                </div>
              </div>

              <div class="col-md-3">
                <label class="form-label-custom">
                  Prioritas Express <span class="required-star">*</span>
                </label>
                <select class="input-custom" name="express" required>
                  <option disabled value="">Pilih Prioritas</option>
                  <option value="N" {{ $spk->express == 'N' ? 'selected' : '' }}>Biasa (Normal)</option>
                  <option value="Y" {{ $spk->express == 'Y' ? 'selected' : '' }}>Express (Prioritas Cepat)</option>
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label-custom">
                  Target Penyelesaian <span class="required-star">*</span>
                </label>
                <input type="text" class="input-custom num" data-provider="flatpickr" data-date-format="d/m/Y" data-enable-time id="dateInput" placeholder="Pilih tanggal & jam selesai..." name="tgl_selesai" value="{{ $tgl_selesai }}" required>
                <div class="field-hint">Format: dd/mm/yyyy hh:mm</div>
              </div>

              <div class="col-md-5" id="editDesignFieldWrapper">
                <label class="form-label-custom" id="editDesignFieldLabel">
                  {{ $isOwnerJenis ? 'Dokumen / Gambar' : 'File Contoh Desain' }}
                </label>

                @if(!empty($spk->gambar) && $spk->gambar !== 'noImage.jpg')
                  <div class="existing-image-box">
                    <img src="{{ asset('images/spk/' . $spk->gambar) }}" alt="Preview Desain" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                    <div class="spk-img-fallback" aria-hidden="true"><i class="ri-image-line"></i></div>
                    <div>
                      <div style="font-size: 12.5px; font-weight: 600; color: var(--ibk-text);">File Tersimpan</div>
                      <a href="{{ asset('images/spk/' . $spk->gambar) }}" target="_blank" style="font-size: 11.5px; color: var(--ibk-brand-text); text-decoration: none;">
                        <i class="ri-external-link-line me-1"></i>Buka File Asli
                      </a>
                    </div>
                  </div>
                @endif

                <label class="spk-file-picker" for="upload">
                  <span class="spk-file-btn"><i class="ri-upload-2-line" aria-hidden="true"></i> Pilih File</span>
                  <span class="spk-file-name" id="uploadFileName">Belum ada file dipilih</span>
                  <input type="file" name="contoh_design" id="upload" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                </label>
                <div class="field-hint">Maksimal ukuran file: 5 MB (Format: JPG, PNG, WEBP, PDF, DOC/DOCX, XLS/XLSX · Biarkan kosong jika tidak ingin mengganti)</div>
              </div>

              {{-- Editor Deskripsi (Rich Text Word-style) khusus saat Jenis SPK = SPK Owner --}}
              @include('pages.SPK.partials.owner-deskripsi-editor', ['initialDeskripsi' => old('deskripsi', $spk->deskripsi ?? '')])
            </div>

            {{-- Action Buttons --}}
            <div class="form-actions-bar">
              <a href="{{ url('/daftar-spk') }}" class="btn-cancel">
                <i class="ri-close-line"></i>
                <span>Batal</span>
              </a>
              <button type="submit" class="btn-submit-spk">
                <i class="ri-save-3-line"></i>
                <span>Simpan Perubahan SPK</span>
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

{!! JsValidator::formRequest('App\\Http\\Requests\\SPKRequest') !!}
@endsection

@section('plugins')
<script src="{{ asset('libs/dropzone/dropzone-min.js') }}"></script>
<script src="{{ asset('libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
<script src="{{ asset('libs/cleave.js/cleave.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="{{ asset('js/halaman/form-masks.js') }}"></script>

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

  (function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
      initPageTheme();

      // Tampilkan/sembunyikan input Pelanggan, Spesifikasi, & Desain khusus untuk SPK Owner
      var jenisSpkEl = document.getElementById('jenisSpkSelect');
      var customerWrapperEl = document.getElementById('customerFieldWrapper');
      var pelangganEl = document.getElementById('pelanggan');
      var editSpecDividerEl = document.getElementById('editSpecSectionDivider');
      var editSpecWrapperEl = document.getElementById('editSpecFieldsWrapper');
      var editTargetDividerEl = document.getElementById('editTargetSectionDivider');
      var editDesignWrapperEl = document.getElementById('editDesignFieldWrapper');
      var jumlahEditEl = document.getElementById('cleave-numeral');
      var satuanEditEl = document.getElementById('satuanSelect');
      var ownerDeskripsiWrapperEl = document.getElementById('ownerDeskripsiWrapper');
      var ownerDeskripsiInputEl = document.getElementById('ownerDeskripsiInput');

      function syncCustomerFieldByJenisSpk() {
        if (!jenisSpkEl) return;
        var isOwner = jenisSpkEl.value === 'Owner';

        if (customerWrapperEl && pelangganEl) {
          if (isOwner) {
            customerWrapperEl.classList.add('d-none');
            pelangganEl.required = false;
            pelangganEl.disabled = true;
            pelangganEl.classList.remove('is-invalid');
            var errSpan = customerWrapperEl.querySelector('.invalid-feedback, .help-block, span.error-help-block');
            if (errSpan) errSpan.style.display = 'none';
          } else {
            customerWrapperEl.classList.remove('d-none');
            pelangganEl.disabled = false;
            pelangganEl.required = true;
            if (pelangganEl.value.trim() === '-') {
              pelangganEl.value = '';
            }
          }
        }

        [editSpecDividerEl, editSpecWrapperEl, editTargetDividerEl].forEach(function (el) {
          if (!el) return;
          el.classList.toggle('d-none', isOwner);
          el.querySelectorAll('input, select, textarea').forEach(function (field) {
            field.disabled = isOwner;
          });
        });

        var editDesignLabelEl = document.getElementById('editDesignFieldLabel');
        if (editDesignLabelEl) {
          editDesignLabelEl.textContent = isOwner ? 'Dokumen / Gambar' : 'File Contoh Desain';
        }
        if (editDesignWrapperEl) {
          editDesignWrapperEl.classList.remove('d-none');
          editDesignWrapperEl.classList.toggle('col-12', isOwner);
          editDesignWrapperEl.classList.toggle('col-md-5', !isOwner);
          editDesignWrapperEl.style.order = isOwner ? '99' : '';
        }

        if (jumlahEditEl) jumlahEditEl.required = !isOwner;
        if (satuanEditEl) satuanEditEl.required = !isOwner;
        if (ownerDeskripsiWrapperEl) ownerDeskripsiWrapperEl.classList.toggle('d-none', !isOwner);
        if (ownerDeskripsiInputEl) ownerDeskripsiInputEl.disabled = !isOwner;
      }

      if (jenisSpkEl) {
        jenisSpkEl.addEventListener('change', syncCustomerFieldByJenisSpk);
        syncCustomerFieldByJenisSpk();
      }

      // Sinkronkan input Ketebalan + satuan mm ke hidden input
      var ketebalanValEl = document.getElementById('ketebalanValueInput');
      var ketebalanUnitEl = document.getElementById('ketebalanUnitSelect');
      var ketebalanHiddenEl = document.getElementById('ketebalanHiddenInput');

      function syncKetebalan() {
        if (!ketebalanValEl || !ketebalanHiddenEl) return;
        var val = ketebalanValEl.value.trim();
        var unit = ketebalanUnitEl ? ketebalanUnitEl.value : 'mm';
        if (val === '' || val === '-') {
          ketebalanHiddenEl.value = '';
        } else if (/mm$/i.test(val)) {
          ketebalanHiddenEl.value = val;
        } else {
          ketebalanHiddenEl.value = val + ' ' + unit;
        }
      }

      if (ketebalanValEl) ketebalanValEl.addEventListener('input', syncKetebalan);
      if (ketebalanUnitEl) ketebalanUnitEl.addEventListener('change', syncKetebalan);

      // Sinkronkan input Ukuran + satuan (cm/mm/m/A4/dll) ke hidden input
      var ukuranValEl = document.getElementById('ukuranValueInput');
      var ukuranUnitEl = document.getElementById('ukuranUnitSelect');
      var ukuranHiddenEl = document.getElementById('ukuranHiddenInput');
      var paperPresets = {
        'A3': '29.7 x 42 cm (A3)',
        'A3+': '32 x 48 cm (A3+)',
        'A4': '21 x 29.7 cm (A4)',
        'A5': '14.8 x 21 cm (A5)',
        'A6': '10.5 x 14.8 cm (A6)',
        'F4': '21.5 x 33 cm (F4)'
      };
      var paperPresetValues = Object.values(paperPresets);
      var unitPlaceholders = {
        'cm': 'Contoh: 12 x 23 cm',
        'mm': 'Contoh: 120 x 230 mm',
        'm': 'Contoh: 2 x 1 m',
        'cm²': 'Contoh: 100 cm²',
        'm²': 'Contoh: 2 m²'
      };

      function syncUkuran() {
        if (!ukuranValEl || !ukuranHiddenEl || !ukuranUnitEl) return;
        var val = ukuranValEl.value.trim();
        var unit = ukuranUnitEl.value;
        if (val === '' || val === '-') {
          ukuranHiddenEl.value = paperPresets[unit] ? paperPresets[unit] : '';
        } else if (paperPresets[unit] || val.toLowerCase().endsWith(unit.toLowerCase())) {
          ukuranHiddenEl.value = val;
        } else {
          ukuranHiddenEl.value = val + ' ' + unit;
        }
      }

      if (ukuranValEl) ukuranValEl.addEventListener('input', syncUkuran);
      if (ukuranUnitEl) {
        ukuranUnitEl.addEventListener('change', function () {
          var unit = ukuranUnitEl.value;
          if (paperPresets[unit]) {
            ukuranValEl.value = paperPresets[unit];
            ukuranValEl.placeholder = paperPresets[unit];
          } else {
            if (paperPresetValues.indexOf(ukuranValEl.value.trim()) !== -1) {
              ukuranValEl.value = '';
            }
            ukuranValEl.placeholder = unitPlaceholders[unit] || ('Contoh: 12 x 23 ' + unit);
          }
          syncUkuran();
        });
      }

      var formEdit = document.getElementById('formEditSPK');
      if (formEdit) {
        formEdit.addEventListener('submit', function () {
          syncKetebalan();
          syncUkuran();
        });
      }
    });

    // Initialize flatpickr on date input if flatpickr exists
    if (typeof flatpickr !== 'undefined') {
      flatpickr("#dateInput", {
        enableTime: true,
        dateFormat: "d/m/Y H:i",
        time_24hr: true,
        allowInput: true,
        disableMobile: true,
        position: "auto center"
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      // Custom file label preview
      var uploadEl = document.getElementById('upload');
      var uploadNameEl = document.getElementById('uploadFileName');
      if (uploadEl && uploadNameEl) {
        uploadEl.addEventListener('change', function () {
          if (this.files && this.files.length > 0) {
            uploadNameEl.textContent = this.files[0].name;
            uploadNameEl.classList.add('has-file');
          } else {
            uploadNameEl.textContent = 'Belum ada file dipilih';
            uploadNameEl.classList.remove('has-file');
          }
        });
      }

      // Upgrade native <select> elements into sleek responsive custom dropdowns (avoids giant white Android popup)
      var selects = document.querySelectorAll('.form-page-wrapper select:not(.spk-cs-native)');
      selects.forEach(function (sel) {
        var wrap = document.createElement('div');
        wrap.className = 'spk-cs-wrap';
        sel.parentNode.insertBefore(wrap, sel);
        wrap.appendChild(sel);
        sel.classList.add('spk-cs-native');
        sel.setAttribute('tabindex', '-1');

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'spk-cs-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var labelSpan = document.createElement('span');
        labelSpan.className = 'spk-cs-label';
        var arrow = document.createElement('i');
        arrow.className = 'ri-arrow-down-s-line spk-cs-arrow';
        arrow.setAttribute('aria-hidden', 'true');
        trigger.appendChild(labelSpan);
        trigger.appendChild(arrow);
        wrap.appendChild(trigger);

        var menu = document.createElement('div');
        menu.className = 'spk-cs-menu';
        menu.setAttribute('role', 'listbox');
        wrap.appendChild(menu);

        function syncLabel() {
          var opt = sel.options[sel.selectedIndex];
          labelSpan.textContent = opt ? opt.textContent.trim() : '-- Pilih --';
          menu.querySelectorAll('.spk-cs-option').forEach(function (btn) {
            btn.classList.toggle('is-selected', btn.getAttribute('data-val') === sel.value);
          });
        }

        function appendOptionBtn(opt) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'spk-cs-option';
          btn.setAttribute('role', 'option');
          btn.setAttribute('data-val', opt.value);
          btn.textContent = opt.textContent.trim();
          if (opt.disabled) btn.disabled = true;
          btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (opt.disabled) return;
            sel.value = opt.value;
            sel.dispatchEvent(new Event('change', { bubbles: true }));
            syncLabel();
            wrap.classList.remove('is-open', 'open-up');
            trigger.setAttribute('aria-expanded', 'false');
          });
          menu.appendChild(btn);
        }

        Array.from(sel.children).forEach(function (child) {
          if (child.tagName === 'OPTGROUP') {
            var grp = document.createElement('div');
            grp.className = 'spk-cs-group-label';
            grp.textContent = child.getAttribute('label') || '';
            menu.appendChild(grp);
            Array.from(child.children).forEach(function (opt) {
              if (opt.tagName === 'OPTION') appendOptionBtn(opt);
            });
          } else if (child.tagName === 'OPTION') {
            appendOptionBtn(child);
          }
        });

        syncLabel();
        sel.addEventListener('change', syncLabel);

        trigger.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          var wasOpen = wrap.classList.contains('is-open');
          document.querySelectorAll('.spk-cs-wrap.is-open').forEach(function (w) {
            w.classList.remove('is-open', 'open-up');
            var b = w.querySelector('.spk-cs-trigger');
            if (b) b.setAttribute('aria-expanded', 'false');
          });
          if (!wasOpen) {
            var rect = trigger.getBoundingClientRect();
            var spaceBelow = window.innerHeight - rect.bottom;
            wrap.classList.toggle('open-up', spaceBelow < 220 && rect.top > 220);
            wrap.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
          }
        });
      });

      document.addEventListener('click', function () {
        document.querySelectorAll('.spk-cs-wrap.is-open').forEach(function (w) {
          w.classList.remove('is-open', 'open-up');
          var b = w.querySelector('.spk-cs-trigger');
          if (b) b.setAttribute('aria-expanded', 'false');
        });
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          document.querySelectorAll('.spk-cs-wrap.is-open').forEach(function (w) {
            w.classList.remove('is-open', 'open-up');
            var b = w.querySelector('.spk-cs-trigger');
            if (b) b.setAttribute('aria-expanded', 'false');
          });
        }
      });
    });
  })();
</script>
@endsection
