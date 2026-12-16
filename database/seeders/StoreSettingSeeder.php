<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingSeeder extends Seeder
{
    public function run(): void
    {
        StoreSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'store_name' => config('catalog.store.name', 'Mafaza'),
                'store_description' => config('catalog.store.description'),
                'whatsapp_number' => null,
                'email' => null,
                'phone' => null,
                'address' => null,
                'instagram' => null,
                'facebook' => null,
                'tiktok' => null,
            ]
        );
    }
}
