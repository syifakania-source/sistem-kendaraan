<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SiPinjam</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --orange: #F0A862; --orange-dark: #E08A2E; --text: #1a1a1a; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        body {
            min-height: 100vh; background: var(--orange);
            display: flex; align-items: center; justify-content: center; padding: 24px;
        }
        .card {
            background: #fff; width: 100%; max-width: 520px;
            border-radius: 22px; box-shadow: 0 12px 32px rgba(0,0,0,.2); overflow: hidden;
        }
        .brand { display: flex; align-items: center; gap: 14px; padding: 30px 36px 18px; }
        .logo {
            width: 60px; height: 60px; border-radius: 15px; background: var(--orange);
            display: flex; align-items: center; justify-content: center; color: #fff; font-size: 30px;
        }
        .brand h1 { font-size: 22px; color: var(--text); }
        .brand small { font-size: 13px; color: #666; }
        .intro { padding: 4px 36px 24px; border-bottom: 1px solid #e5e5e5; }
        .intro .eyebrow { color: var(--orange); font-weight: 600; font-size: 15px; letter-spacing: .5px; text-transform: uppercase; }
        .intro h2 { font-size: 28px; margin: 6px 0; color: var(--text); }
        .intro p { font-size: 14px; color: #555; line-height: 1.5; }
        form { padding: 28px 36px 38px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: var(--text); }
        .field { position: relative; margin-bottom: 22px; }
        .field > i.icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #666; font-size: 18px; }
        .field input {
            width: 100%; padding: 14px 46px; border: 1px solid #222; border-radius: 10px;
            font-size: 16px; outline: none;
        }
        .field input:focus { border-color: var(--orange-dark); box-shadow: 0 0 0 3px rgba(240,168,98,.3); }
        .field input.is-invalid { border-color: #b3261e; }
        .toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #444; background: none; border: none; font-size: 18px; }
        .row { display: flex; justify-content: space-between; align-items: center; font-size: 14px; margin: -8px 0 26px; }
        .row label { display: flex; align-items: center; gap: 8px; font-weight: 400; margin: 0; font-size: 14px; }
        .row label input { width: 16px; height: 16px; }
        .row a { color: var(--orange-dark); text-decoration: none; }
        .row a:hover { text-decoration: underline; }
        .btn {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            width: 100%; padding: 15px; border: none; border-radius: 10px;
            background: var(--orange); color: #fff; font-size: 17px; font-weight: 600; cursor: pointer;
        }
        .btn:hover { background: var(--orange-dark); }
        .error { background: #fdecea; color: #b3261e; font-size: 14px; padding: 12px 14px; border-radius: 10px; margin-bottom: 20px; }
        .alt { text-align: center; margin-top: 22px; font-size: 14px; color: #666; }
        .alt a { color: var(--orange-dark); text-decoration: none; }
        .alt a:hover { text-decoration: underline; }

        @media (max-width: 480px) {
            .brand { padding: 24px 22px 14px; }
            .intro { padding: 4px 22px 20px; }
            form { padding: 24px 22px 30px; }
            .intro h2 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <div class="logo"><i class="bi bi-car-front"></i></div>
            <div>
                <h1>SiPinjam</h1>
                <small>PT Ciomas Adisatwa</small>
            </div>
        </div>

        <div class="intro">
            <div class="eyebrow">Sistem Informasi Peminjaman</div>
            <h2>Kendaraan &amp; Driver</h2>
            <p>Masuk dengan akun kantor Anda untuk membuka dasbord sesuai hak akses</p>
        </div>

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <label for="login">Email dan NIP</label>
            <div class="field">
                <i class="bi bi-envelope icon"></i>
                <input type="text" id="login" name="login"
                       value="{{ old('login') }}"
                       class="{{ $errors->has('login') ? 'is-invalid' : '' }}"
                       autocomplete="username" autofocus required>
            </div>

            <label for="password">Kata sandi</label>
            <div class="field">
                <i class="bi bi-lock icon"></i>
                <input type="password" id="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                       autocomplete="current-password" required>
                <button type="button" class="toggle" onclick="togglePassword()">
                    <i class="bi bi-eye-slash" id="eyeIcon"></i>
                </button>
            </div>

            <div class="row">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                <a href="#">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>

            <p class="alt">Peminjam? <a href="{{ route('masuk') }}">Masuk dengan NIP</a></p>
        </form>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    </script>
</body>
</html>