@extends('layouts.app')

@section('title', 'Tambah User - Toko Hoodie')

@section('content')

@include('layouts.navbar')

<!-- Custom Style Tambahan Sesuai Tema Dashboard Toko Hoodie -->
<style>
    body {
        background-color: #f8f9fa;
    }
    .dashboard-header-bg {
        background: linear-gradient(135deg, #134e5e 0%, #71b280 100%);
        border-radius: 16px;
        color: #ffffff;
    }
    .card-hoodie {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }
    .badge-soft-light {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }
</style>

<div class="container py-4">
    <!-- Header Page Hijau Gradasi Elegan -->
    <div class="dashboard-header-bg p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fw-semibold">User Management</span>
                <h1 class="h2 fw-bold mb-1 text-white">Tambah User Baru</h1>
                <p class="text-white opacity-75 mb-0">Lengkapi formulir di bawah ini untuk menambahkan akun pengguna baru ke sistem.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('admin.users') }}" class="btn btn-outline-light px-4 py-2 fw-semibold rounded-3">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Card Utama Form -->
    <div class="card card-hoodie">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                
                {{-- Form Partial --}}
                @include('users._form')

            </form>
        </div>
    </div>
</div>

@endsection