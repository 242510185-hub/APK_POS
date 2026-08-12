@extends('layouts.app')

@section('title', 'Manajemen Users - Toko Hoodie')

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
    
    /* Styling Tabel Pengguna */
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
                <span class="badge badge-soft-light px-3 py-1 rounded-pill mb-2 fs-7">User Management</span>
                <h1 class="h2 fw-bold mb-1 text-white">Daftar Pengguna</h1>
                <p class="text-white opacity-75 mb-0 fs-6">Kelola akun, peran, dan hak akses pengguna sistem Toko Hoodie Anda.</p>
            </div>
            <div>
                <a href="{{ route('admin.users.create') }}" class="btn btn-header-dark px-3 py-2 fw-semibold rounded-3 d-flex align-items-center gap-2">
                    <i class="bi bi-person-plus-fill"></i> Tambah User Baru
                </a>
            </div>
        </div>
    </div>

    <div class="card card-hoodie p-2">
        <div class="card-body p-4">
            
            {{-- Form Pencarian --}}
            <form action="{{ route('admin.users') }}" method="GET" class="mb-4">
                <div class="row g-2 justify-content-end">
                    <div class="col-md-5 col-lg-4">
                        <div class="input-group">
                            <input 
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Cari nama atau email..."
                            >
                            <button class="btn btn-outline-secondary px-3" type="submit">
                                Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.users') }}" class="btn btn-outline-danger" title="Reset Search">
                                    &times;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            {{-- Tabel Pengguna --}}
            <div class="table-responsive">
                <table class="table table-hover table-hoodie align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 50px;">#</th>
                            <th scope="col">Nama Pengguna</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col" class="text-end" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td class="fw-medium text-secondary">
                                {{ method_exists($users, 'firstItem') ? $users->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td class="fw-semibold text-dark">{{ $user->name }}</td>
                            <td class="text-secondary">{{ $user->email }}</td>
                            <td>
                                <span class="badge px-3 py-1 rounded-pill" style="background-color: #4a8b71; color: #ffffff;">
                                    {{ $user->role->name ?? 'Tanpa Role' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-soft-warning fw-semibold rounded-2 px-2 py-1">
                                        Edit Akun
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger fw-semibold rounded-2 px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-muted text-center py-4">
                                Tidak ada data pengguna yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            @if(method_exists($users, 'links'))
                <div class="mt-4">
                    {{ $users->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </div>
</div>

@endsection