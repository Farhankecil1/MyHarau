@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow">
                <div class="card-body p-lg-5 p-4">
                    <h2 class="text-center mb-4">Form Pemesanan</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-5 mb-4 mb-md-0">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Detail Akomodasi</h5>
                                    
                                    <div class="mb-3">
                                        @if($akomodasi->foto)
                                    <img src="{{ asset('storage/' . $akomodasi->foto) }}" class="img-fluid rounded" style="max-height: 70px; width: auto;" alt="{{ $akomodasi->nama }}">
                                @else
                                    <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center" style="height: 70px; width: 70px;">
                                        <i class="bi bi-building text-secondary"></i>
                                    </div>
                                @endif
                                    </div>
                                    
                                    <h5 class="mb-1">{{ $akomodasi->nama }}</h5>
                                    <p class="text-muted mb-2"><i class="bi bi-tag me-1"></i>{{ $akomodasi->tipe }}</p>
                                    
                                    @if($akomodasi->lokasi)
                                    <p class="small mb-3">
                                        <i class="bi bi-geo-alt me-1 text-muted"></i>{{ $akomodasi->lokasi }}
                                    </p>
                                    @endif
                                    
                                    <div class="d-flex justify-content-between border-top pt-3 mt-3">
                                        <span>Harga per {{ $akomodasi->tipe == 'Penginapan' ? 'malam' : 'hari' }}:</span>
                                        <span class="fw-bold">Rp {{ number_format($akomodasi->harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-7">
                            <form action="{{ route('bayar.proses', ['id' => $akomodasi->id]) }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama') }}" required>
                                    @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control @error('telepon') is-invalid @enderror" 
                                           id="telepon" name="telepon" value="{{ old('telepon') }}" required>
                                    @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                @if($akomodasi->tipe == 'Penginapan')
                                <div class="mb-3">
                                    <label for="jumlah_malam" class="form-label">Jumlah Malam</label>
                                    <select class="form-select @error('jumlah_malam') is-invalid @enderror" 
                                            id="jumlah_malam" name="jumlah_malam" required>
                                        @for($i = 1; $i <= 14; $i++)
                                        <option value="{{ $i }}" {{ old('jumlah_malam') == $i ? 'selected' : '' }}>{{ $i }} malam</option>
                                        @endfor
                                    </select>
                                    @error('jumlah_malam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tanggal_masuk" class="form-label">Tanggal Check-in</label>
                                        <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" 
                                               id="tanggal_masuk" name="tanggal_masuk" 
                                               value="{{ old('tanggal_masuk', date('Y-m-d', strtotime('+1 day'))) }}" 
                                               min="{{ date('Y-m-d') }}" required>
                                        @error('tanggal_masuk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tanggal_keluar" class="form-label">Tanggal Check-out</label>
                                        <input type="date" class="form-control @error('tanggal_keluar') is-invalid @enderror" 
                                               id="tanggal_keluar" name="tanggal_keluar" 
                                               value="{{ old('tanggal_keluar', date('Y-m-d', strtotime('+2 days'))) }}" 
                                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" readonly>
                                        @error('tanggal_keluar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                @elseif($akomodasi->tipe == 'Kendaraan')
                                <div class="mb-3">
                                    <label for="jumlah_hari" class="form-label">Jumlah Hari</label>
                                    <select class="form-select @error('jumlah_hari') is-invalid @enderror" 
                                            id="jumlah_hari" name="jumlah_hari" required>
                                        @for($i = 1; $i <= 14; $i++)
                                        <option value="{{ $i }}" {{ old('jumlah_hari') == $i ? 'selected' : '' }}>{{ $i }} hari</option>
                                        @endfor
                                    </select>
                                    @error('jumlah_hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                        <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                               id="tanggal_mulai" name="tanggal_mulai" 
                                               value="{{ old('tanggal_mulai', date('Y-m-d', strtotime('+1 day'))) }}" 
                                               min="{{ date('Y-m-d') }}" required>
                                        @error('tanggal_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                        <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                               id="tanggal_selesai" name="tanggal_selesai" 
                                               value="{{ old('tanggal_selesai', date('Y-m-d', strtotime('+2 days'))) }}" 
                                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" readonly>
                                        @error('tanggal_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                @endif
                                
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Total Pembayaran</h6>
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <span>Harga per {{ $akomodasi->tipe == 'Penginapan' ? 'malam' : 'hari' }}</span><br>
                                                <span class="text-muted small">× <span id="durasi-display">1</span> {{ $akomodasi->tipe == 'Penginapan' ? 'malam' : 'hari' }}</span>
                                            </div>
                                            <div class="text-end">
                                                <span>Rp {{ number_format($akomodasi->harga, 0, ',', '.') }}</span><br>
                                                <strong id="total-display">Rp {{ number_format($akomodasi->harga, 0, ',', '.') }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-credit-card me-2"></i>Lanjutkan ke Pembayaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($akomodasi->tipe == 'Penginapan')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jumlahMalamSelect = document.getElementById('jumlah_malam');
        const tanggalMasukInput = document.getElementById('tanggal_masuk');
        const tanggalKeluarInput = document.getElementById('tanggal_keluar');
        const durasiDisplay = document.getElementById('durasi-display');
        const totalDisplay = document.getElementById('total-display');
        const hargaPerMalam = {{ $akomodasi->harga }};
        
        // Update total when duration changes
        jumlahMalamSelect.addEventListener('change', function() {
            updateTotal();
            updateTanggalKeluar();
        });
        
        // Update checkout date when check-in date changes
        tanggalMasukInput.addEventListener('change', function() {
            updateTanggalKeluar();
        });
        
        function updateTotal() {
            const jumlahMalam = parseInt(jumlahMalamSelect.value);
            const total = jumlahMalam * hargaPerMalam;
            
            durasiDisplay.textContent = jumlahMalam;
            totalDisplay.textContent = 'Rp ' + numberFormat(total);
        }
        
        function updateTanggalKeluar() {
            const tanggalMasuk = new Date(tanggalMasukInput.value);
            const jumlahMalam = parseInt(jumlahMalamSelect.value);
            
            if (!isNaN(tanggalMasuk.getTime())) {
                const tanggalKeluar = new Date(tanggalMasuk);
                tanggalKeluar.setDate(tanggalKeluar.getDate() + parseInt(jumlahMalam));
                
                const year = tanggalKeluar.getFullYear();
                const month = String(tanggalKeluar.getMonth() + 1).padStart(2, '0');
                const day = String(tanggalKeluar.getDate()).padStart(2, '0');
                
                tanggalKeluarInput.value = `${year}-${month}-${day}`;
            }
        }
        
        function numberFormat(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }
        
        // Initial update
        updateTotal();
        updateTanggalKeluar();
    });
</script>
@elseif($akomodasi->tipe == 'Kendaraan')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jumlahHariSelect = document.getElementById('jumlah_hari');
        const tanggalMulaiInput = document.getElementById('tanggal_mulai');
        const tanggalSelesaiInput = document.getElementById('tanggal_selesai');
        const durasiDisplay = document.getElementById('durasi-display');
        const totalDisplay = document.getElementById('total-display');
        const hargaPerHari = {{ $akomodasi->harga }};
        
        // Update total when duration changes
        jumlahHariSelect.addEventListener('change', function() {
            updateTotal();
            updateTanggalSelesai();
        });
        
        // Update end date when start date changes
        tanggalMulaiInput.addEventListener('change', function() {
            updateTanggalSelesai();
        });
        
        function updateTotal() {
            const jumlahHari = parseInt(jumlahHariSelect.value);
            const total = jumlahHari * hargaPerHari;
            
            durasiDisplay.textContent = jumlahHari;
            totalDisplay.textContent = 'Rp ' + numberFormat(total);
        }
        
        function updateTanggalSelesai() {
            const tanggalMulai = new Date(tanggalMulaiInput.value);
            const jumlahHari = parseInt(jumlahHariSelect.value);
            
            if (!isNaN(tanggalMulai.getTime())) {
                const tanggalSelesai = new Date(tanggalMulai);
                tanggalSelesai.setDate(tanggalSelesai.getDate() + parseInt(jumlahHari));
                
                const year = tanggalSelesai.getFullYear();
                const month = String(tanggalSelesai.getMonth() + 1).padStart(2, '0');
                const day = String(tanggalSelesai.getDate()).padStart(2, '0');
                
                tanggalSelesaiInput.value = `${year}-${month}-${day}`;
            }
        }
        
        function numberFormat(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }
        
        // Initial update
        updateTotal();
        updateTanggalSelesai();
    });
</script>
@endif
@endsection