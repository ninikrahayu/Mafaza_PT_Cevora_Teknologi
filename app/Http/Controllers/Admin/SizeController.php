<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SizeRequest;
use App\Models\Size;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SizeController extends Controller
{
    public function index(): View
    {
        $sizes = Size::query()
            ->withCount('variants')
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.sizes.index', compact('sizes'));
    }

    public function create(): View
    {
        return view('admin.sizes.create');
    }

    public function store(SizeRequest $request): RedirectResponse
    {
        Size::create($request->validated());

        return redirect()
            ->route('admin.sizes.index')
            ->with('status', 'Ukuran berhasil ditambahkan.');
    }

    public function edit(Size $size): View
    {
        return view('admin.sizes.edit', compact('size'));
    }

    public function update(SizeRequest $request, Size $size): RedirectResponse
    {
        $size->update($request->validated());

        return redirect()
            ->route('admin.sizes.index')
            ->with('status', 'Ukuran berhasil diperbarui.');
    }

    public function destroy(Size $size): RedirectResponse
    {
        if ($size->variants()->exists()) {
            return redirect()
                ->route('admin.sizes.index')
                ->with('error', 'Ukuran tidak dapat dihapus karena masih digunakan varian produk.');
        }

        $size->delete();

        return redirect()
            ->route('admin.sizes.index')
            ->with('status', 'Ukuran berhasil dihapus.');
    }
}