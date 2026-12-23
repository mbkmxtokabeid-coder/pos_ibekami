@extends('layout.template')

@section('head')
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    /* ==========================================================================
       IBEKAMI POS — EDIT KARYAWAN (LIGHT & DARK MODE HARMONIOUS)
       ========================================================================== */
    :root {
      --eu-card-bg: #FFFFFF;
      --eu-card-header-bg: #FAFAFA;
      --eu-border: #E2E8F0;
      --eu-text: #0F172A;
      --eu-text-muted: #64748B;
      --eu-input-bg: #FFFFFF;
      --eu-input-border: #CBD5E1;
      --eu-input-focus-bg: #FFFFFF;
      --eu-sig-bg: #F8FAFC;
      --eu-sig-preview-bg: #FFFFFF;
      --eu-btn-cancel-bg: #FFFFFF;
      --eu-btn-cancel-hover: #F1F5F9;
      --eu-btn-cancel-text: #475569;
      --eu-brand: #EA580C;
      --eu-brand-hover: #C2410C;
      --eu-brand-soft: #FFF7ED;
      --eu-brand-border: #FED7AA;
    }

    html.theme-dark,
    html[data-layout-mode="dark"],
    body.theme-dark {
      --eu-card-bg: #14110F;
      --eu-card-header-bg: #1B1714;
      --eu-border: rgba(255, 255, 255, 0.09);
      --eu-text: #FAFAFA;
      --eu-text-muted: #A1A1AA;
      --eu-input-bg: #1C1917;
      --eu-input-border: rgba(255, 255, 255, 0.14);
      --eu-input-focus-bg: #231F1C;
      --eu-sig-bg: rgba(255, 255, 255, 0.03);
      --eu-sig-preview-bg: #1C1917;
      --eu-btn-cancel-bg: #1C1917;
      --eu-btn-cancel-hover: #292524;
      --eu-btn-cancel-text: #D6D3D1;
      --eu-brand: #F59E0B;
      --eu-brand-hover: #D97706;
      --eu-brand-soft: rgba(245, 158, 11, 0.14);
      --eu-brand-border: rgba(245, 158, 11, 0.35);
    }

    .eu-page-wrap {
      padding-top: 8px;
      padding-bottom: 36px;
    }

    .eu-page-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px 16px;
      margin-bottom: 20px;
    }
    .eu-page-title {
      font-size: 21px;
      font-weight: 800;
      color: var(--eu-text);
      margin: 0;
      letter-spacing: -0.02em;
    }
    .eu-page-sub {
      font-size: 13px;
      color: var(--eu-text-muted);
      margin-top: 2px;
    }
    .eu-breadcrumb {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 12.5px;
      color: var(--eu-text-muted);
      margin: 0;
      padding: 0;
      list-style: none;
    }
    .eu-breadcrumb a {
      color: var(--eu-text-muted);
      text-decoration: none;
      font-weight: 500;
    }
    .eu-breadcrumb a:hover {
      color: var(--eu-brand);
    }
    .eu-breadcrumb .active {
      color: var(--eu-text);
      font-weight: 600;
    }

    .eu-card {
      background: var(--eu-card-bg);
      border: 1px solid var(--eu-border);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
      overflow: hidden;
    }
    .eu-card-header {
      background: var(--eu-card-header-bg);
      border-bottom: 1px solid var(--eu-border);
      padding: 18px 24px;
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .eu-header-icon {
      width: 42px;
      height: 42px;
      border-radius: 11px;
      background: var(--eu-brand-soft);
      border: 1px solid var(--eu-brand-border);
      color: var(--eu-brand);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    .eu-card-title {
      font-size: 16px;
      font-weight: 700;
      color: var(--eu-text);
      margin: 0;
    }
    .eu-card-subtitle {
      font-size: 12.5px;
      color: var(--eu-text-muted);
      margin-top: 2px;
      display: block;
    }
    .eu-card-body {
      padding: 24px;
    }

    .eu-label {
      font-size: 13px;
      font-weight: 600;
      color: var(--eu-text);
      margin-bottom: 7px;
      display: block;
    }
    .eu-label .required-star {
      color: #EF4444;
    }

    .eu-card .form-control,
    .eu-card .form-select {
      background-color: var(--eu-input-bg) !important;
      border: 1px solid var(--eu-input-border) !important;
      color: var(--eu-text) !important;
      border-radius: 10px !important;
      padding: 9px 14px !important;
      font-size: 13.5px !important;
      min-height: 42px;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .eu-card .form-control::placeholder {
      color: var(--eu-text-muted) !important;
      opacity: 0.75;
    }
    .eu-card .form-control:focus,
    .eu-card .form-select:focus {
      border-color: var(--eu-brand) !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.14) !important;
      background-color: var(--eu-input-focus-bg) !important;
      color: var(--eu-text) !important;
    }
    .eu-card input[type="file"].form-control {
      padding: 7px 10px !important;
      min-height: 42px;
      line-height: 1.5;
    }
    .eu-card input[type="file"].form-control::file-selector-button {
      background: var(--eu-brand-soft);
      color: var(--eu-brand);
      border: 1px solid var(--eu-brand-border);
      border-radius: 7px;
      padding: 4px 12px;
      margin-right: 12px;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .eu-card input[type="file"].form-control::file-selector-button:hover {
      background: var(--eu-brand);
      color: #FFFFFF;
    }

    .auth-pass-inputgroup {
      position: relative;
    }
    .auth-pass-inputgroup .form-control {
      padding-right: 40px !important;
    }
    .auth-pass-inputgroup .password-addon {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--eu-text-muted);
      cursor: pointer;
      padding: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      z-index: 5;
    }
    .auth-pass-inputgroup .password-addon:hover {
      color: var(--eu-brand);
    }

    /* Digital Signature Box */
    .eu-sig-box {
      background: var(--eu-sig-bg);
      border: 1.5px dashed var(--eu-input-border);
      border-radius: 12px;
      padding: 18px;
      margin-bottom: 24px;
    }
    .eu-sig-badge {
      background: var(--eu-brand-soft);
      color: var(--eu-brand);
      border: 1px solid var(--eu-brand-border);
      font-size: 11px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 999px;
      white-space: nowrap;
    }
    .eu-sig-preview {
      background: var(--eu-sig-preview-bg);
      border: 1px solid var(--eu-border);
      border-radius: 10px;
      padding: 12px;
      min-height: 94px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    /* Action Buttons */
    .eu-footer-actions {
      padding-top: 18px;
      border-top: 1px solid var(--eu-border);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-end;
      gap: 10px;
    }
    .btn-eu-primary {
      background: #EA580C;
      border: 1px solid #EA580C;
      color: #FFFFFF !important;
      font-weight: 600;
      font-size: 13.5px;
      border-radius: 10px;
      height: 42px;
      padding: 0 22px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.15s ease;
      box-shadow: 0 2px 8px rgba(234, 88, 12, 0.25);
    }
    .btn-eu-primary:hover {
      background: #C2410C;
      border-color: #C2410C;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(234, 88, 12, 0.32);
    }
    .btn-eu-cancel {
      background: var(--eu-btn-cancel-bg);
      border: 1px solid var(--eu-input-border);
      color: var(--eu-btn-cancel-text) !important;
      font-weight: 600;
      font-size: 13.5px;
      border-radius: 10px;
      height: 42px;
      padding: 0 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none !important;
      transition: all 0.15s ease;
    }
    .btn-eu-cancel:hover {
      background: var(--eu-btn-cancel-hover);
      color: var(--eu-text) !important;
    }

    .error-help-block {
      color: #EF4444 !important;
      font-size: 12px;
      margin-top: 5px;
      display: block;
    }

    @media (max-width: 575.98px) {
      .eu-card-header { padding: 14px 16px; }
      .eu-card-body { padding: 18px 16px; }
      .eu-footer-actions {
        flex-direction: column-reverse;
        align-items: stretch;
      }
      .btn-eu-primary, .btn-eu-cancel { width: 100%; }
    }
  </style>
@endsection

@section('content')
<div class="page-content">
  <div class="container-fluid eu-page-wrap">

    <!-- Page Header & Breadcrumb -->
    <div class="row justify-content-center">
      <div class="col-lg-8 col-xl-7">
        <div class="eu-page-header">
          <div>
            <h4 class="eu-page-title">Edit Karyawan</h4>
            <div class="eu-page-sub">Perbarui informasi profil, nomor kontak, hak akses, atau tanda tangan staf.</div>
          </div>
          <ol class="eu-breadcrumb">
            <li><a href="{{ route('user.index') }}">Karyawan</a></li>
            <li>/</li>
            <li class="active">Edit Karyawan</li>
          </ol>
        </div>

        <!-- Main Form Card -->
        <div class="eu-card">
          <div class="eu-card-header">
            <div class="eu-header-icon">
              <i class="las la-user-edit"></i>
            </div>
            <div>
              <h5 class="eu-card-title">{{ $user->nama }}</h5>
              <span class="eu-card-subtitle">ID Akun #{{ $user->id }} &bull; Role saat ini: <strong>{{ $user->role }}</strong></span>
            </div>
          </div>

          <div class="eu-card-body">
            <form method="POST" action="{{ route('user.update', $user->id) }}" class="needs-validation" enctype="multipart/form-data">
              @csrf
              @method('put')

              <!-- Nama & Email -->
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="eu-label">
                    Nama Lengkap <span class="required-star">*</span>
                  </label>
                  <input type="text" class="form-control" placeholder="Nama Lengkap Karyawan" name="namaKaryawan" value="{{ old('namaKaryawan', $user->nama) }}" required>
                  @error('namaKaryawan')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label class="eu-label">
                    Email Karyawan <span class="required-star">*</span>
                  </label>
                  <input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email', $user->email) }}" required autocomplete="off">
                  @error('email')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <!-- Password & Ulangi Password -->
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="eu-label">
                    Password Baru <span style="color: var(--eu-text-muted); font-weight: 400; font-size: 12px;">(opsional)</span>
                  </label>
                  <div class="auth-pass-inputgroup">
                    <input type="password" class="form-control password-input" id="password-input" name="password" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                    <button class="password-addon" type="button" aria-label="Lihat Password">
                      <i class="las la-eye"></i>
                    </button>
                  </div>
                  @error('password')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label class="eu-label">Ulangi Password Baru</label>
                  <div class="auth-pass-inputgroup">
                    <input type="password" class="form-control password-input" name="re_password" placeholder="Ketik ulang password baru" autocomplete="new-password">
                    <button class="password-addon" type="button" aria-label="Lihat Password">
                      <i class="las la-eye"></i>
                    </button>
                  </div>
                  @error('re_password')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <!-- Nomor Telepon & Role -->
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label for="phone-number" class="eu-label">Nomor Telepon</label>
                  <input type="text" value="{{ old('no_telp', $user->nomor_telepon) }}" name="no_telp" class="form-control" placeholder="Contoh: 0812 3456 7890" id="phone-number">
                  @error('no_telp')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="role" class="eu-label">
                    Role / Hak Akses <span class="required-star">*</span>
                  </label>
                  <select name="role" class="form-select" id="role" required>
                    <option value="{{ $user->role }}" selected>{{ $user->role }} (Saat Ini)</option>
                    @foreach($roles as $role)
                      @if($role !== $user->role)
                        <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                          {{ $role }}
                        </option>
                      @endif
                    @endforeach
                  </select>
                  @error('role')
                    <span class="error-help-block">{{ $message }}</span>
                  @enderror
                </div>
              </div>

              <!-- Tanda Tangan Digital -->
              <div class="eu-sig-box">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                  <label class="eu-label mb-0 d-inline-flex align-items-center gap-1">
                    <i class="las la-signature fs-18" style="color: var(--eu-brand);"></i>
                    <span>Tanda Tangan Digital</span>
                  </label>
                  <span class="eu-sig-badge">Otomatis tampil saat Invoice Lunas</span>
                </div>
                <p class="mb-3" style="font-size: 12px; color: var(--eu-text-muted);">
                  Unggah gambar tanda tangan berlatar belakang transparan (format PNG direkomendasikan, maks. 2MB).
                </p>

                <div class="row align-items-center g-3">
                  <div class="col-sm-5">
                    <div class="eu-sig-preview">
                      @if($user->tanda_tangan_url)
                        <img src="{{ $user->tanda_tangan_url }}" id="preview-ttd" alt="Tanda Tangan {{ $user->nama }}" style="max-height: 70px; max-width: 160px; object-fit: contain;">
                        <span class="text-success fs-11 mt-1 d-block fw-semibold" id="status-ttd"><i class="las la-check-circle"></i> Tanda Tangan Tersimpan</span>
                      @else
                        <img src="" id="preview-ttd" alt="Preview TTD" style="max-height: 70px; max-width: 160px; object-fit: contain; display: none;">
                        <div id="no-ttd-placeholder" style="color: var(--eu-text-muted); font-size: 12px;">
                          <i class="las la-file-signature fs-26 d-block mb-1" style="opacity: 0.6;"></i>
                          <span>Belum ada tanda tangan</span>
                        </div>
                      @endif
                    </div>
                  </div>

                  <div class="col-sm-7">
                    <input type="file" class="form-control" name="tanda_tangan" id="input-tanda-tangan" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewTandaTangan(this)">
                    <span class="d-block mt-1" style="font-size: 11.5px; color: var(--eu-text-muted);">
                      Pilih file baru untuk mengganti tanda tangan saat ini.
                    </span>
                    @if($user->tanda_tangan)
                      <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="hapus_tanda_tangan" value="1" id="hapus_ttd">
                        <label class="form-check-label fs-12 text-danger" for="hapus_ttd">
                          Hapus tanda tangan digital saat ini
                        </label>
                      </div>
                    @endif
                    @error('tanda_tangan')
                      <span class="error-help-block">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="eu-footer-actions">
                <a href="{{ route('user.index') }}" class="btn-eu-cancel">
                  <i class="las la-arrow-left fs-16"></i>
                  <span>Batal</span>
                </a>
                <button type="submit" id="simpan" class="btn-eu-primary">
                  <i class="ri-save-3-line fs-16"></i>
                  <span>Simpan Perubahan</span>
                </button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
{!! JsValidator::formRequest('App\Http\Requests\UserRequest') !!}
@endsection

@section('plugins')
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
<script src="{{ asset('js/pages/password-addon.init.js') }}"></script>
<script>
function previewTandaTangan(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      $('#preview-ttd').attr('src', e.target.result).show();
      $('#no-ttd-placeholder').hide();
      if ($('#status-ttd').length) {
        $('#status-ttd').html('<i class="las la-file-upload"></i> File Baru Dipilih').removeClass('text-success').addClass('text-warning');
      }
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endsection
