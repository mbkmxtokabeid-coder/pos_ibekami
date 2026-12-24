<?php

namespace App\Http\Controllers;

use App\Models\Budget;
// use App\Models\KategoriBarang;
use App\Models\Pembelian;
use App\Models\PembelianBarang;
use App\Models\Vendor;
use App\Services\ActivityLogger;
use App\Services\PembelianCsvImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use Ramsey\Uuid\Uuid;
use Carbon\Carbon;

class PembelianController extends Controller
{
    private function adjustBudget($id, $amount): void
    {
        if ($id && $amount != 0) {
            $budget = Budget::lockForUpdate()->find($id);
            if ($budget) {
                $budget->anggaran += $amount;
                $budget->save();
            }
        }
    }

    private function adjustVendor($id, $total, $terbayar, $sisa): void
    {
        if ($id) {
            $vendor = Vendor::lockForUpdate()->find($id);
            if ($vendor) {
                $vendor->total_pembelian += $total;
                $vendor->pembelian_terbayar += $terbayar;
                $vendor->pembelian_sisa += $sisa;
                $vendor->save();
            }
        }
    }

    function index($id)
    {
        // Auto lock riwayat pembelian yang di-unlock lebih dari 6 jam (konsisten dengan sistem invoice)
        Pembelian::where('id_vendor', $id)
            ->where('approval', 'Unlock')
            ->whereNotNull('approved_at')
            ->where('approved_at', '<', now()->subHours(6))
            ->update(['approval' => 'Lock', 'approved_at' => null]);

        $vendor = Vendor::findOrFail($id);

        $pembelian = Pembelian::with(['vendor', 'pembelian_barang'])
            ->where('id_vendor', $id)
            ->latest('tanggal')
            ->get();

        $pembelians = $pembelian;

        $totalTagihan  = (float) $pembelian->sum('jumlah_harga');
        $totalTerbayar = (float) $pembelian->sum('terbayar');
        $totalSisa     = (float) $pembelian->sum('sisa');
        $sisaKas       = (float) Budget::sum('anggaran');

        return view('pages.pembelian.daftar-pembelian', compact(
            'vendor', 'pembelian', 'pembelians', 'totalTagihan', 'totalTerbayar', 'totalSisa', 'sisaKas'
        ));
    }

    function addPembelian($id)
    {
        $uniqueToken = (string) Str::uuid();
        $budgets = Budget::select('id', 'nama_budget', 'anggaran', 'tanggal')->orderBy('nama_budget')->get();
        $anggaran = $budgets;
        $vendor = Vendor::findOrFail($id);
        $vendors = $vendor;
        return view('pages.pembelian.tambah-pembelian', compact('budgets', 'anggaran', 'vendor', 'vendors', 'uniqueToken'));
    }

    function store(Request $request)
    {
        // 1. Sanitasi format angka ribuan
        if ($request->has('terbayar')) {
            $cleanTerbayar = preg_replace('/[^0-9]/', '', (string)$request->terbayar);
            $request->merge(['terbayar' => $cleanTerbayar !== '' ? (int)$cleanTerbayar : 0]);
        }
        if ($request->has('items') && is_array($request->items)) {
            $items = $request->items;
            foreach ($items as $k => $item) {
                if (isset($item['harga_barang'])) {
                    $cleanHarga = preg_replace('/[^0-9]/', '', (string)$item['harga_barang']);
                    $items[$k]['harga_barang'] = $cleanHarga !== '' ? (int)$cleanHarga : 0;
                }
            }
            $request->merge(['items' => $items]);
        }

        $idVendor = $request->id_vendor ?: $request->vendor;
        $request->merge(['id_vendor' => $idVendor]);

        $token = $request->token;
        if ($token) {
            $existToken = Pembelian::where('token', $token)->first();
            if ($existToken) {
                Alert::error('Data Sudah diSubmit');
                return redirect(route('pembelian.list', ['uid' => $idVendor]));
            }
        }

        $request->validate([
            'id_vendor'     => ['required', 'exists:vendor,id'],
            'nomor_inv'     => ['required', 'string', 'max:100'],
            'tanggal'       => ['required', 'date'],
            'tanggal_jto'   => ['nullable', 'date'],
            'anggaran'      => ['required', 'exists:budget,id'],
            'terbayar'      => ['nullable', 'numeric', 'min:0'],
            'status'        => ['required', 'in:Lunas,Belum Lunas,Pending'],
            'items'         => ['required', 'array', 'min:1'],
            'items.*.deskripsi'    => ['required', 'string'],
            'items.*.harga_barang' => ['required', 'numeric', 'min:0'],
            'items.*.qty'          => ['required', 'integer', 'min:1'],
            'items.*.satuan'       => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $idVendor, $token) {
            $subtotal = (int) round(collect($request->items)->sum(function ($item) {
                return (float) ($item['harga_barang'] ?? 0) * (int) ($item['qty'] ?? 0);
            }));

            $ppnPersen = 0;
            $pphPersen = 0;
            $ppnNominal = 0;
            $pphNominal = 0;
            $jumlahHarga = $subtotal;

            $terbayar = $request->status === 'Lunas'
                ? $jumlahHarga
                : min((int) round((float) ($request->terbayar ?? 0)), $jumlahHarga);
            $sisa = $jumlahHarga - $terbayar;

            $tglJto = $request->tanggal_jto ?: $request->tanggal;

            $pembelian = Pembelian::create([
                'id_vendor'     => $idVendor,
                'nomor_inv'     => $request->nomor_inv,
                'jenis_invoice' => 'Tanpa Pajak',
                'ppn_persen'    => $ppnPersen,
                'ppn_nominal'   => $ppnNominal,
                'pph_persen'    => $pphPersen,
                'pph_nominal'   => $pphNominal,
                'tanggal'       => $request->tanggal,
                'tanggal_jto'   => $tglJto,
                'tgl_jto'       => $tglJto,
                'tgl_lunas'     => $request->status === 'Lunas' ? $request->tanggal : null,
                'anggaran'      => $request->anggaran,
                'status'        => $request->status,
                'jumlah_harga'  => $jumlahHarga,
                'terbayar'      => $terbayar,
                'sisa'          => $sisa,
                'token'         => $token ?: (string) Str::uuid(),
                'approval'      => 'Lock',
                'approved_at'   => null,
            ]);

            $this->adjustBudget($request->anggaran, -$terbayar);
            $this->adjustVendor($idVendor, $jumlahHarga, $terbayar, $sisa);

            foreach ($request->items as $item) {
                PembelianBarang::create([
                    'pembelian_id' => $pembelian->id,
                    'deskripsi'    => $item['deskripsi'],
                    'qty'          => (int) $item['qty'],
                    'satuan'       => $item['satuan'] ?? null,
                    'harga_barang' => (int) $item['harga_barang'],
                    'total'        => (int) round((float) $item['harga_barang'] * (int) $item['qty']),
                ]);
            }
        });

        \Illuminate\Support\Facades\Cache::forget('dashboard_page_data_cache');
        Alert::success('Berhasil', 'Pembelian Berhasil ditambahkan');
        return redirect(route('pembelian.list', ['uid' => $idVendor]));
    }
    
    function edit($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $role = Auth::user()->role ?? null;
        if ($role === 'Admin' && $pembelian->approval !== 'Unlock') {
            Alert::error('Gagal', 'Akses edit riwayat pembelian terkunci. Silakan minta persetujuan ke Pemilik terlebih dahulu.');
            return redirect()->back();
        }

        $vendor = Vendor::where('id', $pembelian->id_vendor)->select('nama_vendor')->first();
        $anggaran = Budget::all();
        $anggaranNow = $anggaran->where('id', $pembelian->anggaran)->first();
        $pembelianBrg = PembelianBarang::where('pembelian_id', $id)->get();

        return view('pages.pembelian.edit-pembelian', compact('pembelian', 'anggaran', 'pembelianBrg', 'anggaranNow', 'vendor'));
    }

    function update(Request $request, $id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $role = Auth::user()->role ?? null;
        if ($role === 'Admin' && $pembelian->approval !== 'Unlock') {
            Alert::error('Gagal', 'Akses edit riwayat pembelian terkunci. Silakan minta persetujuan ke Pemilik terlebih dahulu.');
            return redirect()->back();
        }

        // Normalisasi nominal jika masih ada pemisah ribuan (titik/koma)
        $rawItems = $request->input('items', []);
        if (is_array($rawItems)) {
            foreach ($rawItems as $idx => $item) {
                if (isset($item['harga_barang'])) {
                    $rawItems[$idx]['harga_barang'] = str_replace(['.', ','], '', (string) $item['harga_barang']);
                }
            }
        }
        $request->merge([
            'items'    => $rawItems,
            'terbayar' => $request->filled('terbayar')
                ? str_replace(['.', ','], '', (string) $request->input('terbayar'))
                : 0,
        ]);

        $request->validate([
            'nomor_inv'            => ['required', 'string', 'max:100'],
            'tanggal'              => ['required', 'date'],
            'tanggal_jto'          => ['nullable', 'date'],
            'anggaran'             => ['required', 'exists:budget,id'],
            'terbayar'             => ['nullable', 'numeric', 'min:0'],
            'status'               => ['required', 'in:Lunas,Belum Lunas,Pending'],
            'items'                => ['required', 'array', 'min:1'],
            'items.*.deskripsi'    => ['required', 'string'],
            'items.*.harga_barang' => ['required', 'numeric', 'min:0'],
            'items.*.qty'          => ['required', 'integer', 'min:1'],
            'items.*.satuan'       => ['nullable', 'string'],
        ]);

        $jumlahTot = (int) round(collect($request->items)->sum(function ($item) {
            return (float) ($item['harga_barang'] ?? 0) * (int) ($item['qty'] ?? 0);
        }));

        $terbayar = $request->status === 'Lunas'
            ? $jumlahTot
            : min((int) round((float) ($request->terbayar ?? 0)), $jumlahTot);
        $sisa = max(0, $jumlahTot - $terbayar);

        $tglJto = $request->tanggal_jto ?: $request->tanggal;
        $tglLunas = $request->status === 'Lunas'
            ? ($pembelian->tgl_lunas ?: $request->tanggal)
            : null;

        DB::transaction(function () use ($pembelian, $request, $terbayar, $sisa, $jumlahTot, $tglJto, $tglLunas, $id) {
            $oldAnggaranId = $pembelian->anggaran;
            $newAnggaranId = $request->anggaran;
            $oldTerbayar = (float) $pembelian->terbayar;
            $newTerbayar = (float) $terbayar;

            if ($oldAnggaranId !== $newAnggaranId) {
                // Kembalikan dana ke anggaran lama
                $this->adjustBudget($oldAnggaranId, $oldTerbayar);
                // Potong dana dari anggaran baru
                $this->adjustBudget($newAnggaranId, -$newTerbayar);
            } else {
                // Anggaran sama: potong selisih pembayarannya saja
                $selisihAnggaran = $newTerbayar - $oldTerbayar;
                $this->adjustBudget($newAnggaranId, -$selisihAnggaran);
            }

            $selisih_bayar = $terbayar - $pembelian->terbayar;
            $selisih_sisa = $sisa - $pembelian->sisa;
            $selisih_total = $jumlahTot - $pembelian->jumlah_harga;

            $this->adjustVendor($pembelian->id_vendor, $selisih_total, $selisih_bayar, $selisih_sisa);

            $pembelian->update([
                'anggaran'     => $request->anggaran,
                'id_vendor'    => $pembelian->id_vendor,
                'nomor_inv'    => $request->nomor_inv,
                'tanggal'      => $request->tanggal,
                'tanggal_jto'  => $tglJto,
                'tgl_jto'      => $tglJto,
                'tgl_lunas'    => $tglLunas,
                'status'       => $request->status,
                'terbayar'     => $terbayar,
                'sisa'         => $sisa,
                'jumlah_harga' => $jumlahTot,
            ]);

            PembelianBarang::where('pembelian_id', $id)->delete();

            foreach ($request->items as $item) {
                $harga_barang = (int) round((float) ($item['harga_barang'] ?? 0));
                $qty = (int) ($item['qty'] ?? 1);
                $satuan = $item['satuan'] ?? 'Pcs';
                $total = $harga_barang * $qty;

                PembelianBarang::create([
                    'id'           => Uuid::uuid4()->toString(),
                    'pembelian_id' => $pembelian->id,
                    'deskripsi'    => $item['deskripsi'],
                    'satuan'       => $satuan,
                    'harga_barang' => $harga_barang,
                    'qty'          => $qty,
                    'total'        => $total,
                ]);
            }
        });

        \Illuminate\Support\Facades\Cache::forget('dashboard_page_data_cache');
        Alert::success('Berhasil', 'Data Pembelian Berhasil diupdate');
        return redirect(route('pembelian.list', ['uid' => $pembelian->id_vendor]));
    }

    function destroy($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $role = Auth::user()->role ?? null;
        if ($role === 'Admin' && $pembelian->approval !== 'Unlock') {
            Alert::error('Gagal', 'Akses hapus riwayat pembelian terkunci. Silakan minta persetujuan ke Pemilik terlebih dahulu.');
            return redirect()->back();
        }

        DB::transaction(function () use ($pembelian) {
            $this->adjustBudget($pembelian->anggaran, $pembelian->terbayar);
            $this->adjustVendor($pembelian->id_vendor, -$pembelian->jumlah_harga, -$pembelian->terbayar, -$pembelian->sisa);
            $pembelian->barang()->delete();
            $pembelian->delete();
        });

        Alert::success('Berhasil', 'Pembelian Berhasil dihapus');
        return redirect(route('pembelian.list', ['uid' => $pembelian->id_vendor]));
    }

    function lunas($uid)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');
            return redirect('/profile');
        }

        $alreadyLunas = false;

        DB::transaction(function () use ($uid, &$alreadyLunas) {
            $pembelian = Pembelian::lockForUpdate()->findOrFail($uid);
            if ($pembelian->status === 'Lunas') {
                $alreadyLunas = true;
                return;
            }

            $sisa = $pembelian->sisa;

            if ($sisa > 0) {
                $this->adjustBudget($pembelian->anggaran, -$sisa);
                $this->adjustVendor($pembelian->id_vendor, 0, $sisa, -$sisa);
            }

            $pembelian->update([
                'status'    => 'Lunas',
                'terbayar'  => $pembelian->jumlah_harga,
                'sisa'      => 0,
                'tgl_lunas' => now()->toDateString(),
            ]);
        });

        if ($alreadyLunas) {
            Alert::info('Info', 'Pembelian ini sudah berstatus Lunas.');
            return redirect()->back();
        }

        \Illuminate\Support\Facades\Cache::forget('dashboard_page_data_cache');
        Alert::success('Berhasil', 'Pembelian berhasil dilunasi.');
        return redirect()->back();
    }

    public function unlock($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');
            return redirect('/profile');
        }

        $pembelian = Pembelian::find($id);
        if (!$pembelian) {
            Alert::error('Gagal', 'Data pembelian tidak ditemukan.');
            return redirect()->back();
        }

        $pembelian->approval = 'Unlock';
        $pembelian->approved_at = now();
        $pembelian->save();

        Alert::success('Berhasil', 'Akses edit riwayat pembelian #' . $pembelian->nomor_inv . ' berhasil di-Unlock. Admin sekarang dapat mengedit transaksi ini.');
        return redirect()->route('pembelian.list', ['uid' => $pembelian->id_vendor]);
    }

    public function lock($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');
            return redirect('/profile');
        }

        $pembelian = Pembelian::find($id);
        if (!$pembelian) {
            Alert::error('Gagal', 'Data pembelian tidak ditemukan.');
            return redirect()->back();
        }

        $pembelian->approval = 'Lock';
        $pembelian->approved_at = null;
        $pembelian->save();

        Alert::success('Berhasil', 'Riwayat pembelian #' . $pembelian->nomor_inv . ' berhasil di-Lock kembali.');
        return redirect()->back();
    }

    public function approvalPage($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');
            return redirect('/profile');
        }

        $pembelian = Pembelian::with(['vendor', 'barang'])->findOrFail($id);
        return view('pages.pembelian.approval', compact('pembelian'));
    }

    public function pelunasanPage($id)
    {
        if (!auth()->user()->isPemilikOrDev()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang memiliki hak akses ini.');
            return redirect('/profile');
        }

        $pembelian = Pembelian::with(['vendor', 'barang'])->findOrFail($id);
        return view('pages.pembelian.pelunasan', compact('pembelian'));
    }

    /**
     * Download template Excel (.xlsx) dinamis khusus vendor {uid}.
     */
    public function importTemplate($uid, PembelianCsvImportService $service)
    {
        if (!Auth::user() || !Auth::user()->isPemilikOrDev()) {
            abort(403, 'Hanya Pemilik atau Developer yang dapat mengunduh template import Excel.');
        }

        $vendor = Vendor::findOrFail($uid);
        $xlsx = $service->generateTemplateXlsx($vendor);
        $slug = Str::slug($vendor->nama_vendor) ?: 'vendor';
        $filename = 'template-import-pembelian-' . $slug . '-' . now('Asia/Jakarta')->format('Y-m-d') . '.xlsx';

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Tahap 1: Upload & Preview Excel (.xlsx/.xls) / CSV, atau re-validasi hasil edit inline.
     */
    public function importPreview(Request $request, $uid, PembelianCsvImportService $service)
    {
        if (!Auth::user() || !Auth::user()->isPemilikOrDev()) {
            return response()->json(['message' => 'Akses ditolak. Khusus Pemilik atau Developer.'], 403);
        }

        $vendor = Vendor::findOrFail($uid);

        if ($request->filled('edited_rows')) {
            $decoded = json_decode((string) $request->input('edited_rows'), true);
            if (!is_array($decoded)) {
                return response()->json(['message' => 'Format data edit inline tidak valid.'], 422);
            }
            $fileName = (string) $request->input('file_name', 'import-edited.xlsx');
            $sourceType = (string) $request->input('source_type', 'xlsx');
            $records = array_values(array_map(function ($row, $idx) {
                return [
                    '_row_number' => (int) ($row['row_number'] ?? ($idx + 1)),
                    'nomor_inv' => $row['nomor_inv'] ?? '',
                    'tanggal' => $row['tanggal'] ?? '',
                    'tanggal_jto' => ($row['tanggal_jto'] ?? '') === '-' ? '' : ($row['tanggal_jto'] ?? ''),
                    'nama_budget' => $row['nama_budget'] ?? '',
                    'status' => $row['status'] ?? '',
                    'terbayar' => $row['terbayar'] ?? 0,
                    'deskripsi' => $row['deskripsi'] ?? '',
                    'qty' => $row['qty'] ?? '',
                    'satuan' => $row['satuan'] ?? '',
                    'harga_barang' => $row['harga_barang'] ?? 0,
                ];
            }, $decoded, array_keys($decoded)));

            return response()->json($service->validateRecords($records, $vendor, $fileName, $sourceType));
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $uploadedFile = $request->file('file');
        $result = $service->parseAndValidate(
            $uploadedFile->getRealPath(),
            $vendor,
            $uploadedFile->getClientOriginalName()
        );

        return response()->json($result);
    }

    /**
     * Tahap 2: Konfirmasi & Simpan seluruh transaksi Excel/CSV valid (All-or-Nothing).
     * Selalu divalidasi ulang 100% di server (baik dari file maupun hasil edit inline).
     */
    public function importStore(Request $request, $uid, PembelianCsvImportService $service)
    {
        if (!Auth::user() || !Auth::user()->isPemilikOrDev()) {
            return response()->json(['message' => 'Akses ditolak. Khusus Pemilik atau Developer.'], 403);
        }

        $vendor = Vendor::findOrFail($uid);

        if ($request->filled('edited_rows')) {
            $decoded = json_decode((string) $request->input('edited_rows'), true);
            if (!is_array($decoded)) {
                return response()->json(['message' => 'Format data edit inline tidak valid.'], 422);
            }
            $originalName = (string) $request->input('file_name', 'import-edited.xlsx');
            $sourceType = (string) $request->input('source_type', 'xlsx');
            $records = array_values(array_map(function ($row, $idx) {
                return [
                    '_row_number' => (int) ($row['row_number'] ?? ($idx + 1)),
                    'nomor_inv' => $row['nomor_inv'] ?? '',
                    'tanggal' => $row['tanggal'] ?? '',
                    'tanggal_jto' => ($row['tanggal_jto'] ?? '') === '-' ? '' : ($row['tanggal_jto'] ?? ''),
                    'nama_budget' => $row['nama_budget'] ?? '',
                    'status' => $row['status'] ?? '',
                    'terbayar' => $row['terbayar'] ?? 0,
                    'deskripsi' => $row['deskripsi'] ?? '',
                    'qty' => $row['qty'] ?? '',
                    'satuan' => $row['satuan'] ?? '',
                    'harga_barang' => $row['harga_barang'] ?? 0,
                ];
            }, $decoded, array_keys($decoded)));

            $result = $service->validateRecords($records, $vendor, $originalName, $sourceType);
        } else {
            $request->validate([
                'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
            ], [
                'file.required' => 'File Excel/CSV tidak ditemukan. Silakan upload ulang.',
                'file.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv.',
                'file.max' => 'Ukuran file maksimal 5 MB.',
            ]);

            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $result = $service->parseAndValidate($uploadedFile->getRealPath(), $vendor, $originalName);
        }

        if (!$result['can_import']) {
            return response()->json([
                'success' => false,
                'message' => 'Import dibatalkan karena masih ada error atau duplikat pada file CSV.',
                'preview' => $result,
            ], 422);
        }

        $summary = $result['summary'];

        try {
            DB::transaction(function () use ($result, $vendor) {
                $transactions = $result['transactions'];

                // Re-validasi duplikat di dalam transaksi (lock) untuk mencegah race condition
                $nomorList = array_map(fn ($t) => mb_strtolower(trim((string) $t['nomor_inv'])), $transactions);
                $existingNow = Pembelian::where('id_vendor', $vendor->id)
                    ->lockForUpdate()
                    ->pluck('nomor_inv')
                    ->map(fn ($inv) => mb_strtolower(trim((string) $inv)))
                    ->all();

                $conflicted = array_values(array_intersect($nomorList, $existingNow));
                if (!empty($conflicted)) {
                    throw new \RuntimeException('Nomor invoice duplikat terdeteksi saat menyimpan: ' . implode(', ', $conflicted));
                }

                ActivityLogger::withoutModelLogging(function () use ($transactions, $vendor) {
                    foreach ($transactions as $trx) {
                        $tglJto = ($trx['tanggal_jto'] && $trx['tanggal_jto'] !== '-')
                            ? $trx['tanggal_jto']
                            : $trx['tanggal'];

                        $pembelian = Pembelian::create([
                            'id_vendor'     => $vendor->id,
                            'nomor_inv'     => $trx['nomor_inv'],
                            'jenis_invoice' => 'Tanpa Pajak',
                            'ppn_persen'    => 0,
                            'ppn_nominal'   => 0,
                            'pph_persen'    => 0,
                            'pph_nominal'   => 0,
                            'tanggal'       => $trx['tanggal'],
                            'tanggal_jto'   => $tglJto,
                            'tgl_jto'       => $tglJto,
                            'tgl_lunas'     => $trx['status'] === 'Lunas' ? $trx['tanggal'] : null,
                            'anggaran'      => $trx['budget_id'],
                            'status'        => $trx['status'],
                            'jumlah_harga'  => (int) $trx['jumlah_harga'],
                            'terbayar'      => (int) $trx['terbayar'],
                            'sisa'          => (int) $trx['sisa'],
                            'token'         => (string) Str::uuid(),
                            'approval'      => 'Lock',
                            'approved_at'   => null,
                        ]);

                        $this->adjustBudget($trx['budget_id'], -((int) $trx['terbayar']));
                        $this->adjustVendor(
                            $vendor->id,
                            (int) $trx['jumlah_harga'],
                            (int) $trx['terbayar'],
                            (int) $trx['sisa']
                        );

                        foreach ($trx['items'] as $item) {
                            PembelianBarang::create([
                                'pembelian_id' => $pembelian->id,
                                'deskripsi'    => $item['deskripsi'],
                                'qty'          => (int) $item['qty'],
                                'satuan'       => $item['satuan'] ?? null,
                                'harga_barang' => (int) $item['harga_barang'],
                                'total'        => (int) $item['total'],
                            ]);
                        }
                    }
                });
            });
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan import (seluruh transaksi dibatalkan/rollback): ' . $e->getMessage(),
            ], 422);
        }

        Cache::forget('dashboard_page_data_cache');

        $importedInvoices = array_values(array_filter(array_map(
            fn ($t) => trim((string) ($t['nomor_inv'] ?? '')),
            $result['transactions'] ?? []
        )));
        $importLabel = in_array(strtolower(pathinfo($originalName, PATHINFO_EXTENSION)), ['xlsx', 'xls'], true)
            ? 'Excel'
            : 'CSV';
        $invSummaryText = !empty($importedInvoices)
            ? ' [' . implode(', ', array_slice($importedInvoices, 0, 10)) . (count($importedInvoices) > 10 ? ', ...' : '') . ']'
            : '';

        ActivityLogger::log(
            'pembelian',
            'import_csv',
            "Import {$importLabel} pembelian vendor {$vendor->nama_vendor}: {$summary['transactions_count']} transaksi ({$summary['items_count']} item) senilai Rp " . number_format((float) $summary['total_tagihan'], 0, ',', '.') . $invSummaryText,
            $vendor,
            null,
            [
                'file_name' => $originalName,
                'nomor_invoices' => $importedInvoices,
                'transactions_count' => $summary['transactions_count'],
                'items_count' => $summary['items_count'],
                'total_tagihan' => $summary['total_tagihan'],
                'total_terbayar' => $summary['total_terbayar'],
                'total_sisa' => $summary['total_sisa'],
            ],
            'warning',
            $vendor->nama_vendor
        );

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengimport {$summary['transactions_count']} transaksi ({$summary['items_count']} item) dari file {$originalName}.",
            'summary' => $summary,
        ]);
    }
}
