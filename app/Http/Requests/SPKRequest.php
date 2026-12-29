<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SPKRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'jenis_spk' => 'required|in:Produksi,Pengrajin,Owner',
            'assigned_user_id' => 'nullable|integer|exists:users,id',
            'pekerjaan' => 'required',
            'tgl_buat' => 'required',
            'customer' => 'nullable|required_unless:jenis_spk,Owner|min:2',
            'jumlah' => 'nullable|required_unless:jenis_spk,Owner',
            'satuan' => 'nullable|required_unless:jenis_spk,Owner',
            'jenis_bahan' => 'nullable',
            'ketebalan' => 'nullable',
            'ukuran' => 'nullable',
            'lain' => 'nullable',
            'deskripsi' => 'nullable|string',
            'express' => 'required',
            'tgl_selesai' => 'required',
            'contoh_design' => 'nullable|file|max:5120|mimes:jpeg,jpg,png,svg,pdf,webp,doc,docx,xls,xlsx',
        ];
    }
    public function messages()
    {
        return [
            'jenis_spk.required' => 'Jenis SPK harus dipilih.',
            'jenis_spk.in' => 'Jenis SPK tidak valid.',
            'pekerjaan.required' => 'Pekerjaan harus diisi.',
            'tgl_buat.required' => 'Tanggal harus diisi.',
            'customer.required' => 'Nama pelanggan harus diisi.',
            'customer.required_unless' => 'Nama pelanggan harus diisi.',
            'customer.min' => 'Nama pelanggan minimal terdiri dari 2 karakter.',
            'jumlah.required' => 'Jumlah harus diisi.',
            'satuan.required' => 'Satuan harus diisi.',
            'express.required' => 'Express mohon dipilih.',
            'tgl_selesai.required' => 'Tanggal selesai harus diisi.',
            'contoh_design.mimes' => 'Format file tidak sesuai (JPG, PNG, WEBP, SVG, PDF, DOC/DOCX, XLS/XLSX).',
            'contoh_design.max' => 'Ukuran file melebihi 5 MB.',
        ];
    }
}
