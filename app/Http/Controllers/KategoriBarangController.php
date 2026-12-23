<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class KategoriBarangController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'nama_kategori' => trim((string) $request->input('nama_kategori')),
        ]);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_barang,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Kategori barang tersebut sudah terdaftar.',
        ]);

        $kategori = KategoriBarang::create([
            'nama_kategori' => $validated['nama_kategori'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Kategori barang berhasil ditambahkan',
                'data' => $kategori,
            ], 201);
        }

        Alert::success('Kategori Berhasil ditambahkan');
        return redirect()->route('listBarang');
    }
}
