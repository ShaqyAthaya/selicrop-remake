<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Artikel Blog | Admin</title></head>
<body><main>
    <p><a href="{{ route('admin.dashboard') }}">Dashboard</a></p>
    <h1>Artikel Blog</h1>
    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
    <p><a href="{{ route('admin.blog-posts.create') }}">Tambah artikel</a></p>
    <table><thead><tr><th>Judul</th><th>Status</th><th>Terbit</th><th>Aksi</th></tr></thead><tbody>
    @forelse ($posts as $post)
        <tr>
            <td>{{ $post->title }}<br><small>{{ $post->changes->first()?->admin?->name ?? 'Belum ada riwayat' }} · {{ $post->changes->first()?->changed_at?->format('d M Y H:i') }}</small></td>
            <td>{{ $post->status === 'published' ? 'Terbit' : 'Draft' }}</td>
            <td>{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
            <td>
                <a href="{{ route('admin.blog-posts.edit', $post) }}">Edit</a>
                <form method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" style="display:inline">@csrf @method('DELETE')<button>Arsipkan</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">Belum ada artikel.</td></tr>
    @endforelse
    </tbody></table>
    {{ $posts->links() }}
    <h2>Arsip</h2>
    <ul>
    @forelse ($archivedPosts as $archivedPost)
        <li>{{ $archivedPost->title }} <form method="POST" action="{{ route('admin.blog-posts.restore', $archivedPost->slug) }}" style="display:inline">@csrf<button>Pulihkan</button></form></li>
    @empty
        <li>Arsip kosong.</li>
    @endforelse
    </ul>
</main></body></html>
