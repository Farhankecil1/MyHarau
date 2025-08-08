@extends('super_admin.layouts.app')

@section('title', 'Daftar Penjual')
@section('page-title', 'Daftar Penjual')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Penjual</h6>
        <div class="input-group" style="width: 300px;">
            <input type="text" class="form-control" id="searchInput" placeholder="Cari penjual...">
            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="sellersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Toko</th>
                        <th>Pemilik</th>
                        <th>Email</th>
                        <th>Tgl Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sellers as $seller)
                        <tr>
                            <td>{{ $seller->id }}</td>
                            <td>{{ $seller->store_name }}</td>
                            <td>{{ $seller->owner_name }}</td>
                            <td>{{ $seller->email }}</td>
                            <td>{{ $seller->created_at->format('d M Y') }}</td>
                            <td>
                                @if($seller->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('super_admin.sellers.show', $seller->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data penjual</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $sellers->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        
        // Search function
        const performSearch = () => {
            const searchValue = searchInput.value.toLowerCase();
            const table = document.getElementById('sellersTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const storeName = rows[i].getElementsByTagName('td')[1];
                const ownerName = rows[i].getElementsByTagName('td')[2];
                const email = rows[i].getElementsByTagName('td')[3];
                
                if (storeName || ownerName || email) {
                    const storeNameValue = storeName.textContent || storeName.innerText;
                    const ownerNameValue = ownerName.textContent || ownerName.innerText;
                    const emailValue = email.textContent || email.innerText;
                    
                    if (storeNameValue.toLowerCase().indexOf(searchValue) > -1 || 
                        ownerNameValue.toLowerCase().indexOf(searchValue) > -1 ||
                        emailValue.toLowerCase().indexOf(searchValue) > -1) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        };
        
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