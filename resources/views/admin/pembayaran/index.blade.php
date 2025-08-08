@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Daftar Pembayaran - {{ $akomodasi->nama }}</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Total</th>
                <th>Status</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayarans as $pembayaran)
                <tr>
                    <td>{{ $pembayaran->nama }}</td>
                    <td>{{ $pembayaran->email }}</td>
                    <td>{{ $pembayaran->telepon }}</td>
                    <td>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $pembayaran->status == 'settlement' ? 'success' : ($pembayaran->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($pembayaran->status) }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.pembayaran.update', $pembayaran->id) }}" method="POST">
                            @csrf
                            <select name="status" class="form-control d-inline-block w-auto">
                                <option value="pending" {{ $pembayaran->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="settlement" {{ $pembayaran->status == 'settlement' ? 'selected' : '' }}>Berhasil</option>
                                <option value="cancel" {{ $pembayaran->status == 'cancel' ? 'selected' : '' }}>Dibatalkan</option>
                                <option value="expire" {{ $pembayaran->status == 'expire' ? 'selected' : '' }}>Kedaluwarsa</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection