@extends('admin.layouts.app')
@section('title', 'Layanan')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span>Layanan</nav>
    <div class="page-heading"><div><h1>Layanan</h1><p>Atur layanan yang ditampilkan kepada calon klien.</p></div><a class="button" href="{{ route('admin.services.create') }}">＋ Layanan baru</a></div>
    <section class="panel"><div class="panel-head"><div><h2>Daftar layanan</h2><p>{{ $services->total() }} layanan</p></div></div><div class="table-wrap"><table><thead><tr><th>Nama layanan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($services as $service)
            <tr><td><span class="item-title">{{ $service->name }}</span><div class="item-meta">{{ $service->slug }}</div></td><td><span @class(['status-badge', 'status-visible' => $service->is_visible, 'status-draft' => ! $service->is_visible])>{{ $service->is_visible ? 'Tampil' : 'Draf' }}</span></td><td><div class="row-actions"><a href="{{ route('admin.services.edit', $service) }}">Edit</a><form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Arsipkan layanan ini?')">@csrf @method('DELETE')<button class="text-button">Arsipkan</button></form></div></td></tr>
        @empty
            <tr><td colspan="3"><div class="empty-state"><h3>Belum ada layanan</h3><p>Tambahkan layanan agar dapat dikelola dari ruang kerja ini.</p><a class="button" href="{{ route('admin.services.create') }}">＋ Tambah layanan</a></div></td></tr>
        @endforelse
    </tbody></table></div>{{ $services->links('pagination::simple-tailwind') }}</section>
    <section class="archive-section"><h2 class="section-heading">Arsip</h2><ul class="archive-list">@forelse ($archivedServices as $service)<li><span>{{ $service->name }}</span><form method="POST" action="{{ route('admin.services.restore', $service->slug) }}">@csrf<button class="button button-secondary button-small">Pulihkan</button></form></li>@empty<li class="archive-empty">Belum ada layanan diarsipkan.</li>@endforelse</ul></section>
@endsection
