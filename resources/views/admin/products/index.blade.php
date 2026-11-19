@extends('admin.layouts.app')
@section('title', 'Produk')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span>Produk</nav>
    <div class="page-heading"><div><h1>Produk</h1><p>Kelola katalog dan visibilitas produk di situs.</p></div><a class="button" href="{{ route('admin.products.create') }}">＋ Produk baru</a></div>
    <section class="panel"><div class="panel-head"><div><h2>Katalog produk</h2><p>{{ $products->total() }} produk</p></div></div><div class="table-wrap"><table><thead><tr><th>Produk</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($products as $product)
            <tr><td><span class="item-title">{{ $product->name }}</span><div class="item-meta">{{ $product->changes->first()?->admin?->name ?? 'Belum ada riwayat' }} · {{ $product->changes->first()?->changed_at?->format('d M Y H:i') ?? '—' }}</div></td><td>{{ $product->price !== null ? 'Rp '.number_format((float) $product->price, 0, ',', '.') : '—' }}</td><td><span @class(['status-badge', 'status-visible' => $product->is_visible, 'status-draft' => ! $product->is_visible])>{{ $product->is_visible ? 'Tampil' : 'Draf' }}</span></td><td><div class="row-actions"><a href="{{ route('admin.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Arsipkan produk ini?')">@csrf @method('DELETE')<button class="text-button">Arsipkan</button></form></div></td></tr>
        @empty
            <tr><td colspan="4"><div class="empty-state"><h3>Katalog masih kosong</h3><p>Tambahkan produk untuk mulai menampilkan katalog di situs.</p><a class="button" href="{{ route('admin.products.create') }}">＋ Tambah produk</a></div></td></tr>
        @endforelse
    </tbody></table></div>{{ $products->links('pagination::simple-tailwind') }}</section>
    <section class="archive-section"><h2 class="section-heading">Arsip</h2><ul class="archive-list">@forelse ($archivedProducts as $product)<li><span>{{ $product->name }}</span><form method="POST" action="{{ route('admin.products.restore', $product->slug) }}">@csrf<button class="button button-secondary button-small">Pulihkan</button></form></li>@empty<li class="archive-empty">Belum ada produk diarsipkan.</li>@endforelse</ul></section>
@endsection
