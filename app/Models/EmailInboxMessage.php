<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailInboxMessage extends Model
{
    use HasFactory;

    protected $table = 'email_inbox_messages';

    protected $fillable = [
        'message_uid',
        'message_id',
        'in_reply_to',
        'from_email',
        'from_name',
        'subjek',
        'snippet',
        'body_text',
        'body_html',
        'is_read',
        'is_bounce',
        'received_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_bounce' => 'boolean',
        'received_at' => 'datetime',
    ];
}
