<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangSpb;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Perusahaan;
use App\Models\Spb;
use Carbon\Carbon;
use RealRashid\SweetAlert\Facades\Alert;

class SpbController extends Controller
{
    public function indexSPB()
    {
        $spb = Spb::orderByDesc('created_at')->get();
        // $spb = Spb::with('perusahaan_spb')
        // ->where('nama_spb', $id)
        // ->orderByDesc('created_at')
        // ->get();
        $jumlahspb = Spb::count();

        $jumlahSelesai = Spb::where('status', 'Sudah diantar')->count();
        $jumlahBelumSelesai = Spb::where('status', 'Belum diantar')->count();


        Carbon::setLocale('id');

        $formatTanggal = $spb->map(function ($item) {
            return $item->tanggal_spb_formatted;
        });

        return view('pages.SPB.daftar-spb', compact('spb', 'jumlahspb', 'jumlahSelesai', 'jumlahBelumSelesai', 'formatTanggal'));
    }
    public function tambahSPB()
    {
        $namaPerusahaan = Perusahaan::where('nama_perusahaan', 'like', '%Ibekami%')->get();
        if ($namaPerusahaan->isEmpty()) {
            $namaPerusahaan = Perusahaan::where('id', 1)->get();
        }
        $customer = Penjualan::whereNotNull('customer')
            ->where('customer', '!=', '')
            ->distinct()
            ->orderBy('customer')
            ->pluck('customer');
        $perusahaan = Penjualan::whereNotNull('perusahaan')
            ->where('perusahaan', '!=', '')
            ->distinct()
            ->orderBy('perusahaan')
            ->pluck('perusahaan');
        $barang = KategoriBarang::all();
        return view('pages.SPB.tambah-spb', compact('customer', 'perusahaan', 'barang','namaPerusahaan'));
    }

    public function storeSPB(Request $request)
    {
        $request->validate([
            'namaSpb' => 'nullable',
            'customer' => 'nullable|string|max:191',
            'perusahaan' => 'required',
            'no_telp' => 'required',
            'nama_penandatangan' => 'nullable|string',
            'tanggal_spb' => 'required|date',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required',
            'deskripsi_item' => 'required|array',
            'deskripsi_item.*' => 'required',
            'satuan' => 'required|array',
            'satuan.*' => 'required',
            'qty' => 'required|array',
            'qty.*' => 'required',
        ]);

        $item = (!empty($request->barang_id)) ? count($request->barang_id) : 0;
        $namaPenerima = $request->filled('customer') ? trim((string) $request->customer) : null;
        $defaultSpbId = Perusahaan::where('nama_perusahaan', 'like', '%Ibekami%')->value('id') ?: 1;
        $spb = Spb::create([
            'nama_spb' => $request->filled('namaSpb') ? $request->namaSpb : $defaultSpbId,
            'customer' => $namaPenerima,
            'perusahaan' => $request->perusahaan,
            'nomor_telepon' => $request->no_telp,
            'nama_penandatangan' => $request->nama_penandatangan,
            'tanggal_spb' => $request->tanggal_spb,
            'jumlah_item' => $item,
            'status' => 'Belum diantar',
        ]);

        if (empty($request->barang_id)) {
            Alert::error('error', 'SPB gagal ditambahkan');
            return redirect('tambah-spb');
            // return redirect('tambah-spb')->with('error', 'SPB gagal ditambahkan');
        }

        foreach ($request->barang_id as $key => $value) {
            $kategori_brg = KategoriBarang::find($value);
            $keterangan = (!empty($request->keterangan[$key])) ? $request->keterangan[$key] : '-------------------';




            $brg_spb = [
                'barang_id' => $kategori_brg->id,
                'spb' => $spb->id,
                'deskripsi' => $request->deskripsi_item[$key],
                'satuan' => $request->satuan[$key],
                'qty' => $request->qty[$key],
                'keterangan' => $keterangan,
            ];
            BarangSpb::create($brg_spb);
        }

        Alert::success('Berhasil', 'SPB berhasil ditambahkan');
        return redirect('daftar-spb')->with('success', 'SPB Berhasil Ditambahkan');
    }


    public function cetakSPB($id)
    {
        $spb = Spb::with('perusahaan_spb')->where('id', $id)->first();
        if (!$spb) {
            Alert::error('Gagal', 'Data SPB tidak ditemukan');
            return redirect('daftar-spb');
        }
        $brg_spb = BarangSpb::where('spb', $id)->get();
        $formatTanggal = $spb->tanggal_spb_formatted;

        $perusahaanModel = $spb->perusahaan_spb
            ?: Perusahaan::where('nama_perusahaan', 'like', '%Ibekami%')->first()
            ?: Perusahaan::find(1);

        $alamatToko = trim((string) ($perusahaanModel->alamat_perusahaan ?? ''));
        if ($alamatToko === '') {
            $alamatToko = 'Jl. Setia Budi Komp. Setia Budi Point No. D-10, Kota Medan 20132';
        }

        $waToko = trim((string) ($perusahaanModel->no_hp ?? ''));
        if ($waToko === '') {
            $waToko = '0817 0769 999';
        }

        $kotaToko = 'Medan';
        if (preg_match('/\bKota\s+([A-Za-z]+(?:\s+[A-Za-z]+)?)/i', $alamatToko, $mKota)) {
            $kotaToko = trim($mKota[1]);
        }

        $storeInfo = [
            'nama' => trim((string) ($perusahaanModel->nama_perusahaan ?? 'IBEKAMI.ID')),
            'alamat' => $alamatToko,
            'whatsapp' => $waToko,
            'kota' => $kotaToko,
        ];

        $barangs = [];
        foreach ($brg_spb as $barang) {
            $kategoriBrg = KategoriBarang::where('id', $barang->barang_id)->get();
            $barangs[] = $kategoriBrg;
        }
        return view('pages.SPB.cetak', compact('spb', 'brg_spb', 'barangs', 'formatTanggal', 'storeInfo'));
    }

    public function updateTanggalSPB(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_spb' => 'required|date',
        ]);

        $spb = Spb::find($id);
        if (!$spb) {
            return response()->json(['status' => 'error', 'message' => 'Data SPB tidak ditemukan'], 404);
        }

        $spb->tanggal_spb = $validated['tanggal_spb'];
        $spb->save();

        return response()->json([
            'status' => 'success',
            'tanggal_spb' => $spb->tanggal_spb_input,
            'tanggal_formatted' => $spb->tanggal_spb_formatted,
        ]);
    }

    public function editSPB($id)
    {
        $namaPerusahaan = Perusahaan::where('nama_perusahaan', 'like', '%Ibekami%')->get();
        if ($namaPerusahaan->isEmpty()) {
            $namaPerusahaan = Perusahaan::where('id', 1)->get();
        }
        $spb = Spb::where('id', $id)->first();
        if (!$spb) {
            Alert::error('Gagal', 'Data SPB tidak ditemukan');
            return redirect('daftar-spb');
        }
        $customer = Penjualan::whereNotNull('customer')
            ->where('customer', '!=', '')
            ->distinct()
            ->orderBy('customer')
            ->pluck('customer');
        $perusahaan = Penjualan::whereNotNull('perusahaan')
            ->where('perusahaan', '!=', '')
            ->distinct()
            ->orderBy('perusahaan')
            ->pluck('perusahaan');
        $kategori_brg = KategoriBarang::all();
        $brg_spb = BarangSpb::where('spb', $id)->get();
        $barangs = [];

        foreach ($brg_spb as $barang) {
            $kategoriItem = KategoriBarang::where('id', $barang->barang_id)->get();
            $barangs[] = $kategoriItem;
        }
        // dd($brg_spb);
        return view('pages.SPB.edit-spb', compact('spb', 'customer', 'perusahaan', 'barangs', 'kategori_brg', 'brg_spb','namaPerusahaan'));
    }

    public function updateSPB(Request $request, $id)
    {
        $request->validate([
            'namaSpb' => 'nullable',
            'customer' => 'nullable|string|max:191',
            'perusahaan' => 'required',
            'no_telp' => 'required',
            'nama_penandatangan' => 'nullable|string',
            'tanggal_spb' => 'required|date',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required',
            'deskripsi_item' => 'required|array',
            'deskripsi_item.*' => 'required',
            'satuan' => 'required|array',
            'satuan.*' => 'required',
            'qty' => 'required|array',
            'qty.*' => 'required',
        ]);

        if (empty($request->barang_id)) {
            Alert::error('error', 'SPB gagal diupdate');
            return redirect('edit-spb');
        }

        $spb = Spb::find($id);
        if (!$spb) {
            Alert::error('Gagal', 'Data SPB tidak ditemukan');
            return redirect('daftar-spb');
        }
        $item = count($request->barang_id);

        if ($request->filled('namaSpb')) {
            $spb->nama_spb = $request->namaSpb;
        }
        $spb->customer = $request->filled('customer') ? trim((string) $request->customer) : null;
        $spb->perusahaan = $request->perusahaan;
        $spb->nomor_telepon = $request->no_telp;
        if ($request->has('nama_penandatangan')) {
            $spb->nama_penandatangan = $request->nama_penandatangan;
        }
        $spb->tanggal_spb = $request->tanggal_spb;
        $spb->jumlah_item = $item;
        $spb->save();
        BarangSpb::where('spb', $id)->delete();

        foreach ($request->barang_id as $key => $value) {
            $barangs = new BarangSpb();
            $keterangan = (!empty($request->keterangan[$key])) ? $request->keterangan[$key] : '-------------------';


            $barangs->barang_id = $value;
            $barangs->spb = $spb->id;
            $barangs->deskripsi = $request->deskripsi_item[$key];
            $barangs->satuan = $request->satuan[$key];
            $barangs->qty = $request->qty[$key];
            $barangs->keterangan = $keterangan;
            $barangs->save();
        }

        Alert::success('Berhasil', 'SPB berhasil diperbaharui');
        return redirect('daftar-spb');
    }

    public function destroySPB($id)
    {
        $spb = Spb::find($id);
        if (!$spb) {
            Alert::error('Gagal', 'Data SPB tidak ditemukan');
            return redirect('daftar-spb');
        }
        $spb->delete();
        BarangSpb::where('spb', $id)->delete();
        Alert::success('Berhasil', 'Data berhasil dihapus');
        return redirect('daftar-spb');
    }

    public function ubahStatus($id)
    {
        $spb = Spb::find($id);

        if (!$spb) {
            Alert::error('Gagal, SPB tidak ditemukan');
            return redirect()->back();
        } else {

            $spb->status = 'Sudah diantar';
            $spb->save();
            Alert::success('Berhasil, Barang sudah diantar');
            return redirect()->back();
        }
    }
    
}
