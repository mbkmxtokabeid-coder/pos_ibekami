/* ==========================================================================
   IBEKAMI POS — Global Responsive Custom Select & Date/Time Picker Upgrader
   Automatically converts native <select>, <input type="date">, and
   <input type="time"> elements into responsive dual-theme custom controls
   across every page (mobile, tablet, desktop) without breaking existing
   form submissions, Choices.js, Select2, DataTables, or page-specific
   custom dropdowns.
   ========================================================================== */
(function () {
    'use strict';

    var activePortal = null;
    var activeTrigger = null;
    var activeSelect = null;
    var activeResizeHandler = null;
    var activeSearchInput = null;
    var portalOpenedAt = 0;
    var scanTimer = null;

    var SKIP_NATIVE_CLASS_RE = /(?:^|\s)(?:spk|spj|spb|stk|ibk)-cs-native(?:\s|$)|(?:^|\s)select2-hidden-accessible(?:\s|$)|(?:^|\s)choices__input(?:\s|$)|(?:^|\s)d-none(?:\s|$)|(?:^|\s)flatpickr-monthDropdown-months(?:\s|$)|(?:^|\s)swal2-select(?:\s|$)/;
    var SKIP_ANCESTOR_SELECTOR = '.flatpickr-calendar, .choices, .select2-container, .swal2-container, #print-toolbar, .print-toolbar';

    function enforceFlatpickrDefaults() {
        if (window.flatpickr && window.flatpickr.defaultConfig) {
            window.flatpickr.defaultConfig.disableMobile = true;
            window.flatpickr.defaultConfig.position = 'auto center';
        }
    }

    function shouldSkipSelect(sel) {
        if (!sel || sel.tagName !== 'SELECT') return true;
        if (sel.multiple || sel.size > 1) return true;
        if (sel.hasAttribute('data-ibk-native') || sel.hasAttribute('data-no-custom-select')) return true;
        if (sel.hasAttribute('data-select2-id')) return true;
        if (SKIP_NATIVE_CLASS_RE.test(sel.className || '')) return true;
        if (sel.closest && sel.closest(SKIP_ANCESTOR_SELECTOR)) return true;
        // Skip selects already replaced by a sibling custom-select wrapper
        if (sel.parentElement && /\b(?:spk|spj|spb|stk|ibk)-cs-wrap\b/.test(sel.parentElement.className || '')) return true;
        return false;
    }

    function closePortal() {
        if (activePortal && activePortal.parentNode) {
            activePortal.parentNode.removeChild(activePortal);
        }
        if (activeTrigger) {
            activeTrigger.classList.remove('is-open');
            activeTrigger.setAttribute('aria-expanded', 'false');
        }
        if (activeResizeHandler) {
            window.removeEventListener('resize', activeResizeHandler);
            activeResizeHandler = null;
        }
        activePortal = null;
        activeTrigger = null;
        activeSelect = null;
        activeSearchInput = null;
    }

    function positionPortal(portal, trigger) {
        if (!portal || !trigger) return;
        var rect = trigger.getBoundingClientRect();
        if (rect.width === 0 && rect.height === 0) {
            closePortal();
            return;
        }
        var vw = window.innerWidth;
        var vh = window.innerHeight;
        var margin = 10;
        var topbar = document.getElementById('ibkMobileTopbar');
        if (!topbar || topbar.offsetHeight === 0) topbar = document.getElementById('page-topbar');
        var topSafe = margin;
        if (topbar && topbar.offsetHeight > 0) {
            var tbRect = topbar.getBoundingClientRect();
            if (tbRect.bottom > 0 && tbRect.top < 20) {
                topSafe = Math.max(margin, Math.round(tbRect.bottom) + 6);
            }
        }
        var desiredMin = Math.min(Math.max(rect.width, 136), vw - margin * 2);

        portal.style.width = 'auto';
        portal.style.minWidth = desiredMin + 'px';
        portal.style.maxWidth = (vw - margin * 2) + 'px';
        portal.style.maxHeight = '';

        var pw = Math.min(Math.max(portal.offsetWidth, desiredMin), vw - margin * 2);
        portal.style.width = pw + 'px';

        var left = rect.left;
        if (left + pw > vw - margin) {
            left = vw - margin - pw;
        }
        if (left < margin) left = margin;
        portal.style.left = Math.round(left) + 'px';

        var spaceBelow = vh - rect.bottom - margin;
        var naturalMax = vw <= 575.98 ? Math.min(230, Math.round(vh * 0.44)) : Math.min(280, Math.round(vh * 0.46));

        // Always open downward for consistent UX across all devices (mobile/tablet/laptop)
        var available = Math.max(0, spaceBelow);
        var finalMax = Math.max(88, Math.min(naturalMax, Math.floor(available - 6)));
        portal.style.maxHeight = finalMax + 'px';

        var topPos = Math.max(topSafe, Math.round(rect.bottom + 5));
        if (topPos + finalMax > vh - margin) {
            finalMax = Math.max(72, vh - margin - topPos);
            portal.style.maxHeight = finalMax + 'px';
        }
        portal.style.top = topPos + 'px';
    }

    function copyWrapperSizing(sel, wrap, trigger) {
        var parent = sel.parentElement;
        var inInputGroup = parent && parent.classList.contains('input-group');
        var inDtLength = parent && (parent.classList.contains('dataTables_length') || (parent.tagName === 'LABEL' && parent.closest('.dataTables_length')));
        var isSmall = sel.classList.contains('form-select-sm') || sel.classList.contains('form-control-sm');
        var isFullWidthClass = sel.classList.contains('w-100');
        var parentDisplay = parent ? (window.getComputedStyle(parent).display || '') : '';
        var parentDir = parent ? (window.getComputedStyle(parent).flexDirection || 'row') : 'row';
        var inRowFlex = (parentDisplay === 'flex' || parentDisplay === 'inline-flex') && parentDir.indexOf('row') === 0;

        if (inDtLength) {
            wrap.classList.add('ibk-cs-dt-length');
        } else if (inInputGroup) {
            wrap.classList.add('ibk-cs-group-item');
        } else if (inRowFlex && !isFullWidthClass && !(sel.style && sel.style.width === '100%')) {
            wrap.classList.add('ibk-cs-inline');
        }

        if (isSmall) {
            wrap.classList.add('ibk-cs-sm');
        }

        // Preserve explicit computed min-width for flex-row filter selects (e.g. .al-select)
        if (!inDtLength && !inInputGroup && inRowFlex && !isFullWidthClass) {
            var cs = window.getComputedStyle(sel);
            if (cs.minWidth && cs.minWidth !== '0px' && cs.minWidth !== 'auto') {
                wrap.style.minWidth = cs.minWidth;
            }
            if (cs.height && cs.height !== 'auto' && !(sel.style && sel.style.height)) {
                trigger.style.minHeight = cs.height;
            }
        }

        // Preserve explicit inline width/minWidth/maxWidth/height/flex on wrapper & trigger
        if (sel.style) {
            if (sel.style.width) {
                wrap.style.width = sel.style.width;
                if (sel.style.width !== '100%' && !inInputGroup && !inDtLength) {
                    wrap.classList.add('ibk-cs-inline');
                }
            }
            if (sel.style.minWidth) {
                wrap.style.minWidth = sel.style.minWidth;
                trigger.style.minWidth = sel.style.minWidth;
            }
            if (sel.style.maxWidth) {
                wrap.style.maxWidth = sel.style.maxWidth;
            }
            if (sel.style.flex) {
                wrap.style.flex = sel.style.flex;
            }
            if (sel.style.height) {
                trigger.style.height = sel.style.height;
                trigger.style.minHeight = sel.style.height;
            }
            if (sel.style.fontSize) {
                trigger.style.fontSize = sel.style.fontSize;
            }
        }
    }

    function enhanceSelect(sel) {
        if (shouldSkipSelect(sel)) return;

        var wrap = document.createElement('div');
        wrap.className = 'ibk-cs-wrap';

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'ibk-cs-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var labelSpan = document.createElement('span');
        labelSpan.className = 'ibk-cs-label';

        var arrow = document.createElement('i');
        arrow.className = 'ri-arrow-down-s-line ibk-cs-arrow';
        arrow.setAttribute('aria-hidden', 'true');

        trigger.appendChild(labelSpan);
        trigger.appendChild(arrow);

        copyWrapperSizing(sel, wrap, trigger);

        var parent = sel.parentNode;
        if (!parent) return;
        parent.insertBefore(wrap, sel);
        wrap.appendChild(sel);
        wrap.appendChild(trigger);

        sel.classList.add('ibk-cs-native');
        sel.setAttribute('tabindex', '-1');
        sel.setAttribute('aria-hidden', 'true');

        function syncState() {
            var opt = sel.options[sel.selectedIndex];
            var text = opt ? (opt.textContent || '').replace(/\s+/g, ' ').trim() : '';
            labelSpan.textContent = text || 'Pilih...';
            var isPlaceholder = !opt || opt.disabled || opt.value === '';
            labelSpan.classList.toggle('is-placeholder', isPlaceholder && /^(--|pilih|semua)/i.test(text) === false ? false : (isPlaceholder && opt && opt.value === '' && /^(--|pilih)/i.test(text)));
            trigger.disabled = !!sel.disabled;
            trigger.classList.toggle('is-invalid', sel.classList.contains('is-invalid'));
            // Copy dynamic visibility if inline display:none is toggled directly on select
            if (sel.style.display === 'none') {
                wrap.style.display = 'none';
            } else if (wrap.style.display === 'none') {
                wrap.style.display = '';
            }
        }

        syncState();

        sel.addEventListener('change', syncState);
        sel.addEventListener('input', syncState);
        sel.addEventListener('invalid', function () {
            trigger.classList.add('is-invalid');
            try { trigger.focus({ preventScroll: false }); } catch (e) { trigger.focus(); }
        });

        // Observe option mutations or disabled/class changes triggered by JS/AJAX
        var optObs = new MutationObserver(function () {
            syncState();
        });
        optObs.observe(sel, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['disabled', 'selected', 'class', 'style']
        });

        function openPortal() {
            if (sel.disabled) return;
            syncState();
            closePortal();

            var portal = document.createElement('div');
            portal.className = 'ibk-cs-portal';
            portal.setAttribute('role', 'listbox');

            var allOptions = Array.from(sel.options);
            var useSearch = allOptions.length >= 15;
            var searchInput = null;

            if (useSearch) {
                var sw = document.createElement('div');
                sw.className = 'ibk-cs-search-wrap';
                searchInput = document.createElement('input');
                searchInput.type = 'text';
                searchInput.className = 'ibk-cs-search';
                searchInput.placeholder = 'Cari pilihan...';
                searchInput.setAttribute('autocomplete', 'off');
                sw.appendChild(searchInput);
                portal.appendChild(sw);
            }

            var listEl = document.createElement('div');
            listEl.className = 'ibk-cs-options';
            portal.appendChild(listEl);

            function renderOptions(query) {
                listEl.innerHTML = '';
                var q = (query || '').toLowerCase().trim();
                var rendered = 0;

                Array.from(sel.children).forEach(function (node) {
                    if (node.tagName === 'OPTGROUP') {
                        var groupOpts = Array.from(node.children).filter(function (o) {
                            return !q || (o.textContent || '').toLowerCase().indexOf(q) !== -1;
                        });
                        if (groupOpts.length === 0) return;
                        var gl = document.createElement('div');
                        gl.className = 'ibk-cs-group-label';
                        gl.textContent = node.label || '';
                        listEl.appendChild(gl);
                        groupOpts.forEach(function (opt) {
                            appendOption(opt);
                            rendered++;
                        });
                    } else if (node.tagName === 'OPTION') {
                        if (q && (node.textContent || '').toLowerCase().indexOf(q) === -1) return;
                        appendOption(node);
                        rendered++;
                    }
                });

                if (rendered === 0) {
                    var empty = document.createElement('div');
                    empty.className = 'ibk-cs-empty';
                    empty.textContent = 'Pilihan tidak ditemukan';
                    listEl.appendChild(empty);
                }
            }

            function appendOption(opt) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ibk-cs-option' + (opt.index === sel.selectedIndex ? ' is-selected' : '');
                btn.setAttribute('role', 'option');
                btn.setAttribute('aria-selected', opt.index === sel.selectedIndex ? 'true' : 'false');
                if (opt.disabled) btn.disabled = true;

                var textSpan = document.createElement('span');
                textSpan.textContent = (opt.textContent || '').replace(/\s+/g, ' ').trim();
                btn.appendChild(textSpan);

                if (opt.index === sel.selectedIndex) {
                    var chk = document.createElement('i');
                    chk.className = 'ri-check-line ibk-cs-check';
                    chk.setAttribute('aria-hidden', 'true');
                    btn.appendChild(chk);
                }

                btn.addEventListener('click', function (ev) {
                    ev.preventDefault();
                    ev.stopPropagation();
                    if (opt.disabled) return;
                    sel.selectedIndex = opt.index;
                    sel.classList.remove('is-invalid');
                    sel.dispatchEvent(new Event('input', { bubbles: true }));
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                    syncState();
                    closePortal();
                    trigger.focus();
                });

                listEl.appendChild(btn);
            }

            renderOptions('');

            if (searchInput) {
                searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
                searchInput.addEventListener('input', function () {
                    renderOptions(searchInput.value);
                    positionPortal(portal, trigger);
                });
            }

            document.body.appendChild(portal);
            portal.classList.add('is-open');

            // If trigger sits near bottom edge on short screens, nudge scroll down slightly so downward list has room
            var initRect = trigger.getBoundingClientRect();
            var initVh = window.innerHeight || document.documentElement.clientHeight;
            var initBelow = initVh - initRect.bottom - 10;
            var desiredBelow = initVh < 620 ? 185 : 220;
            if (initBelow < desiredBelow && !trigger.closest('.modal')) {
                var maxScroll = Math.max(0, document.documentElement.scrollHeight - initVh);
                var delta = Math.min(desiredBelow - initBelow, maxScroll - (window.scrollY || window.pageYOffset || 0));
                if (delta > 8) {
                    window.scrollBy(0, Math.ceil(delta));
                }
            }

            positionPortal(portal, trigger);

            // Scroll selected option into view
            var selectedBtn = listEl.querySelector('.ibk-cs-option.is-selected');
            if (selectedBtn && selectedBtn.scrollIntoView) {
                selectedBtn.scrollIntoView({ block: 'nearest' });
            }

            trigger.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            activePortal = portal;
            activeTrigger = trigger;
            activeSelect = sel;
            activeSearchInput = searchInput;
            portalOpenedAt = Date.now();

            activeResizeHandler = function () {
                if (activePortal && activeTrigger) positionPortal(activePortal, activeTrigger);
            };
            window.addEventListener('resize', activeResizeHandler);

            if (searchInput && window.innerWidth > 768) {
                setTimeout(function () { searchInput.focus(); }, 20);
            }
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (activeTrigger === trigger) {
                closePortal();
            } else {
                openPortal();
            }
        });

        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (activeTrigger !== trigger) openPortal();
            }
        });

        // Expose sync hook for form reset / modal show
        sel._ibkSyncSelect = syncState;
    }

    function enhanceDateAndTimeInputs() {
        enforceFlatpickrDefaults();
        if (typeof window.flatpickr !== 'function') return;

        var inputs = document.querySelectorAll('input[type="date"], input[type="time"], input[type="datetime-local"]');
        inputs.forEach(function (el) {
            if (el._flatpickr) return;
            if (el.hasAttribute('data-ibk-native') || el.hasAttribute('data-no-custom-select')) return;
            if (el.classList.contains('flatpickr-input')) return;
            if (el.closest && el.closest(SKIP_ANCESTOR_SELECTOR)) return;

            var type = (el.getAttribute('type') || '').toLowerCase();
            var altClass = (el.className || '').replace(/\bd-none\b/g, '').trim() || 'form-control';
            var opts = {
                disableMobile: true,
                position: 'auto center',
                allowInput: false,
                altInput: true,
                altInputClass: altClass
            };

            if (type === 'date') {
                opts.dateFormat = 'Y-m-d';
                opts.altFormat = 'd/m/Y';
            } else if (type === 'time') {
                opts.enableTime = true;
                opts.noCalendar = true;
                opts.dateFormat = 'H:i';
                opts.altFormat = 'H:i';
                opts.time_24hr = true;
            } else if (type === 'datetime-local') {
                opts.enableTime = true;
                opts.dateFormat = 'Y-m-d\\TH:i';
                opts.altFormat = 'd/m/Y H:i';
                opts.time_24hr = true;
            }

            try {
                // Convert type to text right before flatpickr so mobile browsers never attach native picker
                el.setAttribute('data-ibk-orig-type', type);
                var fp = window.flatpickr(el, opts);
                if (fp && fp.altInput) {
                    var ph = el.getAttribute('placeholder') || el.getAttribute('title') || (type === 'time' ? 'Pilih Jam' : 'Pilih Tanggal');
                    fp.altInput.setAttribute('placeholder', ph);
                    if (el.getAttribute('title')) fp.altInput.setAttribute('title', el.getAttribute('title'));
                    if (el.getAttribute('aria-label') || ph) fp.altInput.setAttribute('aria-label', el.getAttribute('aria-label') || ph);
                    fp.altInput.setAttribute('data-ibk-date-alt', '1');
                    fp.altInput.style.cursor = 'pointer';
                }
            } catch (err) {
                // Fail safely without breaking the page
            }
        });
    }

    function scanAll() {
        enforceFlatpickrDefaults();
        var selects = document.querySelectorAll('select');
        for (var i = 0; i < selects.length; i++) {
            enhanceSelect(selects[i]);
        }
        enhanceDateAndTimeInputs();
    }

    function scheduleScan(delay) {
        if (scanTimer) clearTimeout(scanTimer);
        scanTimer = setTimeout(scanAll, typeof delay === 'number' ? delay : 100);
    }

    // Close portal on outside click, Escape, modal hide, or page scroll outside portal
    document.addEventListener('click', function (e) {
        if (!activePortal) return;
        if (activePortal.contains(e.target)) return;
        if (activeTrigger && activeTrigger.contains(e.target)) return;
        closePortal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && activePortal) {
            var t = activeTrigger;
            closePortal();
            if (t) t.focus();
        }
    });

    document.addEventListener('scroll', function (e) {
        if (!activePortal) return;
        if (activePortal.contains(e.target)) return;
        // Avoid slamming shut when mobile keyboard opens or immediately after tap
        if (Date.now() - portalOpenedAt < 250) return;
        if (activeSearchInput && document.activeElement === activeSearchInput) {
            positionPortal(activePortal, activeTrigger);
            return;
        }
        closePortal();
    }, true);

    document.addEventListener('reset', function () {
        setTimeout(function () {
            document.querySelectorAll('select.ibk-cs-native').forEach(function (sel) {
                if (typeof sel._ibkSyncSelect === 'function') sel._ibkSyncSelect();
            });
        }, 10);
    });

    // Bootstrap modal hooks (re-sync values after modal opens, close stray portal on hide)
    document.addEventListener('hide.bs.modal', closePortal);
    document.addEventListener('shown.bs.modal', function () {
        document.querySelectorAll('select.ibk-cs-native').forEach(function (sel) {
            if (typeof sel._ibkSyncSelect === 'function') sel._ibkSyncSelect();
        });
        scheduleScan(60);
    });

    // Initial scan delayed slightly so page-specific selects / Select2 / Choices initialize first
    function boot() {
        enforceFlatpickrDefaults();
        setTimeout(scanAll, 160);
        setTimeout(scanAll, 600);

        // Watch for dynamically appended rows / DataTables toolbars / AJAX content
        var bodyObs = new MutationObserver(function (mutations) {
            for (var i = 0; i < mutations.length; i++) {
                var added = mutations[i].addedNodes;
                if (!added || added.length === 0) continue;
                for (var j = 0; j < added.length; j++) {
                    var node = added[j];
                    if (node.nodeType !== 1) continue;
                    if (node.classList && (node.classList.contains('ibk-cs-portal') || node.classList.contains('ibk-cs-wrap') || node.classList.contains('flatpickr-calendar'))) continue;
                    if (node.tagName === 'SELECT' || node.tagName === 'INPUT' || (node.querySelector && node.querySelector('select, input[type="date"], input[type="time"], input[type="datetime-local"]'))) {
                        scheduleScan(80);
                        return;
                    }
                }
            }
        });
        if (document.body) {
            bodyObs.observe(document.body, { childList: true, subtree: true });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    // Expose manual refresh helper if any page needs it
    window.ibkRefreshCustomSelects = scanAll;
})();
