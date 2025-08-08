<?php

namespace App\Http\Controllers\PenyediaJasa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AkomodasiSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AkomodasiController extends Controller
{
    /**
     * Show the form for creating a new akomodasi.
     */
    public function create()
    {
        // Hapus pengecekan submission pending - user bisa submit berkali-kali
        return view('penyedia-jasa.akomodasi.create');
    }

    /**
     * Store a newly created akomodasi submission.
     */
    public function store(Request $request)
    {
        // Hapus pengecekan submission pending - user bisa submit berkali-kali

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:Penginapan,Kendaraan',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'telepon' => 'required|string|max:20',
            'fasilitas' => 'nullable|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            
            // Fields untuk Penginapan
            'jenis_penginapan' => 'nullable|string',
            'kamar_tersedia' => 'nullable|integer|min:1',
            
            // Fields untuk Kendaraan
            'jenis_kendaraan' => 'nullable|string',
            'unit_tersedia' => 'nullable|integer|min:1',
        ]);

        // Upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $pathFoto = $foto->storeAs('akomodasi', $namaFoto, 'public');
            $validated['foto'] = $pathFoto;
        }

        // Set user_id dan status
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        // Create submission
        AkomodasiSubmission::create($validated);

        return redirect()->route('penyedia-jasa.akomodasi.create')
                        ->with('success', 'Data akomodasi berhasil dikirim untuk review admin! Anda dapat mengirim data akomodasi lainnya kapan saja.');
    }
}
