<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'store_description',
        'whatsapp_number',
        'email',
        'phone',
        'address',
        'instagram',
        'facebook',
        'tiktok',
    ];

    public function getWhatsappLinkNumberAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public static function current(): ?self
    {
        return static::query()->first();
    }
}
