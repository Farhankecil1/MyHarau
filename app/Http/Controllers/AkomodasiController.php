<?php

namespace App\Http\Controllers;

use App\Models\Akomodasi;
use App\Models\AkomodasiSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkomodasiController extends Controller
{
    public function __construct()
    {
        // Middleware penyedia_jasa hanya untuk method yang memerlukan role penyedia jasa
        $this->middleware('penyedia_jasa')->only(['create', 'store', 'edit', 'update', 'success']);
    }

    public function index()
    {
        $akomodasis = Akomodasi::all();
        return view('akomodasi.index', compact('akomodasis'));
    }
    
    public function detail($id)
    {
        $akomodasi = Akomodasi::findOrFail($id);
        
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $user = Auth::user();
        
        // Check if user profile is complete
        if (!$this->isProfileComplete($user)) {
            return redirect()->back()->with('show_profile_modal', true);
        }
        
        return view('akomodasi.detail', compact('akomodasi'));
    }

    /**
     * Check if user profile is complete
     */
    private function isProfileComplete($user)
    {
        return !empty($user->phone_number) && 
               !empty($user->address) && 
               !empty($user->latitude) && 
               !empty($user->longitude);
    }

    public function create()
    {
        // Langsung tampilkan form tanpa pengecekan
        // User bisa input data sebanyak yang diinginkan
        return view('penyedia-jasa.akomodasi.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'tipe' => 'required|in:Penginapan,Kendaraan',
                'deskripsi' => 'required|string',
                'alamat' => 'required|string',
                'harga' => 'required|numeric|min:0',
                'kapasitas' => 'required|integer|min:1',
                'telepon' => 'required|string|max:20',
                'fasilitas' => 'nullable|string',
                'foto' => 'required|image|mimes:jpeg,jpg,png|max:2048', // Single photo
                
                // Fields khusus penginapan
                'jenis_penginapan' => 'nullable|string|max:50',
                'kamar_tersedia' => 'nullable|integer|min:1',
                
                // Fields khusus kendaraan
                'jenis_kendaraan' => 'nullable|string|max:50',
                'unit_tersedia' => 'nullable|integer|min:1',
            ]);

            // Conditional validation based on tipe
            if ($validated['tipe'] === 'Penginapan') {
                $request->validate([
                    'jenis_penginapan' => 'required|string|max:50',
                    'kamar_tersedia' => 'required|integer|min:1',
                ]);
            } elseif ($validated['tipe'] === 'Kendaraan') {
                $request->validate([
                    'jenis_kendaraan' => 'required|string|max:50',
                    'unit_tersedia' => 'required|integer|min:1',
                ]);
            }

            // Handle single file upload
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $fileName = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
                $fotoPath = $foto->storeAs('akomodasi', $fileName, 'public');
            }

            // Create submission record (pending approval)
            $submission = AkomodasiSubmission::create([
                'user_id' => auth()->id(),
                'nama' => $validated['nama'],
                'tipe' => $validated['tipe'],
                'deskripsi' => $validated['deskripsi'],
                'alamat' => $validated['alamat'],
                'harga' => $validated['harga'],
                'kapasitas' => $validated['kapasitas'],
                'telepon' => $validated['telepon'],
                'fasilitas' => $validated['fasilitas'],
                'foto' => $fotoPath,
                'status' => 'pending',
                
                // Store specific fields based on type
                'jenis_penginapan' => $validated['tipe'] === 'Penginapan' ? $validated['jenis_penginapan'] : null,
                'kamar_tersedia' => $validated['tipe'] === 'Penginapan' ? $validated['kamar_tersedia'] : null,
                'jenis_kendaraan' => $validated['tipe'] === 'Kendaraan' ? $validated['jenis_kendaraan'] : null,
                'unit_tersedia' => $validated['tipe'] === 'Kendaraan' ? $validated['unit_tersedia'] : null,
            ]);

            return redirect()->route('penyedia-jasa.akomodasi.success')
                ->with('success', 'Data akomodasi berhasil disubmit dan menunggu verifikasi admin.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit($id)
    {
        $akomodasi = Akomodasi::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        return view('penyedia-jasa.akomodasi.edit', compact('akomodasi'));
    }

    public function update(Request $request, $id)
    {
        try {
            $akomodasi = Akomodasi::where('user_id', auth()->id())
                ->where('id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'tipe' => 'required|in:Penginapan,Kendaraan',
                'deskripsi' => 'required|string',
                'alamat' => 'required|string',
                'harga' => 'required|numeric|min:0',
                'kapasitas' => 'required|integer|min:1',
                'telepon' => 'required|string|max:20',
                'fasilitas' => 'nullable|string',
                'foto' => 'nullable|array',
                'foto.*' => 'image|mimes:jpeg,jpg,png|max:2048',
                
                // Fields khusus penginapan
                'jenis_penginapan' => 'nullable|string|max:50',
                'kamar_tersedia' => 'nullable|integer|min:1',
                
                // Fields khusus kendaraan
                'jenis_kendaraan' => 'nullable|string|max:50',
                'unit_tersedia' => 'nullable|integer|min:1',
            ]);

            // Conditional validation based on tipe
            if ($validated['tipe'] === 'Penginapan') {
                $request->validate([
                    'jenis_penginapan' => 'required|string|max:50',
                    'kamar_tersedia' => 'required|integer|min:1',
                ]);
            } elseif ($validated['tipe'] === 'Kendaraan') {
                $request->validate([
                    'jenis_kendaraan' => 'required|string|max:50',
                    'unit_tersedia' => 'required|integer|min:1',
                ]);
            }

            // Handle foto uploads if new files provided
            $fotoPaths = json_decode($akomodasi->foto, true) ?? [];
            if ($request->hasFile('foto')) {
                // Add new photos
                foreach ($request->file('foto') as $foto) {
                    $fileName = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
                    $path = $foto->storeAs('akomodasi', $fileName, 'public');
                    $fotoPaths[] = $path;
                }
            }

            // Update akomodasi
            $akomodasi->update([
                'nama' => $validated['nama'],
                'tipe' => $validated['tipe'],
                'deskripsi' => $validated['deskripsi'],
                'alamat' => $validated['alamat'],
                'harga' => $validated['harga'],
                'kapasitas' => $validated['kapasitas'],
                'telepon' => $validated['telepon'],
                'fasilitas' => $validated['fasilitas'],
                'foto' => json_encode($fotoPaths),
                'status' => 'pending', // Reset to pending after update
                
                // Update specific fields based on type
                'jenis_penginapan' => $validated['tipe'] === 'Penginapan' ? $validated['jenis_penginapan'] : null,
                'kamar_tersedia' => $validated['tipe'] === 'Penginapan' ? $validated['kamar_tersedia'] : null,
                'jenis_kendaraan' => $validated['tipe'] === 'Kendaraan' ? $validated['jenis_kendaraan'] : null,
                'unit_tersedia' => $validated['tipe'] === 'Kendaraan' ? $validated['unit_tersedia'] : null,
            ]);

            return redirect()->route('penyedia-jasa.akomodasi.success')
                ->with('success', 'Data akomodasi berhasil diperbarui dan menunggu verifikasi admin.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function success()
    {
        return view('penyedia-jasa.akomodasi.success');
    }
}