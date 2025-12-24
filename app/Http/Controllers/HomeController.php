<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $stats = [
            'total_umkm' => Umkm::where('is_active', true)->count(),
            'total_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
        ];

        $featuredProducts = Product::with(['umkm', 'categories', 'images'])
            ->where('is_active', true)
            ->whereHas('umkm', function ($q) {
                $q->where('is_active', true);
            })
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount(['products' => function ($q) {
            $q->where('is_active', true);
        }])
            ->orderBy('products_count', 'desc')
            ->take(8)
            ->get();

        $umkms = Umkm::where('is_active', true)
            ->withCount(['products' => function ($q) {
                $q->where('is_active', true);
            }])
            ->orderBy('products_count', 'desc')
            ->take(6)
            ->get();

        return view('home', compact('stats', 'featuredProducts', 'categories', 'umkms'));
    }
}
