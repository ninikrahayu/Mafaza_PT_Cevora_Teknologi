<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSettingRequest;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StoreSettingController extends Controller
{
    public function edit(): View
    {
        $store = StoreSetting::current();

        return view('admin.settings.edit', compact('store'));
    }

    public function update(StoreSettingRequest $request): RedirectResponse
    {
        $store = StoreSetting::current() ?? new StoreSetting();
        $store->fill($request->validated())->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan toko berhasil disimpan.');
    }
}