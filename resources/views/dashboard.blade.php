<!-- memanggil file app.blade.php -->
@extends('layouts.app')

<!-- mengirimkan nilai ke title untuk ditampilkan -->
@section('title', 'Dashboard Toko Hoodie')

<!-- batas awal isi konten -->
@section('content')

@include('layouts.navbar')

<!-- Custom Style Tambahan untuk Desain Toko Hoodie Modern -->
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
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-hoodie:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
    }
    .section-title {
        font-weight: 700;
        letter-spacing: -0.5px;
        color: #111827;
    }
    .table-hoodie th {
        background-color: #f3f4f6;
        color: #374151;
        font-weight: 600;
        border-top: none;
    }
    .badge-soft-light {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }
</style>

<div class="container py-4">
    <!-- Header Dashboard dengan Warna (Gradient Elegan) -->
    <div class="dashboard-header-bg p-4 p-md-5 mb-5 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fw-semibold">Overview Store</span>
                <h1 class="h2 fw-bold mb-1 text-white">RUCAS STORE</h1>
                <p class="text-white opacity-75 mb-0">Kelola inventaris dan pantau performa penjualan hoodie Anda hari ini.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <span class="badge badge-soft-light px-3 py-2 fs-6 rounded-pill backdrop-blur">
                    <i class="bi bi-calendar-event me-1"></i> {{ $tanggalHariIni->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </div>
    </div>

    @can('viewAny', App\Models\User::class)
    <!-- Today's Sales Section -->
    <div class="mb-5">
        <h4 class="section-title h5 mb-3">
            <i class="bi bi-graph-up-arrow text-success me-2"></i>Today's Sales
        </h4>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-hoodie h-100 border-start border-4" style="border-left-color: #134e5e !important;">
                    <div class="card-body p-4">
                        <span class="text-muted small text-uppercase fw-bold">Total Nilai Penjualan Hari Ini</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0">Rp {{ number_format($ringkasan['total_penjualan'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-hoodie h-100 border-start border-4 border-secondary">
                    <div class="card-body p-4">
                        <span class="text-muted small text-uppercase fw-bold">Jumlah Transaksi Hari Ini</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0">{{ number_format($ringkasan['total_transaksi'], 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Transaksi</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cash & Payment Status Section -->
    <div class="mb-5">
        <h4 class="section-title h5 mb-3">
            <i class="bi bi-wallet2 text-success me-2"></i>Cash & Payment Status
        </h4>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-hoodie h-100 border-start border-4 border-success">
                    <div class="card-body p-4">
                        <span class="text-muted small text-uppercase fw-bold">Total Pembayaran Tunai (Cash)</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0">Rp {{ number_format($ringkasan['total_cash'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-hoodie h-100 border-start border-4" style="border-left-color: #71b280 !important;">
                    <div class="card-body p-4">
                        <span class="text-muted small text-uppercase fw-bold">Total Pembayaran Non-Tunai</span>
                        <h3 class="fw-bold text-dark mt-2 mb-0">Rp {{ number_format($ringkasan['total_non_tunai'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan

    <!-- Critical Inventory Status Section -->
    <div class="mb-5">
        <h4 class="section-title h5 mb-3">
            <i class="bi bi-exclamation-triangle text-warning me-2"></i>Critical Inventory Status
        </h4>
        <div class="row g-4">
            <!-- Stok Rendah -->
            <div class="col-md-6">
                <div class="card card-hoodie h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-semibold text-secondary mb-3">Daftar Produk Stok Rendah</h5>
                        <div class="table-responsive">
                            <table class="table table-hover table-hoodie align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 10%;">#</th>
                                        <th scope="col">Nama Hoodie</th>
                                        <th scope="col" class="text-end">Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produkStokRendah as $index => $produk)
                                        <tr>
                                            <td>{{ $produkStokRendah->firstItem() + $index }}</td>
                                            <td class="fw-medium text-dark">{{ $produk->nama }}</td>
                                            <td class="text-end"><span class="badge bg-warning text-dark">{{ $produk->stok }} pcs</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-muted text-center py-4">
                                                Seluruh produk berada dalam kondisi stok aman.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $produkStokRendah->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stok Habis -->
            <div class="col-md-6">
                <div class="card card-hoodie h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-semibold text-danger mb-3">Produk Habis Stok</h5>
                        <div class="table-responsive">
                            <table class="table table-hover table-hoodie align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 10%;">#</th>
                                        <th scope="col">Nama Hoodie</th>
                                        <th scope="col" class="text-end">Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produkStokHabis as $index => $produk)
                                        <tr>
                                            <td>{{ $produkStokHabis->firstItem() + $index }}</td>
                                            <td class="fw-medium text-dark">{{ $produk->nama }}</td>
                                            <td class="text-end"><span class="badge bg-danger">Habis</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-muted text-center py-4">
                                                Tidak ada produk yang habis stok.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $produkStokHabis->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Best Sellers Products Section -->
    <div class="mb-4">
        <h4 class="section-title h5 mb-3">
            <i class="bi bi-award text-success me-2"></i>Best Sellers Products
        </h4>
        <div class="card card-hoodie">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-hoodie align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Nama Hoodie</th>
                                <th scope="col">Sisa Stok</th>
                                <th scope="col" class="text-end">Unit Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produkTerlaris as $produk)
                            <tr>
                                <td class="fw-medium text-dark">{{ $produk->nama }}</td>
                                <td>{{ $produk->stok }} pcs</td>
                                <td class="text-end fw-bold text-success">{{ $produk->total_terjual }} terjual</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-muted text-center py-4">
                                    Belum ada data penjualan produk.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- batas Akhir isi konten -->
@endsection