(function () {
  window.initIbkPrintToolbar = function (cfg) {
    var docType = cfg.docType || 'invoice';
    var storageKey = 'ibk_print_prefs_' + docType;
    var activePrintSize = cfg.defaultSize || 'a4';
    var activeOrientation = cfg.defaultOrientation || 'portrait';
    var sheetId = cfg.sheetId || 'invoice-sheet';
    var pdfFilename = cfg.pdfFilename || 'Dokumen-IBEKAMI.pdf';
    var shareTitle = cfg.shareTitle || document.title;
    var shareText = cfg.shareText || '';
    var pageMarginMode = cfg.pageMarginMode || 'standard'; // 'standard' | 'zero'
    var onConfigChange = typeof cfg.onConfigChange === 'function' ? cfg.onConfigChange : null;

    // Load saved localStorage preferences if URL didn't explicitly pass ?size / ?orientation
    try {
      var savedRaw = window.localStorage.getItem(storageKey);
      if (savedRaw) {
        var saved = JSON.parse(savedRaw);
        if (!cfg.hasQuerySize && saved && (saved.size === 'a4' || saved.size === 'a5' || saved.size === 'a6')) {
          activePrintSize = saved.size;
        }
        if (!cfg.hasQueryOrient && saved && (saved.orientation === 'portrait' || saved.orientation === 'landscape')) {
          activeOrientation = saved.orientation;
        }
      }
    } catch (e) {}

    function showToast(msg) {
      var el = document.getElementById('share-toast');
      if (!el) return;
      el.textContent = msg;
      el.classList.add('show');
      clearTimeout(window._ibkToastTimer);
      window._ibkToastTimer = setTimeout(function () {
        el.classList.remove('show');
      }, 2400);
    }
    window.ibkShowToast = showToast;

    function syncUrlAndStorage(size, orient) {
      try {
        window.localStorage.setItem(storageKey, JSON.stringify({ size: size, orientation: orient }));
      } catch (e) {}

      try {
        if (window.history && window.history.replaceState && window.location.protocol !== 'file:') {
          var url = new URL(window.location.href);
          url.searchParams.set('size', size);
          url.searchParams.set('orientation', orient);
          window.history.replaceState({}, '', url.toString());
        }
      } catch (e) {}
    }

    function applyPageConfig(size, orient, persist) {
      var normalized = (size === 'a6' || size === 'a5') ? size : 'a4';
      var normOrient = (orient === 'landscape' || orient === 'portrait')
        ? orient
        : (normalized === 'a6' ? 'landscape' : 'portrait');

      activePrintSize = normalized;
      activeOrientation = normOrient;

      document.documentElement.classList.remove('print-a4', 'print-a5', 'print-a6', 'orient-portrait', 'orient-landscape');
      document.documentElement.classList.add('print-' + normalized, 'orient-' + normOrient);

      var styleEl = document.getElementById('dynamic-page-style');
      if (!styleEl) {
        styleEl = document.createElement('style');
        styleEl.id = 'dynamic-page-style';
        document.head.appendChild(styleEl);
      }

      var pageSizeCss, pageMarginCss;
      if (normalized === 'a6') {
        pageSizeCss = normOrient === 'portrait' ? '105mm 148mm' : '148mm 105mm';
        pageMarginCss = pageMarginMode === 'zero' ? '0' : '4mm';
      } else if (normalized === 'a5') {
        pageSizeCss = 'A5 ' + normOrient;
        pageMarginCss = pageMarginMode === 'zero' ? '0' : (normOrient === 'landscape' ? '7mm' : '8mm');
      } else {
        pageSizeCss = 'A4 ' + normOrient;
        pageMarginCss = pageMarginMode === 'zero' ? '0' : (normOrient === 'landscape' ? '9mm' : '10mm');
      }
      styleEl.textContent = '@page { size: ' + pageSizeCss + '; margin: ' + pageMarginCss + '; }';

      ['a4', 'a5', 'a6'].forEach(function (s) {
        var b = document.getElementById('btn-size-' + s);
        if (b) b.classList.toggle('is-active', normalized === s);
      });
      ['portrait', 'landscape'].forEach(function (o) {
        var b = document.getElementById('btn-orient-' + o);
        if (b) b.classList.toggle('is-active', normOrient === o);
      });

      var btnPrint = document.getElementById('btn-print-now');
      if (btnPrint) {
        var orientLabel = normOrient === 'landscape' ? 'Landscape' : 'Portrait';
        btnPrint.textContent = 'Cetak ' + normalized.toUpperCase() + ' ' + orientLabel;
      }

      if (persist !== false) {
        syncUrlAndStorage(normalized, normOrient);
      }

      if (onConfigChange) {
        onConfigChange(normalized, normOrient);
      }
    }

    window.selectPaperSize = function (size) {
      applyPageConfig(size, activeOrientation, true);
    };

    window.selectOrientation = function (orient) {
      applyPageConfig(activePrintSize, orient, true);
    };

    window.printCurrentConfig = function () {
      applyPageConfig(activePrintSize, activeOrientation, true);
      setTimeout(function () {
        window.print();
      }, 80);
    };

    window.printWithSize = function (size, orient) {
      applyPageConfig(size, orient || activeOrientation, true);
      setTimeout(function () {
        window.print();
      }, 80);
    };

    window.shareDocumentLink = function () {
      syncUrlAndStorage(activePrintSize, activeOrientation);
      var url = window.location.href;
      if (navigator.share) {
        navigator.share({
          title: shareTitle,
          text: shareText,
          url: url
        }).catch(function () {});
        return;
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(function () {
          showToast('Link berhasil disalin');
        }).catch(function () {
          fallbackCopy(url);
        });
      } else {
        fallbackCopy(url);
      }
    };
    window.shareInvoiceLink = window.shareDocumentLink;

    function fallbackCopy(text) {
      var input = document.createElement('input');
      input.value = text;
      document.body.appendChild(input);
      input.select();
      try {
        document.execCommand('copy');
        showToast('Link berhasil disalin');
      } catch (e) {
        showToast('Salin link dari address bar browser');
      }
      document.body.removeChild(input);
    }

    window.downloadDocumentPdf = function () {
      var btn = document.getElementById('btn-download-pdf');
      var sheet = document.getElementById(sheetId);
      if (!sheet) return;

      if (typeof html2pdf === 'undefined') {
        showToast('Membuka dialog cetak PDF...');
        window.print();
        return;
      }

      var origText = btn ? btn.textContent : 'Download PDF';
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Membuat PDF...';
      }

      var isA6 = activePrintSize === 'a6';
      var isA5 = activePrintSize === 'a5';
      var isLand = activeOrientation === 'landscape';

      // Dimensions in mm
      var paperWmm = isA6 ? (isLand ? 148 : 105) : (isA5 ? (isLand ? 210 : 148) : (isLand ? 297 : 210));
      var pxPerMm = 3.7795275591;
      var captureWidth = Math.round(paperWmm * pxPerMm);

      var origWidth = sheet.style.width;
      var origMaxWidth = sheet.style.maxWidth;
      var origTransform = sheet.style.transform;

      document.body.classList.add('pdf-export-active');
      sheet.style.transform = 'none';
      if (pageMarginMode !== 'zero') {
        sheet.style.width = captureWidth + 'px';
        sheet.style.maxWidth = captureWidth + 'px';
      }

      var marginArr = pageMarginMode === 'zero'
        ? [0, 0, 0, 0]
        : (isA6 ? [4, 4, 4, 4] : (isA5 ? [6, 6, 6, 6] : [8, 8, 8, 8]));

      var opt = {
        margin: marginArr,
        filename: pdfFilename,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: {
          scale: 2,
          useCORS: true,
          letterRendering: true,
          windowWidth: captureWidth
        },
        jsPDF: {
          unit: 'mm',
          format: isA6 ? [105, 148] : (isA5 ? 'a5' : 'a4'),
          orientation: activeOrientation
        },
        pagebreak: {
          mode: ['css', 'legacy'],
          avoid: ['tr', '.inv-bottom-grid', '.inv-footer', '.spb-bottom-grid', '.spb-footer']
        }
      };

      html2pdf().set(opt).from(sheet).save().then(function () {
        cleanupPdfExport();
        showToast('PDF (' + activePrintSize.toUpperCase() + ' ' + (isLand ? 'Landscape' : 'Portrait') + ') berhasil diunduh');
      }).catch(function () {
        cleanupPdfExport();
        showToast('Gagal membuat PDF, gunakan tombol Cetak');
      });

      function cleanupPdfExport() {
        sheet.style.width = origWidth;
        sheet.style.maxWidth = origMaxWidth;
        sheet.style.transform = origTransform;
        document.body.classList.remove('pdf-export-active');
        if (onConfigChange) onConfigChange(activePrintSize, activeOrientation);
        if (btn) {
          btn.disabled = false;
          btn.textContent = origText;
        }
      }
    };
    window.downloadInvoicePdf = window.downloadDocumentPdf;

    // Live preview Indonesian date format immediately when user changes #spb-quick-date
    var quickDateInput = document.getElementById('spb-quick-date');
    var bulanId = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    function formatDateIndo(isoDate) {
      if (!isoDate || isoDate.indexOf('-') === -1) return '';
      var parts = isoDate.split('-');
      if (parts.length !== 3) return '';
      var y = parseInt(parts[0], 10);
      var m = parseInt(parts[1], 10);
      var d = parseInt(parts[2], 10);
      if (!y || !m || !d || m < 1 || m > 12) return '';
      var dd = d < 10 ? ('0' + d) : String(d);
      return dd + ' ' + bulanId[m - 1] + ' ' + y;
    }
    if (quickDateInput) {
      quickDateInput.addEventListener('change', function () {
        var formatted = formatDateIndo(quickDateInput.value);
        if (formatted) {
          document.querySelectorAll('.js-spb-tanggal-text').forEach(function (el) {
            el.textContent = formatted;
          });
        }
      });
    }

    // Optional quick date save for SPB print toolbar
    window.saveSpbQuickDate = function () {
      var input = document.getElementById('spb-quick-date');
      var btn = document.getElementById('btn-save-quick-date');
      if (!input || !btn) return;
      var val = input.value;
      var url = btn.getAttribute('data-url');
      var csrf = btn.getAttribute('data-csrf');
      if (!val || !url) {
        showToast('Pilih tanggal terlebih dahulu');
        return;
      }

      var origText = btn.textContent;
      btn.disabled = true;
      btn.textContent = '...';

      fetch(url, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({ tanggal_spb: val })
      }).then(function (res) {
        return res.json().then(function (data) { return { ok: res.ok, data: data }; });
      }).then(function (result) {
        if (result.ok && result.data && result.data.tanggal_formatted) {
          var formatted = result.data.tanggal_formatted;
          document.querySelectorAll('.js-spb-tanggal-text').forEach(function (el) {
            el.textContent = formatted;
          });
          showToast('Tanggal SPB diperbarui: ' + formatted);
        } else {
          showToast((result.data && result.data.message) || 'Gagal menyimpan tanggal');
        }
      }).catch(function () {
        showToast('Gagal menghubungi server');
      }).finally(function () {
        btn.disabled = false;
        btn.textContent = origText;
      });
    };

    // Initial apply
    applyPageConfig(activePrintSize, activeOrientation, false);

    if (cfg.autoPrint) {
      window.addEventListener('load', function () {
        setTimeout(function () {
          window.print();
        }, 320);
      });
    }
  };
})();
