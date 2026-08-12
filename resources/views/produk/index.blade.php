@extends('layouts.app')

@section('title', 'Manajemen Produk - Toko Hoodie')

@section('content')

@include('layouts.navbar')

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
    .product-img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }
    .avatar-circle {
        width: 28px;
        height: 28px;
        background-color: #134e5e;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.75rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-custom-green {
        background-color: #134e5e;
        border-color: #134e5e;
        color: #ffffff;
    }
    .btn-custom-green:hover {
        background-color: #0e3b48;
        border-color: #0e3b48;
        color: #ffffff;
    }

    /* Style Tombol Aksi Soft & Elegan */
    .btn-soft-info {
        background-color: #e0f2fe;
        color: #0369a1;
        border: none;
    }
    .btn-soft-info:hover {
        background-color: #bae6fd;
        color: #0284c7;
    }
    .btn-soft-warning {
        background-color: #fef3c7;
        color: #b45309;
        border: none;
    }
    .btn-soft-warning:hover {
        background-color: #fde68a;
        color: #d97706;
    }
    .btn-soft-danger {
        background-color: #fee2e2;
        color: #b91c1c;
        border: none;
    }
    .btn-soft-danger:hover {
        background-color: #fecaca;
        color: #dc2626;
    }
</style>

<div class="container py-4">
    <div class="dashboard-header-bg p-4 p-md-5 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fw-semibold">Inventory System</span>
                <h1 class="h2 fw-bold mb-1 text-white">Daftar Produk Hoodie</h1>
                <p class="text-white opacity-75 mb-0">Kelola daftar produk, pembaruan stok, serta harga jual dan beli toko Anda.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex flex-column flex-sm-row align-items-sm-center gap-2">
                <span class="badge badge-soft-light px-3 py-2 fs-6 rounded-pill backdrop-blur">
                    <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
                @can('create', App\Models\Produk::class)
                    <a href="{{ route('produk.create') }}" class="btn btn-custom-green px-4 py-2 fw-semibold rounded-3 shadow-sm text-nowrap">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <div class="card card-hoodie">
        <div class="card-body p-4">
            
            {{-- Form Pencarian --}}
            <form action="{{ route('produk.index') }}" method="GET" class="mb-4">
                <div class="row g-2 justify-content-end">
                    <div class="col-md-5 col-lg-4">
                        <div class="input-group">
                            <input 
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Cari nama atau deskripsi produk..."
                            >
                            <button class="btn btn-outline-secondary" type="submit">
                                Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('produk.index') }}" class="btn btn-outline-danger" title="Reset Search">
                                    &times;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            {{-- Tabel Data Produk --}}
            <div class="table-responsive">
                <table class="table table-hover table-hoodie align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 50px;">#</th>
                            <th scope="col" style="width: 70px;">Foto</th>
                            <th scope="col">Nama Hoodie</th>
                            <th scope="col">Penanggung Jawab</th>
                            <th scope="col">Harga Beli</th>
                            <th scope="col">Harga Jual</th>
                            <th scope="col" class="text-center">Stok</th>
                            <th scope="col" class="text-end" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr>
                            <td class="fw-medium text-secondary">{{ $products->firstItem() + $loop->index }}</td>
                            <td>
                                @if($product->foto)
                                    <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama }}" class="product-img">
                                @else
                                    <div class="product-img bg-light d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">{{ $product->nama }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-circle">
                                        {{ strtoupper(substr($product->user->name ?? 'S', 0, 1)) }}
                                    </span>
                                    <span class="text-secondary small">{{ $product->user->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td class="text-secondary">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                            <td class="fw-semibold text-dark">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($product->stok <= 5)
                                    <span class="badge bg-warning text-dark">{{ $product->stok }} pcs</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stok }} pcs</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @can('update', $product)
                                        <a href="{{ route('produk.show', $product) }}" class="btn btn-sm btn-soft-info fw-semibold rounded-2 px-2 py-1">
                                            Detail
                                        </a>
                                        <a href="{{ route('produk.edit', $product) }}" class="btn btn-sm btn-soft-warning fw-semibold rounded-2 px-2 py-1">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $product)
                                        <form action="{{ route('produk.destroy', $product) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger fw-semibold rounded-2 px-2 py-1" onclick="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-muted text-center py-4">
                                Data produk tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            @if(method_exists($products, 'links'))
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
</div>

@endsection