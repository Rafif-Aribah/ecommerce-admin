@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-card-label">Total Produk</div>
        <p class="stat-card-value">{{ $totalProducts }}</p>
    </div>

    <div class="stat-card success">
        <div class="stat-card-label">Produk Aktif</div>
        <p class="stat-card-value">{{ $activeProducts }}</p>
    </div>

    <div class="stat-card warning">
        <div class="stat-card-label">Stok Rendah (&lt;5)</div>
        <p class="stat-card-value">{{ $lowStockProducts }}</p>
    </div>

    <div class="stat-card primary">
        <div class="stat-card-label">Total Kategori</div>
        <p class="stat-card-value">{{ $totalCategories }}</p>
    </div>

    <div class="stat-card success">
        <div class="stat-card-label">Total User</div>
        <p class="stat-card-value">{{ $totalUsers }}</p>
    </div>

    <div class="stat-card danger">
        <div class="stat-card-label">Total Admin</div>
        <p class="stat-card-value">{{ $totalAdmins }}</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
    <!-- Recent Products -->
    <div class="card">
        <div class="card-header">
            <h2>📦 Produk Terbaru</h2>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="text-decoration: none;">Lihat Semua</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }} unit</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999;">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Top Products -->
    <div class="card">
        <div class="card-header">
            <h2>⭐ Produk Top</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Views</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td><strong>{{ $product->views_count }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #999;">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2>🎯 Aksi Cepat</h2>
    </div>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kelola Produk</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kelola Kategori</a>
    </div>
</div>
@endsection
