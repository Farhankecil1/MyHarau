<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.check');
    }

    /**
     * Show the dashboard index page with stats.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Menghitung total laporan
        $totalLaporan = Laporan::count();
        
        // Menghitung laporan berdasarkan status
        $menunggu = Laporan::where('status', 'Menunggu')->count();
        $diproses = Laporan::where('status', 'Diproses')->count();
        $selesai = Laporan::where('status', 'Selesai')->count();
        
        // Menghitung laporan berdasarkan tingkat urgency
        $rendah = Laporan::where('tingkat_urgency', 'Rendah')->count();
        $sedang = Laporan::where('tingkat_urgency', 'Sedang')->count();
        $tinggi = Laporan::where('tingkat_urgency', 'Tinggi')->count();
        $darurat = Laporan::where('tingkat_urgency', 'Darurat')->count();
        
        // Mengambil 5 laporan terbaru
        $latestLaporan = Laporan::latest('created_at')
            ->limit(5)
            ->get();
        
        // Mengambil laporan dengan tingkat urgency darurat dan tinggi
        $urgentLaporan = Laporan::whereIn('tingkat_urgency', ['Darurat', 'Tinggi'])
            ->whereIn('status', ['Menunggu', 'Diproses']) // Hanya yang belum selesai
            ->orderByRaw("CASE 
                WHEN tingkat_urgency = 'Darurat' THEN 1 
                WHEN tingkat_urgency = 'Tinggi' THEN 2 
                ELSE 3 
            END")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboardd.index', compact(
            'totalLaporan',
            'menunggu', 
            'diproses', 
            'selesai',
            'rendah',
            'sedang',
            'tinggi',
            'darurat',
            'latestLaporan',
            'urgentLaporan'
        ));
    }
    
    /**
     * Display all reports (filtered by role)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function laporan(Request $request)
    {
        $user = Auth::user();
        $query = Laporan::query();
        
        // Filter laporan by tujuan if not admin
        if (!$user->isAdmin()) {
            $tujuan = $user->getTujuanFilter();
            if ($tujuan) {
                $query->where('tujuan', $tujuan);
            }
        }
        
        // Apply filters
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('urgency') && $request->urgency != '') {
            $query->where('tingkat_urgency', $request->urgency);
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_laporan', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$search}%");
            });
        }
        
        // Date range filter
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Get paginated results
        $laporanList = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('dashboardd.laporan.index', compact('laporanList'));
    }
    
    /**
     * Show detail of a report
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function showLaporan($id)
    {
        $user = Auth::user();
        $laporan = Laporan::findOrFail($id);
        
        // Check if user has access to this report
        if (!$user->isAdmin()) {
            $tujuan = $user->getTujuanFilter();
            if ($tujuan && $laporan->tujuan !== $tujuan) {
                return redirect()->route('dashboard.laporan')
                    ->with('error', 'Anda tidak memiliki akses untuk melihat laporan ini.');
            }
        }
        
        return view('dashboardd.laporan.show', compact('laporan'));
    }
    
    /**
     * Update status of a report
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $laporan = Laporan::findOrFail($id);
        
        // Check if user has access to update this report
        if (!$user->isAdmin()) {
            $tujuan = $user->getTujuanFilter();
            if ($tujuan && $laporan->tujuan !== $tujuan) {
                return redirect()->route('dashboard.laporan')
                    ->with('error', 'Anda tidak memiliki akses untuk memperbarui laporan ini.');
            }
        }
        
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai,Ditolak',
            'catatan' => 'nullable|string',
        ]);
        
        // Update status and add note
        $laporan->status = $request->status;
        
        if ($request->filled('catatan')) {
            $laporan->catatan = $request->catatan;
        }
        
        $laporan->save();
        
        return redirect()->route('dashboard.laporan.show', $laporan->id)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
    
    /**
     * Get filtered laporan data for export
     */
    private function getFilteredLaporan(Request $request)
    {
        $user = Auth::user();
        $query = Laporan::query();
        
        // Filter laporan by tujuan if not admin
        if (!$user->isAdmin()) {
            $tujuan = $user->getTujuanFilter();
            if ($tujuan) {
                $query->where('tujuan', $tujuan);
            }
        }
        
        // Apply same filters as laporan() method
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('urgency') && $request->urgency != '') {
            $query->where('tingkat_urgency', $request->urgency);
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_laporan', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }
    
    /**
     * Export reports to Excel
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportExcel(Request $request)
    {
        try {
            // Get filtered data
            $laporanList = $this->getFilteredLaporan($request);
            
            // Create new spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Set document properties
            $spreadsheet->getProperties()
                ->setCreator('Sistem Laporan')
                ->setTitle('Laporan Data')
                ->setSubject('Export Laporan')
                ->setDescription('Data laporan yang diekspor dari sistem');
            
            // Set headers
            $headers = [
                'A1' => 'No',
                'B1' => 'Kode Laporan',
                'C1' => 'Tujuan',
                'D1' => 'Judul',
                'E1' => 'Nama Pelapor',
                'F1' => 'Email Pelapor',
                'G1' => 'Telepon Pelapor',
                'H1' => 'Lokasi Kejadian',
                'I1' => 'Tingkat Urgency',
                'J1' => 'Status',
                'K1' => 'Tanggal Laporan',
                'L1' => 'Deskripsi'
            ];
            
            // Set header values and styling
            foreach ($headers as $cell => $value) {
                $sheet->setCellValue($cell, $value);
                $sheet->getStyle($cell)->getFont()->setBold(true);
                $sheet->getStyle($cell)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('4CAF50');
                $sheet->getStyle($cell)->getFont()->getColor()->setRGB('FFFFFF');
                $sheet->getStyle($cell)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);
            }
            
            // Add data
            $row = 2;
            foreach ($laporanList as $index => $laporan) {
                $sheet->setCellValue('A' . $row, $index + 1);
                $sheet->setCellValue('B' . $row, $laporan->kode_laporan);
                $sheet->setCellValue('C' . $row, ucfirst($laporan->tujuan));
                $sheet->setCellValue('D' . $row, $laporan->judul);
                $sheet->setCellValue('E' . $row, $laporan->nama_pelapor);
                $sheet->setCellValue('F' . $row, $laporan->email_pelapor);
                $sheet->setCellValue('G' . $row, $laporan->telepon_pelapor);
                $sheet->setCellValue('H' . $row, $laporan->lokasi_kejadian);
                $sheet->setCellValue('I' . $row, $laporan->tingkat_urgency);
                $sheet->setCellValue('J' . $row, $laporan->status);
                $sheet->setCellValue('K' . $row, $laporan->created_at->format('d/m/Y H:i'));
                $sheet->setCellValue('L' . $row, strip_tags($laporan->deskripsi));
                $row++;
            }
            
            // Auto-size columns
            foreach (range('A', 'L') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }
            
            // Add borders
            $lastRow = $row - 1;
            $sheet->getStyle('A1:L' . $lastRow)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
            
            // Set row height for header
            $sheet->getRowDimension('1')->setRowHeight(25);
            
            // Create writer
            $writer = new Xlsx($spreadsheet);
            
            // Set filename
            $filename = 'laporan_' . date('Y-m-d_H-i-s') . '.xlsx';
            $tempFile = tempnam(sys_get_temp_dir(), $filename);
            
            // Save to temp file
            $writer->save($tempFile);
            
            // Return download response
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengekspor ke Excel: ' . $e->getMessage());
        }
    }
    
    /**
     * Export reports to PDF
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportPdf(Request $request)
    {
        try {
            // Get filtered data
            $laporanList = $this->getFilteredLaporan($request);
            
            // Get filter info for header
            $filterInfo = [];
            if ($request->filled('status')) {
                $filterInfo[] = 'Status: ' . $request->status;
            }
            if ($request->filled('urgency')) {
                $filterInfo[] = 'Urgency: ' . $request->urgency;
            }
            if ($request->filled('start_date')) {
                $filterInfo[] = 'Dari: ' . Carbon::parse($request->start_date)->format('d/m/Y');
            }
            if ($request->filled('end_date')) {
                $filterInfo[] = 'Sampai: ' . Carbon::parse($request->end_date)->format('d/m/Y');
            }
            
            $data = [
                'laporanList' => $laporanList,
                'filterInfo' => $filterInfo,
                'exportDate' => now()->format('d/m/Y H:i:s'),
                'totalRecords' => $laporanList->count()
            ];
            
            // Generate PDF
            $pdf = Pdf::loadView('exports.laporan-pdf', $data);
            $pdf->setPaper('A4', 'landscape');
            
            // Set filename
            $filename = 'laporan_' . date('Y-m-d_H-i-s') . '.pdf';
            
            // Return download response
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengekspor ke PDF: ' . $e->getMessage());
        }
    }

    
}