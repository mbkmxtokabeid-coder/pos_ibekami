@extends('layout.template')

@section('head')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ==========================================================================
       TOKABE EDIT SPB — UNSLOPPED WARM STONE SYSTEM (DUAL THEME)
       Consistent with Daftar Vendor, Invoice, and Dashboard standards
       ========================================================================== */

    :root {
      /* Mode Gelap (Default) — Warm Stone (#14110F / #0C0A09) */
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

      /* Brand Accent — Golden Amber / Tokabe Orange */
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

      /* Table Variables */
      --ibk-th-bg: #14110F;
      --ibk-th-text: #A1A1AA;
      --ibk-td-border: rgba(255, 255, 255, 0.08);
    }

    body.theme-light,
    html.theme-light,
    html[data-layout-mode="light"] {
      /* Mode Terang — Neutral Warm Stone & Crisp Craft Surface */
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

      /* Brand Accent (Light) */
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

      /* Warm Stone Table Header (Identical to Daftar Vendor) */
      --ibk-th-bg: #F3EFE6;
      --ibk-th-text: #64748B;
      --ibk-td-border: #EAE4DC;
    }

    .num, .numeric, input.numeric {
      font-variant-numeric: tabular-nums !important;
      font-feature-settings: "tnum" 1, "cv11" 1 !important;
    }

    .page-content {
      padding-top: 24px !important;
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

    /* Page Header */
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

    /* Primary Craft Action Button */
    .ibk-btn-primary {
      background: #EA580C !important;
      border: 1px solid #EA580C !important;
      color: #FFFFFF !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      padding: 0 18px !important;
      height: 38px !important;
      border-radius: 8px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 8px !important;
      cursor: pointer !important;
      transition: all 150ms ease !important;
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
      font-size: 13px !important;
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

    /* Form Container Cards */
    .ibk-form-card {
      background: var(--ibk-card-bg);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      box-shadow: var(--ibk-card-shadow);
      margin-bottom: 24px;
      overflow: hidden;
    }
    .ibk-form-header {
      background: transparent;
      border-bottom: 1px solid var(--ibk-border);
      padding: 16px 22px;
      display: flex;
      flex-wrap: wrap;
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
    }
    .required-star {
      color: var(--ibk-danger) !important;
      font-weight: bold;
      margin-left: 4px;
    }
    .form-control-modern,
    .form-select-modern {
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-input-text) !important;
      border-radius: 8px !important;
      font-size: 13.5px !important;
      padding: 8px 14px !important;
      height: 40px !important;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-select-modern {
      padding-right: 36px !important;
      background-position: right 12px center !important;
    }
    select[name="satuan[]"] {
      min-width: 108px;
      width: 100%;
    }
    input[name="qty[]"] {
      min-width: 72px;
    }
    @media (max-width: 575.98px) {
      .ibk-form-header {
        padding: 14px 16px;
      }
      .ibk-form-header .ibk-btn-primary {
        width: 100%;
      }
    }

    /* Fixed-position Custom Responsive Dropdown (never clipped by .table-responsive & replaces giant white Android popup) */
    .spb-cs-wrap { position: relative; width: 100%; }
    .spb-cs-native {
      position: absolute !important;
      width: 1px !important;
      height: 1px !important;
      opacity: 0 !important;
      pointer-events: none !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    .spb-cs-trigger {
      width: 100%;
      min-width: 108px;
      height: 40px;
      padding: 0 12px;
      border-radius: 8px;
      border: 1px solid var(--ibk-input-border);
      background: var(--ibk-input-bg);
      color: var(--ibk-input-text);
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      cursor: pointer;
      text-align: left;
      transition: border-color 150ms ease, box-shadow 150ms ease;
    }
    .spb-cs-trigger:focus,
    .spb-cs-trigger.is-open {
      border-color: #EA580C;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
      outline: none;
    }
    .spb-cs-label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0; }
    .spb-cs-arrow { font-size: 16px; color: var(--ibk-text-muted); flex-shrink: 0; transition: transform 150ms ease; }
    .spb-cs-trigger.is-open .spb-cs-arrow { transform: rotate(180deg); color: #EA580C; }
    .spb-cs-portal {
      position: fixed;
      max-height: 240px;
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      border-radius: 10px;
      box-shadow: 0 14px 32px rgba(0, 0, 0, 0.28);
      padding: 5px;
      z-index: 2050;
      display: none;
    }
    .spb-cs-portal.is-open { display: block; }
    .spb-cs-option {
      width: 100%;
      border: none;
      background: transparent;
      color: var(--ibk-text);
      font-family: inherit;
      font-size: 13px;
      font-weight: 500;
      padding: 8px 10px;
      border-radius: 7px;
      text-align: left;
      cursor: pointer;
    }
    .spb-cs-option:hover { background: var(--ibk-surface-hover); }
    .spb-cs-option.is-selected { background: var(--ibk-brand-soft); color: var(--ibk-brand-text); font-weight: 600; }
    .spb-cs-option:disabled { opacity: 0.45; cursor: not-allowed; }
    .flatpickr-calendar { max-width: calc(100vw - 24px) !important; z-index: 2060 !important; }
    @media (max-width: 575.98px) {
      .flatpickr-calendar { width: 300px !important; font-size: 12.5px !important; }
      .flatpickr-days, .dayContainer { width: 100% !important; min-width: 0 !important; max-width: 100% !important; }
    }
    textarea.form-control-modern {
      height: auto !important;
      min-height: 52px;
    }
    .form-control-modern:focus,
    .form-select-modern:focus {
      border-color: #EA580C !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
      outline: none !important;
    }
    .form-control-modern::placeholder {
      color: var(--ibk-input-placeholder) !important;
    }

    .preview-kop-card {
      display: flex;
      align-items: center;
      gap: 14px;
      background: var(--ibk-surface-hover);
      border: 1px dashed var(--ibk-border);
      border-radius: 8px;
      padding: 10px 16px;
      height: 40px;
    }

    /* Table Styles */
    .invoice-table {
      width: 100% !important;
      border-collapse: separate !important;
      border-spacing: 0 !important;
      margin: 0 !important;
      background: transparent !important;
    }
    .invoice-table thead th {
      background: var(--ibk-th-bg) !important;
      color: var(--ibk-th-text) !important;
      font-size: 11.5px !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.05em !important;
      border-top: none !important;
      border-bottom: 1px solid var(--ibk-td-border) !important;
      padding: 12px 14px !important;
      vertical-align: middle;
      white-space: nowrap;
    }
    .invoice-table tbody td {
      border-bottom: 1px solid var(--ibk-td-border) !important;
      padding: 12px 14px !important;
      vertical-align: top;
      background-color: transparent !important;
      color: var(--ibk-text) !important;
    }
    .invoice-table tbody tr:hover td {
      background-color: var(--ibk-surface-hover) !important;
    }

    .btn-row-delete,
    .product-removal .btn {
      width: 34px !important;
      height: 34px !important;
      background: transparent !important;
      border: 1px solid var(--ibk-border) !important;
      color: var(--ibk-danger) !important;
      border-radius: 6px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: all 0.15s ease !important;
      cursor: pointer !important;
      padding: 0 !important;
    }
    .btn-row-delete:hover,
    .product-removal .btn:hover {
      background: var(--ibk-danger-soft) !important;
      border-color: var(--ibk-danger-border) !important;
      color: var(--ibk-danger) !important;
    }
    .input-step { border: none !important; background: transparent !important; padding: 0 !important; box-shadow: none !important; }
    input[type=number]::-webkit-outer-spin-button,
    input[type=number]::-webkit-inner-spin-button {
      -webkit-appearance: none !important;
      margin: 0 !important;
    }
    input[type=number] {
      -moz-appearance: textfield !important;
    }
    .receiver-mode-toggle {
      display: inline-flex;
      gap: 4px;
      background: var(--ibk-surface-hover);
      border: 1px solid var(--ibk-border);
      border-radius: 7px;
      padding: 2px;
    }
    .receiver-mode-btn {
      border: none;
      background: transparent;
      color: var(--ibk-text-muted);
      font-size: 11px;
      font-weight: 600;
      padding: 3px 9px;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .receiver-mode-btn.active {
      background: #EA580C;
      color: #FFFFFF;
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
              <i class="ri-edit-line"></i>
              <span>Edit SPB #{{ $spb->id }}</span>
            </h1>
            <div class="ibk-page-subtitle">Perbarui data surat pengantar pengiriman barang dan rincian item barang</div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <a href="{{ url('daftar-spb') }}" class="ibk-btn-back" title="Kembali ke Daftar SPB">
              <i class="ri-arrow-left-line"></i>
              <span>Daftar SPB</span>
            </a>
            <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
              <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
              <span id="theme-toggle-text">Mode Terang</span>
            </button>
          </div>
        </div>

        @if(Session::has('error'))
          <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: var(--ibk-danger-soft); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger); border-radius: 8px;">
            <i class="ri-error-warning-fill fs-20 me-2 text-danger"></i>
            <div class="flex-grow-1 fs-13">SPB Gagal diperbarui. Silakan periksa kembali input Anda.</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: var(--ibk-danger-soft); border: 1px solid var(--ibk-danger-border); color: var(--ibk-danger); border-radius: 8px;">
            <i class="ri-error-warning-fill fs-20 me-2 text-danger"></i>
            <div class="flex-grow-1 fs-13">
              <strong>Validasi Gagal:</strong>
              <ul class="mb-0 mt-1 ps-3">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        @endif

        <form method="POST" action="{{ url('update-spb/'.$spb->id) }}" class="needs-validation" id="spb_form">
          @csrf
          @method('put')

          {{-- Card 1: Informasi Pengantar & Customer --}}
          <div class="ibk-form-card">
            <div class="ibk-form-header">
              <h5 class="ibk-form-title">
                <i class="ri-file-text-line"></i>
                <span>Informasi Surat Pengantar Barang</span>
              </h5>
            </div>
            <div class="p-4">
              <input type="hidden" name="namaSpb" value="{{ old('namaSpb', $spb->nama_spb) }}">
              <div class="row g-3">
                {{-- Input Nama Penerima (Manual, Opsional) --}}
                @php
                  $currentReceiver = old('customer', $spb->customer ?? $spb->nama_customer ?? '');
                @endphp
                <div class="col-md-6">
                  <label for="customer" class="form-label-custom">Nama Penerima</label>
                  <input class="form-control form-control-modern @error('customer') is-invalid @enderror" type="text" name="customer" id="customer"
                    placeholder="Nama penerima" value="{{ $currentReceiver }}">
                  @error('customer')
                    <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Input Nama Perusahaan --}}
                <div class="col-md-6">
                  <label for="usaha" class="form-label-custom">Nama Perusahaan <span class="required-star">*</span></label>
                  <input class="form-control form-control-modern @error('perusahaan') is-invalid @enderror" type="text" name="perusahaan" id="usaha" list="usaha_list"
                    placeholder="Nama instansi / perusahaan customer" value="{{ old('perusahaan', $spb->perusahaan) }}" required aria-required="true">
                  <datalist id="usaha_list">
                    @foreach ($perusahaan as $usaha_item)
                      <option value="{{ $usaha_item }}">
                    @endforeach
                  </datalist>
                  @error('perusahaan')
                    <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Input Nomor Telepon --}}
                <div class="col-md-6">
                  <label for="phone-number" class="form-label-custom">Nomor Telepon <span class="required-star">*</span></label>
                  <input type="text" value="{{ old('no_telp', $spb->nomor_telepon) }}" name="no_telp" class="form-control form-control-modern num @error('no_telp') is-invalid @enderror"
                    placeholder="08xx xxxx xxxx" id="phone-number" required aria-required="true">
                  @error('no_telp')
                    <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Input Tanggal SPB --}}
                <div class="col-md-6">
                  <label for="tanggal_spb" class="form-label-custom">Tanggal SPB <span class="required-star">*</span></label>
                  <input type="date" value="{{ old('tanggal_spb', $spb->tanggal_spb_input) }}" name="tanggal_spb" id="tanggal_spb" class="form-control form-control-modern @error('tanggal_spb') is-invalid @enderror"
                    required aria-required="true">
                  @error('tanggal_spb')
                    <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>
          </div>

          {{-- Card 2: Rincian Barang yang Diantar --}}
          <div class="ibk-form-card">
            <div class="ibk-form-header">
              <h5 class="ibk-form-title">
                <i class="ri-truck-line"></i>
                <span>Rincian Barang yang Diantar</span>
              </h5>
              <button type="button" class="ibk-btn-primary" onclick="new_link()" aria-label="Tambah Item Barang">
                <i class="ri-add-line fs-16" aria-hidden="true"></i>
                <span>Tambah Item</span>
              </button>
            </div>
            <div class="p-4">
              <div class="table-responsive">
                <table class="table invoice-table" aria-label="Tabel Rincian Item SPB">
                  <thead>
                    <tr>
                      <th scope="col" style="width: 50px;" class="text-center">#</th>
                      <th scope="col" style="min-width: 260px;">Item & Deskripsi <span class="required-star">*</span></th>
                      <th scope="col" style="min-width: 128px;">Satuan <span class="required-star">*</span></th>
                      <th scope="col" style="min-width: 96px;" class="text-center">Quantity <span class="required-star">*</span></th>
                      <th scope="col" style="min-width: 200px;">Keterangan</th>
                      <th scope="col" style="width: 70px;" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="newlink">
                    @foreach ($brg_spb as $index => $brg)
                      @foreach ($barangs[$index] as $item)
                        <tr id="{{ $index + 1 }}" class="product">
                          <th scope="row" class="product-id text-center num fw-medium" style="color: var(--ibk-text-muted);">{{ $index + 1 }}</th>
                          <td class="text-start">
                            <div class="mb-2">
                              <select class="form-select form-select-modern @error('barang_id.' . $index) is-invalid @enderror" name="barang_id[]" required aria-label="Pilih Item Kategori">
                                <option value="{{ $item->id }}" selected>{{ $item->nama_kategori }}</option>
                                @foreach ($kategori_brg as $items)
                                  @if ($item->id != $items->id)
                                    <option value="{{ $items->id }}">{{ $items->nama_kategori ?: $items->jenis_barang }}</option>
                                  @endif
                                @endforeach
                              </select>
                            </div>
                            <textarea class="form-control form-control-modern @error('deskripsi_item.' . $index) is-invalid @enderror"
                              name="deskripsi_item[]" rows="2" placeholder="Tuliskan spesifikasi / deskripsi item..." required aria-label="Deskripsi item barang">{{ $brg->deskripsi }}</textarea>
                          </td>
                          <td>
                            <select class="form-select form-select-modern @error('satuan.' . $index) is-invalid @enderror" name="satuan[]" required aria-label="Pilih Satuan">
                              <option disabled value="">Pilih</option>
                              <option value="Set" {{ $brg->satuan == 'Set' ? 'selected' : '' }}>Set</option>
                              <option value="Pcs" {{ $brg->satuan == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                              <option value="Kotak" {{ $brg->satuan == 'Kotak' ? 'selected' : '' }}>Kotak</option>
                              <option value="Blok" {{ $brg->satuan == 'Blok' ? 'selected' : '' }}>Blok</option>
                              <option value="Lbr" {{ $brg->satuan == 'Lbr' ? 'selected' : '' }}>Lbr</option>
                            </select>
                          </td>
                          <td class="text-center" style="width: 100px;">
                            <input type="number" class="form-control form-control-modern text-center num @error('qty.' . $index) is-invalid @enderror"
                              name="qty[]" value="{{ $brg->qty }}" min="1" step="1" required aria-label="Kuantitas barang" style="max-width: 80px; margin: 0 auto;">
                          </td>
                          <td>
                            <textarea class="form-control form-control-modern @error('keterangan.' . $index) is-invalid @enderror"
                              name="keterangan[]" rows="2" placeholder="Catatan / keterangan tambahan...">{{ $brg->keterangan }}</textarea>
                          </td>
                          <td class="product-removal text-center">
                            <button type="button" class="btn-row-delete" aria-label="Hapus baris item" title="Hapus baris">
                              <i class="ri-delete-bin-line fs-16" aria-hidden="true"></i>
                            </button>
                          </td>
                        </tr>
                      @endforeach
                    @endforeach
                  </tbody>
                </table>
              </div>

              <div class="d-flex align-items-center justify-content-end gap-3 mt-4 pt-3" style="border-top: 1px solid var(--ibk-border) !important;">
                <a href="{{ url('daftar-spb') }}" class="ibk-btn-cancel">
                  <i class="ri-close-line fs-16" aria-hidden="true"></i>
                  <span>Batal</span>
                </a>
                <button type="submit" id="simpan" class="ibk-btn-primary">
                  <i class="ri-save-line fs-16" aria-hidden="true"></i>
                  <span>Simpan Perubahan</span>
                </button>
              </div>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
@endsection

@section('plugins')
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="{{ asset('libs/cleave.js/cleave.min.js') }}"></script>
  <script src="{{ asset('js/halaman/spb.js') }}?v=20261215"></script>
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
      var activePortal = null;
      var activeTrigger = null;

      function closePortal() {
        if (activePortal && activePortal.parentNode) activePortal.parentNode.removeChild(activePortal);
        if (activeTrigger) activeTrigger.classList.remove('is-open');
        activePortal = null;
        activeTrigger = null;
      }

      function enhanceSpbSelects(root) {
        (root || document).querySelectorAll('#newlink select:not(.spb-cs-native):not([data-choices])').forEach(function (sel) {
          var wrap = document.createElement('div');
          wrap.className = 'spb-cs-wrap';
          sel.parentNode.insertBefore(wrap, sel);
          wrap.appendChild(sel);
          sel.classList.add('spb-cs-native');
          sel.setAttribute('tabindex', '-1');

          var trigger = document.createElement('button');
          trigger.type = 'button';
          trigger.className = 'spb-cs-trigger';
          var labelSpan = document.createElement('span');
          labelSpan.className = 'spb-cs-label';
          var arrow = document.createElement('i');
          arrow.className = 'ri-arrow-down-s-line spb-cs-arrow';
          trigger.appendChild(labelSpan);
          trigger.appendChild(arrow);
          wrap.appendChild(trigger);

          function syncLabel() {
            var opt = sel.options[sel.selectedIndex];
            labelSpan.textContent = opt ? opt.textContent.trim() : 'Pilih';
          }
          syncLabel();
          sel.addEventListener('change', syncLabel);

          trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (activeTrigger === trigger) { closePortal(); return; }
            closePortal();

            var portal = document.createElement('div');
            portal.className = 'spb-cs-portal is-open';
            Array.from(sel.options).forEach(function (opt) {
              var btn = document.createElement('button');
              btn.type = 'button';
              btn.className = 'spb-cs-option' + (opt.value === sel.value ? ' is-selected' : '');
              btn.textContent = opt.textContent.trim();
              if (opt.disabled) btn.disabled = true;
              btn.addEventListener('click', function (ev) {
                ev.preventDefault();
                ev.stopPropagation();
                if (opt.disabled) return;
                sel.value = opt.value;
                sel.dispatchEvent(new Event('change', { bubbles: true }));
                syncLabel();
                closePortal();
              });
              portal.appendChild(btn);
            });
            document.body.appendChild(portal);

            var rect = trigger.getBoundingClientRect();
            var w = Math.max(rect.width, 160);
            portal.style.width = Math.min(w, window.innerWidth - 20) + 'px';
            portal.style.left = Math.max(10, Math.min(rect.left, window.innerWidth - Math.min(w, window.innerWidth - 20) - 10)) + 'px';
            var spaceBelow = window.innerHeight - rect.bottom;
            var ph = portal.offsetHeight || 180;
            if (spaceBelow < ph + 12 && rect.top > ph + 12) {
              portal.style.top = (rect.top - ph - 5) + 'px';
            } else {
              portal.style.top = (rect.bottom + 5) + 'px';
            }
            trigger.classList.add('is-open');
            activePortal = portal;
            activeTrigger = trigger;
          });
        });
      }

      document.addEventListener('click', closePortal);
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePortal(); });
      window.addEventListener('scroll', closePortal, true);
      window.addEventListener('resize', closePortal);

      $(document).ready(function () {
        initPageTheme();
        if (typeof flatpickr !== 'undefined') {
          flatpickr('#tanggal_spb', {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd/m/Y',
            altInputClass: 'form-control form-control-modern',
            disableMobile: true,
            position: 'auto center'
          });
        }
        enhanceSpbSelects(document);
        var tbody = document.getElementById('newlink');
        if (tbody && typeof MutationObserver !== 'undefined') {
          new MutationObserver(function () { enhanceSpbSelects(tbody); }).observe(tbody, { childList: true });
        }
      });
    })();
  </script>
@endsection
