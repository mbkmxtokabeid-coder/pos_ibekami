<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailBroadcast extends Model
{
    use HasFactory;

    protected $table = 'email_broadcasts';

    protected $fillable = [
        'user_id',
        'sender_name',
        'template_id',
        'template_name',
        'subjek',
        'isi_pesan',
        'attachments',
        'total_penerima',
        'total_berhasil',
        'total_gagal',
        'status',
        'sent_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function template()
    {
        return $this->belongsTo(EmailTemplate::class, 'template_id');
    }

    public function recipients()
    {
        return $this->hasMany(EmailBroadcastRecipient::class, 'broadcast_id');
    }
}
