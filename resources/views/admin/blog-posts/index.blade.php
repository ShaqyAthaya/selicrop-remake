@extends('admin.layouts.app')
@section('title', 'Artikel blog')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span>Artikel blog</nav>
    <div class="page-heading"><div><h1>Artikel blog</h1><p>Kelola tulisan, draf, publikasi, dan arsip.</p></div><a class="button" href="{{ route('admin.blog-posts.create') }}">＋ Artikel baru</a></div>
    <section class="panel"><div class="panel-head"><div><h2>Artikel tersimpan</h2><p>{{ $posts->total() }} artikel</p></div></div><div class="table-wrap"><table><thead><tr><th>Artikel</th><th>Status</th><th>Tanggal terbit</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($posts as $post)
            <tr><td><span class="item-title">{{ $post->title }}</span><div class="item-meta">{{ $post->changes->first()?->admin?->name ?? 'Belum ada riwayat' }} · {{ $post->changes->first()?->changed_at?->format('d M Y H:i') ?? '—' }}</div></td><td><span @class(['status-badge', 'status-published' => $post->status === 'published', 'status-draft' => $post->status !== 'published'])>{{ $post->status === 'published' ? 'Terbit' : 'Draf' }}</span></td><td>{{ $post->published_at?->format('d M Y') ?? '—' }}</td><td><div class="row-actions"><a href="{{ route('admin.blog-posts.edit', $post) }}">Edit</a><form method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" onsubmit="return confirm('Arsipkan artikel ini?')">@csrf @method('DELETE')<button class="text-button">Arsipkan</button></form></div></td></tr>
        @empty
            <tr><td colspan="4"><div class="empty-state"><h3>Belum ada artikel</h3><p>Buat draf pertama atau terbitkan artikel untuk situs Anda.</p><a class="button" href="{{ route('admin.blog-posts.create') }}">＋ Tulis artikel</a></div></td></tr>
        @endforelse
    </tbody></table></div>{{ $posts->links('pagination::simple-tailwind') }}</section>
    <section class="archive-section"><h2 class="section-heading">Arsip</h2><ul class="archive-list">@forelse ($archivedPosts as $archivedPost)<li><span>{{ $archivedPost->title }}</span><form method="POST" action="{{ route('admin.blog-posts.restore', $archivedPost->slug) }}">@csrf<button class="button button-secondary button-small">Pulihkan</button></form></li>@empty<li class="archive-empty">Belum ada artikel diarsipkan.</li>@endforelse</ul></section>
@endsection
