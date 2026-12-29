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
     TOKABE TAMBAH SPK — DUAL THEME WARM STONE SYSTEM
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
  .ibk-page-subtitle {
    font-size: 13px;
    color: var(--ibk-text-muted);
    margin-top: 4px;
  }

  /* Buttons */
  .ibk-btn-primary {
    background: #EA580C !important;
    border: 1px solid #EA580C !important;
    color: #FFFFFF !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    padding: 8px 20px !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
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
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35) !important;
  }

  .ibk-btn-back {
    background: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-border) !important;
    color: var(--ibk-text-muted) !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    padding: 0 14px !important;
    height: 38px !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    text-decoration: none !important;
    transition: all 150ms ease !important;
  }
  .ibk-btn-back:hover {
    background: var(--ibk-surface-hover) !important;
    border-color: var(--ibk-brand-border) !important;
    color: var(--ibk-text) !important;
  }

  .ibk-btn-cancel {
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
    text-decoration: none !important;
    transition: all 150ms ease;
  }
  .ibk-btn-cancel:hover {
    background: var(--ibk-surface-hover) !important;
    color: var(--ibk-text) !important;
    border-color: var(--ibk-brand-border) !important;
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

  /* Cards */
  .ibk-form-card {
    background: var(--ibk-card-bg);
    border: 1px solid var(--ibk-border);
    border-radius: 12px;
    box-shadow: var(--ibk-card-shadow);
    margin-bottom: 24px;
    overflow: visible;
  }
  .ibk-form-header {
    background: transparent;
    border-bottom: 1px solid var(--ibk-border);
    padding: 16px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .ibk-form-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--ibk-text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .ibk-form-title i {
    font-size: 18px;
    color: var(--ibk-brand);
  }

  /* Controls */
  .tokabe-label {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--ibk-text) !important;
    margin-bottom: 6px !important;
    display: flex;
    align-items: center;
    gap: 4px;
  }
  .required-star {
    color: var(--ibk-danger) !important;
    font-weight: bold;
    margin-left: 2px;
  }
  .form-control,
  .form-select,
  .tokabe-input,
  .tokabe-select {
    background-color: var(--ibk-input-bg) !important;
    border: 1px solid var(--ibk-input-border) !important;
    color: var(--ibk-input-text) !important;
    border-radius: 8px !important;
    font-size: 13.5px !important;
    padding: 8px 14px !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .form-control,
  .form-select {
    height: 40px !important;
  }
  textarea.form-control {
    height: auto !important;
    min-height: 70px;
  }
  .form-control::placeholder,
  textarea.form-control::placeholder {
    color: var(--ibk-input-placeholder) !important;
  }
  .form-control:focus,
  .form-select:focus {
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2) !important;
    outline: none !important;
  }
  .error-help-block {
    color: var(--ibk-danger) !important;
    font-size: 12px;
    margin-top: 4px;
    display: block;
  }

  .upload-box-wrapper {
    background: var(--ibk-surface-hover);
    border: 1px dashed var(--ibk-border);
    border-radius: 10px;
    padding: 16px;
    text-align: center;
  }

  /* Input + Satuan Menyatu & Susunan Vertikal (Spesifikasi Teknis & Bahan) */
  .spec-vertical-stack {
    display: flex;
    flex-direction: column;
    gap: 16px;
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
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2);
  }
  .input-unit-group .input-unit-field {
    flex: 1 1 auto;
    min-width: 0;
    height: 40px !important;
    border: none !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    padding: 8px 14px !important;
    color: var(--ibk-input-text) !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    outline: none !important;
  }
  .input-unit-group .input-unit-field::placeholder {
    color: var(--ibk-input-placeholder) !important;
    font-weight: 400 !important;
  }
  .input-unit-group .input-unit-select {
    flex: 0 0 auto;
    min-width: 104px;
    height: 40px !important;
    border: none !important;
    border-left: 1px solid var(--ibk-input-border) !important;
    border-radius: 0 !important;
    background-color: var(--ibk-surface-hover) !important;
    color: var(--ibk-text) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    padding: 8px 28px 8px 12px !important;
    outline: none !important;
    box-shadow: none !important;
    cursor: pointer;
  }
  .input-unit-group .input-unit-select option,
  .input-unit-group .input-unit-select optgroup {
    background: var(--ibk-surface);
    color: var(--ibk-text);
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
    background: var(--ibk-popover-bg);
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

  /* Custom Responsive File Picker */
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
    .spk-form-actions {
      flex-direction: column-reverse !important;
      align-items: stretch !important;
      gap: 10px !important;
    }
    .spk-form-actions .ibk-btn-primary,
    .spk-form-actions .ibk-btn-cancel {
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

      <!-- Header Section -->
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <i class="ri-mail-settings-line"></i>
            <span>Buat SPK (Surat Perintah Kerja)</span>
          </h1>
          <div class="ibk-page-subtitle">Form instruksi kerja untuk divisi desain grafis dan tim produksi percetakan</div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <a href="{{ url('/daftar-spk') }}" class="ibk-btn-back" title="Kembali ke Daftar SPK">
            <i class="ri-arrow-left-line"></i>
            <span>Daftar SPK</span>
          </a>
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
        </div>
      </div>

      <form action="{{ url('/store-spk') }}" class="needs-validation" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Card 1: Informasi Utama SPK --}}
        <div class="ibk-form-card">
          <div class="ibk-form-header">
            <h5 class="ibk-form-title">
              <i class="ri-file-text-line"></i>
              <span>Informasi Utama SPK</span>
            </h5>
          </div>
          <div class="p-4">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="tokabe-label">Jenis SPK <span class="required-star">*</span></label>
                <select class="form-select" name="jenis_spk" id="jenisSpkSelect" required>
                  <option value="Produksi" {{ old('jenis_spk', 'Produksi') === 'Produksi' ? 'selected' : '' }}>SPK Produksi</option>
                  <option value="Pengrajin" {{ old('jenis_spk') === 'Pengrajin' ? 'selected' : '' }}>SPK Pengrajin</option>
                  @if(Auth::check() && Auth::user()->hasRole('Pemilik', 'Developer'))
                    <option value="Owner" {{ old('jenis_spk') === 'Owner' ? 'selected' : '' }}>SPK Owner</option>
                  @endif
                </select>
              </div>

              <div class="col-md-4">
                <label class="tokabe-label">Jenis Pekerjaan <span class="required-star">*</span></label>
                <select class="form-select" name="pekerjaan" required>
                  <option value="">-- Pilih Pekerjaan --</option>
                  <option value="Plakat" {{ old('pekerjaan') === 'Plakat' ? 'selected' : '' }}>Plakat</option>
                  <option value="Stempel" {{ old('pekerjaan') === 'Stempel' ? 'selected' : '' }}>Stempel</option>
                  <option value="Tumbler" {{ old('pekerjaan') === 'Tumbler' ? 'selected' : '' }}>Tumbler</option>
                  <option value="Cutting/Grafir" {{ old('pekerjaan') === 'Cutting/Grafir' ? 'selected' : '' }}>Cutting/Grafir</option>
                  <option value="Print UV" {{ old('pekerjaan') === 'Print UV' ? 'selected' : '' }}>Print UV</option>
                  <option value="Reklame" {{ old('pekerjaan') === 'Reklame' ? 'selected' : '' }}>Reklame</option>
                  <option value="Cetakan Umum" {{ old('pekerjaan') === 'Cetakan Umum' ? 'selected' : '' }}>Cetakan Umum</option>
                  <option value="Souvenir" {{ old('pekerjaan') === 'Souvenir' ? 'selected' : '' }}>Souvenir</option>
                  <option value="Customized" {{ old('pekerjaan') === 'Customized' ? 'selected' : '' }}>Customized</option>
                  <option value="Material" {{ old('pekerjaan') === 'Material' ? 'selected' : '' }}>Material</option>
                  <option value="Administrasi" {{ old('pekerjaan') === 'Administrasi' ? 'selected' : '' }}>Administrasi</option>
                </select>
              </div>

              <div class="col-md-4">
                <label class="tokabe-label">Tanggal SPK <span class="required-star">*</span></label>
                <input type="text" class="form-control" name="tgl_buat" id="date-field" value="{{ old('tgl_buat', $today) }}" placeholder="d/m/Y" required>
              </div>

              <div class="col-md-4 {{ old('jenis_spk', 'Produksi') === 'Owner' ? 'd-none' : '' }}" id="customerFieldWrapper">
                <label class="tokabe-label">Nama Pelanggan <span class="required-star">*</span></label>
                <input type="text" class="form-control" id="pelanggan" name="customer" list="customer" value="{{ old('customer') }}" placeholder="Nama Customer / Pemesan" {{ old('jenis_spk', 'Produksi') === 'Owner' ? 'disabled' : 'required' }}>
                <datalist id="customer">
                  @foreach ($customer as $cust)
                    <option value="{{ $cust }}"></option>
                  @endforeach
                </datalist>
              </div>

              <div class="col-md-4">
                <label class="tokabe-label">Status Prioritas / Express <span class="required-star">*</span></label>
                <select class="form-select" name="express" required>
                  <option value="N" {{ old('express', 'N') === 'N' ? 'selected' : '' }}>Normal (Standar)</option>
                  <option value="Y" {{ old('express') === 'Y' ? 'selected' : '' }}>Kilat (Express)</option>
                </select>
              </div>

              {{-- Slot Target Penyelesaian khusus saat Jenis SPK = SPK Owner --}}
              <div class="col-md-4 d-none" id="ownerTargetDateSlot"></div>

              {{-- Editor Deskripsi (Rich Text Word-style) khusus saat Jenis SPK = SPK Owner --}}
              @include('pages.SPK.partials.owner-deskripsi-editor', ['initialDeskripsi' => old('deskripsi', '')])

              {{-- Slot Dokumen / Gambar khusus saat Jenis SPK = SPK Owner --}}
              <div class="col-12 mt-2 d-none" id="ownerUploadSlot"></div>
            </div>

            {{-- Slot Tombol Aksi khusus saat Jenis SPK = SPK Owner --}}
            <div id="ownerActionsSlot" class="d-none"></div>
          </div>
        </div>

        {{-- Row 2 Kolom Sejajar: Spesifikasi Teknis & Bahan (Kiri) + Target Waktu & Lampiran Desain (Kanan) --}}
        <div class="row g-4 align-items-stretch" id="nonOwnerCardsRow">
          {{-- Kolom Kiri (Setengah): Rincian Spesifikasi & Bahan --}}
          <div class="col-lg-6 d-flex">
            <div class="ibk-form-card w-100 d-flex flex-column">
              <div class="ibk-form-header">
                <h5 class="ibk-form-title">
                  <i class="ri-tools-line"></i>
                  <span>Spesifikasi Teknis & Bahan</span>
                </h5>
              </div>
              <div class="p-4 flex-grow-1">
                <div class="spec-vertical-stack">
                  {{-- 1. Jumlah (Qty) + Satuan menyatu --}}
                  <div>
                    <label class="tokabe-label" for="cleave-numeral">Jumlah (Qty) <span class="required-star">*</span></label>
                    <div class="input-unit-group">
                      <input type="text" class="input-unit-field num" id="cleave-numeral" name="jumlah" placeholder="Contoh: 100" required>
                      <select class="input-unit-select" id="satuanSelect" name="satuan" aria-label="Satuan Jumlah" required>
                        <option value="Pcs" selected>Pcs</option>
                        <option value="Set">Set</option>
                        <option value="Und">Und</option>
                        <option value="Blok">Blok</option>
                        <option value="Rim">Rim</option>
                        <option value="Lbr">Lbr</option>
                        <option value="Kotak">Kotak</option>
                      </select>
                    </div>
                  </div>

                  {{-- 2. Jenis Bahan --}}
                  <div>
                    <label class="tokabe-label" for="jenisBahanInput">Jenis Bahan</label>
                    <textarea class="form-control" id="jenisBahanInput" rows="2" placeholder="Contoh: Akrilik Bening 3mm, Ivory 260gr" name="jenis_bahan"></textarea>
                  </div>

                  {{-- 3. Ketebalan + Satuan mm --}}
                  <div>
                    <label class="tokabe-label" for="ketebalanValueInput">Ketebalan</label>
                    <div class="input-unit-group">
                      <input type="text" class="input-unit-field num" id="ketebalanValueInput" placeholder="Contoh: 2 / 3 / 5">
                      <select class="input-unit-select" id="ketebalanUnitSelect" aria-label="Satuan Ketebalan">
                        <option value="mm" selected>mm</option>
                      </select>
                    </div>
                    <input type="hidden" name="ketebalan" id="ketebalanHiddenInput" value="">
                  </div>

                  {{-- 4. Ukuran Dimensi + Satuan (cm, mm, m, cm², m², A3, A3+, A4, A5, A6, F4) --}}
                  <div>
                    <label class="tokabe-label" for="ukuranValueInput">Ukuran Dimensi</label>
                    <div class="input-unit-group">
                      <input type="text" class="input-unit-field" id="ukuranValueInput" placeholder="Contoh: 15 x 20 cm">
                      <select class="input-unit-select" id="ukuranUnitSelect" aria-label="Satuan Ukuran Dimensi">
                        <optgroup label="Satuan Ukuran">
                          <option value="cm" selected>cm</option>
                          <option value="mm">mm</option>
                          <option value="m">m</option>
                          <option value="cm²">cm²</option>
                          <option value="m²">m²</option>
                        </optgroup>
                        <optgroup label="Ukuran Kertas">
                          <option value="A3">A3</option>
                          <option value="A3+">A3+</option>
                          <option value="A4">A4</option>
                          <option value="A5">A5</option>
                          <option value="A6">A6</option>
                          <option value="F4">F4</option>
                        </optgroup>
                      </select>
                    </div>
                    <input type="hidden" name="ukuran" id="ukuranHiddenInput" value="">
                  </div>

                  {{-- 5. Catatan Tambahan --}}
                  <div>
                    <label class="tokabe-label" for="catatanTambahanInput">Catatan Tambahan</label>
                    <textarea class="form-control" id="catatanTambahanInput" rows="2" placeholder="Finishing, laminasi, atau catatan khusus" name="lain"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- Kolom Kanan (Setengah): Target Penyelesaian & Lampiran Desain --}}
          <div class="col-lg-6 d-flex">
            <div class="ibk-form-card w-100 d-flex flex-column">
              <div class="ibk-form-header">
                <h5 class="ibk-form-title">
                  <i class="ri-calendar-event-line"></i>
                  <span>Target Waktu & Lampiran Desain</span>
                </h5>
              </div>
              <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                <div class="spec-vertical-stack">
                  <div id="defaultTargetDateSlot">
                    <div id="targetDateFieldBlock">
                      <label class="tokabe-label">Target Penyelesaian (Tanggal & Jam) <span class="required-star">*</span></label>
                      <div class="position-relative">
                        <input type="text" class="form-control" id="targetDateInput" placeholder="Pilih target penyelesaian (d/m/Y H:i)" name="tgl_selesai" required style="cursor: pointer;">
                        <i class="ri-calendar-2-line position-absolute text-muted" style="right: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 16px;"></i>
                      </div>
                      <small class="text-muted fs-12 mt-1 d-block">Penting untuk perhitungan timeline otomatis sistem.</small>
                    </div>
                  </div>

                  <div id="defaultUploadSlot">
                    <div id="uploadFieldBlock">
                      <label class="tokabe-label" id="uploadFieldLabel">Contoh Desain / File Gambar</label>
                      <div class="upload-box-wrapper">
                        <label class="spk-file-picker mb-2" for="upload">
                          <span class="spk-file-btn"><i class="ri-upload-2-line" aria-hidden="true"></i> Pilih File</span>
                          <span class="spk-file-name" id="uploadFileName">Belum ada file dipilih</span>
                          <input type="file" name="contoh_design" id="upload" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                        </label>
                        <small class="text-muted fs-12 d-block">Maksimal ukuran file: 5 MB (Format: JPG, PNG, WEBP, PDF, DOC/DOCX, XLS/XLSX)</small>
                      </div>
                    </div>
                  </div>
                </div>

                <div id="defaultActionsSlot">
                  <div id="formActionsBlock" class="d-flex align-items-center justify-content-end gap-3 mt-4 pt-3 spk-form-actions" style="border-top: 1px solid var(--ibk-border) !important;">
                    <a href="{{ url('/daftar-spk') }}" class="ibk-btn-cancel">
                      <i class="ri-close-line fs-16" aria-hidden="true"></i>
                      <span>Batal</span>
                    </a>
                    <button type="submit" class="ibk-btn-primary">
                      <i class="ri-save-line fs-16" aria-hidden="true"></i>
                      <span>Simpan SPK</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>

    </div>
  </div>
</div>
{!! JsValidator::formRequest('App\Http\Requests\SPKRequest') !!}
@endsection

@section('plugins')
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

  $(document).ready(function() {
    initPageTheme();

    // Sesuaikan layout form khusus untuk SPK Owner:
    // - Sembunyikan input Nama Pelanggan
    // - Sembunyikan card Spesifikasi Teknis & Bahan serta card Target Waktu & Lampiran Desain
    // - Pindahkan Target Penyelesaian (Tanggal & Jam) + tombol aksi ke dalam card Informasi Utama SPK
    var jenisSpkEl = document.getElementById('jenisSpkSelect');
    var customerWrapperEl = document.getElementById('customerFieldWrapper');
    var pelangganEl = document.getElementById('pelanggan');
    var nonOwnerCardsRowEl = document.getElementById('nonOwnerCardsRow');
    var ownerTargetDateSlotEl = document.getElementById('ownerTargetDateSlot');
    var defaultTargetDateSlotEl = document.getElementById('defaultTargetDateSlot');
    var targetDateFieldBlockEl = document.getElementById('targetDateFieldBlock');
    var ownerActionsSlotEl = document.getElementById('ownerActionsSlot');
    var defaultActionsSlotEl = document.getElementById('defaultActionsSlot');
    var formActionsBlockEl = document.getElementById('formActionsBlock');
    var jumlahInputEl = document.getElementById('cleave-numeral');
    var satuanSelectEl = document.getElementById('satuanSelect');
    var ownerDeskripsiWrapperEl = document.getElementById('ownerDeskripsiWrapper');
    var ownerDeskripsiInputEl = document.getElementById('ownerDeskripsiInput');
    var ownerUploadSlotEl = document.getElementById('ownerUploadSlot');
    var defaultUploadSlotEl = document.getElementById('defaultUploadSlot');
    var uploadFieldBlockEl = document.getElementById('uploadFieldBlock');
    var uploadFieldLabelEl = document.getElementById('uploadFieldLabel');
    var uploadInputEl = document.getElementById('upload');

    function syncSpkOwnerLayout() {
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
        }
      }

      if (isOwner) {
        if (ownerTargetDateSlotEl && targetDateFieldBlockEl) {
          ownerTargetDateSlotEl.appendChild(targetDateFieldBlockEl);
          ownerTargetDateSlotEl.classList.remove('d-none');
        }
        if (ownerUploadSlotEl && uploadFieldBlockEl) {
          ownerUploadSlotEl.appendChild(uploadFieldBlockEl);
          ownerUploadSlotEl.classList.remove('d-none');
        }
        if (uploadFieldLabelEl) uploadFieldLabelEl.textContent = 'Dokumen / Gambar';
        if (uploadInputEl) uploadInputEl.disabled = false;
        if (ownerActionsSlotEl && formActionsBlockEl) {
          ownerActionsSlotEl.appendChild(formActionsBlockEl);
          ownerActionsSlotEl.classList.remove('d-none');
        }
        if (nonOwnerCardsRowEl) {
          nonOwnerCardsRowEl.classList.add('d-none');
          nonOwnerCardsRowEl.querySelectorAll('input, select, textarea').forEach(function(el) {
            el.disabled = true;
          });
        }
        if (jumlahInputEl) jumlahInputEl.required = false;
        if (satuanSelectEl) satuanSelectEl.required = false;
        if (ownerDeskripsiWrapperEl) ownerDeskripsiWrapperEl.classList.remove('d-none');
        if (ownerDeskripsiInputEl) ownerDeskripsiInputEl.disabled = false;
      } else {
        if (defaultTargetDateSlotEl && targetDateFieldBlockEl) {
          defaultTargetDateSlotEl.appendChild(targetDateFieldBlockEl);
        }
        if (ownerTargetDateSlotEl) {
          ownerTargetDateSlotEl.classList.add('d-none');
        }
        if (defaultUploadSlotEl && uploadFieldBlockEl) {
          defaultUploadSlotEl.appendChild(uploadFieldBlockEl);
        }
        if (ownerUploadSlotEl) {
          ownerUploadSlotEl.classList.add('d-none');
        }
        if (uploadFieldLabelEl) uploadFieldLabelEl.textContent = 'Contoh Desain / File Gambar';
        if (defaultActionsSlotEl && formActionsBlockEl) {
          defaultActionsSlotEl.appendChild(formActionsBlockEl);
        }
        if (ownerActionsSlotEl) {
          ownerActionsSlotEl.classList.add('d-none');
        }
        if (nonOwnerCardsRowEl) {
          nonOwnerCardsRowEl.classList.remove('d-none');
          nonOwnerCardsRowEl.querySelectorAll('input, select, textarea').forEach(function(el) {
            el.disabled = false;
          });
        }
        if (jumlahInputEl) jumlahInputEl.required = true;
        if (satuanSelectEl) satuanSelectEl.required = true;
        if (ownerDeskripsiWrapperEl) ownerDeskripsiWrapperEl.classList.add('d-none');
        if (ownerDeskripsiInputEl) ownerDeskripsiInputEl.disabled = true;
      }
    }

    if (jenisSpkEl) {
      jenisSpkEl.addEventListener('change', syncSpkOwnerLayout);
      syncSpkOwnerLayout();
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

    // Sinkronkan input Ukuran Dimensi + satuan (cm/mm/m/A4/dll) ke hidden input
    // Otomatis mengisi dimensi standar saat memilih ukuran kertas (A3, A3+, A4, A5, A6, F4)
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
      'cm': 'Contoh: 15 x 20 cm',
      'mm': 'Contoh: 150 x 200 mm',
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
          // Otomatis tampilkan ukuran kertas di kolom input
          ukuranValEl.value = paperPresets[unit];
          ukuranValEl.placeholder = paperPresets[unit];
        } else {
          // Jika sebelumnya berisi preset kertas, bersihkan agar user bisa ketik angka sendiri
          if (paperPresetValues.indexOf(ukuranValEl.value.trim()) !== -1) {
            ukuranValEl.value = '';
          }
          ukuranValEl.placeholder = unitPlaceholders[unit] || ('Contoh: 15 x 20 ' + unit);
        }
        syncUkuran();
      });
    }

    $('form').on('submit', function() {
      syncKetebalan();
      syncUkuran();
    });

    if (typeof flatpickr !== 'undefined') {
      flatpickr("#targetDateInput", {
        enableTime: true,
        dateFormat: "d/m/Y H:i",
        time_24hr: true,
        allowInput: true,
        disableMobile: true,
        position: "auto center"
      });
      flatpickr("#date-field", {
        dateFormat: "d/m/Y",
        allowInput: true,
        disableMobile: true,
        position: "auto center"
      });
    }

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
    function enhanceSpkSelects() {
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
    }
    enhanceSpkSelects();
  });
</script>
@endsection
