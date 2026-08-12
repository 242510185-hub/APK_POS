@extends('layouts.app')

@section('title', 'Detail Produk - Toko Hoodie')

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
    .product-detail-img {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }
    .avatar-circle-lg {
        width: 40px;
        height: 40px;
        background-color: #134e5e;
        color: #ffffff;
        font-weight: 600;
        font-size: 1rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .detail-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        font-weight: 600;
    }
    .badge-soft-light {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }
</style>

<div class="container py-4">
    <!-- Header Hijau Gradasi Elegan -->
    <div class="dashboard-header-bg p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fw-semibold">Detail Informasi</span>
                <h1 class="h2 fw-bold mb-1 text-white">{{ $produk->nama }}</h1>
                <p class="text-white opacity-75 mb-0">Rincian harga, ketersediaan stok, dan penanggung jawab produk.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('produk.index') }}" class="btn btn-light px-4 py-2 fw-semibold rounded-3 shadow-sm text-nowrap">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                @can('update', $produk)
                    <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning px-4 py-2 fw-semibold rounded-3 shadow-sm text-nowrap">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Main Content Card (Grid Layout) -->
    <div class="card card-hoodie">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-center">
                
                {{-- Kolom Kiri: Foto Produk --}}
                <div class="col-md-5 text-center">
                    @if($produk->foto)
                        <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama }}" class="product-detail-img shadow-sm">
                    @else
                        <div class="product-detail-img bg-light d-flex flex-column align-items-center justify-content-center text-muted p-5">
                            <i class="bi bi-image fs-1 opacity-50 mb-2"></i>
                            <span>Tidak ada gambar produk</span>
                        </div>
                    @endif
                </div>

                {{-- Kolom Kanan: Rincian Data Produk --}}
                <div class="col-md-7">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h3 class="fw-bold text-dark mb-0">{{ $produk->nama }}</h3>
                        @if($produk->stok <= 5)
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2">Stok Menipis: {{ $produk->stok }} pcs</span>
                        @else
                            <span class="badge bg-success fs-6 px-3 py-2">Stok: {{ $produk->stok }} pcs</span>
                        @endif
                    </div>

                    <hr class="text-muted opacity-25 my-3">

                    <div class="row g-3">
                        {{-- Harga Beli --}}
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <span class="detail-label d-block mb-1">Harga Beli (Modal)</span>
                                <span class="fs-5 fw-semibold text-secondary">
                                    Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        {{-- Harga Jual --}}
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 border border-primary-subtle">
                                <span class="detail-label d-block mb-1 text-primary">Harga Jual</span>
                                <span class="fs-4 fw-bold text-primary">
                                    Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    {{-- Data Penginput / Penanggung Jawab --}}
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                        <span class="avatar-circle-lg">
                            {{ strtoupper(substr($produk->user->name ?? 'S', 0, 1)) }}
                        </span>
                        <div>
                            <span class="detail-label d-block">Penanggung Jawab / Admin</span>
                            <span class="fw-bold text-dark">{{ $produk->user->name ?? 'System' }}</span>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection