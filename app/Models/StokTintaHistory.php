<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokTintaHistory extends Model
{
    use HasFactory;

    protected $table = 'stok_tinta_histories';

    public const UPDATED_AT = null;

    protected $fillable = [
        'barang_id',
        'kode_barang',
        'nama_tinta',
        'stok_lama',
        'stok_baru',
        'selisih',
        'satuan',
        'harga_modal',
        'harga_jual',
        'action',
        'keterangan',
        'user_id',
        'user_name',
        'user_role',
        'created_at',
    ];

    protected $casts = [
        'stok_lama' => 'integer',
        'stok_baru' => 'integer',
        'selisih' => 'integer',
        'harga_modal' => 'float',
        'harga_jual' => 'float',
        'created_at' => 'datetime',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
