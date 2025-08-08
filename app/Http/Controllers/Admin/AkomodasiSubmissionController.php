<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AkomodasiSubmission;
use App\Models\Akomodasi;
use Illuminate\Http\Request;

class AkomodasiSubmissionController extends Controller
{
    public function index()
    {
        $submissions = AkomodasiSubmission::with(['user', 'reviewer'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.akomodasi-submissions.index', compact('submissions'));
    }

    public function approve($id)
    {
        $submission = AkomodasiSubmission::findOrFail($id);
        
        if ($submission->status !== 'pending') {
            return back()->with('error', 'Submission sudah diproses sebelumnya.');
        }

        // Create approved akomodasi record
        $akomodasi = Akomodasi::create([
            'user_id' => $submission->user_id,
            'nama' => $submission->nama,
            'tipe' => $submission->tipe,
            'deskripsi' => $submission->deskripsi,
            'alamat' => $submission->alamat,
            'harga' => $submission->harga,
            'kapasitas' => $submission->kapasitas,
            'telepon' => $submission->telepon,
            'fasilitas' => $submission->fasilitas,
            'foto' => $submission->foto, // Single photo
            'jenis_penginapan' => $submission->jenis_penginapan,
            'kamar_tersedia' => $submission->kamar_tersedia,
            'jenis_kendaraan' => $submission->jenis_kendaraan,
            'unit_tersedia' => $submission->unit_tersedia,
        ]);

        // Update submission status
        $submission->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Submission berhasil disetujui dan akomodasi telah dipublikasikan.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $submission = AkomodasiSubmission::findOrFail($id);
        
        if ($submission->status !== 'pending') {
            return back()->with('error', 'Submission sudah diproses sebelumnya.');
        }

        $submission->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Submission berhasil ditolak.');
    }
}
