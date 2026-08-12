@extends('layouts.app')

@section('title', 'Point of Sales (POS) - Toko Hoodie')

@section('content')

@include('layouts.navbar')

<!-- Custom Style Selaras dengan Tema Dashboard Toko Hoodie -->
<style>
    body {
        background-color: #f8f9fa;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    /* Banner Header Gradasi Hijau Sesuai Foto */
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
    /* Style Tabel Kasir & Produk */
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
    /* Style Scrollbar Katalog */
    .product-scroll-container {
        max-height: 60vh;
        overflow-y: auto;
        padding-right: 4px;
    }
    .product-scroll-container::-webkit-scrollbar {
        width: 6px;
    }
    .product-scroll-container::-webkit-scrollbar-thumb {
        background-color: #d1d5db;
        border-radius: 4px;
    }
    /* Style Avatar Inisial */
    .avatar-initial {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #1e4d40;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 13px;
    }
    /* Button Custom sesuai foto */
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
    <!-- Header Page Hijau Gradasi Elegan Sesuai Foto -->
    <div class="dashboard-header-bg p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-3 fs-7">POS System</span>
                <h1 class="h2 fw-bold mb-2 text-white">Kasir & Transaksi Baru</h1>
                <p class="text-white opacity-75 mb-0 fs-6">Pilih produk hoodie, atur jumlah, dan selesaikan transaksi kasir dengan cepat.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Badge Hari & Tanggal -->
                <div class="badge badge-soft-light px-3 py-2 fs-6 rounded-3 d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-event"></i>
                    <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>
                
                <a href="{{ route('penjualan.index') }}" class="btn btn-header-dark px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Penanganan Alert Error / Flash Message --}}
    @if(session('errors'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('errors') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- ===== KATALOG PRODUK (SISI KIRI) ===== --}}
        <div class="col-lg-6">
            <div class="card card-hoodie h-100 p-2">
                <div class="card-body p-3">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 text-dark">Katalog Produk Hoodie</h5>
                    </div>

                    {{-- Form Pencarian Produk --}}
                    <form method="GET" action="{{ route('penjualan.create') }}" class="mb-3">
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Cari nama atau deskripsi produk..."
                                onkeyup="this.form.submit()">
                            <button class="btn btn-outline-secondary px-3" type="submit">Cari</button>
                            @if(request('search'))
                                <a href="{{ route('penjualan.create') }}" class="btn btn-outline-danger" title="Reset Search">&times;</a>
                            @endif
                        </div>
                    </form>

                    {{-- List Produk dengan Scrollbar --}}
                    <div class="product-scroll-container">
                        @forelse ($products as $product)
                            <form method="POST" action="{{ route('itempenjualan.store') }}" class="row g-2 align-items-center mb-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                {{-- Kartu/Info Ringkas Produk --}}
                                <div class="col-7">
                                    <div class="p-2 border rounded-3 bg-white d-flex align-items-center gap-3 shadow-sm">
                                        @if($product->foto)
                                            <img src="{{ asset('storage/'.$product->foto) }}"
                                                 alt="{{ $product->nama }}"
                                                 class="rounded-3"
                                                 style="width:48px; height:48px; object-fit:cover;">
                                        @else
                                            <div class="rounded-3 bg-secondary text-white d-flex align-items-center justify-content-center fw-bold" style="width:48px; height:48px;">
                                                {{ strtoupper(substr($product->nama, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="overflow-hidden">
                                            <div class="fw-semibold text-dark text-truncate" title="{{ $product->nama }}">
                                                {{ $product->nama }}
                                            </div>
                                            <div class="text-dark fw-bold small">
                                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Input Kuantitas --}}
                                <div class="col-3">
                                    <input type="number"
                                           name="quantity"
                                           value="1"
                                           min="1"
                                           class="form-control text-center"
                                           {{ ($sale->status ?? '') === 'COMPLETED' ? 'readonly' : '' }}>
                                </div>

                                {{-- Tombol Tambah --}}
                                <div class="col-2">
                                    <button
                                        type="submit"
                                        class="btn btn-success w-100 fw-bold {{ ($sale->status ?? '') === 'COMPLETED' ? 'disabled' : '' }}"
                                        {{ ($sale->status ?? '') === 'COMPLETED' ? 'disabled' : '' }}>
                                        +
                                    </button>
                                </div>
                            </form>
                        @empty
                            <div class="text-center text-muted py-5">
                                <p class="mb-0">Tidak ada produk ditemukan.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>

        {{-- ===== KERANJANG & CHECKOUT (SISI KANAN) ===== --}}
        <div class="col-lg-6">
            <div class="card card-hoodie p-2">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 text-dark">Keranjang Belanja</h5>
                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                            {{ count($sale->itempenjualan ?? []) }} Item
                        </span>
                    </div>

                    {{-- Tabel Item Belanja --}}
                    <div class="table-responsive mb-3" style="max-height: 38vh; overflow-y: auto;">
                        <table class="table table-hover table-hoodie align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col" style="width: 80px;">Qty</th>
                                    <th scope="col">Subtotal</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sale->itempenjualan ?? [] as $item)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $item->produk->nama }}</td>
                                        <td>Rp {{ number_format($item->produk->harga_jual, 0, ',', '.') }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('itempenjualan.update', $item->id) }}">
                                                @csrf 
                                                @method('PUT')
                                                <input type="number"
                                                       name="quantity"
                                                       value="{{ $item->kuantitas }}"
                                                       min="1"
                                                       class="form-control form-control-sm text-center px-1"
                                                       onchange="this.form.submit()"
                                                       {{ ($sale->status ?? '') === 'COMPLETED' ? 'readonly' : '' }}>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            @can('delete', $item)
                                                <form method="POST" action="{{ route('itempenjualan.destroy', $item->id) }}">
                                                    @csrf 
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm px-2 py-1" title="Hapus Item" {{ ($sale->status ?? '') === 'COMPLETED' ? 'disabled' : '' }}>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Keranjang masih kosong. Tambahkan item dari katalog.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Ringkasan Total & Form Pembayaran --}}
                    <div class="bg-light p-3 rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold">Total Pembayaran:</span>
                            <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($sale->total_pembayaran ?? 0, 0, ',', '.') }}</h3>
                        </div>

                        <form method="POST" 
                              action="{{ route('penjualan.update', $sale->id ?? 0) }}"
                              onsubmit="return confirm('Yakin ingin memproses checkout transaksi ini?')" 
                              class="mb-2">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select" required {{ ($sale->status ?? '') === 'COMPLETED' ? 'disabled' : '' }}>
                                    <option value="">-- Pilih Metode Pembayaran --</option>
                                    <option value="CASH" {{ ($sale->metode_pembayaran ?? '') === 'CASH' ? 'selected' : '' }}>CASH / Tunai</option>
                                    <option value="QRIS" {{ ($sale->metode_pembayaran ?? '') === 'QRIS' ? 'selected' : '' }}>QRIS / Nontunai</option>
                                </select>
                            </div>

                            <button type="submit" 
                                    class="btn btn-success w-100 py-2 fw-bold shadow-sm" 
                                    {{ ($sale->status ?? '') === 'COMPLETED' ? 'disabled' : '' }}>
                                Proses Checkout
                            </button>
                        </form>

                        @can('delete', $sale)
                            <form action="{{ route('penjualan.destroy', $sale->id) }}"
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100 border-0 fw-semibold text-center mt-1">
                                    Batalkan Transaksi
                                </button>
                            </form>
                        @endcan
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection