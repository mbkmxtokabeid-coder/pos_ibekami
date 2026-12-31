@section('head')
<!-- dropzone css -->

<link rel="stylesheet" href="{{asset('libs/dropzone/dropzone.css')}}" type="text/css" />

<!-- Sweet Alert css-->
<link href="{{asset('libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  .error-help-block{
    color: #ca131e;
  }

  /* View Transition API Circular Reveal */
  ::view-transition-old(root),
  ::view-transition-new(root) {
      animation: none;
      mix-blend-mode: normal;
  }
  ::view-transition-old(root) {
      z-index: 1;
  }
  ::view-transition-new(root) {
      z-index: 999999;
  }

  /* Theme Toggle Button (Identik Dashboard) */
  .ref-theme-toggle {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 12.5px;
      font-weight: 600;
      font-family: inherit;
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.14);
      color: #F5EFE6;
      cursor: pointer;
      transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
      outline: none !important;
      text-decoration: none !important;
  }
  .ref-theme-toggle:hover {
      background: rgba(255, 255, 255, 0.12);
      transform: translateY(-1px);
      color: #FBBF24;
  }
  .ref-theme-toggle:active {
      transform: scale(0.96);
  }
  .ref-theme-toggle #theme-toggle-icon {
      display: inline-block;
      transition: transform 380ms cubic-bezier(0.34, 1.56, 0.64, 1), opacity 200ms ease;
  }
  .ref-theme-toggle.theme-switching #theme-toggle-icon {
      transform: rotate(180deg) scale(0.65);
      opacity: 0.2;
  }

  /* Theme Toggle (Light) */
  body.theme-light .ref-theme-toggle {
      background: #FFFFFF !important;
      border: 1px solid #CBD5E1 !important;
      color: #334155 !important;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
  }
  body.theme-light .ref-theme-toggle:hover {
      background: #FFF7ED !important;
      border-color: #FDBA74 !important;
      color: #C2410C !important;
  }

  /* Solid Dark & Light Canvas */
  html:not(.theme-light) body,
  html.theme-dark body {
      background-color: #0C0A09 !important;
      background-image: none !important;
      color: #FAFAFA !important;
  }
  html.theme-light body,
  body.theme-light {
      background-color: #F8FAFC !important;
      background-image: none !important;
      color: #0F172A !important;
  }

  #layout-wrapper, .main-content, .page-content {
      background-color: transparent !important;
  }

  /* Sembunyikan semua scrollbar bawaan (tetap bisa di-scroll dengan mousewheel / touch gesture) */
  *,
  *::before,
  *::after,
  html,
  body,
  #layout-wrapper,
  .main-content,
  .page-content,
  .card,
  .table-responsive,
  .choices__list {
      scrollbar-width: none !important;
      -ms-overflow-style: none !important;
  }
  *::-webkit-scrollbar,
  html::-webkit-scrollbar,
  body::-webkit-scrollbar,
  #layout-wrapper::-webkit-scrollbar,
  .main-content::-webkit-scrollbar,
  .page-content::-webkit-scrollbar,
  .card::-webkit-scrollbar,
  .table-responsive::-webkit-scrollbar,
  .choices__list::-webkit-scrollbar {
      width: 0 !important;
      height: 0 !important;
      display: none !important;
      background: transparent !important;
  }

  /* Choices.js Dropdown Styling (Warm Obsidian & Amber Highlight) */
  .choices {
      margin-bottom: 0 !important;
  }
  .choices__inner {
      background-color: rgba(18, 14, 10, 0.85) !important;
      border: 1px solid rgba(255, 255, 255, 0.12) !important;
      color: #FAFAFA !important;
      border-radius: 8px !important;
      font-size: 13.5px !important;
      min-height: 40px !important;
      padding: 4px 10px !important;
  }
  .is-focused .choices__inner,
  .is-open .choices__inner {
      border-color: rgba(245, 158, 11, 0.6) !important;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18) !important;
  }
  .choices__list--single {
      padding: 4px 16px 4px 4px !important;
      color: #FAFAFA !important;
  }
  .choices__list--single .choices__item {
      color: #FAFAFA !important;
  }
  .choices__list--dropdown,
  .choices__list[aria-expanded] {
      background: #181411 !important;
      border: 1px solid rgba(245, 158, 11, 0.35) !important;
      border-radius: 10px !important;
      box-shadow: 0 18px 45px rgba(0, 0, 0, 0.9), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
      padding: 6px !important;
      z-index: 99999 !important;
  }
  .choices__list--dropdown .choices__input {
      background: #14100D !important;
      border: 1px solid rgba(255, 255, 255, 0.14) !important;
      border-radius: 6px !important;
      color: #FAFAFA !important;
      padding: 8px 12px !important;
      margin-bottom: 6px !important;
      font-size: 13px !important;
  }
  .choices__list--dropdown .choices__input:focus {
      border-color: #F59E0B !important;
      box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.25) !important;
  }
  .choices__list--dropdown .choices__item--selectable {
      color: #F5EFE6 !important;
      border-radius: 6px !important;
      padding: 8px 12px !important;
      font-size: 13px !important;
      transition: all 0.15s ease !important;
  }
  .choices__list--dropdown .choices__item--selectable:hover,
  .choices__list--dropdown .choices__item--selectable.is-highlighted {
      background: linear-gradient(90deg, rgba(245, 158, 11, 0.22), rgba(234, 88, 12, 0.28)) !important;
      color: #F59E0B !important;
      font-weight: 600 !important;
  }
  .choices__placeholder {
      color: #78716C !important;
      opacity: 1 !important;
  }
  .choices.is-open {
      position: relative !important;
      z-index: 9999 !important;
  }
  .choices.is-flipped .choices__list--dropdown,
  .choices.is-flipped .choices__list[aria-expanded] {
      top: 100% !important;
      bottom: auto !important;
      margin-top: 4px !important;
      margin-bottom: 0 !important;
  }
  .choices__list--dropdown .choices__list,
  .choices__list[aria-expanded] .choices__list {
      max-height: 260px !important;
      overflow-y: auto !important;
  }
  .table-responsive:has(.choices.is-open),
  .card:has(.choices.is-open),
  .card-body:has(.choices.is-open) {
      overflow: visible !important;
  }

  /* Choices.js Light Mode */
  body.theme-light .choices__inner {
      background-color: #FFFFFF !important;
      border: 1px solid #CBD5E1 !important;
      color: #0F172A !important;
  }
  body.theme-light .is-focused .choices__inner,
  body.theme-light .is-open .choices__inner {
      border-color: #EA580C !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
  }
  body.theme-light .choices__list--single,
  body.theme-light .choices__list--single .choices__item {
      color: #0F172A !important;
  }
  body.theme-light .choices__list--dropdown,
  body.theme-light .choices__list[aria-expanded] {
      background: #FFFFFF !important;
      border: 1px solid #E2E8F0 !important;
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.12) !important;
  }
  body.theme-light .choices__list--dropdown .choices__input {
      background: #F8FAFC !important;
      border: 1px solid #CBD5E1 !important;
      color: #0F172A !important;
  }
  body.theme-light .choices__list--dropdown .choices__input:focus {
      border-color: #EA580C !important;
      box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15) !important;
  }
  body.theme-light .choices__list--dropdown .choices__item--selectable {
      color: #334155 !important;
  }
  body.theme-light .choices__list--dropdown .choices__item--selectable:hover,
  body.theme-light .choices__list--dropdown .choices__item--selectable.is-highlighted {
      background: #FFF7ED !important;
      color: #C2410C !important;
  }
  body.theme-light .choices__placeholder {
      color: #94A3B8 !important;
  }

  /* Page Title */
  .inv-page-title {
      color: #FAFAFA !important;
      font-weight: 700;
      letter-spacing: 0.5px;
      font-size: 18px;
      margin: 0;
  }
  body.theme-light .inv-page-title {
      color: #1E293B !important;
  }

  /* Main Card & Containers (Solid Dark & Light Surface) */
  .card {
      background: #14110F !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      border-radius: 14px !important;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35) !important;
  }
  body.theme-light .card {
      background-color: #FFFFFF !important;
      border: 1px solid #E2E8F0 !important;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
  }

  /* Form Labels */
  label, .col-form-label {
      color: #FAFAFA !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      letter-spacing: 0.2px;
  }
  body.theme-light label, body.theme-light .col-form-label {
      color: #1E293B !important;
  }

  /* Inputs & Form Controls (Warm Obsidian) */
  .form-control, .form-select, select.form-control {
      background-color: rgba(18, 14, 10, 0.85) !important;
      border: 1px solid rgba(255, 255, 255, 0.12) !important;
      color: #FAFAFA !important;
      border-radius: 8px !important;
      font-size: 13.5px !important;
      height: 40px !important;
      transition: all 0.15s ease-in-out !important;
  }
  .form-control:hover, .form-select:hover {
      border-color: rgba(245, 158, 11, 0.4) !important;
  }
  .form-control:focus, .form-select:focus {
      background-color: rgba(24, 18, 14, 0.96) !important;
      border-color: #F59E0B !important;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.28) !important;
      color: #FFFFFF !important;
      outline: none !important;
  }
  .form-control::placeholder {
      color: #71717A !important;
  }
  textarea.form-control {
      height: auto !important;
      min-height: 56px !important;
  }

  /* Inputs (Light Mode) */
  body.theme-light .form-control,
  body.theme-light .form-select,
  body.theme-light select.form-control {
      background-color: #FFFFFF !important;
      border: 1px solid #CBD5E1 !important;
      color: #0F172A !important;
  }
  body.theme-light .form-control:hover,
  body.theme-light .form-select:hover {
      border-color: #94A3B8 !important;
  }
  body.theme-light .form-control:focus,
  body.theme-light .form-select:focus {
      background-color: #FFFFFF !important;
      border-color: #EA580C !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2) !important;
      color: #0F172A !important;
  }
  body.theme-light .form-control::placeholder {
      color: #94A3B8 !important;
  }

  /* Select Options */
  select.form-control option, select.form-select option {
      background-color: #181411 !important;
      color: #FAFAFA !important;
  }
  select.form-control option:checked, select.form-select option:checked {
      background-color: #F59E0B !important;
      color: #1A0F05 !important;
  }

  /* Readonly Inputs - Warm Obsidian Glass */
  .form-control[readonly], .form-control:disabled {
      background-color: rgba(12, 10, 8, 0.88) !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      color: #D4D4D8 !important;
  }
  body.theme-light .form-control[readonly],
  body.theme-light .form-control:disabled {
      background-color: #F8FAFC !important;
      border: 1px solid #E2E8F0 !important;
      color: #475569 !important;
  }

  /* Readonly Invoice No — selaras dengan Tambah Invoice */
  #noInvoice, #invoicenoInput {
      font-family: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important;
      font-weight: 600 !important;
      color: #D4D4D8 !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      background-color: rgba(12, 10, 8, 0.88) !important;
  }
  body.theme-light #noInvoice, body.theme-light #invoicenoInput {
      color: #475569 !important;
      border: 1px solid #E2E8F0 !important;
      background-color: #F8FAFC !important;
  }

  /* Main Card, Controls, Logo, Material Box, & Action Buttons — selaras 100% dengan Tambah Invoice */
  .inv-main-card {
      background: #14110F !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      border-radius: 14px !important;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35) !important;
      overflow: hidden;
  }
  body.theme-light .inv-main-card {
      background: #FFFFFF !important;
      border: 1px solid #E2E8F0 !important;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
  }
  .inv-form-label {
      color: #FAFAFA !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      margin-bottom: 6px;
      letter-spacing: 0.2px;
  }
  .col-form-label.inv-form-label {
      margin-bottom: 0;
      padding-top: 8px;
      padding-bottom: 8px;
  }
  .inv-required-mark {
      color: #f87171 !important;
      font-weight: 700 !important;
      margin-left: 2px;
  }
  body.theme-light .inv-form-label {
      color: #1E293B !important;
  }
  .inv-dark-control {
      background-color: rgba(18, 14, 10, 0.85) !important;
      border: 1px solid rgba(255, 255, 255, 0.12) !important;
      color: #FAFAFA !important;
      border-radius: 8px !important;
      font-size: 13.5px !important;
      height: 40px !important;
      transition: all 0.15s ease-in-out !important;
  }
  .inv-dark-control:hover {
      border-color: rgba(245, 158, 11, 0.4) !important;
  }
  .inv-dark-control:focus {
      background-color: rgba(24, 18, 14, 0.96) !important;
      border-color: #F59E0B !important;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.28) !important;
      color: #FFFFFF !important;
      outline: none !important;
  }
  textarea.inv-dark-control {
      height: auto !important;
      min-height: 56px !important;
  }
  body.theme-light .inv-dark-control {
      background-color: #FFFFFF !important;
      border: 1px solid #CBD5E1 !important;
      color: #0F172A !important;
  }
  body.theme-light .inv-dark-control:hover {
      border-color: #94A3B8 !important;
  }
  body.theme-light .inv-dark-control:focus {
      background-color: #FFFFFF !important;
      border-color: #EA580C !important;
      box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.2) !important;
      color: #0F172A !important;
  }
  .inv-dark-control:disabled,
  .inv-dark-control[readonly],
  .inv-readonly {
      background-color: rgba(12, 10, 8, 0.88) !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      color: #D4D4D8 !important;
      font-weight: 500 !important;
      cursor: default !important;
  }
  .inv-readonly.font-mono {
      font-family: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important;
  }
  body.theme-light .inv-dark-control:disabled,
  body.theme-light .inv-dark-control[readonly],
  body.theme-light .inv-readonly {
      background-color: #F8FAFC !important;
      border: 1px solid #E2E8F0 !important;
      color: #475569 !important;
  }
  .inv-logo-card {
      width: 220px;
      max-width: 100%;
      height: 110px;
      border: 1px solid rgba(255, 255, 255, 0.085);
      background: rgba(24, 20, 17, 0.6);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px;
  }
  .inv-logo-card img {
      max-height: 85px;
      max-width: 180px;
      object-fit: contain;
  }
  body.theme-light .inv-logo-card {
      background: #FFFFFF !important;
      border: 1px solid #E2E8F0 !important;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
  }
  .inv-dark-table {
      border-color: rgba(255, 255, 255, 0.06) !important;
      min-width: 820px;
  }
  .inv-dark-table thead th {
      background-color: transparent !important;
      color: #A1A1AA !important;
      font-size: 12px !important;
      font-weight: 500 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.02em !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.085) !important;
      padding: 12px 10px !important;
      white-space: nowrap !important;
  }
  .inv-dark-table tbody > tr > td,
  .inv-dark-table tbody > tr > th {
      vertical-align: top !important;
      padding: 12px 10px !important;
      color: #FAFAFA;
      border: none !important;
  }
  .inv-dark-table th.product-id,
  .inv-dark-table td.product-id,
  .product-id {
      vertical-align: top !important;
      padding-top: 17px !important;
      text-align: center !important;
      width: 48px !important;
  }
  .product-id-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 28px;
      height: 28px;
      border-radius: 6px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: #ffffff !important;
      font-size: 13.5px;
      font-weight: 700;
      line-height: 1;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
  }
  body.theme-light .inv-dark-table thead th {
      background-color: #F8FAFC !important;
      color: #64748B !important;
      border-bottom: 1px solid #E2E8F0 !important;
  }
  body.theme-light .inv-dark-table tbody > tr > td,
  body.theme-light .inv-dark-table tbody > tr > th {
      color: #1E293B !important;
  }
  body.theme-light .product-id-badge {
      background: #F1F5F9 !important;
      border: 1px solid #CBD5E1 !important;
      color: #334155 !important;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
  }
  .material-box-wrapper {
      background-color: rgba(18, 14, 10, 0.9) !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      border-left: 3px solid #F59E0B !important;
      border-radius: 8px;
      padding: 10px 12px;
      margin-top: 8px;
  }
  .material-box-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 6px;
      padding-bottom: 4px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  }
  .material-box-title {
      font-size: 11.5px;
      font-weight: 600;
      color: #F59E0B;
  }
  .btn-tambah-material {
      color: #F59E0B !important;
      transition: all 0.15s ease !important;
  }
  .btn-tambah-material:hover {
      color: #FBBF24 !important;
  }
  body.theme-light .material-box-wrapper {
      background-color: #FFFBEB !important;
      border: 1px solid #FDE68A !important;
      border-left: 3px solid #EA580C !important;
  }
  body.theme-light .material-box-title {
      color: #B45309 !important;
  }
  body.theme-light .btn-tambah-material {
      color: #EA580C !important;
  }
  body.theme-light .btn-tambah-material:hover {
      color: #C2410C !important;
  }
  .btn-hapus-item {
      background-color: rgba(239, 68, 68, 0.12) !important;
      border: 1px solid rgba(239, 68, 68, 0.35) !important;
      color: #f87171 !important;
      border-radius: 6px !important;
      padding: 6px 14px !important;
      font-size: 12.5px !important;
      font-weight: 500 !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 4px !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
      white-space: nowrap;
  }
  .btn-hapus-item:hover {
      background-color: #ef4444 !important;
      color: #ffffff !important;
      border-color: #ef4444 !important;
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
  }
  body.theme-light .btn-hapus-item {
      background-color: #FEE2E2 !important;
      border-color: #FCA5A5 !important;
      color: #DC2626 !important;
  }
  .btn-add-item-custom {
      background-color: rgba(245, 158, 11, 0.08) !important;
      border: 1px solid #F59E0B !important;
      color: #F59E0B !important;
      border-radius: 8px !important;
      padding: 7px 18px !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      transition: all 0.15s ease !important;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
  }
  .btn-add-item-custom:hover {
      background-color: #F59E0B !important;
      color: #1A0F05 !important;
      box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3) !important;
  }
  body.theme-light .btn-add-item-custom {
      background-color: #FFF7ED !important;
      border-color: #EA580C !important;
      color: #EA580C !important;
  }
  body.theme-light .btn-add-item-custom:hover {
      background-color: #EA580C !important;
      color: #FFFFFF !important;
  }
  .btn-save-custom {
      background: linear-gradient(135deg, #F97316 0%, #F59E0B 100%) !important;
      border: 1px solid transparent !important;
      color: #1A0F05 !important;
      border-radius: 8px !important;
      padding: 9px 26px !important;
      font-size: 13.5px !important;
      font-weight: 700 !important;
      box-shadow: 0 4px 16px rgba(249, 115, 22, 0.4) !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
  }
  body.theme-light .btn-save-custom {
      background: linear-gradient(135deg, #EA580C 0%, #F59E0B 100%) !important;
      color: #FFFFFF !important;
      box-shadow: 0 4px 16px rgba(234, 88, 12, 0.35) !important;
  }
  .btn-save-draft-custom {
      background-color: rgba(245, 158, 11, 0.12) !important;
      border: 1px solid rgba(245, 158, 11, 0.35) !important;
      color: #FBBF24 !important;
      border-radius: 8px !important;
      padding: 8px 18px !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
  }
  body.theme-light .btn-save-draft-custom {
      background-color: #FFFBEB !important;
      border: 1px solid #FCD34D !important;
      color: #D97706 !important;
  }
  .btn-reset-draft-custom {
      background-color: rgba(239, 68, 68, 0.1) !important;
      border: 1px solid rgba(239, 68, 68, 0.3) !important;
      color: #f87171 !important;
      border-radius: 8px !important;
      padding: 8px 18px !important;
      font-size: 13.5px !important;
      font-weight: 500 !important;
      cursor: pointer;
  }
  body.theme-light .btn-reset-draft-custom {
      background-color: #FEE2E2 !important;
      border-color: #FCA5A5 !important;
      color: #DC2626 !important;
  }
  .btn-batal-custom {
      background-color: rgba(255, 255, 255, 0.08) !important;
      border: 1px solid rgba(255, 255, 255, 0.16) !important;
      color: #cbd5e1 !important;
      border-radius: 8px !important;
      padding: 8px 18px !important;
      font-size: 13.5px !important;
      font-weight: 500 !important;
      text-decoration: none !important;
      display: inline-flex !important;
      align-items: center !important;
      cursor: pointer;
  }
  body.theme-light .btn-batal-custom {
      background-color: #FFFFFF !important;
      border: 1px solid #CBD5E1 !important;
      color: #475569 !important;
  }
  .inv-datetime-row > [class*="col-"] {
      min-width: 0;
  }
  .inv-datetime-row .form-control,
  .inv-datetime-row .flatpickr-input,
  .inv-datetime-row .flatpickr-mobile {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      box-sizing: border-box !important;
  }
  .table-responsive:has(.choices.is-open),
  .inv-main-card:has(.choices.is-open),
  .card:has(.choices.is-open) {
      overflow: visible !important;
  }
  @media (max-width: 575.98px) {
      .inv-logo-card {
          width: 170px;
          height: 86px;
      }
      .inv-logo-card img {
          max-height: 64px;
          max-width: 145px;
      }
  }

  /* Table Items */
  .invoice-table thead th {
      background-color: transparent !important;
      color: #A1A1AA !important;
      font-size: 12px !important;
      font-weight: 500 !important;
      text-transform: none !important;
      letter-spacing: normal !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.085) !important;
      padding: 12px 10px !important;
  }
  .invoice-table tbody tr {
      border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
  }
  .invoice-table tbody td {
      vertical-align: top !important;
      padding: 12px 10px !important;
      color: #FAFAFA !important;
  }
  body.theme-light .invoice-table thead th {
      background-color: #F8FAFC !important;
      color: #64748B !important;
      border-bottom: 1px solid #E2E8F0 !important;
  }
  body.theme-light .invoice-table tbody tr {
      border-bottom: 1px solid #F1F5F9 !important;
  }
  body.theme-light .invoice-table tbody td {
      color: #1E293B !important;
  }

  /* Action Buttons */
  #update, .btn-update-invoice {
      background: linear-gradient(135deg, #F97316 0%, #F59E0B 100%) !important;
      border: 1px solid transparent !important;
      color: #1A0F05 !important;
      font-weight: 700 !important;
      border-radius: 8px !important;
      padding: 9px 26px !important;
      box-shadow: 0 4px 16px rgba(249, 115, 22, 0.4) !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
  }
  #update:hover, .btn-update-invoice:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(249, 115, 22, 0.55) !important;
      color: #1A0F05 !important;
  }
  body.theme-light #update, body.theme-light .btn-update-invoice {
      background: linear-gradient(135deg, #EA580C 0%, #F59E0B 100%) !important;
      color: #FFFFFF !important;
      box-shadow: 0 4px 16px rgba(234, 88, 12, 0.35) !important;
  }
  body.theme-light #update:hover, body.theme-light .btn-update-invoice:hover {
      color: #FFFFFF !important;
  }

  #add-item {
      background-color: rgba(245, 158, 11, 0.08) !important;
      border: 1px solid #F59E0B !important;
      color: #F59E0B !important;
      border-radius: 8px !important;
      padding: 7px 18px !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      transition: all 0.15s ease !important;
      display: inline-flex;
      align-items: center;
      gap: 6px;
  }
  #add-item:hover {
      background-color: #F59E0B !important;
      color: #1A0F05 !important;
  }
  body.theme-light #add-item {
      background-color: #FFF7ED !important;
      border-color: #EA580C !important;
      color: #EA580C !important;
  }
  body.theme-light #add-item:hover {
      background-color: #EA580C !important;
      color: #FFFFFF !important;
  }

  .btn-cancel-ibekami {
      background-color: rgba(255, 255, 255, 0.08) !important;
      border: 1px solid rgba(255, 255, 255, 0.16) !important;
      color: #cbd5e1 !important;
      border-radius: 8px !important;
      padding: 8px 18px !important;
      font-size: 13.5px !important;
      font-weight: 500 !important;
      text-decoration: none !important;
      display: inline-flex !important;
      align-items: center !important;
      transition: all 0.15s ease !important;
  }
  .btn-cancel-ibekami:hover {
      background-color: rgba(255, 255, 255, 0.14) !important;
      color: #ffffff !important;
  }
  body.theme-light .btn-cancel-ibekami {
      background-color: #FFFFFF !important;
      border: 1px solid #CBD5E1 !important;
      color: #475569 !important;
  }
  body.theme-light .btn-cancel-ibekami:hover {
      background-color: #F1F5F9 !important;
      color: #0F172A !important;
  }

  /* Flatpickr Styling - Solid Opaque Warm Obsidian Theme */
  .flatpickr-calendar {
      background: #181411 !important;
      border: 1px solid rgba(255, 255, 255, 0.12) !important;
      border-radius: 12px !important;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.85), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
      z-index: 999999 !important;
  }
  .flatpickr-months {
      background: #14100D !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
  }
  .flatpickr-current-month {
      color: #FAFAFA !important;
  }
  .flatpickr-days, .dayContainer {
      background: #181411 !important;
  }
  .flatpickr-day {
      color: #FAFAFA !important;
  }
  .flatpickr-day.selected {
      background: linear-gradient(135deg, #EA580C 0%, #F59E0B 100%) !important;
      border-color: #F59E0B !important;
      color: #1A0F05 !important;
  }
  body.theme-light .flatpickr-calendar {
      background: #FFFFFF !important;
      border: 1px solid #E2E8F0 !important;
      box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12) !important;
  }
  body.theme-light .flatpickr-months {
      background: #F8FAFC !important;
  }
  body.theme-light .flatpickr-current-month {
      color: #0F172A !important;
  }
  body.theme-light .flatpickr-days, body.theme-light .dayContainer {
      background: #FFFFFF !important;
  }
  body.theme-light .flatpickr-day {
      color: #1E293B !important;
  }
  body.theme-light .flatpickr-day.selected {
      background: linear-gradient(135deg, #EA580C 0%, #F59E0B 100%) !important;
      border-color: #EA580C !important;
      color: #FFFFFF !important;
  }

  /* Bank Account Card Badge */
  .bank-account-badge {
      background: rgba(16, 185, 129, 0.12) !important;
      border: 1px solid rgba(16, 185, 129, 0.3) !important;
      border-radius: 8px;
      padding: 10px 15px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.2s ease;
  }
  .bank-account-badge .bank-account-text {
      color: #34D399;
      font-size: 12.5px;
      font-weight: 600;
      letter-spacing: 0.2px;
  }
  .badge-dot-green {
      width: 8px;
      height: 8px;
      background-color: #10b981;
      border-radius: 50%;
      display: inline-block;
      flex-shrink: 0;
      box-shadow: 0 0 6px rgba(16, 185, 129, 0.5);
  }
  body.theme-light .bank-account-badge {
      background: #ECFDF5 !important;
      border: 1px solid #A7F3D0 !important;
      box-shadow: 0 1px 3px rgba(16, 185, 129, 0.08) !important;
  }
  body.theme-light .bank-account-badge .bank-account-text,
  body.theme-light .bank-account-badge span,
  body.theme-light .bank-account-badge .text-white {
      color: #065F46 !important;
  }
  body.theme-light .badge-dot-green {
      background-color: #059669 !important;
      box-shadow: 0 0 5px rgba(5, 150, 105, 0.4) !important;
  }

  /* Responsive layout, horizontal table swipe & action buttons (Mobile S 320px, Tablet, Desktop) */
  .page-content,
  .container-fluid,
  .card {
      max-width: 100%;
      min-width: 0;
  }
  .card {
      overflow-x: clip;
  }

  /* Toggle Material Per Item (Mode Custom) — Responsif Light & Dark */
  .item-material-mode-wrap {
      display: none;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 8px;
      margin-bottom: 6px;
      padding: 8px 10px;
      border-radius: 10px;
      background: rgba(245, 158, 11, 0.08);
      border: 1px solid rgba(245, 158, 11, 0.25);
  }
  body.theme-light .item-material-mode-wrap,
  html.theme-light .item-material-mode-wrap {
      background: #FFFBEB;
      border-color: #FDE68A;
  }
  .item-material-mode-label {
      font-size: 11.5px;
      font-weight: 700;
      color: #D4D4D8;
      white-space: nowrap;
  }
  body.theme-light .item-material-mode-label,
  html.theme-light .item-material-mode-label {
      color: #92400E;
  }
  .item-material-mode-group {
      display: inline-flex;
      flex-wrap: wrap;
      gap: 6px;
      flex: 1 1 auto;
  }
  .item-mat-mode-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 5px 11px;
      min-height: 32px;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.14);
      background: rgba(255, 255, 255, 0.04);
      color: #D4D4D8;
      font-size: 11.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.15s ease;
      line-height: 1.2;
  }
  body.theme-light .item-mat-mode-btn,
  html.theme-light .item-mat-mode-btn {
      border-color: #E2E8F0;
      background: #FFFFFF;
      color: #475569;
  }
  .item-mat-mode-btn:hover {
      border-color: #EA580C;
      color: #EA580C;
  }
  .item-mat-mode-btn.active[data-mode="internal"] {
      background: #EA580C;
      border-color: #EA580C;
      color: #FFFFFF;
      box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
  }
  .item-mat-mode-btn.active[data-mode="vendor"] {
      background: #475569;
      border-color: #475569;
      color: #FFFFFF;
      box-shadow: 0 2px 8px rgba(71, 85, 105, 0.25);
  }
  @media (max-width: 575.98px) {
      .item-material-mode-wrap {
          flex-direction: column;
          align-items: stretch;
          gap: 6px;
          padding: 8px;
      }
      .item-material-mode-group {
          display: grid;
          grid-template-columns: 1fr 1fr;
          width: 100%;
      }
      .item-mat-mode-btn {
          min-height: 36px;
          padding: 6px 8px;
          font-size: 11.5px;
          width: 100%;
      }
  }
  @media (max-width: 359.98px) {
      .item-material-mode-group {
          grid-template-columns: 1fr;
      }
  }
  .bank-account-badge {
      max-width: 100%;
      flex-wrap: wrap;
      word-break: break-word;
  }
  .table-responsive {
      width: 100% !important;
      max-width: 100% !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      touch-action: pan-x pan-y;
  }
  .inv-action-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
  }
  @media (max-width: 575.98px) {
      .page-title-box,
      .page-title-right {
          flex-wrap: wrap !important;
          gap: 8px !important;
      }
      .card-body.p-4 {
          padding: 16px !important;
      }
      .inv-action-bar {
          display: grid !important;
          grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
          gap: 8px !important;
      }
      .inv-action-bar .btn,
      .inv-action-bar a.btn {
          width: 100% !important;
          justify-content: center !important;
          text-align: center !important;
          padding: 9px 10px !important;
          font-size: 12.5px !important;
          white-space: normal !important;
          line-height: 1.25 !important;
          margin: 0 !important;
      }
  }
  @media (max-width: 359.98px) {
      .inv-action-bar {
          grid-template-columns: 1fr !important;
      }
  }
</style>
@endsection
@extends('layout.template')
@section('content')

<div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                                <h4 class="mb-sm-0 inv-page-title">Edit Invoice #{{ $kode }}{{ $nomor_unik }}</h4>

                                <div class="page-title-right d-flex align-items-center gap-2">
                                    <ol class="breadcrumb m-0 me-2 d-none d-md-flex">
                                        <li class="breadcrumb-item"><a href="{{ route('daftar_invoice') }}" class="text-muted">Invoice</a></li>
                                        <li class="breadcrumb-item active text-muted">Edit Invoice</li>
                                    </ol>
                                    <button type="button" class="ref-theme-toggle" id="btn-theme-toggle" onclick="toggleDashboardTheme(event)" title="Beralih Mode Tampilan" aria-label="Ganti Tema Tampilan">
                                        <i class="ri-sun-line fs-14" id="theme-toggle-icon"></i>
                                        <span id="theme-toggle-text">Mode Terang</span>
                                    </button>
                                    <a href="{{ route('daftar_invoice') }}" class="btn-cancel-ibekami px-3 py-1 text-decoration-none" style="font-size: 13px; font-weight: 500;">
                                        <i class="ri-arrow-left-line me-1"></i> Kembali
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row justify-content-center">
                       <div class="col-12">
                         <div class="card inv-main-card p-3 p-md-4">
                           <form action="{{ url('/updateInvoice/' . $inv->id) }}" id="invoice_form" data-invoice-id="{{ $inv->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <!-- Top Section: 2 Columns Grid (Sama persis dengan Tambah Invoice) -->
                            <div class="row g-4 mb-4">
                              <!-- Left Column: Invoice Metadata -->
                              <div class="col-lg-5 col-md-6 col-12">
                                <!-- Invoice Name / Type -->
                                <div class="mb-3">
                                  <label for="choices-invoice" class="form-label inv-form-label">
                                    Invoice <span class="inv-required-mark">*</span>
                                  </label>
                                  <select data-choices data-choices-search-false class="form-select inv-dark-control @error('inv') is-invalid @enderror" id="choices-invoice" name="inv" required>
                                    <option value="{{$invoice->id}}">{{$invoice->nama_invoice}}</option>
                                  </select>
                                  @error('inv')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                  @enderror
                                </div>

                                <!-- Invoice No -->
                                <div class="mb-3">
                                  <label for="{{ $kode !== '' ? 'invoicenoInput' : 'noInvoice' }}" class="form-label inv-form-label">Invoice No</label>
                                  @if($kode !== '')
                                    <div class="d-flex gap-2">
                                      <div style="width: 100px; flex-shrink: 0;">
                                        <input type="text" class="form-control inv-dark-control inv-readonly text-center fw-bold @error('kode') is-invalid @enderror" id="invoicenoInput" placeholder="kode" name="kode" value="{{$kode}}" readonly>
                                        @error('kode')
                                          <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                      </div>
                                      <div class="flex-grow-1" style="min-width: 0;">
                                        <input type="text" class="form-control inv-dark-control inv-readonly fw-semibold font-mono" id="noInvoice" placeholder="kode Unik" name="kodeUnik" value="{{$nomor_unik}}">
                                      </div>
                                    </div>
                                  @else
                                    <input type="hidden" name="kode" id="invoicenoInput" value="">
                                    <input type="text" class="form-control inv-dark-control inv-readonly fw-semibold font-mono" id="noInvoice" placeholder="Nomor Invoice" name="kodeUnik" value="{{$nomor_unik}}">
                                  @endif
                                </div>

                                <!-- Tanggal Penjualan -->
                                <div class="mb-3">
                                  <label for="date-field" class="form-label inv-form-label">Tanggal Penjualan</label>
                                  <div class="row g-2 inv-datetime-row">
                                    <div class="col-12 col-sm-7">
                                      <input type="text" class="form-control inv-dark-control flatpickr-input w-100" id="date-field" name="tgl_jual" data-provider="flatpickr" data-date-format="Y-m-d" value="{{ $inv->tgl_penjualan ? substr($inv->tgl_penjualan, 0, 10) : '' }}" placeholder="YYYY-MM-DD" style="cursor: pointer;">
                                    </div>
                                    <div class="col-12 col-sm-5">
                                      <input type="text" class="form-control inv-dark-control text-sm-center flatpickr-input w-100" id="time-field" placeholder="H:i" name="jam" value="{{ $jam }}" style="cursor: pointer;" autocomplete="off">
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <!-- Right Column: Brand Logo & Customer Details -->
                              <div class="col-lg-7 col-md-6 col-12">
                                <!-- Top Right Logo Box -->
                                <div class="d-flex justify-content-center justify-content-md-end mb-4">
                                  <div class="inv-logo-card">
                                    <img src="{{ asset('storage/images/perusahaan/698c05828c9a6.png') }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/perusahaan/698c05828c9a6.png') }}';"
                                         alt="Logo Ibekami">
                                  </div>
                                </div>

                                <!-- Customer Form Fields -->
                                <div class="customer-fields-container">
                                  <!-- Nama Customer -->
                                  <div class="row align-items-center mb-3">
                                    <label for="customer" class="col-sm-4 col-form-label inv-form-label">
                                      Nama Customer <span class="inv-required-mark">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                      <input type="text" class="form-control inv-dark-control @error('pelanggan') is-invalid @enderror" name="pelanggan" id="customer" placeholder="Nama Customer" value="{{ $inv->customer }}">
                                      @error('pelanggan')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>

                                  <!-- Nama Perusahaan -->
                                  <div class="row align-items-center mb-3">
                                    <label for="usaha" class="col-sm-4 col-form-label inv-form-label">
                                      Nama Perusahaan
                                    </label>
                                    <div class="col-sm-8">
                                      <input type="text" class="form-control inv-dark-control @error('perusahaan') is-invalid @enderror" id="usaha" name="perusahaan" placeholder="Nama Perusahaan / Instansi" value="{{ $perusahaan }}">
                                      @error('perusahaan')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>

                                  <!-- Nomor Telepon -->
                                  <div class="row align-items-center mb-3">
                                    <label for="phone-number" class="col-sm-4 col-form-label inv-form-label">
                                      Nomor Telepon <span class="inv-required-mark">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                      <input type="text" class="form-control inv-dark-control @error('tlp') is-invalid @enderror" id="phone-number" name="tlp" placeholder="08xxxxxxxx" value="{{ $inv->no_telepon }}">
                                      @error('tlp')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>

                                  <!-- Email Customer (Opsional - untuk data Email Broadcast) -->
                                  <div class="row align-items-center mb-3">
                                    <label for="email-customer" class="col-sm-4 col-form-label inv-form-label">
                                      Email Customer
                                    </label>
                                    <div class="col-sm-8">
                                      <input type="email" inputmode="email" class="form-control inv-dark-control @error('email') is-invalid @enderror" id="email-customer" name="email" placeholder="contoh@email.com (opsional)" value="{{ old('email', $inv->email ?? '') }}" autocomplete="email" maxlength="255">
                                      @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>

                                  <!-- Nama Admin -->
                                  <div class="row align-items-start mb-3">
                                    <label for="choices-admin" class="col-sm-4 col-form-label inv-form-label">
                                      Nama Admin <span class="inv-required-mark">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                      <select class="form-select inv-dark-control @error('adm') is-invalid @enderror" name="adm" id="choices-admin" required>
                                        <option value="">Pilih Admin</option>
                                        @foreach ($admin as $adm)
                                          @php
                                            $hasSig = !empty($adm->tanda_tangan_url);
                                            $selectedAdminId = old('adm', $inv->admin);
                                          @endphp
                                          <option value="{{ $adm->id }}"
                                              data-has-signature="{{ $hasSig ? '1' : '0' }}"
                                              data-admin-name="{{ $adm->nama }}"
                                              {{ ($selectedAdminId == $adm->id || $selectedAdminId == $adm->nama) ? 'selected' : '' }}>
                                              {{ $adm->nama }} {{ $hasSig ? '✓ (Ada TTD)' : '⚠️ (Belum ada TTD)' }}
                                          </option>
                                        @endforeach
                                      </select>
                                      <div id="admin-signature-alert" class="mt-2" style="display: none;"></div>
                                      @error('adm')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>

                                  <!-- Pilihan Pengerjaan -->
                                  <div class="row align-items-start mb-3">
                                    <label for="lokasi_pengerjaan" class="col-sm-4 col-form-label inv-form-label">
                                      Pilihan Pengerjaan <span class="inv-required-mark">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                      @php $currentLokasi = old('lokasi_pengerjaan', $inv->lokasi_pengerjaan ?? 'internal'); @endphp
                                      <select class="form-select inv-dark-control" id="lokasi_pengerjaan" name="lokasi_pengerjaan" required>
                                        <option value="internal" {{ $currentLokasi === 'internal' ? 'selected' : '' }}>Dengan Material</option>
                                        <option value="vendor" {{ $currentLokasi === 'vendor' ? 'selected' : '' }}>Tanpa Material</option>
                                        <option value="custom" {{ $currentLokasi === 'custom' ? 'selected' : '' }}>Custom</option>
                                      </select>
                                      <small id="lokasi-pengerjaan-hint" class="text-muted d-block mt-1" style="font-size: 11.5px;">
                                        @if($currentLokasi === 'vendor')
                                          Tanpa material: input bahan/material &amp; ukuran tidak wajib dan tidak akan ditampilkan pada hasil cetak invoice.
                                        @elseif($currentLokasi === 'custom')
                                          Custom: atur masing-masing item di bawah apakah memakai material atau tanpa material.
                                        @else
                                          Dengan material: input bahan/material dan ukuran wajib diisi serta akan ditampilkan pada hasil cetak invoice.
                                        @endif
                                      </small>
                                    </div>
                                  </div>

                                  <!-- Order Dari -->
                                  <div class="row align-items-center mb-3">
                                    <label for="choices-orderBy" class="col-sm-4 col-form-label inv-form-label">
                                      Order Dari <span class="inv-required-mark">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                      <select class="form-select inv-dark-control @error('order') is-invalid @enderror" data-choices data-choices-search-false id="choices-orderBy" name="order" required>
                                        <option value="{{ $inv->order_by }}" selected>{{ $inv->order_by }}</option>
                                        @foreach ($order as $ord)
                                          @if ($inv->order_by != $ord->order_by)
                                            <option value="{{ $ord->order_by }}">{{ $ord->order_by }}</option>
                                          @endif
                                        @endforeach
                                      </select>
                                      @error('order')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>

                                  <!-- Nama Sales (Conditional via JS) -->
                                  <div id="divSales" style="display: none;">
                                    <div class="row align-items-center mb-3">
                                      <label for="colFormLabelNamaSales" class="col-sm-4 col-form-label inv-form-label">
                                        Nama Sales <span class="inv-required-mark">*</span>
                                      </label>
                                      <div class="col-sm-8">
                                        <input type="text" class="form-control inv-dark-control @error('sales') is-invalid @enderror" id="colFormLabelNamaSales" placeholder="Nama Sales" name="sales" value="{{ $sales }}">
                                        @error('sales')
                                          <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                      </div>
                                    </div>
                                  </div>

                                  <!-- Target Penyelesaian -->
                                  <div class="row align-items-center mb-3">
                                    <label for="dateInput" class="col-sm-4 col-form-label inv-form-label">
                                      Target Penyelesaian <span class="inv-required-mark">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                      <div class="position-relative">
                                        <input type="text" class="form-control inv-dark-control flatpickr-input @error('tgl_selesai') is-invalid @enderror" data-provider="flatpickr" data-date-format="Y-m-d" name="tgl_selesai" id="dateInput" placeholder="YYYY-MM-DD" value="{{ $inv->tgl_selesai }}" style="cursor: pointer; padding-right: 38px;">
                                        <i class="ri-calendar-2-line position-absolute text-muted" style="right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 16px;"></i>
                                      </div>
                                      @error('tgl_selesai')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <!-- Item Table Section (Sama persis dengan Tambah Invoice) -->
                            <div class="table-responsive mt-2">
                              <table class="table invoice-table align-middle inv-dark-table mb-0">
                                <thead>
                                  <tr>
                                    <th scope="col" style="width: 48px;" class="text-center">#</th>
                                    <th scope="col" style="min-width: 280px;">ITEM <span class="inv-required-mark">*</span></th>
                                    <th scope="col" style="width: 110px;">SATUAN <span class="inv-required-mark">*</span></th>
                                    <th scope="col" style="width: 135px;">HARGA (Rp) <span class="inv-required-mark">*</span></th>
                                    <th scope="col" style="width: 96px;" class="text-center">QUANTITY <span class="inv-required-mark">*</span></th>
                                    <th scope="col" style="width: 145px;" class="text-end">JUMLAH HARGA</th>
                                    <th scope="col" style="width: 96px;" class="text-center"></th>
                                  </tr>
                                </thead>
                                </thead>
                                <tbody id="newlink">
                                  @foreach ($penjualan_barang as $index => $jual)
                                  @foreach ($barang[$index] as $item)
                                 <tr id="{{$index + 1}}" class="product">
                                  <th scope="row" class="product-id text-center fw-bold"><span class="product-id-badge">{{$index + 1}}</span></th>
                                   <td class="text-start">
                                    <div class="mb-2">
                                      <label class="visually-hidden" for="productName-{{$index+1}}">Item</label>

                                      {{-- PENAMBAHAN INDEX PADA NAME AGAR ARRAY TIDAK TERTUKAR SAAT DISUBMIT --}}
                                      <select class="form-select inv-dark-control" data-choices data-choices-sorting="true" id="productName-{{$index+1}}" name="barang_id[{{$index}}]" >
                                          <option value="{{ $item->id }}" data-kategori-id="{{$item->kategori_id}}">{{ $item->jenis_barang }}</option>
                                          @foreach ($jenisBarang as $jns)
                                            @if ($item->id != $jns->id)
                                            <option value="{{$jns->id}}" data-kategori-id="{{$jns->kategori_id}}">{{$jns->jenis_barang}}</option>
                                            @endif
                                          @endforeach
                                      </select>
                                  </div>
                                     <textarea class="form-control inv-dark-control mb-2" id="productDetails-{{$index+1}}" name="deskripsi_item[{{$index}}]" rows="2" placeholder="Deskripsi Item (Wajib Diisi)" >{{$jual->deskripsi_item}}</textarea>

                                     @php
                                         $rawMatIdCheck = $jual->material_id;
                                         $matIdsCheck = is_string($rawMatIdCheck) ? json_decode($rawMatIdCheck, true) : $rawMatIdCheck;
                                         if (!is_array($matIdsCheck)) {
                                             $matIdsCheck = !empty($rawMatIdCheck) ? [$rawMatIdCheck] : [];
                                         }
                                         $hasStoredMaterial = !empty(array_filter($matIdsCheck));
                                         $defaultItemMatMode = $currentLokasi === 'vendor'
                                             ? '0'
                                             : ($currentLokasi === 'custom' ? ($hasStoredMaterial ? '1' : '0') : '1');
                                         $itemMatModeVal = (string) old('item_pakai_material.' . $index, $defaultItemMatMode);
                                     @endphp
                                     <!-- Toggle Material Per Item (Muncul saat Pilihan Pengerjaan = Custom) -->
                                     <div class="item-material-mode-wrap" role="group" aria-label="Pilihan material item {{ $index + 1 }}">
                                         <input type="hidden" class="item-pakai-material-input" name="item_pakai_material[{{$index}}]" value="{{ $itemMatModeVal }}">
                                         <span class="item-material-mode-label">Mode Item:</span>
                                         <div class="item-material-mode-group">
                                             <button type="button" class="item-mat-mode-btn {{ $itemMatModeVal === '1' ? 'active' : '' }}" data-mode="internal" aria-pressed="{{ $itemMatModeVal === '1' ? 'true' : 'false' }}">
                                                 <i class="ri-layers-line"></i> Dengan Material
                                             </button>
                                             <button type="button" class="item-mat-mode-btn {{ $itemMatModeVal === '0' ? 'active' : '' }}" data-mode="vendor" aria-pressed="{{ $itemMatModeVal === '0' ? 'true' : 'false' }}">
                                                 <i class="ri-subtract-line"></i> Tanpa Material
                                             </button>
                                         </div>
                                     </div>

                                     <!-- START KOLOM MULTI-MATERIAL (EDIT) -->
                                     <div class="materials-container material-container-{{$index}}" data-row-index="{{$index}}">
                                       <div class="material-box-wrapper">
                                         <div class="material-box-header">
                                           <span class="material-box-title">Spesifikasi Material <span class="text-danger fw-bold" title="Wajib Diisi">*</span></span>
                                           <span class="text-muted fs-11">P × L × Qty</span>
                                         </div>
                                         @php
                                             // CEK APAKAH DATA SUDAH ARRAY (Casting Model) ATAU MASIH STRING JSON
                                             $rawMatId = $jual->material_id;
                                             $matIds = is_string($rawMatId) ? json_decode($rawMatId, true) : $rawMatId;
                                             
                                             $rawMatQty = $jual->material_qty;
                                             $matQtys = is_string($rawMatQty) ? json_decode($rawMatQty, true) : $rawMatQty;
                                             
                                             $rawMatPanjang = $jual->material_panjang;
                                             $matPanjangs = is_string($rawMatPanjang) ? json_decode($rawMatPanjang, true) : $rawMatPanjang;
                                             
                                             $rawMatLebar = $jual->material_lebar;
                                             $matLebars = is_string($rawMatLebar) ? json_decode($rawMatLebar, true) : $rawMatLebar;

                                             // Fallback Jika Data Lama (bukan JSON/Array, melainkan ID string tunggal)
                                             if (!is_array($matIds) && !empty($rawMatId)) {
                                                 $matIds = [$rawMatId];
                                                 $matQtys = [$rawMatQty];
                                                 $matPanjangs = [$rawMatPanjang];
                                                 $matLebars = [$rawMatLebar];
                                             } elseif (!is_array($matIds)) {
                                                 $matIds = []; 
                                             }

                                             // Siapkan setidaknya 1 form kosong jika tidak ada material
                                             if (empty($matIds)) {
                                                 $matIds = [null];
                                             }
                                         @endphp

                                         @foreach($matIds as $matIndex => $matId)
                                             @php
                                                 $matQty = is_array($matQtys) ? ($matQtys[$matIndex] ?? '') : '';
                                                 $matPanjang = is_array($matPanjangs) ? ($matPanjangs[$matIndex] ?? '') : '';
                                                 $matLebar = is_array($matLebars) ? ($matLebars[$matIndex] ?? '') : '';
                                                 $currentMax = '';
                                                 $currentSatuan = '';
                                                 $sisaStok = '';

                                                 if ($matId && isset($materials)) {
                                                     foreach($materials as $m) {
                                                         if($m->id == $matId) {
                                                             $currentMax = $m->stok + (float)$matQty;
                                                             $currentSatuan = $m->satuan;
                                                             $sisaStok = $currentMax - (float)$matQty;
                                                             
                                                             if (floor($sisaStok) == $sisaStok) {
                                                                 $sisaStok = number_format($sisaStok, 0, '', '');
                                                             }
                                                             break;
                                                         }
                                                     }
                                                 }
                                             @endphp
                                             <div class="material-row {{ $matIndex > 0 ? 'mt-2 pt-2 border-top border-secondary border-opacity-25' : 'pt-1' }}">
                                               <div class="row g-2 align-items-start">
                                                 <div class="col-xl-4 col-lg-12">
                                                   <select class="form-select form-select-sm inv-dark-control material-select" name="material_id[{{$index}}][]" style="height: 32px !important; font-size: 12px !important;">
                                                     <option value="">-- Pilih Material --</option>
                                                     @if(isset($materials))
                                                       @foreach ($materials as $mat)
                                                         @php
                                                           $maxStok = $mat->stok;
                                                           $isSelected = '';
                                                           if($matId == $mat->id) {
                                                             $maxStok = $mat->stok + (float)$matQty;
                                                             $isSelected = 'selected';
                                                           }
                                                         @endphp
                                                         <option value="{{ $mat->id }}"
                                                                 data-stok="{{ $maxStok }}"
                                                                 data-satuan="{{ $mat->satuan }}"
                                                                 {{ $isSelected }}>
                                                           {{ $mat->kode_material }} - {{ $mat->jenis_material }} (Max: {{ floor($maxStok) == $maxStok ? number_format($maxStok, 0, '', '') : $maxStok }})
                                                         </option>
                                                       @endforeach
                                                     @endif
                                                   </select>
                                                 </div>
                                                 <div class="col-xl-3 col-lg-6 col-12">
                                                   <div class="d-flex align-items-center gap-1">
                                                     <input type="number" step="any" class="form-control form-control-sm inv-dark-control material-panjang" name="material_panjang[{{$index}}][]" placeholder="P" value="{{ $matPanjang }}" style="height: 32px !important; font-size: 12px !important;">
                                                     <span class="text-muted fw-bold px-1">×</span>
                                                     <input type="number" step="any" class="form-control form-control-sm inv-dark-control material-lebar" name="material_lebar[{{$index}}][]" placeholder="L" value="{{ $matLebar }}" style="height: 32px !important; font-size: 12px !important;">
                                                   </div>
                                                 </div>
                                                 <div class="col-xl-2 col-lg-3 col-5">
                                                   <input type="number" step="any" class="form-control form-control-sm inv-dark-control inv-readonly material-qty" name="material_qty[{{$index}}][]" placeholder="Hasil" min="0" max="{{ $currentMax }}" value="{{ $matQty }}" style="height: 32px !important; font-size: 12px !important;">
                                                   <span class="text-danger fw-medium sisa-stok-info mt-1" style="font-size: 10.5px; {{ $matId ? 'display: block;' : 'display: none;' }}">Sisa: <span class="sisa-stok-angka">{{ $sisaStok }}</span></span>
                                                 </div>
                                                 <div class="col-xl-2 col-lg-2 col-4">
                                                   <input type="text" class="form-control form-control-sm inv-dark-control inv-readonly material-satuan" name="material_satuan[{{$index}}][]" placeholder="Satuan" value="{{ $currentSatuan }}" readonly style="height: 32px !important; font-size: 12px !important;">
                                                 </div>
                                                 <div class="col-xl-1 col-lg-1 col-3 text-end">
                                                   <button type="button" class="btn btn-sm btn-soft-danger btn-hapus-material w-100" style="padding: 4px 6px; height: 32px;" title="Hapus material">
                                                     <i class="ri-delete-bin-line"></i>
                                                   </button>
                                                 </div>
                                               </div>
                                             </div>
                                         @endforeach
                                       </div>
                                     </div>
                                     <button type="button" class="btn btn-link text-decoration-none p-0 mt-2 btn-tambah-material fs-12 fw-semibold" data-index="{{$index}}">
                                       <i class="ri-add-circle-line me-1"></i> Tambah Material Lainnya
                                     </button>
                                     <!-- END KOLOM MULTI-MATERIAL (EDIT) -->

                                   </td>
                                   <td>
                                    <select class="form-select inv-dark-control" style="min-width: 95px;" id="satuan-{{$index+1}}" name="satuan[{{$index}}]" required>
                                    
                                    <option value="{{$jual->satuan}}"selected>{{$jual->satuan}}</option>
                                    @foreach(['Pcs', 'Set', 'Und', 'Blok', 'Rim', 'Lbr', 'Ktk', 'Unit', 'Kg', 'Lainnya', 'Pax'] as $option)
                                        @if($option !== $jual->satuan)
                                            <option value="{{$option}}">{{$option}}</option>
                                        @endif
                                    @endforeach
                                    </select>
                                   </td>
                                   <td>
                                    <input type="text" class="form-control inv-dark-control product-price numeric" id="productRate-{{$index+1}}" name="hrg[{{$index}}]" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }' placeholder="Rp. 0.000" oninput="autoCalc(this)" onchange="autoCalc(this)" value="{{ $jual->hargaBarang }}" required/>
                                    </td>
                                    <td>
                                      <input type="number" class="form-control inv-dark-control text-center fw-bold" id="product-qty-{{$index+1}}" value="{{$jual->qty}}" min="1" step="any" name="qty[{{$index}}]" oninput="autoCalc(this)" onchange="autoCalc(this)" required>
                                    </td>
                                    <td class="text-end">
                                      <input type="text" class="form-control inv-dark-control inv-readonly product-line-price numeric text-end font-mono" id="productPrice-{{$index+1}}" name="jlh_hrg[{{$index}}]" placeholder="Rp.0.000" value="{{ number_format($jual->jumlah_harga, 0, ',', '.') }}" readonly/>
                                    </td>
                                    <td class="product-removal text-center">
                                      <button type="button" class="btn btn-hapus-item" title="Hapus Baris Item">
                                        <i class="ri-delete-bin-line"></i> Hapus
                                      </button>
                                    </td>
                                   </tr>
                                   @endforeach
                                   @endforeach
                                  </tbody>
                                 </table>
                              </div>
                                 <!--end table-->

                              <div class="mt-3 mb-4 pb-3 border-bottom border-bottom-dashed">
                                <button type="button" onclick="window.new_link()" id="add-item" class="btn btn-add-item-custom">
                                  <i class="ri-add-line align-bottom"></i> Add Item
                                </button>
                              </div>

                              {{-- Start detail Payment (Left-aligned sama seperti Tambah Invoice) --}}
                              <div class="row mt-2" id="section-detail-pembayaran">
                                <div class="col-lg-6 col-md-9 col-12">
                                  @php
                                    $currentLayanan = old('layanan', $inv->layanan ?? 'Reguler');
                                    $currentBiayaExpress = old('biaya_express', (int) ($inv->biaya_express ?? 0));
                                    $isExpressActive = ($currentLayanan === 'Express');
                                    $currentPengantaran = old('pengantaran', $inv->pengantaran ?? 'Ambil di Tempat');
                                    $currentOngkir = old('ongkir', (int) ($inv->ongkir ?? 0));
                                    $currentAlamatKirim = old('alamat_pengiriman', $inv->alamat_pengiriman ?? '');
                                    $isDikirimActive = ($currentPengantaran === 'Dikirim');
                                  @endphp
                                  <div class="row align-items-center mb-3">
                                    <label for="select-layanan" class="col-sm-4 col-form-label inv-form-label">Layanan <span class="inv-required-mark">*</span></label>
                                    <div class="col-sm-8">
                                      <select class="form-select inv-dark-control" id="select-layanan" name="layanan">
                                        <option value="Reguler" {{ $currentLayanan === 'Reguler' ? 'selected' : '' }}>Reguler</option>
                                        <option value="Express" {{ $currentLayanan === 'Express' ? 'selected' : '' }}>Express</option>
                                      </select>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3" id="div-biaya-express-row" style="{{ $isExpressActive ? 'display: flex;' : 'display: none;' }}">
                                    <div class="col-sm-4">
                                      <label for="input-biaya-express" class="col-form-label inv-form-label text-warning mb-0">Biaya Express</label>
                                      <small class="text-muted d-block" style="font-size: 11px;">(Default Rp 60.000, bisa diubah)</small>
                                    </div>
                                    <div class="col-sm-8">
                                      <input id="input-biaya-express" name="biaya_express" type="text" class="form-control inv-dark-control text-warning fw-bold font-mono" placeholder="60.000" value="{{ $isExpressActive ? number_format((int) preg_replace('/[^0-9]/', '', (string) $currentBiayaExpress), 0, ',', '.') : '0' }}">
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3">
                                    <label for="select-pengantaran" class="col-sm-4 col-form-label inv-form-label">Pengantaran <span class="inv-required-mark">*</span></label>
                                    <div class="col-sm-8">
                                      <select class="form-select inv-dark-control" id="select-pengantaran" name="pengantaran">
                                        <option value="Ambil di Tempat" {{ $currentPengantaran === 'Ambil di Tempat' ? 'selected' : '' }}>Ambil di Tempat</option>
                                        <option value="Dikirim" {{ $currentPengantaran === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                      </select>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3" id="div-ongkir-row" style="{{ $isDikirimActive ? 'display: flex;' : 'display: none;' }}">
                                    <label for="input-ongkir" class="col-sm-4 col-form-label inv-form-label">Ongkir</label>
                                    <div class="col-sm-8">
                                      <input id="input-ongkir" name="ongkir" type="text" class="form-control inv-dark-control font-mono" placeholder="0" value="{{ $isDikirimActive ? number_format((int) preg_replace('/[^0-9]/', '', (string) $currentOngkir), 0, ',', '.') : '0' }}">
                                    </div>
                                  </div>
                                  <div class="row align-items-start mb-3" id="div-alamat-pengiriman-row" style="{{ $isDikirimActive ? 'display: flex;' : 'display: none;' }}">
                                    <label for="input-alamat-pengiriman" class="col-sm-4 col-form-label inv-form-label">Alamat Pengiriman</label>
                                    <div class="col-sm-8">
                                      <textarea id="input-alamat-pengiriman" name="alamat_pengiriman" rows="2" class="form-control inv-dark-control" placeholder="Masukkan alamat lengkap tujuan pengiriman...">{{ $currentAlamatKirim }}</textarea>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3">
                                    <label for="choices-payment-type" class="col-sm-4 col-form-label inv-form-label">Jenis Pembayaran <span class="inv-required-mark">*</span></label>
                                    <div class="col-sm-8">
                                      <select class="form-select inv-dark-control @error('jns_pem') is-invalid @enderror" data-choices data-choices-search-false data-choices-removeItem id="choices-payment-type" name="jns_pem">
                                        <option selected value="{{ $inv->jenis_pembayaran }}">{{ $inv->jenis_pembayaran }}</option>
                                        @foreach (['Cash Lunas', 'Cash Belum Lunas', 'Transfer DP', 'Transfer Lunas', 'PO'] as $option)
                                          @if ($option !== $inv->jenis_pembayaran)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                          @endif
                                        @endforeach
                                      </select>
                                      @error('jns_pem')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                      @enderror
                                    </div>
                                  </div>
                                  <div class="row mb-3" style="{{ ($inv->no_rek !== null) ? 'display: flex;' : 'display: none;' }}">
                                    <div class="col-sm-4"></div>
                                    <div class="col-sm-8">
                                      <div class="bank-account-badge w-100" id="alamatPembayaran">
                                        <span class="badge-dot-green"></span>
                                        <input class="d-none" type="radio" name="norek" id="flexRadioDefault1" value="BNI" {{ ($inv->no_rek ==='BNI') ? 'checked' : '' }}>
                                        <span class="bank-account-text fs-12 fw-semibold">{{ $inv->norek_text }}</span>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3">
                                    <label for="total-harga" class="col-sm-4 col-form-label inv-form-label">Jumlah Harga</label>
                                    <div class="col-sm-8">
                                      <input type="text" class="form-control inv-dark-control inv-readonly font-mono" id="total-harga" name="tot_harga" value="{{ number_format($inv->total_harga, 0, ',', '.') }}" readonly>
                                    </div>
                                  </div>
                                  {{-- Input untuk Dp --}}
                                  <div class="row align-items-center mb-3" id="div-dp-row" style="{{ ($inv->jenis_pembayaran === 'Transfer DP' || $inv->jenis_pembayaran === 'Cash Belum Lunas' || !empty($inv->dp)) ? 'display: flex;' : 'display: none;' }}">
                                    <div class="col-sm-4" id="div-label" style="display: block;">
                                      <label for="input-dp" class="col-form-label inv-form-label mb-0" id="label-dp">DP (70%)</label>
                                      <small class="text-muted d-block" style="font-size: 11px;">(Opsional / dapat dikosongkan)</small>
                                    </div>
                                    <div class="col-sm-8" id="dp" style="display: block;">
                                      @if (!empty($inv->dp))
                                        <input id="input-dp" name="dp" type="text" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }' class="form-control inv-dark-control font-mono" placeholder="0 (Boleh kosong)" value="{{ (int)$inv->dp }}">
                                      @else
                                        <input id="input-dp" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }' name="dp" type="text" class="form-control inv-dark-control font-mono" placeholder="0 (Boleh kosong)" value="0">
                                      @endif
                                    </div>
                                  </div>
                                  {{-- End Input --}}
                                  <div class="row align-items-center mb-3">
                                    <label for="choices-potongan" class="col-sm-4 col-form-label inv-form-label">Diskon/Potongan/PPN</label>
                                    <div class="col-sm-8">
                                      <select class="form-select inv-dark-control" name="select_potongan" data-choices data-choices-search-false data-choices-removeItem id="choices-potongan">
                                        <option value="-" {{ $inv->diskon || $inv->potongan != 0 || $inv->ppn ? '' : 'selected' }}>-</option>
                                        <option value="Diskon" {{ $inv->diskon ? 'selected' : '' }}>Diskon (%)</option>
                                        <option value="Potongan" {{ $inv->potongan ? 'selected' : '' }}>Spesial Diskon (Rp)</option>
                                        <option value="PPN" {{ $inv->ppn ? 'selected' : '' }}>PPN (%)</option>
                                      </select>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3">
                                    <div class="col-sm-4"></div>
                                    <div class="col-sm-8" id="harga-potongan" style="display: block;">
                                      <input id="input-potongan" type="text" class="form-control inv-dark-control font-mono" name="biaya_lain" value="{{ $inv->diskon ? $inv->diskon : ($inv->potongan != 0 ? $inv->potongan : $inv->ppn) }}" placeholder="Rp. 0,000" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }'>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3">
                                    <label for="total-pembelian" class="col-sm-4 col-form-label inv-form-label">Total Pembayaran</label>
                                    <div class="col-sm-8">
                                      <input type="text" class="form-control inv-dark-control inv-readonly font-mono fw-semibold" placeholder="Total Pembayaran" id="total-pembelian" name="tot_pem" value="{{ old('tot_pem', number_format($inv->total_pembayaran, 0, ',', '.')) }}" readonly>
                                    </div>
                                  </div>
                                  <div class="row align-items-center mb-3">
                                    <label for="sisa-pembayaran" class="col-sm-4 col-form-label inv-form-label">Sisa Pembayaran</label>
                                    <div class="col-sm-8">
                                      <input type="text" class="form-control inv-dark-control inv-readonly font-mono fw-semibold" placeholder="Sisa Pembayaran" id="sisa-pembayaran" name="sisa_pem" value="{{ ($inv->status == 'Lunas' || $inv->jenis_pembayaran == 'Cash Lunas' || $inv->jenis_pembayaran == 'Transfer Lunas') ? '0' : number_format($inv->sisa_pembayaran, 0, ',', '.') }}" readonly>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <!--end row-->
                              <div class="inv-action-bar d-print-none mt-4 pt-3 border-top border-top-dashed">
                                <button type="submit" id="update" class="btn btn-save-custom"><i class="ri-save-line align-bottom me-1"></i>Update Invoice</button>
                                <button type="button" id="btn-save-draft" class="btn btn-save-draft-custom"><i class="ri-draft-line align-bottom"></i>Simpan Draf</button>
                                <button type="button" id="btn-reset-draft" class="btn btn-reset-draft-custom"><i class="ri-delete-bin-line align-bottom me-1"></i>Reset Draf</button>
                                <a href="{{ route('daftar_invoice') }}" class="btn btn-batal-custom"><i class="ri-close-line align-bottom me-1"></i>Batal</a>
                              </div>
                            </form>
                           </div>
                          </div>
                         </div>
                        </div>
                        <!--end col-->
                      </div>
                    <!--end row-->
                <!-- container-fluid -->

              {{-- @extends('layout.vendor-script') --}}
<script>
  // var jenisBarang = @json($jenisBarang);
</script>

{!! JsValidator::formRequest('App\Http\Requests\InvoiceRequest') !!}
@endsection

@section('plugins')
<!-- dropzone min -->
<script src="{{asset('libs/dropzone/dropzone-min.js')}}"></script>

<!-- cleave.js -->
<script src="{{asset('libs/cleave.js/cleave.min.js')}}"></script>


<!-- Sweet Alerts js -->
<script src="{{asset('libs/sweetalert2/sweetalert2.min.js')}}"></script>

{{-- Safe HTML Templates for Dynamic Item & Material Rows (immune to quotes/backticks/newlines) --}}
<template id="edit-template-options-material">
    <option value="">-- Pilih Material --</option>
    @if(isset($materials))
        @foreach($materials as $mat)
            <option value="{{ $mat->id }}" data-stok="{{ $mat->stok }}" data-satuan="{{ $mat->satuan }}">{{ $mat->kode_material }} - {{ $mat->jenis_material }} (Stok Max: {{ floor($mat->stok) == $mat->stok ? number_format($mat->stok, 0, '', '') : $mat->stok }})</option>
        @endforeach
    @endif
</template>
<template id="edit-template-options-barang">
    <option selected disabled value="">Pilih Item</option>
    @if(isset($jenisBarang))
        @foreach($jenisBarang as $jns)
            <option value="{{ $jns->id }}" data-kategori-id="{{ $jns->kategori_id }}">{{ $jns->jenis_barang }}</option>
        @endforeach
    @endif
</template>

{{-- choices.js & flatpickr --}}
<script src="{{asset('libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>
<script src="{{asset('libs/flatpickr/flatpickr.min.js')}}"></script>
<script src="{{asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
<script src="{{asset('js/halaman/update-invoice.js')}}?v=20261221"></script>
<script src="{{asset('js/halaman/invoice.js')}}"></script>
<script src="{{asset('js/halaman/draft-invoice-ibekami.js')}}"></script>

<script>
    // Logic untuk Material Dropdown (Auto-fill Satuan, Validasi Stok & Tampilkan Sisa Awal)
    $(document).on('change', '.material-select', function() {
        var selectedOption = $(this).find(':selected');
        var satuan = selectedOption.data('satuan');
        var stok = selectedOption.data('stok'); // Stok riil maksimum yg bisa diambil
        
        // Cari input terkait dalam row yang sama
        var row = $(this).closest('.material-row'); 
        row.find('.material-satuan').val(satuan);
        row.find('.material-qty').attr('max', stok);
        row.find('.material-qty').val(''); // Reset qty saat ganti material
        
        // Tampilkan label sisa stok tanpa nol tidak penting
        if(stok !== undefined && stok !== "") {
            row.find('.sisa-stok-info').show();
            row.find('.sisa-stok-angka').text(parseFloat(stok));
        } else {
            row.find('.sisa-stok-info').hide();
        }
    });

    function calcEditMaterialQty(row) {
        var panjang = parseFloat(row.find('.material-panjang').val());
        var lebar = parseFloat(row.find('.material-lebar').val());
        var productRow = row.closest('tr.product');
        if (!productRow.length) {
            productRow = row.closest('tr');
        }
        var itemQty = parseFloat(productRow.find('input[name="qty[]"], [id^="product-qty-"]').val()) || 1;

        if (!isNaN(panjang) && !isNaN(lebar)) {
            var hasil = (panjang * lebar) * itemQty;
            row.find('.material-qty').val(parseFloat(hasil.toFixed(4))).trigger('input');
        } else if (!isNaN(panjang)) {
            var hasil = panjang * itemQty;
            row.find('.material-qty').val(parseFloat(hasil.toFixed(4))).trigger('input');
        }
    }

    // Auto Hitung "Hasil" berdasarkan input Panjang, Lebar, dan Quantity
    $(document).on('input', '.material-panjang, .material-lebar', function() {
        calcEditMaterialQty($(this).closest('.material-row'));
    });

    $(document).on('input change', 'input[name="qty[]"], [id^="product-qty-"]', function() {
        var productRow = $(this).closest('tr.product');
        if (!productRow.length) {
            productRow = $(this).closest('tr');
        }
        productRow.find('.material-row').each(function() {
            calcEditMaterialQty($(this));
        });
    });

    // Validasi Qty/Hasil Input tidak boleh melebihi stok & Update Angka Sisa Secara Realtime
    $(document).on('input', '.material-qty', function() {
        var max = parseFloat($(this).attr('max'));
        var val = parseFloat($(this).val()) || 0; // Jika kosong anggap 0
        var row = $(this).closest('.material-row');
        
        if (!isNaN(max)) {
            if (val > max) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Kurang',
                    text: 'Jumlah material (Hasil) melebihi stok (Maksimal: ' + parseFloat(max) + ')',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                $(this).val(parseFloat(max));
                val = max; // Set val ke max agar sisa tidak minus
            }
            
            // Hitung dan update tampilan sisa. ParseFloat membunuh angka nol di belakang koma (misal: 10.00 -> 10)
            var sisa = max - val;
            row.find('.sisa-stok-angka').text(parseFloat(sisa.toFixed(4))); 
        }
    });

    // 1. BUAT MAPPING MATERIAL REQUIRED DI JAVASCRIPT
    const isMaterialRequiredMap = {};
    @if(isset($jenisBarang))
        @foreach ($jenisBarang as $jns)
            isMaterialRequiredMap["{{$jns->id}}"] = "{{$jns->is_material_required ?? 0}}";
        @endforeach
    @endif

    function updateMaterialVisibility($select) {
        var row = $select.closest('tr.product');
        if (typeof window.syncEditRowMaterialUI === 'function' && row.length) {
            window.syncEditRowMaterialUI(row);
        }
    }

    $(document).on('change', 'select[name^="barang_id"]', function() {
        updateMaterialVisibility($(this));
    });

    setTimeout(function() {
        $('select[name^="barang_id"]').each(function() {
            updateMaterialVisibility($(this));
        });
    }, 200);

    // Script Tambah Form Row Material Secara Dinamis dalam 1 Barang
    $(document).on('click', '.btn-tambah-material', function() {
        var index = $(this).data('index');
        var container = $(this).closest('td').find('.material-container-' + index + ' .material-box-wrapper');
        if (!container.length) {
            container = $(this).closest('td').find('.material-container-' + index);
        }
        var matTpl = document.getElementById('edit-template-options-material');
        var materialOptions = matTpl ? matTpl.innerHTML : '<option value="">-- Pilih Material --</option>';

        var newRow = `
            <div class="material-row mt-2 pt-2 border-top border-secondary border-opacity-25">
                <div class="row g-2 align-items-start">
                    <div class="col-xl-4 col-lg-12">
                        <select class="form-select form-select-sm inv-dark-control material-select" name="material_id[${index}][]" style="height: 32px !important; font-size: 12px !important;">
                            ${materialOptions}
                        </select>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-12">
                        <div class="d-flex align-items-center gap-1">
                            <input type="number" step="any" class="form-control form-control-sm inv-dark-control material-panjang" name="material_panjang[${index}][]" placeholder="P" style="height: 32px !important; font-size: 12px !important;">
                            <span class="text-muted fw-bold px-1">×</span>
                            <input type="number" step="any" class="form-control form-control-sm inv-dark-control material-lebar" name="material_lebar[${index}][]" placeholder="L" style="height: 32px !important; font-size: 12px !important;">
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-5">
                        <input type="number" step="any" class="form-control form-control-sm inv-dark-control inv-readonly material-qty" name="material_qty[${index}][]" placeholder="Hasil" min="0" style="height: 32px !important; font-size: 12px !important;">
                        <span class="text-danger fw-medium sisa-stok-info mt-1" style="font-size: 10.5px; display: none;">Sisa: <span class="sisa-stok-angka">0</span></span>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-4">
                        <input type="text" class="form-control form-control-sm inv-dark-control inv-readonly material-satuan" name="material_satuan[${index}][]" placeholder="Satuan" readonly style="height: 32px !important; font-size: 12px !important;">
                    </div>
                    <div class="col-xl-1 col-lg-1 col-3 text-end">
                        <button type="button" class="btn btn-sm btn-soft-danger btn-hapus-material w-100" style="padding: 4px 6px; height: 32px;" title="Hapus material">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.append(newRow);
    });

    // Menghapus baris form material
    $(document).on('click', '.btn-hapus-material', function() {
        $(this).closest('.material-row').remove();
    });


    // OVERRIDE FUNGSI new_link DARI update-invoice.js (gunakan UID unik agar tidak pernah bentrok ID)
    window._editItemUid = Math.max(
        document.querySelectorAll('#newlink tr.product').length,
        Array.from(document.querySelectorAll('#newlink tr.product')).reduce(function(maxId, row) {
            var rid = parseInt(row.id, 10) || 0;
            return rid > maxId ? rid : maxId;
        }, 0)
    );

    window.new_link = function() {
        var newlinkEl = document.getElementById("newlink");
        if (!newlinkEl) return;

        window._editItemUid++;
        var rowUid = window._editItemUid;
        var displayNum = document.querySelectorAll('#newlink tr.product').length + 1;

        var tr = document.createElement("tr");
        tr.id = rowUid;
        tr.className = "product";

        // 1. Ambil Opsi Material & Barang dari <template> aman HTML-escaped
        var matTpl = document.getElementById('edit-template-options-material');
        var materialOptions = matTpl ? matTpl.innerHTML : '<option value="">-- Pilih Material --</option>';

        var itemTpl = document.getElementById('edit-template-options-barang');
        var itemOptions = itemTpl ? itemTpl.innerHTML : '<option selected disabled value="">Pilih Item</option>';

        // 2. Template HTML Baris Baru dengan key index unik [rowUid] — selaras 100% dengan Tambah Invoice
        var template = `
            <th scope="row" class="product-id text-center fw-bold"><span class="product-id-badge">${displayNum}</span></th>
            <td class="text-start">
                <div class="mb-2">
                    <select class="form-select inv-dark-control" name="barang_id[${rowUid}]" id="productName-${rowUid}" required>
                        ${itemOptions}
                    </select>
                </div>
                <textarea class="form-control inv-dark-control mb-2" id="productDetails-${rowUid}" name="deskripsi_item[${rowUid}]" rows="2" placeholder="Deskripsi Item (Wajib Diisi)"></textarea>

                <!-- Toggle Material Per Item (Muncul saat Pilihan Pengerjaan = Custom) -->
                <div class="item-material-mode-wrap" role="group" aria-label="Pilihan material item ${displayNum}">
                    <input type="hidden" class="item-pakai-material-input" name="item_pakai_material[${rowUid}]" value="${($('#lokasi_pengerjaan').val() === 'vendor') ? '0' : '1'}">
                    <span class="item-material-mode-label">Mode Item:</span>
                    <div class="item-material-mode-group">
                        <button type="button" class="item-mat-mode-btn ${($('#lokasi_pengerjaan').val() === 'vendor') ? '' : 'active'}" data-mode="internal" aria-pressed="${($('#lokasi_pengerjaan').val() === 'vendor') ? 'false' : 'true'}">
                            <i class="ri-layers-line"></i> Dengan Material
                        </button>
                        <button type="button" class="item-mat-mode-btn ${($('#lokasi_pengerjaan').val() === 'vendor') ? 'active' : ''}" data-mode="vendor" aria-pressed="${($('#lokasi_pengerjaan').val() === 'vendor') ? 'true' : 'false'}">
                            <i class="ri-subtract-line"></i> Tanpa Material
                        </button>
                    </div>
                </div>

                <!-- KOLOM MULTI MATERIAL DI ITEM BARU -->
                <div class="materials-container material-container-${rowUid}" data-row-index="${rowUid}">
                    <div class="material-box-wrapper">
                        <div class="material-box-header">
                            <span class="material-box-title">Spesifikasi Material <span class="text-danger fw-bold" title="Wajib Diisi">*</span></span>
                            <span class="text-muted fs-11">P × L × Qty</span>
                        </div>
                        <div class="material-row pt-1">
                            <div class="row g-2 align-items-start">
                                <div class="col-xl-4 col-lg-12">
                                    <select class="form-select form-select-sm inv-dark-control material-select" name="material_id[${rowUid}][]" style="height: 32px !important; font-size: 12px !important;">
                                        ${materialOptions}
                                    </select>
                                </div>
                                <div class="col-xl-3 col-lg-6 col-12">
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="number" step="any" class="form-control form-control-sm inv-dark-control material-panjang" name="material_panjang[${rowUid}][]" placeholder="P" style="height: 32px !important; font-size: 12px !important;">
                                        <span class="text-muted fw-bold px-1">×</span>
                                        <input type="number" step="any" class="form-control form-control-sm inv-dark-control material-lebar" name="material_lebar[${rowUid}][]" placeholder="L" style="height: 32px !important; font-size: 12px !important;">
                                    </div>
                                </div>
                                <div class="col-xl-2 col-lg-3 col-5">
                                    <input type="number" step="any" class="form-control form-control-sm inv-dark-control inv-readonly material-qty" name="material_qty[${rowUid}][]" placeholder="Hasil" min="0" style="height: 32px !important; font-size: 12px !important;">
                                    <span class="text-danger fw-medium sisa-stok-info mt-1" style="font-size: 10.5px; display: none;">Sisa: <span class="sisa-stok-angka">0</span></span>
                                </div>
                                <div class="col-xl-2 col-lg-2 col-4">
                                    <input type="text" class="form-control form-control-sm inv-dark-control inv-readonly material-satuan" name="material_satuan[${rowUid}][]" placeholder="Satuan" readonly style="height: 32px !important; font-size: 12px !important;">
                                </div>
                                <div class="col-xl-1 col-lg-1 col-3 text-end">
                                    <button type="button" class="btn btn-sm btn-soft-danger btn-hapus-material w-100" style="padding: 4px 6px; height: 32px;" title="Hapus material">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-link text-decoration-none p-0 mt-2 btn-tambah-material fs-12 fw-semibold" data-index="${rowUid}">
                    <i class="ri-add-circle-line me-1"></i> Tambah Material Lainnya
                </button>
            </td>
            <td>
                <select class="form-select inv-dark-control" style="min-width: 95px;" name="satuan[${rowUid}]" id="satuan-${rowUid}" required>
                    <option value="">Pilih</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Set">Set</option>
                    <option value="Und">Und</option>
                    <option value="Blok">Blok</option>
                    <option value="Rim">Rim</option>
                    <option value="Lbr">Lbr</option>
                    <option value="Ktk">Ktk</option>
                    <option value="Unit">Unit</option>
                    <option value="Kg">Kg</option>
                    <option value="Lainnya">Lainnya</option>
                    <option value="Pax">Pax</option>
                </select>
            </td>
            <td>
                <input type="text" class="form-control inv-dark-control product-price numeric" id="productRate-${rowUid}" name="hrg[${rowUid}]" placeholder="Rp. 0.000" oninput="autoCalc(this)" onchange="autoCalc(this)" required />
            </td>
            <td>
                <input type="number" class="form-control inv-dark-control text-center fw-bold" id="product-qty-${rowUid}" value="1" min="1" step="any" name="qty[${rowUid}]" oninput="autoCalc(this)" onchange="autoCalc(this)" required>
            </td>
            <td class="text-end">
                <input type="text" class="form-control inv-dark-control inv-readonly product-line-price numeric text-end font-mono" id="productPrice-${rowUid}" name="jlh_hrg[${rowUid}]" placeholder="Rp.0.000" readonly />
            </td>
            <td class="product-removal text-center">
                <button type="button" class="btn btn-hapus-item" title="Hapus Baris Item">
                    <i class="ri-delete-bin-line"></i> Hapus
                </button>
            </td>
        `;

        tr.innerHTML = template;
        newlinkEl.appendChild(tr);

        // Init Choices.js langsung pada element baru (dibungkus try/catch agar tidak pernah memblokir)
        try {
            if (typeof Choices !== 'undefined') {
                var newProductSelect = tr.querySelector('select[name^="barang_id"]');
                if (newProductSelect) {
                    new Choices(newProductSelect, {
                        searchEnabled: true,
                        shouldSort: true,
                        searchResultLimit: 50,
                        position: 'bottom',
                        fuseOptions: { threshold: 0.35, ignoreLocation: true }
                    });
                }
            }
        } catch (err) {
            console.warn('Choices init skipped:', err);
        }

        // Init Cleave.js langsung pada input harga baru
        try {
            if (typeof Cleave !== 'undefined') {
                var newRateInput = tr.querySelector('.product-price');
                if (newRateInput) {
                    new Cleave(newRateInput, {
                        numeral: true,
                        numeralThousandsGroupStyle: 'thousand'
                    });
                }
            }
        } catch (err) {
            console.warn('Cleave init skipped:', err);
        }

        if (typeof remove === 'function') {
            try { remove(); } catch (e) {}
        }
        if (typeof syncEditLokasiPengerjaan === 'function') {
            syncEditLokasiPengerjaan();
        }
    };

    window.syncEditRowMaterialUI = function($row) {
        var lokasi = $('#lokasi_pengerjaan').val() || 'internal';
        var $modeWrap = $row.find('.item-material-mode-wrap');
        var $modeInput = $row.find('input.item-pakai-material-input');
        var $matContainer = $row.find('.materials-container, [class*="material-container-"]');
        var $matRows = $matContainer.find('.material-row');
        var $tambahBtn = $row.find('.add-material, .btn-tambah-material');

        if (lokasi === 'custom') {
            $modeWrap.css('display', 'flex');
            var useMat = String($modeInput.val()) === '1';
            $modeWrap.find('.item-mat-mode-btn').removeClass('active').attr('aria-pressed', 'false');
            $modeWrap.find('.item-mat-mode-btn[data-mode="' + (useMat ? 'internal' : 'vendor') + '"]').addClass('active').attr('aria-pressed', 'true');

            if (useMat) {
                $matContainer.show();
                $matRows.show();
                $tambahBtn.show();
            } else {
                $matContainer.hide();
                $tambahBtn.hide();
                $matContainer.find('select.material-select').val('').removeAttr('required').removeClass('is-invalid');
                $matContainer.find('input.material-panjang, input.material-lebar, input.material-qty').val('').removeAttr('required').removeClass('is-invalid');
            }
        } else if (lokasi === 'vendor') {
            $modeWrap.hide();
            $matContainer.hide();
            $tambahBtn.hide();
            $matContainer.find('select.material-select').val('').removeAttr('required').removeClass('is-invalid');
            $matContainer.find('input.material-panjang, input.material-lebar, input.material-qty').val('').removeAttr('required').removeClass('is-invalid');
        } else {
            $modeWrap.hide();
            $matContainer.show();
            $matRows.show();
            $tambahBtn.show();
        }
    };

    window.syncEditLokasiPengerjaan = function() {
        var lokasi = $('#lokasi_pengerjaan').val() || 'internal';
        var hintEl = $('#lokasi-pengerjaan-hint');
        if (hintEl.length) {
            if (lokasi === 'vendor') {
                hintEl.text('Tanpa material: input bahan/material & ukuran tidak wajib dan tidak akan ditampilkan pada hasil cetak invoice.');
            } else if (lokasi === 'custom') {
                hintEl.text('Custom: atur masing-masing item di bawah apakah memakai material atau tanpa material.');
            } else {
                hintEl.text('Dengan material: input bahan/material dan ukuran wajib diisi serta akan ditampilkan pada hasil cetak invoice.');
            }
        }
        $('#newlink tr.product').each(function() {
            var $row = $(this);
            var $modeInput = $row.find('input.item-pakai-material-input');
            if (lokasi === 'internal') {
                $modeInput.val('1');
            } else if (lokasi === 'vendor') {
                $modeInput.val('0');
            }
            window.syncEditRowMaterialUI($row);
        });
    };

    $(document).on('click', '.item-mat-mode-btn', function() {
        var $btn = $(this);
        var mode = $btn.data('mode');
        var $row = $btn.closest('tr.product');
        $row.find('input.item-pakai-material-input').val(mode === 'internal' ? '1' : '0');
        window.syncEditRowMaterialUI($row);
    });

    $(document).on('change', '#lokasi_pengerjaan', window.syncEditLokasiPengerjaan);
    $(document).ready(window.syncEditLokasiPengerjaan);

    document.addEventListener("DOMContentLoaded", function () {
        let dateField = document.getElementById("date-field");
        let timeField = document.getElementById("time-field");
        if (typeof flatpickr !== 'undefined') {
            if (dateField) {
                flatpickr(dateField, {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                    disableMobile: true,
                    position: "auto center"
                });
            }
            if (timeField) {
                flatpickr(timeField, {
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    allowInput: true,
                    disableMobile: true,
                    position: "auto center",
                    defaultDate: timeField.value || "{{ $jam }}"
                });
            }
        }

        function checkAdminSignature() {
            var adminSelect = document.getElementById('choices-admin');
            var alertContainer = document.getElementById('admin-signature-alert');
            if (!adminSelect || !alertContainer) return;
            
            var selectedOption = adminSelect.options[adminSelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                alertContainer.style.display = 'none';
                alertContainer.innerHTML = '';
                return;
            }
            
            var hasSig = selectedOption.getAttribute('data-has-signature') === '1';
            var adminName = selectedOption.getAttribute('data-admin-name') || selectedOption.text;
            
            if (hasSig) {
                alertContainer.style.display = 'block';
                alertContainer.innerHTML = `
                    <div class="d-flex align-items-center text-success py-1 px-2 rounded mt-1" style="background-color: rgba(25, 135, 84, 0.1); border: 1px solid rgba(25, 135, 84, 0.2); font-size: 0.82rem;">
                        <i class="ri-checkbox-circle-fill me-2 fs-6 text-success"></i>
                        <span>Tanda tangan digital <strong>${adminName}</strong> tersedia & akan otomatis tampil saat invoice Lunas.</span>
                    </div>
                `;
            } else {
                alertContainer.style.display = 'block';
                alertContainer.innerHTML = `
                    <div class="d-flex align-items-center text-warning py-1 px-2 rounded mt-1" style="background-color: rgba(255, 193, 7, 0.1); border: 1px solid rgba(255, 193, 7, 0.3); font-size: 0.82rem;">
                        <i class="ri-alert-fill me-2 fs-6 text-warning"></i>
                        <span><strong>Perhatian:</strong> Admin <strong>${adminName}</strong> belum memiliki tanda tangan digital. Invoice tidak akan menampilkan tanda tangan digital sebelum diunggah di menu Karyawan.</span>
                    </div>
                `;
            }
        }

        var adminSelectEl = document.getElementById('choices-admin');
        if (adminSelectEl) {
            adminSelectEl.addEventListener('change', checkAdminSignature);
            checkAdminSignature();
        }

        // Initialize Theme Synchronization
        initInvoiceTheme();
    });

    // Theme Management (Synchronized with Dashboard & Daftar Invoice)
    function initInvoiceTheme() {
        var savedTheme = 'dark';
        try {
            savedTheme = localStorage.getItem('ibekami_dash_theme') || (document.body.classList.contains('theme-light') ? 'light' : 'dark');
        } catch(e) {
            savedTheme = 'dark';
        }
        applyThemeDOM(savedTheme);
    }

    function applyThemeDOM(theme) {
        var isLight = theme === 'light';
        if (document.body) {
            document.body.classList.toggle('theme-light', isLight);
            document.body.classList.toggle('theme-dark', !isLight);
        }
        document.documentElement.classList.toggle('theme-light', isLight);
        document.documentElement.classList.toggle('theme-dark', !isLight);
        document.documentElement.setAttribute('data-theme', theme);
        document.documentElement.setAttribute('data-layout-mode', theme);
        document.documentElement.setAttribute('data-sidebar', isLight ? 'light' : 'dark');
        try {
            localStorage.setItem('ibekami_dash_theme', theme);
            sessionStorage.setItem('data-layout-mode', theme);
            sessionStorage.setItem('data-sidebar', isLight ? 'light' : 'dark');
        } catch(e) {}

        var btnText = document.getElementById('theme-toggle-text');
        var btnIcon = document.getElementById('theme-toggle-icon');
        if (btnText) btnText.textContent = isLight ? 'Mode Gelap' : 'Mode Terang';
        if (btnIcon) {
            btnIcon.className = isLight ? 'ri-moon-line fs-14' : 'ri-sun-line fs-14';
        }
    }

    var isThemeTransitioning = false;
    function toggleDashboardTheme(event) {
        if (isThemeTransitioning) return;
        isThemeTransitioning = true;

        var current = 'dark';
        try {
            current = localStorage.getItem('ibekami_dash_theme') || (document.body.classList.contains('theme-light') ? 'light' : 'dark');
        } catch (e) {
            current = document.body.classList.contains('theme-light') ? 'light' : 'dark';
        }
        var targetTheme = current === 'light' ? 'dark' : 'light';

        var supportsViewTransition = typeof document.startViewTransition === 'function';
        var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!supportsViewTransition || prefersReducedMotion) {
            applyThemeDOM(targetTheme);
            try {
                localStorage.setItem('ibekami_dash_theme', targetTheme);
            } catch(e) {}
            isThemeTransitioning = false;
            return;
        }

        var btn = document.getElementById('btn-theme-toggle');
        if (btn) btn.classList.add('theme-switching');

        var x = window.innerWidth / 2;
        var y = window.innerHeight / 2;
        if (event && event.clientX && event.clientY) {
            x = event.clientX;
            y = event.clientY;
        } else if (btn) {
            var rect = btn.getBoundingClientRect();
            x = rect.left + rect.width / 2;
            y = rect.top + rect.height / 2;
        }

        var endRadius = Math.hypot(
            Math.max(x, window.innerWidth - x),
            Math.max(y, window.innerHeight - y)
        );

        try {
            var transition = document.startViewTransition(function() {
                applyThemeDOM(targetTheme);
                try {
                    localStorage.setItem('ibekami_dash_theme', targetTheme);
                } catch(e) {}
            });

            if (transition && typeof transition.ready !== 'undefined') {
                Promise.resolve(transition.ready).then(function() {
                    document.documentElement.animate(
                        {
                            clipPath: [
                                'circle(0px at ' + x + 'px ' + y + 'px)',
                                'circle(' + endRadius + 'px at ' + x + 'px ' + y + 'px)'
                            ]
                        },
                        {
                            duration: 500,
                            easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)',
                            pseudoElement: '::view-transition-new(root)'
                        }
                    ).finished.finally(function() {
                        if (btn) btn.classList.remove('theme-switching');
                        isThemeTransitioning = false;
                    });
                }).catch(function() {
                    if (btn) btn.classList.remove('theme-switching');
                    isThemeTransitioning = false;
                });
            } else {
                if (btn) btn.classList.remove('theme-switching');
                isThemeTransitioning = false;
            }
        } catch (err) {
            applyThemeDOM(targetTheme);
            try {
                localStorage.setItem('ibekami_dash_theme', targetTheme);
            } catch(e) {}
            if (btn) btn.classList.remove('theme-switching');
            isThemeTransitioning = false;
        }
    }

    // Handler Pilihan Layanan (Reguler / Express) & Pengantaran (Ambil di Tempat / Dikirim) pada Edit Invoice
    (function initEditInvoiceLayanan() {
        var selectLayanan = document.getElementById('select-layanan');
        var expressRow = document.getElementById('div-biaya-express-row');
        var expressInput = document.getElementById('input-biaya-express');
        var selectPengantaran = document.getElementById('select-pengantaran');
        var ongkirRow = document.getElementById('div-ongkir-row');
        var alamatRow = document.getElementById('div-alamat-pengiriman-row');
        var ongkirInput = document.getElementById('input-ongkir');

        if (!selectLayanan || !expressRow || !expressInput) return;

        function parseNum(val) {
            if (val === null || val === undefined) return 0;
            var digits = String(val).replace(/[^0-9]/g, '');
            return digits ? parseInt(digits, 10) : 0;
        }

        function formatNum(num) {
            return Math.round(num || 0).toLocaleString('id-ID');
        }

        // Override totalPembayaran secara langsung agar kebal cache JS dan selalu menghitung Express + Ongkir
        window.totalPembayaran = function () {
            var totalHargaElem = document.getElementById('total-harga');
            var totalHarga = totalHargaElem ? parseNum(totalHargaElem.value) : 0;
            var selectLain = document.getElementById('choices-potongan');
            var inputPotElem = document.getElementById('input-potongan');
            var inputPotongan = inputPotElem ? parseNum(inputPotElem.value) : 0;
            var total = totalHarga;

            if (selectLain) {
                if (selectLain.value === 'Diskon') {
                    total = Math.max(0, totalHarga - Math.round((inputPotongan * totalHarga) / 100));
                } else if (selectLain.value === 'Potongan') {
                    total = Math.max(0, totalHarga - inputPotongan);
                } else if (selectLain.value === 'PPN') {
                    total = totalHarga + Math.round((inputPotongan * totalHarga) / 100);
                }
            }

            var biayaExpress = (selectLayanan && selectLayanan.value === 'Express') ? parseNum(expressInput.value) : 0;
            var biayaOngkir = (selectPengantaran && selectPengantaran.value === 'Dikirim' && ongkirInput) ? parseNum(ongkirInput.value) : 0;

            total = total + biayaExpress + biayaOngkir;

            var totalPemElem = document.getElementById('total-pembelian');
            if (totalPemElem) {
                totalPemElem.value = formatNum(total);
            }

            if (typeof window.sisaPembayaran === 'function') {
                window.sisaPembayaran();
            } else {
                var sisaElem = document.getElementById('sisa-pembayaran');
                var dpElem = document.getElementById('input-dp');
                var jnsPemElem = document.getElementById('choices-payment-type');
                var jnsPem = jnsPemElem ? jnsPemElem.value : '';
                if (sisaElem) {
                    if (jnsPem === 'Cash Lunas' || jnsPem === 'Transfer Lunas') {
                        sisaElem.value = '0';
                    } else {
                        var dpVal = dpElem ? parseNum(dpElem.value) : 0;
                        sisaElem.value = formatNum(Math.max(0, total - dpVal));
                    }
                }
            }
        };

        function syncEditLayanan(isUserChange) {
            var val = selectLayanan.value || 'Reguler';
            if (val === 'Express') {
                expressRow.style.display = 'flex';
                var digits = (expressInput.value || '').toString().replace(/[^0-9]/g, '');
                if (isUserChange && (digits === '' || digits === '0')) {
                    expressInput.value = '60.000';
                }
            } else {
                expressRow.style.display = 'none';
                expressInput.value = '0';
            }
            window.totalPembayaran();
        }

        selectLayanan.addEventListener('change', function () {
            syncEditLayanan(true);
        });

        expressInput.addEventListener('input', function () {
            var raw = expressInput.value.toString().replace(/[^0-9]/g, '');
            if (raw !== '') {
                expressInput.value = parseInt(raw, 10).toLocaleString('id-ID');
            }
            window.totalPembayaran();
        });

        if (selectPengantaran && ongkirRow && alamatRow && ongkirInput) {
            selectPengantaran.addEventListener('change', function () {
                if (selectPengantaran.value === 'Dikirim') {
                    ongkirRow.style.display = 'flex';
                    alamatRow.style.display = 'flex';
                } else {
                    ongkirRow.style.display = 'none';
                    alamatRow.style.display = 'none';
                    ongkirInput.value = '0';
                }
                window.totalPembayaran();
            });

            ongkirInput.addEventListener('input', function () {
                var raw = ongkirInput.value.toString().replace(/[^0-9]/g, '');
                if (raw !== '') {
                    ongkirInput.value = parseInt(raw, 10).toLocaleString('id-ID');
                }
                window.totalPembayaran();
            });
        }
    })();
</script>
@endsection