<?php

namespace App\Http\Controllers;

use App\Http\Controllers\POController;
use App\Services\CustomerPurchaseAnalyticsService;
use App\Models\Penjualan;
use App\Models\Vendor;
use App\Models\Pembelian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    private $POController;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->POController = new POController();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $viewData = Cache::remember('dashboard_page_data_cache_v2', 60, function () {
            Carbon::setLocale('id');

            $yearNow = Carbon::now()->year;
            $monthNow = Carbon::now()->month;

            $dataPerjam = $this->getPenjualan();
            $dataPenjualan = $this->getDataPenjualan();
            $dataPenjualanLastYear = $this->getDataPenjualanLastYear();
            $dataPerminggu = $this->getPerminggu();
            $dataPerbulan = $this->getPerbulan();
            $dataPerbulanLastYear = $this->getPerbulanLastYear();
            $totalPerminggu = $this->getTotalPerMinggu();
            $totalPerbulan = $this->getTotalPerBulan();
            $totalPertahun = $this->getTotalPerTahun();
            
            // 1. PANGGIL FUNGSI TOTAL PER TAHUN LALU
            $totalPertahunLalu = $this->getTotalPerTahunLalu();
            
            $vendor = $this->vendor();
            
            $hourArray = $dataPerjam['jamPenjualan'];
            $dateArray = $dataPenjualan['tanggalPenjualan'];
            $dateArrayLastYear = $dataPenjualanLastYear['tanggalPenjualanLastYear'];
            $weekArray = $dataPerminggu['tanggalPenjualan'];
            $monthArray = $dataPerbulan['bulanPenjualan'];
            $monthArrayLastYear = $dataPerbulanLastYear['bulanPenjualanLastYear'];
            $totalJamArray = $dataPerjam['totalPerjam'];
            $totalHarianArray = $dataPenjualan['totalHarian'];
            $totalHarianArrayLastYear = $dataPenjualanLastYear['totalHarianLastYear'];
            $totalMingguanArray = $dataPerminggu['totalHarian'];
            $totalBulananArray = $dataPerbulan['totalBulanan'];
            $totalBulananArrayLastYear = $dataPerbulanLastYear['totalBulananLastYear'];
            $jumlahPerHari = number_format(array_sum($dataPerjam['totalPerjam']), 0, ',', ',');
            $jumlahPerMinggu = number_format(array_sum($dataPerminggu['totalHarian']), 0, ',', ',');

            // Week For Donut Chart
            $datasInWeek = $totalPerminggu['weekDatas'];
            $percentageInWeek = $totalPerminggu['weekIn'];
            $percentageNotPaidWeek = $totalPerminggu['weekNotPaid'];
            $percentageCanceledWeek = $totalPerminggu['weekCanceled'];
            // Month For Donut Chart
            $datasInMonth = $totalPerbulan['monthDatas'];
            $percentageInMonth = $totalPerbulan['monthIn'];
            $percentageNotPaidMonth = $totalPerbulan['monthNotPaid'];
            $percentageCanceledMonth = $totalPerbulan['monthCanceled'];
            // Year For Donut Chart
            $datasInYear = $totalPertahun['yearDatas'];
            $percentageInYear = $totalPertahun['yearIn'];
            $percentageNotPaidYear = $totalPertahun['yearNotPaid'];
            $percentageCanceledYear = $totalPertahun['yearCanceled'];

            // 2. AMBIL VARIABEL UNTUK DONUT CHART (LAST YEAR)
            $datasInLastYear = $totalPertahunLalu['lastYearDatas'];
            $percentageInLastYear = $totalPertahunLalu['lastYearIn'];
            $percentageNotPaidLastYear = $totalPertahunLalu['lastYearNotPaid'];
            $percentageCanceledLastYear = $totalPertahunLalu['lastYearCanceled'];

            //data for vendorchart
            $datavendor = $vendor['vendor'];
            $datasisa = $vendor['sisa'];
            
            // Optimized consolidated scalar query (replaces 19 separate table scans with 1 single query)
            $today = Carbon::now()->format('Y-m-d');
            $startOfWeek = Carbon::now()->startOfWeek()->format('Y-m-d 00:00:00');
            $endOfWeek = Carbon::now()->endOfWeek()->format('Y-m-d 23:59:59');
            $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d 00:00:00');
            $endOfMonth = Carbon::now()->endOfMonth()->format('Y-m-d 23:59:59');
            $startOfYear = Carbon::now()->startOfYear()->format('Y-m-d 00:00:00');
            $endOfYear = Carbon::now()->endOfYear()->format('Y-m-d 23:59:59');

            $startOfLastYear = Carbon::now()->subYear()->startOfYear()->format('Y-m-d 00:00:00');
            $endOfLastYear = Carbon::now()->subYear()->endOfYear()->format('Y-m-d 23:59:59');

            $scalars = DB::table('penjualan')
                ->whereNull('deleted_at')
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPerBulan,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPerTahun,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as s_jumlahBBPerTahun,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as s_jumlahBBPerBulan,

                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' AND status = 'Lunas' THEN 1 END) as s_countLunasYear,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' AND status = 'Belum Lunas' THEN 1 END) as s_countBlmLunasYear,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' AND status = 'Lunas' THEN 1 END) as s_countLunasMonth,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' AND status = 'Belum Lunas' THEN 1 END) as s_countBlmLunasMonth,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfWeek}' AND '{$endOfWeek}' AND status = 'Lunas' THEN 1 END) as s_countLunasWeek,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfWeek}' AND '{$endOfWeek}' AND status = 'Belum Lunas' THEN 1 END) as s_countBlmLunasWeek,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfLastYear}' AND '{$endOfLastYear}' AND status = 'Lunas' THEN 1 END) as s_countLunasLastYear,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan BETWEEN '{$startOfLastYear}' AND '{$endOfLastYear}' AND status = 'Belum Lunas' THEN 1 END) as s_countBlmLunasLastYear,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan >= '{$today} 00:00:00' AND tgl_penjualan <= '{$today} 23:59:59' AND status = 'Lunas' THEN 1 END) as s_countLunasToday,
                    COUNT(CASE WHEN jenis_pembayaran <> 'PO' AND tgl_penjualan >= '{$today} 00:00:00' AND tgl_penjualan <= '{$today} 23:59:59' AND status = 'Belum Lunas' THEN 1 END) as s_countBlmLunasToday,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPO,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Lunas' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOLunas,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Belum Lunas' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOBlmLunas,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Lunas' AND tgl_penjualan >= '{$today} 00:00:00' AND tgl_penjualan <= '{$today} 23:59:59' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOLunasToday,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Belum Lunas' AND tgl_penjualan >= '{$today} 00:00:00' AND tgl_penjualan <= '{$today} 23:59:59' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOBlmLunasToday,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Lunas' AND tgl_penjualan BETWEEN '{$startOfWeek}' AND '{$endOfWeek}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOLunasWeek,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Belum Lunas' AND tgl_penjualan BETWEEN '{$startOfWeek}' AND '{$endOfWeek}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOBlmLunasWeek,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Lunas' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOLunasMonth,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Belum Lunas' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOBlmLunasMonth,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Lunas' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOLunasYear,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status = 'Belum Lunas' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPOBlmLunasYear,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPerBulanPO,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' THEN total_pembayaran ELSE 0 END), 0) as s_jumlahPerTahunPO,

                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND tgl_penjualan BETWEEN '{$startOfYear}' AND '{$endOfYear}' AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as s_jumlahBBPerTahunPO,
                    COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND tgl_penjualan BETWEEN '{$startOfMonth}' AND '{$endOfMonth}' AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as s_jumlahBBPerBulanPO
                ")
                ->first();

            $jumlahPerBulan = number_format($scalars->s_jumlahPerBulan ?? 0, 0, ',', '.');
            $jumlahPerTahun = number_format($scalars->s_jumlahPerTahun ?? 0, 0, ',', '.');

            $jumlahBBPerTahun = number_format($scalars->s_jumlahBBPerTahun ?? 0, 0, ',', '.');
            $jumlahBBPerBulan = number_format($scalars->s_jumlahBBPerBulan ?? 0, 0, ',', '.');

            $countLunasYear = (int) ($scalars->s_countLunasYear ?? 0);
            $countBlmLunasYear = (int) ($scalars->s_countBlmLunasYear ?? 0);
            $countLunasMonth = (int) ($scalars->s_countLunasMonth ?? 0);
            $countBlmLunasMonth = (int) ($scalars->s_countBlmLunasMonth ?? 0);
            $countLunasWeek = (int) ($scalars->s_countLunasWeek ?? 0);
            $countBlmLunasWeek = (int) ($scalars->s_countBlmLunasWeek ?? 0);
            $countLunasLastYear = (int) ($scalars->s_countLunasLastYear ?? 0);
            $countBlmLunasLastYear = (int) ($scalars->s_countBlmLunasLastYear ?? 0);
            $countLunasToday = (int) ($scalars->s_countLunasToday ?? 0);
            $countBlmLunasToday = (int) ($scalars->s_countBlmLunasToday ?? 0);

            // Data PO
            $dataPerjamPO = $this->POController->getPenjualanPO();
            $dataPenjualanPO = $this->POController->getDataPenjualanPO();
            $dataPermingguPO = $this->POController->getPermingguPO();
            $dataPerbulanPO = $this->POController->getPerbulanPO();
            $hourArrayPO = $dataPerjamPO['jamPenjualan'];
            $dateArrayPO = $dataPenjualanPO['tanggalPenjualan'];
            $weekArrayPO = $dataPermingguPO['tanggalPenjualan'];
            $monthArrayPO = $dataPerbulanPO['bulanPenjualan'];
            $totalJamArrayPO = $dataPerjamPO['totalPerjam'];
            $totalHarianArrayPO = $dataPenjualanPO['totalHarian'];
            $totalMingguanArrayPO = $dataPermingguPO['totalHarian'];
            $totalBulananArrayPO = $dataPerbulanPO['totalBulanan'];
            $jumlahPerHariPO = number_format(array_sum($dataPerjamPO['totalPerjam']), 0, ',', '.');
            $jumlahPerMingguPO = number_format(array_sum($dataPermingguPO['totalHarian']), 0, ',', '.');

            //Total PO
            $jumlahPO = number_format($scalars->s_jumlahPO ?? 0, 0, ',', '.');
            $jumlahPOLunas = number_format($scalars->s_jumlahPOLunas ?? 0, 0, ',', '.');
            $jumlahPOBlmLunas = number_format($scalars->s_jumlahPOBlmLunas ?? 0, 0, ',', '.');

            // PO Day
            $jumlahPOLunasToday = number_format($scalars->s_jumlahPOLunasToday ?? 0, 0, ',', '.');
            $jumlahPOBlmLunasToday = number_format($scalars->s_jumlahPOBlmLunasToday ?? 0, 0, ',', '.');

            // PO Week
            $jumlahPOLunasWeek = number_format($scalars->s_jumlahPOLunasWeek ?? 0, 0, ',', '.');
            $jumlahPOBlmLunasWeek = number_format($scalars->s_jumlahPOBlmLunasWeek ?? 0, 0, ',', '.');

            // PO Month
            $jumlahPOLunasMonth = number_format($scalars->s_jumlahPOLunasMonth ?? 0, 0, ',', '.');
            $jumlahPOBlmLunasMonth = number_format($scalars->s_jumlahPOBlmLunasMonth ?? 0, 0, ',', '.');

            // PO Year
            $jumlahPOLunasYear = number_format($scalars->s_jumlahPOLunasYear ?? 0, 0, ',', '.');
            $jumlahPOBlmLunasYear = number_format($scalars->s_jumlahPOBlmLunasYear ?? 0, 0, ',', '.');

            $jumlahPerBulanPO = number_format($scalars->s_jumlahPerBulanPO ?? 0, 0, ',', '.');
            $jumlahPerTahunPO = number_format($scalars->s_jumlahPerTahunPO ?? 0, 0, ',', '.');

            $jumlahBBPerTahunPO = number_format($scalars->s_jumlahBBPerTahunPO ?? 0, 0, ',', '.');
            $jumlahBBPerBulanPO = number_format($scalars->s_jumlahBBPerBulanPO ?? 0, 0, ',', '.');

            $invoicePO = DB::select("SELECT customer, tgl_penjualan, status
            FROM penjualan
            WHERE jenis_pembayaran = 'PO'
                AND deleted_at IS NULL
            ORDER BY tgl_penjualan DESC
            LIMIT 7");
            foreach ($invoicePO as $inv) {
                $inv->formatted_tgl = Carbon::parse($inv->tgl_penjualan)->format('d M Y');
            }

            $vendorList = DB::select("SELECT nama_vendor, total_pembelian, pembelian_sisa, pembelian_terbayar
            FROM vendor
            ORDER BY pembelian_sisa DESC
            ");
            foreach ($vendorList as $v) {
                $v->formattedTotal = number_format($v->total_pembelian, 0, ',', '.');
                $v->formattedBayar = number_format($v->pembelian_terbayar, 0, ',', '.');
                $v->formattedSisa = number_format($v->pembelian_sisa, 0, ',', '.');
            }

            $dataPembelianInvoice = collect();
            if (Schema::hasTable('pembelian') && Schema::hasTable('vendor')) {
                $dataPembelianInvoice = Pembelian::query()
                    ->join('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                    ->where('pembelian.sisa', '>', 0)
                    ->where('pembelian.status', '<>', 'Batal')
                    ->selectRaw('COALESCE(jenis_invoice, "Tanpa Pajak") as label, vendor.nama_vendor as vendor, tanggal, COUNT(*) as total_transaksi, SUM(pembelian.sisa) as total_nominal, COALESCE(SUM(pembelian.jumlah_harga), 0) as total_pembelian, COALESCE(SUM(pembelian.terbayar), 0) as terbayar, COALESCE(SUM(ppn_nominal), 0) as total_ppn, COALESCE(SUM(pph_nominal), 0) as total_pph')
                    ->groupBy('jenis_invoice', 'vendor.nama_vendor', 'tanggal')
                    ->orderBy('jenis_invoice')
                    ->get()
                    ->map(fn ($row) => [
                        'label' => $row->label ?: 'Tanpa Pajak',
                        'vendor' => $row->vendor,
                        'tanggal' => \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d'),
                        'total_transaksi' => (int) $row->total_transaksi,
                        'total_nominal' => (float) $row->total_nominal,
                        'total_pembelian' => (float) $row->total_pembelian,
                        'terbayar' => (float) $row->terbayar,
                        'total_ppn' => (float) $row->total_ppn,
                        'total_pph' => (float) $row->total_pph,
                    ])->values();
            }

            $daftarTagihanVendor = collect();
            $daftarTagihanVendorAdmin = collect();
            if (Schema::hasTable('pembelian') && Schema::hasTable('vendor')) {
                $daftarTagihanVendor = Pembelian::query()
                    ->join('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                    ->where('pembelian.status', '<>', 'Batal')
                    ->selectRaw("
                        vendor.nama_vendor,
                        COALESCE(SUM(pembelian.jumlah_harga), 0) as total_pembelian,
                        COALESCE(SUM(pembelian.terbayar), 0) as terbayar,
                        COALESCE(SUM(pembelian.sisa), 0) as sisa_tagihan,
                        COALESCE(SUM(CASE WHEN pembelian.status = 'Pending' THEN pembelian.sisa ELSE 0 END), 0) as pending_tagihan,
                        COUNT(CASE WHEN pembelian.status = 'Pending' THEN 1 END) as pending_count
                    ")
                    ->groupBy('vendor.id', 'vendor.nama_vendor')
                    ->orderByDesc('sisa_tagihan')
                    ->orderByDesc('total_pembelian')
                    ->get()
                    ->map(fn ($item) => [
                        'nama_vendor' => $item->nama_vendor,
                        'total_pembelian' => (float) $item->total_pembelian,
                        'terbayar' => (float) ($item->terbayar ?? ($item->total_pembelian - $item->sisa_tagihan)),
                        'sisa_tagihan' => (float) $item->sisa_tagihan,
                        'pending_tagihan' => (float) ($item->pending_tagihan ?? 0),
                        'pending_count' => (int) ($item->pending_count ?? 0),
                    ])->values();

                $daftarTagihanVendorAdmin = Pembelian::query()
                    ->join('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                    ->whereNotIn('pembelian.status', ['Batal', 'Lunas'])
                    ->selectRaw("
                        vendor.nama_vendor,
                        COALESCE(SUM(pembelian.jumlah_harga), 0) as total_pembelian,
                        COALESCE(SUM(pembelian.terbayar), 0) as terbayar,
                        COALESCE(SUM(pembelian.sisa), 0) as sisa_tagihan,
                        COALESCE(SUM(CASE WHEN pembelian.status = 'Pending' THEN pembelian.sisa ELSE 0 END), 0) as pending_tagihan,
                        COUNT(CASE WHEN pembelian.status = 'Pending' THEN 1 END) as pending_count
                    ")
                    ->groupBy('vendor.id', 'vendor.nama_vendor')
                    ->orderByDesc('sisa_tagihan')
                    ->orderByDesc('total_pembelian')
                    ->get()
                    ->map(fn ($item) => [
                        'nama_vendor' => $item->nama_vendor,
                        'total_pembelian' => (float) $item->total_pembelian,
                        'terbayar' => (float) ($item->terbayar ?? ($item->total_pembelian - $item->sisa_tagihan)),
                        'sisa_tagihan' => (float) $item->sisa_tagihan,
                        'pending_tagihan' => (float) ($item->pending_tagihan ?? 0),
                        'pending_count' => (int) ($item->pending_count ?? 0),
                    ])->values();
            }

            $existingVendorNames = $daftarTagihanVendor->pluck('nama_vendor')->toArray();
            $existingAdminVendorNames = $daftarTagihanVendorAdmin->pluck('nama_vendor')->toArray();
            foreach ($vendorList as $vRow) {
                $sisaVal = (float) $vRow->pembelian_sisa;
                if ($sisaVal > 0 && !in_array($vRow->nama_vendor, $existingVendorNames)) {
                    $totVal = (float) $vRow->total_pembelian;
                    $byrVal = (float) $vRow->pembelian_terbayar;
                    $daftarTagihanVendor->push([
                        'nama_vendor' => $vRow->nama_vendor,
                        'total_pembelian' => $totVal,
                        'terbayar' => $byrVal,
                        'sisa_tagihan' => $sisaVal,
                    ]);
                    $dataPembelianInvoice->push([
                        'label' => 'Tanpa Pajak',
                        'vendor' => $vRow->nama_vendor,
                        'tanggal' => now()->format('Y-m-d'),
                        'total_transaksi' => 1,
                        'total_nominal' => $sisaVal,
                        'total_pembelian' => $totVal,
                        'terbayar' => $byrVal,
                        'total_ppn' => 0.0,
                        'total_pph' => 0.0,
                    ]);
                }
                if ($sisaVal > 0 && !in_array($vRow->nama_vendor, $existingAdminVendorNames)) {
                    $daftarTagihanVendorAdmin->push([
                        'nama_vendor' => $vRow->nama_vendor,
                        'total_pembelian' => $sisaVal,
                        'terbayar' => 0.0,
                        'sisa_tagihan' => $sisaVal,
                        'pending_tagihan' => 0.0,
                        'pending_count' => 0,
                    ]);
                }
            }

            return compact(
                'jumlahPerBulan', 'jumlahPerTahun', 
                'dateArray','dateArrayLastYear', 
                'monthArray','monthArrayLastYear', 
                'totalHarianArray','totalHarianArrayLastYear', 
                'totalBulananArray','totalBulananArrayLastYear', 
                'hourArray', 'totalJamArray', 
                'weekArray', 'totalMingguanArray', 
                'jumlahPerHari', 'jumlahPerMinggu', 
                'datasInWeek', 'percentageInWeek', 'percentageNotPaidWeek', 'percentageCanceledWeek', 
                'datasInMonth', 'percentageInMonth', 'percentageNotPaidMonth', 'percentageCanceledMonth', 
                'datasInYear', 'percentageInYear', 'percentageNotPaidYear', 'percentageCanceledYear', 
                'datasInLastYear', 'percentageInLastYear', 'percentageNotPaidLastYear', 'percentageCanceledLastYear',
                'jumlahBBPerBulan', 'jumlahBBPerTahun', 
                'jumlahPerBulanPO', 'jumlahPerTahunPO', 
                'dateArrayPO', 'monthArrayPO', 'totalHarianArrayPO', 'totalBulananArrayPO', 
                'hourArrayPO', 'totalJamArrayPO', 'weekArrayPO', 'totalMingguanArrayPO', 
                'jumlahPerHariPO', 'jumlahPerMingguPO', 'jumlahBBPerBulanPO', 'jumlahBBPerTahunPO', 
                'invoicePO','jumlahPO', 'jumlahPOLunas', 'jumlahPOBlmLunas', 
                'jumlahPOLunasToday', 'jumlahPOBlmLunasToday', 'jumlahPOLunasWeek', 'jumlahPOBlmLunasWeek', 
                'jumlahPOLunasMonth', 'jumlahPOBlmLunasMonth', 'jumlahPOLunasYear', 'jumlahPOBlmLunasYear',
                'countLunasYear', 'countBlmLunasYear', 'countLunasMonth', 'countBlmLunasMonth',
                'countLunasWeek', 'countBlmLunasWeek', 'countLunasLastYear', 'countBlmLunasLastYear',
                'countLunasToday', 'countBlmLunasToday',
                'datavendor', 'datasisa', 'vendorList', 'dataPembelianInvoice', 'daftarTagihanVendor', 'daftarTagihanVendorAdmin'
            );
        });

        $isRestrictedAdmin = Auth::check() && !Auth::user()->isPemilikOrDev();
        $viewData['isRestrictedAdmin'] = $isRestrictedAdmin;
        if ($isRestrictedAdmin) {
            $viewData['daftarTagihanVendor'] = $viewData['daftarTagihanVendorAdmin'] ?? collect();
        }

        return view('pages.welcome', $viewData);
    }



    public function getPenjualan()
    {
        try {
            $sql = "SELECT
            DATE_FORMAT(tgl_penjualan, '%Y-%m-%d%H:%i') AS jam_penjualan,
            -- DATE_FORMAT(tgl_penjualan, '%Y-%m-%d %H') AS jam_penjualan,
            SUM(total_pembayaran) AS total_perjam

            FROM penjualan
            WHERE jenis_pembayaran <> 'PO'
            AND status NOT IN ('Batal', 'Belum Lunas')
            AND deleted_at IS NULL
            AND DATE(tgl_penjualan) = CURDATE()
            GROUP BY jam_penjualan
            ORDER BY jam_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $jam_penjualan = [];
                $total_perjam = [];
                foreach ($results as $row) {
                    $datetime = date('H:i', strtotime($row->jam_penjualan));
                    $datetime_with_offset = date('Y-m-d H:i', strtotime($datetime . ' +7 hours'));
                    $jam_penjualan[] = $datetime_with_offset;
                    $total_perjam[] = $row->total_perjam;
                }
                return [
                    'jamPenjualan' => $jam_penjualan,
                    'totalPerjam' => $total_perjam,
                ];
            } else {
                return [
                    'jamPenjualan' => [],
                    'totalPerjam' => [],
                ];
            }
        } catch (\PDOException $e) {
            dd($e->getMessage());
            return 'Error';
        }
    }

    public function getDataPenjualan()
    {
        try {
            $sql = "SELECT
            tanggal_penjualan,
            bulan_penjualan,
            SUM(total_harian) AS total_harian,
            SUM(total_bulanan) AS total_bulanan
            FROM (
                SELECT
                    DATE_FORMAT(tgl_penjualan, '%Y-%m-%d') AS tanggal_penjualan,
                    DATE_FORMAT(tgl_penjualan, '%Y-%m-%d') AS bulan_penjualan,
                    total_pembayaran AS total_harian,
                    CASE WHEN MONTH(tgl_penjualan) = MONTH(NOW()) AND YEAR(tgl_penjualan) = YEAR(NOW()) THEN total_pembayaran ELSE 0 END AS total_bulanan
                FROM penjualan
                WHERE jenis_pembayaran <> 'PO'
                AND status NOT IN ('Batal', 'Belum Lunas')
                AND deleted_at IS NULL
                AND MONTH(tgl_penjualan) = MONTH(NOW())
            ) AS subquery
            GROUP BY tanggal_penjualan, bulan_penjualan
            ORDER BY tanggal_penjualan DESC";


            $results = DB::select($sql);

            if (!empty($results)) {
                $bulan_penjualan = [];
                $tanggal_penjualan = [];
                $total_harian = [];
                $total_bulanan = [];

                foreach ($results as $row) {

                    $tanggal_penjualan[] = $row->bulan_penjualan;
                    $total_harian[] = $row->total_harian;
                    $total_bulanan[] = $row->total_bulanan;
                }

                return [
                    'bulanPenjualan' => $bulan_penjualan,
                    'tanggalPenjualan' => $tanggal_penjualan,
                    'totalHarian' => $total_harian,
                    'totalBulanan' => $total_bulanan,
                ];
            } else {
                return [
                    'bulanPenjualan' => [],
                    'tanggalPenjualan' => [],
                    'totalHarian' => [],
                    'totalBulanan' => [],
                ];
            }
            // dd($sql);
        } catch (\PDOException $e) {
            // dd($e->getMessage());
            return 'Error';
        }
    }
        public function getDataPenjualanLastYear()
{
    try {
        $sql = "SELECT
            tanggal_penjualan,
            bulan_penjualan,
            SUM(total_harian) AS total_harian,
            SUM(total_bulanan) AS total_bulanan
        FROM (
            SELECT
                DATE_FORMAT(tgl_penjualan, '%Y-%m-%d') AS tanggal_penjualan,
                DATE_FORMAT(tgl_penjualan, '%Y-%m-%d') AS bulan_penjualan,
                total_pembayaran AS total_harian,
                CASE WHEN MONTH(tgl_penjualan) = MONTH(NOW()) AND YEAR(tgl_penjualan) = YEAR(NOW()) - 1 THEN total_pembayaran ELSE 0 END AS total_bulanan
            FROM penjualan
            WHERE jenis_pembayaran <> 'PO'
            AND status NOT IN ('Batal', 'Belum Lunas')
            AND deleted_at IS NULL
            AND MONTH(tgl_penjualan) <= MONTH(NOW())
            AND YEAR(tgl_penjualan) = YEAR(NOW()) - 1
        ) AS subquery
        GROUP BY tanggal_penjualan, bulan_penjualan
        ORDER BY tanggal_penjualan DESC";

        $results = DB::select($sql);

        if (!empty($results)) {
            $tanggal_penjualan = [];
            $total_harian = [];
            $total_bulanan = [];

            foreach ($results as $row) {
                $tanggal_penjualan[] = $row->bulan_penjualan;
                $total_harian[] = $row->total_harian;
                $total_bulanan[] = $row->total_bulanan;
            }

            return [
                'tanggalPenjualanLastYear' => $tanggal_penjualan,
                'totalHarianLastYear' => $total_harian,
                'totalBulananLastYear' => $total_bulanan,
            ];
        } else {
            return [
                'tanggalPenjualanLastYear' => [],
                'totalHarianLastYear' => [],
                'totalBulananLastYear' => [],
            ];
        }
    } catch (\PDOException $e) {
        return 'Error';
    }
}

    public function getPerminggu()
    {
        try {
            $sql = "SELECT
                tanggal_penjualan,
                SUM(total_harian) AS total_harian
                FROM (
                    SELECT
                        DATE_FORMAT(tgl_penjualan, '%Y-%m-%d') AS tanggal_penjualan,
                        total_pembayaran AS total_harian
                    FROM penjualan
                    WHERE jenis_pembayaran <> 'PO'
                    AND status NOT IN ('Batal', 'Belum Lunas')
                    AND deleted_at IS NULL
                    AND tgl_penjualan >= DATE(NOW() - INTERVAL (DAYOFWEEK(NOW()) - 2) DAY) -- Start of current week (Monday)
                    AND tgl_penjualan <= DATE(NOW() - INTERVAL (DAYOFWEEK(NOW()) - 8) DAY) -- End of current week (Saturday)
                ) AS subquery
                GROUP BY tanggal_penjualan
                ORDER BY tanggal_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $tanggal_penjualan = [];
                $total_harian = [];

                foreach ($results as $row) {
                    $tanggal_penjualan[] = $row->tanggal_penjualan;
                    $total_harian[] = $row->total_harian;
                }

                return [
                    'tanggalPenjualan' => $tanggal_penjualan,
                    'totalHarian' => $total_harian,
                ];
            } else {
                return [
                    'tanggalPenjualan' => [],
                    'totalHarian' => [],

                ];
            }
        } catch (\PDOException $e) {
            // dd($e->getMessage());
            return 'Error';
        }
    }



    function getPerbulan()
    {
        try {
            $sql = "SELECT
            DATE_FORMAT(tgl_penjualan, '%Y-%m') AS bulan_penjualan,
            SUM(total_pembayaran) AS total_bulanan
        FROM (
            SELECT DISTINCT nomor_invoice, tgl_penjualan, total_pembayaran
            FROM penjualan
            WHERE jenis_pembayaran <> 'PO'
            AND status NOT IN ('Batal', 'Belum Lunas')
            AND deleted_at IS NULL
                AND YEAR(tgl_penjualan) = YEAR(NOW())
        ) AS subquery
        GROUP BY DATE_FORMAT(tgl_penjualan, '%Y-%m')
        ORDER BY bulan_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $bulan_penjualan = [];
                $total_bulanan = [];

                foreach ($results as $row) {
                    $bulan_penjualan[] = $row->bulan_penjualan;
                    $total_bulanan[] = $row->total_bulanan;
                }

                return [
                    'bulanPenjualan' => $bulan_penjualan,
                    'totalBulanan' => $total_bulanan,
                ];
            } else {
                return [
                    'bulanPenjualan' => [],
                    'totalBulanan' => [],
                ];
            }
        } catch (\PDOException $e) {
            dd($e->getMessage());
            return 'Error';
        }
    }
     function getPerbulanLastYear()
{
    try {
        $sql = "SELECT
            DATE_FORMAT(tgl_penjualan, '%Y-%m') AS bulan_penjualan,
            SUM(total_pembayaran) AS total_bulanan
        FROM (
            SELECT DISTINCT nomor_invoice, tgl_penjualan, total_pembayaran
            FROM penjualan
            WHERE status NOT IN ('Batal', 'Belum Lunas')
            AND deleted_at IS NULL
                AND YEAR(tgl_penjualan) = YEAR(NOW()) - 1
        ) AS subquery
        GROUP BY DATE_FORMAT(tgl_penjualan, '%Y-%m')
        ORDER BY bulan_penjualan ASC";

        $results = DB::select($sql);

        if (!empty($results)) {
            $bulan_penjualan_last_year = [];
            $total_bulanan_last_year = [];

            foreach ($results as $row) {
                $bulan_penjualan_last_year[] = $row->bulan_penjualan;
                $total_bulanan_last_year[] = $row->total_bulanan;
            }

            return [
                'bulanPenjualanLastYear' => $bulan_penjualan_last_year,
                'totalBulananLastYear' => $total_bulanan_last_year,
            ];
        } else {
            return [
                'bulanPenjualanLastYear' => [],
                'totalBulananLastYear' => [],
            ];
        }
    } catch (\PDOException $e) {
        dd($e->getMessage());
        return 'Error';
    }
}


    private function calculatePeriodFinancials($startDate, $endDate)
    {
        $row = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->whereBetween('tgl_penjualan', [$startDate, $endDate])
            ->selectRaw("
                COALESCE(SUM(CASE 
                    WHEN status = 'Belum Lunas' THEN dp 
                    WHEN status = 'Lunas' THEN total_pembayaran 
                    ELSE 0 
                END), 0) as money_in,
                COALESCE(SUM(CASE 
                    WHEN status = 'Belum Lunas' THEN (total_pembayaran - dp) 
                    ELSE 0 
                END), 0) as remain_not_paid,
                COALESCE(SUM(CASE 
                    WHEN status NOT IN ('Belum Lunas', 'Lunas') THEN total_pembayaran 
                    ELSE 0 
                END), 0) as canceled_paid
            ")->first();

        return [
            (float)($row->money_in ?? 0),
            (float)($row->remain_not_paid ?? 0),
            (float)($row->canceled_paid ?? 0)
        ];
    }

    function getTotalPerMinggu()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();
        $startDate = $today->copy()->startOfWeek()->isoFormat('YYYY-MM-DD');
        $endDate = $today->copy()->endOfWeek()->isoFormat('YYYY-MM-DD');
        $previousWeekStart = $today->copy()->subWeek()->startOfWeek()->isoFormat('YYYY-MM-DD');
        $previousWeekEnd = $today->copy()->subWeek()->endOfWeek()->isoFormat('YYYY-MM-DD');

        list($moneyIn, $remainNotPaid, $canceledPaid) = $this->calculatePeriodFinancials($startDate, $endDate);
        list($preMoneyIn, $preRemainNotPaid, $preCanceledPaid) = $this->calculatePeriodFinancials($previousWeekStart, $previousWeekEnd);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = ($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0;

        return [
            'weekDatas' => $datas,
            'weekIn' => $moneyInIncreasePercentage,
            'weekNotPaid' => $remainNotPaidDecreasePercentage,
            'weekCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    function getTotalPerBulan()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();
        $startDate = $today->copy()->startOfMonth()->isoFormat('YYYY-MM-DD');
        $endDate = $today->copy()->endOfMonth()->isoFormat('YYYY-MM-DD');
        $previousMonthStart = $today->copy()->subMonth()->startOfMonth()->isoFormat('YYYY-MM-DD');
        $previousMonthEnd = $today->copy()->subMonth()->endOfMonth()->isoFormat('YYYY-MM-DD');

        list($moneyIn, $remainNotPaid, $canceledPaid) = $this->calculatePeriodFinancials($startDate, $endDate);
        list($preMoneyIn, $preRemainNotPaid, $preCanceledPaid) = $this->calculatePeriodFinancials($previousMonthStart, $previousMonthEnd);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = number_format((($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0), 2);

        return [
            'monthDatas' => $datas,
            'monthIn' => $moneyInIncreasePercentage,
            'monthNotPaid' => $remainNotPaidDecreasePercentage,
            'monthCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    function getTotalPerTahun()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();
        $startDate = $today->copy()->startOfYear()->isoFormat('YYYY-MM-DD');
        $endDate = $today->copy()->endOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearStart = $today->copy()->subYear()->startOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearEnd = $today->copy()->subYear()->endOfYear()->isoFormat('YYYY-MM-DD');

        list($moneyIn, $remainNotPaid, $canceledPaid) = $this->calculatePeriodFinancials($startDate, $endDate);
        list($preMoneyIn, $preRemainNotPaid, $preCanceledPaid) = $this->calculatePeriodFinancials($previousYearStart, $previousYearEnd);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = number_format((($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0), 2);

        return [
            'yearDatas' => $datas,
            'yearIn' => $moneyInIncreasePercentage,
            'yearNotPaid' => $remainNotPaidDecreasePercentage,
            'yearCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    // Total Per Tahun Lalu (Dengan Persentase vs 2 Tahun Lalu)
    function getTotalPerTahunLalu()
    {
        Carbon::setLocale('id');
        $startDate = Carbon::now()->subYear()->startOfYear()->isoFormat('YYYY-MM-DD');
        $endDate = Carbon::now()->subYear()->endOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearStart = Carbon::now()->subYears(2)->startOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearEnd = Carbon::now()->subYears(2)->endOfYear()->isoFormat('YYYY-MM-DD');

        list($moneyIn, $remainNotPaid, $canceledPaid) = $this->calculatePeriodFinancials($startDate, $endDate);
        list($preMoneyIn, $preRemainNotPaid, $preCanceledPaid) = $this->calculatePeriodFinancials($previousYearStart, $previousYearEnd);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = number_format((($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0), 2);

        return [
            'lastYearDatas' => $datas,
            'lastYearIn' => $moneyInIncreasePercentage,
            'lastYearNotPaid' => $remainNotPaidDecreasePercentage,
            'lastYearCanceled' => $canceledPaidIncreasePercentage,
        ];
    }
    
    public function vendor()
    {
        $vendors = Vendor::orderByDesc('nama_vendor')->get();
        $nama_vendor = [];
        $total_sisa = [];

        foreach ($vendors as $vendor) {
            $vendor->formattedTotal = $vendor->total_pembelian;
            $vendor->formattedTerbayar = $vendor->pembelian_terbayar;
            $vendor->formattedSisa = $vendor->pembelian_sisa;
            $nama_vendor[] = $vendor->nama_vendor;
            $total_sisa[] = $vendor->pembelian_sisa;
        }


        return [
            'vendor' => $nama_vendor,
            'sisa' => $total_sisa,

        ];
    }

    /**
     * Mengambil data agregasi jenis barang dan kategori barang yang dibeli untuk grafik dashboard
     */
    public function getDataBarangDibeli(Request $request)
    {
        Carbon::setLocale('id');
        $filter = $request->input('filter', 'month');
        $now = Carbon::now();
        $periodLabel = '';

        $query = DB::table('penjualan_barang')
            ->join('penjualan', 'penjualan_barang.penjualan_id', '=', 'penjualan.id')
            ->leftJoin('barang', 'penjualan_barang.barang_id', '=', 'barang.id')
            ->leftJoin('kategori_barang', 'barang.kategori_id', '=', 'kategori_barang.id')
            ->whereNull('penjualan_barang.deleted_at')
            ->whereNull('penjualan.deleted_at')
            ->where('penjualan.status', '<>', 'Batal');

        switch ($filter) {
            case 'today':
                $query->whereDate('penjualan.tgl_penjualan', $now->toDateString());
                $periodLabel = 'Hari Ini (' . $now->translatedFormat('d F Y') . ')';
                break;

            case 'week':
                $startOfWeek = $now->copy()->startOfWeek()->toDateString();
                $endOfWeek = $now->copy()->endOfWeek()->toDateString();
                $query->whereBetween(DB::raw('DATE(penjualan.tgl_penjualan)'), [$startOfWeek, $endOfWeek]);
                $periodLabel = 'Minggu Ini (' . Carbon::parse($startOfWeek)->translatedFormat('d M') . ' - ' . Carbon::parse($endOfWeek)->translatedFormat('d M Y') . ')';
                break;

            case 'month':
                $query->whereYear('penjualan.tgl_penjualan', $now->year)
                      ->whereMonth('penjualan.tgl_penjualan', $now->month);
                $periodLabel = 'Bulan Ini (' . $now->translatedFormat('F Y') . ')';
                break;

            case 'year':
                $query->whereYear('penjualan.tgl_penjualan', $now->year);
                $periodLabel = 'Tahun Ini (' . $now->year . ')';
                break;

            case 'last_year':
                $lastYear = $now->copy()->subYear()->year;
                $query->whereYear('penjualan.tgl_penjualan', $lastYear);
                $periodLabel = 'Tahun Lalu (' . $lastYear . ')';
                break;

            case 'custom':
                $customType = $request->input('custom_type', 'date');
                if ($customType === 'date') {
                    $startDate = $request->input('start_date');
                    $endDate = $request->input('end_date');
                    if ($startDate && $endDate) {
                        if ($startDate === $endDate) {
                            $query->whereDate('penjualan.tgl_penjualan', $startDate);
                            $periodLabel = Carbon::parse($startDate)->translatedFormat('d F Y');
                        } else {
                            $query->whereBetween(DB::raw('DATE(penjualan.tgl_penjualan)'), [$startDate, $endDate]);
                            $periodLabel = Carbon::parse($startDate)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($endDate)->translatedFormat('d M Y');
                        }
                    } elseif ($startDate) {
                        $query->whereDate('penjualan.tgl_penjualan', $startDate);
                        $periodLabel = Carbon::parse($startDate)->translatedFormat('d F Y');
                    } elseif ($endDate) {
                        $query->whereDate('penjualan.tgl_penjualan', $endDate);
                        $periodLabel = Carbon::parse($endDate)->translatedFormat('d F Y');
                    } else {
                        $periodLabel = 'Semua Tanggal';
                    }
                } elseif ($customType === 'month_year') {
                    $bulan = (int)$request->input('bulan', $now->month);
                    $tahun = (int)$request->input('tahun', $now->year);
                    $query->whereYear('penjualan.tgl_penjualan', $tahun)
                          ->whereMonth('penjualan.tgl_penjualan', $bulan);
                    $periodLabel = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');
                } elseif ($customType === 'year') {
                    $tahun = (int)$request->input('tahun', $now->year);
                    $query->whereYear('penjualan.tgl_penjualan', $tahun);
                    $periodLabel = 'Tahun ' . $tahun;
                }
                break;

            default:
                $query->whereYear('penjualan.tgl_penjualan', $now->year)
                      ->whereMonth('penjualan.tgl_penjualan', $now->month);
                $periodLabel = 'Bulan Ini (' . $now->translatedFormat('F Y') . ')';
                break;
        }

        // Query jenis barang (Top 10)
        $jenisQuery = (clone $query)
            ->select(
                'barang.jenis_barang',
                DB::raw('SUM(penjualan_barang.qty) as total_qty'),
                DB::raw('SUM(penjualan_barang.jumlah_harga) as total_nominal')
            )
            ->groupBy('barang.jenis_barang')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        // Query kategori barang
        $kategoriQuery = (clone $query)
            ->select(
                DB::raw("COALESCE(NULLIF(kategori_barang.nama_kategori, ''), 'Lainnya') as nama_kategori"),
                DB::raw('SUM(penjualan_barang.qty) as total_qty'),
                DB::raw('SUM(penjualan_barang.jumlah_harga) as total_nominal')
            )
            ->groupBy('kategori_barang.nama_kategori')
            ->orderByDesc('total_qty')
            ->get();

        // Summary calculations
        $totalQtyAll = (clone $query)->sum('penjualan_barang.qty') ?: 0;
        $totalNominalAll = (clone $query)->sum('penjualan_barang.jumlah_harga') ?: 0;
        $totalInvoiceCount = (clone $query)->distinct('penjualan.id')->count('penjualan.id') ?: 0;

        $topJenis = $jenisQuery->first() ? $jenisQuery->first()->jenis_barang . ' (' . number_format($jenisQuery->first()->total_qty, 0, ',', '.') . ' Pcs)' : '-';
        $topKategori = $kategoriQuery->first() ? $kategoriQuery->first()->nama_kategori . ' (' . number_format($kategoriQuery->first()->total_qty, 0, ',', '.') . ' Pcs)' : '-';

        // Prepare data for ApexCharts
        $jenisLabels = [];
        $jenisQty = [];
        $jenisNominal = [];
        foreach ($jenisQuery as $j) {
            $jenisLabels[] = $j->jenis_barang;
            $jenisQty[] = (int)$j->total_qty;
            $jenisNominal[] = (int)$j->total_nominal;
        }

        $kategoriLabels = [];
        $kategoriQty = [];
        $kategoriNominal = [];
        $kategoriList = [];
        foreach ($kategoriQuery as $k) {
            $qty = (int)$k->total_qty;
            $nominal = (int)$k->total_nominal;
            $percentage = $totalQtyAll > 0 ? round(($qty / $totalQtyAll) * 100, 1) : 0;

            $kategoriLabels[] = $k->nama_kategori;
            $kategoriQty[] = $qty;
            $kategoriNominal[] = $nominal;

            $kategoriList[] = [
                'nama' => $k->nama_kategori,
                'qty' => $qty,
                'qty_formatted' => number_format($qty, 0, ',', '.') . ' Pcs',
                'nominal' => $nominal,
                'nominal_formatted' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                'percentage' => $percentage
            ];
        }

        return response()->json([
            'status' => 'success',
            'period_label' => $periodLabel ?: 'Periode Terpilih',
            'summary' => [
                'total_qty' => (int)$totalQtyAll,
                'total_qty_formatted' => number_format($totalQtyAll, 0, ',', '.') . ' Pcs',
                'total_nominal' => (int)$totalNominalAll,
                'total_nominal_formatted' => 'Rp ' . number_format($totalNominalAll, 0, ',', '.'),
                'total_invoices' => $totalInvoiceCount,
                'total_jenis_count' => $jenisQuery->count(),
                'total_kategori_count' => $kategoriQuery->count(),
                'top_jenis' => $topJenis,
                'top_kategori' => $topKategori,
            ],
            'jenis_barang' => [
                'labels' => $jenisLabels,
                'qty' => $jenisQty,
                'nominal' => $jenisNominal,
            ],
            'kategori_barang' => [
                'labels' => $kategoriLabels,
                'qty' => $kategoriQty,
                'nominal' => $kategoriNominal,
                'list' => $kategoriList,
            ]
        ]);
    }

    /**
     * Mengambil data Payment Activity dan Structure untuk grafik dashboard
     */
    public function getDataPaymentActivity(Request $request)
    {
        Carbon::setLocale('id');
        $filter = $request->input('filter', 'month');
        $customType = $request->input('custom_type', 'date');
        $now = Carbon::now();

        $viewType = 'range';
        $periodLabel = '';
        $startDate = null;
        $endDate = null;
        $tahun = $now->year;

        if ($filter === 'today' || $filter === 'day') {
            $viewType = 'day';
            $startDate = $now->toDateString();
            $endDate = $now->toDateString();
            $periodLabel = 'Hari Ini (' . $now->translatedFormat('d F Y') . ')';
        } elseif ($filter === 'week') {
            $viewType = 'range';
            $startDate = $now->copy()->startOfWeek()->toDateString();
            $endDate = $now->copy()->endOfWeek()->toDateString();
            $periodLabel = 'Minggu Ini (' . Carbon::parse($startDate)->translatedFormat('d M') . ' - ' . Carbon::parse($endDate)->translatedFormat('d M Y') . ')';
        } elseif ($filter === 'month') {
            $viewType = 'range';
            $startDate = $now->copy()->startOfMonth()->toDateString();
            $endDate = $now->toDateString();
            $periodLabel = 'Bulan Ini (' . $now->translatedFormat('F Y') . ')';
        } elseif ($filter === 'year') {
            $viewType = 'year';
            $tahun = $now->year;
            $periodLabel = 'Tahun Ini (' . $tahun . ')';
        } elseif ($filter === 'lastYear' || $filter === 'last_year') {
            $viewType = 'year';
            $tahun = $now->copy()->subYear()->year;
            $periodLabel = 'Tahun Lalu (' . $tahun . ')';
        } elseif ($filter === 'custom') {
            if ($customType === 'date' || $customType === 'range') {
                $start = $request->input('start_date');
                $end = $request->input('end_date') ?: $start;
                if ($customType === 'date' && $start === $end) {
                    $viewType = 'day';
                    $startDate = $start;
                    $endDate = $end;
                    $periodLabel = Carbon::parse($start)->translatedFormat('d F Y');
                } else {
                    $viewType = 'range';
                    $startDate = min($start, $end);
                    $endDate = max($start, $end);
                    $periodLabel = Carbon::parse($startDate)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($endDate)->translatedFormat('d M Y');
                }
            } elseif ($customType === 'month_year') {
                $bulan = (int)$request->input('bulan', $now->month);
                $tahun = (int)$request->input('tahun', $now->year);
                $dateObj = Carbon::createFromDate($tahun, $bulan, 1);
                $viewType = 'range';
                $startDate = $dateObj->copy()->startOfMonth()->toDateString();
                if ($tahun === $now->year && $bulan === $now->month) {
                    $endDate = $now->toDateString();
                } else {
                    $endDate = $dateObj->copy()->endOfMonth()->toDateString();
                }
                $periodLabel = $dateObj->translatedFormat('F Y');
            } elseif ($customType === 'year') {
                $viewType = 'year';
                $tahun = (int)$request->input('tahun', $now->year);
                $periodLabel = 'Tahun ' . $tahun;
            }
        }

        $chartData = [];
        $incomeTextHtml = '';

        if ($viewType === 'day') {
            $salesHourly = DB::table('penjualan')
                ->where('jenis_pembayaran', '<>', 'PO')
                ->whereNotIn('status', ['Batal', 'Belum Lunas'])
                ->whereNull('deleted_at')
                ->whereDate('tgl_penjualan', $startDate)
                ->selectRaw("DATE_FORMAT(tgl_penjualan, '%H:00') as jam, SUM(total_pembayaran) as total")
                ->groupBy('jam')
                ->pluck('total', 'jam');

            $categories = [];
            $seriesData = [];
            $totalFaktual = 0;

            for ($h = 8; $h <= 18; $h++) {
                $jamStr = sprintf("%02d:00", $h);
                $categories[] = $jamStr;
                $tot = isset($salesHourly[$jamStr]) ? (int)$salesHourly[$jamStr] : 0;
                $seriesData[] = $tot;
                $totalFaktual += $tot;
            }

            $chartData = [
                'type' => 'day',
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Pendapatan',
                        'data' => $seriesData,
                        'color' => '#34D399'
                    ]
                ]
            ];

            $incomeTextHtml = '
                <div class="ref-summary-grid">
                    <div class="ref-summary-box">
                        <span class="ref-summary-label">Total Transaksi Hari Ini</span>
                        <span class="ref-summary-val">Rp ' . number_format($totalFaktual, 0, ',', '.') . '</span>
                    </div>
                    <div class="ref-summary-box">
                        <span class="ref-summary-label">Estimasi Beban</span>
                        <span class="ref-summary-val text-coral">Rp 0</span>
                    </div>
                    <div class="ref-summary-box ref-summary-box--net">
                        <span class="ref-summary-label">Pendapatan Bersih</span>
                        <span class="ref-summary-val">Rp ' . number_format($totalFaktual, 0, ',', '.') . '</span>
                    </div>
                </div>';

        } elseif ($viewType === 'range') {
            $salesDaily = DB::table('penjualan')
                ->where('jenis_pembayaran', '<>', 'PO')
                ->whereNotIn('status', ['Batal', 'Belum Lunas'])
                ->whereNull('deleted_at')
                ->whereBetween(DB::raw('DATE(tgl_penjualan)'), [$startDate, $endDate])
                ->selectRaw('DATE(tgl_penjualan) as tgl, SUM(total_pembayaran) as total')
                ->groupBy('tgl')
                ->pluck('total', 'tgl');

            $startC = Carbon::parse($startDate);
            $endC = Carbon::parse($endDate);

            $categories = [];
            $filteredData = [];
            $totalTransaksiAsli = 0;
            $totalPositif = 0;
            $totalNegatif = 0;

            $isCustomRange = ($filter === 'custom' && $customType === 'range');
            $isSingleMonth = ($startC->format('Y-m') === $endC->format('Y-m'));

            while ($startC->lte($endC)) {
                $tglStr = $startC->toDateString();
                $categories[] = ($isCustomRange || !$isSingleMonth)
                    ? $startC->translatedFormat('d M')
                    : $startC->format('d');

                $transaksi = isset($salesDaily[$tglStr]) ? (int)$salesDaily[$tglStr] : 0;
                $totalTransaksiAsli += $transaksi;

                $net = $transaksi - 500000;
                $filteredData[] = $net;

                if ($net > 0) {
                    $totalPositif += $net;
                } else {
                    $totalNegatif += $net;
                }

                $startC->addDay();
            }

            $netIncome = $totalPositif + $totalNegatif;

            $chartData = [
                'type' => 'range',
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Pendapatan',
                        'data' => $filteredData
                    ]
                ]
            ];

            $periodName = $periodLabel ?: 'Periode Ini';
            $incomeTextHtml = '
                <div class="ref-summary-grid">
                    <div class="ref-summary-box">
                        <span class="ref-summary-label">Total Pendapatan</span>
                        <span class="ref-summary-val">Rp ' . number_format($totalTransaksiAsli, 0, ',', '.') . '</span>
                    </div>
                    <div class="ref-summary-box">
                        <span class="ref-summary-label">Total Beban</span>
                        <span class="ref-summary-val text-coral">Rp ' . number_format(abs($totalNegatif), 0, ',', '.') . '</span>
                    </div>
                    <div class="ref-summary-box ref-summary-box--net">
                        <span class="ref-summary-label">Pendapatan Bersih</span>
                        <span class="ref-summary-val">Rp ' . number_format($netIncome, 0, ',', '.') . '</span>
                    </div>
                </div>';

        } elseif ($viewType === 'year') {
            $salesMonthly = DB::table('penjualan')
                ->where('jenis_pembayaran', '<>', 'PO')
                ->whereNotIn('status', ['Batal', 'Belum Lunas'])
                ->whereNull('deleted_at')
                ->whereYear('tgl_penjualan', $tahun)
                ->selectRaw('MONTH(tgl_penjualan) as bln, SUM(total_pembayaran) as total')
                ->groupBy('bln')
                ->pluck('total', 'bln');

            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $maxMonth = ($tahun === $now->year) ? $now->month : 12;

            $categories = [];
            $originalArray = [];
            $withFormulaArray = [];
            $totalOriginal = 0;
            $totalBeban = 0;

            for ($m = 1; $m <= $maxMonth; $m++) {
                $categories[] = $monthNames[$m - 1];
                $transaksi = isset($salesMonthly[$m]) ? (int)$salesMonthly[$m] : 0;
                $totalOriginal += $transaksi;
                $originalArray[] = $transaksi;

                if ($tahun === $now->year && $m === $now->month) {
                    $daysInMonth = $now->day;
                } else {
                    $daysInMonth = Carbon::createFromDate($tahun, $m, 1)->daysInMonth;
                }

                $beban = $daysInMonth * -500000;
                $totalBeban += $beban;
                $withFormulaArray[] = $transaksi + $beban;
            }

            $totalWithFormula = $totalOriginal + $totalBeban;

            $chartData = [
                'type' => 'year',
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Pendapatan Bersih',
                        'data' => $withFormulaArray,
                        'color' => '#F59E0B'
                    ],
                    [
                        'name' => 'Pendapatan Asli',
                        'data' => $originalArray,
                        'color' => '#34D399'
                    ]
                ]
            ];

            $incomeTextHtml = '
                <div class="ref-summary-grid">
                    <div class="ref-summary-box">
                        <span class="ref-summary-label">Total Pendapatan</span>
                        <span class="ref-summary-val">Rp ' . number_format($totalOriginal, 0, ',', '.') . '</span>
                    </div>
                    <div class="ref-summary-box">
                        <span class="ref-summary-label">Total Beban</span>
                        <span class="ref-summary-val text-coral">Rp ' . number_format(abs($totalBeban), 0, ',', '.') . '</span>
                    </div>
                    <div class="ref-summary-box ref-summary-box--net">
                        <span class="ref-summary-label">Pendapatan Bersih</span>
                        <span class="ref-summary-val">Rp ' . number_format($totalWithFormula, 0, ',', '.') . '</span>
                    </div>
                </div>';
        }

        // Query data Structure (Donut Chart)
        $structureQuery = DB::table('penjualan')
            ->whereNull('deleted_at');

        if ($viewType === 'year') {
            $structureQuery->whereYear('tgl_penjualan', $tahun);
        } elseif ($viewType === 'day') {
            $structureQuery->whereDate('tgl_penjualan', $startDate);
        } else {
            $structureQuery->whereBetween(DB::raw('DATE(tgl_penjualan)'), [$startDate, $endDate]);
        }

        $invoices = $structureQuery->get(['status', 'dp', 'total_pembayaran']);
        $bayar = 0;
        $belumBayar = 0;
        $batal = 0;

        foreach ($invoices as $inv) {
            if ($inv->status === 'Belum Lunas') {
                $bayar += $inv->dp;
                $belumBayar += ($inv->total_pembayaran - $inv->dp);
            } elseif ($inv->status === 'Lunas') {
                $bayar += $inv->total_pembayaran;
            } else {
                $batal += $inv->total_pembayaran;
            }
        }

        $totalAll = $bayar + $belumBayar + $batal;
        $persenBayar = $totalAll > 0 ? round(($bayar / $totalAll) * 100, 1) : 0;
        $persenBelumBayar = $totalAll > 0 ? round(($belumBayar / $totalAll) * 100, 1) : 0;
        $persenBatal = $totalAll > 0 ? round(($batal / $totalAll) * 100, 1) : 0;

        return response()->json([
            'status' => 'success',
            'period_label' => $periodLabel,
            'view_type' => $viewType,
            'chart_data' => $chartData,
            'income_html' => $incomeTextHtml,
            'structure' => [
                'terbayar' => $bayar,
                'terbayar_formatted' => 'Rp ' . number_format($bayar, 0, ',', '.'),
                'belum_terbayar' => $belumBayar,
                'belum_terbayar_formatted' => 'Rp ' . number_format($belumBayar, 0, ',', '.'),
                'batal' => $batal,
                'batal_formatted' => 'Rp ' . number_format($batal, 0, ',', '.'),
                'persen_terbayar' => $persenBayar,
                'persen_belum_terbayar' => $persenBelumBayar,
                'persen_batal' => $persenBatal,
                'series' => [$bayar, $belumBayar, $batal]
            ]
        ]);
    }

    /**
     * Mengambil data ringkasan & periode Invoice Management (Lunas, Belum Lunas, Batal) untuk grafik Dashboard
     */
    public function getDataInvoiceManagement(Request $request)
    {
        Carbon::setLocale('id');
        $filter = $request->input('filter', 'year');
        $customType = $request->input('custom_type', 'date');
        $now = Carbon::now();

        $viewType = 'year';
        $periodLabel = '';
        $xaxisTitle = '';
        $isSingleMonth = false;
        $startDate = null;
        $endDate = null;
        $tahun = $now->year;

        if ($filter === 'today' || $filter === 'day') {
            $viewType = 'day';
            $startDate = $now->toDateString();
            $endDate = $now->toDateString();
            $periodLabel = 'Hari Ini (' . $now->translatedFormat('d F Y') . ')';
        } elseif ($filter === 'week') {
            $viewType = 'range';
            $startDate = $now->copy()->startOfWeek()->toDateString();
            $endDate = $now->copy()->endOfWeek()->toDateString();
            $periodLabel = 'Minggu Ini (' . Carbon::parse($startDate)->translatedFormat('d M') . ' - ' . Carbon::parse($endDate)->translatedFormat('d M Y') . ')';
        } elseif ($filter === 'month') {
            $viewType = 'range';
            $isSingleMonth = true;
            $startDate = $now->copy()->startOfMonth()->toDateString();
            $endDate = $now->copy()->endOfMonth()->toDateString();
            $periodLabel = 'Bulan Ini (' . $now->translatedFormat('F Y') . ')';
            $xaxisTitle = $now->translatedFormat('F Y');
        } elseif ($filter === 'year') {
            $viewType = 'year';
            $tahun = $now->year;
            $periodLabel = 'Tahun Ini (' . $tahun . ')';
        } elseif ($filter === 'lastYear' || $filter === 'last_year') {
            $viewType = 'year';
            $tahun = $now->copy()->subYear()->year;
            $periodLabel = 'Tahun Lalu (' . $tahun . ')';
        } elseif ($filter === 'custom') {
            if ($customType === 'date' || $customType === 'range') {
                $start = $request->input('start_date') ?: $now->toDateString();
                $end = $request->input('end_date') ?: $start;
                if ($customType === 'date' && $start === $end) {
                    $viewType = 'day';
                    $startDate = $start;
                    $endDate = $end;
                    $periodLabel = Carbon::parse($start)->translatedFormat('d F Y');
                } else {
                    $viewType = 'range';
                    $startDate = min($start, $end);
                    $endDate = max($start, $end);
                    $periodLabel = Carbon::parse($startDate)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($endDate)->translatedFormat('d M Y');
                }
            } elseif ($customType === 'month_year') {
                $bulan = (int) $request->input('bulan', $now->month);
                $tahun = (int) $request->input('tahun', $now->year);
                $dateObj = Carbon::createFromDate($tahun, $bulan, 1);
                $viewType = 'range';
                $isSingleMonth = true;
                $startDate = $dateObj->copy()->startOfMonth()->toDateString();
                $endDate = $dateObj->copy()->endOfMonth()->toDateString();
                $periodLabel = $dateObj->translatedFormat('F Y');
                $xaxisTitle = $dateObj->translatedFormat('F Y');
            } elseif ($customType === 'year_only') {
                $tahun = (int) $request->input('tahun', $now->year);
                $viewType = 'year';
                $periodLabel = 'Tahun ' . $tahun;
            }
        }

        $query = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->select('tgl_penjualan', 'status', 'total_pembayaran', 'total_harga', 'sisa_pembayaran', 'nomor_invoice', 'customer', 'perusahaan');

        if ($viewType === 'year') {
            $query->whereYear('tgl_penjualan', $tahun);
        } else {
            $query->whereDate('tgl_penjualan', '>=', $startDate)
                  ->whereDate('tgl_penjualan', '<=', $endDate);
        }

        $rows = $query->get();

        $summary = [
            'lunas' => ['count' => 0, 'amount' => 0],
            'belum_lunas' => ['count' => 0, 'amount' => 0],
            'batal' => ['count' => 0, 'amount' => 0],
        ];

        $buckets = [];
        if ($viewType === 'year') {
            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            for ($m = 1; $m <= 12; $m++) {
                $key = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
                $buckets[$key] = [
                    'key' => $key,
                    'label' => $monthNames[$m - 1],
                    'lunas_count' => 0, 'belum_count' => 0, 'batal_count' => 0,
                    'lunas_amount' => 0, 'belum_amount' => 0, 'batal_amount' => 0,
                    'belum_details' => [], 'batal_details' => [],
                ];
            }
        } elseif ($viewType === 'day') {
            $hourBlocks = ['00-03', '04-07', '08-11', '12-15', '16-19', '20-23'];
            foreach ($hourBlocks as $idx => $lbl) {
                $buckets[$idx] = [
                    'key' => (string) $idx,
                    'label' => $lbl,
                    'lunas_count' => 0, 'belum_count' => 0, 'batal_count' => 0,
                    'lunas_amount' => 0, 'belum_amount' => 0, 'batal_amount' => 0,
                    'belum_details' => [], 'batal_details' => [],
                ];
            }
        } else {
            $cursor = Carbon::parse($startDate);
            $endObj = Carbon::parse($endDate);
            $dayDiff = $cursor->diffInDays($endObj);
            if ($dayDiff > 45) {
                // Group by month if custom range spans more than 45 days
                while ($cursor->lte($endObj)) {
                    $key = $cursor->format('Y-m');
                    if (!isset($buckets[$key])) {
                        $buckets[$key] = [
                            'key' => $key,
                            'label' => $cursor->translatedFormat('M Y'),
                            'lunas_count' => 0, 'belum_count' => 0, 'batal_count' => 0,
                            'lunas_amount' => 0, 'belum_amount' => 0, 'batal_amount' => 0,
                            'belum_details' => [], 'batal_details' => [],
                        ];
                    }
                    $cursor->addDay();
                }
            } else {
                while ($cursor->lte($endObj)) {
                    $key = $cursor->toDateString();
                    $buckets[$key] = [
                        'key' => $key,
                        'label' => $isSingleMonth ? (string) $cursor->day : $cursor->translatedFormat('d M'),
                        'lunas_count' => 0, 'belum_count' => 0, 'batal_count' => 0,
                        'lunas_amount' => 0, 'belum_amount' => 0, 'batal_amount' => 0,
                        'belum_details' => [], 'batal_details' => [],
                    ];
                    $cursor->addDay();
                }
            }
        }

        $isRestrictedAdmin = Auth::check() && !Auth::user()->isPemilikOrDev();

        foreach ($rows as $row) {
            $statusNorm = strtolower(trim((string) ($row->status ?? '')));
            $amount = (float) ($row->total_pembayaran ?: $row->total_harga ?: 0);

            if ($statusNorm === 'lunas') {
                if ($isRestrictedAdmin) {
                    continue;
                }
                $typeKey = 'lunas';
            } elseif ($statusNorm === 'batal' || $statusNorm === 'dibatalkan') {
                $typeKey = 'batal';
            } else {
                $typeKey = 'belum_lunas';
            }

            $summary[$typeKey]['count']++;
            $summary[$typeKey]['amount'] += $amount;

            if (empty($row->tgl_penjualan)) {
                continue;
            }
            $dt = Carbon::parse($row->tgl_penjualan);
            if ($viewType === 'year') {
                $bKey = $dt->format('m');
            } elseif ($viewType === 'day') {
                $bKey = (int) floor($dt->hour / 4);
            } else {
                $bKey = isset($buckets[$dt->toDateString()]) ? $dt->toDateString() : $dt->format('Y-m');
            }

            if (isset($buckets[$bKey])) {
                if ($typeKey === 'lunas') {
                    $buckets[$bKey]['lunas_count']++;
                    $buckets[$bKey]['lunas_amount'] += $amount;
                } elseif ($typeKey === 'batal') {
                    $buckets[$bKey]['batal_count']++;
                    $buckets[$bKey]['batal_amount'] += $amount;

                    $custName = trim((string) ($row->customer ?? ''));
                    $compName = trim((string) ($row->perusahaan ?? ''));
                    $displayName = $custName !== '' ? $custName : ($compName !== '' ? $compName : 'Tanpa Nama');
                    if ($custName !== '' && $compName !== '' && strcasecmp($custName, $compName) !== 0) {
                        $displayName .= ' (' . $compName . ')';
                    }
                    $buckets[$bKey]['batal_details'][] = [
                        'nama' => $displayName,
                        'invoice' => trim((string) ($row->nomor_invoice ?? '')) ?: '-',
                        'nominal' => $amount,
                    ];
                } else {
                    $buckets[$bKey]['belum_count']++;
                    $buckets[$bKey]['belum_amount'] += $amount;

                    $custName = trim((string) ($row->customer ?? ''));
                    $compName = trim((string) ($row->perusahaan ?? ''));
                    $displayName = $custName !== '' ? $custName : ($compName !== '' ? $compName : 'Tanpa Nama');
                    if ($custName !== '' && $compName !== '' && strcasecmp($custName, $compName) !== 0) {
                        $displayName .= ' (' . $compName . ')';
                    }
                    $buckets[$bKey]['belum_details'][] = [
                        'nama' => $displayName,
                        'invoice' => trim((string) ($row->nomor_invoice ?? '')) ?: '-',
                        'nominal' => (float) (($row->sisa_pembayaran ?? 0) > 0 ? $row->sisa_pembayaran : $amount),
                    ];
                }
            }
        }

        $periods = [];
        foreach ($buckets as $b) {
            $b['total_count'] = $b['lunas_count'] + $b['belum_count'] + $b['batal_count'];
            $b['total_amount'] = $b['lunas_amount'] + $b['belum_amount'] + $b['batal_amount'];
            $periods[] = $b;
        }

        $totalCount = $summary['lunas']['count'] + $summary['belum_lunas']['count'] + $summary['batal']['count'];
        $totalAmount = $summary['lunas']['amount'] + $summary['belum_lunas']['amount'] + $summary['batal']['amount'];
        $activeCount = $summary['lunas']['count'] + $summary['belum_lunas']['count'];
        $activeAmount = $summary['lunas']['amount'] + $summary['belum_lunas']['amount'];

        return response()->json([
            'status' => 'success',
            'period_label' => $periodLabel,
            'xaxis_title' => $xaxisTitle,
            'view_type' => $viewType,
            'summary' => [
                'lunas' => $summary['lunas'],
                'belum_lunas' => $summary['belum_lunas'],
                'batal' => $summary['batal'],
                'active_count' => $activeCount,
                'active_amount' => $activeAmount,
                'total_count' => $totalCount,
                'total_amount' => $totalAmount,
            ],
            'periods' => $periods,
        ]);
    }

    /**
     * Endpoint AJAX Grafik Stok Daftar Barang, Daftar Material, dan Daftar Inventaris
     * (Khusus Owner / Pemilik, Admin, AdminTKB, dan Developer)
     */
    public function getDataStokDashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('Pemilik', 'Admin', 'AdminTKB', 'Developer')) {
            return response()->json(['status' => 'forbidden', 'message' => 'Akses ditolak'], 403);
        }

        // 1. Daftar Barang aktif
        $kategoriMap = DB::table('kategori_barang')->pluck('nama_kategori', 'id');

        $barangRows = DB::table('barang')
            ->where('is_active', 1)
            ->select('id', 'jenis_barang', 'kode_barang', 'kategori_id', 'stok', 'satuan', 'harga_modal', 'harga_jual')
            ->get();

        $barangItems = [];
        $barangKatAgg = [];
        $barangTotalStok = 0;
        $barangLow = 0;
        $barangZero = 0;
        $barangNilaiJual = 0;

        foreach ($barangRows as $b) {
            $stok = max(0, (int) ($b->stok ?? 0));
            $hargaModal = (float) ($b->harga_modal ?? 0);
            $hargaJual = (float) ($b->harga_jual ?? 0);
            $katId = (int) ($b->kategori_id ?? 0);
            $katName = (string) ($kategoriMap[$katId] ?? 'Lainnya');
            $satuan = trim((string) ($b->satuan ?? '')) ?: 'Pcs';

            $barangTotalStok += $stok;
            $barangNilaiJual += ($stok * $hargaJual);
            if ($stok <= 0) {
                $barangZero++;
            } elseif ($stok < 5) {
                $barangLow++;
            }

            if (!isset($barangKatAgg[$katId])) {
                $barangKatAgg[$katId] = [
                    'id' => $katId,
                    'nama' => $katName,
                    'count' => 0,
                    'total_stok' => 0,
                ];
            }
            $barangKatAgg[$katId]['count']++;
            $barangKatAgg[$katId]['total_stok'] += $stok;

            $barangItems[] = [
                'id' => (int) $b->id,
                'nama' => (string) ($b->jenis_barang ?? '-'),
                'kode' => (string) ($b->kode_barang ?? '-'),
                'kategori_id' => $katId,
                'kategori' => $katName,
                'stok' => $stok,
                'satuan' => $satuan,
                'harga_modal' => $hargaModal,
                'harga_jual' => $hargaJual,
                'nilai_stok' => $stok * $hargaJual,
            ];
        }

        usort($barangKatAgg, function ($a, $b) {
            return strcmp($a['nama'], $b['nama']);
        });

        // 2. Daftar Material
        $materialRows = DB::table('material')
            ->select('id', 'jenis_material', 'kode_material', 'stok', 'satuan', 'harga_modal', 'harga_jual')
            ->get();

        $materialItems = [];
        $materialTotalStok = 0;
        $materialLow = 0;
        $materialZero = 0;
        $materialNilaiJual = 0;

        foreach ($materialRows as $m) {
            $stok = max(0, (int) ($m->stok ?? 0));
            $hargaModal = (float) ($m->harga_modal ?? 0);
            $hargaJual = (float) ($m->harga_jual ?? 0);
            $satuan = trim((string) ($m->satuan ?? '')) ?: 'Pcs';

            $materialTotalStok += $stok;
            $materialNilaiJual += ($stok * $hargaJual);
            if ($stok <= 0) {
                $materialZero++;
            } elseif ($stok < 5) {
                $materialLow++;
            }

            $materialItems[] = [
                'id' => (int) $m->id,
                'nama' => (string) ($m->jenis_material ?? '-'),
                'kode' => (string) ($m->kode_material ?? '-'),
                'kategori' => 'Material',
                'stok' => $stok,
                'satuan' => $satuan,
                'harga_modal' => $hargaModal,
                'harga_jual' => $hargaJual,
                'nilai_stok' => $stok * $hargaJual,
            ];
        }

        // 3. Daftar Inventaris
        $inventarisRows = DB::table('inventaris')
            ->select('id', 'jenis_inventaris', 'kode_inventaris', 'stok', 'tgl_beli')
            ->get();

        $inventarisItems = [];
        $inventarisTotalStok = 0;
        $inventarisLow = 0;
        $inventarisZero = 0;

        foreach ($inventarisRows as $inv) {
            $stok = max(0, (int) ($inv->stok ?? 0));
            $inventarisTotalStok += $stok;
            if ($stok <= 0) {
                $inventarisZero++;
            } elseif ($stok < 5) {
                $inventarisLow++;
            }

            $tglBeliFormatted = '-';
            if (!empty($inv->tgl_beli)) {
                try {
                    $tglBeliFormatted = Carbon::parse($inv->tgl_beli)->locale('id')->translatedFormat('d M Y');
                } catch (\Throwable $e) {
                    $tglBeliFormatted = (string) $inv->tgl_beli;
                }
            }

            $inventarisItems[] = [
                'id' => (int) $inv->id,
                'nama' => (string) ($inv->jenis_inventaris ?? '-'),
                'kode' => (string) ($inv->kode_inventaris ?? '-'),
                'kategori' => 'Inventaris',
                'stok' => $stok,
                'satuan' => 'Unit',
                'tgl_beli' => $tglBeliFormatted,
            ];
        }

        $payload = [
            'status' => 'success',
            'barang' => [
                'summary' => [
                    'total_items' => count($barangItems),
                    'total_stok' => $barangTotalStok,
                    'low_stock' => $barangLow,
                    'zero_stock' => $barangZero,
                    'total_nilai' => $barangNilaiJual,
                ],
                'categories' => array_values($barangKatAgg),
                'items' => $barangItems,
            ],
            'material' => [
                'summary' => [
                    'total_items' => count($materialItems),
                    'total_stok' => $materialTotalStok,
                    'low_stock' => $materialLow,
                    'zero_stock' => $materialZero,
                    'total_nilai' => $materialNilaiJual,
                ],
                'items' => $materialItems,
            ],
            'inventaris' => [
                'summary' => [
                    'total_items' => count($inventarisItems),
                    'total_stok' => $inventarisTotalStok,
                    'low_stock' => $inventarisLow,
                    'zero_stock' => $inventarisZero,
                    'total_nilai' => 0,
                ],
                'items' => $inventarisItems,
            ],
        ];

        // 4. Stok Tinta + Track Record Perubahan Data (Owner & Admin, kategori_id = 7)
        $tintaRows = DB::table('barang')
            ->where('is_active', 1)
            ->where('kategori_id', 7)
            ->select('id', 'jenis_barang', 'kode_barang', 'stok', 'satuan', 'harga_modal', 'harga_jual', 'tgl_masuk', 'created_at', 'updated_at')
            ->get();

        $tintaItems = [];
        $tintaMap = [];
        $tintaTotalStok = 0;
        $tintaLow = 0;
        $tintaZero = 0;
        $tintaNilaiJual = 0;

        foreach ($tintaRows as $t) {
            $stok = max(0, (int) ($t->stok ?? 0));
            $hargaModal = (float) ($t->harga_modal ?? 0);
            $hargaJual = (float) ($t->harga_jual ?? 0);
            $satuan = trim((string) ($t->satuan ?? '')) ?: 'Pcs';

            $tintaTotalStok += $stok;
            $tintaNilaiJual += ($stok * $hargaJual);
            if ($stok <= 0) {
                $tintaZero++;
            } elseif ($stok < 5) {
                $tintaLow++;
            }

            $itemData = [
                'id' => (int) $t->id,
                'nama' => (string) ($t->jenis_barang ?? '-'),
                'kode' => (string) ($t->kode_barang ?? '-'),
                'kategori' => 'Tinta',
                'stok' => $stok,
                'satuan' => $satuan,
                'harga_modal' => $hargaModal,
                'harga_jual' => $hargaJual,
                'nilai_stok' => $stok * $hargaJual,
                'tgl_masuk' => $t->tgl_masuk,
                'created_at' => $t->created_at,
                'updated_at' => $t->updated_at,
            ];
            $tintaItems[] = $itemData;
            $tintaMap[(int) $t->id] = $itemData;
        }

        // Track record perubahan stok tinta (prioritas tabel permanen stok_tinta_histories, fallback ke activity_logs)
        $tintaHistory = [];
        $tintaIds = array_map('strval', array_keys($tintaMap));
        $loggedTintaIds = [];
        Carbon::setLocale('id');

        if (Schema::hasTable('stok_tinta_histories')) {
            $histRows = DB::table('stok_tinta_histories')
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            foreach ($histRows as $h) {
                $sid = (int) $h->barang_id;
                $dt = Carbon::parse($h->created_at);
                $stokLama = $h->stok_lama !== null ? max(0, (int) $h->stok_lama) : null;
                $stokBaru = max(0, (int) ($h->stok_baru ?? 0));
                $selisih = $h->selisih !== null ? (int) $h->selisih : ($stokLama !== null ? ($stokBaru - $stokLama) : $stokBaru);

                // Jika entri pertama adalah update dengan stok_lama, tampilkan titik awal sebelum perubahan
                if (!isset($loggedTintaIds[$sid]) && $stokLama !== null) {
                    $baseDt = $dt->copy()->subDay();
                    $tintaHistory[] = [
                        'tinta_id' => $sid,
                        'nama' => (string) ($h->nama_tinta ?: ($tintaMap[$sid]['nama'] ?? 'Tinta')),
                        'kode' => (string) ($h->kode_barang ?: ($tintaMap[$sid]['kode'] ?? '-')),
                        'satuan' => (string) ($h->satuan ?: 'Pcs'),
                        'stok_lama' => null,
                        'stok_baru' => $stokLama,
                        'selisih' => 0,
                        'action' => 'awal',
                        'oleh' => 'Stok Awal',
                        'tanggal_label' => $baseDt->translatedFormat('d M Y'),
                        'tanggal_full' => $baseDt->translatedFormat('d M Y, H:i'),
                        'timestamp_ms' => $baseDt->valueOf(),
                    ];
                }

                $loggedTintaIds[$sid] = true;

                $tintaHistory[] = [
                    'tinta_id' => $sid,
                    'nama' => (string) ($h->nama_tinta ?: ($tintaMap[$sid]['nama'] ?? 'Tinta')),
                    'kode' => (string) ($h->kode_barang ?: ($tintaMap[$sid]['kode'] ?? '-')),
                    'satuan' => (string) ($h->satuan ?: 'Pcs'),
                    'stok_lama' => $stokLama,
                    'stok_baru' => $stokBaru,
                    'selisih' => $selisih,
                    'action' => (string) ($h->action ?? 'updated'),
                    'oleh' => trim((string) ($h->user_name ?? '')) ?: 'Sistem',
                    'tanggal_label' => $dt->translatedFormat('d M, H:i'),
                    'tanggal_full' => $dt->translatedFormat('d M Y, H:i'),
                    'timestamp_ms' => $dt->valueOf(),
                ];
            }
        }

        // Fallback ke activity_logs jika stok_tinta_histories masih kosong
        if (empty($tintaHistory) && !empty($tintaIds) && Schema::hasTable('activity_logs')) {
            Carbon::setLocale('id');
            $logs = DB::table('activity_logs')
                ->where('module', 'barang')
                ->whereIn('subject_id', $tintaIds)
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->get(['id', 'subject_id', 'action', 'user_name', 'old_values', 'new_values', 'created_at']);

            foreach ($logs as $log) {
                $sid = (int) $log->subject_id;
                $tInfo = $tintaMap[$sid] ?? null;
                if (!$tInfo) {
                    continue;
                }

                $oldVals = is_string($log->old_values) ? json_decode($log->old_values, true) : (array) $log->old_values;
                $newVals = is_string($log->new_values) ? json_decode($log->new_values, true) : (array) $log->new_values;
                $hasOldStok = is_array($oldVals) && array_key_exists('stok', $oldVals);
                $hasNewStok = is_array($newVals) && array_key_exists('stok', $newVals);

                if (!$hasNewStok && !$hasOldStok) {
                    continue;
                }

                $stokLama = $hasOldStok ? max(0, (int) $oldVals['stok']) : null;
                $stokBaru = $hasNewStok ? max(0, (int) $newVals['stok']) : ($stokLama ?? 0);
                $selisih = $stokLama !== null ? ($stokBaru - $stokLama) : $stokBaru;

                $dt = Carbon::parse($log->created_at);

                // Jika log pertama untuk item ini adalah update (sebelumnya sudah punya stok), tambahkan titik awal
                if (!isset($loggedTintaIds[$sid]) && $stokLama !== null) {
                    $baseDt = !empty($tInfo['tgl_masuk'])
                        ? Carbon::parse($tInfo['tgl_masuk'])
                        : (!empty($tInfo['created_at']) ? Carbon::parse($tInfo['created_at']) : $dt->copy()->subMinute());
                    if ($baseDt->gte($dt)) {
                        $baseDt = $dt->copy()->subMinute();
                    }
                    $tintaHistory[] = [
                        'tinta_id' => $sid,
                        'nama' => $tInfo['nama'],
                        'kode' => $tInfo['kode'],
                        'satuan' => $tInfo['satuan'],
                        'stok_lama' => null,
                        'stok_baru' => $stokLama,
                        'selisih' => 0,
                        'action' => 'awal',
                        'oleh' => 'Stok Awal',
                        'tanggal_label' => $baseDt->translatedFormat('d M Y'),
                        'tanggal_full' => $baseDt->translatedFormat('d M Y, H:i'),
                        'timestamp_ms' => $baseDt->valueOf(),
                    ];
                }

                $loggedTintaIds[$sid] = true;

                $tintaHistory[] = [
                    'tinta_id' => $sid,
                    'nama' => $tInfo['nama'],
                    'kode' => $tInfo['kode'],
                    'satuan' => $tInfo['satuan'],
                    'stok_lama' => $stokLama,
                    'stok_baru' => $stokBaru,
                    'selisih' => $selisih,
                    'action' => (string) ($log->action ?? 'updated'),
                    'oleh' => trim((string) ($log->user_name ?? '')) ?: 'Sistem',
                    'tanggal_label' => $dt->translatedFormat('d M, H:i'),
                    'tanggal_full' => $dt->translatedFormat('d M Y, H:i'),
                    'timestamp_ms' => $dt->valueOf(),
                ];
            }
        }

        // Fallback untuk produk tinta yang belum memiliki entri di activity_logs agar grafik tetap tampil
        Carbon::setLocale('id');
        foreach ($tintaItems as $tInfo) {
            if (!isset($loggedTintaIds[$tInfo['id']])) {
                $baseDateStr = $tInfo['updated_at'] ?: ($tInfo['tgl_masuk'] ?: $tInfo['created_at']);
                $dt = $baseDateStr ? Carbon::parse($baseDateStr) : Carbon::now();
                $tintaHistory[] = [
                    'tinta_id' => $tInfo['id'],
                    'nama' => $tInfo['nama'],
                    'kode' => $tInfo['kode'],
                    'satuan' => $tInfo['satuan'],
                    'stok_lama' => null,
                    'stok_baru' => $tInfo['stok'],
                    'selisih' => 0,
                    'action' => 'tercatat',
                    'oleh' => 'Data Terkini',
                    'tanggal_label' => $dt->translatedFormat('d M Y'),
                    'tanggal_full' => $dt->translatedFormat('d M Y, H:i'),
                    'timestamp_ms' => $dt->valueOf(),
                ];
            }
        }

        $payload['tinta'] = [
            'summary' => [
                'total_items' => count($tintaItems),
                'total_stok' => $tintaTotalStok,
                'low_stock' => $tintaLow,
                'zero_stock' => $tintaZero,
                'total_nilai' => $tintaNilaiJual,
                'total_changes' => count($tintaHistory),
            ],
            'items' => $tintaItems,
            'history' => $tintaHistory,
        ];

        return response()->json($payload);
    }

    /**
     * Endpoint AJAX Customer Purchase Analytics (Khusus Pemilik & Developer).
     */
    public function getDataCustomerAnalytics(Request $request, CustomerPurchaseAnalyticsService $analyticsService)
    {
        $user = Auth::user();
        if (!$user || !$user->isPemilikOrDev()) {
            return response()->json([
                'status' => 'forbidden',
                'message' => 'Akses ditolak. Fitur Customer Purchase Analytics khusus untuk Pemilik dan Developer.',
            ], 403);
        }

        $validated = $request->validate([
            'period' => 'nullable|in:today,month,year,all,custom',
            'year' => 'nullable|integer|min:2000|max:2100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'customer' => 'nullable|string|max:191',
            'status' => 'nullable|in:all,lunas,belum_lunas',
            'sort' => 'nullable|in:desc,asc,sisa_desc,sisa_asc',
            'search' => 'nullable|string|max:120',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:5|max:50',
            'no_tx_page' => 'nullable|integer|min:1',
            'no_tx_per_page' => 'nullable|integer|min:5|max:50',
            'no_tx_search' => 'nullable|string|max:120',
            'granularity' => 'nullable|in:daily,monthly,yearly',
        ]);

        return response()->json($analyticsService->getAnalytics($validated));
    }

    /**
     * Endpoint AJAX daftar invoice milik 1 customer (drill-down dari Customer Purchase Analytics).
     */
    public function getCustomerAnalyticsInvoices(Request $request, CustomerPurchaseAnalyticsService $analyticsService)
    {
        $user = Auth::user();
        if (!$user || !$user->isPemilikOrDev()) {
            return response()->json([
                'status' => 'forbidden',
                'message' => 'Akses ditolak. Fitur Customer Purchase Analytics khusus untuk Pemilik dan Developer.',
            ], 403);
        }

        $validated = $request->validate([
            'customer' => 'required|string|max:191',
            'scope' => 'nullable|in:filtered,historical',
            'period' => 'nullable|in:today,month,year,all,custom',
            'year' => 'nullable|integer|min:2000|max:2100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'nullable|in:all,lunas,belum_lunas',
        ]);

        return response()->json($analyticsService->getCustomerInvoices($validated));
    }
}