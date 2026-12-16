<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Support\MediaUrl;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()
            ->orderBy('placement')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.create');
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = $request->file('image')->store('banners', 'public');
        $data['is_active'] = $request->boolean('is_active');

        unset($data['image']);

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $previousImage = $banner->image_path;

        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);

        if ($previousImage !== $banner->image_path) {
            $this->deleteManagedImage($previousImage, $banner->id);
        }

        return redirect()
            ->route('admin.banners.index')
            ->with('status', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $image = $banner->image_path;

        $banner->delete();

        $this->deleteManagedImage($image);

        return redirect()
            ->route('admin.banners.index')
            ->with('status', 'Banner berhasil dihapus.');
    }

    private function deleteManagedImage(?string $path, ?int $exceptBannerId = null): void
    {
        if (! MediaUrl::isManaged($path)) {
            return;
        }

        $stillUsed = Banner::query()
            ->where('image_path', $path)
            ->when($exceptBannerId, fn ($query) => $query->whereKeyNot($exceptBannerId))
            ->exists();

        if (! $stillUsed) {
            Storage::disk('public')->delete($path);
        }
    }
}