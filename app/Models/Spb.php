<?php

namespace App\Models;


use App\Traits\LogsActivity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spb extends Model
{
    use LogsActivity;

    public function activityLogModule(): string
    {
        return 'spb';
    }

    use HasFactory;
    protected $table = 'spb';
    protected $fillable = [
        'nama_spb',
        'customer',
        'perusahaan',
        'nomor_telepon',
        'nama_penandatangan',
        'tanggal_spb',
        'jumlah_item',
        'status',
    ];

    protected $casts = [
        'tanggal_spb' => 'date',
    ];

    public function getTanggalSpbFormattedAttribute(): string
    {
        $date = $this->tanggal_spb ?? $this->created_at ?? now();
        return Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
    }

    public function getTanggalSpbInputAttribute(): string
    {
        $date = $this->tanggal_spb ?? $this->created_at ?? now();
        return Carbon::parse($date)->format('Y-m-d');
    }
    public function barangSpb()
    {
        return $this->hasMany(BarangSpb::class, 'barang_id');
    }
    public function perusahaan_spb()
    {
        return $this->belongsTo(Perusahaan::class, 'nama_spb');
        // return $this->belongsTo(Perusahaan::class, 'nama_spb', 'id');
    }
}
