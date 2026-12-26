<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokTintaHistory;
use Illuminate\Http\Request;
use App\Models\KategoriBarang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;

class BarangController extends Controller
{
    public function index()
    {
        $allKategori = KategoriBarang::all();
        $kategori = $allKategori->pluck('nama_kategori', 'id');
        $kategori_brg = $allKategori->whereNotIn('id', [7, 5]);

        // Menambahkan filter is_active = 1 dan menghindari query N+1
        $barang = Barang::where('is_active', 1)
            ->select('id', 'jenis_barang', 'kode_barang', 'kategori_id', 'stok', 'satuan', 'harga_modal', 'harga_jual', 'is_material_required', 'created_at', 'updated_at')
            ->get()
            ->map(function ($item) {
                $item->stok = max(0, $item->stok);
                $item->satuan = $item->satuan ?: 'Pcs';
                $item->updated_at = Carbon::parse($item->updated_at)->addHours(7)->format('d F Y H:i:s');
                $item->formattedModal = number_format(intval($item->harga_modal), 0, ',', ',');
                $item->formattedJual = number_format(intval($item->harga_jual), 0, ',', ',');
                return $item;
            })
            ->sortBy(function ($item) use ($kategori) {
                return $kategori[$item->kategori_id] ?? '';
            });

        return view('pages.barang.daftar-barang', [
            'barang' => $barang,
            'kategori' => $kategori,
            'kategoriBrg' => $kategori_brg,
            'allKategori' => $allKategori,
        ]);
    }

    public function create()
    {
        $kategori = KategoriBarang::all();
        return view('pages.barang.tambah-barang', compact('kategori'));
    }

    public function store(Request $request)
    {
        $hargaJual = $request->harga_jual;
        $hargaModal = $request->harga_modal;
        $noComaJual = str_replace(',', '', $hargaJual);
        $noComaModal = str_replace(',', '', $hargaModal);
        $noComaStok = str_replace(',', '', $request->stok);

        Barang::create([
            'kategori_id' => $request->kategori_id,
            'jenis_barang' => $request->jenis_barang,
            'kode_barang' => $request->kode_barang,
            'stok' => $noComaStok,
            'satuan' => $request->input('satuan', 'Pcs') ?: 'Pcs',
            'harga_modal' => $noComaModal,
            'harga_jual' => $noComaJual,
            'is_active' => 1, // Default aktif saat dibuat
        ]);

        Alert::success('Barang Berhasil ditambahkan');
        return redirect('listBarang');
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);
        $barang->delete();
        Alert::success('Barang Berhasil dihapus');
        return redirect('listBarang');
    }

    public function edit($id)
    {
        $barang = Barang::find($id);
        $kategori = KategoriBarang::where('id', $barang->kategori_id)->value('nama_kategori');
        
        if ($barang->stok < 0) {
            $barang->stok = 0;
        }
        return view('pages.barang.update-stok', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        if ($request->stok < 0) {
            Alert::error('Stok tidak boleh dibawah 0');
            return redirect()->back();
        }

        $stok = intval(str_replace(',', '', $request->stok));
        $hargaModal = intval(str_replace(',', '', $request->harga_modal));
        $hargaJual = intval(str_replace(',', '', $request->harga_jual));

        $barang->jenis_barang = $request->jenis;
        $barang->stok = $stok;
        if ($request->filled('satuan')) {
            $barang->satuan = $request->input('satuan');
        }
        $barang->harga_modal = $hargaModal;
        $barang->harga_jual = $hargaJual;
        $barang->update();

        Alert::success('Stok Berhasil di Update');
        return redirect('listBarang');
    }
    
    public function daftarTinta()
    {
        // Menambahkan filter is_active = 1
        $tinta = Barang::where('is_active', 1)
            ->where('kategori_id', 7)
            ->orderByDesc('created_at')
            ->get();

        foreach ($tinta as $ink) {
            $ink->formatted_stock = number_format($ink->stok, 0, ',', ',');
        }
        return view('pages.barang.daftar-tinta', compact('tinta'));
    }

    public function addTinta()
    {
        return view('pages.barang.tambah-tinta');
    }

    public function storeTinta(Request $request)
    {
        $stok = $request->stok;
        $noComaStok = str_replace(',', '', $stok);

        try {
            $tglMasuk = $request->tgl_masuk
                ? (str_contains($request->tgl_masuk, '/')
                    ? Carbon::createFromFormat('d/m/Y', trim($request->tgl_masuk))->format('Y-m-d')
                    : Carbon::parse(trim($request->tgl_masuk))->format('Y-m-d'))
                : Carbon::now()->format('Y-m-d');
        } catch (\Exception $e) {
            $tglMasuk = Carbon::now()->format('Y-m-d');
        }

        $tintaBaru = Barang::create([
            'kategori_id' => $request->kategori,
            'jenis_barang' => $request->nama_tinta,
            'kode_barang' => $request->kode_tinta,
            'stok' => $noComaStok,
            'harga_modal' => $request->harga_modal,
            'harga_jual' => $request->harga_jual,
            'tgl_masuk' => $tglMasuk,
            'is_active' => 1,
        ]);

        $recordedAt = Carbon::parse($tglMasuk)->setTimeFrom(Carbon::now());
        $this->recordTintaHistory($tintaBaru, null, max(0, (int) $noComaStok), 'created', 'Penambahan stok tinta baru', $recordedAt);

        Alert::success('Tinta Berhasil ditambahkan');
        return redirect(route('stokTinta'));
    }

    public function editStokTinta($id)
    {
        $tinta = Barang::find($id);
        if (!$tinta) {
            Alert::error('Error', 'Data tinta tidak ditemukan');
            return redirect(route('stokTinta'));
        }
        if ($tinta->stok < 0) {
            $tinta->stok = 0;
        }
        try {
            $format_tgl = $tinta->tgl_masuk ? Carbon::parse($tinta->tgl_masuk)->format('d/m/Y') : Carbon::now()->format('d/m/Y');
        } catch (\Exception $e) {
            $format_tgl = Carbon::now()->format('d/m/Y');
        }
        return view('pages.barang.edit-tinta', compact('tinta', 'format_tgl'));
    }

    public function updateTinta(Request $request, $id)
    {
        $tinta = Barang::find($id);
        if (!$tinta) {
            Alert::error('Error', 'Data tinta tidak ditemukan');
            return redirect(route('stokTinta'));
        }
        if ($request->stok < 0) {
            Alert::error('Stok tidak boleh di bawah 0');
        }
        $stok = $request->stok;
        $noComaStok = str_replace(',', '', $stok);
        $stokLama = max(0, (int) ($tinta->stok ?? 0));
        $stokBaru = max(0, (int) $noComaStok);

        try {
            $tglMasuk = $request->tgl_masuk
                ? (str_contains($request->tgl_masuk, '/')
                    ? Carbon::createFromFormat('d/m/Y', trim($request->tgl_masuk))->format('Y-m-d')
                    : Carbon::parse(trim($request->tgl_masuk))->format('Y-m-d'))
                : Carbon::now()->format('Y-m-d');
        } catch (\Exception $e) {
            $tglMasuk = Carbon::now()->format('Y-m-d');
        }

        $tinta->update([
            'kategori_id' => $request->kategori,
            'jenis_barang' => $request->nama_tinta,
            'kode_barang' => $request->kode_tinta,
            'stok' => $noComaStok,
            'harga_modal' => $request->harga_modal,
            'harga_jual' => $request->harga_jual,
            'tgl_masuk' => $tglMasuk,
        ]);

        // Simpan data lama & data baru secara permanen ke tabel track record stok_tinta_histories
        // menggunakan tanggal yang dipilih user (bukan tanggal real-time)
        $recordedAt = Carbon::parse($tglMasuk)->setTimeFrom(Carbon::now());
        $this->recordTintaHistory(
            $tinta->fresh(),
            $stokLama,
            $stokBaru,
            'updated',
            'Update stok tinta dari ' . $stokLama . ' menjadi ' . $stokBaru,
            $recordedAt
        );

        Alert::success('Tinta Berhasil diUpdate');
        return redirect(route('stokTinta'));
    }

    public function destroyTinta($id)
    {
        $barang = Barang::find($id);
        if ($barang) {
            $stokLama = max(0, (int) ($barang->stok ?? 0));
            $this->recordTintaHistory($barang, $stokLama, 0, 'deleted', 'Penghapusan data tinta');
            $barang->delete();
        }
        Alert::success('Tinta berhasil dihapus');
        return redirect(route('stokTinta'));
    }

    /**
     * Mencatat riwayat perubahan stok tinta ke tabel permanen stok_tinta_histories
     * agar data lama tidak hilang saat dilakukan update.
     */
    private function recordTintaHistory(Barang $tinta, ?int $stokLama, int $stokBaru, string $action, ?string $keterangan = null, ?Carbon $recordedAt = null): void
    {
        if (!Schema::hasTable('stok_tinta_histories')) {
            return;
        }

        try {
            $user = Auth::user();
            $selisih = $stokLama !== null ? ($stokBaru - $stokLama) : $stokBaru;

            StokTintaHistory::create([
                'barang_id' => $tinta->id,
                'kode_barang' => $tinta->kode_barang,
                'nama_tinta' => $tinta->jenis_barang,
                'stok_lama' => $stokLama,
                'stok_baru' => $stokBaru,
                'selisih' => $selisih,
                'satuan' => $tinta->satuan ?: 'Pcs',
                'harga_modal' => (float) ($tinta->harga_modal ?? 0),
                'harga_jual' => (float) ($tinta->harga_jual ?? 0),
                'action' => $action,
                'keterangan' => $keterangan,
                'user_id' => $user ? $user->id : null,
                'user_name' => $user ? ($user->nama ?? $user->name ?? 'User') : 'Sistem',
                'user_role' => $user ? ($user->role ?? null) : null,
                'created_at' => $recordedAt ?: Carbon::now(),
            ]);
        } catch (\Throwable $e) {
            // Jangan menggagalkan transaksi utama jika pencatatan riwayat bermasalah
        }
    }
    
    public function dataBarang($kategori_id)
    {
        // Menambahkan filter is_active = 1
        $totalPotensiPenjualan = Barang::where('is_active', 1)
            ->where('kategori_id', $kategori_id)
            ->selectRaw('COALESCE(SUM(CASE WHEN stok < 0 THEN 0 ELSE stok END * harga_jual), 0) as total_potensi_penjualan')
            ->selectRaw('COALESCE(SUM(CASE WHEN stok < 0 THEN 0 ELSE stok END), 0) as total_stok')
            ->first();

        return response()->json($totalPotensiPenjualan);
    }

    public function potensiProfit($kategori_id)
    {
        // Menambahkan filter is_active = 1
        $totalPotensiProfit = Barang::where('is_active', 1)
            ->where('kategori_id', $kategori_id)
            ->selectRaw('COALESCE(SUM(CASE WHEN stok < 0 THEN 0 ELSE stok END * (harga_jual - harga_modal)), 0) as total_profit')
            ->first();

        return response()->json($totalPotensiProfit);
    }

    public function toggleMaterial(Request $request, $id)
    {
        try {
            $barang = Barang::find($id);
            if (!$barang) {
                return response()->json(['status' => 'error', 'message' => 'Barang tidak ditemukan'], 404);
            }
            $barang->is_material_required = $request->input('is_material_required', 0);
            $barang->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Status material berhasil diperbarui',
                'is_material_required' => $barang->is_material_required
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}