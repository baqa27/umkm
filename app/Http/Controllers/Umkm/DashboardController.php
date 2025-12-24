<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display UMKM owner dashboard.
     */
    public function index()
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('umkm.profile.edit')
                ->with('warning', 'Silakan lengkapi profil UMKM Anda terlebih dahulu.');
        }

        $stats = [
            'total_products' => $umkm->products()->count(),
            'active_products' => $umkm->products()->where('is_active', true)->count(),
            'total_stok' => $umkm->products()->sum('stok'),
        ];

        $recentProducts = $umkm->products()
            ->with(['categories', 'images'])
            ->latest()
            ->take(5)
            ->get();

        return view('umkm.dashboard', compact('umkm', 'stats', 'recentProducts'));
    }
}
