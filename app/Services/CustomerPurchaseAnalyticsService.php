<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class CustomerPurchaseAnalyticsService
{
    /**
     * Ambil seluruh data Customer Purchase Analytics secara terpadu
     * untuk summary card, top 5 tertinggi/terendah, customer tanpa transaksi,
     * tabel peringkat berpaginasi, bar chart top 10, dan line chart tren pembelian.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function getAnalytics(array $params = []): array
    {
        Carbon::setLocale('id');

        $normalized = $this->normalizeParams($params);

        // 1. Daftar opsi filter (tahun & customer historis)
        $availableYears = $this->getAvailableYears();
        $customerOptions = $this->getCustomerOptions();

        // 2. Summary KPI
        $summary = $this->getSummary($normalized);

        // 3. Top 5 Tertinggi & Top 5 Terendah (hanya customer bertransaksi pada filter aktif)
        $topHighest = $this->getTopCustomers($normalized, 'desc', 5);
        $topLowest = $this->getTopCustomers($normalized, 'asc', 5);

        // 4. Bar Chart (10 Customer Teratas / sesuai arah urutan)
        $barChart = $this->getBarChartData($normalized, 10);

        // 5. Tabel Peringkat Seluruh Customer (search + server-side pagination)
        $rankings = $this->getRankedCustomers($normalized);

        // 6. Daftar Terpisah Customer Tanpa Transaksi pada periode/filter terpilih
        $withoutTransactions = $this->getCustomersWithoutTransactions($normalized);

        // Pastikan konsistensi angka non_transacting_customers di summary (tanpa terpengaruh no_tx_search)
        $summary['non_transacting_customers'] = $withoutTransactions['total_unfiltered'];

        // 7. Line Chart Tren Pembelian (Harian / Bulanan / Tahunan)
        $trendChart = $this->getTrendChartData($normalized);

        return [
            'status' => 'success',
            'filters' => [
                'period' => $normalized['period'],
                'period_label' => $normalized['period_label'],
                'year' => $normalized['year'],
                'start_date' => $normalized['start_date'],
                'end_date' => $normalized['end_date'],
                'customer' => $normalized['customer'],
                'status' => $normalized['status'],
                'sort' => $normalized['sort'],
                'search' => $normalized['search'],
                'granularity' => $normalized['granularity'],
            ],
            'options' => [
                'years' => $availableYears,
                'customers' => $customerOptions,
            ],
            'summary' => $summary,
            'top_highest' => $topHighest,
            'top_lowest' => $topLowest,
            'bar_chart' => $barChart,
            'trend_chart' => $trendChart,
            'rankings' => $rankings,
            'without_transactions' => $withoutTransactions,
        ];
    }

    /**
     * Normalisasi seluruh parameter filter agar konsisten di semua query.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function normalizeParams(array $params): array
    {
        $period = strtolower(trim((string) ($params['period'] ?? 'year')));
        if (!in_array($period, ['today', 'month', 'year', 'all', 'custom'], true)) {
            $period = 'year';
        }

        $yearRaw = trim((string) ($params['year'] ?? ''));
        $year = ($yearRaw !== '' && ctype_digit($yearRaw) && (int) $yearRaw >= 2000 && (int) $yearRaw <= 2100)
            ? (int) $yearRaw
            : null;

        $startDate = null;
        $endDate = null;
        $periodLabel = 'Semua Periode';
        $now = Carbon::now();

        if ($period === 'custom') {
            $sRaw = trim((string) ($params['start_date'] ?? ''));
            $eRaw = trim((string) ($params['end_date'] ?? ''));

            try {
                $sDt = $sRaw !== '' ? Carbon::parse($sRaw)->startOfDay() : $now->copy()->startOfMonth()->startOfDay();
                $eDt = $eRaw !== '' ? Carbon::parse($eRaw)->endOfDay() : $now->copy()->endOfDay();
            } catch (\Throwable $e) {
                $sDt = $now->copy()->startOfMonth()->startOfDay();
                $eDt = $now->copy()->endOfDay();
            }

            if ($sDt->gt($eDt)) {
                [$sDt, $eDt] = [$eDt->copy()->startOfDay(), $sDt->copy()->endOfDay()];
            }

            $startDate = $sDt->format('Y-m-d');
            $endDate = $eDt->format('Y-m-d');
            $periodLabel = $sDt->translatedFormat('d M Y') . ' – ' . $eDt->translatedFormat('d M Y');
            $year = null;
        } elseif ($year !== null && $period === 'year') {
            $sDt = Carbon::create($year, 1, 1)->startOfDay();
            $eDt = Carbon::create($year, 12, 31)->endOfDay();
            $startDate = $sDt->format('Y-m-d');
            $endDate = $eDt->format('Y-m-d');
            $periodLabel = 'Tahun ' . $year;
        } elseif ($period === 'today') {
            $startDate = $now->format('Y-m-d');
            $endDate = $now->format('Y-m-d');
            $periodLabel = 'Hari Ini (' . $now->translatedFormat('d M Y') . ')';
            $year = (int) $now->year;
        } elseif ($period === 'month') {
            $sDt = $now->copy()->startOfMonth();
            $eDt = $now->copy()->endOfMonth();
            $startDate = $sDt->format('Y-m-d');
            $endDate = $eDt->format('Y-m-d');
            $periodLabel = 'Bulan Ini (' . $now->translatedFormat('F Y') . ')';
            $year = (int) $now->year;
        } elseif ($period === 'year') {
            $targetYear = $year ?? (int) $now->year;
            $sDt = Carbon::create($targetYear, 1, 1);
            $eDt = Carbon::create($targetYear, 12, 31);
            $startDate = $sDt->format('Y-m-d');
            $endDate = $eDt->format('Y-m-d');
            $periodLabel = 'Tahun ' . $targetYear;
            $year = $targetYear;
        } else {
            // 'all'
            if ($year !== null) {
                $sDt = Carbon::create($year, 1, 1);
                $eDt = Carbon::create($year, 12, 31);
                $startDate = $sDt->format('Y-m-d');
                $endDate = $eDt->format('Y-m-d');
                $periodLabel = 'Tahun ' . $year;
                $period = 'year';
            } else {
                $periodLabel = 'Semua Periode';
            }
        }

        $status = strtolower(trim((string) ($params['status'] ?? 'all')));
        if (!in_array($status, ['all', 'lunas', 'belum_lunas'], true)) {
            $status = 'all';
        }

        $sort = strtolower(trim((string) ($params['sort'] ?? 'desc')));
        if (!in_array($sort, ['desc', 'asc', 'sisa_desc', 'sisa_asc'], true)) {
            $sort = 'desc';
        }

        $granularity = strtolower(trim((string) ($params['granularity'] ?? 'monthly')));
        if (!in_array($granularity, ['daily', 'monthly', 'yearly'], true)) {
            $granularity = 'monthly';
        }

        $customer = strtolower(trim((string) ($params['customer'] ?? '')));
        $search = trim((string) ($params['search'] ?? ''));

        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(5, min(50, (int) ($params['per_page'] ?? 10)));

        $noTxPage = max(1, (int) ($params['no_tx_page'] ?? 1));
        $noTxPerPage = max(5, min(50, (int) ($params['no_tx_per_page'] ?? 8)));
        $noTxSearch = trim((string) ($params['no_tx_search'] ?? ''));

        return [
            'period' => $period,
            'period_label' => $periodLabel,
            'year' => $year,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'start_datetime' => $startDate ? $startDate . ' 00:00:00' : null,
            'end_datetime' => $endDate ? $endDate . ' 23:59:59' : null,
            'customer' => $customer,
            'status' => $status,
            'sort' => $sort,
            'search' => $search,
            'granularity' => $granularity,
            'page' => $page,
            'per_page' => $perPage,
            'no_tx_page' => $noTxPage,
            'no_tx_per_page' => $noTxPerPage,
            'no_tx_search' => $noTxSearch,
        ];
    }

    /**
     * Query dasar untuk invoice penjualan valid sesuai aturan:
     * - deleted_at IS NULL
     * - status NOT IN ('batal', 'dibatalkan', 'draft')
     * - customer tidak kosong
     * - kategori invoice bukan 'tanpa_harga' (PO tetap disertakan)
     */
    private function baseValidInvoicesQuery(array $filters, bool $applyDateAndStatus = true): Builder
    {
        $query = DB::table('penjualan as p')
            ->leftJoin('invoice as i', 'p.invoice', '=', 'i.id')
            ->whereNull('p.deleted_at')
            ->whereRaw("TRIM(COALESCE(p.customer, '')) <> ''")
            ->whereRaw("LOWER(TRIM(COALESCE(p.status, ''))) NOT IN ('batal', 'dibatalkan', 'draft')")
            ->whereRaw("LOWER(TRIM(COALESCE(i.tipe_harga, 'dengan_harga'))) <> 'tanpa_harga'");

        if ($filters['customer'] !== '') {
            $query->whereRaw('LOWER(TRIM(p.customer)) = ?', [$filters['customer']]);
        }

        if ($applyDateAndStatus) {
            if ($filters['start_datetime'] !== null && $filters['end_datetime'] !== null) {
                $query->whereBetween('p.tgl_penjualan', [$filters['start_datetime'], $filters['end_datetime']]);
            }

            if ($filters['status'] === 'lunas') {
                $query->whereRaw("LOWER(TRIM(COALESCE(p.status, ''))) = 'lunas'");
            } elseif ($filters['status'] === 'belum_lunas') {
                $query->whereRaw("LOWER(TRIM(COALESCE(p.status, ''))) = 'belum lunas'");
            }
        }

        return $query;
    }

    /**
     * Ekspresi SQL konsisten untuk nominal Terbayar (Lunas + DP pada Belum Lunas).
     */
    private function paidSqlExpr(string $alias = 'p'): string
    {
        return "CASE
            WHEN LOWER(TRIM(COALESCE({$alias}.status, ''))) = 'lunas'
                THEN COALESCE({$alias}.total_pembayaran, 0)
            WHEN LOWER(TRIM(COALESCE({$alias}.status, ''))) = 'belum lunas'
                THEN LEAST(COALESCE({$alias}.dp, 0), COALESCE({$alias}.total_pembayaran, 0))
            ELSE 0
        END";
    }

    /**
     * Ekspresi SQL konsisten untuk nominal Belum Lunas (Piutang).
     */
    private function unpaidSqlExpr(string $alias = 'p'): string
    {
        return "CASE
            WHEN LOWER(TRIM(COALESCE({$alias}.status, ''))) = 'belum lunas'
                THEN GREATEST(COALESCE({$alias}.total_pembayaran, 0) - COALESCE({$alias}.dp, 0), 0)
            ELSE 0
        END";
    }

    /**
     * Query agregasi per customer untuk invoice valid pada filter aktif.
     */
    private function customerAggQuery(array $filters): Builder
    {
        $paidExpr = $this->paidSqlExpr('p');
        $unpaidExpr = $this->unpaidSqlExpr('p');

        return $this->baseValidInvoicesQuery($filters, true)
            ->selectRaw("
                LOWER(TRIM(p.customer)) as cust_key,
                MAX(TRIM(p.customer)) as nama,
                MAX(NULLIF(NULLIF(NULLIF(TRIM(COALESCE(p.perusahaan, '')), ''), '-'), '--')) as perusahaan,
                MAX(NULLIF(NULLIF(NULLIF(TRIM(COALESCE(p.no_telepon, '')), ''), '-'), '--')) as no_telepon,
                COALESCE(SUM(COALESCE(p.total_pembayaran, 0)), 0) as total_pembelian,
                COALESCE(SUM({$paidExpr}), 0) as total_terbayar,
                COALESCE(SUM({$unpaidExpr}), 0) as total_belum_lunas,
                COUNT(*) as jumlah_invoice,
                MAX(p.tgl_penjualan) as last_transaction_at
            ")
            ->groupByRaw('LOWER(TRIM(p.customer))');
    }

    /**
     * Daftar tahun unik dari tabel penjualan (deleted_at IS NULL).
     *
     * @return array<int, int>
     */
    private function getAvailableYears(): array
    {
        return DB::table('penjualan')
            ->whereNull('deleted_at')
            ->whereNotNull('tgl_penjualan')
            ->selectRaw('DISTINCT YEAR(tgl_penjualan) as yr')
            ->orderByDesc('yr')
            ->pluck('yr')
            ->filter(fn ($y) => $y !== null && (int) $y > 0)
            ->map(fn ($y) => (int) $y)
            ->values()
            ->all();
    }

    /**
     * Daftar customer unik historis untuk dropdown filter.
     *
     * @return array<int, array<string, string|null>>
     */
    private function getCustomerOptions(): array
    {
        return DB::table('penjualan')
            ->whereNull('deleted_at')
            ->whereRaw("TRIM(COALESCE(customer, '')) <> ''")
            ->selectRaw("
                LOWER(TRIM(customer)) as cust_key,
                MAX(TRIM(customer)) as nama,
                MAX(NULLIF(NULLIF(NULLIF(TRIM(COALESCE(perusahaan, '')), ''), '-'), '--')) as perusahaan
            ")
            ->groupByRaw('LOWER(TRIM(customer))')
            ->orderBy('nama')
            ->get()
            ->map(fn ($r) => [
                'key' => (string) $r->cust_key,
                'nama' => (string) $r->nama,
                'perusahaan' => $this->cleanPlaceholder($r->perusahaan),
            ])
            ->all();
    }

    /**
     * Hitung 4 Summary Card dari query SQL langsung.
     *
     * @return array<string, mixed>
     */
    private function getSummary(array $filters): array
    {
        $registeredQuery = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->whereRaw("TRIM(COALESCE(customer, '')) <> ''");

        if ($filters['customer'] !== '') {
            $registeredQuery->whereRaw('LOWER(TRIM(customer)) = ?', [$filters['customer']]);
        }

        $totalRegistered = (int) ($registeredQuery
            ->selectRaw('COUNT(DISTINCT LOWER(TRIM(customer))) as cnt')
            ->value('cnt') ?? 0);

        $paidExpr = $this->paidSqlExpr('p');
        $unpaidExpr = $this->unpaidSqlExpr('p');

        $agg = $this->baseValidInvoicesQuery($filters, true)
            ->selectRaw("
                COALESCE(SUM(COALESCE(p.total_pembayaran, 0)), 0) as total_pembelian,
                COALESCE(SUM({$paidExpr}), 0) as total_terbayar,
                COALESCE(SUM({$unpaidExpr}), 0) as total_belum_lunas,
                COUNT(*) as total_transaksi,
                COUNT(DISTINCT LOWER(TRIM(p.customer))) as transacting_customers
            ")
            ->first();

        $totalPembelian = (float) ($agg->total_pembelian ?? 0);
        $totalTerbayar = (float) ($agg->total_terbayar ?? 0);
        $totalBelumLunas = (float) ($agg->total_belum_lunas ?? 0);
        $totalTransaksi = (int) ($agg->total_transaksi ?? 0);
        $transacting = (int) ($agg->transacting_customers ?? 0);
        $avgPembelian = $transacting > 0 ? round($totalPembelian / $transacting) : 0;

        return [
            'total_pembelian' => round($totalPembelian),
            'total_terbayar' => round($totalTerbayar),
            'total_belum_lunas' => round($totalBelumLunas),
            'total_registered_customers' => $totalRegistered,
            'transacting_customers' => $transacting,
            'non_transacting_customers' => max(0, $totalRegistered - $transacting),
            'total_transaksi' => $totalTransaksi,
            'avg_pembelian' => $avgPembelian,
        ];
    }

    /**
     * Ambil Top N customer tertinggi atau terendah dari customer yang bertransaksi.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getTopCustomers(array $filters, string $direction, int $limit): array
    {
        $dir = $direction === 'asc' ? 'asc' : 'desc';

        $rows = $this->customerAggQuery($filters)
            ->orderBy('total_pembelian', $dir)
            ->orderBy('jumlah_invoice', $dir)
            ->orderBy('nama', 'asc')
            ->limit($limit)
            ->get();

        return $rows->values()->map(function ($row, $idx) {
            return $this->formatCustomerRow($row, $idx + 1);
        })->all();
    }

    /**
     * Ambil data Bar Chart 10 Customer (teratas / sesuai urutan filter).
     *
     * @return array<string, mixed>
     */
    private function getBarChartData(array $filters, int $limit = 10): array
    {
        $sortMode = $filters['sort'];
        $query = $this->customerAggQuery($filters);

        if ($sortMode === 'sisa_desc') {
            $query->orderBy('total_belum_lunas', 'desc')
                ->orderBy('total_pembelian', 'desc')
                ->orderBy('nama', 'asc');
        } elseif ($sortMode === 'sisa_asc') {
            $query->orderBy('total_belum_lunas', 'asc')
                ->orderBy('total_pembelian', 'asc')
                ->orderBy('nama', 'asc');
        } else {
            $dir = $sortMode === 'asc' ? 'asc' : 'desc';
            $query->orderBy('total_pembelian', $dir)
                ->orderBy('jumlah_invoice', $dir)
                ->orderBy('nama', 'asc');
        }

        $rows = $query->limit($limit)->get();

        $labels = [];
        $totals = [];
        $paid = [];
        $unpaid = [];
        $invoices = [];
        $meta = [];

        foreach ($rows as $row) {
            $labels[] = (string) $row->nama;
            $totals[] = round((float) $row->total_pembelian);
            $paid[] = round((float) $row->total_terbayar);
            $unpaid[] = round((float) $row->total_belum_lunas);
            $invoices[] = (int) $row->jumlah_invoice;
            $meta[] = [
                'nama' => (string) $row->nama,
                'perusahaan' => $this->cleanPlaceholder($row->perusahaan),
                'jumlah_invoice' => (int) $row->jumlah_invoice,
                'last_transaction_label' => $this->formatDateLabel($row->last_transaction_at),
            ];
        }

        return [
            'direction' => $sortMode,
            'labels' => $labels,
            'total_pembelian' => $totals,
            'total_terbayar' => $paid,
            'total_belum_lunas' => $unpaid,
            'jumlah_invoice' => $invoices,
            'meta' => $meta,
        ];
    }

    /**
     * Tabel peringkat seluruh customer dengan pencarian dan pagination server-side.
     *
     * @return array<string, mixed>
     */
    private function getRankedCustomers(array $filters): array
    {
        $sortMode = $filters['sort'];
        $aggSub = $this->customerAggQuery($filters);

        $outer = DB::query()->fromSub($aggSub, 'ranked');

        if ($filters['search'] !== '') {
            $like = '%' . $filters['search'] . '%';
            $outer->where(function ($q) use ($like) {
                $q->where('ranked.nama', 'like', $like)
                    ->orWhere('ranked.perusahaan', 'like', $like)
                    ->orWhere('ranked.no_telepon', 'like', $like);
            });
        }

        $total = (int) (clone $outer)->count();
        $perPage = $filters['per_page'];
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($filters['page'], $lastPage);
        $offset = ($page - 1) * $perPage;

        $ordered = clone $outer;
        if ($sortMode === 'sisa_desc') {
            $ordered->orderBy('ranked.total_belum_lunas', 'desc')
                ->orderBy('ranked.total_pembelian', 'desc')
                ->orderBy('ranked.nama', 'asc');
        } elseif ($sortMode === 'sisa_asc') {
            $ordered->orderBy('ranked.total_belum_lunas', 'asc')
                ->orderBy('ranked.total_pembelian', 'asc')
                ->orderBy('ranked.nama', 'asc');
        } else {
            $dir = $sortMode === 'asc' ? 'asc' : 'desc';
            $ordered->orderBy('ranked.total_pembelian', $dir)
                ->orderBy('ranked.jumlah_invoice', $dir)
                ->orderBy('ranked.nama', 'asc');
        }

        $rows = $ordered
            ->offset($offset)
            ->limit($perPage)
            ->get();

        $items = $rows->values()->map(function ($row, $idx) use ($offset) {
            return $this->formatCustomerRow($row, $offset + $idx + 1);
        })->all();

        return [
            'data' => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
                'from' => $total > 0 ? $offset + 1 : 0,
                'to' => $total > 0 ? min($offset + count($items), $total) : 0,
            ],
        ];
    }

    /**
     * Daftar terpisah customer yang tidak memiliki transaksi valid pada periode/filter aktif,
     * disertai info perusahaan/kontak & tanggal transaksi valid terakhir di luar periode jika ada.
     *
     * @return array<string, mixed>
     */
    private function getCustomersWithoutTransactions(array $filters): array
    {
        // Semua customer unik historis di tabel penjualan (deleted_at IS NULL)
        $allCustSub = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->whereRaw("TRIM(COALESCE(customer, '')) <> ''")
            ->selectRaw("
                LOWER(TRIM(customer)) as cust_key,
                MAX(TRIM(customer)) as nama,
                MAX(NULLIF(NULLIF(NULLIF(TRIM(COALESCE(perusahaan, '')), ''), '-'), '--')) as perusahaan,
                MAX(NULLIF(NULLIF(NULLIF(TRIM(COALESCE(no_telepon, '')), ''), '-'), '--')) as no_telepon
            ")
            ->groupByRaw('LOWER(TRIM(customer))');

        if ($filters['customer'] !== '') {
            $allCustSub->whereRaw('LOWER(TRIM(customer)) = ?', [$filters['customer']]);
        }

        // Customer yang bertransaksi pada periode & filter aktif
        $activeSub = $this->baseValidInvoicesQuery($filters, true)
            ->selectRaw('DISTINCT LOWER(TRIM(p.customer)) as cust_key');

        // Tanggal transaksi valid terakhir lintas semua periode (untuk konteks di luar periode)
        $lastValidSub = $this->baseValidInvoicesQuery($filters, false)
            ->selectRaw('LOWER(TRIM(p.customer)) as cust_key, MAX(p.tgl_penjualan) as last_valid_at, COUNT(*) as lifetime_invoices')
            ->groupByRaw('LOWER(TRIM(p.customer))');

        $query = DB::query()
            ->fromSub($allCustSub, 'all_c')
            ->leftJoinSub($activeSub, 'act_c', 'all_c.cust_key', '=', 'act_c.cust_key')
            ->leftJoinSub($lastValidSub, 'last_v', 'all_c.cust_key', '=', 'last_v.cust_key')
            ->whereNull('act_c.cust_key')
            ->select([
                'all_c.cust_key',
                'all_c.nama',
                'all_c.perusahaan',
                'all_c.no_telepon',
                'last_v.last_valid_at',
                'last_v.lifetime_invoices',
            ]);

        $totalUnfiltered = (int) (clone $query)->count();

        if ($filters['no_tx_search'] !== '') {
            $like = '%' . $filters['no_tx_search'] . '%';
            $query->where(function ($q) use ($like) {
                $q->where('all_c.nama', 'like', $like)
                    ->orWhere('all_c.perusahaan', 'like', $like)
                    ->orWhere('all_c.no_telepon', 'like', $like);
            });
        }

        $total = $filters['no_tx_search'] !== '' ? (int) (clone $query)->count() : $totalUnfiltered;
        $perPage = $filters['no_tx_per_page'];
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($filters['no_tx_page'], $lastPage);
        $offset = ($page - 1) * $perPage;

        $rows = (clone $query)
            ->orderByRaw('CASE WHEN last_v.last_valid_at IS NULL THEN 1 ELSE 0 END ASC')
            ->orderByDesc('last_v.last_valid_at')
            ->orderBy('all_c.nama')
            ->offset($offset)
            ->limit($perPage)
            ->get();

        $items = $rows->values()->map(function ($row, $idx) use ($offset) {
            return [
                'rank' => $offset + $idx + 1,
                'cust_key' => (string) $row->cust_key,
                'nama' => (string) $row->nama,
                'perusahaan' => $this->cleanPlaceholder($row->perusahaan),
                'no_telepon' => $this->cleanPlaceholder($row->no_telepon),
                'lifetime_invoices' => (int) ($row->lifetime_invoices ?? 0),
                'last_transaction_at' => $row->last_valid_at ? (string) $row->last_valid_at : null,
                'last_transaction_label' => $row->last_valid_at
                    ? $this->formatDateLabel($row->last_valid_at)
                    : 'Belum ada invoice valid',
            ];
        })->all();

        return [
            'total_unfiltered' => $totalUnfiltered,
            'data' => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
                'from' => $total > 0 ? $offset + 1 : 0,
                'to' => $total > 0 ? min($offset + count($items), $total) : 0,
            ],
        ];
    }

    /**
     * Data Line Chart Tren Pembelian (Harian / Bulanan / Tahunan).
     *
     * @return array<string, mixed>
     */
    private function getTrendChartData(array $filters): array
    {
        $granularity = $filters['granularity'];
        $paidExpr = $this->paidSqlExpr('p');
        $unpaidExpr = $this->unpaidSqlExpr('p');

        $bucketExpr = match ($granularity) {
            'daily' => "DATE_FORMAT(p.tgl_penjualan, '%Y-%m-%d')",
            'yearly' => "DATE_FORMAT(p.tgl_penjualan, '%Y')",
            default => "DATE_FORMAT(p.tgl_penjualan, '%Y-%m')",
        };

        $rows = $this->baseValidInvoicesQuery($filters, true)
            ->whereNotNull('p.tgl_penjualan')
            ->selectRaw("
                {$bucketExpr} as bucket_key,
                COALESCE(SUM(COALESCE(p.total_pembayaran, 0)), 0) as total_pembelian,
                COALESCE(SUM({$paidExpr}), 0) as total_terbayar,
                COALESCE(SUM({$unpaidExpr}), 0) as total_belum_lunas,
                COUNT(*) as jumlah_invoice,
                COUNT(DISTINCT LOWER(TRIM(p.customer))) as jumlah_customer
            ")
            ->groupByRaw($bucketExpr)
            ->orderBy('bucket_key', 'asc')
            ->get();

        $labels = [];
        $totals = [];
        $paid = [];
        $unpaid = [];
        $invoices = [];
        $customers = [];

        foreach ($rows as $row) {
            $bKey = (string) $row->bucket_key;
            $labels[] = $this->formatBucketLabel($bKey, $granularity);
            $totals[] = round((float) $row->total_pembelian);
            $paid[] = round((float) $row->total_terbayar);
            $unpaid[] = round((float) $row->total_belum_lunas);
            $invoices[] = (int) $row->jumlah_invoice;
            $customers[] = (int) $row->jumlah_customer;
        }

        return [
            'granularity' => $granularity,
            'labels' => $labels,
            'total_pembelian' => $totals,
            'total_terbayar' => $paid,
            'total_belum_lunas' => $unpaid,
            'jumlah_invoice' => $invoices,
            'jumlah_customer' => $customers,
        ];
    }

    /**
     * Ambil daftar invoice penjualan milik 1 customer tertentu untuk drill-down modal.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function getCustomerInvoices(array $params = []): array
    {
        Carbon::setLocale('id');

        $normalized = $this->normalizeParams($params);
        $scope = strtolower(trim((string) ($params['scope'] ?? 'filtered')));
        $applyDateAndStatus = ($scope !== 'historical');

        if ($normalized['customer'] === '') {
            return [
                'status' => 'success',
                'customer' => null,
                'period_label' => $applyDateAndStatus ? $normalized['period_label'] : 'Semua Periode (Historis)',
                'summary' => [
                    'jumlah_invoice' => 0,
                    'total_pembelian' => 0,
                    'total_terbayar' => 0,
                    'total_belum_lunas' => 0,
                ],
                'invoices' => [],
            ];
        }

        $paidExpr = $this->paidSqlExpr('p');
        $unpaidExpr = $this->unpaidSqlExpr('p');

        $rows = $this->baseValidInvoicesQuery($normalized, $applyDateAndStatus)
            ->selectRaw("
                p.id,
                p.nomor_invoice,
                p.tgl_penjualan,
                p.customer,
                p.perusahaan,
                p.no_telepon,
                p.status,
                p.jenis_pembayaran,
                COALESCE(p.total_pembayaran, 0) as total_pembayaran,
                COALESCE(p.dp, 0) as dp,
                ({$paidExpr}) as terbayar,
                ({$unpaidExpr}) as belum_lunas,
                i.nama_invoice as jenis_invoice
            ")
            ->orderByDesc('p.tgl_penjualan')
            ->orderByDesc('p.id')
            ->limit(250)
            ->get();

        $custMeta = [
            'cust_key' => $normalized['customer'],
            'nama' => $normalized['customer'],
            'perusahaan' => null,
            'no_telepon' => null,
        ];

        $totalPembelian = 0;
        $totalTerbayar = 0;
        $totalBelumLunas = 0;
        $invoices = [];

        foreach ($rows as $row) {
            if ($custMeta['nama'] === $normalized['customer'] && trim((string) $row->customer) !== '') {
                $custMeta['nama'] = trim((string) $row->customer);
            }
            if ($custMeta['perusahaan'] === null) {
                $custMeta['perusahaan'] = $this->cleanPlaceholder($row->perusahaan);
            }
            if ($custMeta['no_telepon'] === null) {
                $custMeta['no_telepon'] = $this->cleanPlaceholder($row->no_telepon);
            }

            $tp = round((float) $row->total_pembayaran);
            $tb = round((float) $row->terbayar);
            $bl = round((float) $row->belum_lunas);

            $totalPembelian += $tp;
            $totalTerbayar += $tb;
            $totalBelumLunas += $bl;

            $invoices[] = [
                'id' => (int) $row->id,
                'nomor_invoice' => trim((string) ($row->nomor_invoice ?? '')) ?: ('#' . $row->id),
                'jenis_invoice' => $row->jenis_invoice ? (string) $row->jenis_invoice : '-',
                'tgl_penjualan' => $row->tgl_penjualan ? (string) $row->tgl_penjualan : null,
                'tgl_penjualan_label' => $this->formatDateLabel($row->tgl_penjualan),
                'status' => trim((string) ($row->status ?? '-')),
                'jenis_pembayaran' => trim((string) ($row->jenis_pembayaran ?? '-')),
                'total_pembayaran' => $tp,
                'terbayar' => $tb,
                'belum_lunas' => $bl,
                'cetak_url' => url('/cetak/' . $row->id),
                'edit_url' => url('/editInvoice/' . $row->id . '/edit'),
            ];
        }

        return [
            'status' => 'success',
            'scope' => $applyDateAndStatus ? 'filtered' : 'historical',
            'period_label' => $applyDateAndStatus ? $normalized['period_label'] : 'Semua Periode (Historis)',
            'customer' => $custMeta,
            'list_invoice_url' => route('daftar_invoice', ['search' => $custMeta['nama']], false),
            'summary' => [
                'jumlah_invoice' => count($invoices),
                'total_pembelian' => $totalPembelian,
                'total_terbayar' => $totalTerbayar,
                'total_belum_lunas' => $totalBelumLunas,
            ],
            'invoices' => $invoices,
        ];
    }

    /**
     * Format satu baris agregasi customer.
     *
     * @param  object  $row
     * @return array<string, mixed>
     */
    private function formatCustomerRow(object $row, int $rank): array
    {
        return [
            'rank' => $rank,
            'cust_key' => (string) $row->cust_key,
            'nama' => (string) $row->nama,
            'perusahaan' => $this->cleanPlaceholder($row->perusahaan),
            'no_telepon' => $this->cleanPlaceholder($row->no_telepon),
            'total_pembelian' => round((float) $row->total_pembelian),
            'total_terbayar' => round((float) $row->total_terbayar),
            'total_belum_lunas' => round((float) $row->total_belum_lunas),
            'jumlah_invoice' => (int) $row->jumlah_invoice,
            'last_transaction_at' => $row->last_transaction_at ? (string) $row->last_transaction_at : null,
            'last_transaction_label' => $this->formatDateLabel($row->last_transaction_at),
        ];
    }

    private function cleanPlaceholder($val): ?string
    {
        if ($val === null) {
            return null;
        }
        $trimmed = trim((string) $val);
        if ($trimmed === '' || preg_match('/^[\s\-_.]+$/', $trimmed)) {
            return null;
        }
        return $trimmed;
    }

    private function formatDateLabel($dateVal): string
    {
        if (empty($dateVal)) {
            return '-';
        }
        try {
            return Carbon::parse($dateVal)->locale('id')->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return (string) $dateVal;
        }
    }

    private function formatBucketLabel(string $bucketKey, string $granularity): string
    {
        try {
            if ($granularity === 'daily') {
                return Carbon::createFromFormat('Y-m-d', $bucketKey)->locale('id')->translatedFormat('d M Y');
            }
            if ($granularity === 'monthly') {
                return Carbon::createFromFormat('Y-m', $bucketKey)->locale('id')->translatedFormat('M Y');
            }
            return $bucketKey;
        } catch (\Throwable $e) {
            return $bucketKey;
        }
    }
}
