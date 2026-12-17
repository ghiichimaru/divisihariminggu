<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SizeController extends Controller
{
    public function index(): View
    {
        return view('admin.sizes.index', [
            'sizes' => Size::withCount('products')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
        ]);

        Size::create([
            'name' => $validated['name'],
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return back()->with('status', 'Ukuran berhasil ditambahkan.');
    }

    public function update(Request $request, Size $size): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
        ]);

        $size->update([
            'name' => $validated['name'],
            'sort_order' => $request->integer('sort_order', $size->sort_order),
        ]);

        return back()->with('status', 'Ukuran berhasil diperbarui.');
    }

    public function destroy(Size $size): RedirectResponse
    {
        $size->products()->detach();
        $size->delete();

        return back()->with('status', 'Ukuran berhasil dihapus.');
    }
}
