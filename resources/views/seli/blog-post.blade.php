<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $post->title }} | SELICORP</title><meta name="description" content="{{ $post->excerpt }}"></head>
<body>
    <main style="max-width: 760px; margin: 3rem auto; padding: 1rem; font: 1rem/1.75 system-ui, sans-serif">
        <p><a href="{{ route('blogs') }}">← Kembali ke blog</a></p>
        <article>
            <h1>{{ $post->title }}</h1>
            <p>{{ $post->excerpt }}</p>
            @if ($post->image_path)<img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" style="max-width:100%">@endif
            <div style="white-space: pre-wrap">{{ $post->body }}</div>
        </article>
    </main>
</body></html>
