@extends('layouts.app')

@section('title', 'Manajemen Penjualan - Toko Hoodie')

@section('content')

@include('layouts.navbar')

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
    
    /* Styling Tabel Transaksi */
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
    
    /* Avatar Bulat Inisial Kasir */
    .avatar-circle {
        width: 32px;
        height: 32px;
        background-color: #1b4d3e;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.8rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fs-7">Transaction System</span>
                <h1 class="h2 fw-bold mb-1 text-white">Riwayat & Transaksi Penjualan</h1>
                <p class="text-white opacity-75 mb-0 fs-6">Kelola riwayat transaksi kasir, metode pembayaran, dan status penjualan toko Anda.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="badge badge-soft-light px-3 py-2 fs-6 rounded-3 d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-event"></i>
                    <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>
                
                <a href="{{ route('penjualan.create') }}" class="btn btn-header-dark px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2">
                    <i class="bi bi-plus-lg"></i> Transaksi Baru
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

    <div class="card card-hoodie p-2">
        <div class="card-body p-4">
            
            {{-- Form Pencarian --}}
            <form action="{{ route('penjualan.index') }}" method="GET" class="mb-4">
                <div class="row g-2 justify-content-end">
                    <div class="col-md-5 col-lg-4">
                        <div class="input-group">
                            <input 
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Cari transaksi..."
                            >
                            <button class="btn btn-outline-secondary px-3" type="submit">
                                Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('penjualan.index') }}" class="btn btn-outline-danger" title="Reset Search">
                                    &times;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            {{-- Tabel Data Penjualan --}}
            <div class="table-responsive">
                <table class="table table-hover table-hoodie align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 50px;">#</th>
                            <th scope="col">Tanggal Transaksi</th>
                            <th scope="col">Kasir</th>
                            <th scope="col">Total Pembayaran</th>
                            <th scope="col">Metode Pembayaran</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-end" style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td class="fw-medium text-secondary">{{ $sales->firstItem() + $loop->index }}</td>
                            <td class="text-dark">
                                <div class="fw-semibold">{{ $sale->created_at->translatedFormat('d M Y') }}</div>
                                <small class="text-muted">{{ $sale->created_at->translatedFormat('H:i:s') }} WIB</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-circle">
                                        {{ strtoupper(substr($sale->user->name ?? 'K', 0, 1)) }}
                                    </span>
                                    <span class="text-secondary small fw-medium">{{ $sale->user->name ?? 'Kasir' }}</span>
                                </div>
                            </td>
                            <td class="fw-bold text-dark">Rp {{ number_format($sale->total_pembayaran, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal">
                                    {{ strtoupper($sale->metode_pembayaran) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if(in_array(strtolower($sale->status), ['selesai', 'lunas', 'completed']))
                                    <span class="badge bg-success px-3 py-1 rounded-pill">Selesai</span>
                                @elseif(strtolower($sale->status) == 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">Pending</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-1 rounded-pill">{{ ucfirst($sale->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <a href="{{ route('penjualan.show', $sale) }}" class="btn btn-sm btn-soft-info fw-semibold rounded-2 px-2 py-1">
                                        Detail
                                    </a>

                                    @can('update', $sale)
                                        <a href="{{ route('penjualan.edit', $sale) }}" class="btn btn-sm btn-soft-warning fw-semibold rounded-2 px-2 py-1">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $sale)
                                        <form action="{{ route('penjualan.destroy', $sale) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger fw-semibold rounded-2 px-2 py-1" onclick="return confirm('Apakah anda yakin akan menghapus penjualan ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-muted text-center py-4">
                                Data transaksi penjualan tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            @if(method_exists($sales, 'links'))
                <div class="mt-4">
                    {{ $sales->links() }}
                </div>
            @endif

        </div>
    </div>
</div>

@endsection