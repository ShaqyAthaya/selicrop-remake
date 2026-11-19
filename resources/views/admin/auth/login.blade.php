<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk Admin | SELICORP</title><link rel="stylesheet" href="{{ asset('seli/css/admin-cosmic.css') }}"></head>
<body>
<main class="login-page">
    <section class="login-story"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">S</span><span>SELICORP<small>CONTENT STUDIO</small></span></a><div class="login-copy"><h1>Ruang kerja untuk <span>gagasan digital.</span></h1><p>Masuk untuk mengelola artikel, produk, layanan, referensi, dan informasi situs SELICORP.</p></div><small class="login-foot">PT Semanggi Lentera Indonesia</small></section>
    <section class="login-side"><div class="login-card"><h2>Masuk admin</h2><p>Gunakan username dan kata sandi admin Anda.</p>
        @if ($errors->any())<div class="notice notice-error" role="alert">Username atau kata sandi tidak sesuai. Silakan coba lagi.</div>@endif
        <form method="POST" action="{{ route('admin.login.store') }}">@csrf
            <div class="field"><label for="username">Username</label><input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>@error('username')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<p class="field-error">{{ $message }}</p>@enderror</div>
            <button class="button" type="submit">Masuk ke dashboard</button>
        </form>
    </div></section>
</main>
</body>
</html>
