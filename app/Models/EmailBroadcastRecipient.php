<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailBroadcastRecipient extends Model
{
    use HasFactory;

    protected $table = 'email_broadcast_recipients';

    protected $fillable = [
        'broadcast_id',
        'email',
        'nama_penerima',
        'perusahaan',
        'source',
        'status',
        'error_message',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function broadcast()
    {
        return $this->belongsTo(EmailBroadcast::class, 'broadcast_id');
    }
}
