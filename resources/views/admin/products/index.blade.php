<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Produk | Admin</title></head>
<body><main><p><a href="{{ route('admin.dashboard') }}">Dashboard</a></p><h1>Produk</h1>
    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
    <p><a href="{{ route('admin.products.create') }}">Tambah produk</a></p>
    <table><thead><tr><th>Produk</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($products as $product)<tr><td>{{ $product->name }}<br><small>{{ $product->changes->first()?->admin?->name ?? 'Belum ada riwayat' }} · {{ $product->changes->first()?->changed_at?->format('d M Y H:i') }}</small></td>
        <td>{{ $product->price !== null ? 'Rp '.number_format((float) $product->price, 0, ',', '.') : '—' }}</td><td>{{ $product->is_visible ? 'Tampil' : 'Draft' }}</td>
        <td><a href="{{ route('admin.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline">@csrf @method('DELETE')<button>Arsipkan</button></form></td></tr>
    @empty<tr><td colspan="4">Belum ada produk.</td></tr>@endforelse
    </tbody></table>{{ $products->links() }}
    <h2>Arsip</h2><ul>@forelse ($archivedProducts as $product)<li>{{ $product->name }} <form method="POST" action="{{ route('admin.products.restore', $product->slug) }}" style="display:inline">@csrf<button>Pulihkan</button></form></li>@empty<li>Arsip kosong.</li>@endforelse</ul>
</main></body></html>
