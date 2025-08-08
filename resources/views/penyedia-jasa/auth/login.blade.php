@extends('penyedia-jasa.layouts.auth')

@section('title', 'Login Penyedia Jasa')

@section('content')
<h4 class="text-center mb-4">Masuk sebagai Penyedia Jasa</h4>

<form method="POST" action="{{ route('penyedia-jasa.login') }}">
    @csrf
    
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0" style="border-radius: 25px 0 0 25px;">
                <i class="fas fa-envelope text-muted"></i>
            </span>
            <input type="email" 
                   class="form-control border-start-0" 
                   id="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus
                   style="border-radius: 0 25px 25px 0;"
                   placeholder="Masukkan email Anda">
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0" style="border-radius: 25px 0 0 25px;">
                <i class="fas fa-lock text-muted"></i>
            </span>
            <input type="password" 
                   class="form-control border-start-0" 
                   id="password" 
                   name="password" 
                   required
                   style="border-radius: 0 25px 25px 0;"
                   placeholder="Masukkan password Anda">
        </div>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label" for="remember">
            Ingat saya
        </label>
    </div>

    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt"></i> Masuk
        </button>
    </div>
</form>



<hr class="my-4">

<div class="text-center">
    <small class="text-muted">
        <i class="fas fa-info-circle"></i> 
        Khusus untuk akun penyedia jasa yang telah terdaftar
    </small>
</div>
@endsection
