@extends('admin.layout')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>🏷️ Daftar Kategori</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori Baru</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Produk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <strong>{{ $category->name }}</strong>
                            @if($category->description)
                                <br>
                                <small style="color: #999;">{{ Str::limit($category->description, 50) }}</small>
                            @endif
                        </td>
                        <td><code style="background: #f3f4f6; padding: 4px 8px; border-radius: 3px;">{{ $category->slug }}</code></td>
                        <td>{{ $category->products()->count() }} produk</td>
                        <td>
                            @if($category->is_active)
                                <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 3px; font-size: 12px;">✓ Aktif</span>
                            @else
                                <span style="background: #f3f4f6; color: #666; padding: 4px 8px; border-radius: 3px; font-size: 12px;">✗ Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-edit">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display: inline;" onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                            📭 Belum ada kategori
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="pagination">
            @if($categories->onFirstPage())
                <span>&laquo;</span>
            @else
                <a href="{{ $categories->previousPageUrl() }}">&laquo;</a>
            @endif

            @foreach($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                @if($page == $categories->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}">&raquo;</a>
            @else
                <span>&raquo;</span>
            @endif
        </div>
    @endif
</div>
@endsection
