<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Invoice;
// use DateTimeZone;
use App\Models\InvoiceUpdateLog;
use App\Models\Material;
use App\Models\Order;
use App\Models\Penjualan;
use App\Models\PenjualanBarang;
// use App\Models\KategoriBarang;
// use App\Models\Perusahaan;
use App\Models\Spk;
use App\Models\User;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use PDF;
use RealRashid\SweetAlert\Facades\Alert;

class InvoiceController extends Controller
{
    /**
     * Kunci kembali secara otomatis invoice yang telah di-unlock lebih dari 30 menit
     */
    public static function autoLockExpiredInvoices(): int
    {
        return DB::table('penjualan')
            ->where('approval', 'Unlock')
            ->where(function ($query) {
                $query->whereNull('approved_at')
                    ->orWhere('approved_at', '<=', now()->subMinutes(30));
            })
            ->update([
                'approval' => 'Lock',
                'approved_at' => null,
            ]);
    }

    public function loadListInvoice()
    {
        Carbon::setLocale('id');

        self::autoLockExpiredInvoices();

        $yearNow = Carbon::now()->year;
        $monthNow = Carbon::now()->month;

        // =========================================================================
        // 1. KONSOLIDASI CARD STATUS PEMBAYARAN (semua jenis transaksi)
        // =========================================================================
        $stats = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->selectRaw("
                COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status <> 'Batal' THEN 1 END) as jlh_invoice,
                COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status <> 'Batal' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as total_per_tahun,
                COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as total_lunas,
                COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN 1 END) as lunas,
                COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(dp, 0) ELSE 0 END), 0) as tot_dp_tahun,
                COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(sisa_pembayaran, 0) ELSE 0 END), 0) as jumlah_bb_per_tahun,
                COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as belum_lunas,
                COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(sisa_pembayaran, 0) ELSE 0 END), 0) as jumlah_bb_per_bulan,
                COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as belum_lunas_month,
                COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND status <> 'Batal' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as jumlah_po,
                COUNT(CASE WHEN jenis_pembayaran = 'PO' AND status <> 'Batal' THEN 1 END) as count_all_inv_po,
                COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as jumlah_po_lunas,
                COUNT(CASE WHEN jenis_pembayaran = 'PO' AND YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN 1 END) as count_all_settled_po,
                COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as jumlah_po_blm_lunas,
                COUNT(CASE WHEN jenis_pembayaran = 'PO' AND YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as count_all_outstanding_po,
                COALESCE(SUM(CASE WHEN jenis_pembayaran = 'PO' AND YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(sisa_pembayaran, 0) ELSE 0 END), 0) as jumlah_bb_per_bulan_po,
                COUNT(CASE WHEN jenis_pembayaran = 'PO' AND YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as blm_lunas_po,
                COUNT(CASE WHEN status = 'Batal' AND YEAR(tgl_penjualan) = ? THEN 1 END) as batal,
                COALESCE(SUM(CASE WHEN status = 'Batal' AND YEAR(tgl_penjualan) = ? THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as jumlah_batal,
                COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status <> 'Batal' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as total_per_bulan,
                COALESCE(SUM(CASE WHEN status <> 'Batal' THEN COALESCE(total_pembayaran, 0) ELSE 0 END), 0) as jumlah_invoice
            ", [
                $yearNow, $yearNow, $yearNow, $yearNow, $yearNow, $yearNow, $yearNow,
                $yearNow, $monthNow, $yearNow, $monthNow,
                $yearNow, $yearNow, $yearNow, $yearNow, $yearNow, $monthNow, $yearNow, $monthNow,
                $yearNow, $yearNow, $yearNow, $monthNow,
            ])
            ->first();

        $jlhInvoice = $stats->jlh_invoice ?? 0;
        $totalPerTahun = $stats->total_per_tahun ?? 0;
        $jumlahPerTahun = number_format($totalPerTahun, 0, ',', '.');
        $lunas = $stats->lunas ?? 0;
        $totalLunasThn = number_format(($stats->total_lunas ?? 0) + ($stats->tot_dp_tahun ?? 0), 0, ',', '.');
        $belumLunas = $stats->belum_lunas ?? 0;
        $jumlahBBPerTahun = number_format($stats->jumlah_bb_per_tahun ?? 0, 0, ',', '.');
        $belumLunasMonth = $stats->belum_lunas_month ?? 0;
        $jumlahBBPerBulan = number_format($stats->jumlah_bb_per_bulan ?? 0, 0, ',', '.');

        $jumlahPO = number_format($stats->jumlah_po ?? 0, 0, ',', '.');
        $countAllInvPO = $stats->count_all_inv_po ?? 0;
        $jumlahPOLunas = number_format($stats->jumlah_po_lunas ?? 0, 0, ',', '.');
        $countAllSettledPO = $stats->count_all_settled_po ?? 0;
        $jumlahPOBlmLunas = number_format($stats->jumlah_po_blm_lunas ?? 0, 0, ',', '.');
        $countAllOutstandingPO = $stats->count_all_outstanding_po ?? 0;
        $jumlahBBPerBulanPO = number_format($stats->jumlah_bb_per_bulan_po ?? 0, 0, ',', '.');
        $blmLunasPO = $stats->blm_lunas_po ?? 0;

        $batal = $stats->batal ?? 0;
        $jumlahBatal = number_format($stats->jumlah_batal ?? 0, 0, ',', '.');
        $totalPerBulan = $stats->total_per_bulan ?? 0;
        $jumlahPerBulan = number_format($totalPerBulan, 0, ',', '.');
        $jumlahInvoice = number_format($stats->jumlah_invoice ?? 0, 0, ',', '.');

        // =========================================================================
        // 4. DATA INVOICE (Eager load user & penjualanBarang)
        // =========================================================================
        $jenisInvoiceList = Invoice::orderBy('nama_invoice')->get();
        $invoiceMap = $jenisInvoiceList->keyBy('id');
        $materialsMap = Material::all()->keyBy('id');

        // Server-Side DataTables: data baris dimuat via AJAX agar render delay < 1s
        $penjualan = collect();

        // =========================================================================
        // 5. PERHITUNGAN PPN & PPH TAHUN INI
        // =========================================================================
        $dataPajak = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->whereYear('tgl_penjualan', $yearNow)
            ->where('status', '!=', 'Batal')
            ->select('ppn', 'diskon', 'potongan', 'total_pembayaran', 'total_harga')
            ->get();

        $ppnTotal = 0;
        $ppnTotalCount = 0;
        $ppn01 = 0;
        $ppn01Count = 0;
        $ppn02 = 0;
        $ppn02Count = 0;
        $ppn03 = 0;
        $ppn03Count = 0;
        $ppn04 = 0;
        $ppn04Count = 0;
        $pphTotal = 0;
        $pphTotalCount = 0;

        foreach ($dataPajak as $inv) {
            $hasPpn = ! empty($inv->ppn) && (float) $inv->ppn > 0;
            $hasDiskon = ! empty($inv->diskon) && (float) $inv->diskon > 0;
            $hasPotongan = ! empty($inv->potongan) && (float) $inv->potongan > 0;
            $nominalPpn = 0;

            if ($hasPpn) {
                $nominalPpn = ($inv->ppn / 100) * ($inv->total_harga ?? 0);
            } elseif (! $hasDiskon && ! $hasPotongan && $inv->total_pembayaran > $inv->total_harga && $inv->total_harga > 0) {
                $nominalPpn = $inv->total_pembayaran - $inv->total_harga;
                $hasPpn = true;
            }

            if ($hasPpn && $nominalPpn > 0) {
                $ppnTotal += $nominalPpn;
                $ppnTotalCount++;

                $kode = $inv->kode_ppn ?? '01';
                if ($kode == '01') {
                    $ppn01 += $nominalPpn;
                    $ppn01Count++;
                } elseif ($kode == '02') {
                    $ppn02 += $nominalPpn;
                    $ppn02Count++;
                } elseif ($kode == '03') {
                    $ppn03 += $nominalPpn;
                    $ppn03Count++;
                } elseif ($kode == '04') {
                    $ppn04 += $nominalPpn;
                    $ppn04Count++;
                }
            }
        }

        $availableYears = DB::table('penjualan')
            ->whereNull('deleted_at')
            ->selectRaw('DISTINCT YEAR(tgl_penjualan) as year')
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();
        if (empty($availableYears)) {
            $availableYears = [$yearNow, $yearNow - 1];
        } else {
            if (! in_array($yearNow, $availableYears)) {
                array_unshift($availableYears, $yearNow);
            }
            rsort($availableYears);
        }

        // Ambil hanya user yang pernah membuat invoice (tercatat di tabel penjualan)
        $adminIds = Penjualan::whereNotNull('admin')
            ->distinct()
            ->pluck('admin')
            ->filter();

        $adminList = User::whereIn('id', $adminIds)
            ->select('id', 'nama')
            ->orderBy('nama')
            ->get();

        return view('pages.invoices.daftar-invoice', compact(
            'penjualan', 'jlhInvoice', 'lunas', 'belumLunas', 'batal', 'totalLunasThn',
            'jumlahBatal', 'jumlahInvoice', 'jumlahBBPerTahun', 'jumlahBBPerBulan',
            'jumlahPerBulan', 'jumlahPerTahun', 'belumLunasMonth', 'jumlahPO', 'jumlahPOLunas',
            'jumlahPOBlmLunas', 'countAllInvPO', 'blmLunasPO', 'countAllOutstandingPO',
            'countAllSettledPO', 'jumlahBBPerBulanPO',
            'ppnTotal', 'ppnTotalCount', 'ppn01', 'ppn01Count', 'ppn02', 'ppn02Count',
            'ppn03', 'ppn03Count', 'ppn04', 'ppn04Count', 'pphTotal', 'pphTotalCount', 'availableYears',
            'jenisInvoiceList', 'materialsMap', 'adminList'
        ));
    }

    public function getDatatableInvoices(Request $request)
    {
        Carbon::setLocale('id');
        self::autoLockExpiredInvoices();

        $currentUser = Auth::user();
        $role = $currentUser->role ?? '';
        $isOwner = $currentUser->isPemilikOrDev();
        $isAdmin = strcasecmp($role, 'Admin') === 0;
        $waNumber = '628116029999';
        $waNumber2 = '628116179999';
        $waNumberLunas1 = '628116179999';
        $waNumberLunas2 = '628116029999';

        $jenisInvoiceList = Invoice::orderBy('nama_invoice')->get();
        $invoiceMap = $jenisInvoiceList->keyBy('id');
        $materialsMap = Material::all()->keyBy('id');

        $baseQuery = Penjualan::whereNull('deleted_at');
        $recordsTotal = (clone $baseQuery)->count();

        $query = (clone $baseQuery)
            ->select([
                'id',
                'invoice',
                'nomor_invoice',
                'customer',
                'perusahaan',
                'no_telepon',
                'tgl_penjualan',
                'status',
                'approval',
                'approved_at',
                'dp',
                'total_pembayaran',
                'total_harga',
                'sisa_pembayaran',
                'jenis_pembayaran',
                'order_by',
                'admin',
                'alasan_batal',
                'no_rek',
                'created_at',
                'updated_at',
            ])
            ->with([
                'user:id,nama',
                'penjualanBarang:id,penjualan_id,deskripsi_item,material_id,material_qty,material_panjang,material_lebar',
            ]);

        // Filter Jenis Invoice
        if ($request->filled('jenis') && $request->input('jenis') !== '') {
            $query->where('invoice', $request->input('jenis'));
        }

        // Filter Status Invoice (Semua, Lunas, Belum Lunas, Batal)
        if ($request->filled('status') && $request->input('status') !== 'Semua') {
            $query->where('status', $request->input('status'));
        }

        // Filter Order By (Fleksibel & Case-tolerant)
        if ($request->filled('order_by') && $request->input('order_by') !== '') {
            $orderByVal = trim($request->input('order_by'));
            if ($orderByVal === 'Walk in' || $orderByVal === 'Walk In' || $orderByVal === 'Toko') {
                $query->where(function ($q) {
                    $q->where('order_by', 'like', '%Walk%')
                        ->orWhere('order_by', 'like', '%Toko%');
                });
            } elseif ($orderByVal === 'WhatsApp' || $orderByVal === 'WhatsApp/Online') {
                $query->where('order_by', 'like', '%WhatsApp%');
            } else {
                $query->where('order_by', 'like', "%{$orderByVal}%");
            }
        }

        // Filter Tipe Pembayaran (Cash, Transfer, DP, PO)
        if ($request->filled('pembayaran') && $request->input('pembayaran') !== '') {
            $pemVal = trim($request->input('pembayaran'));
            if ($pemVal === 'DP') {
                $query->where('jenis_pembayaran', 'like', '%DP%');
            } elseif ($pemVal === 'PO') {
                $query->where('jenis_pembayaran', 'like', '%PO%');
            } else {
                $query->where('jenis_pembayaran', 'like', "%{$pemVal}%");
            }
        }

        // Filter Admin
        if ($request->filled('admin_id') && $request->input('admin_id') !== '') {
            $query->where('admin', $request->input('admin_id'));
        }

        // Search global
        $searchValue = trim($request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('nomor_invoice', 'like', "%{$searchValue}%")
                    ->orWhere('customer', 'like', "%{$searchValue}%")
                    ->orWhere('perusahaan', 'like', "%{$searchValue}%")
                    ->orWhere('no_telepon', 'like', "%{$searchValue}%")
                    ->orWhere('order_by', 'like', "%{$searchValue}%")
                    ->orWhere('status', 'like', "%{$searchValue}%")
                    ->orWhere('approval', 'like', "%{$searchValue}%")
                    ->orWhere('jenis_pembayaran', 'like', "%{$searchValue}%")
                    ->orWhere('alasan_batal', 'like', "%{$searchValue}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        // Ordering
        $columnsMap = [
            1 => 'nomor_invoice',
            2 => 'customer',
            3 => 'no_telepon',
            4 => 'tgl_penjualan',
            5 => 'status',
            6 => 'approval',
            9 => 'alasan_batal',
            10 => 'dp',
            11 => 'total_pembayaran',
            12 => 'jenis_pembayaran',
            13 => 'order_by',
            14 => 'admin',
        ];

        $customSort = strtolower(trim((string) $request->input('custom_sort', '')));
        $orderColIndex = $request->input('order.0.column');
        $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($customSort === 'sisa_desc' || $customSort === 'sisa_asc') {
            $sisaDir = $customSort === 'sisa_asc' ? 'asc' : 'desc';
            $query->orderByRaw("CASE WHEN LOWER(TRIM(COALESCE(status, ''))) = 'belum lunas' THEN GREATEST(COALESCE(total_pembayaran, 0) - COALESCE(dp, 0), 0) ELSE 0 END {$sisaDir}")
                ->orderByDesc('tgl_penjualan')
                ->orderByDesc('id');
        } elseif ($orderColIndex !== null && isset($columnsMap[$orderColIndex])) {
            $query->orderBy($columnsMap[$orderColIndex], $orderDir);
        } else {
            $query->orderByDesc('tgl_penjualan')->orderByDesc('id');
        }

        // Paging
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 25);
        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $penjualan = $query->get();
        $data = [];

        foreach ($penjualan as $idx => $inv) {
            $invType = $invoiceMap->get($inv->invoice);
            $jenisInvoiceNama = $invType ? $invType->nama_invoice : '-';

            // 1. Col Invoice ID (with chevron expand button)
            $htmlInvoice = '<div class="tokabe-col-inv">'
                .'<button type="button" class="tokabe-row-toggle" aria-label="Buka Rincian" title="Lihat rincian lengkap">'
                .'<i class="las la-angle-right"></i>'
                .'</button>'
                .'<span class="tokabe-inv-code">'.e($inv->nomor_invoice).'</span>'
                .'</div>';

            // 2. Col Pelanggan (Bold uppercase)
            $namaUtama = (! empty($inv->perusahaan) && $inv->perusahaan !== '----') ? $inv->perusahaan : $inv->customer;
            $subNama = (! empty($inv->perusahaan) && $inv->perusahaan !== '----' && strcasecmp($inv->perusahaan, $inv->customer) !== 0) ? $inv->customer : '';
            $htmlPelanggan = '<div class="tokabe-customer-wrap" title="'.e($inv->customer.($inv->perusahaan ? ' - '.$inv->perusahaan : '')).'">'
                .'<span class="tokabe-customer-name">'.e($namaUtama).'</span>';
            if (! empty($subNama)) {
                $htmlPelanggan .= '<div class="tokabe-customer-sub">'.e($subNama).'</div>';
            }
            $htmlPelanggan .= '</div>';

            // 3. Col Telepon (Spaced 4-4-4 or dashes)
            $phoneClean = preg_replace('/[^0-9]/', '', $inv->no_telepon ?? '');
            if (empty($phoneClean) || $phoneClean === '0') {
                $htmlTelepon = '<span class="tokabe-phone-empty">---- --</span>';
            } else {
                if (substr($phoneClean, 0, 2) === '62') {
                    $phoneClean = '0'.substr($phoneClean, 2);
                }
                $phoneFormatted = trim(preg_replace('/(\d{4})(?=\d)/', '$1 ', $phoneClean));
                $htmlTelepon = '<span class="tokabe-phone">'.e($phoneFormatted).'</span>';
            }

            // 4. Col Tanggal (Date + Indonesian "Diperbarui: ...")
            $formattedTgl = Carbon::parse($inv->tgl_penjualan)->format('d M Y');
            $htmlTgl = '<div class="tokabe-date-main">'.e($formattedTgl).'</div>';
            if ($inv->updated_at && $inv->created_at && $inv->updated_at != $inv->created_at) {
                $formattedUpdate = Carbon::parse($inv->updated_at)->addHour(7)->format('d M Y H:i');
                $htmlTgl .= '<div class="tokabe-date-sub">Diperbarui: '.e($formattedUpdate).'</div>';
            }

            // 5. Col Status (Pill with dot indicator)
            if ($inv->status === 'Lunas') {
                $htmlStatus = '<span class="tokabe-pill tokabe-pill-lunas"><span class="tokabe-pill-dot">●</span> Lunas</span>';
            } elseif ($inv->status === 'Belum Lunas') {
                $htmlStatus = '<span class="tokabe-pill tokabe-pill-belum"><span class="tokabe-pill-dot">●</span> Belum Lunas</span>';
            } else {
                $htmlStatus = '<span class="tokabe-pill tokabe-pill-batal"><span class="tokabe-pill-dot">●</span> '.e($inv->status).'</span>';
            }

            // 6. Col Approval (Pill with lock icon & countdown sisa waktu)
            if ($inv->approval === 'Lock') {
                $htmlApproval = '<span class="tokabe-pill tokabe-pill-lock"><i class="las la-lock"></i> Lock</span>';
            } elseif ($inv->approval === 'Unlock') {
                $sisaMenitText = '';
                if (! empty($inv->approved_at)) {
                    $approvedTime = Carbon::parse($inv->approved_at);
                    $menitBerjalan = $approvedTime->diffInMinutes(now());
                    $sisaMenit = max(0, 30 - (int) $menitBerjalan);
                    $sisaMenitText = ' ('.$sisaMenit.'m)';
                }
                $htmlApproval = '<span class="tokabe-pill tokabe-pill-unlock" title="Otomatis terkunci 30 menit setelah di-unlock"><i class="las la-lock-open"></i> Unlock'.$sisaMenitText.'</span>';
            } else {
                $htmlApproval = '<span class="tokabe-pill tokabe-pill-belum"><i class="las la-lock"></i> '.e($inv->approval).'</span>';
            }

            // 7. Col Deskripsi (Collapsed max 2 items, expanded all items)
            $items = $inv->penjualanBarang ?? collect();
            $totalItems = count($items);
            $htmlDeskripsi = '<div class="tokabe-desc-wrap">';
            if ($totalItems === 0) {
                $htmlDeskripsi .= '<span class="text-muted fs-12">-</span>';
            } else {
                // Item 1 & 2 (Selalu tampil statis, tidak pernah hilang / berkedip)
                foreach ($items as $pIdx => $pb) {
                    if ($pIdx < 2) {
                        $htmlDeskripsi .= '<div class="tokabe-desc-item" title="'.e($pb->deskripsi_item).'">- '.e($pb->deskripsi_item).'</div>';
                    }
                }

                // Item 3 dst (Muncul saat baris/tombol di-expand)
                if ($totalItems > 2) {
                    $htmlDeskripsi .= '<div class="tokabe-desc-extra" style="display: none;">';
                    foreach ($items as $pIdx => $pb) {
                        if ($pIdx >= 2) {
                            $htmlDeskripsi .= '<div class="tokabe-desc-item" title="'.e($pb->deskripsi_item).'">- '.e($pb->deskripsi_item).'</div>';
                        }
                    }
                    $htmlDeskripsi .= '</div>';

                    // Tombol Toggle (+ X item lagi / Sembunyikan)
                    $htmlDeskripsi .= '<div class="tokabe-desc-action-wrap">';
                    $htmlDeskripsi .= '<span class="tokabe-desc-more" role="button" title="Klik untuk melebarkan rincian">+ '.($totalItems - 2).' item lagi</span>';
                    $htmlDeskripsi .= '<span class="tokabe-desc-less" role="button" title="Klik untuk mengecilkan" style="display: none;"><i class="las la-angle-up"></i> Sembunyikan</span>';
                    $htmlDeskripsi .= '</div>';
                }
            }
            $htmlDeskripsi .= '</div>';

            // 8. Col Bahan Material (Bahan Material)
            $hasMaterial = false;
            $materialItems = [];
            if ($inv->penjualanBarang) {
                foreach ($inv->penjualanBarang as $pb) {
                    $rawMatId = $pb->material_id;
                    $matIds = (! empty($rawMatId) && ($rawMatId[0] === '[' || $rawMatId[0] === '{')) ? json_decode($rawMatId, true) : ($rawMatId ? [$rawMatId] : []);
                    if (! is_array($matIds)) {
                        $matIds = [$rawMatId];
                    }

                    $rawMatQty = $pb->material_qty;
                    $matQtys = (! empty($rawMatQty) && ($rawMatQty[0] === '[' || $rawMatQty[0] === '{')) ? json_decode($rawMatQty, true) : ($rawMatQty ? [$rawMatQty] : []);
                    if (! is_array($matQtys)) {
                        $matQtys = [$rawMatQty];
                    }

                    $rawMatPanjang = $pb->material_panjang;
                    $matPanjangs = (! empty($rawMatPanjang) && ($rawMatPanjang[0] === '[' || $rawMatPanjang[0] === '{')) ? json_decode($rawMatPanjang, true) : ($rawMatPanjang ? [$rawMatPanjang] : []);
                    if (! is_array($matPanjangs)) {
                        $matPanjangs = [$rawMatPanjang];
                    }

                    $rawMatLebar = $pb->material_lebar;
                    $matLebars = (! empty($rawMatLebar) && ($rawMatLebar[0] === '[' || $rawMatLebar[0] === '{')) ? json_decode($rawMatLebar, true) : ($rawMatLebar ? [$rawMatLebar] : []);
                    if (! is_array($matLebars)) {
                        $matLebars = [$rawMatLebar];
                    }

                    foreach ($matIds as $mIdx => $mId) {
                        $mat = $materialsMap->get($mId);
                        if ($mat) {
                            $hasMaterial = true;
                            $materialItems[] = [
                                'jenis' => $mat->jenis_material,
                                'qty' => $matQtys[$mIdx] ?? 0,
                                'satuan' => $mat->satuan,
                                'panjang' => $matPanjangs[$mIdx] ?? null,
                                'lebar' => $matLebars[$mIdx] ?? null,
                            ];
                        }
                    }
                }
            }

            $totalMaterials = count($materialItems);
            $htmlMaterial = '<div class="tokabe-desc-wrap tokabe-mat-wrap">';
            if (! $hasMaterial) {
                $htmlMaterial .= '<span class="text-muted" style="color: #64748b !important; font-size: 12px;">-</span>';
            } else {
                // Material 1 & 2 (Selalu tampil statis, tidak pernah hilang / berkedip)
                foreach ($materialItems as $mIdx => $mItem) {
                    if ($mIdx < 2) {
                        $dimText = (! empty($mItem['panjang']) && ! empty($mItem['lebar'])) ? ' <span class="text-muted" style="font-size: 11px;">('.e($mItem['panjang']).'&times;'.e($mItem['lebar']).')</span>' : '';
                        $htmlMaterial .= '<div class="tokabe-desc-item" title="'.e($mItem['jenis']).'"><span class="tokabe-mat-name">- '.e($mItem['jenis']).'</span>: <b class="text-info" style="font-weight: 500;">'.e($mItem['qty']).' '.e($mItem['satuan']).'</b>'.$dimText.'</div>';
                    }
                }

                // Material 3 dst (Muncul saat baris/tombol di-expand)
                if ($totalMaterials > 2) {
                    $htmlMaterial .= '<div class="tokabe-desc-extra" style="display: none;">';
                    foreach ($materialItems as $mIdx => $mItem) {
                        if ($mIdx >= 2) {
                            $dimText = (! empty($mItem['panjang']) && ! empty($mItem['lebar'])) ? ' <span class="text-muted" style="font-size: 11px;">('.e($mItem['panjang']).'&times;'.e($mItem['lebar']).')</span>' : '';
                            $htmlMaterial .= '<div class="tokabe-desc-item" title="'.e($mItem['jenis']).'"><span class="tokabe-mat-name">- '.e($mItem['jenis']).'</span>: <b class="text-info" style="font-weight: 500;">'.e($mItem['qty']).' '.e($mItem['satuan']).'</b>'.$dimText.'</div>';
                        }
                    }
                    $htmlMaterial .= '</div>';

                    // Tombol Toggle (+ X material lagi / Sembunyikan)
                    $htmlMaterial .= '<div class="tokabe-desc-action-wrap">';
                    $htmlMaterial .= '<span class="tokabe-desc-more" role="button" title="Klik untuk melebarkan rincian material">+ '.($totalMaterials - 2).' material lagi</span>';
                    $htmlMaterial .= '<span class="tokabe-desc-less" role="button" title="Klik untuk mengecilkan" style="display: none;"><i class="las la-angle-up"></i> Sembunyikan</span>';
                    $htmlMaterial .= '</div>';
                }
            }
            $htmlMaterial .= '</div>';

            // 9. Col Alasan Batal
            if (! empty($inv->alasan_batal) && trim($inv->alasan_batal) !== '-') {
                $htmlAlasan = '<div class="tokabe-alasan-wrap" title="'.e($inv->alasan_batal).'"><span class="tokabe-pill-alasan"><i class="las la-exclamation-circle me-1"></i>'.e(Str::limit($inv->alasan_batal, 35)).'</span></div>';
            } else {
                $htmlAlasan = '<span class="text-muted" style="color: #64748b !important;">-</span>';
            }

            // 10. Col Panjar
            $htmlPanjar = '<span class="tokabe-num">Rp '.number_format($inv->dp ?? 0, 0, ',', '.').'</span>';

            // 11. Col Total (Bold white)
            $htmlTotal = '<span class="tokabe-num-bold">Rp '.number_format($inv->total_pembayaran ?? 0, 0, ',', '.').'</span>';

            // 12. Col Tipe Pembayaran (Pill with dot indicator)
            $jenisBayar = $inv->jenis_pembayaran ?: '-';
            if (stripos($jenisBayar, 'DP') !== false || stripos($jenisBayar, 'Belum') !== false) {
                $htmlTipePembayaran = '<span class="tokabe-pill tokabe-pill-dp"><span class="tokabe-pill-dot">●</span> '.e($jenisBayar).'</span>';
            } elseif (stripos($jenisBayar, 'Transfer') !== false) {
                $htmlTipePembayaran = '<span class="tokabe-pill tokabe-pill-transfer"><span class="tokabe-pill-dot">●</span> '.e($jenisBayar).'</span>';
            } elseif (stripos($jenisBayar, 'Cash') !== false || stripos($jenisBayar, 'Lunas') !== false) {
                $htmlTipePembayaran = '<span class="tokabe-pill tokabe-pill-lunas"><span class="tokabe-pill-dot">●</span> '.e($jenisBayar).'</span>';
            } else {
                $htmlTipePembayaran = '<span class="tokabe-pill tokabe-pill-batal"><span class="tokabe-pill-dot">●</span> '.e($jenisBayar).'</span>';
            }

            // 13. Col Order By
            $orderByVal = trim($inv->order_by ?? '');
            if (! empty($orderByVal) && $orderByVal !== '-') {
                $htmlOrderBy = '<span class="tokabe-pill-orderby"><i class="las la-shopping-cart me-1 text-primary"></i>'.e($orderByVal).'</span>';
            } else {
                $htmlOrderBy = '<span class="text-muted" style="color: #64748b !important;">-</span>';
            }

            // 14. Col Admin
            $htmlAdmin = '<span class="tokabe-admin-text">'.e($inv->user ? $inv->user->nama : 'Tidak Diketahui').'</span>';

            // WhatsApp link for customer
            $no_hp_cust = $inv->no_telepon ?? '';
            $no_hp_cust = preg_replace('/[^0-9]/', '', $no_hp_cust);
            if (substr($no_hp_cust, 0, 1) === '0') {
                $no_hp_cust = '62'.substr($no_hp_cust, 1);
            }

            $link_khusus_customer = URL::temporarySignedRoute(
                'invoice.public_download',
                now()->addDays(7),
                ['id' => $inv->id]
            );

            $totalTagihanWa = (float) ($inv->total_pembayaran ?: $inv->total_harga ?: 0);
            $dpWa = (float) ($inv->dp ?? 0);
            $sisaWa = (float) ($inv->sisa_pembayaran ?? max(0, $totalTagihanWa - $dpWa));

            $pesan_cust = 'Halo Kak *'.($inv->customer ?: 'Pelanggan')."*,\n\n";
            $pesan_cust .= "Berikut kami kirimkan invoice pesanan Anda:\n";
            $pesan_cust .= '• Nomor Invoice : *'.$inv->nomor_invoice."*\n";
            $pesan_cust .= '• Total Tagihan : *Rp '.number_format($totalTagihanWa, 0, ',', '.')."*\n";
            if ($inv->status !== 'Lunas' && $sisaWa > 0) {
                if ($dpWa > 0) {
                    $pesan_cust .= '• DP Terbayar : Rp '.number_format($dpWa, 0, ',', '.')."\n";
                }
                $pesan_cust .= '• Sisa Bayar : *Rp '.number_format($sisaWa, 0, ',', '.')."*\n";
                $pesan_cust .= "• Status : *Belum Lunas*\n\n";
                $pesan_cust .= "Link Lihat / Download Invoice (Berlaku 7 Hari):\n";
                $pesan_cust .= $link_khusus_customer."\n\n";
                $pesan_cust .= "Mohon transfer ke:\n";
                $pesan_cust .= $inv->norek_text."\n\n";
                $pesan_cust .= "Apabila sudah melakukan pembayaran, mohon kirimkan bukti transfernya ya Kak.\n";
                $pesan_cust .= 'Terima kasih — ibekami.id';
            } else {
                $pesan_cust .= "• Status : *Lunas*\n\n";
                $pesan_cust .= "Link Lihat / Download Invoice (Berlaku 7 Hari):\n";
                $pesan_cust .= $link_khusus_customer."\n\n";
                $pesan_cust .= "Terima kasih telah bertransaksi bersama kami.\n";
                $pesan_cust .= 'ibekami.id';
            }

            $waLink = '#';
            $waLink2 = '#';
            $waLinkLunas1 = '#';
            $waLinkLunas2 = '#';
            $waLinkBatal1 = '#';
            $waLinkBatal2 = '#';
            $waLinkDelete1 = '#';
            $waLinkDelete2 = '#';
            if ($isAdmin) {
                $msg = urlencode("Halo, saya ingin meminta approval untuk membuka akses invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n".url("/invoice-approval/{$inv->id}?action=unlock"));
                $msgLunas = urlencode("Halo, saya ingin Request perubahan status pelunasan untuk invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman ubah status pelunasan:\n".url("/invoice-pelunasan/{$inv->id}"));
                $msgBatal = urlencode("Halo Owner, saya meminta persetujuan untuk membatalkan invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon ditinjau dan diproses 🙏\n\nBuka invoice: ".url("/invoice-approval/{$inv->id}?action=batal"));
                $msgDelete = urlencode("Halo Owner, saya meminta persetujuan untuk MENGHAPUS invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon ditinjau dan diproses 🙏\n\nBuka invoice: ".url("/invoice-approval/{$inv->id}?action=delete"));
                $waLink = "https://wa.me/{$waNumber}?text={$msg}";
                $waLink2 = "https://wa.me/{$waNumber2}?text={$msg}";
                $waLinkLunas1 = "https://wa.me/{$waNumberLunas1}?text={$msgLunas}";
                $waLinkLunas2 = "https://wa.me/{$waNumberLunas2}?text={$msgLunas}";
                $waLinkBatal1 = "https://wa.me/{$waNumber}?text={$msgBatal}";
                $waLinkBatal2 = "https://wa.me/{$waNumber2}?text={$msgBatal}";
                $waLinkDelete1 = "https://wa.me/{$waNumber}?text={$msgDelete}";
                $waLinkDelete2 = "https://wa.me/{$waNumber2}?text={$msgDelete}";
            }

            // 12. Col Aksi (Sleek 3-dots button ⋮)
            $waBtnDataAttr = 'data-phone="'.e($no_hp_cust).'" data-customer="'.e($inv->customer ?: 'Pelanggan').'" data-invoice="'.e($inv->nomor_invoice).'" data-message="'.e($pesan_cust).'"';
            $htmlAksi = '<div class="d-inline-flex align-items-center justify-content-center gap-1">';
            $htmlAksi .= '<div class="dropdown text-center tokabe-action-dropdown">';
            $htmlAksi .= '<button class="btn btn-tokabe-action-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Aksi" aria-label="Menu Aksi Invoice">';
            $htmlAksi .= '<i class="las la-ellipsis-v"></i>';
            $htmlAksi .= '</button>';
            $htmlAksi .= '<ul class="dropdown-menu dropdown-menu-end shadow-lg tokabe-action-menu">';

            // Grup 1: Cetak & Dokumen
            $htmlAksi .= '<li><a class="dropdown-item dropdown-item-cetak-asli" href="'.url('cetak/'.$inv->id.'?type=asli').'" target="_blank"><i class="las la-print me-2"></i>Cetak Nota (ASLI)</a></li>';
            $htmlAksi .= '<li><a class="dropdown-item dropdown-item-cetak-copy" href="'.url('cetak/'.$inv->id.'?type=copy').'" target="_blank"><i class="las la-print me-2"></i>Cetak Nota (COPY)</a></li>';
            $htmlAksi .= '<li><a class="dropdown-item dropdown-item-download" href="'.url('view/download/'.$inv->id).'" target="_blank"><i class="las la-file-download me-2"></i>Download Invoice</a></li>';
            $htmlAksi .= '<li><button type="button" class="dropdown-item dropdown-item-wa btn-kirim-wa-cust" '.$waBtnDataAttr.'><i class="lab la-whatsapp me-2"></i>Kirim Invoice (WA)</button></li>';

            // Divider Grup 1 -> Grup 2
            $htmlAksi .= '<li><hr class="dropdown-divider"></li>';

            // Grup 2: Manajemen & Operasional
            if ($isOwner) {
                if ($inv->approval === 'Unlock') {
                    $htmlAksi .= '<li><a class="dropdown-item dropdown-item-unlock" href="'.url('ubah-status-lock/'.$inv->id).'"><i class="las la-lock me-2"></i>Lock Invoice</a></li>';
                } else {
                    $htmlAksi .= '<li><a class="dropdown-item dropdown-item-unlock" href="'.url('ubah-status-unlock/'.$inv->id).'"><i class="las la-lock-open me-2"></i>Unlock Invoice</a></li>';
                }
            }

            if ($isAdmin && $inv->approval !== 'Unlock') {
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-unlock fw-semibold" href="'.$waLink.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Unlock (Owner 1)</a></li>';
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-unlock fw-semibold" href="'.$waLink2.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Unlock (Owner 2)</a></li>';
            }

            $htmlAksi .= '<li><a class="dropdown-item dropdown-item-spk btn-buat-spk" href="#" data-id="'.$inv->id.'" data-bs-toggle="modal" data-bs-target="#buatSpkModal"><i class="las la-clipboard-list me-2"></i>Buat SPK Baru</a></li>';

            if ($isAdmin && $inv->status !== 'Lunas') {
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-lunas fw-semibold" href="'.$waLinkLunas1.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Pelunasan (Owner 1)</a></li>';
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-lunas fw-semibold" href="'.$waLinkLunas2.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Pelunasan (Owner 2)</a></li>';
            }

            $canManage = ! $isAdmin || $inv->approval === 'Unlock';
            if ($canManage) {
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-download" href="'.url('editInvoice/'.$inv->id.'/edit').'"><i class="las la-pen me-2"></i>Edit Invoice</a></li>';
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-cetak-copy btn-update-log" href="#" data-id="'.$inv->id.'" data-bs-toggle="modal" data-bs-target="#updateLogModal"><i class="las la-history me-2"></i>Riwayat Log</a></li>';
            }

            if ($isAdmin) {
                if ($inv->status !== 'Batal') {
                    $htmlAksi .= '<li><a class="dropdown-item dropdown-item-batal fw-semibold" href="'.$waLinkBatal1.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Batal (Owner 1)</a></li>';
                    $htmlAksi .= '<li><a class="dropdown-item dropdown-item-batal fw-semibold" href="'.$waLinkBatal2.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Batal (Owner 2)</a></li>';
                }
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-hapus fw-semibold" href="'.$waLinkDelete1.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Delete (Owner 1)</a></li>';
                $htmlAksi .= '<li><a class="dropdown-item dropdown-item-hapus fw-semibold" href="'.$waLinkDelete2.'" target="_blank"><i class="lab la-whatsapp me-2"></i>Request Delete (Owner 2)</a></li>';
            }

            // Divider Grup 2 -> Grup 3
            if ($canManage && ($inv->status !== 'Batal' || true)) {
                $htmlAksi .= '<li><hr class="dropdown-divider"></li>';
                if ($inv->status !== 'Batal') {
                    $htmlAksi .= '<li><button type="button" class="dropdown-item dropdown-item-batal" onclick="confirmBatal(\''.$inv->id.'\', \''.addslashes(e($inv->nomor_invoice)).'\')"><i class="las la-times-circle me-2"></i>Invoice Batal</button></li>';
                }
                $htmlAksi .= '<li><button type="button" class="dropdown-item dropdown-item-hapus" onclick="confirmHapus(\''.$inv->id.'\', \''.addslashes(e($inv->nomor_invoice)).'\')"><i class="las la-trash me-2"></i>Hapus Invoice</button></li>';
            }
            $htmlAksi .= '</ul></div></div>';

            $data[] = [
                'DT_RowId' => 'row_'.$inv->id,
                'DT_RowAttr' => [
                    'data-jenis-id' => $inv->invoice ?? '',
                    'data-jenis-nama' => $jenisInvoiceNama,
                ],
                0 => $start + $idx + 1,
                1 => $htmlInvoice,
                2 => $htmlPelanggan,
                3 => $htmlTelepon,
                4 => $htmlTgl,
                5 => $htmlStatus,
                6 => $htmlApproval,
                7 => $htmlDeskripsi,
                8 => $htmlMaterial,
                9 => $htmlAlasan,
                10 => $htmlPanjar,
                11 => $htmlTotal,
                12 => $htmlTipePembayaran,
                13 => $htmlOrderBy,
                14 => $htmlAdmin,
                15 => $htmlAksi,
            ];
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function getCardsData(Request $request)
    {
        self::autoLockExpiredInvoices();

        $timeframe = $request->query('timeframe', 'year');
        $mode = $request->query('mode');
        $date = $request->query('date');
        $month = $request->query('month');
        $year = $request->query('year');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        Carbon::setLocale('id');
        $now = Carbon::now(new \DateTimeZone('Asia/Jakarta'));
        $yearNow = $now->year;
        $monthNow = $now->month;

        $query = Penjualan::query();
        $card4Query = Penjualan::query();

        $periodLabel = '';
        $card4MonthName = '';

        if ($timeframe === 'today') {
            $today = $now->toDateString();
            $query->whereDate('tgl_penjualan', $today);
            $periodLabel = 'HARI INI';

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'week') {
            $startOfWeek = $now->copy()->startOfWeek()->format('Y-m-d 00:00:00');
            $endOfWeek = $now->copy()->endOfWeek()->format('Y-m-d 23:59:59');
            $query->whereBetween('tgl_penjualan', [$startOfWeek, $endOfWeek]);
            $periodLabel = 'MINGGU INI';

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'month') {
            $query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $periodLabel = 'BULAN '.strtoupper($now->translatedFormat('F Y'));

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'year') {
            $query->whereYear('tgl_penjualan', $yearNow);
            $periodLabel = 'TAHUN '.$yearNow;

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F'));
        } elseif ($timeframe === 'last_year') {
            $lastYear = $yearNow - 1;
            $query->whereYear('tgl_penjualan', $lastYear);
            $periodLabel = 'TAHUN '.$lastYear;

            $card4Query->whereYear('tgl_penjualan', $lastYear)->whereMonth('tgl_penjualan', 12);
            $card4MonthName = 'DESEMBER '.$lastYear;
        } elseif ($timeframe === 'custom') {
            if ($mode === 'date' && $date) {
                $parsedDate = Carbon::parse($date);
                $query->whereDate('tgl_penjualan', $parsedDate->toDateString());
                $periodLabel = 'TANGGAL '.$parsedDate->format('d/m/Y');

                $card4Query->whereYear('tgl_penjualan', $parsedDate->year)->whereMonth('tgl_penjualan', $parsedDate->month);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F Y'));
            } elseif ($mode === 'month' && $month && $year) {
                $query->whereYear('tgl_penjualan', $year)->whereMonth('tgl_penjualan', $month);
                $parsedDate = Carbon::createFromDate($year, $month, 1);
                $periodLabel = 'BULAN '.strtoupper($parsedDate->translatedFormat('F Y'));

                $card4Query->whereYear('tgl_penjualan', $year)->whereMonth('tgl_penjualan', $month);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F Y'));
            } elseif ($mode === 'year' && $year) {
                $query->whereYear('tgl_penjualan', $year);
                $periodLabel = 'TAHUN '.$year;

                $card4Month = ($year == $yearNow) ? $monthNow : 12;
                $card4Query->whereYear('tgl_penjualan', $year)->whereMonth('tgl_penjualan', $card4Month);
                $parsedDate = Carbon::createFromDate($year, $card4Month, 1);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F').($year != $yearNow ? ' '.$year : ''));
            } elseif ($mode === 'range' && $startDate && $endDate) {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('tgl_penjualan', [$start->format('Y-m-d 00:00:00'), $end->format('Y-m-d 23:59:59')]);
                $periodLabel = $start->format('d/m/Y').' - '.$end->format('d/m/Y');

                $card4Query->whereYear('tgl_penjualan', $end->year)->whereMonth('tgl_penjualan', $end->month);
                $card4MonthName = strtoupper($end->translatedFormat('F Y'));
            }
        }

        // =========================================================================
        // KARTU STATUS PEMBAYARAN SEMUA INVOICE (Total Bersih = selain Batal)
        // =========================================================================
        $queryNonPo = (clone $query)->where('status', '<>', 'Batal');
        $card4QueryNonPo = (clone $card4Query)->where('status', '<>', 'Batal');

        // Kartu 1: Total invoice bersih (tidak termasuk Batal)
        $totalNominalNonPo = (float) ((clone $queryNonPo)->selectRaw('COALESCE(SUM(COALESCE(total_pembayaran, 0)), 0) as total')->value('total') ?? 0);
        $jlhInvoiceNonPo = (clone $queryNonPo)->count();
        $valCard1 = number_format($totalNominalNonPo, 0, ',', '.');

        // Kartu 2: Invoice terbayar = total_pembayaran (Lunas) + dp (Belum Lunas)
        $dataLunasNonPo = (clone $queryNonPo)->where('status', 'Lunas');
        $dataBlmLunasNonPo = (clone $queryNonPo)->where('status', 'Belum Lunas');
        $totLunasNonPo = (float) ((clone $dataLunasNonPo)->selectRaw('COALESCE(SUM(COALESCE(total_pembayaran, 0)), 0) as total')->value('total') ?? 0);
        $totDpNonPo = (float) ((clone $dataBlmLunasNonPo)->selectRaw('COALESCE(SUM(COALESCE(dp, 0)), 0) as total')->value('total') ?? 0);
        $lunasNonPo = (clone $dataLunasNonPo)->count();
        $totalLunasThnVal = $totLunasNonPo + $totDpNonPo;
        $valCard2 = number_format($totalLunasThnVal, 0, ',', '.');

        // Kartu 3: Belum Terbayar Periode = sisa_pembayaran (Belum Lunas)
        $belumLunasNonPo = (clone $dataBlmLunasNonPo)->count();
        $totalBBNonPo = (float) ((clone $dataBlmLunasNonPo)->selectRaw('COALESCE(SUM(COALESCE(sisa_pembayaran, 0)), 0) as total')->value('total') ?? 0);
        $valCard3 = number_format($totalBBNonPo, 0, ',', '.');

        // Kartu 4: Belum Terbayar Bulan = sisa_pembayaran (Belum Lunas)
        $dataBlmLunasMonthNonPo = (clone $card4QueryNonPo)->where('status', 'Belum Lunas');
        $belumLunasMonthNonPo = (clone $dataBlmLunasMonthNonPo)->count();
        $totalBBMonthNonPo = (float) ((clone $dataBlmLunasMonthNonPo)->selectRaw('COALESCE(SUM(COALESCE(sisa_pembayaran, 0)), 0) as total')->value('total') ?? 0);
        $valCard4 = number_format($totalBBMonthNonPo, 0, ',', '.');

        // =========================================================================
        // CARD PO (Purchase Order - jenis_pembayaran == 'PO')
        // =========================================================================
        $queryPo = (clone $query)->where('jenis_pembayaran', 'PO');
        $card4QueryPo = (clone $card4Query)->where('jenis_pembayaran', 'PO');

        // PO Card 1: Jumlah Seluruh PO
        if ($timeframe === 'year' || empty($timeframe)) {
            $totalNominalPo = Penjualan::where('jenis_pembayaran', 'PO')->where('status', '<>', 'Batal')->sum('total_pembayaran');
            $countInvPo = Penjualan::where('jenis_pembayaran', 'PO')->where('status', '<>', 'Batal')->count();
        } else {
            $totalNominalPo = (clone $queryPo)->where('status', '<>', 'Batal')->sum('total_pembayaran');
            $countInvPo = (clone $queryPo)->where('status', '<>', 'Batal')->count();
        }
        $valPo1 = number_format($totalNominalPo, 0, ',', '.');

        // PO Card 2: PO Lunas Periode
        $dataLunasPo = (clone $queryPo)->where('status', 'Lunas');
        $valPo2 = number_format((clone $dataLunasPo)->sum('total_pembayaran'), 0, ',', '.');
        $countPo2 = (clone $dataLunasPo)->count();

        // PO Card 3: PO Belum Lunas Periode
        $dataBlmLunasPo = (clone $queryPo)->where('status', 'Belum Lunas');
        $valPo3 = number_format((clone $dataBlmLunasPo)->sum('total_pembayaran'), 0, ',', '.');
        $countPo3 = (clone $dataBlmLunasPo)->count();

        // PO Card 4: PO Belum Lunas Bulan
        $dataBlmLunasMonthPo = (clone $card4QueryPo)->where('status', 'Belum Lunas');
        $valPo4 = number_format((clone $dataBlmLunasMonthPo)->sum('sisa_pembayaran'), 0, ',', '.');
        $countPo4 = (clone $dataBlmLunasMonthPo)->count();

        // Card 5: Batal
        $dataBatal = (clone $query)->where('status', 'Batal');
        $batal = (clone $dataBatal)->count();
        $totalBatal = (clone $dataBatal)->sum('total_pembayaran');
        $valCard5 = number_format($totalBatal, 0, ',', '.');

        // Pajak PPN & PPh
        $dataPajak = (clone $query)->where('status', '!=', 'Batal')
            ->select('ppn', 'diskon', 'potongan', 'total_pembayaran', 'total_harga')
            ->get();
        $ppnTotal = 0;
        $ppnTotalCount = 0;
        $ppn01 = 0;
        $ppn01Count = 0;
        $ppn02 = 0;
        $ppn02Count = 0;
        $ppn03 = 0;
        $ppn03Count = 0;
        $ppn04 = 0;
        $ppn04Count = 0;
        $pphTotal = 0;
        $pphTotalCount = 0;

        foreach ($dataPajak as $inv) {
            $hasPpn = ! empty($inv->ppn) && (float) $inv->ppn > 0;
            $hasDiskon = ! empty($inv->diskon) && (float) $inv->diskon > 0;
            $hasPotongan = ! empty($inv->potongan) && (float) $inv->potongan > 0;
            $nominalPpn = 0;

            if ($hasPpn) {
                $nominalPpn = ($inv->ppn / 100) * ($inv->total_harga ?? 0);
            } elseif (! $hasDiskon && ! $hasPotongan && $inv->total_pembayaran > $inv->total_harga && $inv->total_harga > 0) {
                $nominalPpn = $inv->total_pembayaran - $inv->total_harga;
                $hasPpn = true;
            }

            if ($hasPpn && $nominalPpn > 0) {
                $ppnTotal += $nominalPpn;
                $ppnTotalCount++;

                $kode = $inv->kode_ppn ?? '01';
                if ($kode == '01') {
                    $ppn01 += $nominalPpn;
                    $ppn01Count++;
                } elseif ($kode == '02') {
                    $ppn02 += $nominalPpn;
                    $ppn02Count++;
                } elseif ($kode == '03') {
                    $ppn03 += $nominalPpn;
                    $ppn03Count++;
                } elseif ($kode == '04') {
                    $ppn04 += $nominalPpn;
                    $ppn04Count++;
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'periodLabel' => $periodLabel,
            'card4MonthName' => $card4MonthName,
            'card1' => ['nominal' => $valCard1, 'count' => $jlhInvoiceNonPo],
            'card2' => ['nominal' => $valCard2, 'count' => $lunasNonPo],
            'card3' => ['nominal' => $valCard3, 'count' => $belumLunasNonPo],
            'card4' => ['nominal' => $valCard4, 'count' => $belumLunasMonthNonPo],
            'cardPo1' => ['nominal' => $valPo1, 'count' => $countInvPo],
            'cardPo2' => ['nominal' => $valPo2, 'count' => $countPo2],
            'cardPo3' => ['nominal' => $valPo3, 'count' => $countPo3],
            'cardPo4' => ['nominal' => $valPo4, 'count' => $countPo4],
            'card5' => ['nominal' => $valCard5, 'count' => $batal],
            'card6' => ['nominal' => number_format($ppnTotal, 0, ',', '.'), 'count' => $ppnTotalCount],
            'card7' => ['nominal' => number_format($pphTotal, 0, ',', '.'), 'count' => $pphTotalCount],
            'card8' => ['nominal' => number_format($ppn01, 0, ',', '.'), 'count' => $ppn01Count],
            'card9' => ['nominal' => number_format($ppn02, 0, ',', '.'), 'count' => $ppn02Count],
            'card10' => ['nominal' => number_format($ppn03, 0, ',', '.'), 'count' => $ppn03Count],
            'card11' => ['nominal' => number_format($ppn04, 0, ',', '.'), 'count' => $ppn04Count],
        ]);
    }

    // Selected Invoice Code
    public function getInvoiceByOption($selectedOption)
    {
        // Retrieve the invoice based on the selected option
        $invoice = Invoice::where('nama_invoice', $selectedOption)->first();

        // Return the invoice or appropriate response
        if ($invoice) {
            return response()->json([
                'kode_invoice' => $invoice->kode_invoice,
                'tipe_harga' => $invoice->tipe_harga ?? 'dengan_harga',
            ]);
        } else {
            return response()->json(['error' => 'Invoice not found'], 404);
        }
    }

    public function editInvoice($id)
    {
        self::autoLockExpiredInvoices();

        $inv = Penjualan::find($id);
        if (! $inv) {
            Alert::error('Invoice tidak ditemukan');

            return redirect()->route('daftar_invoice');
        }

        if (!auth()->user()->isPemilikOrDev() && $inv->approval !== 'Unlock') {
            Alert::error('Akses Terkunci', 'Akses edit invoice #'.$inv->nomor_invoice.' dalam kondisi terkunci (Lock) atau batas waktu unlock 30 menit telah habis. Silakan minta persetujuan ke Pemilik.');

            return redirect()->route('daftar_invoice');
        }
        $invoice = Invoice::find($inv->invoice);
        $admin_now = User::find($inv->admin);
        $admin = User::where('role', 'Admin')->get();
        $order = Order::all();
        $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();
        $jenisBarang = Barang::with('kategori_item')->where('is_active', 1)->get();
        $materials = Material::all();

        $jam = substr($inv->tgl_penjualan ?? '', 11, 5);
        $nomor_unik = preg_replace('/[^0-9]/', '', $inv->nomor_invoice ?? '');
        $kode = preg_replace('/[^A-Z]/', '', $inv->nomor_invoice ?? '');
        $perusahaan = $inv->perusahaan;
        $nama_adm = $admin_now ? $admin_now->nama : 'Admin';
        $sales = $inv->nama_sales;
        if (! $perusahaan) {
            $perusahaan = '-';
        }
        if (! $sales) {
            $sales = '-';
        }

        $barangIds = $penjualan_barang->pluck('barang_id')->unique();
        $barangMap = Barang::whereIn('id', $barangIds)->get()->keyBy('id');
        $barang = [];
        foreach ($penjualan_barang as $item) {
            $b = $barangMap->get($item->barang_id);
            $barang[] = $b ? collect([$b]) : collect([]);
        }

        return view('pages.invoices.edit-invoices', compact('inv', 'jam', 'nomor_unik', 'perusahaan', 'admin', 'order', 'sales', 'materials', 'jenisBarang', 'nama_adm', 'barang', 'invoice', 'kode', 'penjualan_barang'));
    }

    private function restoreInvoiceStock(Penjualan $invoice): void
    {
        foreach ($invoice->penjualanBarang as $items) {
            // Restore Stok Barang
            $barang = Barang::find($items->barang_id);
            if ($barang) {
                $barang->increment('stok', $items->qty);
            }

            // Restore Stok Material (Support Multi-Material / JSON)
            if (! empty($items->material_id) && ! empty($items->material_qty)) {
                $matIds = json_decode($items->material_id, true);
                $matQtys = json_decode($items->material_qty, true);

                if (is_array($matIds)) {
                    foreach ($matIds as $index => $matId) {
                        $materialObj = Material::find($matId);
                        if ($materialObj) {
                            $materialObj->increment('stok', (float) ($matQtys[$index] ?? 0));
                        }
                    }
                } else {
                    $materialObj = Material::find($items->material_id);
                    if ($materialObj) {
                        $materialObj->increment('stok', (float) $items->material_qty);
                    }
                }
            }
        }
    }

    public function updateInvoice(Request $request, $id)
    {
        self::autoLockExpiredInvoices();

        $penjualan = Penjualan::find($id);
        if (! $penjualan) {
            Alert::error('Invoice tidak ditemukan');

            return redirect()->route('daftar_invoice');
        }

        if (!auth()->user()->isPemilikOrDev() && $penjualan->approval !== 'Unlock') {
            Alert::error('Akses Terkunci', 'Batas waktu unlock 30 menit untuk invoice #'.$penjualan->nomor_invoice.' telah habis dan invoice kembali terkunci. Silakan minta persetujuan ke Pemilik.');

            return redirect()->route('daftar_invoice');
        }

        if (! $request->has('barang_id') || ! is_array($request->barang_id) || count($request->barang_id) === 0) {
            Alert::error('Error', 'Harap masukkan minimal 1 item barang.');

            return redirect()->back()->withInput();
        }

        foreach ($request->barang_id as $key => $value) {
            if (empty($value) || empty($request->deskripsi_item[$key]) || empty($request->qty[$key]) || empty($request->satuan[$key])) {
                Alert::error('Error', 'Harap lengkapi semua kolom item.');

                return redirect()->back()->withInput();
            }
        }

        $nmr_inv = $request->kode.$request->kodeUnik;
        $status = ($request->jns_pem == 'Cash Lunas' || $request->jns_pem == 'Transfer Lunas') ? 'Lunas' : 'Belum Lunas';
        $tgl = trim(explode(' ', $request->tgl_jual)[0]);
        $jam = trim($request->jam ?: date('H:i'));
        if (strlen($jam) === 5) {
            $jam .= ':00';
        }
        $tanggalPenjualan = $tgl.' '.$jam;
        $item = (! empty($request->barang_id)) ? count($request->barang_id) : 0;

        $cleanNominal = function ($val) {
            if ($val === null || $val === '') {
                return 0;
            }
            $digits = preg_replace('/[^0-9]/', '', (string) $val);

            return ! empty($digits) ? intval($digits) : 0;
        };

        $tot_harga = $cleanNominal($request->tot_harga);
        $tot_pem = $cleanNominal($request->tot_pem);
        $dp = $cleanNominal($request->dp);

        if ($request->jns_pem == 'Cash Lunas' || $request->jns_pem == 'Transfer Lunas') {
            $sisa_pemb = 0;
        } else {
            $sisa_pemb = $cleanNominal($request->sisa_pem);
        }

        $lokasiPengerjaan = in_array($request->lokasi_pengerjaan, ['internal', 'vendor', 'custom'], true)
            ? $request->lokasi_pengerjaan
            : ($penjualan->lokasi_pengerjaan ?: 'internal');

        if (($lokasiPengerjaan === 'internal' || $lokasiPengerjaan === 'custom') && ! empty($request->barang_id)) {
            $itemPakaiMaterialMap = is_array($request->item_pakai_material) ? $request->item_pakai_material : [];
            $modeLabel = $lokasiPengerjaan === 'custom' ? 'opsi Dengan Material' : 'pilihan pengerjaan Dengan Material';
            foreach ($request->barang_id as $key => $value) {
                if (empty($value)) {
                    continue;
                }
                if ($lokasiPengerjaan === 'custom' && (string) ($itemPakaiMaterialMap[$key] ?? '0') !== '1') {
                    continue;
                }

                $itemNo = is_numeric($key) ? ($key + 1) : 1;
                $matIdsRow = isset($request->material_id[$key]) && is_array($request->material_id[$key]) ? $request->material_id[$key] : [];
                $hasValidMat = false;
                foreach ($matIdsRow as $matIndex => $matId) {
                    if (! empty($matId)) {
                        $hasValidMat = true;
                        $pVal = floatval($request->material_panjang[$key][$matIndex] ?? 0);
                        $lVal = floatval($request->material_lebar[$key][$matIndex] ?? 0);
                        if ($pVal <= 0 || $lVal <= 0) {
                            Alert::error('Data Belum Lengkap', "Ukuran (Panjang & Lebar) pada item #{$itemNo} wajib diisi lebih dari 0 untuk {$modeLabel}.");

                            return redirect()->back()->withInput();
                        }
                    }
                }
                if (! $hasValidMat) {
                    Alert::error('Data Belum Lengkap', "Material/bahan dan ukuran pada item #{$itemNo} wajib diisi untuk {$modeLabel}.");

                    return redirect()->back()->withInput();
                }
            }
        }

        $norek = $request->norek ?: 'BNI';

        // Pastikan kolom email, layanan, biaya_express, pengantaran, ongkir, & alamat_pengiriman tersedia SEBELUM transaksi DB
        if (
            ! Schema::hasColumn('penjualan', 'email') ||
            ! Schema::hasColumn('penjualan', 'layanan') ||
            ! Schema::hasColumn('penjualan', 'biaya_express') ||
            ! Schema::hasColumn('penjualan', 'pengantaran') ||
            ! Schema::hasColumn('penjualan', 'ongkir') ||
            ! Schema::hasColumn('penjualan', 'alamat_pengiriman')
        ) {
            Schema::table('penjualan', function (Blueprint $table) {
                if (! Schema::hasColumn('penjualan', 'email')) {
                    $table->string('email', 255)->nullable()->after('no_telepon');
                }
                if (! Schema::hasColumn('penjualan', 'layanan')) {
                    $table->string('layanan', 20)->default('Reguler')->after('jenis_pembayaran');
                }
                if (! Schema::hasColumn('penjualan', 'biaya_express')) {
                    $table->bigInteger('biaya_express')->default(0)->after('layanan');
                }
                if (! Schema::hasColumn('penjualan', 'pengantaran')) {
                    $table->string('pengantaran', 30)->default('Ambil di Tempat')->after('biaya_express');
                }
                if (! Schema::hasColumn('penjualan', 'ongkir')) {
                    $table->bigInteger('ongkir')->default(0)->after('pengantaran');
                }
                if (! Schema::hasColumn('penjualan', 'alamat_pengiriman')) {
                    $table->text('alamat_pengiriman')->nullable()->after('ongkir');
                }
            });
        }

        $emailValidator = \Illuminate\Support\Facades\Validator::make(
            $request->only('email'),
            ['email' => 'nullable|email|max:255'],
            [
                'email.email' => 'Format email customer tidak valid.',
                'email.max' => 'Email customer maksimal 255 karakter.',
            ]
        );
        if ($emailValidator->fails()) {
            Alert::error('Format Tidak Valid', $emailValidator->errors()->first());

            return redirect()->back()->withInput();
        }
        $emailCustomer = trim((string) ($request->email ?? ''));
        $emailCustomer = $emailCustomer !== '' ? $emailCustomer : null;

        DB::transaction(function () use ($penjualan, $request, $nmr_inv, $status, $tanggalPenjualan, $item, $dp, $norek, $tot_harga, $tot_pem, $sisa_pemb, $cleanNominal, $id, $lokasiPengerjaan, $emailCustomer) {
            // 1. KEMBALIKAN (RESTORE) STOK BARANG & MATERIAL SEBELUMNYA
            $this->restoreInvoiceStock($penjualan);

            $penjualan->invoice = $request->inv;
            $penjualan->nomor_invoice = $nmr_inv;
            $penjualan->tgl_penjualan = $tanggalPenjualan;
            $penjualan->customer = $request->pelanggan;
            $penjualan->perusahaan = $request->perusahaan;
            $penjualan->no_telepon = $request->tlp;
            $penjualan->email = $emailCustomer;
            $penjualan->admin = $request->adm;
            $adminUser = User::find($request->adm);
            $penjualan->tanda_tangan = ($adminUser && $adminUser->tanda_tangan) ? $adminUser->tanda_tangan : ($request->adm == 8 ? 'ttd_namira.png' : null);
            $penjualan->order_by = $request->order;
            $penjualan->lokasi_pengerjaan = $lokasiPengerjaan;
            $penjualan->nama_sales = $request->sales;
            $penjualan->tgl_selesai = $request->tgl_selesai;
            $penjualan->jumlah_item = $item;
            $penjualan->dp = $dp;
            $layanan = in_array($request->layanan, ['Reguler', 'Express'], true) ? $request->layanan : 'Reguler';
            $biayaExpress = ($layanan === 'Express') ? $cleanNominal($request->biaya_express ?? 0) : 0;
            $pengantaran = in_array($request->pengantaran, ['Ambil di Tempat', 'Dikirim'], true) ? $request->pengantaran : 'Ambil di Tempat';
            $ongkir = ($pengantaran === 'Dikirim') ? $cleanNominal($request->ongkir ?? 0) : 0;
            $alamatPengiriman = ($pengantaran === 'Dikirim') ? trim((string) ($request->alamat_pengiriman ?? '')) : null;
            if ($alamatPengiriman === '') {
                $alamatPengiriman = null;
            }
            $biayaTambahan = $biayaExpress + $ongkir;

            $penjualan->jenis_pembayaran = $request->jns_pem;
            $penjualan->layanan = $layanan;
            $penjualan->biaya_express = $biayaExpress;
            $penjualan->pengantaran = $pengantaran;
            $penjualan->ongkir = $ongkir;
            $penjualan->alamat_pengiriman = $alamatPengiriman;
            $penjualan->no_rek = $norek;
            $penjualan->total_harga = $tot_harga;
            $penjualan->status = $status;

            $jenisPotongan = $request->select_potongan ?? $request->input('select-potongan');
            $rawPotongan = $request->biaya_lain ?? ($request->ptg ?? $request->input('biaya_lain'));
            $nilai_potongan = intval(preg_replace('/[^0-9]/', '', $rawPotongan ?? '0'));

            if ($jenisPotongan == 'PPN') {
                $penjualan->ppn = $nilai_potongan;
                $penjualan->diskon = null;
                $penjualan->potongan = null;
            } elseif ($jenisPotongan == 'Diskon') {
                $penjualan->ppn = null;
                $penjualan->diskon = $nilai_potongan;
                $penjualan->potongan = null;
            } elseif ($jenisPotongan == 'Potongan') {
                $penjualan->ppn = null;
                $penjualan->diskon = null;
                $penjualan->potongan = $nilai_potongan;
            } else {
                $penjualan->ppn = null;
                $penjualan->diskon = null;
                $penjualan->potongan = null;
            }

            // Server-side recalculation guard
            if ($jenisPotongan == 'PPN' && $nilai_potongan > 0) {
                $expectedPem = $tot_harga + round($tot_harga * ($nilai_potongan / 100)) + $biayaTambahan;
                if ($tot_pem <= 0 || abs($tot_pem - $expectedPem) > 5) {
                    $tot_pem = $expectedPem;
                }
            } elseif ($jenisPotongan == 'Diskon' && $nilai_potongan > 0) {
                $expectedPem = max(0, $tot_harga - round($tot_harga * ($nilai_potongan / 100))) + $biayaTambahan;
                if ($tot_pem <= 0 || abs($tot_pem - $expectedPem) > 5) {
                    $tot_pem = $expectedPem;
                }
            } elseif ($jenisPotongan == 'Potongan' && $nilai_potongan > 0) {
                $expectedPem = max(0, $tot_harga - $nilai_potongan) + $biayaTambahan;
                if ($tot_pem <= 0 || abs($tot_pem - $expectedPem) > 5) {
                    $tot_pem = $expectedPem;
                }
            } else {
                $expectedPem = $tot_harga + $biayaTambahan;
                if ($tot_pem <= 0 || abs($tot_pem - $expectedPem) > 5) {
                    $tot_pem = $expectedPem;
                }
            }

            if ($status == 'Lunas') {
                $sisa_pemb = 0;
            } else {
                $sisa_pemb = max(0, $tot_pem - $dp);
            }

            $penjualan->total_pembayaran = $tot_pem;
            $penjualan->sisa_pembayaran = $sisa_pemb;
            $penjualan->save();

            InvoiceUpdateLog::create([
                'invoice_id' => $penjualan->id,

            ]);

            PenjualanBarang::where('penjualan_id', $id)->delete();

            // 2. SIMPAN ITEM BARU DAN POTONG STOK (BARANG & MATERIAL)
            $sumItemTotal = 0;
            $itemPakaiMaterialMap = is_array($request->item_pakai_material) ? $request->item_pakai_material : [];
            foreach ($request->barang_id as $key => $value) {
                $barangObj = Barang::find($value);
                $itemUseMaterial = ($lokasiPengerjaan === 'internal')
                    || ($lokasiPengerjaan === 'custom' && (string) ($itemPakaiMaterialMap[$key] ?? '0') === '1');
                if (! $itemUseMaterial) {
                    $matIds = [];
                    $matQtys = [];
                    $matPanjangs = [];
                    $matLebars = [];
                } else {
                    // Bersihkan array material dari elemen kosong untuk Mencegah Array to String Conversion
                    $matIds = isset($request->material_id[$key]) && is_array($request->material_id[$key]) ? array_filter($request->material_id[$key]) : [];
                    $matQtys = isset($request->material_qty[$key]) && is_array($request->material_qty[$key]) ? array_filter($request->material_qty[$key], 'strlen') : [];
                    $matPanjangs = isset($request->material_panjang[$key]) && is_array($request->material_panjang[$key]) ? array_filter($request->material_panjang[$key], 'strlen') : [];
                    $matLebars = isset($request->material_lebar[$key]) && is_array($request->material_lebar[$key]) ? array_filter($request->material_lebar[$key], 'strlen') : [];
                }

                $item = new PenjualanBarang();
                $item->barang_id = $value;
                $item->penjualan_id = $penjualan->id;
                $item->deskripsi_item = $request->deskripsi_item[$key];
                $item->qty = $request->qty[$key];
                $item->satuan = $request->satuan[$key];
                $item->hargaBarang = $cleanNominal($request->hrg[$key] ?? 0);
                $submitedJumlah = $cleanNominal($request->jlh_hrg[$key] ?? 0);
                $calculatedJumlah = round($item->hargaBarang * (float) ($item->qty ?? 0));
                if ($submitedJumlah <= 0 || ($calculatedJumlah > 0 && abs($submitedJumlah - $calculatedJumlah) > 10)) {
                    $item->jumlah_harga = $calculatedJumlah;
                } else {
                    $item->jumlah_harga = $submitedJumlah;
                }

                // Simpan Material, Qty, P x L sebagai JSON String
                $item->material_id = ! empty($matIds) ? json_encode(array_values($matIds)) : null;
                $item->material_qty = ! empty($matQtys) ? json_encode(array_values($matQtys)) : null;
                $item->material_panjang = ! empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null;
                $item->material_lebar = ! empty($matLebars) ? json_encode(array_values($matLebars)) : null;

                $item->save();
                $sumItemTotal += $item->jumlah_harga;

                // Kurangi Stok Barang
                if ($barangObj) {
                    $barangObj->decrement('stok', $item->qty);
                }

                // Kurangi Stok Material
                if (! empty($matIds)) {
                    foreach (array_values($matIds) as $mIndex => $mId) {
                        $material = Material::find($mId);
                        $mQty = array_values($matQtys)[$mIndex] ?? 0;
                        if ($material) {
                            $material->decrement('stok', $mQty);
                        }
                    }
                }
            }

            // Pastikan total_harga, total_pembayaran, dan sisa_pembayaran selalu sinkron dengan jumlah item aktual
            if ($sumItemTotal > 0 && abs($tot_harga - $sumItemTotal) > 10) {
                $tot_harga = $sumItemTotal;
                $penjualan->total_harga = $tot_harga;

                if ($jenisPotongan == 'PPN' && $nilai_potongan > 0) {
                    $tot_pem = $tot_harga + round($tot_harga * ($nilai_potongan / 100)) + $biayaTambahan;
                } elseif ($jenisPotongan == 'Diskon' && $nilai_potongan > 0) {
                    $tot_pem = max(0, $tot_harga - round($tot_harga * ($nilai_potongan / 100))) + $biayaTambahan;
                } elseif ($jenisPotongan == 'Potongan' && $nilai_potongan > 0) {
                    $tot_pem = max(0, $tot_harga - $nilai_potongan) + $biayaTambahan;
                } else {
                    $tot_pem = $tot_harga + $biayaTambahan;
                }

                $sisa_pemb = ($status == 'Lunas') ? 0 : max(0, $tot_pem - $dp);
                $penjualan->total_pembayaran = $tot_pem;
                $penjualan->sisa_pembayaran = $sisa_pemb;
                $penjualan->save();
            }
        });

        Alert::success('Data Invoice Berhasil diUpdate');

        return redirect('list-invoice');
    }

    public function cetakInvoice(Request $request, $id)
    {
        $type = strtolower($request->query('type', 'asli'));
        if (! in_array($type, ['asli', 'copy'])) {
            $type = 'asli';
        }
        $penjualan = Penjualan::where('id', $id)->first();
        if (! $penjualan) {
            Alert::error('Invoice tidak ditemukan');

            return redirect()->back();
        }
        $invoice = Invoice::where('id', $penjualan->invoice)->first();
        $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();
        $admin_now = User::find($penjualan->admin) ?? User::where('nama', $penjualan->admin)->first();
        // $jenisBarang = Barang::all();
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        $totHargaMod = number_format($penjualan->total_harga ?? 0, 0, ',', '.');
        $sisaBayarMod = $penjualan->status === 'Lunas' ? '0' : number_format($penjualan->sisa_pembayaran ?? 0, 0, ',', '.');
        $admin = $admin_now ? $admin_now->nama : ($penjualan->admin ?: 'Admin');
        $tanggal = $penjualan->tgl_penjualan;
        Carbon::setLocale('id');

        // Ubah format tanggal menjadi tanggal string
        $tanggalString = Carbon::parse($tanggal)->toDateString();

        // Format tanggal yang diinginkan dengan bulan dalam bahasa Indonesia
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

        $norek = $penjualan->norek_text;

        if ($penjualan->dp == null) {
            $dp = 0;
        } else {
            $dp = number_format($penjualan->dp, 0, ',', '.');
        }

        if ($penjualan->diskon != null || $penjualan->potongan != null || $penjualan->ppn != null) {
            if ($penjualan->diskon) {
                // $biayaLain = number_format($penjualan->diskon ? $penjualan->diskon : $penjualan->ppn, 0, ',', '.') . '%';
                $biayaLain = number_format($penjualan->diskon, 0, ',', '.').'%';
            } elseif ($penjualan->ppn) {
                $biayaLain = number_format($penjualan->ppn / 100 * $penjualan->total_harga);

            } else {
                $biayaLain = 'Rp.'.number_format($penjualan->potongan, 0, ',', '.');
            }
        } else {
            $biayaLain = 0;
        }

        $toko = 'Ibekami.id';

        if (Auth::check()) {
            $logAction = isset($type) ? 'print' : 'download';
            $logLabel = isset($type) ? ('Mencetak Invoice #'.$penjualan->nomor_invoice.' ('.strtoupper($type).')') : ('Mengunduh Invoice #'.$penjualan->nomor_invoice);
            ActivityLogger::log(
                'invoice',
                $logAction,
                $logLabel,
                $penjualan,
                null,
                isset($type) ? ['type' => strtoupper($type)] : null,
                'info',
                'Invoice #'.$penjualan->nomor_invoice
            );
        }

        foreach ($penjualan_barang as $item) {
            $barangItem = Barang::where('id', $item->barang_id)->get();
            $barang[] = $barangItem;
            $hargaMod[] = number_format($item->hargaBarang, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }

        return view('pages.invoices.cetak', compact('invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 'jumlahHarga', 'norek', 'totHargaMod', 'dp', 'biayaLain', 'sisaBayarMod', 'formatTanggal', 'admin', 'toko', 'type'));
    }

    public function viewDownloadInvoice($id)
    {
        $penjualan = Penjualan::where('id', $id)->first();
        if (! $penjualan) {
            abort(404, 'Data Invoice tidak ditemukan');
        }
        $invoice = Invoice::where('id', $penjualan->invoice)->first();
        $namaInv = $penjualan->nomor_invoice;
        $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();
        $admin_now = User::find($penjualan->admin) ?? User::where('nama', $penjualan->admin)->first();
        // $jenisBarang = Barang::all();
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        $totHargaMod = number_format($penjualan->total_harga, 0, ',', '.');
        $totalHarga = number_format($penjualan->total_harga, 0, ',', '.');
        $sisaBayarMod = $penjualan->status === 'Lunas' ? '0' : number_format($penjualan->sisa_pembayaran, 0, ',', '.');

        $admin = $admin_now ? $admin_now->nama : ($penjualan->admin ?: 'Admin');
        $tanggal = $penjualan->tgl_penjualan;
        Carbon::setLocale('id');
        $persen = '';

        // Ubah format tanggal menjadi tanggal string
        $tanggalString = Carbon::parse($tanggal)->toDateString();

        // Format tanggal yang diinginkan dengan bulan dalam bahasa Indonesia
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

        $norek = $penjualan->norek_text;

        if ($penjualan->dp == null) {
            $dp = 0;
        } else {
            $dp = number_format($penjualan->dp, 0, ',', '.');
        }

        if ($penjualan->diskon != null || $penjualan->potongan != null || $penjualan->ppn != null) {
            if ($penjualan->diskon) {
                $biayaLain = number_format($penjualan->diskon, 0, ',', '.').'%';
            } elseif ($penjualan->ppn) {
                $biayaLain = number_format($penjualan->ppn / 100 * $penjualan->total_harga);
            } else {
                $biayaLain = 'Rp.'.number_format($penjualan->potongan, 0, ',', '.');
            }
        } else {
            $biayaLain = 0;
        }

        if ($penjualan->diskon) {
            $persen = number_format($penjualan->diskon, 0, ',', '.').'%';
        } elseif ($penjualan->ppn) {
            $persen = number_format($penjualan->ppn, 0, ',', '.').'%';
        }
        foreach ($penjualan_barang as $item) {
            $barangItem = Barang::where('id', $item->barang_id)->get();
            $barang[] = $barangItem;
            $hargaMod[] = number_format($item->hargaBarang, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }
        $toko = 'Ibekami.id';

        if (Auth::check()) {
            $logAction = isset($type) ? 'print' : 'download';
            $logLabel = isset($type) ? ('Mencetak Invoice #'.$penjualan->nomor_invoice.' ('.strtoupper($type).')') : ('Mengunduh Invoice #'.$penjualan->nomor_invoice);
            ActivityLogger::log(
                'invoice',
                $logAction,
                $logLabel,
                $penjualan,
                null,
                isset($type) ? ['type' => strtoupper($type)] : null,
                'info',
                'Invoice #'.$penjualan->nomor_invoice
            );
        }

        return view('pages.invoices.download', compact('invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 'jumlahHarga', 'norek', 'totHargaMod', 'totalHarga', 'dp', 'biayaLain', 'sisaBayarMod', 'formatTanggal', 'admin', 'persen', 'namaInv', 'toko'));
    }

     public function publicDownload(Request $request, $id)
     {
         // 1. CEK KEAMANAN LINK (Signature)
         // Ini memastikan link valid dan belum expired (30 hari)
         if (! $request->hasValidSignature()) {
             abort(403, 'Maaf, Link download ini sudah kadaluarsa atau tidak valid.');
         }

         // 2. LOGIKA DATA (Sama persis dengan viewDownloadInvoice Anda)
         $penjualan = Penjualan::where('id', $id)->first();

         // Cek jika data tidak ditemukan agar tidak error
         if (! $penjualan) {
             abort(404);
         }

         $invoice = Invoice::where('id', $penjualan->invoice)->first();
         $namaInv = $penjualan->nomor_invoice;
         $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();
         $admin_now = User::where('id', $penjualan->admin)->first();

         $barang = [];
         $hargaMod = [];
         $jumlahHarga = [];
         $totHargaMod = number_format($penjualan->total_harga, 0, ',', '.');
         $totalHarga = number_format($penjualan->total_harga, 0, ',', '.');
         $sisaBayarMod = $penjualan->status === 'Lunas' ? '0' : number_format($penjualan->sisa_pembayaran, 0, ',', '.');

         $admin = $admin_now ? $admin_now->nama : 'Admin'; // Antisipasi jika user admin terhapus
         $tanggal = $penjualan->tgl_penjualan;
         Carbon::setLocale('id');
         $persen = '';

         // Ubah format tanggal menjadi tanggal string
         $tanggalString = Carbon::parse($tanggal)->toDateString();

         // Format tanggal yang diinginkan dengan bulan dalam bahasa Indonesia
         $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

         $norek = $penjualan->norek_text;

         if ($penjualan->dp == null) {
             $dp = 0;
         } else {
             $dp = number_format($penjualan->dp, 0, ',', '.');
         }

         if ($penjualan->diskon != null || $penjualan->potongan != null || $penjualan->ppn != null) {
             if ($penjualan->diskon) {
                 $biayaLain = number_format($penjualan->diskon, 0, ',', '.').'%';
             } elseif ($penjualan->ppn) {
                 $biayaLain = number_format($penjualan->ppn / 100 * $penjualan->total_harga);
             } else {
                 $biayaLain = 'Rp.'.number_format($penjualan->potongan, 0, ',', '.');
             }
         } else {
             $biayaLain = 0;
         }

         if ($penjualan->diskon) {
             $persen = number_format($penjualan->diskon, 0, ',', '.').'%';
         } elseif ($penjualan->ppn) {
             $persen = number_format($penjualan->ppn, 0, ',', '.').'%';
         }
         foreach ($penjualan_barang as $item) {
             $barangItem = Barang::where('id', $item->barang_id)->get();
             $barang[] = $barangItem;
             $hargaMod[] = number_format($item->hargaBarang, 0, ',', '.');
             $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
         }

         $toko = 'Ibekami.id';

         if (Auth::check()) {
             $logAction = isset($type) ? 'print' : 'download';
             $logLabel = isset($type) ? ('Mencetak Invoice #'.$penjualan->nomor_invoice.' ('.strtoupper($type).')') : ('Mengunduh Invoice #'.$penjualan->nomor_invoice);
             ActivityLogger::log(
                 'invoice',
                 $logAction,
                 $logLabel,
                 $penjualan,
                 null,
                 isset($type) ? ['type' => strtoupper($type)] : null,
                 'info',
                 'Invoice #'.$penjualan->nomor_invoice
             );
         }

         return view('pages.invoices.public-download-view', compact('invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 'jumlahHarga', 'norek', 'totHargaMod', 'totalHarga', 'dp', 'biayaLain', 'sisaBayarMod', 'formatTanggal', 'admin', 'persen', 'namaInv', 'toko'));
     }

    public function cetakInvoiceBaru(Request $request, $id)
    {
        $type = strtolower($request->query('type', 'asli'));
        if (! in_array($type, ['asli', 'copy'])) {
            $type = 'asli';
        }
        $penjualan = Penjualan::where('id', $id)->first();
        $invoice = Invoice::where('id', $penjualan->invoice)->first();
        $namaInv = $penjualan->nomor_invoice;
        $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();
        $admin_now = User::find($penjualan->admin) ?? User::where('nama', $penjualan->admin)->first();
        // $jenisBarang = Barang::all();
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        $totHargaMod = number_format($penjualan->total_pembayaran, 0, ',', '.');
        $totalHarga = number_format($penjualan->total_harga, 0, ',', '.');
        $sisaBayarMod = $penjualan->status === 'Lunas' ? '0' : number_format($penjualan->sisa_pembayaran, 0, ',', '.');

        $admin = $admin_now ? $admin_now->nama : ($penjualan->admin ?: 'Admin');
        $tanggal = $penjualan->tgl_penjualan;
        Carbon::setLocale('id');
        $persen = '';
        $dp = null;

        // Ubah format tanggal menjadi tanggal string
        $tanggalString = Carbon::parse($tanggal)->toDateString();

        // Format tanggal yang diinginkan dengan bulan dalam bahasa Indonesia
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

        $norek = $penjualan->norek_text;

        if ($penjualan->dp != null) {

            $dp = number_format($penjualan->dp, 0, ',', '.');
        }

        if ($penjualan->diskon != null || $penjualan->potongan != null || $penjualan->ppn != null) {
            if ($penjualan->diskon || $penjualan->ppn) {
                $potongan = ($penjualan->diskon ? $penjualan->diskon : $penjualan->ppn) / 100 * $penjualan->total_harga;
                $biayaLain = 'Rp.'.number_format($potongan, 0, ',', '.');
            } else {
                $biayaLain = 'Rp.'.number_format($penjualan->potongan, 0, ',', '.');
            }
        } else {
            $biayaLain = 0;
        }

        if ($penjualan->diskon) {
            $persen = number_format($penjualan->diskon, 0, ',', '.').'%';
        } elseif ($penjualan->ppn) {
            $persen = number_format($penjualan->ppn, 0, ',', '.').'%';
        }
        foreach ($penjualan_barang as $item) {
            $barangItem = Barang::where('id', $item->barang_id)->get();
            $barang[] = $barangItem;
            $hargaMod[] = number_format($item->hargaBarang, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }
        $toko = 'Ikhtiar Berkah';

        return view('pages.invoices.cetakTerbaru', compact('invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 'jumlahHarga', 'norek', 'totHargaMod', 'totalHarga', 'dp', 'biayaLain', 'sisaBayarMod', 'formatTanggal', 'admin', 'persen', 'namaInv', 'toko', 'type'));
    }

    public function downloadInvoice()
    {
        $pdf = PDF::loadview('pages.invoices.pdf');

        return $pdf->download('invoice-test.pdf');
        // return view('pages.invoices.pdf');
    }

    public function statusBatal($id)
    {
        $inv = Penjualan::find($id);
        if (! $inv) {
            Alert::error('Data tidak ditemukan');

            return redirect()->route('daftar_invoice');
        }

        DB::transaction(function () use ($inv) {
            if ($inv->status !== 'Batal') {
                $this->restoreInvoiceStock($inv);
            }
            $inv->status = 'Batal';
            $inv->save();

            InvoiceUpdateLog::create([
                'invoice_id' => $inv->id,
            ]);
        });

        Alert::warning('Invoice Dibatalkan', 'Invoice #'.$inv->nomor_invoice.' berhasil dibatalkan dan stok dikembalikan.');

        return redirect()->route('daftar_invoice')->with('success', 'Invoice berhasil dibatalkan dan stok dikembalikan.');
    }

    public function statusLunas($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');

            return redirect('/profile');
        }

        $inv = Penjualan::find($id);
        if (! $inv) {
            Alert::error('Data tidak ditemukan');

            return redirect()->back();
        }
        $oldStatus = $inv->status;
        $oldSisa = $inv->sisa_pembayaran;
        ActivityLogger::withoutModelLogging(function () use ($inv) {
            $inv->status = 'Lunas';
            $inv->sisa_pembayaran = 0;
            if (empty($inv->tanda_tangan) && $inv->admin) {
                $creatorAdmin = User::find($inv->admin);
                if ($creatorAdmin && $creatorAdmin->tanda_tangan) {
                    $inv->tanda_tangan = $creatorAdmin->tanda_tangan;
                } elseif ($inv->admin == 8) {
                    $inv->tanda_tangan = 'ttd_namira.png';
                }
            }
            $inv->save();
        });
        InvoiceUpdateLog::create([
            'invoice_id' => $inv->id,
        ]);
        ActivityLogger::log(
            'invoice',
            'mark_lunas',
            "Menandai Invoice #{$inv->nomor_invoice} ({$inv->customer}) sebagai Lunas",
            $inv,
            ['status' => $oldStatus, 'sisa_pembayaran' => $oldSisa],
            ['status' => 'Lunas', 'sisa_pembayaran' => 0],
            'critical',
            'Invoice #'.$inv->nomor_invoice
        );
        Alert::success('Invoice Sudah Lunas');

        return redirect()->back();
    }

    public function unlock($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');

            return redirect('/profile');
        }

        $inv = Penjualan::find($id);
        if (! $inv) {
            Alert::error('Data tidak ditemukan');

            return redirect()->back();
        }
        $oldApproval = $inv->approval;
        ActivityLogger::withoutModelLogging(function () use ($inv) {
            $inv->approval = 'Unlock';
            $inv->approved_at = now();
            $inv->save();
        });
        ActivityLogger::log(
            'invoice',
            'approve_unlock',
            "Menyetujui & membuka kunci (Unlock 30 menit) Invoice #{$inv->nomor_invoice}",
            $inv,
            ['approval' => $oldApproval],
            ['approval' => 'Unlock'],
            'warning',
            'Invoice #'.$inv->nomor_invoice
        );

        Alert::success('Invoice Sudah di-Unlock', 'Akses invoice #'.$inv->nomor_invoice.' berhasil dibuka selama 30 menit. Setelah 30 menit, invoice akan otomatis terkunci kembali.');
        if (request()->headers->get('referer') && str_contains(request()->headers->get('referer'), 'invoice-approval')) {
            return redirect()->route('daftar_invoice');
        }

        return redirect()->back();
    }

    public function lock($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');

            return redirect('/profile');
        }

        $inv = Penjualan::find($id);
        if (! $inv) {
            Alert::error('Data tidak ditemukan');

            return redirect()->back();
        }
        $oldApproval = $inv->approval;
        ActivityLogger::withoutModelLogging(function () use ($inv) {
            $inv->approval = 'Lock';
            $inv->approved_at = null;
            $inv->save();
        });
        ActivityLogger::log(
            'invoice',
            'lock',
            "Mengunci kembali (Lock) Invoice #{$inv->nomor_invoice}",
            $inv,
            ['approval' => $oldApproval],
            ['approval' => 'Lock'],
            'info',
            'Invoice #'.$inv->nomor_invoice
        );

        Alert::success('Invoice Sudah di-Lock');

        return redirect()->back();
    }

    public function approvalPage(Request $request, $id)
    {
        $invoice = Penjualan::where('id', $id)->firstOrFail();
        $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();

        $invoice->formatted_total_pembayaran = number_format($invoice->total_pembayaran, 0, ',', '.');
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        foreach ($penjualan_barang as $item) {
            $barangItem = Barang::where('id', $item->barang_id)->get();
            $barang[] = $barangItem;
            $hargaMod[] = number_format($item->hargaBarang, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }

        $rawAction = strtolower(trim((string) $request->query('action', '')));
        $requestedAction = in_array($rawAction, ['unlock', 'delete', 'batal'], true) ? $rawAction : 'all';

        return view('pages.invoices.approval', compact('invoice', 'penjualan_barang', 'barang', 'hargaMod', 'jumlahHarga', 'requestedAction'));
    }

    public function pelunasanPage($id)
    {
        $invoice = Penjualan::where('id', $id)->firstOrFail();
        $penjualan_barang = PenjualanBarang::where('penjualan_id', $id)->get();
        $invoice->formatted_total_pembayaran = number_format($invoice->total_pembayaran, 0, ',', ',');
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        foreach ($penjualan_barang as $item) {
            $barangItem = Barang::where('id', $item->barang_id)->get();
            $barang[] = $barangItem;
            $hargaMod[] = number_format($item->hargaBarang, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }

        return view('pages.invoices.pelunasan', compact('invoice', 'penjualan_barang', 'barang', 'hargaMod', 'jumlahHarga'));
    }

        public function storeStatusBatal(Request $request, $id)
        {
            self::autoLockExpiredInvoices();

            $invoice = Penjualan::find($id);
            if (! $invoice) {
                Alert::error('Data tidak ditemukan');

                return redirect()->route('daftar_invoice');
            }

            if (!Auth::user()->isPemilikOrDev() && $invoice->approval !== 'Unlock') {
                Alert::error('Akses Terkunci', 'Akses batalkan invoice #'.$invoice->nomor_invoice.' terkunci atau batas waktu unlock 30 menit telah habis. Silakan minta persetujuan ke Pemilik.');

                return redirect()->back();
            }

            $oldStatus = $invoice->status;
            DB::transaction(function () use ($invoice, $request, $oldStatus) {
                if ($invoice->status !== 'Batal') {
                    $this->restoreInvoiceStock($invoice);
                }
                ActivityLogger::withoutModelLogging(function () use ($invoice, $request) {
                    $invoice->status = 'Batal';
                    if ($request->has('alasan_batal') && ! empty($request->alasan_batal)) {
                        $invoice->alasan_batal = $request->alasan_batal; // Simpan alasan dari SweetAlert
                    }
                    $invoice->save();
                });

                InvoiceUpdateLog::create([
                    'invoice_id' => $invoice->id,
                ]);
                ActivityLogger::log(
                    'invoice',
                    'cancel',
                    "Membatalkan Invoice #{$invoice->nomor_invoice}".(! empty($invoice->alasan_batal) ? " (Alasan: {$invoice->alasan_batal})" : ''),
                    $invoice,
                    ['status' => $oldStatus],
                    ['status' => 'Batal', 'alasan_batal' => $invoice->alasan_batal],
                    'critical',
                    'Invoice #'.$invoice->nomor_invoice
                );
            });

            Alert::warning('Invoice Dibatalkan', 'Invoice #'.$invoice->nomor_invoice.' berhasil dibatalkan dan stok dikembalikan.');

            return redirect()->route('daftar_invoice')->with('success', 'Invoice berhasil dibatalkan dan stok dikembalikan.');
        }

    public function destroy(Request $request, $id)
    {
        self::autoLockExpiredInvoices();

        $role = strtolower(Auth::user()->role ?? '');
        if (! in_array($role, ['developer', 'pemilik', 'admin', 'admintkb'])) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik dan Admin yang memiliki hak akses menghapus invoice.');

            return redirect()->back();
        }

        $invoice = Penjualan::find($id);
        if (! $invoice) {
            Alert::error('Gagal', 'Data invoice tidak ditemukan.');

            return redirect()->route('daftar_invoice');
        }

        // IDOR / Hak Akses: Jika Admin, invoice harus berstatus 'Unlock' dari Pemilik
        if (!Auth::user()->isPemilikOrDev() && $invoice->approval !== 'Unlock') {
            Alert::error('Akses Terkunci', 'Akses hapus invoice #'.$invoice->nomor_invoice.' terkunci. Silakan minta persetujuan ke Pemilik terlebih dahulu.');

            return redirect()->back();
        }

        DB::transaction(function () use ($invoice, $request) {
            // 1. Simpan alasan hapus jika ada
            if ($request->filled('alasan_hapus')) {
                $invoice->alasan_hapus = $request->input('alasan_hapus');
                $invoice->save();
            }

            // 2. Hapus SPK terkait beserta file gambar fisiknya jika ada
            $spks = Spk::where('nomor_invoice', $invoice->nomor_invoice)->get();
            foreach ($spks as $spk) {
                if ($spk->gambar && $spk->gambar !== 'noImage.jpg') {
                    $imagePath = public_path('images/spk/').$spk->gambar;
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }
                }
                $spk->delete();
            }

            // 3. Kembalikan stok barang & material hanya jika invoice belum berstatus Batal
            if ($invoice->status !== 'Batal') {
                $this->restoreInvoiceStock($invoice);
            }

            // 4. Catat riwayat log
            InvoiceUpdateLog::create([
                'invoice_id' => $invoice->id,
            ]);
            ActivityLogger::log(
                'invoice',
                'delete',
                "Menghapus Invoice #{$invoice->nomor_invoice} ({$invoice->customer})".($request->filled('alasan_hapus') ? " (Alasan: {$request->input('alasan_hapus')})" : ''),
                $invoice,
                [
                    'nomor_invoice' => $invoice->nomor_invoice,
                    'customer' => $invoice->customer,
                    'total_pembayaran' => $invoice->total_pembayaran,
                    'status' => $invoice->status,
                ],
                ['alasan_hapus' => $request->input('alasan_hapus')],
                'critical',
                'Invoice #'.$invoice->nomor_invoice
            );

            // 5. Soft delete detail barang dan invoice utama
            ActivityLogger::withoutModelLogging(function () use ($invoice) {
                $invoice->penjualanBarang()->delete();
                $invoice->delete();
            });
        });

        Alert::success('Berhasil', 'Invoice #'.$invoice->nomor_invoice.' berhasil dihapus dan stok barang/material telah dikembalikan.');

        return redirect()->route('daftar_invoice')->with('success', 'Invoice berhasil dihapus.');
    }

     public function getUpdateLog($id)
     {
         $penjualan = Penjualan::with('InvoiceUpdateLog')->findOrFail($id);

         $activityLogs = ActivityLog::visibleTo(auth()->user())
             ->where('subject_type', Penjualan::class)
             ->where('subject_id', $penjualan->id)
             ->orderByDesc('created_at')
             ->limit(50)
             ->get()
             ->map(function ($log) {
                 return [
                     'tanggal' => $log->created_at ? $log->created_at->format('d-m-Y H:i') : '-',
                     'user_name' => $log->user_name,
                     'user_role' => $log->user_role,
                     'action' => $log->action,
                     'severity' => $log->severity,
                     'keterangan' => $log->description,
                     'old_values' => $log->old_values,
                     'new_values' => $log->new_values,
                 ];
             })->values();

         if ($activityLogs->isEmpty()) {
             $activityLogs = $penjualan->InvoiceUpdateLog->sortByDesc('created_at')->map(function ($log) {
                 return [
                     'tanggal' => $log->created_at ? $log->created_at->format('d-m-Y H:i') : '-',
                     'user_name' => 'Sistem (Log Lama)',
                     'user_role' => '-',
                     'action' => 'update',
                     'severity' => 'info',
                     'keterangan' => $log->keterangan ?: 'Invoice diperbarui',
                     'old_values' => null,
                     'new_values' => null,
                 ];
             })->values();
         }

         return response()->json([
             'created_at' => $penjualan->created_at ? $penjualan->created_at->format('d-m-Y H:i') : '-',
             'logs' => $activityLogs,
         ]);
     }
}
