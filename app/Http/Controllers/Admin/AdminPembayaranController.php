<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Akomodasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class AdminPembayaranController extends Controller
{
    public function index($akomodasi_id)
    {
        $akomodasi = Akomodasi::findOrFail($akomodasi_id);
        $pembayarans = Pembayaran::where('akomodasi_id', $akomodasi_id)->get();

        return view('admin.pembayaran.index', compact('akomodasi', 'pembayarans'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status' => 'required|in:pending,settlement,cancel,expire',
        ]);

        $pembayaran->status = $request->status;
        $pembayaran->save();

        return redirect()->back()->with('success', 'Status pembayaran diperbarui.');
    }
}