<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->active()
            ->with('category')
            ->when(request('category'), function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when(request('q'), function ($query, $q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $newProducts = request('category') || request('q')
            ? collect()
            : Product::query()->active()->latest('id')->take(8)->get();

        return view('products.index', [
            'products' => $products,
            'newProducts' => $newProducts,
            'categories' => Category::withCount('products')->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $related = Product::query()
            ->active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->latest('id')
            ->take(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
