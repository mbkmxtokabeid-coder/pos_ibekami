<?php

namespace App\Models;


use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spk extends Model
{
    use LogsActivity;

    public function activityLogModule(): string
    {
        return 'spk';
    }

    use HasFactory;
    protected $table = 'spk';
    protected $fillable = [
        'jenis_spk',
        'assigned_user_id',
        'pekerjaan',
        'tgl_mulai',
        'target_selesai',
        'nomor_invoice',
        'customer',
        'jumlah',
        'satuan',
        'jenis_bahan',
        'ketebalan',
        'ukuran',
        'lain',
        'deskripsi',
        'express',
        'timeline',
        'timeline_design',
        'timeline_produksi',
        'status_spk',
        'status_kerja',
        'gambar',
    ];

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function getIsPengrajinAttribute(): bool
    {
        return strtolower(trim((string) $this->jenis_spk)) === 'pengrajin';
    }

    public function getIsOwnerAttribute(): bool
    {
        return strtolower(trim((string) $this->jenis_spk)) === 'owner';
    }

    public function getJenisSpkLabelAttribute(): string
    {
        $jenis = strtolower(trim((string) $this->jenis_spk));
        if ($jenis === 'pengrajin') {
            return 'SPK Pengrajin';
        }
        if ($jenis === 'owner') {
            return 'SPK Owner';
        }
        return 'SPK Produksi';
    }

    /**
     * Nomor SPK tampilan:
     * - SPK Pengrajin dimulai dari 0001, 0002, ... (terpisah, tanpa mengubah ID database asli)
     * - SPK Produksi tetap menggunakan ID database asli (mis. 2004, 2003, ...)
     */
    public function getNomorTampilAttribute(): string
    {
        if (isset($this->attributes['display_nomor']) && $this->attributes['display_nomor'] !== '') {
            return (string) $this->attributes['display_nomor'];
        }
        if ($this->is_pengrajin) {
            $seq = static::where('jenis_spk', 'Pengrajin')
                ->where('id', '<=', $this->id)
                ->count();
            return sprintf('%04d', max(1, $seq));
        }
        return (string) $this->id;
    }
}
