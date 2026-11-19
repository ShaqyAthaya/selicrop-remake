<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | SELICORP</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 1.25rem; color: #f7f8ff; background: #0b1026; font: 16px/1.5 Manrope, "Segoe UI", sans-serif; }
        main { width: min(100%, 420px); padding: clamp(1.5rem, 5vw, 2.5rem); border: 1px solid rgba(198,181,255,.2); border-radius: 24px; background: #171d3c; box-shadow: 0 24px 64px rgba(0,0,0,.28); }
        h1 { margin: 0 0 .4rem; font-size: 1.65rem; }
        p { margin: 0 0 1.75rem; color: #c6c9d8; }
        label { display: block; margin: 1rem 0 .4rem; font-weight: 700; }
        input { width: 100%; min-height: 48px; padding: .7rem .85rem; border: 1px solid #555d7c; border-radius: 10px; color: #fff; background: #0b1026; font: inherit; }
        input:focus-visible, button:focus-visible { outline: 3px solid #27d8f5; outline-offset: 3px; }
        button { width: 100%; min-height: 48px; margin-top: 1.5rem; border: 0; border-radius: 999px; color: #0b1026; background: #c8ff58; font: inherit; font-weight: 800; cursor: pointer; }
        .error { margin-top: .35rem; color: #ffb4a8; font-size: .9rem; }
    </style>
</head>
<body>
<main>
    <h1>Masuk Admin</h1>
    <p>Kelola konten situs SELICORP.</p>
    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
        @error('username')<div class="error">{{ $message }}</div>@enderror
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        @error('password')<div class="error">{{ $message }}</div>@enderror
        <button type="submit">Masuk</button>
    </form>
</main>
</body>
</html>
