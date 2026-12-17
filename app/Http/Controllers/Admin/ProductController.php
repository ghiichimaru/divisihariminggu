<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with('category', 'sizes')
            ->when(request('q'), function ($query, $q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product,
            'categories' => Category::orderBy('name')->get(),
            'sizes' => Size::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::create($this->validated($request));
        $this->syncSizes($product, $request);
        $this->storePhotos($product, $request);

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'sizes' => Size::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));
        $this->syncSizes($product, $request);
        $this->updatePhotos($product, $request);

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $image) {
            Storage::disk('products')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'url', 'max:500'],
            'sizes' => ['nullable', 'array'],
            'sizes.*' => ['integer', 'exists:sizes,id'],
            'size_stock' => ['nullable', 'array'],
            'size_stock.*' => ['integer', 'min:0'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'max:5120'],
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['integer', 'exists:product_images,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $slug = $request->input('slug') ?: Str::slug($data['name']);
        $slug = $slug ?: Str::slug($data['name']);

        if (Product::where('slug', $slug)->where('id', '!=', $product?->id ?? 0)->exists()) {
            throw ValidationException::withMessages([
                'slug' => 'Slug sudah digunakan oleh produk lain.',
            ]);
        }

        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function syncSizes(Product $product, Request $request): void
    {
        $sizeIds = collect($request->input('sizes', []))->map(fn ($id) => (int) $id)->all();

        $sync = [];

        foreach ($sizeIds as $sizeId) {
            $sync[$sizeId] = [
                'stock' => max(0, (int) $request->input('size_stock.'.$sizeId, 0)),
            ];
        }

        $product->sizes()->sync($sync);

        if (! empty($sync)) {
            $product->forceFill(['stock' => array_sum(array_column($sync, 'stock'))])->save();
        }
    }

    private function storePhotos(Product $product, Request $request): void
    {
        $sortOrder = $product->images()->count();

        foreach ($request->file('photos', []) as $file) {
            $product->images()->create([
                'path' => $file->store('', 'products'),
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function updatePhotos(Product $product, Request $request): void
    {
        $deleteIds = $request->input('delete_photos', []);

        $product->images()->whereIn('id', $deleteIds)->get()->each(function ($image) {
            Storage::disk('products')->delete($image->path);
            $image->delete();
        });

        $this->storePhotos($product, $request);

        $product->images()->get()->each(function ($image, $index) {
            $image->update(['sort_order' => $index]);
        });
    }
}
