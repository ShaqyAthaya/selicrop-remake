@extends('admin.layouts.app')
@section('title', 'Portofolio dan referensi')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span>Portofolio</nav>
    <div class="page-heading"><div><h1>Portofolio dan referensi</h1><p>Kelola karya yang tampil sebagai referensi di situs.</p></div><a class="button" href="{{ route('admin.portfolio.create') }}">＋ Referensi baru</a></div>
    <section class="panel"><div class="panel-head"><div><h2>Referensi tersimpan</h2><p>{{ $projects->total() }} referensi</p></div></div><div class="table-wrap"><table><thead><tr><th>Nama proyek</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($projects as $project)
            <tr><td><span class="item-title">{{ $project->name }}</span><div class="item-meta">{{ $project->slug }}</div></td><td>{{ $project->category ?: '—' }}</td><td><span @class(['status-badge', 'status-visible' => $project->is_visible, 'status-draft' => ! $project->is_visible])>{{ $project->is_visible ? 'Tampil' : 'Draf' }}</span></td><td><div class="row-actions"><a href="{{ route('admin.portfolio.edit', $project) }}">Edit</a><form method="POST" action="{{ route('admin.portfolio.destroy', $project) }}" onsubmit="return confirm('Arsipkan referensi ini?')">@csrf @method('DELETE')<button class="text-button">Arsipkan</button></form></div></td></tr>
        @empty
            <tr><td colspan="4"><div class="empty-state"><h3>Belum ada referensi</h3><p>Tambahkan proyek untuk mengelola referensi publik SELICORP.</p><a class="button" href="{{ route('admin.portfolio.create') }}">＋ Tambah referensi</a></div></td></tr>
        @endforelse
    </tbody></table></div>{{ $projects->links('pagination::simple-tailwind') }}</section>
    <section class="archive-section"><h2 class="section-heading">Arsip</h2><ul class="archive-list">@forelse ($archivedProjects as $project)<li><span>{{ $project->name }}</span><form method="POST" action="{{ route('admin.portfolio.restore', $project->slug) }}">@csrf<button class="button button-secondary button-small">Pulihkan</button></form></li>@empty<li class="archive-empty">Belum ada referensi diarsipkan.</li>@endforelse</ul></section>
@endsection
