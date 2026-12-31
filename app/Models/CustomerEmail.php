<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerEmail extends Model
{
    use HasFactory;

    protected $table = 'customer_emails';

    protected $fillable = [
        'customer_key',
        'customer_name',
        'perusahaan',
        'no_telepon',
        'email',
        'updated_by',
    ];

    public static function makeKey(?string $customerName, ?string $noTelepon): string
    {
        $name = strtolower(trim(preg_replace('/\s+/', ' ', (string) $customerName)));
        $phone = preg_replace('/[^0-9]/', '', (string) $noTelepon);
        return mb_substr($name . '|' . $phone, 0, 250);
    }
}
