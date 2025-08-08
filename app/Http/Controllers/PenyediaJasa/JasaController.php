<?php

namespace App\Http\Controllers\PenyediaJasa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\JasaPenyedia;
use App\Models\JasaFoto;

class JasaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'penyedia_jasa']);
    }

    public function index()
    {
        return redirect()->route('penyedia-jasa.jasa.create');
    }

    public function create()
    {
        return view('penyedia-jasa.jasa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jasa' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'fasilitas' => 'nullable|string',
            'syarat_ketentuan' => 'nullable|string',
            'fotos' => 'required|array|min:1|max:5',
            'fotos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Create jasa
        $jasa = JasaPenyedia::create([
            'user_id' => Auth::id(),
            'nama_jasa' => $request->nama_jasa,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'fasilitas' => $request->fasilitas,
            'syarat_ketentuan' => $request->syarat_ketentuan,
            'status_verifikasi' => 'pending',
        ]);

        // Upload and save photos
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $foto) {
                $fileName = time() . '_' . $index . '_' . $foto->getClientOriginalName();
                $path = $foto->storeAs('jasa_penyedia', $fileName, 'public');

                JasaFoto::create([
                    'jasa_id' => $jasa->id,
                    'nama_file' => $fileName,
                    'path_file' => $path,
                    'is_primary' => $index === 0, // First photo as primary
                ]);
            }
        }

        return redirect()->route('penyedia-jasa.jasa.create')
            ->with('success', 'Jasa berhasil ditambahkan dan menunggu verifikasi admin. Anda dapat menambah jasa baru.');
    }

    
    
}
