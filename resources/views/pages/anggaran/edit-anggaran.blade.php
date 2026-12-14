@extends('layout.template')

@section('head')
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --ibk-bg: #0C0A09;
      --ibk-surface: #14110F;
      --ibk-surface-soft: #1A1613;
      --ibk-border: rgba(255, 255, 255, 0.08);
      --ibk-text: #FAFAFA;
      --ibk-text-muted: #A1A1AA;
      --ibk-brand: #F59E0B;
      --ibk-brand-btn: #EA580C;
      --ibk-brand-btn-hover: #C2410C;
      --ibk-brand-soft: rgba(234, 88, 12, 0.14);
      --ibk-brand-border: rgba(234, 88, 12, 0.30);
      --ibk-danger-soft: rgba(239, 68, 68, 0.14);
      --ibk-danger-border: rgba(239, 68, 68, 0.35);
      --ibk-danger-text: #F87171;
      --ibk-input-bg: rgba(255, 255, 255, 0.04);
      --ibk-input-border: rgba(255, 255, 255, 0.12);
      --ibk-input-prefix: rgba(255, 255, 255, 0.07);
      --ibk-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
    }

    body.theme-light,
    html.theme-light,
    html[data-layout-mode="light"] {
      --ibk-bg: #F7F6F2;
      --ibk-surface: #FFFFFF;
      --ibk-surface-soft: #FAF7F2;
      --ibk-border: #EAE4DC;
      --ibk-text: #0F172A;
      --ibk-text-muted: #64748B;
      --ibk-brand: #EA580C;
      --ibk-brand-btn: #EA580C;
      --ibk-brand-btn-hover: #C2410C;
      --ibk-brand-soft: #FFF7ED;
      --ibk-brand-border: #FED7AA;
      --ibk-danger-soft: #FEF2F2;
      --ibk-danger-border: #FECACA;
      --ibk-danger-text: #DC2626;
      --ibk-input-bg: #FFFFFF;
      --ibk-input-border: #DDD6CE;
      --ibk-input-prefix: #F3EFE6;
      --ibk-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
    }

    .budget-form-wrap {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
      color: var(--ibk-text);
      padding-bottom: 48px;
    }

    .ibk-page-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 24px;
    }
    .ibk-page-title h1 {
      font-size: 20px;
      font-weight: 700;
      color: var(--ibk-text) !important;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 10px;
      letter-spacing: -0.015em;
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

    .ibk-btn-back,
    .ref-theme-toggle {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      height: 38px;
      padding: 0 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      color: var(--ibk-text);
      text-decoration: none !important;
      cursor: pointer;
      transition: all 150ms ease;
    }
    .ibk-btn-back:hover,
    .ref-theme-toggle:hover {
      background: var(--ibk-surface-soft);
      border-color: var(--ibk-brand-border);
      color: var(--ibk-brand);
    }

    .ibk-section-card {
      background: var(--ibk-surface);
      border: 1px solid var(--ibk-border);
      border-radius: 12px;
      box-shadow: var(--ibk-shadow);
      overflow: hidden;
    }
    .ibk-card-header {
      background: var(--ibk-surface-soft);
      border-bottom: 1px solid var(--ibk-border);
      padding: 18px 22px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .ibk-header-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: var(--ibk-brand-soft);
      border: 1px solid var(--ibk-brand-border);
      color: var(--ibk-brand);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    .ibk-card-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--ibk-text);
      margin: 0;
    }
    .ibk-card-subtitle {
      font-size: 12.5px;
      color: var(--ibk-text-muted);
      margin-top: 2px;
      display: block;
    }

    .ibk-label {
      font-size: 13px;
      font-weight: 600;
      color: var(--ibk-text);
      margin-bottom: 7px;
      display: block;
    }
    .ibk-label .required-star {
      color: #EF4444;
    }
    .ibk-input {
      background-color: var(--ibk-input-bg) !important;
      border: 1px solid var(--ibk-input-border) !important;
      color: var(--ibk-text) !important;
      border-radius: 8px !important;
      padding: 9px 14px !important;
      font-size: 13.5px !important;
      height: 42px !important;
      transition: border-color 150ms ease, box-shadow 150ms ease;
    }
    .ibk-input::placeholder {
      color: var(--ibk-text-muted) !important;
      opacity: 0.7;
    }
    .ibk-input:focus {
      border-color: var(--ibk-brand-btn) !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.16) !important;
      outline: none;
    }
    .ibk-prefix {
      background-color: var(--ibk-input-prefix) !important;
      border: 1px solid var(--ibk-input-border) !important;
      border-right: none !important;
      color: var(--ibk-text-muted) !important;
      font-weight: 700 !important;
      font-size: 13px !important;
      border-radius: 8px 0 0 8px !important;
    }
    .ibk-input.has-prefix {
      border-left: none !important;
      border-radius: 0 8px 8px 0 !important;
    }

    .ibk-btn-primary {
      background: var(--ibk-brand-btn) !important;
      border: 1px solid var(--ibk-brand-btn) !important;
      color: #FFFFFF !important;
      font-weight: 600 !important;
      font-size: 13.5px !important;
      border-radius: 8px !important;
      height: 40px !important;
      padding: 0 20px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 7px !important;
      cursor: pointer;
      transition: all 150ms ease !important;
      box-shadow: 0 1px 3px rgba(234, 88, 12, 0.25) !important;
    }
    .ibk-btn-primary:hover {
      background: var(--ibk-brand-btn-hover) !important;
      border-color: var(--ibk-brand-btn-hover) !important;
      transform: translateY(-1px);
    }
    .ibk-btn-danger {
      background: var(--ibk-danger-soft) !important;
      border: 1px solid var(--ibk-danger-border) !important;
      color: var(--ibk-danger-text) !important;
      font-weight: 600 !important;
      font-size: 13.5px !important;
      border-radius: 8px !important;
      height: 40px !important;
      padding: 0 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 7px !important;
      cursor: pointer;
      transition: all 150ms ease !important;
    }
    .ibk-btn-danger:hover {
      background: #EF4444 !important;
      border-color: #DC2626 !important;
      color: #FFFFFF !important;
    }
    .ibk-btn-cancel {
      background: var(--ibk-surface-soft) !important;
      border: 1px solid var(--ibk-border) !important;
      color: var(--ibk-text-muted) !important;
      font-weight: 600 !important;
      font-size: 13.5px !important;
      border-radius: 8px !important;
      height: 40px !important;
      padding: 0 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      text-decoration: none !important;
      transition: all 150ms ease !important;
    }
    .ibk-btn-cancel:hover {
      color: var(--ibk-text) !important;
      border-color: var(--ibk-brand-border) !important;
    }
    .ibk-actions-bar {
      border-top: 1px solid var(--ibk-border);
      padding-top: 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .ibk-modal-content {
      background: var(--ibk-surface) !important;
      border: 1px solid var(--ibk-border) !important;
      color: var(--ibk-text) !important;
      border-radius: 12px !important;
    }
    .error-help-block {
      color: #EF4444 !important;
      font-size: 12px;
      margin-top: 5px;
      display: block;
    }
  </style>
@endsection

@section('content')

<!-- Delete Confirmation Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="deleteModal" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content ibk-modal-content">
      <div class="modal-body text-center p-4 p-md-5">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background: var(--ibk-danger-soft); color: var(--ibk-danger-text);">
          <i class="ri-delete-bin-6-line fs-24"></i>
        </div>
        <h4 class="mb-2 fw-bold" style="color: var(--ibk-text);">Hapus Anggaran?</h4>
        <p class="fs-13 mb-4" style="color: var(--ibk-text-muted);">Apakah Anda yakin ingin menghapus <strong>"{{ $budget->nama_budget }}"</strong>? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="hstack gap-2 justify-content-center">
          <button type="button" class="ibk-btn-cancel" data-bs-dismiss="modal">Batal</button>
          <form id="deleteForm" action="{{ route('budget.delete', ['id' => $budget->id]) }}" method="POST" class="m-0">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger px-4" style="height: 40px; border-radius: 8px; font-weight: 600;">
              <i class="las la-trash-alt fs-15 me-1 align-middle"></i>
              Ya, Hapus
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="page-content">
  <div class="container-fluid">
    <div class="budget-form-wrap">

      <!-- Page Header -->
      <div class="ibk-page-header">
        <div class="ibk-page-title">
          <h1>
            <i class="ri-edit-line"></i>
            <span>Edit Anggaran</span>
          </h1>
          <div class="ibk-page-subtitle">Perbarui rincian plafon anggaran dan tanggal periode berlaku</div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <a href="{{ route('budget.list') }}" class="ibk-btn-back">
            <i class="ri-arrow-left-line"></i>
            <span>Daftar Anggaran</span>
          </a>
          <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan">
            <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
            <span id="theme-toggle-text">Mode Terang</span>
          </button>
        </div>
      </div>

      <!-- Main Form Card -->
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
          <div class="ibk-section-card">
            <div class="ibk-card-header">
              <div class="ibk-header-icon">
                <i class="las la-edit"></i>
              </div>
              <div>
                <h5 class="ibk-card-title">Edit Anggaran: {{ $budget->nama_budget }}</h5>
                <span class="ibk-card-subtitle">ID Anggaran #{{ $budget->id }}</span>
              </div>
            </div>

            <div class="card-body p-4">
              <form action="{{ route('budget.update', ['id' => $budget->id]) }}" class="needs-validation" novalidate method="POST">
                @csrf
                @method('put')

                <!-- Nama Anggaran -->
                <div class="mb-3">
                  <label class="ibk-label" for="nama_anggaran">
                    Nama Anggaran <span class="required-star">*</span>
                  </label>
                  <input type="text" id="nama_anggaran" name="nama_anggaran" class="form-control ibk-input" placeholder="Nama Anggaran" value="{{ old('nama_anggaran', $budget->nama_budget) }}" required>
                  @error('nama_anggaran')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>

                <!-- Nominal & Tanggal -->
                <div class="row g-3 mb-4">
                  <div class="col-md-6">
                    <label class="ibk-label" for="cleave-numeral">
                      Nominal Anggaran (Rp) <span class="required-star">*</span>
                    </label>
                    <div class="input-group">
                      <span class="input-group-text ibk-prefix">Rp</span>
                      <input id="cleave-numeral" name="anggaran" type="text" class="form-control ibk-input has-prefix" placeholder="0" value="{{ old('anggaran', $budget->anggaran) }}" required>
                    </div>
                    @error('anggaran')
                      <span class="error-help-block">{{ $message }}</span>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <label for="dateInput" class="ibk-label">
                      Tanggal Berlaku <span class="required-star">*</span>
                    </label>
                    <input type="date" name="tanggal" class="form-control ibk-input" data-provider="flatpickr" id="dateInput" placeholder="YYYY-MM-DD" value="{{ old('tanggal', $budget->tanggal) }}" required>
                    @error('tanggal')
                      <span class="error-help-block">{{ $message }}</span>
                    @enderror
                  </div>
                </div>

                <!-- Actions Strip -->
                <div class="ibk-actions-bar">
                  <button type="button" data-bs-toggle="modal" data-bs-target="#deleteModal" class="ibk-btn-danger">
                    <i class="ri-delete-bin-6-line fs-15"></i>
                    <span>Hapus Anggaran</span>
                  </button>

                  <div class="d-flex align-items-center gap-2 ms-auto">
                    <a href="{{ route('budget.list') }}" class="ibk-btn-cancel">
                      <i class="las la-arrow-left fs-15"></i>
                      <span>Batal</span>
                    </a>
                    <button type="submit" id="simpan" class="ibk-btn-primary">
                      <i class="ri-save-3-line fs-15"></i>
                      <span>Simpan Perubahan</span>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
{!! JsValidator::formRequest('App\Http\Requests\BudgetRequest') !!}
@endsection

@section('plugins')
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
<script src="{{ asset('libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('libs/cleave.js/cleave.min.js') }}"></script>
<script src="{{ asset('js/halaman/form-masks.js') }}"></script>
@endsection
