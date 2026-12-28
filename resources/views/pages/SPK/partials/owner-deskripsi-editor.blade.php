@php
  $initialDeskripsi = old('deskripsi', $initialDeskripsi ?? '');
@endphp

<style>
  .ibk-word-shell {
    border: 1px solid var(--ibk-border);
    border-radius: 12px;
    background: var(--ibk-input-bg);
    overflow: visible;
  }
  .ibk-word-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    padding: 10px 12px;
    border-bottom: 1px solid var(--ibk-border);
    background: var(--ibk-surface);
    border-radius: 12px 12px 0 0;
  }
  .ibk-word-sep {
    width: 1px;
    height: 22px;
    background: var(--ibk-border);
    margin: 0 2px;
    flex-shrink: 0;
  }
  .ibk-word-select {
    height: 32px;
    padding: 0 24px 0 10px;
    border-radius: 7px;
    border: 1px solid var(--ibk-border);
    background: var(--ibk-input-bg);
    color: var(--ibk-text);
    font-size: 12.5px;
    font-weight: 500;
    cursor: pointer;
    outline: none;
  }
  .ibk-word-select:focus {
    border-color: var(--ibk-brand);
  }
  .ibk-word-btn {
    min-width: 32px;
    height: 32px;
    padding: 0 8px;
    border-radius: 7px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--ibk-text);
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: background-color 140ms ease, border-color 140ms ease, color 140ms ease;
  }
  .ibk-word-btn:hover {
    background: var(--ibk-surface-hover);
    border-color: var(--ibk-border);
  }
  .ibk-word-btn.is-active {
    background: var(--ibk-brand-soft);
    border-color: var(--ibk-brand-border);
    color: var(--ibk-brand-text);
  }
  .ibk-word-btn-accent {
    background: rgba(59, 130, 246, 0.14);
    border: 1px solid rgba(59, 130, 246, 0.34);
    color: #3B82F6;
    padding: 0 10px;
    font-size: 12.5px;
  }
  .ibk-word-btn-accent:hover {
    background: rgba(59, 130, 246, 0.22);
    border-color: rgba(59, 130, 246, 0.5);
    color: #2563EB;
  }
  .ibk-word-color-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
  }
  .ibk-word-color-input {
    position: absolute;
    inset: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
  }
  .ibk-word-color-bar {
    display: block;
    width: 14px;
    height: 3px;
    border-radius: 2px;
    background: #EF4444;
    margin-top: -2px;
  }
  .ibk-word-table-tools {
    display: none;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    background: rgba(59, 130, 246, 0.08);
    border-bottom: 1px solid rgba(59, 130, 246, 0.22);
    font-size: 12px;
  }
  .ibk-word-table-tools.is-visible {
    display: flex;
  }
  .ibk-word-table-tools-label {
    font-weight: 700;
    color: #3B82F6;
    margin-right: 4px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .ibk-word-canvas {
    padding: 16px;
    background: var(--ibk-input-bg);
    border-radius: 0 0 12px 12px;
  }
  .ibk-table-picker-wrap {
    position: relative;
    display: inline-flex;
  }
  .ibk-table-picker-popover {
    display: none;
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    z-index: 1060;
    padding: 12px 14px 14px;
    border-radius: 12px;
    background: #1B2030;
    border: 1px solid rgba(148, 163, 184, 0.22);
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.42);
    min-width: 196px;
  }
  .theme-light .ibk-table-picker-popover {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14);
  }
  .ibk-table-picker-popover.is-open {
    display: block;
  }
  .ibk-table-picker-label {
    text-align: center;
    font-size: 12.5px;
    font-weight: 700;
    color: #F8FAFC;
    margin-bottom: 10px;
    letter-spacing: 0.01em;
  }
  .theme-light .ibk-table-picker-label {
    color: #1E293B;
  }
  .ibk-table-picker-grid {
    display: grid;
    grid-template-columns: repeat(6, 22px);
    gap: 5px;
    justify-content: center;
  }
  .ibk-table-picker-cell {
    width: 22px;
    height: 22px;
    border-radius: 4px;
    border: 1px solid rgba(148, 163, 184, 0.28);
    background: rgba(255, 255, 255, 0.03);
    cursor: pointer;
    transition: background-color 90ms ease, border-color 90ms ease, transform 90ms ease;
  }
  .theme-light .ibk-table-picker-cell {
    border-color: #CBD5E1;
    background: #F8FAFC;
  }
  .ibk-table-picker-cell.is-highlighted {
    background: rgba(99, 102, 241, 0.48);
    border-color: #818CF8;
  }
  .theme-light .ibk-table-picker-cell.is-highlighted {
    background: rgba(234, 88, 12, 0.22);
    border-color: #EA580C;
  }
  .ibk-word-paper {
    background: #FFFFFF;
    color: #111827;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    min-height: 260px;
    padding: 20px 24px;
    font-family: 'Times New Roman', Georgia, serif;
    font-size: 14px;
    line-height: 1.65;
    outline: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    overflow-x: auto;
  }
  .ibk-word-paper:empty::before {
    content: attr(data-placeholder);
    color: #9CA3AF;
    pointer-events: none;
  }
  .ibk-word-paper table {
    width: 100%;
    border-collapse: collapse;
    margin: 12px 0;
  }
  .ibk-word-paper th,
  .ibk-word-paper td {
    border: 1px solid #374151;
    padding: 8px 10px;
    vertical-align: top;
    min-width: 60px;
  }
  .ibk-word-paper th {
    background: #F9FAFB;
    font-weight: 700;
    text-align: center;
  }
  .ibk-word-paper ul,
  .ibk-word-paper ol {
    padding-left: 22px;
    margin: 6px 0;
  }
</style>

<div class="col-12 mt-2 d-none" id="ownerDeskripsiWrapper">
  <label class="tokabe-label d-flex align-items-center gap-2 mb-1">
    <i class="ri-file-word-2-line" style="color: var(--ibk-brand);"></i>
    <span>Deskripsi (Rich Text)</span>
  </label>
  <small class="text-muted fs-12 d-block mb-2">
    Tulis deskripsi atau rincian instruksi kerja layaknya di Microsoft Word (tebal, miring, garis bawah, ukuran huruf, rata teks, tambah/hapus baris &amp; kolom tabel). Klik di dalam sel tabel untuk memunculkan <strong>Alat Tabel</strong>.
  </small>

  <div class="ibk-word-shell" id="ownerWordEditorShell">
    {{-- Toolbar --}}
    <div class="ibk-word-toolbar" role="toolbar" aria-label="Editor Deskripsi SPK Owner">
      <select class="ibk-word-select" id="wordFormatBlock" title="Gaya Paragraf">
        <option value="P">Normal</option>
        <option value="H1">Heading 1</option>
        <option value="H2">Heading 2</option>
        <option value="H3">Heading 3</option>
      </select>

      <select class="ibk-word-select" id="wordFontSize" title="Ukuran Huruf">
        <option value="">Ukuran</option>
        <option value="2">12 px</option>
        <option value="3">14 px</option>
        <option value="4">16 px</option>
        <option value="5">18 px</option>
        <option value="6">24 px</option>
      </select>

      <span class="ibk-word-sep" aria-hidden="true"></span>

      <button type="button" class="ibk-word-btn" data-cmd="bold" title="Tebal (Ctrl+B)"><strong>B</strong></button>
      <button type="button" class="ibk-word-btn" data-cmd="italic" title="Miring (Ctrl+I)"><em>I</em></button>
      <button type="button" class="ibk-word-btn" data-cmd="underline" title="Garis Bawah (Ctrl+U)"><u>U</u></button>
      <button type="button" class="ibk-word-btn" data-cmd="strikeThrough" title="Coret"><s>S</s></button>

      <div class="ibk-word-color-wrap" title="Warna Teks">
        <button type="button" class="ibk-word-btn flex-column" style="gap:0; line-height: 1.1;" tabindex="-1">
          <span>A</span>
          <span class="ibk-word-color-bar" id="wordColorPreview"></span>
        </button>
        <input type="color" class="ibk-word-color-input" id="wordForeColor" value="#111827" aria-label="Pilih Warna Teks">
      </div>

      <span class="ibk-word-sep" aria-hidden="true"></span>

      <button type="button" class="ibk-word-btn" data-cmd="justifyLeft" title="Rata Kiri"><i class="ri-align-left"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="justifyCenter" title="Rata Tengah"><i class="ri-align-center"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="justifyRight" title="Rata Kanan"><i class="ri-align-right"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="justifyFull" title="Rata Kanan-Kiri"><i class="ri-align-justify"></i></button>

      <span class="ibk-word-sep" aria-hidden="true"></span>

      <button type="button" class="ibk-word-btn" data-cmd="insertUnorderedList" title="Daftar Poin"><i class="ri-list-unordered"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="insertOrderedList" title="Daftar Nomor"><i class="ri-list-ordered"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="outdent" title="Kurangi Indentasi"><i class="ri-indent-decrease"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="indent" title="Tambah Indentasi"><i class="ri-indent-increase"></i></button>

      <span class="ibk-word-sep" aria-hidden="true"></span>

      <div class="ibk-table-picker-wrap" id="wordTablePickerWrap">
        <button type="button" class="ibk-word-btn ibk-word-btn-accent" id="wordInsertTableBtn" title="Sisipkan Tabel" aria-expanded="false" aria-haspopup="true">
          <i class="ri-table-2"></i>
          <span>Tabel</span>
        </button>
        <div class="ibk-table-picker-popover" id="wordTablePickerPopover" role="dialog" aria-label="Pilih Ukuran Tabel">
          <div class="ibk-table-picker-label" id="wordTablePickerLabel">Pilih Ukuran Tabel</div>
          <div class="ibk-table-picker-grid" id="wordTablePickerGrid"></div>
        </div>
      </div>

      <span class="ibk-word-sep" aria-hidden="true"></span>

      <button type="button" class="ibk-word-btn" data-cmd="undo" title="Urungkan (Ctrl+Z)"><i class="ri-arrow-go-back-line"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="redo" title="Ulangi (Ctrl+Y)"><i class="ri-arrow-go-forward-line"></i></button>
      <button type="button" class="ibk-word-btn" data-cmd="removeFormat" title="Hapus Format"><i class="ri-format-clear"></i></button>
    </div>

    {{-- Alat Tabel Kontekstual --}}
    <div class="ibk-word-table-tools" id="wordTableTools">
      <span class="ibk-word-table-tools-label"><i class="ri-table-line"></i> Alat Tabel:</span>
      <button type="button" class="ibk-word-btn" id="wordAddRowBelowBtn" title="Tambah Baris di Bawah"><i class="ri-insert-row-bottom"></i> + Baris</button>
      <button type="button" class="ibk-word-btn" id="wordDelRowBtn" title="Hapus Baris Ini"><i class="ri-delete-row"></i> - Baris</button>
      <button type="button" class="ibk-word-btn" id="wordAddColRightBtn" title="Tambah Kolom di Kanan"><i class="ri-insert-column-right"></i> + Kolom</button>
      <button type="button" class="ibk-word-btn" id="wordDelColBtn" title="Hapus Kolom Ini"><i class="ri-delete-column"></i> - Kolom</button>
      <button type="button" class="ibk-word-btn text-danger" id="wordDelTableBtn" title="Hapus Seluruh Tabel"><i class="ri-delete-bin-line"></i> Hapus Tabel</button>
    </div>

    {{-- Area Kertas Editor --}}
    <div class="ibk-word-canvas">
      <div
        id="ownerDeskripsiEditor"
        class="ibk-word-paper"
        contenteditable="true"
        data-placeholder="Tulis deskripsi pekerjaan, instruksi, atau sisipkan tabel di sini..."
      >{!! $initialDeskripsi !!}</div>
    </div>
  </div>

  <textarea name="deskripsi" id="ownerDeskripsiInput" class="d-none">{!! $initialDeskripsi !!}</textarea>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var editor = document.getElementById('ownerDeskripsiEditor');
    var hiddenTextarea = document.getElementById('ownerDeskripsiInput');
    var toolbar = document.querySelector('#ownerWordEditorShell .ibk-word-toolbar');
    var tableTools = document.getElementById('wordTableTools');
    var activeCell = null;

    if (!editor || !hiddenTextarea || !toolbar) return;

    function syncDeskripsiValue() {
      var html = editor.innerHTML.trim();
      if (html === '<br>' || html === '<p><br></p>') {
        html = '';
      }
      hiddenTextarea.value = html;
    }

    function updateTableToolsVisibility() {
      var sel = window.getSelection();
      var node = sel && sel.anchorNode ? sel.anchorNode : null;
      var cell = null;
      while (node && node !== editor) {
        if (node.nodeType === 1 && (node.tagName === 'TD' || node.tagName === 'TH')) {
          cell = node;
          break;
        }
        node = node.parentNode;
      }
      activeCell = cell;
      if (tableTools) {
        tableTools.classList.toggle('is-visible', !!cell);
      }
    }

    // Tombol toolbar berbasis execCommand
    toolbar.querySelectorAll('button[data-cmd]').forEach(function (btn) {
      btn.addEventListener('mousedown', function (e) {
        e.preventDefault();
      });
      btn.addEventListener('click', function () {
        editor.focus();
        document.execCommand(btn.getAttribute('data-cmd'), false, null);
        syncDeskripsiValue();
      });
    });

    var formatSelect = document.getElementById('wordFormatBlock');
    if (formatSelect) {
      formatSelect.addEventListener('change', function () {
        editor.focus();
        document.execCommand('formatBlock', false, this.value);
        syncDeskripsiValue();
      });
    }

    var sizeSelect = document.getElementById('wordFontSize');
    if (sizeSelect) {
      sizeSelect.addEventListener('change', function () {
        if (!this.value) return;
        editor.focus();
        document.execCommand('fontSize', false, this.value);
        this.value = '';
        syncDeskripsiValue();
      });
    }

    var colorInput = document.getElementById('wordForeColor');
    var colorPreview = document.getElementById('wordColorPreview');
    if (colorInput) {
      colorInput.addEventListener('input', function () {
        if (colorPreview) colorPreview.style.background = this.value;
        editor.focus();
        document.execCommand('foreColor', false, this.value);
        syncDeskripsiValue();
      });
    }

    // Sisipkan Tabel baru melalui Grid Picker 6x6 (seperti Microsoft Word)
    var insertTableBtn = document.getElementById('wordInsertTableBtn');
    var tablePickerWrap = document.getElementById('wordTablePickerWrap');
    var tablePickerPopover = document.getElementById('wordTablePickerPopover');
    var tablePickerGrid = document.getElementById('wordTablePickerGrid');
    var tablePickerLabel = document.getElementById('wordTablePickerLabel');
    var savedRange = null;
    var GRID_ROWS = 6;
    var GRID_COLS = 6;

    function saveEditorSelection() {
      var sel = window.getSelection();
      if (sel && sel.rangeCount > 0) {
        var r = sel.getRangeAt(0);
        if (editor.contains(r.commonAncestorContainer)) {
          savedRange = r.cloneRange();
        }
      }
    }

    function restoreEditorSelection() {
      editor.focus();
      if (savedRange) {
        var sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(savedRange);
      }
    }

    function highlightGrid(hoverRow, hoverCol) {
      if (!tablePickerGrid) return;
      tablePickerGrid.querySelectorAll('.ibk-table-picker-cell').forEach(function (cell) {
        var r = parseInt(cell.getAttribute('data-row'), 10);
        var c = parseInt(cell.getAttribute('data-col'), 10);
        cell.classList.toggle('is-highlighted', r <= hoverRow && c <= hoverCol);
      });
      if (tablePickerLabel) {
        tablePickerLabel.textContent = (hoverRow > 0 && hoverCol > 0)
          ? (hoverRow + ' Baris × ' + hoverCol + ' Kolom')
          : 'Pilih Ukuran Tabel';
      }
    }

    function closeTablePicker() {
      if (tablePickerPopover) tablePickerPopover.classList.remove('is-open');
      if (insertTableBtn) insertTableBtn.setAttribute('aria-expanded', 'false');
      highlightGrid(0, 0);
    }

    function insertWordTable(rows, cols) {
      var html = '<table><thead><tr>';
      for (var c = 1; c <= cols; c++) {
        html += '<th>Kolom ' + c + '</th>';
      }
      html += '</tr></thead><tbody>';
      for (var r = 1; r < rows; r++) {
        html += '<tr>';
        for (var c2 = 1; c2 <= cols; c2++) {
          html += '<td>&nbsp;</td>';
        }
        html += '</tr>';
      }
      html += '</tbody></table><p><br></p>';

      restoreEditorSelection();
      document.execCommand('insertHTML', false, html);
      syncDeskripsiValue();
      updateTableToolsVisibility();
      closeTablePicker();
    }

    if (tablePickerGrid) {
      for (var gr = 1; gr <= GRID_ROWS; gr++) {
        for (var gc = 1; gc <= GRID_COLS; gc++) {
          (function (r, c) {
            var cell = document.createElement('div');
            cell.className = 'ibk-table-picker-cell';
            cell.setAttribute('data-row', String(r));
            cell.setAttribute('data-col', String(c));
            cell.setAttribute('title', r + ' Baris × ' + c + ' Kolom');
            cell.addEventListener('mouseenter', function () {
              highlightGrid(r, c);
            });
            cell.addEventListener('mousedown', function (e) {
              e.preventDefault();
            });
            cell.addEventListener('click', function (e) {
              e.stopPropagation();
              insertWordTable(r, c);
            });
            tablePickerGrid.appendChild(cell);
          })(gr, gc);
        }
      }
      tablePickerGrid.addEventListener('mouseleave', function () {
        highlightGrid(0, 0);
      });
    }

    if (insertTableBtn && tablePickerPopover) {
      insertTableBtn.addEventListener('mousedown', function (e) {
        e.preventDefault();
        saveEditorSelection();
      });
      insertTableBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = tablePickerPopover.classList.toggle('is-open');
        insertTableBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (isOpen) {
          highlightGrid(0, 0);
        }
      });
      document.addEventListener('click', function (e) {
        if (tablePickerWrap && !tablePickerWrap.contains(e.target)) {
          closeTablePicker();
        }
      });
    }

    // Alat Tabel: Tambah/Hapus Baris & Kolom
    var addRowBtn = document.getElementById('wordAddRowBelowBtn');
    var delRowBtn = document.getElementById('wordDelRowBtn');
    var addColBtn = document.getElementById('wordAddColRightBtn');
    var delColBtn = document.getElementById('wordDelColBtn');
    var delTableBtn = document.getElementById('wordDelTableBtn');

    if (addRowBtn) {
      addRowBtn.addEventListener('click', function () {
        if (!activeCell) return;
        var row = activeCell.parentNode;
        var table = row.closest('table');
        if (!table) return;
        var newRow = document.createElement('tr');
        for (var i = 0; i < row.cells.length; i++) {
          var td = document.createElement('td');
          td.innerHTML = '&nbsp;';
          newRow.appendChild(td);
        }
        if (row.parentNode.tagName === 'THEAD') {
          var tbody = table.querySelector('tbody') || table.appendChild(document.createElement('tbody'));
          tbody.insertBefore(newRow, tbody.firstChild);
        } else {
          row.parentNode.insertBefore(newRow, row.nextSibling);
        }
        syncDeskripsiValue();
      });
    }

    if (delRowBtn) {
      delRowBtn.addEventListener('click', function () {
        if (!activeCell) return;
        var row = activeCell.parentNode;
        var table = row.closest('table');
        if (!table) return;
        if (table.rows.length <= 1) {
          table.remove();
        } else {
          row.remove();
        }
        activeCell = null;
        updateTableToolsVisibility();
        syncDeskripsiValue();
      });
    }

    if (addColBtn) {
      addColBtn.addEventListener('click', function () {
        if (!activeCell) return;
        var colIndex = activeCell.cellIndex;
        var table = activeCell.closest('table');
        if (!table) return;
        Array.from(table.rows).forEach(function (r) {
          var isHeader = r.parentNode && r.parentNode.tagName === 'THEAD';
          var cell = document.createElement(isHeader ? 'th' : 'td');
          cell.innerHTML = isHeader ? 'Kolom Baru' : '&nbsp;';
          var refCell = r.cells[colIndex + 1] || null;
          r.insertBefore(cell, refCell);
        });
        syncDeskripsiValue();
      });
    }

    if (delColBtn) {
      delColBtn.addEventListener('click', function () {
        if (!activeCell) return;
        var colIndex = activeCell.cellIndex;
        var table = activeCell.closest('table');
        if (!table) return;
        if (table.rows[0] && table.rows[0].cells.length <= 1) {
          table.remove();
        } else {
          Array.from(table.rows).forEach(function (r) {
            if (r.cells[colIndex]) r.cells[colIndex].remove();
          });
        }
        activeCell = null;
        updateTableToolsVisibility();
        syncDeskripsiValue();
      });
    }

    if (delTableBtn) {
      delTableBtn.addEventListener('click', function () {
        if (!activeCell) return;
        var table = activeCell.closest('table');
        if (table) table.remove();
        activeCell = null;
        updateTableToolsVisibility();
        syncDeskripsiValue();
      });
    }

    editor.addEventListener('input', syncDeskripsiValue);
    editor.addEventListener('blur', syncDeskripsiValue);
    editor.addEventListener('keyup', updateTableToolsVisibility);
    editor.addEventListener('mouseup', updateTableToolsVisibility);

    var parentForm = editor.closest('form');
    if (parentForm) {
      parentForm.addEventListener('submit', syncDeskripsiValue);
    }

    syncDeskripsiValue();
  });
</script>
