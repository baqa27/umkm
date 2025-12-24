<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display product catalog with search and filters.
     */
    public function index(Request $request)
    {
        $query = Product::with(['umkm', 'categories', 'images'])
            ->where('is_active', true)
            ->whereHas('umkm', function ($q) {
                $q->where('is_active', true);
            });

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.slug', $request->category);
            });
        }

        // Filter by UMKM
        if ($request->filled('umkm')) {
            $query->whereHas('umkm', function ($q) use ($request) {
                $q->where('slug', $request->umkm);
            });
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('harga', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('harga', '<=', $request->max_price);
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_high':
                $query->orderBy('harga', 'desc');
                break;
            case 'name':
                $query->orderBy('nama', 'asc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('nama')->get();
        $umkms = Umkm::where('is_active', true)->orderBy('nama_usaha')->get();

        // Get current filters for display
        $currentCategory = $request->category ? Category::where('slug', $request->category)->first() : null;
        $currentUmkm = $request->umkm ? Umkm::where('slug', $request->umkm)->first() : null;

        return view('catalog.index', compact(
            'products',
            'categories',
            'umkms',
            'currentCategory',
            'currentUmkm'
        ));
    }

    /**
     * Display product detail.
     */
    public function show(Product $product)
    {
        // Only show active products from active UMKMs
        if (!$product->is_active || !$product->umkm->is_active) {
            abort(404);
        }

        $product->load(['umkm', 'categories', 'images']);

        // Get related products
        $relatedProducts = Product::with(['umkm', 'images'])
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where(function ($q) use ($product) {
                $q->where('umkm_id', $product->umkm_id)
                    ->orWhereHas('categories', function ($q) use ($product) {
                        $q->whereIn('categories.id', $product->categories->pluck('id'));
                    });
            })
            ->take(4)
            ->get();

        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}
