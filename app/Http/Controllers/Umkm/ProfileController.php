<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the UMKM profile.
     */
    public function edit()
    {
        $umkm = auth()->user()->umkm;

        return view('umkm.profile.edit', compact('umkm'));
    }

    /**
     * Update the UMKM profile.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kelurahan' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();
        $umkm = $user->umkm;

        // Handle logo upload
        $logoPath = $umkm?->logo;
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($umkm?->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        if ($umkm) {
            // Update existing UMKM
            $umkm->update([
                'nama_usaha' => $validated['nama_usaha'],
                'alamat' => $validated['alamat'],
                'kelurahan' => $validated['kelurahan'] ?? null,
                'kecamatan' => $validated['kecamatan'] ?? null,
                'kota' => $validated['kota'] ?? null,
                'provinsi' => $validated['provinsi'] ?? null,
                'kode_pos' => $validated['kode_pos'] ?? null,
                'telepon' => $validated['telepon'] ?? null,
                'whatsapp' => $validated['whatsapp'] ?? null,
                'email' => $validated['email'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'logo' => $logoPath,
            ]);
        } else {
            // Create new UMKM
            $user->umkm()->create([
                'nama_usaha' => $validated['nama_usaha'],
                'alamat' => $validated['alamat'],
                'kelurahan' => $validated['kelurahan'] ?? null,
                'kecamatan' => $validated['kecamatan'] ?? null,
                'kota' => $validated['kota'] ?? null,
                'provinsi' => $validated['provinsi'] ?? null,
                'kode_pos' => $validated['kode_pos'] ?? null,
                'telepon' => $validated['telepon'] ?? null,
                'whatsapp' => $validated['whatsapp'] ?? null,
                'email' => $validated['email'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'logo' => $logoPath,
            ]);
        }

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil UMKM berhasil diperbarui.');
    }
}
