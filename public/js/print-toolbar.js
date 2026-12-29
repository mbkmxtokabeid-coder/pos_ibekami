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
    var showPageNumbers = !!cfg.showPageNumbers;
    var pdfFillPage = !!cfg.pdfFillPage;
    var fullPagePrint = !!cfg.fullPagePrint;
    var forceA4Print = !!cfg.forceA4Print;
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

      var pageSizeCss, pageMarginCss, pageNumSizeCss, pageRightPadCss;
      if (forceA4Print) {
        // Print preview always uses A4 (matching Gambar 1 exactly on Portrait & Landscape, avoiding Windows Letter overflow)
        pageSizeCss = 'A4 ' + normOrient;
        pageMarginCss = pageMarginMode === 'zero' ? (showPageNumbers ? '0 0 6mm 0' : '0') : (normOrient === 'landscape' ? '9mm' : '10mm');
        pageNumSizeCss = '8.5pt';
        pageRightPadCss = '9mm';
      } else if (fullPagePrint) {
        // Use orientation-only @page size so Chrome/Windows (Letter or A4) & Android always print edge-to-edge with margin-top: 0 (hides browser date/title header!)
        pageSizeCss = normOrient;
        pageMarginCss = pageMarginMode === 'zero' ? (showPageNumbers ? '0 0 6mm 0' : '0') : (normOrient === 'landscape' ? '9mm' : '10mm');
        pageNumSizeCss = '8.5pt';
        pageRightPadCss = '9mm';
      } else if (normalized === 'a6') {
        pageSizeCss = normOrient === 'portrait' ? '105mm 148mm' : '148mm 105mm';
        pageMarginCss = pageMarginMode === 'zero' ? (showPageNumbers ? '0 0 4mm 0' : '0') : '4mm';
        pageNumSizeCss = '6.5pt';
        pageRightPadCss = '4.5mm';
      } else if (normalized === 'a5') {
        pageSizeCss = 'A5 ' + normOrient;
        pageMarginCss = pageMarginMode === 'zero' ? (showPageNumbers ? '0 0 5mm 0' : '0') : (normOrient === 'landscape' ? '7mm' : '8mm');
        pageNumSizeCss = '7.5pt';
        pageRightPadCss = '6.5mm';
      } else {
        pageSizeCss = 'A4 ' + normOrient;
        pageMarginCss = pageMarginMode === 'zero' ? (showPageNumbers ? '0 0 6mm 0' : '0') : (normOrient === 'landscape' ? '9mm' : '10mm');
        pageNumSizeCss = '8.5pt';
        pageRightPadCss = '9mm';
      }
      var hideBrowserHeadersCss = ' @top-left { content: ""; } @top-center { content: ""; } @top-right { content: ""; } @bottom-left { content: ""; } @bottom-center { content: ""; }';
      var pageNumBoxCss = showPageNumbers
        ? hideBrowserHeadersCss + ' @bottom-right { content: counter(page) "/" counter(pages); font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: ' + pageNumSizeCss + '; font-weight: 600; color: #6B7280; padding-right: ' + pageRightPadCss + '; vertical-align: middle; }'
        : hideBrowserHeadersCss + ' @bottom-right { content: ""; }';
      styleEl.textContent = '@page { size: ' + pageSizeCss + '; margin: ' + pageMarginCss + ';' + pageNumBoxCss + ' }';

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

      var h2c = window.html2canvas;
      var JsPdfCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
      if (typeof h2c !== 'function' || typeof JsPdfCtor !== 'function') {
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

      var paperWmm = isA6 ? (isLand ? 148 : 105) : (isA5 ? (isLand ? 210 : 148) : (isLand ? 297 : 210));
      var paperHmm = isA6 ? (isLand ? 105 : 148) : (isA5 ? (isLand ? 148 : 210) : (isLand ? 210 : 297));
      var marginMm = pageMarginMode === 'zero' ? 0 : (isA6 ? 4 : (isA5 ? 6 : 8));
      var innerWmm = paperWmm - marginMm * 2;
      var innerHmm = paperHmm - marginMm * 2;
      var pxPerMm = 3.7795275591;

      var origScrollX = window.scrollX || window.pageXOffset || 0;
      var origScrollY = window.scrollY || window.pageYOffset || 0;

      // Create an isolated render stage at exact (0,0) so viewport width/centering/scroll never clip or shift the capture
      var stage = document.createElement('div');
      stage.className = 'ibk-pdf-stage pdf-export-active';
      stage.style.cssText = 'position:absolute;left:0;top:0;margin:0;padding:0;background:#FFFFFF;z-index:99990;overflow:visible;pointer-events:none;';

      var clone = sheet.cloneNode(true);
      clone.id = sheetId + '-pdf-clone';
      clone.style.transform = 'none';
      clone.style.margin = '0';
      clone.style.boxShadow = 'none';
      clone.style.borderRadius = '0';

      stage.appendChild(clone);

      document.documentElement.classList.add('pdf-export-html');
      document.body.classList.add('pdf-export-active');
      document.body.appendChild(stage);
      window.scrollTo(0, 0);

      var designW;
      if (pageMarginMode === 'zero') {
        designW = Math.round(paperWmm * pxPerMm);
        stage.style.width = designW + 'px';
        clone.style.width = designW + 'px';
        clone.style.minWidth = designW + 'px';
        clone.style.maxWidth = designW + 'px';
        if (pdfFillPage) {
          clone.classList.remove('is-multipage');
          clone.style.setProperty('min-height', '0', 'important');
          clone.style.setProperty('height', 'auto', 'important');
          clone.style.setProperty('display', 'block', 'important');
          var bodyInit = clone.querySelector('.spb-body, .inv-body, .doc-body');
          var bottomInit = clone.querySelector('.spb-bottom-grid, .inv-bottom-grid, .doc-footer');
          if (bodyInit) {
            bodyInit.style.setProperty('display', 'block', 'important');
            bodyInit.style.setProperty('flex', 'none', 'important');
          }
          if (bottomInit) {
            bottomInit.style.setProperty('margin-top', '14px', 'important');
          }
        }
      } else {
        designW = isLand ? 1060 : 800;
        stage.style.width = designW + 'px';
        clone.style.width = designW + 'px';
        clone.style.minWidth = designW + 'px';
        clone.style.maxWidth = designW + 'px';
        clone.style.display = 'block';
        clone.style.minHeight = '0';
        clone.classList.remove('is-multipage');

        var naturalH = clone.scrollHeight;
        var onePagePx = Math.floor(designW * (innerHmm / innerWmm));

        // If content barely overflows 1 page (<= 18%), widen designW slightly so it scales neatly onto 1 page
        if (naturalH > onePagePx && naturalH <= onePagePx * 1.18) {
          designW = Math.ceil(naturalH * (innerWmm / innerHmm)) + 8;
          stage.style.width = designW + 'px';
          clone.style.width = designW + 'px';
          clone.style.minWidth = designW + 'px';
          clone.style.maxWidth = designW + 'px';
          naturalH = clone.scrollHeight;
          onePagePx = Math.floor(designW * (innerHmm / innerWmm));
        }

        if (naturalH <= onePagePx) {
          clone.style.display = 'flex';
          clone.style.flexDirection = 'column';
          clone.style.minHeight = Math.max(0, onePagePx - 2) + 'px';
        } else {
          clone.classList.add('is-multipage');
          clone.style.display = 'block';
          clone.style.minHeight = '0';
        }
      }

      function waitImages(root) {
        var imgs = Array.prototype.slice.call(root.querySelectorAll('img'));
        return Promise.all(imgs.map(function (img) {
          if (img.complete) return Promise.resolve();
          return new Promise(function (resolve) {
            img.onload = resolve;
            img.onerror = resolve;
            setTimeout(resolve, 1500);
          });
        }));
      }

      var waitFonts = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
      Promise.all([waitFonts, waitImages(clone)]).then(function () {
        return new Promise(function (resolve) {
          requestAnimationFrame(function () {
            requestAnimationFrame(resolve);
          });
        });
      }).then(function () {
        // After fonts & images are 100% loaded, insert a real block spacer before bottom-grid so footer sits at the bottom of page 1
        if (pageMarginMode === 'zero' && pdfFillPage) {
          var bottomReserveMm = showPageNumbers ? (isA6 ? 5 : (isA5 ? 6 : 7)) : 2;
          var targetPagePx = Math.floor((paperHmm - bottomReserveMm) * pxPerMm);
          var naturalH = Math.ceil(Math.max(clone.scrollHeight, clone.getBoundingClientRect().height));
          var bottomNode = clone.querySelector('.spb-bottom-grid, .inv-bottom-grid, .doc-footer');
          if (bottomNode && bottomNode.parentNode && naturalH < targetPagePx) {
            var spacer = document.createElement('div');
            spacer.className = 'ibk-pdf-spacer';
            spacer.style.cssText = 'display:block;width:100%;height:' + (targetPagePx - naturalH) + 'px;margin:0;padding:0;flex:0 0 auto;';
            bottomNode.parentNode.insertBefore(spacer, bottomNode);
          } else if (naturalH > Math.floor(paperHmm * pxPerMm)) {
            clone.classList.add('is-multipage');
          }
        }

        var actualW = Math.ceil(Math.max(designW, clone.scrollWidth, clone.getBoundingClientRect().width));
        var actualH = Math.ceil(Math.max(clone.scrollHeight, clone.getBoundingClientRect().height));
        stage.style.width = actualW + 'px';
        clone.style.width = actualW + 'px';

        // Collect avoid-break element vertical bounds (in CSS px relative to clone top) for clean multi-page slicing
        var cloneRect = clone.getBoundingClientRect();
        var avoidBlocks = [];
        clone.querySelectorAll('tr, .inv-bottom-grid, .inv-footer, .spb-bottom-grid, .spb-footer, .doc-footer').forEach(function (el) {
          var r = el.getBoundingClientRect();
          if (r.height > 0) {
            avoidBlocks.push({
              top: r.top - cloneRect.top,
              bottom: r.bottom - cloneRect.top
            });
          }
        });

        // Capture table header & body bounds so <thead> repeats automatically on page 2+
        var theadBounds = null;
        var tbodyBounds = null;
        var theadEl = clone.querySelector('table thead');
        var tbodyEl = clone.querySelector('table tbody');
        if (theadEl && tbodyEl) {
          var thRect = theadEl.getBoundingClientRect();
          var tbRect = tbodyEl.getBoundingClientRect();
          if (thRect.height > 0 && tbRect.height > 0) {
            theadBounds = {
              top: thRect.top - cloneRect.top,
              height: thRect.height
            };
            tbodyBounds = {
              top: tbRect.top - cloneRect.top,
              bottom: tbRect.bottom - cloneRect.top
            };
          }
        }

        // Preserve sheet safe padding across multi-page slices when pageMarginMode === 'zero'
        var cloneComputed = window.getComputedStyle(clone);
        var safePadTopCss = pageMarginMode === 'zero' ? (parseFloat(cloneComputed.paddingTop) || 0) : 0;
        var safePadBotCss = pageMarginMode === 'zero' ? (parseFloat(cloneComputed.paddingBottom) || 0) : 0;

        return h2c(clone, {
          scale: 2,
          useCORS: true,
          backgroundColor: '#FFFFFF',
          logging: false,
          width: actualW,
          height: actualH,
          windowWidth: actualW,
          windowHeight: actualH,
          scrollX: 0,
          scrollY: 0
        }).then(function (canvas) {
          var pdf = new JsPdfCtor({
            unit: 'mm',
            format: isA6 ? [105, 148] : (isA5 ? 'a5' : 'a4'),
            orientation: activeOrientation,
            compress: true
          });

          var pdfPageW = pdf.internal.pageSize.getWidth();
          var pdfPageH = pdf.internal.pageSize.getHeight();
          var pdfInnerW = pdfPageW - marginMm * 2;
          var pdfInnerH = pdfPageH - marginMm * 2;
          var totalImgHmm = (canvas.height / canvas.width) * pdfInnerW;

          if (totalImgHmm <= pdfInnerH + 1) {
            // Single-page exact fit: guaranteed never clipped horizontally or vertically
            var fitScale = Math.min(1, pdfInnerH / totalImgHmm);
            var drawW = pdfInnerW * fitScale;
            var drawH = totalImgHmm * fitScale;
            var drawX = marginMm + (pdfInnerW - drawW) / 2;
            pdf.addImage(canvas.toDataURL('image/jpeg', 0.96), 'JPEG', drawX, marginMm, drawW, drawH, undefined, 'FAST');
          } else {
            // Multi-page clean slicing with repeating <thead> and row/footer break avoidance
            var scaleY = canvas.height / actualH;
            var maxSlicePx = Math.floor(canvas.width * (pdfInnerH / pdfInnerW));
            var topPadPx = Math.round(safePadTopCss * scaleY);
            var botPadPx = Math.round(safePadBotCss * scaleY);
            var theadTopPx = theadBounds ? Math.max(0, Math.floor(theadBounds.top * scaleY)) : 0;
            var theadHpx = theadBounds ? Math.ceil(theadBounds.height * scaleY) : 0;
            var tbodyTopPx = tbodyBounds ? Math.floor(tbodyBounds.top * scaleY) : 0;
            var tbodyBotPx = tbodyBounds ? Math.ceil(tbodyBounds.bottom * scaleY) : 0;
            var srcY = 0;
            var pageIdx = 0;

            while (srcY < canvas.height - 2) {
              var repeatThead = !!(pageIdx > 0 && theadHpx > 0 && tbodyBounds && srcY >= tbodyTopPx - 2 && srcY < tbodyBotPx - 4);
              var pageTopPad = (pageIdx > 0) ? topPadPx : 0;
              var headerBlockH = repeatThead ? theadHpx : 0;
              var maxNoBotPad = Math.max(120, maxSlicePx - pageTopPad - headerBlockH);
              var isLastSlice = (canvas.height - srcY) <= maxNoBotPad;
              var availSlicePx = isLastSlice ? (canvas.height - srcY) : Math.max(120, maxNoBotPad - botPadPx);
              var nextY = Math.min(canvas.height, srcY + availSlicePx);

              if (nextY < canvas.height) {
                // Avoid cutting through table rows, bottom grid, or footer
                for (var i = 0; i < avoidBlocks.length; i++) {
                  var bTop = Math.floor(avoidBlocks[i].top * scaleY);
                  var bBot = Math.ceil(avoidBlocks[i].bottom * scaleY);
                  if (bTop > srcY + 60 && bTop < nextY && bBot > nextY) {
                    nextY = Math.max(srcY + 60, bTop - 4);
                    break;
                  }
                }
              }

              var sliceH = Math.max(1, nextY - srcY);
              var destH = pageTopPad + headerBlockH + sliceH;
              var pageCanvas = document.createElement('canvas');
              pageCanvas.width = canvas.width;
              pageCanvas.height = destH;
              var ctx = pageCanvas.getContext('2d');
              ctx.fillStyle = '#FFFFFF';
              ctx.fillRect(0, 0, pageCanvas.width, pageCanvas.height);

              if (repeatThead) {
                ctx.drawImage(canvas, 0, theadTopPx, canvas.width, theadHpx, 0, pageTopPad, canvas.width, theadHpx);
              }
              ctx.drawImage(canvas, 0, srcY, canvas.width, sliceH, 0, pageTopPad + headerBlockH, canvas.width, sliceH);

              if (pageIdx > 0) {
                pdf.addPage();
              }
              var sliceHmm = (destH / canvas.width) * pdfInnerW;
              pdf.addImage(pageCanvas.toDataURL('image/jpeg', 0.96), 'JPEG', marginMm, marginMm, pdfInnerW, sliceHmm, undefined, 'FAST');

              srcY = nextY;
              pageIdx++;
            }
          }

          if (showPageNumbers) {
            var totalPages = pdf.getNumberOfPages();
            var rightPadMm = pageMarginMode === 'zero' ? (isA6 ? 4.5 : (isA5 ? 6.5 : 9)) : marginMm;
            var botTextY = pdfPageH - (isA6 ? 1.8 : (isA5 ? 2.4 : 2.8));
            var numFontSize = isA6 ? 6.5 : (isA5 ? 7.5 : 8.5);
            for (var p = 1; p <= totalPages; p++) {
              pdf.setPage(p);
              pdf.setFont('helvetica', 'bold');
              pdf.setFontSize(numFontSize);
              pdf.setTextColor(107, 114, 128);
              pdf.text(p + '/' + totalPages, pdfPageW - rightPadMm, botTextY, { align: 'right' });
            }
          }

          pdf.save(pdfFilename);
        });
      }).then(function () {
        cleanupPdfExport();
        showToast('PDF (' + activePrintSize.toUpperCase() + ' ' + (isLand ? 'Landscape' : 'Portrait') + ') berhasil diunduh');
      }).catch(function () {
        cleanupPdfExport();
        showToast('Gagal membuat PDF, gunakan tombol Cetak');
      });

      function cleanupPdfExport() {
        if (stage && stage.parentNode) {
          stage.parentNode.removeChild(stage);
        }
        document.documentElement.classList.remove('pdf-export-html');
        document.body.classList.remove('pdf-export-active');
        window.scrollTo(origScrollX, origScrollY);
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
