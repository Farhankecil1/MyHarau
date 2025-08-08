<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Akomodasi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminJasaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role.check']);
    }

    /**
     * Display dashboard with akomodasi verification statistics
     */
    public function dashboard()
    {
        // Statistik akomodasi
        $totalAkomodasi = Akomodasi::count();
        $akomodasiPending = Akomodasi::where('status', 'pending')->count();
        $akomodasiDisetujui = Akomodasi::where('status', 'approved')->count();
        $akomodasiDitolak = Akomodasi::where('status', 'rejected')->count();

        // Statistik penyedia jasa
        $totalPenyediaJasa = User::where('status', 'penyedia_jasa')->count();

        // Akomodasi yang perlu verifikasi (5 terbaru)
        $akomodasiPerluVerifikasi = Akomodasi::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Akomodasi terbaru yang sudah diverifikasi (5 terbaru)
        $akomodasiTerbaru = Akomodasi::with('user')
            ->whereIn('status', ['approved', 'rejected'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAkomodasi',
            'akomodasiPending',
            'akomodasiDisetujui',
            'akomodasiDitolak',
            'totalPenyediaJasa',
            'akomodasiPerluVerifikasi',
            'akomodasiTerbaru'
        ));
    }

    /**
     * Display list of akomodasi for verification
     */
    public function verifikasiJasa(Request $request)
    {
        $query = Akomodasi::with('user');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tipe
        if ($request->has('tipe') && $request->tipe != '') {
            $query->where('tipe', $request->tipe);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $akomodasi = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get unique types for filter
        $tipes = Akomodasi::distinct()->pluck('tipe');

        return view('admin.jasa.verifikasi', compact('akomodasi', 'tipes'));
    }

    /**
     * Show detail akomodasi for verification
     */
    public function showJasa($id)
    {
        $akomodasi = Akomodasi::with('user')->findOrFail($id);
        return view('admin.jasa.show', compact('akomodasi'));
    }

    /**
     * Approve akomodasi
     */
    public function approveJasa(Request $request, $id)
    {
        $akomodasi = Akomodasi::findOrFail($id);
        
        $akomodasi->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'Akomodasi berhasil disetujui!');
    }

    /**
     * Reject akomodasi
     */
    public function rejectJasa(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required|string|max:500'
        ], [
            'keterangan.required' => 'Keterangan penolakan wajib diisi.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.'
        ]);

        $akomodasi = Akomodasi::findOrFail($id);
        
        $akomodasi->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Akomodasi berhasil ditolak dengan keterangan.');
    }

    /**
     * Bulk action for multiple akomodasi
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'akomodasi_ids' => 'required|array|min:1',
            'akomodasi_ids.*' => 'exists:akomodasis,id',
            'keterangan' => 'required_if:action,reject|nullable|string|max:500'
        ]);

        $akomodasiIds = $request->akomodasi_ids;
        $action = $request->action;
        $keterangan = $request->keterangan;

        if ($action === 'approve') {
            Akomodasi::whereIn('id', $akomodasiIds)->update([
                'status' => 'approved',
            ]);
            $message = 'Akomodasi yang dipilih berhasil disetujui!';
        } else {
            Akomodasi::whereIn('id', $akomodasiIds)->update([
                'status' => 'rejected',
            ]);
            $message = 'Akomodasi yang dipilih berhasil ditolak!';
        }

        return back()->with('success', $message);
    }

    /**
     * Get akomodasi statistics for API/AJAX
     */
    public function getStatistics()
    {
        $stats = [
            'total' => Akomodasi::count(),
            'pending' => Akomodasi::where('status', 'pending')->count(),
            'approved' => Akomodasi::where('status', 'approved')->count(),
            'rejected' => Akomodasi::where('status', 'rejected')->count(),
        ];

        return response()->json($stats);
    }
}
