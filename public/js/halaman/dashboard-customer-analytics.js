/**
 * dashboard-customer-analytics.js
 * Interaksi filter, AJAX, tabel berpaginasi, dan grafik ApexCharts
 * untuk section Customer Purchase Analytics di Dashboard POS Ibekami.
 */
(function () {
    'use strict';

    var sectionEl = document.getElementById('customer-purchase-analytics-section');
    if (!sectionEl) {
        return;
    }

    var endpoint = sectionEl.getAttribute('data-endpoint') || '/dashboard/data-customer-analytics';
    var invoicesEndpoint = sectionEl.getAttribute('data-invoices-endpoint') || '/dashboard/data-customer-analytics/invoices';
    var listInvoiceBaseUrl = sectionEl.getAttribute('data-list-invoice-url') || '/list-invoice';

    var state = {
        period: 'year',
        year: '',
        start_date: '',
        end_date: '',
        customer: '',
        status: 'all',
        sort: 'desc',
        search: '',
        page: 1,
        per_page: 10,
        no_tx_page: 1,
        no_tx_per_page: 8,
        no_tx_search: '',
        granularity: 'monthly'
    };

    var lastPayload = null;
    var optionsLoaded = false;
    var barChartInstance = null;
    var trendChartInstance = null;
    var activeAbortController = null;
    var searchDebounceTimer = null;
    var noTxSearchDebounceTimer = null;

    // Helpers
    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatRp(val) {
        var n = Math.round(Number(val) || 0);
        return 'Rp ' + n.toLocaleString('id-ID');
    }

    function formatNum(val) {
        var n = Math.round(Number(val) || 0);
        return n.toLocaleString('id-ID');
    }

    function formatAxisRp(val) {
        if (typeof window.formatYAxisIndo === 'function') {
            return window.formatYAxisIndo(val);
        }
        return formatRp(val);
    }

    function isLightTheme() {
        return document.body.classList.contains('theme-light');
    }

    function getChartPalette(light) {
        return {
            labelColor: light ? '#64748B' : '#94A3B8',
            legendColor: light ? '#334155' : '#CBD5E1',
            gridColor: light ? '#E2E8F0' : 'rgba(255, 255, 255, 0.06)',
            tooltipTheme: light ? 'light' : 'dark'
        };
    }

    // DOM References
    var els = {
        spinner: document.getElementById('cpa-loading-spinner'),
        progressTrack: document.getElementById('cpa-progress-track'),
        contentBody: document.getElementById('cpa-content-body'),
        errorBanner: document.getElementById('cpa-error-banner'),
        errorMessage: document.getElementById('cpa-error-message'),
        retryBtn: document.getElementById('cpa-retry-btn'),
        resetBtn: document.getElementById('cpa-reset-filters'),
        periodLabel: document.getElementById('cpa-period-label'),
        periodButtonsWrap: document.getElementById('cpa-period-buttons'),
        customDateWrap: document.getElementById('cpa-custom-date-wrap'),
        startDate: document.getElementById('cpa-start-date'),
        endDate: document.getElementById('cpa-end-date'),
        applyCustomBtn: document.getElementById('cpa-apply-custom'),
        yearSelect: document.getElementById('cpa-year-select'),
        customerSelect: document.getElementById('cpa-customer-select'),
        statusSelect: document.getElementById('cpa-status-select'),
        sortSelect: document.getElementById('cpa-sort-select'),
        granularityWrap: document.getElementById('cpa-granularity-buttons'),

        kpiTotalPembelian: document.getElementById('cpa-kpi-total-pembelian'),
        kpiTerbayar: document.getElementById('cpa-kpi-terbayar'),
        kpiBelumLunas: document.getElementById('cpa-kpi-belum-lunas'),
        kpiTotalCustomer: document.getElementById('cpa-kpi-total-customer'),
        kpiTransacting: document.getElementById('cpa-kpi-transacting'),
        kpiNonTransacting: document.getElementById('cpa-kpi-nontransacting'),
        kpiTotalTransaksi: document.getElementById('cpa-kpi-total-transaksi'),
        kpiTransaksiSub: document.getElementById('cpa-kpi-transaksi-sub'),
        kpiAvgPembelian: document.getElementById('cpa-kpi-avg-pembelian'),

        barTitle: document.getElementById('cpa-bar-title'),
        barSubtitle: document.getElementById('cpa-bar-subtitle'),
        barChartEl: document.getElementById('cpa_bar_chart'),
        barEmpty: document.getElementById('cpa-bar-empty'),

        trendSubtitle: document.getElementById('cpa-trend-subtitle'),
        trendChartEl: document.getElementById('cpa_trend_chart'),
        trendEmpty: document.getElementById('cpa-trend-empty'),

        topHighestTbody: document.getElementById('cpa-top-highest-tbody'),
        topLowestTbody: document.getElementById('cpa-top-lowest-tbody'),

        rankingSearch: document.getElementById('cpa-ranking-search'),
        rankingPerPage: document.getElementById('cpa-ranking-perpage'),
        rankingSubtitle: document.getElementById('cpa-ranking-subtitle'),
        rankingTbody: document.getElementById('cpa-ranking-tbody'),
        rankingInfo: document.getElementById('cpa-ranking-info'),
        rankingPagination: document.getElementById('cpa-ranking-pagination'),

        notxCountBadge: document.getElementById('cpa-notx-count-badge'),
        notxSearch: document.getElementById('cpa-notx-search'),
        notxTbody: document.getElementById('cpa-notx-tbody'),
        notxInfo: document.getElementById('cpa-notx-info'),
        notxPagination: document.getElementById('cpa-notx-pagination'),

        modalEl: document.getElementById('cpaCustomerInvoicesModal'),
        modalTitle: document.getElementById('cpaModalTitle'),
        modalPeriodBadge: document.getElementById('cpaModalPeriodBadge'),
        modalSubtitle: document.getElementById('cpaModalSubtitle'),
        modalCloseBtn: document.getElementById('cpaModalCloseBtn'),
        modalCount: document.getElementById('cpaModalCount'),
        modalTotal: document.getElementById('cpaModalTotal'),
        modalPaid: document.getElementById('cpaModalPaid'),
        modalUnpaid: document.getElementById('cpaModalUnpaid'),
        modalTbody: document.getElementById('cpaModalInvoicesTbody'),
        modalListLink: document.getElementById('cpaModalListInvoiceLink')
    };

    function setLoading(isLoading, onlySection) {
        if (els.spinner) els.spinner.classList.toggle('is-loading', isLoading);
        if (els.progressTrack) els.progressTrack.classList.toggle('is-loading', isLoading);
        if (onlySection === 'ranking') {
            if (els.rankingTbody) els.rankingTbody.style.opacity = isLoading ? '0.55' : '';
            if (els.contentBody) els.contentBody.classList.remove('cpa-loading-dim');
            return;
        }
        if (onlySection === 'notx') {
            if (els.notxTbody) els.notxTbody.style.opacity = isLoading ? '0.55' : '';
            if (els.contentBody) els.contentBody.classList.remove('cpa-loading-dim');
            return;
        }
        if (els.rankingTbody) els.rankingTbody.style.opacity = '';
        if (els.notxTbody) els.notxTbody.style.opacity = '';
        if (els.contentBody) els.contentBody.classList.toggle('cpa-loading-dim', isLoading);
    }

    function showError(msg) {
        if (els.errorMessage) els.errorMessage.textContent = msg || 'Gagal memuat data Customer Purchase Analytics.';
        if (els.errorBanner) els.errorBanner.style.display = 'flex';
    }

    function hideError() {
        if (els.errorBanner) els.errorBanner.style.display = 'none';
    }

    function syncPeriodButtonsUI() {
        if (!els.periodButtonsWrap) return;
        var btns = els.periodButtonsWrap.querySelectorAll('[data-cpa-period]');
        btns.forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-cpa-period') === state.period);
        });
        if (els.customDateWrap) {
            els.customDateWrap.style.display = state.period === 'custom' ? 'flex' : 'none';
        }
    }

    function syncGranularityButtonsUI() {
        if (!els.granularityWrap) return;
        var btns = els.granularityWrap.querySelectorAll('[data-cpa-granularity]');
        btns.forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-cpa-granularity') === state.granularity);
        });
    }

    function populateFilterOptions(options, activeFilters) {
        if (!options) return;

        if (!optionsLoaded) {
            if (els.yearSelect && Array.isArray(options.years)) {
                var yearHtml = '<option value="">Semua Tahun</option>';
                options.years.forEach(function (yr) {
                    yearHtml += '<option value="' + escapeHtml(yr) + '">' + escapeHtml(yr) + '</option>';
                });
                els.yearSelect.innerHTML = yearHtml;
            }

            if (els.customerSelect && Array.isArray(options.customers)) {
                var custHtml = '<option value="">Semua Customer (' + options.customers.length + ')</option>';
                options.customers.forEach(function (c) {
                    var label = c.nama + (c.perusahaan ? ' — ' + c.perusahaan : '');
                    custHtml += '<option value="' + escapeHtml(c.key) + '">' + escapeHtml(label) + '</option>';
                });
                els.customerSelect.innerHTML = custHtml;
            }

            optionsLoaded = true;
        }

        if (els.yearSelect && activeFilters) {
            els.yearSelect.value = activeFilters.year ? String(activeFilters.year) : '';
        }
        if (els.customerSelect && activeFilters) {
            els.customerSelect.value = activeFilters.customer || '';
        }
    }

    function renderSummary(summary, filters) {
        var s = summary || {};
        if (els.periodLabel) {
            els.periodLabel.textContent = (filters && filters.period_label) ? filters.period_label : '-';
        }
        if (els.kpiTotalPembelian) {
            els.kpiTotalPembelian.textContent = formatRp(s.total_pembelian);
        }
        if (els.kpiTerbayar) {
            els.kpiTerbayar.textContent = formatRp(s.total_terbayar);
        }
        if (els.kpiBelumLunas) {
            els.kpiBelumLunas.textContent = formatRp(s.total_belum_lunas);
        }
        if (els.kpiTotalCustomer) {
            els.kpiTotalCustomer.textContent = formatNum(s.total_registered_customers);
        }
        if (els.kpiTransacting) {
            els.kpiTransacting.textContent = formatNum(s.transacting_customers);
        }
        if (els.kpiNonTransacting) {
            els.kpiNonTransacting.textContent = formatNum(s.non_transacting_customers);
        }
        if (els.kpiTotalTransaksi) {
            els.kpiTotalTransaksi.textContent = formatNum(s.total_transaksi);
        }
        if (els.kpiTransaksiSub) {
            var statusTxt = state.status === 'lunas'
                ? 'Invoice Lunas'
                : (state.status === 'belum_lunas' ? 'Invoice Belum Lunas' : 'Seluruh invoice valid');
            els.kpiTransaksiSub.textContent = statusTxt + ' pada filter aktif';
        }
        if (els.kpiAvgPembelian) {
            els.kpiAvgPembelian.textContent = formatRp(s.avg_pembelian);
        }
    }

    function renderTop5Table(tbodyEl, rows, emptyText) {
        if (!tbodyEl) return;
        if (!Array.isArray(rows) || rows.length === 0) {
            tbodyEl.innerHTML = '<tr><td colspan="5" class="cpa-empty-box">' + escapeHtml(emptyText) + '</td></tr>';
            return;
        }

        var html = rows.map(function (row) {
            var rankCls = row.rank <= 3 ? (' cpa-rank-badge--' + row.rank) : '';
            var companyHtml = row.perusahaan
                ? '<div class="cpa-cust-company">' + escapeHtml(row.perusahaan) + '</div>'
                : '';
            var unpaidHtml = row.total_belum_lunas > 0
                ? '<span style="color:#F59E0B;">Sisa: ' + formatRp(row.total_belum_lunas) + '</span>'
                : '<span style="color:#10B981;">Lunas penuh</span>';

            return '<tr class="cpa-clickable-row" data-cust-key="' + escapeHtml(row.cust_key) + '" data-cust-name="' + escapeHtml(row.nama) + '" data-cust-scope="filtered" title="Klik untuk lihat daftar invoice ' + escapeHtml(row.nama) + '">' +
                '<td><span class="cpa-rank-badge' + rankCls + '">' + escapeHtml(row.rank) + '</span></td>' +
                '<td><div class="cpa-cust-name">' + escapeHtml(row.nama) + '<i class="ri-arrow-right-up-line cpa-row-link-icon"></i></div>' + companyHtml + '</td>' +
                '<td class="text-end tabular-nums">' +
                '<div class="fw-semibold">' + formatRp(row.total_pembelian) + '</div>' +
                '<div class="cpa-sub-money">' + unpaidHtml + '</div>' +
                '</td>' +
                '<td class="text-center tabular-nums"><span class="fw-semibold">' + formatNum(row.jumlah_invoice) + '</span></td>' +
                '<td class="text-end tabular-nums" style="white-space:nowrap;">' + escapeHtml(row.last_transaction_label || '-') + '</td>' +
                '</tr>';
        }).join('');

        tbodyEl.innerHTML = html;
    }

    function renderRankingTable(rankings) {
        if (!els.rankingTbody) return;
        var rows = (rankings && Array.isArray(rankings.data)) ? rankings.data : [];
        var pg = (rankings && rankings.pagination) ? rankings.pagination : { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 };

        if (els.rankingSubtitle) {
            var dirLabelMap = {
                desc: 'diurutkan total pembelian tertinggi',
                asc: 'diurutkan total pembelian terendah',
                sisa_desc: 'diurutkan sisa belum dibayar tertinggi',
                sisa_asc: 'diurutkan sisa belum dibayar terendah'
            };
            var dirLabel = dirLabelMap[state.sort] || dirLabelMap.desc;
            els.rankingSubtitle.textContent = 'Total ' + formatNum(pg.total) + ' customer bertransaksi (' + dirLabel + ')';
        }

        if (rows.length === 0) {
            els.rankingTbody.innerHTML = '<tr><td colspan="6" class="cpa-empty-box"><i class="ri-inbox-line fs-24 d-block mb-1 opacity-50"></i>Tidak ada customer yang cocok dengan filter atau pencarian saat ini.</td></tr>';
        } else {
            els.rankingTbody.innerHTML = rows.map(function (row) {
                var rankCls = (state.sort === 'desc' && row.rank <= 3) ? (' cpa-rank-badge--' + row.rank) : '';
                var subParts = [];
                if (row.perusahaan) subParts.push(escapeHtml(row.perusahaan));
                if (row.no_telepon) subParts.push(escapeHtml(row.no_telepon));
                var subHtml = subParts.length > 0
                    ? '<div class="cpa-cust-company">' + subParts.join(' &bull; ') + '</div>'
                    : '';

                return '<tr class="cpa-clickable-row" data-cust-key="' + escapeHtml(row.cust_key) + '" data-cust-name="' + escapeHtml(row.nama) + '" data-cust-scope="filtered" title="Klik untuk lihat daftar invoice ' + escapeHtml(row.nama) + '">' +
                    '<td><span class="cpa-rank-badge' + rankCls + '">' + escapeHtml(row.rank) + '</span></td>' +
                    '<td><div class="cpa-cust-name">' + escapeHtml(row.nama) + '<i class="ri-arrow-right-up-line cpa-row-link-icon"></i></div>' + subHtml + '</td>' +
                    '<td class="text-end tabular-nums fw-semibold">' + formatRp(row.total_pembelian) + '</td>' +
                    '<td class="text-end tabular-nums">' +
                    '<div style="color:#10B981; font-size:12px; font-weight:600;">Terbayar: ' + formatRp(row.total_terbayar) + '</div>' +
                    '<div style="color:' + (row.total_belum_lunas > 0 ? '#F59E0B' : '#94A3B8') + '; font-size:11.5px;">Belum Lunas: ' + formatRp(row.total_belum_lunas) + '</div>' +
                    '</td>' +
                    '<td class="text-center tabular-nums"><span class="fw-semibold">' + formatNum(row.jumlah_invoice) + '</span> inv</td>' +
                    '<td class="text-end tabular-nums" style="white-space:nowrap;">' + escapeHtml(row.last_transaction_label || '-') + '</td>' +
                    '</tr>';
            }).join('');
        }

        if (els.rankingInfo) {
            els.rankingInfo.textContent = pg.total > 0
                ? 'Menampilkan ' + formatNum(pg.from) + '–' + formatNum(pg.to) + ' dari ' + formatNum(pg.total) + ' customer'
                : 'Menampilkan 0 data';
        }

        renderPaginationControls(els.rankingPagination, pg, function (targetPage) {
            state.page = targetPage;
            fetchAnalytics({ onlySection: 'ranking', anchorEl: els.rankingPagination });
        });
    }

    function renderWithoutTransactions(withoutTx) {
        if (!els.notxTbody) return;
        var rows = (withoutTx && Array.isArray(withoutTx.data)) ? withoutTx.data : [];
        var pg = (withoutTx && withoutTx.pagination) ? withoutTx.pagination : { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 };
        var totalUnfiltered = (withoutTx && typeof withoutTx.total_unfiltered === 'number') ? withoutTx.total_unfiltered : pg.total;

        if (els.notxCountBadge) {
            els.notxCountBadge.textContent = formatNum(totalUnfiltered) + ' Customer';
        }

        if (rows.length === 0) {
            els.notxTbody.innerHTML = '<tr><td colspan="5" class="cpa-empty-box"><i class="ri-checkbox-circle-line fs-24 d-block mb-1 opacity-50"></i>Semua customer terdaftar memiliki transaksi pada periode/filter ini.</td></tr>';
        } else {
            els.notxTbody.innerHTML = rows.map(function (row) {
                var companyHtml = row.perusahaan
                    ? '<div class="cpa-cust-company">' + escapeHtml(row.perusahaan) + '</div>'
                    : '';
                return '<tr class="cpa-clickable-row" data-cust-key="' + escapeHtml(row.cust_key) + '" data-cust-name="' + escapeHtml(row.nama) + '" data-cust-scope="historical" title="Klik untuk lihat riwayat invoice historis ' + escapeHtml(row.nama) + '">' +
                    '<td class="tabular-nums">' + escapeHtml(row.rank) + '</td>' +
                    '<td><div class="cpa-cust-name">' + escapeHtml(row.nama) + '<i class="ri-arrow-right-up-line cpa-row-link-icon"></i></div>' + companyHtml + '</td>' +
                    '<td class="tabular-nums">' + escapeHtml(row.no_telepon || '-') + '</td>' +
                    '<td class="text-center tabular-nums">' + formatNum(row.lifetime_invoices) + ' inv</td>' +
                    '<td class="text-end tabular-nums" style="white-space:nowrap;">' + escapeHtml(row.last_transaction_label || '-') + '</td>' +
                    '</tr>';
            }).join('');
        }

        if (els.notxInfo) {
            els.notxInfo.textContent = pg.total > 0
                ? 'Menampilkan ' + formatNum(pg.from) + '–' + formatNum(pg.to) + ' dari ' + formatNum(pg.total) + ' customer tanpa transaksi'
                : 'Menampilkan 0 data';
        }

        renderPaginationControls(els.notxPagination, pg, function (targetPage) {
            state.no_tx_page = targetPage;
            fetchAnalytics({ onlySection: 'notx', anchorEl: els.notxPagination });
        });
    }

    function renderPaginationControls(containerEl, pg, onPageClick) {
        if (!containerEl) return;
        if (!pg || pg.last_page <= 1) {
            containerEl.innerHTML = '';
            return;
        }

        var current = pg.current_page;
        var last = pg.last_page;
        var isTinyScreen = (window.innerWidth || 1024) < 400;
        var neighbor = isTinyScreen ? 0 : 1;
        var pages = [];

        pages.push(1);
        var start = Math.max(2, current - neighbor);
        var end = Math.min(last - 1, current + neighbor);
        if (isTinyScreen && current <= 2 && last >= 3) {
            end = Math.min(last - 1, 2);
        } else if (isTinyScreen && current >= last - 1 && last >= 3) {
            start = Math.max(2, last - 1);
        }
        if (start > 2) pages.push('...');
        for (var i = start; i <= end; i++) pages.push(i);
        if (end < last - 1) pages.push('...');
        if (last > 1) pages.push(last);

        containerEl.innerHTML = '';

        var prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'cpa-page-btn';
        prevBtn.textContent = '‹';
        prevBtn.setAttribute('aria-label', 'Halaman sebelumnya');
        prevBtn.disabled = current <= 1;
        prevBtn.addEventListener('click', function () { onPageClick(current - 1); });
        containerEl.appendChild(prevBtn);

        pages.forEach(function (p) {
            if (p === '...') {
                var span = document.createElement('span');
                span.className = 'cpa-page-ellipsis text-secondary';
                span.textContent = '…';
                containerEl.appendChild(span);
                return;
            }
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cpa-page-btn' + (p === current ? ' is-active' : '');
            btn.textContent = String(p);
            btn.disabled = p === current;
            btn.addEventListener('click', function () { onPageClick(p); });
            containerEl.appendChild(btn);
        });

        var nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'cpa-page-btn';
        nextBtn.textContent = '›';
        nextBtn.setAttribute('aria-label', 'Halaman berikutnya');
        nextBtn.disabled = current >= last;
        nextBtn.addEventListener('click', function () { onPageClick(current + 1); });
        containerEl.appendChild(nextBtn);
    }

    function renderBarChart(barData) {
        if (!els.barChartEl || typeof ApexCharts === 'undefined') return;

        var dirMode = (barData && barData.direction) ? barData.direction : 'desc';
        var barTitleMap = {
            desc: '10 Customer Teratas',
            asc: '10 Customer Terendah (Bertransaksi)',
            sisa_desc: '10 Customer Sisa Belum Dibayar Tertinggi',
            sisa_asc: '10 Customer Sisa Belum Dibayar Terendah'
        };
        var barSubMap = {
            desc: 'Perbandingan 10 customer dengan total pembelian tertinggi pada filter aktif',
            asc: 'Perbandingan 10 customer dengan total pembelian terendah pada filter aktif',
            sisa_desc: 'Perbandingan 10 customer dengan piutang / sisa belum dibayar terbesar pada filter aktif',
            sisa_asc: 'Perbandingan 10 customer dengan piutang / sisa belum dibayar terkecil pada filter aktif'
        };
        if (els.barTitle) {
            els.barTitle.textContent = barTitleMap[dirMode] || barTitleMap.desc;
        }
        if (els.barSubtitle) {
            els.barSubtitle.textContent = barSubMap[dirMode] || barSubMap.desc;
        }

        if (!barData || !Array.isArray(barData.labels) || barData.labels.length === 0) {
            if (barChartInstance) {
                try { barChartInstance.destroy(); } catch (e) { }
                barChartInstance = null;
            }
            els.barChartEl.innerHTML = '';
            if (els.barEmpty) els.barEmpty.style.display = 'block';
            return;
        }

        if (els.barEmpty) els.barEmpty.style.display = 'none';

        var palette = getChartPalette(isLightTheme());
        var winW = window.innerWidth || 1024;
        var isMobileBar = winW < 576;
        var maxLabelChars = isMobileBar ? 13 : 18;
        var shortLabels = barData.labels.map(function (lbl) {
            return lbl.length > maxLabelChars ? lbl.slice(0, maxLabelChars - 1) + '…' : lbl;
        });

        function formatCompactBarRp(val) {
            var n = Number(val) || 0;
            if (n <= 0) return isMobileBar ? '0' : 'Rp 0';
            if (n >= 1000000000) {
                var mVal = n / 1000000000;
                var mStr = Number.isInteger(mVal) ? mVal : mVal.toLocaleString('id-ID', { maximumFractionDigits: 1 });
                return (isMobileBar ? '' : 'Rp ') + mStr + ' M';
            }
            if (n >= 1000000) {
                var jtVal = n / 1000000;
                var jtStr = Number.isInteger(jtVal) ? jtVal : jtVal.toLocaleString('id-ID', { maximumFractionDigits: 0 });
                return (isMobileBar ? '' : 'Rp ') + jtStr + ' jt';
            }
            if (n >= 1000) {
                var rbVal = n / 1000;
                return (isMobileBar ? '' : 'Rp ') + Math.round(rbVal) + ' rb';
            }
            return (isMobileBar ? '' : 'Rp ') + Math.round(n);
        }

        var options = {
            series: [
                {
                    name: 'Terbayar',
                    data: barData.total_terbayar
                },
                {
                    name: 'Belum Lunas',
                    data: barData.total_belum_lunas
                }
            ],
            chart: {
                type: 'bar',
                height: Math.max(isMobileBar ? 280 : 290, barData.labels.length * (isMobileBar ? 32 : 34) + 56),
                stacked: true,
                toolbar: { show: false },
                background: 'transparent',
                fontFamily: 'inherit'
            },
            colors: ['#10B981', '#F59E0B'],
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: isMobileBar ? '58%' : '62%',
                    borderRadius: 4
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: shortLabels,
                tickAmount: isMobileBar ? 2 : 5,
                forceNiceScale: true,
                labels: {
                    rotate: 0,
                    hideOverlappingLabels: true,
                    trim: true,
                    style: { colors: palette.labelColor, fontSize: isMobileBar ? '10px' : '11px', fontWeight: 500 },
                    formatter: function (val) { return formatCompactBarRp(val); }
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: palette.labelColor, fontSize: isMobileBar ? '10.5px' : '11.5px' },
                    maxWidth: isMobileBar ? 96 : 140
                }
            },
            grid: {
                borderColor: palette.gridColor,
                strokeDashArray: 4,
                xaxis: { lines: { show: true } },
                yaxis: { lines: { show: false } },
                padding: { left: isMobileBar ? 4 : 10, right: isMobileBar ? 10 : 12 }
            },
            legend: {
                position: 'top',
                horizontalAlign: isMobileBar ? 'left' : 'right',
                labels: { colors: palette.legendColor },
                fontSize: isMobileBar ? '11.5px' : '12px',
                itemMargin: { horizontal: 8 }
            },
            tooltip: {
                theme: palette.tooltipTheme,
                shared: true,
                intersect: false,
                custom: function (ctx) {
                    var idx = ctx.dataPointIndex;
                    var meta = (barData.meta && barData.meta[idx]) ? barData.meta[idx] : {};
                    var total = barData.total_pembelian[idx] || 0;
                    var paid = barData.total_terbayar[idx] || 0;
                    var unpaid = barData.total_belum_lunas[idx] || 0;
                    var inv = barData.jumlah_invoice[idx] || 0;

                    return '<div style="padding:10px 12px; font-size:12px; line-height:1.55; max-width:290px; box-sizing:border-box; white-space:normal; word-break:break-word;">' +
                        '<div style="font-weight:700; margin-bottom:2px;">' + escapeHtml(meta.nama || barData.labels[idx]) + '</div>' +
                        (meta.perusahaan ? '<div style="opacity:0.75; font-size:11px; margin-bottom:4px;">' + escapeHtml(meta.perusahaan) + '</div>' : '') +
                        '<div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap;"><span>Total Pembelian:</span><strong>' + formatRp(total) + '</strong></div>' +
                        '<div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; color:#10B981;"><span>Terbayar:</span><strong>' + formatRp(paid) + '</strong></div>' +
                        '<div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; color:#F59E0B;"><span>Belum Lunas:</span><strong>' + formatRp(unpaid) + '</strong></div>' +
                        '<div style="opacity:0.8; margin-top:4px; font-size:11px;">' + formatNum(inv) + ' invoice &bull; Terakhir: ' + escapeHtml(meta.last_transaction_label || '-') + '</div>' +
                        '</div>';
                }
            }
        };

        if (barChartInstance) {
            try { barChartInstance.destroy(); } catch (e) { }
            barChartInstance = null;
        }
        barChartInstance = new ApexCharts(els.barChartEl, options);
        barChartInstance.render();
    }

    function renderTrendChart(trendData) {
        if (!els.trendChartEl || typeof ApexCharts === 'undefined') return;

        var granLabel = state.granularity === 'daily'
            ? 'Harian'
            : (state.granularity === 'yearly' ? 'Tahunan' : 'Bulanan');
        if (els.trendSubtitle) {
            els.trendSubtitle.textContent = 'Perkembangan pembelian customer per periode (' + granLabel + ')';
        }

        if (!trendData || !Array.isArray(trendData.labels) || trendData.labels.length === 0) {
            if (trendChartInstance) {
                try { trendChartInstance.destroy(); } catch (e) { }
                trendChartInstance = null;
            }
            els.trendChartEl.innerHTML = '';
            if (els.trendEmpty) els.trendEmpty.style.display = 'block';
            return;
        }

        if (els.trendEmpty) els.trendEmpty.style.display = 'none';

        var palette = getChartPalette(isLightTheme());
        var count = trendData.labels.length;
        var manyPoints = count > 12;
        var winW = window.innerWidth || 1024;
        var isMobileTrend = winW < 576;
        var isNarrowTrend = winW < 420;

        // Deteksi apakah label bulanan/harian berada di tahun yang sama
        var yearsInLabels = {};
        trendData.labels.forEach(function (lbl) {
            var mYear = String(lbl).match(/(\d{4})$/);
            if (mYear) yearsInLabels[mYear[1]] = true;
        });
        var singleYear = Object.keys(yearsInLabels).length === 1;
        var singleYearMonthly = state.granularity === 'monthly' && singleYear;

        // Ringkas label sumbu X agar selalu rapi & tidak pernah bertabrakan:
        var displayCategories = trendData.labels.map(function (lbl) {
            var str = String(lbl);
            var mDaily = str.match(/^0?(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})$/);
            if (mDaily) {
                return singleYear
                    ? (mDaily[1] + ' ' + mDaily[2])
                    : (mDaily[1] + ' ' + mDaily[2] + " '" + mDaily[3].slice(-2));
            }
            var mMonthly = str.match(/^([A-Za-z]+)\s+(\d{4})$/);
            if (mMonthly) {
                if (singleYearMonthly) return mMonthly[1];
                if (manyPoints) return mMonthly[1] + " '" + mMonthly[2].slice(-2);
            }
            return str;
        });

        // Tentukan jarak label berdasarkan lebar layar supaya tidak pernah numpuk / duplikat
        var labelStep = 1;
        if (isNarrowTrend) {
            labelStep = count > 9 ? 3 : (count > 5 ? 2 : 1);
        } else if (isMobileTrend) {
            labelStep = count > 7 ? 2 : 1;
        } else if (manyPoints) {
            labelStep = Math.ceil(count / 7);
        }

        var visibleLabelSet = {};
        displayCategories.forEach(function (val, idx) {
            if (idx === 0 || idx === count - 1 || (idx % labelStep === 0)) {
                visibleLabelSet[idx] = true;
            }
        });
        // Hindari label kedua-terakhir menempel terlalu dekat dengan label terakhir
        if (labelStep > 1 && count > 2) {
            var prevVisible = -1;
            Object.keys(visibleLabelSet).map(Number).sort(function (a, b) { return a - b; }).forEach(function (idx) {
                if (idx === count - 1 && prevVisible >= 0 && (idx - prevVisible) < Math.max(2, Math.floor(labelStep * 0.6))) {
                    delete visibleLabelSet[prevVisible];
                }
                prevVisible = idx;
            });
        }

        var sparseCategories = displayCategories.map(function (val, idx) {
            return visibleLabelSet[idx] ? val : '';
        });

        function formatCleanYAxis(val) {
            var n = Number(val) || 0;
            if (n <= 0) return 'Rp 0';
            if (n >= 1000000000) {
                var mVal = n / 1000000000;
                return 'Rp ' + (Number.isInteger(mVal) ? mVal : mVal.toLocaleString('id-ID', { maximumFractionDigits: 1 })) + ' M';
            }
            if (n >= 1000000) {
                var jtVal = n / 1000000;
                return 'Rp ' + (Number.isInteger(jtVal) ? jtVal : jtVal.toLocaleString('id-ID', { maximumFractionDigits: 1 })) + ' jt';
            }
            if (n >= 1000) {
                var rbVal = n / 1000;
                return 'Rp ' + (Number.isInteger(rbVal) ? rbVal : rbVal.toLocaleString('id-ID', { maximumFractionDigits: 0 })) + ' rb';
            }
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        var options = {
            series: [
                {
                    name: 'Total Pembelian',
                    data: trendData.total_pembelian
                },
                {
                    name: 'Terbayar',
                    data: trendData.total_terbayar
                }
            ],
            chart: {
                type: 'area',
                height: isMobileTrend ? 285 : 335,
                toolbar: { show: false },
                zoom: { enabled: false },
                background: 'transparent',
                fontFamily: 'inherit',
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 400
                }
            },
            colors: ['#0EA5E9', '#10B981'],
            stroke: {
                curve: manyPoints ? 'straight' : 'smooth',
                width: [2.5, 2],
                dashArray: [0, 5]
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: [0.24, 0.08],
                    opacityTo: [0.01, 0.0],
                    stops: [0, 92, 100]
                }
            },
            markers: {
                size: count <= 12 ? (isMobileTrend ? 3.5 : 4) : 0,
                strokeWidth: 2,
                strokeColors: isLightTheme() ? '#FFFFFF' : '#0F172A',
                hover: { size: 6 }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: sparseCategories,
                tickPlacement: 'on',
                labels: {
                    style: { colors: palette.labelColor, fontSize: isMobileTrend ? '10.5px' : '11px', fontWeight: 500 },
                    rotate: 0,
                    hideOverlappingLabels: false,
                    trim: false
                },
                axisBorder: { show: false },
                axisTicks: { show: false },
                crosshairs: {
                    show: true,
                    stroke: { color: palette.labelColor, width: 1, dashArray: 3 }
                }
            },
            yaxis: {
                min: 0,
                tickAmount: isMobileTrend ? 4 : 5,
                forceNiceScale: true,
                labels: {
                    style: { colors: palette.labelColor, fontSize: isMobileTrend ? '10px' : '11px', fontWeight: 500 },
                    formatter: formatCleanYAxis
                }
            },
            grid: {
                borderColor: palette.gridColor,
                strokeDashArray: 4,
                padding: { top: 8, right: isMobileTrend ? 10 : 14, bottom: 4, left: isMobileTrend ? 2 : 6 }
            },
            legend: {
                position: 'top',
                horizontalAlign: isMobileTrend ? 'left' : 'right',
                labels: { colors: palette.legendColor },
                fontSize: isMobileTrend ? '11.5px' : '12px',
                markers: { width: 9, height: 9, radius: 9 },
                itemMargin: { horizontal: 8 }
            },
            tooltip: {
                theme: palette.tooltipTheme,
                shared: true,
                intersect: false,
                custom: function (ctx) {
                    var idx = ctx.dataPointIndex;
                    var lbl = trendData.labels[idx] || '-';
                    var total = trendData.total_pembelian[idx] || 0;
                    var paid = trendData.total_terbayar[idx] || 0;
                    var unpaid = trendData.total_belum_lunas[idx] || 0;
                    var inv = trendData.jumlah_invoice[idx] || 0;
                    var cust = trendData.jumlah_customer[idx] || 0;

                    return '<div style="padding:10px 12px; font-size:12px; line-height:1.55; max-width:280px; box-sizing:border-box; white-space:normal; word-break:break-word;">' +
                        '<div style="font-weight:700; margin-bottom:4px;">' + escapeHtml(lbl) + '</div>' +
                        '<div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; color:#0EA5E9;"><span>Total Pembelian:</span><strong>' + formatRp(total) + '</strong></div>' +
                        '<div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; color:#10B981;"><span>Terbayar:</span><strong>' + formatRp(paid) + '</strong></div>' +
                        '<div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; color:#F59E0B;"><span>Belum Lunas:</span><strong>' + formatRp(unpaid) + '</strong></div>' +
                        '<div style="opacity:0.8; margin-top:4px; font-size:11px;">' + formatNum(inv) + ' invoice &bull; ' + formatNum(cust) + ' customer aktif</div>' +
                        '</div>';
                }
            }
        };

        if (trendChartInstance) {
            try { trendChartInstance.destroy(); } catch (e) { }
            trendChartInstance = null;
        }
        trendChartInstance = new ApexCharts(els.trendChartEl, options);
        trendChartInstance.render();
    }

    function buildQueryParams() {
        var params = new URLSearchParams();
        params.set('period', state.period);
        if (state.year) params.set('year', state.year);
        if (state.period === 'custom') {
            if (state.start_date) params.set('start_date', state.start_date);
            if (state.end_date) params.set('end_date', state.end_date);
        }
        if (state.customer) params.set('customer', state.customer);
        params.set('status', state.status);
        params.set('sort', state.sort);
        if (state.search) params.set('search', state.search);
        params.set('page', String(state.page));
        params.set('per_page', String(state.per_page));
        params.set('no_tx_page', String(state.no_tx_page));
        params.set('no_tx_per_page', String(state.no_tx_per_page));
        if (state.no_tx_search) params.set('no_tx_search', state.no_tx_search);
        params.set('granularity', state.granularity);
        return params;
    }

    function fetchAnalytics(opts) {
        opts = opts || {};
        var onlySection = opts.onlySection || null;
        var anchorEl = opts.anchorEl || null;

        if (activeAbortController) {
            try { activeAbortController.abort(); } catch (e) { }
        }
        activeAbortController = typeof AbortController !== 'undefined' ? new AbortController() : null;

        hideError();
        setLoading(true, onlySection);

        var url = endpoint + '?' + buildQueryParams().toString();
        var fetchOpts = {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        };
        if (activeAbortController) {
            fetchOpts.signal = activeAbortController.signal;
        }

        fetch(url, fetchOpts)
            .then(function (response) {
                if (response.status === 403) {
                    throw new Error('Anda tidak memiliki izin mengakses Customer Purchase Analytics.');
                }
                if (!response.ok) {
                    throw new Error('Gagal memuat data (HTTP ' + response.status + ').');
                }
                return response.json();
            })
            .then(function (data) {
                if (!data || data.status !== 'success') {
                    throw new Error((data && data.message) || 'Format respons server tidak valid.');
                }

                // Simpan posisi vertikal pagination agar layar tidak melompat saat jumlah baris berubah
                var prevAnchorTop = anchorEl ? anchorEl.getBoundingClientRect().top : null;

                lastPayload = data;
                if (onlySection === 'ranking') {
                    renderRankingTable(data.rankings);
                } else if (onlySection === 'notx') {
                    renderWithoutTransactions(data.without_transactions);
                } else {
                    populateFilterOptions(data.options, data.filters);
                    renderSummary(data.summary, data.filters);
                    renderTop5Table(els.topHighestTbody, data.top_highest, 'Belum ada customer bertransaksi pada filter ini.');
                    renderTop5Table(els.topLowestTbody, data.top_lowest, 'Belum ada customer bertransaksi pada filter ini.');
                    renderRankingTable(data.rankings);
                    renderWithoutTransactions(data.without_transactions);
                    renderBarChart(data.bar_chart);
                    renderTrendChart(data.trend_chart);
                }

                // Kunci kembali posisi tombol pagination tepat di bawah jari / kursor pengguna
                if (anchorEl && prevAnchorTop !== null) {
                    var nextAnchorTop = anchorEl.getBoundingClientRect().top;
                    var deltaY = nextAnchorTop - prevAnchorTop;
                    if (Math.abs(deltaY) > 1) {
                        window.scrollBy({ top: deltaY, left: 0, behavior: 'auto' });
                    }
                }
            })
            .catch(function (err) {
                if (err && err.name === 'AbortError') {
                    return;
                }
                console.error('Customer Purchase Analytics error:', err);
                showError((err && err.message) || 'Terjadi kesalahan saat mengambil data.');
            })
            .finally(function () {
                setLoading(false, onlySection);
            });
    }

    // Event Bindings
    if (els.periodButtonsWrap) {
        els.periodButtonsWrap.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-cpa-period]');
            if (!btn) return;
            var newPeriod = btn.getAttribute('data-cpa-period');
            state.period = newPeriod;
            state.page = 1;
            state.no_tx_page = 1;

            if (newPeriod === 'all' || newPeriod === 'custom') {
                state.year = '';
                if (els.yearSelect) els.yearSelect.value = '';
            } else if (newPeriod === 'year') {
                state.year = String(new Date().getFullYear());
            } else {
                state.year = '';
            }

            if (newPeriod === 'today') {
                state.granularity = 'daily';
                syncGranularityButtonsUI();
            } else if (newPeriod === 'all') {
                state.granularity = 'yearly';
                syncGranularityButtonsUI();
            } else if (newPeriod === 'year' || newPeriod === 'month') {
                state.granularity = newPeriod === 'month' ? 'daily' : 'monthly';
                syncGranularityButtonsUI();
            }

            syncPeriodButtonsUI();

            if (newPeriod !== 'custom') {
                fetchAnalytics();
            }
        });
    }

    if (els.applyCustomBtn) {
        els.applyCustomBtn.addEventListener('click', function () {
            state.period = 'custom';
            state.year = '';
            state.start_date = els.startDate ? els.startDate.value : '';
            state.end_date = els.endDate ? els.endDate.value : '';
            state.page = 1;
            state.no_tx_page = 1;
            if (els.yearSelect) els.yearSelect.value = '';
            syncPeriodButtonsUI();
            fetchAnalytics();
        });
    }

    if (els.yearSelect) {
        els.yearSelect.addEventListener('change', function () {
            var val = els.yearSelect.value;
            state.year = val;
            state.period = val ? 'year' : 'all';
            state.page = 1;
            state.no_tx_page = 1;
            state.granularity = val ? 'monthly' : 'yearly';
            syncPeriodButtonsUI();
            syncGranularityButtonsUI();
            fetchAnalytics();
        });
    }

    if (els.customerSelect) {
        els.customerSelect.addEventListener('change', function () {
            state.customer = els.customerSelect.value;
            state.page = 1;
            state.no_tx_page = 1;
            fetchAnalytics();
        });
    }

    if (els.statusSelect) {
        els.statusSelect.addEventListener('change', function () {
            state.status = els.statusSelect.value;
            state.page = 1;
            state.no_tx_page = 1;
            fetchAnalytics();
        });
    }

    if (els.sortSelect) {
        els.sortSelect.addEventListener('change', function () {
            state.sort = els.sortSelect.value;
            state.page = 1;
            fetchAnalytics();
        });
    }

    if (els.granularityWrap) {
        els.granularityWrap.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-cpa-granularity]');
            if (!btn) return;
            var g = btn.getAttribute('data-cpa-granularity');
            if (g === state.granularity) return;
            state.granularity = g;
            syncGranularityButtonsUI();
            fetchAnalytics();
        });
    }

    if (els.rankingSearch) {
        els.rankingSearch.addEventListener('input', function () {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function () {
                state.search = els.rankingSearch.value.trim();
                state.page = 1;
                fetchAnalytics();
            }, 350);
        });
    }

    if (els.rankingPerPage) {
        els.rankingPerPage.addEventListener('change', function () {
            state.per_page = parseInt(els.rankingPerPage.value, 10) || 10;
            state.page = 1;
            fetchAnalytics();
        });
    }

    if (els.notxSearch) {
        els.notxSearch.addEventListener('input', function () {
            clearTimeout(noTxSearchDebounceTimer);
            noTxSearchDebounceTimer = setTimeout(function () {
                state.no_tx_search = els.notxSearch.value.trim();
                state.no_tx_page = 1;
                fetchAnalytics();
            }, 350);
        });
    }

    if (els.retryBtn) {
        els.retryBtn.addEventListener('click', function () {
            fetchAnalytics();
        });
    }

    if (els.resetBtn) {
        els.resetBtn.addEventListener('click', function () {
            state.period = 'year';
            state.year = '';
            state.start_date = '';
            state.end_date = '';
            state.customer = '';
            state.status = 'all';
            state.sort = 'desc';
            state.search = '';
            state.page = 1;
            state.per_page = 10;
            state.no_tx_page = 1;
            state.no_tx_search = '';
            state.granularity = 'monthly';

            if (els.yearSelect) els.yearSelect.value = '';
            if (els.customerSelect) els.customerSelect.value = '';
            if (els.statusSelect) els.statusSelect.value = 'all';
            if (els.sortSelect) els.sortSelect.value = 'desc';
            if (els.rankingSearch) els.rankingSearch.value = '';
            if (els.rankingPerPage) els.rankingPerPage.value = '10';
            if (els.notxSearch) els.notxSearch.value = '';

            syncPeriodButtonsUI();
            syncGranularityButtonsUI();
            fetchAnalytics();
        });
    }

    function openCustomerInvoicesModal(custKey, custName, scope) {
        if (!custKey || !els.modalEl) return;

        if (els.modalCloseBtn) {
            els.modalCloseBtn.classList.toggle('btn-close-white', !isLightTheme());
        }
        if (els.modalTitle) els.modalTitle.textContent = custName || custKey;
        if (els.modalPeriodBadge) els.modalPeriodBadge.textContent = scope === 'historical' ? 'Semua Periode (Historis)' : (els.periodLabel ? els.periodLabel.textContent : '-');
        if (els.modalSubtitle) els.modalSubtitle.textContent = 'Memuat daftar invoice...';
        if (els.modalCount) els.modalCount.textContent = '...';
        if (els.modalTotal) els.modalTotal.textContent = '...';
        if (els.modalPaid) els.modalPaid.textContent = '...';
        if (els.modalUnpaid) els.modalUnpaid.textContent = '...';
        if (els.modalTbody) els.modalTbody.innerHTML = '<tr><td colspan="7" class="cpa-empty-box">Memuat daftar invoice...</td></tr>';
        if (els.modalListLink) {
            els.modalListLink.href = listInvoiceBaseUrl + '?search=' + encodeURIComponent(custName || custKey);
        }

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(els.modalEl).show();
        }

        var params = new URLSearchParams();
        params.set('customer', custKey);
        params.set('scope', scope || 'filtered');
        params.set('period', state.period);
        if (state.year) params.set('year', state.year);
        if (state.period === 'custom') {
            if (state.start_date) params.set('start_date', state.start_date);
            if (state.end_date) params.set('end_date', state.end_date);
        }
        params.set('status', state.status);

        fetch(invoicesEndpoint + '?' + params.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Gagal memuat daftar invoice (HTTP ' + res.status + ').');
                return res.json();
            })
            .then(function (data) {
                if (!data || data.status !== 'success') {
                    throw new Error((data && data.message) || 'Data invoice tidak valid.');
                }

                var meta = data.customer || {};
                var sum = data.summary || {};
                var invs = Array.isArray(data.invoices) ? data.invoices : [];

                if (els.modalTitle) els.modalTitle.textContent = meta.nama || custName || custKey;
                if (els.modalPeriodBadge) els.modalPeriodBadge.textContent = data.period_label || '-';
                if (els.modalSubtitle) {
                    var sub = [];
                    if (meta.perusahaan) sub.push(meta.perusahaan);
                    if (meta.no_telepon) sub.push(meta.no_telepon);
                    els.modalSubtitle.textContent = sub.length > 0 ? sub.join(' • ') : 'Daftar invoice penjualan valid milik customer ini';
                }
                if (els.modalListLink && data.list_invoice_url) {
                    els.modalListLink.href = data.list_invoice_url;
                }
                if (els.modalCount) els.modalCount.textContent = formatNum(sum.jumlah_invoice) + ' Invoice';
                if (els.modalTotal) els.modalTotal.textContent = formatRp(sum.total_pembelian);
                if (els.modalPaid) els.modalPaid.textContent = formatRp(sum.total_terbayar);
                if (els.modalUnpaid) els.modalUnpaid.textContent = formatRp(sum.total_belum_lunas);

                if (!els.modalTbody) return;
                if (invs.length === 0) {
                    els.modalTbody.innerHTML = '<tr><td colspan="7" class="cpa-empty-box">Tidak ada invoice valid yang ditemukan untuk customer ini pada periode tersebut.</td></tr>';
                    return;
                }

                els.modalTbody.innerHTML = invs.map(function (inv) {
                    var isLunas = String(inv.status || '').toLowerCase() === 'lunas';
                    var badgeCls = isLunas ? 'cpa-status-badge--lunas' : 'cpa-status-badge--belum';
                    return '<tr>' +
                        '<td class="fw-semibold tabular-nums" style="white-space:nowrap;">#' + escapeHtml(inv.nomor_invoice) + '</td>' +
                        '<td class="tabular-nums" style="white-space:nowrap;">' + escapeHtml(inv.tgl_penjualan_label) + '</td>' +
                        '<td><div>' + escapeHtml(inv.jenis_invoice) + '</div><div class="cpa-cust-company">' + escapeHtml(inv.jenis_pembayaran) + '</div></td>' +
                        '<td class="text-center"><span class="cpa-status-badge ' + badgeCls + '">' + escapeHtml(inv.status) + '</span></td>' +
                        '<td class="text-end tabular-nums fw-semibold" style="white-space:nowrap;">' + formatRp(inv.total_pembayaran) + '</td>' +
                        '<td class="text-end tabular-nums" style="white-space:nowrap;">' +
                        '<div style="color:#10B981; font-size:11.5px; font-weight:600;">Terbayar: ' + formatRp(inv.terbayar) + '</div>' +
                        '<div style="color:' + (inv.belum_lunas > 0 ? '#F59E0B' : '#94A3B8') + '; font-size:11px;">Sisa: ' + formatRp(inv.belum_lunas) + '</div>' +
                        '</td>' +
                        '<td class="text-end" style="white-space:nowrap;">' +
                        '<a href="' + escapeHtml(inv.cetak_url) + '" target="_blank" rel="noopener" class="cpa-inv-action-btn me-1" title="Lihat / Cetak Invoice"><i class="ri-file-text-line"></i>Lihat</a>' +
                        '<a href="' + escapeHtml(inv.edit_url) + '" target="_blank" rel="noopener" class="cpa-inv-action-btn" title="Edit Invoice"><i class="ri-pencil-line"></i>Edit</a>' +
                        '</td>' +
                        '</tr>';
                }).join('');
            })
            .catch(function (err) {
                if (els.modalTbody) {
                    els.modalTbody.innerHTML = '<tr><td colspan="7" class="cpa-empty-box text-danger">' + escapeHtml((err && err.message) || 'Gagal memuat daftar invoice.') + '</td></tr>';
                }
            });
    }

    // Delegated click handler untuk semua baris customer (Top 5, Peringkat, & Tanpa Transaksi)
    sectionEl.addEventListener('click', function (e) {
        var row = e.target.closest('tr.cpa-clickable-row');
        if (!row) return;
        var custKey = row.getAttribute('data-cust-key');
        var custName = row.getAttribute('data-cust-name');
        var scope = row.getAttribute('data-cust-scope') || 'filtered';
        openCustomerInvoicesModal(custKey, custName, scope);
    });

    // Hook untuk sinkronisasi tema Dark/Light dari updateAllChartsTheme() di welcome.blade.php
    window.updateCustomerAnalyticsTheme = function (theme) {
        if (!lastPayload) return;
        renderBarChart(lastPayload.bar_chart);
        renderTrendChart(lastPayload.trend_chart);
    };

    // Responsif saat ukuran layar / orientasi HP berubah
    var cpaResizeTimer = null;
    var cpaLastBucket = (window.innerWidth || 1024) < 420 ? 'xs' : ((window.innerWidth || 1024) < 576 ? 'sm' : 'md');
    window.addEventListener('resize', function () {
        if (!lastPayload) return;
        clearTimeout(cpaResizeTimer);
        cpaResizeTimer = setTimeout(function () {
            var w = window.innerWidth || 1024;
            var bucket = w < 420 ? 'xs' : (w < 576 ? 'sm' : 'md');
            if (bucket !== cpaLastBucket) {
                cpaLastBucket = bucket;
                renderBarChart(lastPayload.bar_chart);
                renderTrendChart(lastPayload.trend_chart);
                if (lastPayload.rankings && lastPayload.rankings.pagination) {
                    renderPaginationControls(els.rankingPagination, lastPayload.rankings.pagination, function (targetPage) {
                        state.page = targetPage;
                        fetchAnalytics({ onlySection: 'ranking', anchorEl: els.rankingPagination });
                    });
                }
                if (lastPayload.without_transactions && lastPayload.without_transactions.pagination) {
                    renderPaginationControls(els.notxPagination, lastPayload.without_transactions.pagination, function (targetPage) {
                        state.no_tx_page = targetPage;
                        fetchAnalytics({ onlySection: 'notx', anchorEl: els.notxPagination });
                    });
                }
            }
        }, 200);
    }, { passive: true });

    // Init saat DOM siap
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            syncPeriodButtonsUI();
            syncGranularityButtonsUI();
            fetchAnalytics();
        });
    } else {
        syncPeriodButtonsUI();
        syncGranularityButtonsUI();
        fetchAnalytics();
    }
})();
