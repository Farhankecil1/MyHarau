<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman pilihan tujuan laporan
     *
     * @return \Illuminate\View\View
     */
    public function pilih()
    {
        return view('laporan.pilih');
    }

    /**
     * Menampilkan form untuk membuat laporan baru
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        // Validasi tujuan laporan
        $tujuan = $request->query('tujuan');
        $tujuanValid = in_array($tujuan, ['pengelola', 'polsek', 'puskesmas', 'pemadam']);
        
        if (!$tujuanValid) {
            return redirect()->route('laporan.pilih')
                ->with('error', 'Tujuan laporan tidak valid. Silahkan pilih tujuan yang tersedia.');
        }
        
        return view('laporan.create', compact('tujuan'));
    }

    /**
     * Menyimpan laporan baru ke database
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input form
        $validated = $request->validate([
            'tujuan' => 'required|in:pengelola,polsek,puskesmas,pemadam',
            'judul' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',  // Email opsional dengan validasi format
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tingkat_urgency' => 'required|in:Rendah,Sedang,Tinggi,Darurat',
        ]);
        
        // Generate kode unik untuk laporan
        $kodeLaporan = strtoupper(Str::random(8));
        
        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $fotoPath = $file->storeAs('laporan_foto', $fileName, 'public');
        }
        
        // Simpan data laporan
        $laporan = Laporan::create([
            'kode_laporan' => $kodeLaporan,
            'tujuan' => $validated['tujuan'],
            'judul' => $validated['judul'],
            'nama_pelapor' => $validated['nama'],
            'email' => $validated['email'],  // Simpan email ke database
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'kategori' => $validated['kategori'],
            'tanggal_kejadian' => $validated['tanggal'],
            'lokasi_kejadian' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'tingkat_urgency' => $validated['tingkat_urgency'],
            'status' => 'Menunggu',
        ]);
        
        return redirect()->route('laporan.success', $laporan->id)
            ->with('success', 'Laporan berhasil dikirim!');
    }
    
    /**
     * Menampilkan halaman sukses setelah laporan berhasil dibuat
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function success($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('laporan.success', compact('laporan'));
    }
    
    /**
     * Menampilkan form pencarian daftar laporan
     * 
     * @return \Illuminate\View\View
     */
    public function daftarLaporanForm()
    {
        return view('laporan.daftar_form');
    }
    
    /**
     * Menampilkan daftar laporan pengguna berdasarkan nomor HP atau email
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function daftarLaporan(Request $request)
    {
        $noHp = $request->get('no_hp');
        $email = $request->get('email');
        
        // Redirect jika tidak ada nomor HP atau email
        if (empty($noHp) && empty($email)) {
            return redirect()->route('laporan.daftar-form')
                ->with('error', 'Silakan masukkan nomor HP atau email Anda');
        }
        
        // Query berdasarkan nomor HP atau email
        $query = Laporan::query();
        
        if (!empty($noHp)) {
            $query->where('no_hp', $noHp);
        }
        
        if (!empty($email)) {
            if (!empty($noHp)) {
                $query->orWhere('email', $email);
            } else {
                $query->where('email', $email);
            }
        }
        
        $laporanList = $query->orderBy('created_at', 'desc')->paginate(10);
            
        return view('laporan.daftar', compact('laporanList', 'noHp', 'email'));
    }
    
    /**
     * Menampilkan detail laporan
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('laporan.show', compact('laporan'));
    }
    
    /**
     * Cek status laporan berdasarkan kode laporan
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function cekStatus(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'kode_laporan' => 'required|string',
            ]);
            
            $kodeLaporan = strtoupper($request->kode_laporan);
            $laporan = Laporan::where('kode_laporan', $kodeLaporan)->first();
            
            if (!$laporan) {
                return back()->with('error', 'Kode laporan tidak ditemukan.');
            }
            
            return view('laporan.status', compact('laporan'));
        }
        
        return view('laporan.cek_status');
    }
}