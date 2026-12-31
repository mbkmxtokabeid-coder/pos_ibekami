<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Models\Barang;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Penjualan;
use App\Models\User;
use App\Models\KategoriBarang;
use App\Models\PenjualanBarang;
use App\Models\Material;
use App\Models\Spk; // Ditambahkan agar bisa mengakses tabel SPK untuk penghapusan otomatis
use Carbon\Carbon;
use DateTimezone;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use App\Models\InvoiceUpdateLog;
use RealRashid\SweetAlert\Facades\Alert;

class PenjualanController extends Controller
{
    public $barang_id;

    public function loadInvoice()
    {
        $materials = \App\Models\Material::where('stok', '>', 0)->get();

        $no_invoice = $this->generateNoInvoice();
        $invoice = Invoice::all();
        $admin = User::where('role', 'Admin')->where('status', 'Aktif')->get();
        $order = Order::all();
        
        $tanggal = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $year = $tanggal->format('Y'); 
        $month = $tanggal->format('m'); 
        $day = $tanggal->format('d');
        $formatJam = $tanggal->format('H:i'); 
        $hariIni = sprintf('%s-%s-%s', $year, $month, $day);
        $hasEmailCol = Schema::hasColumn('penjualan', 'email');
        if (! $hasEmailCol) {
            Schema::table('penjualan', function (Blueprint $table) {
                if (! Schema::hasColumn('penjualan', 'email')) {
                    $table->string('email', 255)->nullable()->after('no_telepon');
                }
            });
        }
        $kontak = Penjualan::select('customer', 'no_telepon', 'perusahaan', 'email')
            ->whereNotNull('customer')
            ->where('customer', '!=', '')
            ->distinct()
            ->get();
         
        $jenisBarang = Barang::with('kategori_item')->where('is_active', 1)->get();
        return view('pages.invoices.invoice', compact('invoice', 'admin', 'order', 'no_invoice', 'jenisBarang', 'hariIni', 'formatJam','kontak','materials'));
    }

    public function generateNoInvoice($tanggal = null)
    {
        try {
            $carbonDate = $tanggal
                ? Carbon::parse($tanggal, 'Asia/Jakarta')
                : Carbon::now('Asia/Jakarta');
        } catch (\Exception $e) {
            $carbonDate = Carbon::now('Asia/Jakarta');
        }

        // Mulai 1 Januari 2027: format YYMM + 5 digit nomor urut (contoh: 270100001)
        // Reset otomatis setiap berganti bulan & tahun tanpa mengubah data historis 2026 ke bawah.
        if ($carbonDate->year >= 2027) {
            $prefix = $carbonDate->format('ym'); // contoh: '2701'

            $existingNumbers = Penjualan::withTrashed()
                ->where('nomor_invoice', 'like', '%' . $prefix . '%')
                ->pluck('nomor_invoice')
                ->toArray();

            $maxSeq = 0;
            $pattern = '/^([A-Za-z]*)' . preg_quote($prefix, '/') . '(\d{5})$/';
            foreach ($existingNumbers as $num) {
                $numStr = trim((string) $num);
                if (preg_match($pattern, $numStr, $matches)) {
                    $seq = intval($matches[2]);
                    if ($seq > $maxSeq) {
                        $maxSeq = $seq;
                    }
                }
            }

            return $prefix . sprintf('%05d', $maxSeq + 1);
        }

        // Format historis tahun 2026 ke bawah (tetap berlanjut, tidak mengubah nomor lama)
        $recentInvoices = Penjualan::withTrashed()
            ->where(function ($q) {
                $q->whereNull('tgl_penjualan')
                  ->orWhereYear('tgl_penjualan', '<', 2027);
            })
            ->orderByDesc('id')
            ->limit(200)
            ->pluck('nomor_invoice')
            ->toArray();

        $invoiceNumbers = array_filter(array_map(function ($num) {
            $digits = preg_replace('/\D/', '', (string) $num);
            // Abaikan nomor format baru (9 digit YYMMNNNNN) agar tidak mencemari urutan 2026
            if (strlen($digits) >= 9) {
                return null;
            }
            return $digits;
        }, $recentInvoices));

        $urutan = empty($invoiceNumbers) ? 1 : intval(max($invoiceNumbers)) + 1;

        return sprintf('%05d', $urutan);
    }

    public function previewNoInvoice(Request $request)
    {
        $tanggal = $request->query('tanggal');
        try {
            $carbonDate = $tanggal
                ? Carbon::parse($tanggal, 'Asia/Jakarta')
                : Carbon::now('Asia/Jakarta');
        } catch (\Exception $e) {
            $carbonDate = Carbon::now('Asia/Jakarta');
        }

        return response()->json([
            'nomor' => $this->generateNoInvoice($carbonDate->format('Y-m-d')),
            'is_format_baru' => $carbonDate->year >= 2027,
        ]);
    }

    public function tambahPenjualan(Request $request)
    {
        // --- 0. VALIDASI KELENGKAPAN INPUT (Semua Input Wajib Diisi) ---
        $invoice = Invoice::where('nama_invoice', $request->inv)->first();
        $isTanpaHarga = ($invoice && $invoice->tipe_harga === 'tanpa_harga');

        $rules = [
            'inv' => 'required',
            'pelanggan' => 'required',
            'tlp' => 'required',
            'email' => 'nullable|email|max:255',
            'adm' => 'required',
            'order' => 'required',
            'tgl_selesai' => 'required',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required',
            'deskripsi_item.*' => 'required',
        ];

        if (!$isTanpaHarga) {
            $rules['jns_pem'] = 'required';
            $rules['hrg.*'] = 'required';
        }

        if ($request->order === 'Sales') {
            $rules['sales'] = 'required';
        }

        $messages = [
            'inv.required' => 'Jenis invoice wajib dipilih.',
            'pelanggan.required' => 'Nama customer wajib diisi.',
            'tlp.required' => 'Nomor telepon wajib diisi.',
            'email.email' => 'Format email customer tidak valid.',
            'email.max' => 'Email customer maksimal 255 karakter.',
            'adm.required' => 'Nama admin wajib dipilih.',
            'order.required' => 'Order dari wajib dipilih.',
            'sales.required' => 'Nama sales wajib diisi ketika Order Dari adalah Sales.',
            'tgl_selesai.required' => 'Target penyelesaian wajib diisi.',
            'jns_pem.required' => 'Jenis pembayaran (Payment Method) wajib dipilih.',
            'barang_id.required' => 'Minimal 1 item barang harus dimasukkan.',
            'barang_id.*.required' => 'Silakan pilih item barang pada setiap baris.',
            'deskripsi_item.*.required' => 'Deskripsi item pada setiap baris wajib diisi.',
            'hrg.*.required' => 'Harga barang pada setiap baris wajib diisi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }
        // DP bersifat opsional (dapat bernilai 0 atau kosong jika belum dibayarkan)

        // --- 1. VALIDASI LOKASI PENGERJAAN & STOK MULTI-MATERIAL ---
        $lokasiPengerjaan = in_array($request->lokasi_pengerjaan, ['internal', 'vendor', 'custom'], true)
            ? $request->lokasi_pengerjaan
            : 'internal';

        if (($lokasiPengerjaan === 'internal' || $lokasiPengerjaan === 'custom') && !empty($request->barang_id)) {
            $itemPakaiMaterialMap = is_array($request->item_pakai_material) ? $request->item_pakai_material : [];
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
                $modeLabel = $lokasiPengerjaan === 'custom' ? 'opsi Dengan Material' : 'pilihan pengerjaan Dengan Material';

                foreach ($matIdsRow as $matIndex => $matId) {
                    if (!empty($matId)) {
                        $hasValidMat = true;
                        $pVal = floatval($request->material_panjang[$key][$matIndex] ?? 0);
                        $lVal = floatval($request->material_lebar[$key][$matIndex] ?? 0);
                        if ($pVal <= 0 || $lVal <= 0) {
                            return response()->json([
                                'status' => 'error',
                                'message' => "Ukuran (Panjang & Lebar) pada item #{$itemNo} wajib diisi lebih dari 0 untuk {$modeLabel}."
                            ], 422);
                        }

                        $material = Material::find($matId);
                        $qtyMat = $request->material_qty[$key][$matIndex] ?? 0;
                        if ($material && $material->stok < $qtyMat) {
                            return response()->json([
                                'status' => 'error',
                                'message' => "Stok material '{$material->jenis_material}' tidak mencukupi. Sisa: {$material->stok}"
                            ], 400);
                        }
                    }
                }

                if (!$hasValidMat) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Material/bahan dan ukuran pada item #{$itemNo} wajib diisi untuk {$modeLabel}."
                    ], 422);
                }
            }
        }
        // --- END VALIDASI ---

        $invoice = Invoice::where('nama_invoice', $request->inv)->first();
        $isTanpaHarga = ($invoice && $invoice->tipe_harga === 'tanpa_harga');
        $tgl = trim(explode(' ', $request->tgl_jual)[0]);
        $jam = trim($request->jam ?: date('H:i'));
        if (strlen($jam) === 5) {
            $jam .= ':00';
        }
        $tanggalPenjualan = $tgl . ' ' . $jam;

        try {
            $tglCarbon = Carbon::parse($tgl, 'Asia/Jakarta');
        } catch (\Exception $e) {
            $tglCarbon = Carbon::now('Asia/Jakarta');
        }

        // Mulai 1 Januari 2027, nomor invoice WAJIB otomatis mengikuti format YYMM + 5 digit (contoh: 270100001)
        if ($tglCarbon->year >= 2027) {
            $nmr_inv = $this->generateNoInvoice($tglCarbon->format('Y-m-d'));
        } else {
            $nmr_inv = $request->kode . $request->kodeUnik;
        }

        $jns_pem = $request->jns_pem;
        if (empty($jns_pem)) {
            $jns_pem = 'Cash Lunas';
        }

        $status = $isTanpaHarga ? 'Lunas' : (($jns_pem == 'Cash Lunas' || $jns_pem == 'Transfer Lunas') ? 'Lunas' : 'Belum Lunas');
        $item = (!empty($request->barang_id)) ? count($request->barang_id) : 0;

        $cleanNominal = function($val) {
            if ($val === null || $val === '') return 0;
            $digits = preg_replace('/[^0-9]/', '', (string)$val);
            return !empty($digits) ? intval($digits) : 0;
        };

        $tot_harga = $cleanNominal($request->tot_harga);
        $layanan = in_array($request->layanan, ['Reguler', 'Express'], true) ? $request->layanan : 'Reguler';
        $biayaExpress = ($layanan === 'Express' && !$isTanpaHarga) ? $cleanNominal($request->biaya_express) : 0;
        $pengantaran = in_array($request->pengantaran, ['Ambil di Tempat', 'Dikirim'], true) ? $request->pengantaran : 'Ambil di Tempat';
        $ongkir = ($pengantaran === 'Dikirim' && !$isTanpaHarga) ? $cleanNominal($request->ongkir) : 0;
        $alamatPengiriman = ($pengantaran === 'Dikirim') ? trim((string) ($request->alamat_pengiriman ?? '')) : null;
        if ($alamatPengiriman === '') {
            $alamatPengiriman = null;
        }

        // Pastikan kolom layanan, biaya_express, pengantaran, ongkir, & alamat_pengiriman tersedia otomatis
        if (
            !Schema::hasColumn('penjualan', 'layanan') ||
            !Schema::hasColumn('penjualan', 'biaya_express') ||
            !Schema::hasColumn('penjualan', 'pengantaran') ||
            !Schema::hasColumn('penjualan', 'ongkir') ||
            !Schema::hasColumn('penjualan', 'alamat_pengiriman')
        ) {
            Schema::table('penjualan', function (Blueprint $table) {
                if (!Schema::hasColumn('penjualan', 'layanan')) {
                    $table->string('layanan', 20)->default('Reguler')->after('jenis_pembayaran');
                }
                if (!Schema::hasColumn('penjualan', 'biaya_express')) {
                    $table->bigInteger('biaya_express')->default(0)->after('layanan');
                }
                if (!Schema::hasColumn('penjualan', 'pengantaran')) {
                    $table->string('pengantaran', 30)->default('Ambil di Tempat')->after('biaya_express');
                }
                if (!Schema::hasColumn('penjualan', 'ongkir')) {
                    $table->bigInteger('ongkir')->default(0)->after('pengantaran');
                }
                if (!Schema::hasColumn('penjualan', 'alamat_pengiriman')) {
                    $table->text('alamat_pengiriman')->nullable()->after('ongkir');
                }
            });
        }

        $tot_pem = $cleanNominal($request->tot_pem);
        if ($tot_pem === 0 && ($tot_harga + $biayaExpress + $ongkir) > 0) {
            $tot_pem = $tot_harga + $biayaExpress + $ongkir;
        }

        $dp = $cleanNominal($request->dp);
        $potongan = $cleanNominal($request->ptg);

        if ($jns_pem == 'Cash Lunas' || $jns_pem == 'Transfer Lunas' || $isTanpaHarga) {
            $sisa_pem = 0;
        } else {
            $sisa_pem = $cleanNominal($request->sisa_pem);
            if ($sisa_pem === 0 && $tot_pem > $dp) {
                $sisa_pem = max(0, $tot_pem - $dp);
            }
        }
        
        $norek = '';
        if (!$request->norek) {
            $norek = 'BNI';
        } else {
            $norek = $request->norek;
        }
        
        $existingPenjualan = Penjualan::where('nomor_invoice', $nmr_inv)
            ->where('customer', $request->pelanggan)
            ->first();

        if (! Schema::hasColumn('penjualan', 'email')) {
            Schema::table('penjualan', function (Blueprint $table) {
                if (! Schema::hasColumn('penjualan', 'email')) {
                    $table->string('email', 255)->nullable()->after('no_telepon');
                }
            });
        }
        $emailCustomer = trim((string) ($request->email ?? ''));
        $emailCustomer = $emailCustomer !== '' ? $emailCustomer : null;

        if ($existingPenjualan) {
            // Data sudah ada, lakukan pembaruan
            $existingPenjualan->tgl_penjualan = $tanggalPenjualan;
            $existingPenjualan->perusahaan = $request->perusahaan;
            $existingPenjualan->no_telepon = $request->tlp;
            $existingPenjualan->email = $emailCustomer;
            $existingPenjualan->admin = $request->adm;
            $adminUser = User::find($request->adm);
            $existingPenjualan->tanda_tangan = ($adminUser && $adminUser->tanda_tangan) ? $adminUser->tanda_tangan : ($request->adm == 8 ? 'ttd_namira.png' : null);
            $existingPenjualan->order_by = $request->order;
            $existingPenjualan->lokasi_pengerjaan = $lokasiPengerjaan;
            $existingPenjualan->nama_sales = $request->sales;
            $existingPenjualan->tgl_selesai = $request->tgl_selesai;
            $existingPenjualan->jumlah_item = $item;
            $existingPenjualan->dp = $dp;
            $existingPenjualan->potongan = $potongan;
            $existingPenjualan->jenis_pembayaran = $jns_pem;
            $existingPenjualan->layanan = $layanan;
            $existingPenjualan->biaya_express = $biayaExpress;
            $existingPenjualan->pengantaran = $pengantaran;
            $existingPenjualan->ongkir = $ongkir;
            $existingPenjualan->alamat_pengiriman = $alamatPengiriman;
            $existingPenjualan->no_rek = $norek;
            $existingPenjualan->total_harga = $tot_harga;
            $existingPenjualan->status = $status;
            $existingPenjualan->diskon = $request->dskn;
            $existingPenjualan->ppn = $request->ppn;
            $existingPenjualan->total_pembayaran = $tot_pem;
            $existingPenjualan->sisa_pembayaran = $sisa_pem;

            $existingPenjualan->save();

            foreach ($request->barang_id as $key => $value) {
                if (empty($value)) {
                    continue;
                }
                $barang = Barang::find($value);
                if (!$barang) {
                    continue;
                }
                $existingPenjualanBarang = PenjualanBarang::where('penjualan_id', $existingPenjualan->id)
                    ->where('barang_id', $barang->id)
                    ->first();

                    // Jika barang non-material (is_material_required == 1), kosongkan material
                    if ($barang && $barang->is_material_required == 1) {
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

                    if ($existingPenjualanBarang) {
                        // Jika sudah ada, perbarui data barang tersebut
                        $existingPenjualanBarang->deskripsi_item = $request->deskripsi_item[$key];
                        $existingPenjualanBarang->qty = $request->qty[$key];
                        $hrg = $cleanNominal($request->hrg[$key] ?? 0);
                        $submitedJumlah = $cleanNominal($request->jlh_hrg[$key] ?? 0);
                        $calcJumlah = round($hrg * (float)($request->qty[$key] ?? 0));
                        $existingPenjualanBarang->satuan = $request->satuan[$key];
                        $existingPenjualanBarang->hargaBarang = $hrg;
                        $existingPenjualanBarang->jumlah_harga = ($submitedJumlah <= 0 || ($calcJumlah > 0 && abs($submitedJumlah - $calcJumlah) > 10)) ? $calcJumlah : $submitedJumlah;
                        
                        // Update data material menggunakan JSON
                        $existingPenjualanBarang->material_id = !empty($matIds) ? json_encode(array_values($matIds)) : null;
                        $existingPenjualanBarang->material_qty = !empty($matQtys) ? json_encode(array_values($matQtys)) : null;
                        $existingPenjualanBarang->material_panjang = !empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null;
                        $existingPenjualanBarang->material_lebar = !empty($matLebars) ? json_encode(array_values($matLebars)) : null;

                        $existingPenjualanBarang->save();
                    } else {
                        // Jika belum ada, buat data baru untuk penjualan_barang
                        $hrg = $cleanNominal($request->hrg[$key] ?? 0);
                        $submitedJumlah = $cleanNominal($request->jlh_hrg[$key] ?? 0);
                        $calcJumlah = round($hrg * (float)($request->qty[$key] ?? 0));
                        $penjualan_brg = [
                            'barang_id' => $barang->id,
                            'penjualan_id' => $existingPenjualan->id,
                            'deskripsi_item' => $request->deskripsi_item[$key],
                            'qty' => $request->qty[$key],
                            'satuan' => $request->satuan[$key],
                            'hargaBarang' => $hrg,
                            'jumlah_harga' => ($submitedJumlah <= 0 || ($calcJumlah > 0 && abs($submitedJumlah - $calcJumlah) > 10)) ? $calcJumlah : $submitedJumlah,
                            
                            // Simpan sebagai JSON
                            'material_id' => !empty($matIds) ? json_encode(array_values($matIds)) : null,
                            'material_qty' => !empty($matQtys) ? json_encode(array_values($matQtys)) : null,
                            'material_panjang' => !empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null,
                            'material_lebar' => !empty($matLebars) ? json_encode(array_values($matLebars)) : null,
                        ];
                        PenjualanBarang::create($penjualan_brg);
                    }

                    if (!$existingPenjualanBarang) {
                        Barang::where('id', $barang->id)->update([
                            'stok' => $barang->stok - $request->qty[$key]
                        ]);

                        // Potong stok multi-material
                        if (!empty($matIds)) {
                            foreach (array_values($matIds) as $mIndex => $mId) {
                                $material = Material::find($mId);
                                $mQty = array_values($matQtys)[$mIndex] ?? 0;
                                if ($material) {
                                    $material->decrement('stok', $mQty);
                                }
                            }
                        }
                    }
            }
        } else {
            // Data belum ada, buat data baru
            $adminUser = User::find($request->adm);
            $sigSnapshot = ($adminUser && $adminUser->tanda_tangan) ? $adminUser->tanda_tangan : ($request->adm == 8 ? 'ttd_namira.png' : null);

            $penjualan = Penjualan::create([
                'invoice' => $invoice->id,
                'nomor_invoice' => $nmr_inv,
                'tgl_penjualan' => $tanggalPenjualan,
                'customer' => $request->pelanggan,
                'perusahaan' => $request->perusahaan,
                'no_telepon' => $request->tlp,
                'email' => $emailCustomer,
                'admin' => $request->adm,
                'tanda_tangan' => $sigSnapshot,
                'order_by' => $request->order,
                'lokasi_pengerjaan' => $lokasiPengerjaan,
                'nama_sales' => $request->sales,
                'tgl_selesai' => $request->tgl_selesai,
                'jumlah_item' => $item,
                'dp' => $dp,
                'potongan' => $potongan,
                'jenis_pembayaran' => $jns_pem,
                'layanan' => $layanan,
                'biaya_express' => $biayaExpress,
                'pengantaran' => $pengantaran,
                'ongkir' => $ongkir,
                'alamat_pengiriman' => $alamatPengiriman,
                'no_rek' => $norek,
                'total_harga' => $tot_harga,
                'status' => $status,
                'diskon' => $request->dskn,
                'ppn' => $request->ppn,
                'total_pembayaran' => $tot_pem,
                'sisa_pembayaran' => $sisa_pem,
            ]);

            foreach ($request->barang_id as $key => $value) {
                if (empty($value)) {
                    continue;
                }
                $barang = Barang::find($value);
                if (!$barang) {
                    continue;
                }
                    
                    // Jika Tanpa Material (atau pada mode Custom item ini diset Tanpa Material), kosongkan material internal
                    $itemPakaiMaterialMap = is_array($request->item_pakai_material) ? $request->item_pakai_material : [];
                    $itemUseMaterial = ($lokasiPengerjaan === 'internal')
                        || ($lokasiPengerjaan === 'custom' && (string) ($itemPakaiMaterialMap[$key] ?? '0') === '1');
                    if (!$itemUseMaterial) {
                        $matIds = [];
                        $matQtys = [];
                        $matPanjangs = [];
                        $matLebars = [];
                    } else {
                        // Bersihkan array material dari elemen kosong
                        $matIds = isset($request->material_id[$key]) && is_array($request->material_id[$key]) ? array_filter($request->material_id[$key]) : [];
                        $matQtys = isset($request->material_qty[$key]) && is_array($request->material_qty[$key]) ? array_filter($request->material_qty[$key], 'strlen') : [];
                        $matPanjangs = isset($request->material_panjang[$key]) && is_array($request->material_panjang[$key]) ? array_filter($request->material_panjang[$key], 'strlen') : [];
                        $matLebars = isset($request->material_lebar[$key]) && is_array($request->material_lebar[$key]) ? array_filter($request->material_lebar[$key], 'strlen') : [];
                    }

                    $hrg = $cleanNominal($request->hrg[$key] ?? 0);
                    $submitedJumlah = $cleanNominal($request->jlh_hrg[$key] ?? 0);
                    $calcJumlah = round($hrg * (float)($request->qty[$key] ?? 0));
                    $penjualan_brg = [
                        'barang_id' => $barang->id,
                        'penjualan_id' => $penjualan->id,
                        'deskripsi_item' => $request->deskripsi_item[$key],
                        'qty' => $request->qty[$key],
                        'satuan' => $request->satuan[$key],
                        'hargaBarang' => $hrg,
                        'jumlah_harga' => ($submitedJumlah <= 0 || ($calcJumlah > 0 && abs($submitedJumlah - $calcJumlah) > 10)) ? $calcJumlah : $submitedJumlah,
                        
                        // Simpan sebagai JSON
                        'material_id' => !empty($matIds) ? json_encode(array_values($matIds)) : null,
                        'material_qty' => !empty($matQtys) ? json_encode(array_values($matQtys)) : null,
                        'material_panjang' => !empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null,
                        'material_lebar' => !empty($matLebars) ? json_encode(array_values($matLebars)) : null,
                    ];
                    PenjualanBarang::create($penjualan_brg);

                    // Update stok barang
                    Barang::where('id', $barang->id)->update([
                        'stok' => $barang->stok - $request->qty[$key]
                    ]);

                    // Update stok multi-material
                    if (!empty($matIds)) {
                        foreach (array_values($matIds) as $mIndex => $mId) {
                            $material = Material::find($mId);
                            $mQty = array_values($matQtys)[$mIndex] ?? 0;
                            if ($material) {
                                $material->decrement('stok', $mQty);
                            }
                        }
                    }
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Data Sudah Berhasil Disimpan']);
    }

    public function getBarangByOption($selectedOption)
    {
        $kataTerakhir = explode(' ', $selectedOption);
        $kataTerakhir = end($kataTerakhir);
        $jenisBarang = collect();

        if ($kataTerakhir != 'Berkah' && $kataTerakhir != 'Pajak') {
            $jenisBarang = Barang::join('kategori_barang', 'barang.kategori_id', '=', 'kategori_barang.id')
                ->select('barang.jenis_barang')
                ->where('kategori_barang.nama_kategori', $kataTerakhir)
                ->pluck('jenis_barang');
        } else {
            $jenisBarang = Barang::pluck('jenis_barang');
        }

        return response()->json($jenisBarang);
    }

    public function destroy(Request $request, $id)
    {
        $role = strtolower(Auth::user()->role ?? '');
        if (!in_array($role, ['developer', 'pemilik', 'admin', 'admintkb'])) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik dan Admin yang memiliki hak akses menghapus invoice.');
            return redirect()->back();
        }

        \App\Http\Controllers\InvoiceController::autoLockExpiredInvoices();

        $penjualan = Penjualan::find($id);
        if (!$penjualan) {
            Alert::error('Data tidak ditemukan');
            return redirect('list-invoice');
        }

        if (!Auth::user()->isPemilikOrDev() && $penjualan->approval !== 'Unlock') {
            Alert::error('Akses Terkunci', 'Akses hapus invoice #' . $penjualan->nomor_invoice . ' terkunci atau batas waktu unlock 30 menit telah habis. Silakan minta persetujuan ke Pemilik terlebih dahulu.');
            return redirect()->back();
        }

        DB::transaction(function () use ($penjualan, $request) {
            if ($request->filled('alasan_hapus')) {
                $penjualan->alasan_hapus = $request->input('alasan_hapus');
                $penjualan->save();
            }

            // --- 1. PROSES HAPUS SPK TERKAIT ---
            $spks = Spk::where('nomor_invoice', $penjualan->nomor_invoice)->get();
            foreach ($spks as $spk) {
                if ($spk->gambar && $spk->gambar !== 'noImage.jpg') {
                    $imagePath = public_path('images/spk/') . $spk->gambar;
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }
                }
                $spk->delete();
            }
            // -----------------------------------

            // Mengembalikan stok barang dan material yang terkait hanya jika belum Batal
            if ($penjualan->status !== 'Batal') {
                $pjBarang = PenjualanBarang::where('penjualan_id', $penjualan->id)->get();
                foreach ($pjBarang as $barang) {
                    $barangObj = Barang::find($barang->barang_id);
                    if ($barangObj) {
                        $barangObj->increment('stok', $barang->qty);
                    }
                    
                    // Mengembalikan stok multi-material
                    if ($barang->material_id && $barang->material_qty) {
                        $matIds = json_decode($barang->material_id, true);
                        $matQtys = json_decode($barang->material_qty, true);

                        if (is_array($matIds)) {
                            foreach ($matIds as $index => $matId) {
                                $materialObj = Material::find($matId);
                                if ($materialObj) {
                                    $materialObj->increment('stok', (float) ($matQtys[$index] ?? 0));
                                }
                            }
                        } else {
                            $materialObj = Material::find($barang->material_id);
                            if ($materialObj) {
                                $materialObj->increment('stok', (float) $barang->material_qty);
                            }
                        }
                    }
                }
            }

            InvoiceUpdateLog::create([
                'invoice_id' => $penjualan->id,
            ]);

            // Menghapus penjualan dan barang penjualan terkait
            $penjualan->penjualanBarang()->delete();
            $penjualan->delete();
        });

        Alert::success('Berhasil', 'Invoice #' . $penjualan->nomor_invoice . ' berhasil dihapus dan stok dikembalikan.');
        return redirect('list-invoice');
    }
}