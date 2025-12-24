<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_umkm' => Umkm::count(),
            'active_umkm' => Umkm::where('is_active', true)->count(),
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
        ];

        // Data for charts
        $productsPerCategory = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(10)
            ->get();

        $recentUmkms = Umkm::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = Product::with(['umkm', 'categories'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'productsPerCategory',
            'recentUmkms',
            'recentProducts'
        ));
    }
}
