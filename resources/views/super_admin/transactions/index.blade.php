@extends('super_admin.layouts.app')

@section('title', 'Daftar Transaksi Berhasil')
@section('page-title', 'Daftar Transaksi Berhasil')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi Berhasil</h6>
        <div class="input-group" style="width: 300px;">
            <input type="text" class="form-control" id="searchInput" placeholder="Cari transaksi...">
            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <label for="dateFilter" class="form-label me-2">Filter Tanggal:</label>
                <select class="form-select form-select-sm d-inline-block" id="dateFilter" style="width: 200px;">
                    <option value="all">Semua Waktu</option>
                    <option value="today">Hari Ini</option>
                    <option value="yesterday">Kemarin</option>
                    <option value="thisWeek">Minggu Ini</option>
                    <option value="thisMonth">Bulan Ini</option>
                    <option value="lastMonth">Bulan Lalu</option>
                </select>
            </div>
            <div>
                <button class="btn btn-sm btn-success" id="exportExcel">
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </button>
                <button class="btn btn-sm btn-danger ms-2" id="exportPdf">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="transactionsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Penjual</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>
                            <td>{{ $transaction->invoice_number }}</td>
                            <td>{{ $transaction->user->name }}</td>
                            <td>{{ $transaction->seller->store_name }}</td>
                            <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                            <td>{{ $transaction->payment_method }}</td>
                            <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('super_admin.transactions.show', $transaction->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const dateFilter = document.getElementById('dateFilter');
        const exportExcel = document.getElementById('exportExcel');
        const exportPdf = document.getElementById('exportPdf');
        
        // Search function
        const performSearch = () => {
            const searchValue = searchInput.value.toLowerCase();
            const table = document.getElementById('transactionsTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const invoice = rows[i].getElementsByTagName('td')[1];
                const customer = rows[i].getElementsByTagName('td')[2];
                const seller = rows[i].getElementsByTagName('td')[3];
                
                if (invoice || customer || seller) {
                    const invoiceValue = invoice.textContent || invoice.innerText;
                    const customerValue = customer.textContent || customer.innerText;
                    const sellerValue = seller.textContent || seller.innerText;
                    
                    if (invoiceValue.toLowerCase().indexOf(searchValue) > -1 || 
                        customerValue.toLowerCase().indexOf(searchValue) > -1 ||
                        sellerValue.toLowerCase().indexOf(searchValue) > -1) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        };

        // Date filter function
        dateFilter.addEventListener('change', function() {
            // Logika filter berdasarkan tanggal akan diimplementasikan di sini
            // Dalam implementasi sebenarnya, sebaiknya kirim request AJAX ke server
            alert('Filter tanggal: ' + this.value + ' (Fitur ini dapat diimplementasikan dengan AJAX)');
        });

        // Export buttons
        exportExcel.addEventListener('click', function() {
            alert('Export Excel akan diimplementasikan');
            // Implementasi export to Excel
        });

        exportPdf.addEventListener('click', function() {
            alert('Export PDF akan diimplementasikan');
            // Implementasi export to PDF
        });
        
        // Event listeners
        searchButton.addEventListener('click', performSearch);
        searchInput.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                performSearch();
            }
        });
    });
</script>
@endsection