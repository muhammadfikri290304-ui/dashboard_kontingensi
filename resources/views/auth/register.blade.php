<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — SIGAB</title>
    <link rel="stylesheet" href="{{ asset('asset/css/sigab-public.css') }}">
</head>
<body class="sigab-auth-page">

<div class="sigab-auth-box">
    <div class="sigab-auth-logo">
        <img src="{{ asset('asset/img/bpbd.png') }}" alt="BPBD">
    </div>
    <h2>Daftar Akun</h2>
    <p class="sigab-auth-subtitle">Buat akun untuk mengakses panel SIGAB</p>

    @if ($errors->any())
        <div class="sigab-auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="/register">
        @csrf
        <input type="text" name="username" placeholder="Username" required value="{{ old('username') }}">
        <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
        <button type="submit">Daftar</button>
    </form>

    <div class="sigab-auth-footer">
        Sudah punya akun? <a href="/login">Login di sini</a>
    </div>
</div>

</body>
</html>
