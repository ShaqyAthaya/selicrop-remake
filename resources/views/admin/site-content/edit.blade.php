@extends('admin.layouts.app')
@section('title', 'Informasi situs dan SEO')
@section('content')
    <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>/</span>Konten situs & SEO</nav>
    <div class="page-heading"><div><h1>Informasi situs dan SEO</h1><p>Perubahan di sini diperbarui pada halaman publik yang terkait.</p></div></div>
    <form class="panel form-panel site-content-card site-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.site-content.update') }}">@csrf @method('PUT')
        <h2 class="section-block">Informasi perusahaan dan kontak</h2>
        <div class="form-grid">
            <div class="field field-wide"><label for="company_description">Deskripsi perusahaan</label><textarea id="company_description" name="company_description" required>{{ old('company_description', $settings['company_description'] ?? '') }}</textarea></div>
            <div class="field field-wide"><label for="contact_address">Alamat</label><textarea id="contact_address" name="contact_address" required>{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea></div>
            <div class="field"><label for="contact_email">Email</label><input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required></div>
            <div class="field"><label for="contact_phone">Telepon</label><input id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"></div>
            <div class="field field-wide"><label for="working_hours">Jam kerja</label><textarea id="working_hours" name="working_hours" required>{{ old('working_hours', $settings['working_hours'] ?? '') }}</textarea></div>
            @php($socialLinks = json_decode($settings['social_links'] ?? '{}', true) ?: [])
            @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $key => $label)
                <div class="field"><label for="social_{{ $key }}">{{ $label }}</label><input id="social_{{ $key }}" type="url" name="social_links[{{ $key }}]" value="{{ old('social_links.'.$key, $socialLinks[$key] ?? '') }}"></div>
            @endforeach
        </div>
        <h2 class="section-block">Beranda</h2>
        <div class="form-grid">
            <div class="field field-wide"><label for="home_title">Judul utama</label><input id="home_title" name="home_title" value="{{ old('home_title', $settings['home_title'] ?? 'Wujudkan Gagasan Digital Anda.') }}" required></div>
            <div class="field field-wide"><label for="home_description">Deskripsi</label><textarea id="home_description" name="home_description" required>{{ old('home_description', $settings['home_description'] ?? '') }}</textarea></div>
            <div class="field"><label for="home_button_text">Teks tombol</label><input id="home_button_text" name="home_button_text" value="{{ old('home_button_text', $settings['home_button_text'] ?? 'Mulai Proyek') }}" required></div>
            <div class="field"><label for="home_button_url">Tautan tombol</label><input id="home_button_url" name="home_button_url" value="{{ old('home_button_url', $settings['home_button_url'] ?? '/contact') }}" required><p class="field-hint">URL penuh atau path lokal, contoh: /contact</p></div>
            <div class="field"><label for="home_services">Layanan beranda</label><textarea id="home_services" name="home_services" required>{{ old('home_services', $settings['home_services'] ?? '') }}</textarea><p class="field-hint">Satu nama layanan per baris.</p></div>
            <div class="field"><label for="home_advantages">Keunggulan</label><textarea id="home_advantages" name="home_advantages" required>{{ old('home_advantages', $settings['home_advantages'] ?? '') }}</textarea><p class="field-hint">Satu keunggulan per baris dengan format judul|deskripsi.</p></div>
            <div class="field field-wide"><label for="home_faq">Pertanyaan umum</label><textarea id="home_faq" name="home_faq" required>{{ old('home_faq', $settings['home_faq'] ?? '') }}</textarea><p class="field-hint">Satu pertanyaan per baris dengan format pertanyaan|jawaban.</p></div>
        </div>
        <h2 class="section-block">SEO dan Open Graph</h2>
        @foreach (['home' => 'Beranda', 'blog' => 'Blog', 'products' => 'Produk', 'services' => 'Layanan', 'projects' => 'Portofolio'] as $page => $label)
            <section class="seo-group"><h3>{{ $label }}</h3><div class="form-grid">
                <div class="field"><label for="seo_{{ $page }}_title">Judul SEO</label><input id="seo_{{ $page }}_title" name="seo_{{ $page }}_title" value="{{ old('seo_'.$page.'_title', $settings['seo_'.$page.'_title'] ?? '') }}" required>@error('seo_'.$page.'_title')<p class="field-error">{{ $message }}</p>@enderror</div>
                <div class="field"><label for="seo_{{ $page }}_description">Deskripsi SEO</label><textarea id="seo_{{ $page }}_description" name="seo_{{ $page }}_description" required>{{ old('seo_'.$page.'_description', $settings['seo_'.$page.'_description'] ?? '') }}</textarea>@error('seo_'.$page.'_description')<p class="field-error">{{ $message }}</p>@enderror</div>
                <div class="field field-wide"><label for="seo_{{ $page }}_image">Gambar berbagi · maks. 5 MB</label><input id="seo_{{ $page }}_image" type="file" name="seo_{{ $page }}_image" accept="image/jpeg,image/png,image/webp">@if (! empty($settings['seo_'.$page.'_image']))<p class="field-hint">Gambar tersimpan: {{ basename($settings['seo_'.$page.'_image']) }}</p>@endif @error('seo_'.$page.'_image')<p class="field-error">{{ $message }}</p>@enderror</div>
            </div></section>
        @endforeach
        <div class="form-actions"><button class="button" type="submit">Simpan semua perubahan</button><a class="button button-secondary" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a></div>
    </form>
@endsection
