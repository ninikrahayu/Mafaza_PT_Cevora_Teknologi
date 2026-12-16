<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('frontend.products.index');
    }

    public function show(string $slug): View
    {
        return view('frontend.products.show', [
            'slug' => $slug,
        ]);
    }
}
