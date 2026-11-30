<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Portal Kinerja dan Mutu Audit</title>
    <style>body{margin:0}</style>
    <link rel="stylesheet" href="{{ asset('css/portal-audit.css') }}">
    <style>
        .login-wrap{min-height:100vh;display:grid;place-items:center;background:#f2f6fc;padding:16px}
        .login-card{width:100%;max-width:380px}
        .login-card form{display:grid;gap:12px}
        .login-card label{display:grid;gap:4px;font-weight:600}
        .login-card input[type=text],.login-card input[type=password]{margin:0;width:100%;min-height:42px;font-weight:400}
    </style>
</head>
<body>
<div id="qa-sumut-app" class="login-wrap">
    <div class="window login-card">
        <header class="brand"><span class="mark">Bank <b>Sumut</b></span><strong>Portal Kinerja dan Mutu Audit</strong></header>
        <div style="padding:20px">
            <h3>Masuk</h3>
            @if ($errors->any())
                <div class="errors" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label>ID pengguna<input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"></label>
                <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
                <label style="display:flex;gap:6px;font-weight:400"><input type="checkbox" name="remember" value="1" style="margin:0;width:auto"> Ingat saya</label>
                <button class="save-trip" type="submit">Masuk</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
