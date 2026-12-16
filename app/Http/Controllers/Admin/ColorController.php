<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ColorRequest;
use App\Models\Color;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ColorController extends Controller
{
    public function index(): View
    {
        $colors = Color::query()
            ->withCount('variants')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.colors.index', compact('colors'));
    }

    public function create(): View
    {
        return view('admin.colors.create');
    }

    public function store(ColorRequest $request): RedirectResponse
    {
        Color::create($request->validated());

        return redirect()
            ->route('admin.colors.index')
            ->with('status', 'Warna berhasil ditambahkan.');
    }

    public function edit(Color $color): View
    {
        return view('admin.colors.edit', compact('color'));
    }

    public function update(ColorRequest $request, Color $color): RedirectResponse
    {
        $color->update($request->validated());

        return redirect()
            ->route('admin.colors.index')
            ->with('status', 'Warna berhasil diperbarui.');
    }

    public function destroy(Color $color): RedirectResponse
    {
        if ($color->variants()->exists()) {
            return redirect()
                ->route('admin.colors.index')
                ->with('error', 'Warna tidak dapat dihapus karena masih digunakan varian produk.');
        }

        $color->delete();

        return redirect()
            ->route('admin.colors.index')
            ->with('status', 'Warna berhasil dihapus.');
    }
}