<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIGAB</title>
    <link rel="stylesheet" href="{{ asset('asset/css/sigab-public.css') }}">
</head>
<body class="sigab-auth-page">

<div class="sigab-auth-box">
    <div class="sigab-auth-logo">
        <img src="{{ asset('asset/img/bpbd.png') }}" alt="BPBD">
    </div>
    <h2>Login SIGAB</h2>
    <p class="sigab-auth-subtitle">Sistem Informasi Kebencanaan — BPBD Sumbar</p>

    @if(session('error'))
        <div class="sigab-auth-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="sigab-auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Masuk</button>
    </form>

    <div class="sigab-auth-footer">
        Belum punya akun? <a href="/register">Daftar sekarang</a>
    </div>
</div>

</body>
</html>
