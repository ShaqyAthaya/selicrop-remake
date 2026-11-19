<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pratinjau: {{ $post->title }}</title></head>
<body><main>
    <p><a href="{{ route('admin.blog-posts.edit', $post) }}">Kembali ke editor</a></p>
    <h1>{{ $post->title }}</h1><p>{{ $post->excerpt }}</p>
    <article style="white-space: pre-wrap">{{ $post->body }}</article>
</main></body></html>
