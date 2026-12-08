@php
    $role = request()->query('role') === 'admin' ? 'admin' : 'siswa';
    $adaLogo = file_exists(public_path('images/logo.png'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pengaduan Sarana Sekolah</title>
    @if ($adaLogo)
        <link rel="icon" href="{{ asset('images/logo.png') }}">
    @endif
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            background: linear-gradient(135deg, #0b4a45, #06302d);
            color: #e8efed;
        }
        .box {
            width: 100%;
            max-width: 410px;
            background: #18221f;
            border-radius: 22px;
            padding: 22px 22px 18px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .35);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-logo {
            width: 38px; height: 38px; border-radius: 10px; background: #fff;
            display: grid; place-items: center; font-size: 20px; flex-shrink: 0;
        }
        .brand-logo img { width: 28px; height: 28px; object-fit: contain; display: block; }
        .brand-name { font-weight: 800; font-size: 14px; line-height: 1.25; color: #f3f7f6; }

        .tabs {
            display: flex; gap: 4px; margin: 16px 0 14px;
            background: #0f1513; border-radius: 12px; padding: 3px;
        }
        .tabs a {
            flex: 1; text-align: center; padding: 9px; border-radius: 9px;
            font-weight: 700; font-size: 14px; text-decoration: none; color: #9aaca8;
        }
        .tabs a.on { background: #f5a623; color: #3a2600; }

        h2 { font-size: 19px; font-weight: 800; margin-bottom: 2px; color: #f3f7f6; }

        label { display: block; font-size: 12px; font-weight: 600; margin: 11px 0 5px; color: #dfe9e7; }
        input[type=email], input[type=password] {
            width: 100%; padding: 11px 13px; border-radius: 11px; font: inherit; font-size: 14px;
            background: #101a18; border: 1px solid #223330; color: #f3f7f6; outline: none;
        }
        input:focus { border-color: #0f6b60; box-shadow: 0 0 0 3px rgba(15, 107, 96, .3); }
        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 100px #101a18 inset;
            -webkit-text-fill-color: #f3f7f6;
        }
        .err { color: #f87171; font-size: 12px; margin-top: 4px; }

        .remember { display: flex; align-items: center; gap: 8px; margin-top: 12px; font-size: 13px; color: #9aaca8; }
        .remember input { width: 16px; height: 16px; accent-color: #0f6b60; }

        .btn {
            width: 100%; margin-top: 18px; padding: 12px; border: 0; border-radius: 12px;
            background: #0f6b60; color: #fff; font: inherit; font-weight: 700; font-size: 14px; cursor: pointer;
        }
        .btn:hover { background: #12806f; }

        .sw { text-align: center; margin-top: 14px; font-size: 13px; color: #9aaca8; }
        .sw a { color: #2a9d8f; font-weight: 700; text-decoration: none; }

        #toast {
            position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%);
            background: #0f6b60; color: #fff; padding: 11px 20px; border-radius: 12px;
            font-weight: 600; font-size: 14px; opacity: 0; pointer-events: none; transition: .25s;
        }
        #toast.s { opacity: 1; }
    </style>
</head>
<body>
<div class="box">
    <div class="brand">
        <div class="brand-logo">
            @if ($adaLogo)
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            @else
                🏫
            @endif
        </div>
        <div class="brand-name">Pengaduan Sarana<br>Sekolah</div>
    </div>

    <div class="tabs">
        <a href="{{ route('login', ['role' => 'siswa']) }}" class="{{ $role === 'siswa' ? 'on' : '' }}">Siswa</a>
        <a href="{{ route('login', ['role' => 'admin']) }}" class="{{ $role === 'admin' ? 'on' : '' }}">Admin</a>
    </div>

    <h2>Masuk sebagai {{ $role === 'siswa' ? 'Siswa' : 'Admin' }}</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="err">{{ $message }}</div>@enderror

        <label>Password</label>
        <input type="password" name="password" required>
        @error('password')<div class="err">{{ $message }}</div>@enderror

        <label class="remember" style="margin-bottom:0">
            <input type="checkbox" name="remember"> Ingat saya
        </label>

        <button class="btn">Masuk</button>
    </form>

    <div class="sw">Belum punya akun? <a href="{{ route('register', ['role' => $role]) }}">Daftar</a></div>
</div>

<div id="toast" class="{{ session('success') ? 's' : '' }}">{{ session('success') }}</div>
<script>setTimeout(function () { document.getElementById('toast').classList.remove('s'); }, 2500);</script>
</body>
</html>