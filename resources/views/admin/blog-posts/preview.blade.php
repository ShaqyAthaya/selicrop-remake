@extends('admin.layouts.app')
@section('title', 'Pratinjau artikel')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span><a href="{{ route('admin.blog-posts.index') }}">Artikel blog</a><span>/</span>Pratinjau</nav>
    <div class="page-heading"><div><h1>Pratinjau artikel</h1><p>Tampilan konten sebelum dipublikasikan.</p></div><a class="button button-secondary" href="{{ route('admin.blog-posts.edit', $post) }}">Kembali ke editor</a></div>
    <article class="panel preview-content"><h1>{{ $post->title }}</h1><p class="preview-excerpt">{{ $post->excerpt }}</p><div class="preview-body">{{ $post->body }}</div></article>
@endsection
