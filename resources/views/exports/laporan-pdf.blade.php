<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #666;
            font-weight: normal;
        }
        
        .export-info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #007bff;
        }
        
        .export-info p {
            margin: 5px 0;
        }
        
        .filter-info {
            margin-bottom: 20px;
        }
        
        .filter-info h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }
        
        .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .filter-tag {
            background-color: #e9ecef;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            display: inline-block;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .badge-success { background-color: #d4edda; color: #155724; }
        .badge-warning { background-color: #fff3cd; color: #856404; }
        .badge-danger { background-color: #f8d7da; color: #721c24; }
        .badge-dark { background-color: #d1ecf1; color: #0c5460; }
        .badge-secondary { background-color: #e2e3e5; color: #383d41; }
        .badge-primary { background-color: #cce7ff; color: #004085; }
        
        .text-center {
            text-align: center;
        }
        
        .no-data {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 30px;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        /* Responsive table for PDF */
        .table-responsive {
            font-size: 10px;
        }
        
        .description-cell {
            max-width: 200px;
            word-wrap: break-word;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA</h1>
        <h2>Sistem Pelaporan</h2>
    </div>
    
    <div class="export-info">
        <p><strong>Tanggal Export:</strong> {{ $exportDate }}</p>
        <p><strong>Total Data:</strong> {{ $totalRecords }} laporan</p>
    </div>
    
    @if(!empty($filterInfo))
    <div class="filter-info">
        <h3>Filter yang Diterapkan:</h3>
        <div class="filter-tags">
            @foreach($filterInfo as $filter)
                <span class="filter-tag">{{ $filter }}</span>
            @endforeach
        </div>
    </div>
    @endif
    
    @if($laporanList->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 10%;">Kode Laporan</th>
                    <th style="width: 8%;">Tujuan</th>
                    <th style="width: 15%;">Judul</th>
                    <th style="width: 12%;">Pelapor</th>
                    <th style="width: 12%;">Lokasi</th>
                    <th style="width: 8%;">Urgency</th>
                    <th style="width: 8%;">Status</th>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 14%;">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laporanList as $index => $laporan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $laporan->kode_laporan }}</td>
                    <td>
                        <span class="badge badge-secondary">
                            {{ ucfirst($laporan->tujuan) }}
                        </span>
                    </td>
                    <td>{{ $laporan->judul }}</td>
                    <td>
                        <strong>{{ $laporan->nama_pelapor }}</strong><br>
                        <small>{{ $laporan->email_pelapor }}</small><br>
                        <small>{{ $laporan->telepon_pelapor }}</small>
                    </td>
                    <td>{{ $laporan->lokasi_kejadian }}</td>
                    <td>
                        <span class="badge 
                            @if($laporan->tingkat_urgency == 'Rendah') badge-success
                            @elseif($laporan->tingkat_urgency == 'Sedang') badge-warning
                            @elseif($laporan->tingkat_urgency == 'Tinggi') badge-danger
                            @elseif($laporan->tingkat_urgency == 'Darurat') badge-dark
                            @endif">
                            {{ $laporan->tingkat_urgency }}
                        </span>
                    </td>
                    <td>
                        <span class="badge 
                            @if($laporan->status == 'Menunggu') badge-secondary
                            @elseif($laporan->status == 'Diproses') badge-primary
                            @elseif($laporan->status == 'Selesai') badge-success
                            @elseif($laporan->status == 'Ditolak') badge-danger
                            @endif">
                            {{ $laporan->status }}
                        </span>
                    </td>
                    <td>{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                    <td class="description-cell">
                        {{ Str::limit(strip_tags($laporan->deskripsi), 100) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="no-data">
        <p>Tidak ada data laporan yang sesuai dengan filter yang diterapkan.</p>
    </div>
    @endif
    
    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh Sistem Pelaporan pada {{ $exportDate }}</p>
        <p>Halaman ini berisi {{ $totalRecords }} data laporan</p>
    </div>
</body>
</html>