<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SiPinjam</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --orange: #F0A862; --orange-dark: #E08A2E; --orange-soft: #FEF3E6; --text: #1a1a1a; }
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
        .success { background: #e8f5e9; color: #1b5e20; font-size: 14px; padding: 12px 14px; border-radius: 10px; margin-bottom: 20px; }
        .alt { text-align: center; margin-top: 22px; font-size: 14px; color: #666; }
        .alt a { color: var(--orange-dark); text-decoration: none; }
        .alt a:hover { text-decoration: underline; }

        /* ===== Akun demo ===== */
        .demo { margin-top: 26px; padding-top: 22px; border-top: 1px solid #e5e5e5; }
        .demo-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
        .demo-title { font-size: 14px; font-weight: 600; color: var(--text); margin: 0; }
        .demo-badge {
            display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px;
            border-radius: 999px; background: var(--orange-soft); border: 1px solid var(--orange);
            color: var(--orange-dark); font-size: 12px; font-weight: 600; white-space: nowrap;
        }
        .demo-badge code { font-family: Consolas, 'Courier New', monospace; font-size: 12px; color: var(--text); }
        .demo-list { display: flex; flex-direction: column; gap: 10px; }
        .demo-item {
            display: flex; align-items: center; gap: 14px; width: 100%; text-align: left;
            padding: 12px 14px; background: #fff; border: 1px solid #ddd; border-radius: 12px;
            cursor: pointer; transition: border-color .15s, background .15s, box-shadow .15s;
        }
        a.demo-item { text-decoration: none; color: inherit; }
        .demo-item:hover { border-color: var(--orange); background: var(--orange-soft); }
        .demo-item:focus-visible { outline: none; border-color: var(--orange-dark); box-shadow: 0 0 0 3px rgba(240,168,98,.3); }
        .demo-item.active { border-color: var(--orange-dark); background: var(--orange-soft); }
        .demo-ico {
            flex: none; width: 42px; height: 42px; border-radius: 11px; background: var(--orange);
            display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px;
        }
        .demo-info { flex: 1; min-width: 0; }
        .demo-info strong { display: block; font-size: 15px; color: var(--text); }
        .demo-info span { display: block; font-size: 13px; color: #666; margin-top: 2px; }
        .demo-arrow { flex: none; color: var(--orange-dark); font-size: 18px; transition: transform .15s; }
        .demo-item:hover .demo-arrow { transform: translateX(3px); }

        /* ===== Tautan daftar (di bawah akun demo) ===== */
        .register-cta { margin-top: 22px; padding-top: 20px; border-top: 1px solid #e5e5e5; text-align: center; font-size: 14px; color: #666; }
        .register-cta a { color: var(--orange-dark); text-decoration: none; font-weight: 600; }
        .register-cta a:hover { text-decoration: underline; }

        @media (max-width: 480px) {
            .brand { padding: 24px 22px 14px; }
            .intro { padding: 4px 22px 20px; }
            form { padding: 24px 22px 30px; }
            .intro h2 { font-size: 24px; }
            .demo-head { flex-direction: column; align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            .demo-item, .demo-arrow { transition: none; }
            .demo-item:hover .demo-arrow { transform: none; }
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

            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif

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

            {{-- ===== Akun demo untuk pratinjau =====
                 NIP harus sama dengan data di tabel users.
                 Peminjam masuk lewat halaman /masuk (cukup NIP), jadi kartunya berupa tautan.
                 Matikan di produksi: set 'demo_login' => false di config/app.php --}}
            @if (config('app.demo_login', true))
                @php
                    $demoPassword = 'password123';
                    $demoAccounts = [
                        ['icon' => 'bi-person',       'name' => 'Peminjam',  'division' => 'Masuk dengan NIP 300001', 'login' => '300001', 'url' => route('masuk')],
                        ['icon' => 'bi-person-check', 'name' => 'Atasan',    'division' => 'Manager Divisi Produksi', 'login' => '200001'],
                        ['icon' => 'bi-person-gear',  'name' => 'Admin PGA', 'division' => 'PGA Unit',                'login' => '100001'],
                    ];
                @endphp

                <div class="demo">
                    <div class="demo-head">
                        <p class="demo-title">Akun demo untuk pratinjau</p>
                        <span class="demo-badge">
                            <i class="bi bi-key"></i> Kata sandi demo: <code>{{ $demoPassword }}</code>
                        </span>
                    </div>

                    <div class="demo-list">
                        @foreach ($demoAccounts as $acc)
                            @if (isset($acc['url']))
                                <a href="{{ $acc['url'] }}" class="demo-item">
                                    <span class="demo-ico"><i class="bi {{ $acc['icon'] }}"></i></span>
                                    <span class="demo-info">
                                        <strong>{{ $acc['name'] }}</strong>
                                        <span>{{ $acc['division'] }}</span>
                                    </span>
                                    <i class="bi bi-box-arrow-up-right demo-arrow"></i>
                                </a>
                            @else
                                <button type="button" class="demo-item"
                                        data-login="{{ $acc['login'] }}"
                                        data-password="{{ $demoPassword }}">
                                    <span class="demo-ico"><i class="bi {{ $acc['icon'] }}"></i></span>
                                    <span class="demo-info">
                                        <strong>{{ $acc['name'] }}</strong>
                                        <span>{{ $acc['division'] }}</span>
                                    </span>
                                    <i class="bi bi-chevron-right demo-arrow"></i>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <p class="register-cta">Belum punya akun? <a href="{{ route('register') }}">Daftar akun pegawai</a></p>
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

        document.querySelectorAll('button.demo-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('login').value = btn.dataset.login;
                document.getElementById('password').value = btn.dataset.password;

                document.querySelectorAll('button.demo-item').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');

                document.getElementById('login').focus();
            });
        });
    </script>
</body>
</html>