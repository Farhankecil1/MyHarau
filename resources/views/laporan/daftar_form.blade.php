@extends('layouts.bantuan')

@section('content')
<div class="container">
    <h2>Cari Laporan Berdasarkan Nomor HP</h2>
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <form action="{{ route('laporan.daftar') }}" method="post">
        @csrf
        <div class="form-group">
            <label>Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Cari Laporan</button>
    </form>
</div>
@endsection