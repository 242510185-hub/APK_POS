@extends('layouts.app')

@section('title', 'Edit Produk - Toko Hoodie')

@section('content')

@include('layouts.navbar')

<!-- Custom Style Selaras dengan Tema Toko Hoodie -->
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
    <!-- Header Form Hijau Gradasi Elegan -->
    <div class="dashboard-header-bg p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fw-semibold">Pembaruan Data</span>
                <h1 class="h2 fw-bold mb-1 text-white">Edit Produk: {{ $produk->nama }}</h1>
                <p class="text-white opacity-75 mb-0">Ubah informasi stok, harga, atau foto produk hoodie Anda.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('produk.show', $produk) }}" class="btn btn-outline-light px-3 py-2 fw-semibold rounded-3 shadow-sm text-nowrap">
                    <i class="bi bi-eye me-1"></i> Lihat Detail
                </a>
                <a href="{{ route('produk.index') }}" class="btn btn-light px-4 py-2 fw-semibold rounded-3 shadow-sm text-nowrap">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Wadah Form (Card Utama) -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-hoodie">
                <div class="card-body p-4 p-md-5">
                    
                    <form action="{{ route('produk.update', $produk) }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        {{-- Memanggil Partial Form --}}
                        @include('Produk._form')
                        
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>

@endsection