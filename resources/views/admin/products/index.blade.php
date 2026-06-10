@extends('admin.layout')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>📦 Daftar Produk</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk Baru</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>SKU</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <br>
                            <small style="color: #999;">{{ Str::limit($product->description, 50) }}</small>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td><code style="background: #f3f4f6; padding: 4px 8px; border-radius: 3px;">{{ $product->sku }}</code></td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stock < 5)
                                <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 3px; font-size: 12px;">
                                    ⚠️ {{ $product->stock }} unit
                                </span>
                            @else
                                {{ $product->stock }} unit
                            @endif
                        </td>
                        <td>
                            @if($product->is_active)
                                <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 3px; font-size: 12px;">✓ Aktif</span>
                            @else
                                <span style="background: #f3f4f6; color: #666; padding: 4px 8px; border-radius: 3px; font-size: 12px;">✗ Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-edit">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                            📭 Belum ada produk
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="pagination">
            @if($products->onFirstPage())
                <span>&laquo;</span>
            @else
                <a href="{{ $products->previousPageUrl() }}">&laquo;</a>
            @endif

            @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if($page == $products->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}">&raquo;</a>
            @else
                <span>&raquo;</span>
            @endif
        </div>
    @endif
</div>
@endsection
