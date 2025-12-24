<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmPublicController extends Controller
{
    /**
     * Display UMKM public profile.
     */
    public function show(Umkm $umkm)
    {
        // Only show active UMKMs
        if (!$umkm->is_active) {
            abort(404);
        }

        $products = $umkm->products()
            ->with(['categories', 'images'])
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('umkm-public.show', compact('umkm', 'products'));
    }
}
