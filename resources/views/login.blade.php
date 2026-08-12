@extends('layouts.app')

@section('title', 'Login - Toko Hoodie POS')

@section('content')

<!-- Custom Style Selaras dengan Tema Dashboard Toko Hoodie -->
<style>
    body {
        background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
        min-height: 100vh;
    }
    .login-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
        background-color: #ffffff;
        width: 100%;
        max-width: 420px;
    }
    .brand-logo-icon {
        width: 48px;
        height: 48px;
        background-color: #111827;
        color: #ffffff;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
</style>

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card login-card p-4 p-sm-5">
        
        <!-- Brand Header -->
        <div class="text-center mb-4">
            <div class="brand-logo-icon shadow-sm">
                <i class="bi bi-shop"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Toko Hoodie POS</h4>
            <p class="text-muted small mb-0">Masukkan akun kasir/admin Anda untuk masuk</p>
        </div>

        {{-- Penanganan Flash Alert --}}
        @if(session('errors') && !is_object(session('errors')))
            <div class="alert alert-danger alert-dismissible fade show border-0 small rounded-3 mb-3" role="alert">
                {{ session('errors') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('auth') }}" method="POST">
            @csrf

            <!-- Field Email -->
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        class="form-control border-start-0 bg-light @error('email') is-invalid @enderror" 
                        placeholder="nama@email.com"
                        required
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="invalid-feedback d-block small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Field Password -->
            <div class="mb-4">
                <label class="form-label small fw-semibold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control border-start-0 bg-light @error('password') is-invalid @enderror" 
                        placeholder="••••••••"
                        required
                    >
                </div>
                @error('password')
                    <div class="invalid-feedback d-block small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold rounded-3 shadow-sm mb-3">
                Masuk ke Aplikasi
            </button>

            <div class="text-center">
                <small class="text-muted">&copy; {{ date('Y') }} Toko Hoodie. All rights reserved.</small>
            </div>
        </form>

    </div>
</div>

@endsection