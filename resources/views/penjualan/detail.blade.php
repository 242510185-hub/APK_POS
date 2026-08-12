@extends('layouts.app')

@section('title', 'Detail Penjualan - Toko Hoodie')

@section('content')

@include('layouts.navbar')

<!-- Custom Style Selaras dengan Tema Dashboard Toko Hoodie -->
<style>
    body {
        background-color: #f8f9fa;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    
    /* Header Banner Gradasi Hijau Modern */
    .dashboard-header-bg {
        background: linear-gradient(135deg, #2b5c53 0%, #4a8b71 50%, #68a98b 100%);
        border-radius: 20px;
        color: #ffffff;
    }
    .badge-soft-light {
        background-color: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-weight: 500;
    }
    .card-hoodie {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        background-color: #ffffff;
    }
    
    /* Styling Tabel Item */
    .table-hoodie {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-hoodie th {
        background-color: #f3f4f6;
        color: #374151;
        font-weight: 600;
        border-top: none;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 16px;
    }
    .table-hoodie td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }
    
    /* Media Gambar Produk */
    .product-img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }
    
    /* Avatar Bulat Inisial Kasir */
    .avatar-circle {
        width: 36px;
        height: 36px;
        background-color: #1b4d3e;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .detail-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        font-weight: 600;
    }
    
    /* Tombol Utama Hijau Pekat */
    .btn-header-dark {
        background-color: #103b32;
        color: #ffffff;
        border: none;
    }
    .btn-header-dark:hover {
        background-color: #0a2721;
        color: #ffffff;
    }
</style>

<div class="container py-4">
    <!-- Header Page Hijau Gradasi Elegan -->
    <div class="dashboard-header-bg p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fs-7">Detail Transaksi</span>
                <h1 class="h2 fw-bold mb-1 text-white">Nota Penjualan #{{ $sale->id }}</h1>
                <p class="text-white opacity-75 mb-0 fs-6">Rincian item produk dan ringkasan pembayaran transaksi kasir.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('penjualan.index') }}" class="btn btn-light px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 text-dark">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                
                @can('update', $sale)
                    <a href="{{ route('penjualan.edit', $sale) }}" class="btn btn-warning px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2 text-dark">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Ringkasan Informasi Transaksi & Kasir -->
    <div class="row g-3 mb-4">
        {{-- Penanggung Jawab / Kasir --}}
        <div class="col-md-4">
            <div class="card card-hoodie p-3 h-100">
                <span class="detail-label mb-2">Kasir / User</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar-circle">
                        {{ strtoupper(substr($sale->user->name ?? 'K', 0, 1)) }}
                    </span>
                    <div>
                        <div class="fw-bold text-dark">{{ $sale->user->name ?? 'Kasir' }}</div>
                        <small class="text-muted">Staff Penjualan</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tanggal Transaksi --}}
        <div class="col-md-4">
            <div class="card card-hoodie p-3 h-100">
                <span class="detail-label mb-2">Tanggal & Waktu</span>
                <div class="fw-bold text-dark fs-6">
                    {{ $sale->created_at->translatedFormat('d F Y') }}
                </div>
                <small class="text-muted">{{ $sale->created_at->translatedFormat('H:i:s') }} WIB</small>
            </div>
        </div>

        {{-- Total Pembayaran --}}
        <div class="col-md-4">
            <div class="card card-hoodie p-3 h-100 border-start border-4 border-success">
                <span class="detail-label mb-1 text-success">Total Pembayaran</span>
                <div class="fs-4 fw-bold text-dark">
                    Rp {{ number_format($sale->total_pembayaran, 0, ',', '.') }}
                </div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="badge bg-light text-dark border fw-normal">
                        {{ strtoupper($sale->metode_pembayaran ?? 'CASH') }}
                    </span>
                    <span class="badge bg-success rounded-pill px-3 py-1">
                        {{ ucfirst($sale->status ?? 'Selesai') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Utama Berisi Tabel Item Penjualan -->
    <div class="card card-hoodie p-2">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold mb-0 text-dark">Daftar Item Dibeli</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-hoodie align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 50px;">#</th>
                            <th scope="col" style="width: 70px;">Foto</th>
                            <th scope="col">Nama Produk Hoodie</th>
                            <th scope="col" class="text-center">Kuantitas</th>
                            <th scope="col">Harga Satuan</th>
                            <th scope="col" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sale->itempenjualan as $item)
                        <tr>
                            <td class="fw-medium text-secondary">{{ $loop->iteration }}</td>
                            <td>
                                @if(optional($item->produk)->foto)
                                    <img src="{{ asset('storage/' . $item->produk->foto) }}" alt="{{ $item->produk->nama }}" class="product-img">
                                @else
                                    <div class="product-img bg-light d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">{{ $item->produk->nama ?? 'Produk Tidak Ditemukan' }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3 py-1 fw-normal">
                                    {{ $item->kuantitas ?? 1 }} pcs
                                </span>
                            </td>
                            <td class="text-secondary">Rp {{ number_format($item->produk->harga_jual ?? 0, 0, ',', '.') }}</td>
                            <td class="fw-bold text-dark text-end">
                                Rp {{ number_format($item->subtotal ?? (($item->produk->harga_jual ?? 0) * ($item->kuantitas ?? 1)), 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-muted text-center py-4">
                                Tidak ada rincian item untuk transaksi ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection