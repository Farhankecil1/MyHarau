<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        // Get currently logged in user
        $user = Auth::user();
        
        // Get the toko data associated with this user
        $toko = Toko::where('user_id', $user->id)->first();
        
        return view('edit-toko', compact('toko'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
            'no_dana' => 'nullable|string|max:15',
            'qris' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'logo_toko' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $user = Auth::user();
        $toko = Toko::where('user_id', $user->id)->first();

        if (!$toko) {
            // Jika toko belum ada, buat baru
            $toko = new Toko();
            $toko->user_id = $user->id;
        }

        $toko->nama_toko = $request->nama_toko;
        $toko->deskripsi = $request->deskripsi;
        $toko->alamat = $request->alamat;
        $toko->no_telepon = $request->no_telepon;
        $toko->no_dana = $request->no_dana;
        
        // Simpan koordinat lokasi
        
        // Handle QRIS upload jika ada
        if ($request->hasFile('qris')) {
            // Hapus QRIS lama jika ada
            if ($toko->qris && file_exists(public_path('storage/' . $toko->qris))) {
                unlink(public_path('storage/' . $toko->qris));
            }
        
            // Upload QRIS baru
            $file = $request->file('qris');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/qris'), $fileName);
        
            // Simpan path relatif ke database
            $toko->qris = 'qris/' . $fileName;
        }
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $toko->latitude = $request->latitude;
            $toko->longitude = $request->longitude;
        }

                if ($request->hasFile('logo_toko')) {
            // Hapus logo lama jika ada
            if ($toko->logo_toko && file_exists(public_path('storage/' . $toko->logo_toko))) {
                unlink(public_path('storage/' . $toko->logo_toko));
            }

            // Upload logo baru
            $file = $request->file('logo_toko');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/toko/logo'), $fileName);

            // Simpan path relatif ke database
            $toko->logo_toko = 'toko/logo/' . $fileName;
        }

        
        $toko->save();

        return redirect()->back()->with('success', 'Informasi toko berhasil diperbarui!');
    }
}