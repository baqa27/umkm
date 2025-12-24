<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of owner's products.
     */
    public function index(Request $request)
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('umkm.profile.edit')
                ->with('warning', 'Silakan lengkapi profil UMKM Anda terlebih dahulu.');
        }

        $query = $umkm->products()->with(['categories', 'images']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('nama')->get();

        return view('umkm.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('umkm.profile.edit')
                ->with('warning', 'Silakan lengkapi profil UMKM Anda terlebih dahulu.');
        }

        $categories = Category::orderBy('nama')->get();

        return view('umkm.products.create', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('umkm.profile.edit')
                ->with('warning', 'Silakan lengkapi profil UMKM Anda terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $product = $umkm->products()->create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'satuan' => $validated['satuan'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Attach categories
        $product->categories()->attach($validated['categories']);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'filename' => $image->getClientOriginalName(),
                    'order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('umkm.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $umkm = auth()->user()->umkm;

        // Ensure the product belongs to this UMKM
        if ($product->umkm_id !== $umkm?->id) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        $product->load(['categories', 'images']);
        $categories = Category::orderBy('nama')->get();

        return view('umkm.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $umkm = auth()->user()->umkm;

        // Ensure the product belongs to this UMKM
        if ($product->umkm_id !== $umkm?->id) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $product->update([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'satuan' => $validated['satuan'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Sync categories
        $product->categories()->sync($validated['categories']);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $lastOrder = $product->images()->max('order') ?? -1;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'filename' => $image->getClientOriginalName(),
                    'order' => $lastOrder + $index + 1,
                    'is_primary' => false,
                ]);
            }
        }

        return redirect()->route('umkm.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product)
    {
        $umkm = auth()->user()->umkm;

        // Ensure the product belongs to this UMKM
        if ($product->umkm_id !== $umkm?->id) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        // Delete images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('umkm.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Delete a product image.
     */
    public function deleteImage(ProductImage $image)
    {
        $umkm = auth()->user()->umkm;

        // Ensure the image belongs to this UMKM's product
        if ($image->product->umkm_id !== $umkm?->id) {
            abort(403, 'Anda tidak memiliki akses ke gambar ini.');
        }

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    /**
     * Set image as primary.
     */
    public function setPrimaryImage(ProductImage $image)
    {
        $umkm = auth()->user()->umkm;

        // Ensure the image belongs to this UMKM's product
        if ($image->product->umkm_id !== $umkm?->id) {
            abort(403, 'Anda tidak memiliki akses ke gambar ini.');
        }

        // Remove primary from other images
        ProductImage::where('product_id', $image->product_id)
            ->update(['is_primary' => false]);

        $image->update(['is_primary' => true]);

        return back()->with('success', 'Gambar utama berhasil diubah.');
    }
}
