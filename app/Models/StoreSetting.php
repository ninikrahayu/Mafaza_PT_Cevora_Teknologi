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

    public static function current(): ?self
    {
        return static::query()->first();
    }
}
