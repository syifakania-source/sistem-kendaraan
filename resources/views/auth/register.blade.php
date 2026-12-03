<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Pegawai - SiPinjam</title>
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

        /* Header */
        .brand { display: flex; align-items: center; gap: 14px; padding: 28px 36px 16px; }
        .logo {
            flex: none; width: 52px; height: 52px; border-radius: 14px; background: var(--orange);
            display: flex; align-items: center; justify-content: center; color: #fff; font-size: 26px;
        }
        .brand-text { flex: 1; min-width: 0; }
        .brand h1 { font-size: 20px; color: var(--text); }
        .brand small { font-size: 12.5px; color: #666; }
        .home-link {
            flex: none; padding: 7px 14px; border: 1px solid #ddd; border-radius: 999px;
            font-size: 13px; font-weight: 600; color: var(--text); text-decoration: none; background: #fff;
        }
        .home-link:hover { border-color: var(--orange); background: var(--orange-soft); }

        .intro { padding: 4px 36px 22px; border-bottom: 1px solid #e5e5e5; }
        .intro .eyebrow { color: var(--orange); font-weight: 600; font-size: 14px; letter-spacing: .5px; text-transform: uppercase; }
        .intro h2 { font-size: 28px; margin: 6px 0; color: var(--text); }
        .intro p { font-size: 14px; color: #555; line-height: 1.5; }

        /* Form */
        form { padding: 24px 36px 30px; }
        .note {
            display: flex; gap: 10px; align-items: flex-start;
            background: var(--orange-soft); border: 1px solid var(--orange); border-radius: 10px;
            padding: 13px 14px; font-size: 13px; color: #555; line-height: 1.5; margin-bottom: 22px;
        }
        .note i { color: var(--orange-dark); font-size: 16px; margin-top: 1px; }
        .note strong { color: var(--text); }

        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: var(--text); }
        label .req { color: #b3261e; }
        .field { position: relative; margin-bottom: 20px; }
        .field > i.icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #666; font-size: 18px; pointer-events: none; }
        .field input, .field select {
            width: 100%; padding: 14px 46px; border: 1px solid #222; border-radius: 10px;
            font-size: 15px; outline: none; background: #fff; appearance: none; -webkit-appearance: none;
        }
        .field input::placeholder { color: #9a9a9a; }
        .field input:focus, .field select:focus { border-color: var(--orange-dark); box-shadow: 0 0 0 3px rgba(240,168,98,.3); }
        .field .is-invalid { border-color: #b3261e; }
        .field .caret { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #444; font-size: 14px; pointer-events: none; }
        .field-error { color: #b3261e; font-size: 13px; margin-top: 6px; }
        .toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #444; background: none; border: none; font-size: 18px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .btn {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            width: 100%; padding: 15px; border: none; border-radius: 10px;
            background: var(--orange); color: #fff; font-size: 17px; font-weight: 600; cursor: pointer; margin-top: 4px;
        }
        .btn:hover { background: var(--orange-dark); }
        .error { background: #fdecea; color: #b3261e; font-size: 14px; padding: 12px 14px; border-radius: 10px; margin-bottom: 20px; }
        .alt { text-align: center; margin-top: 22px; font-size: 14px; color: #666; }
        .alt a { color: var(--orange-dark); text-decoration: none; font-weight: 600; }
        .alt a:hover { text-decoration: underline; }

        /* Footer bantuan */
        .help {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 16px 36px; background: #fffaf4; border-top: 1px solid #e5e5e5;
            font-size: 13px; color: #666;
        }
        .help span i { color: var(--orange-dark); margin-right: 6px; }
        .help strong { color: var(--orange-dark); white-space: nowrap; }

        @media (max-width: 480px) {
            .brand { padding: 22px 22px 14px; }
            .intro { padding: 4px 22px 20px; }
            .intro h2 { font-size: 24px; }
            form { padding: 22px 22px 26px; }
            .help { padding: 14px 22px; flex-direction: column; align-items: flex-start; gap: 4px; }
            .grid { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <div class="logo"><i class="bi bi-car-front"></i></div>
            <div class="brand-text">
                <h1>SiPinjam</h1>
                <small>PT Ciomas Adisatwa</small>
            </div>
            <a href="{{ route('landing') }}" class="home-link">Beranda</a>
        </div>

        <div class="intro">
            <div class="eyebrow">Pendaftaran akun pegawai</div>
            <h2>Daftar SiPinjam</h2>
            <p>Gunakan email pribadi Anda. Akun akan aktif setelah diverifikasi dan diaktifkan oleh Admin PGA.</p>
        </div>

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="note">
                <i class="bi bi-shield-check"></i>
                <span>Peran (Peminjam, Atasan, Admin PGA, Driver) <strong>tidak dipilih saat mendaftar</strong>. Admin PGA menetapkannya setelah verifikasi.</span>
            </div>

            @if ($errors->any())
                <div class="error">Data belum lengkap atau tidak valid. Periksa kolom yang ditandai merah.</div>
            @endif

            <label for="name">Nama lengkap <span class="req">*</span></label>
            <div class="field">
                <i class="bi bi-person icon"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama sesuai data kepegawaian"
                       autocomplete="name" class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required autofocus>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="grid">
                <div>
                    <label for="email">Email pribadi <span class="req">*</span></label>
                    <div class="field">
                        <i class="bi bi-envelope icon"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com"
                               autocomplete="email" class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
                        @error('email') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div>
                    <label for="nip">NIP / NIK <span class="req">*</span></label>
                    <div class="field">
                        <i class="bi bi-person-vcard icon"></i>
                        <input type="text" id="nip" name="nip" value="{{ old('nip') }}" placeholder="Nomor induk pegawai"
                               inputmode="numeric" class="{{ $errors->has('nip') ? 'is-invalid' : '' }}" required>
                        @error('nip') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="grid">
                <div>
                    <label for="no_wa">Nomor telepon <span class="req">*</span></label>
                    <div class="field">
                        <i class="bi bi-phone icon"></i>
                        <input type="tel" id="no_wa" name="no_wa" value="{{ old('no_wa') }}" placeholder="08xx-xxxx-xxxx"
                               inputmode="tel" class="{{ $errors->has('no_wa') ? 'is-invalid' : '' }}" required>
                        @error('no_wa') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div>
                    <label for="divisi">Unit kerja</label>
                    <div class="field">
                        <i class="bi bi-building icon"></i>
                        <select id="divisi" name="divisi" class="{{ $errors->has('divisi') ? 'is-invalid' : '' }}" required>
                            @foreach (['Pemasaran', 'Produksi', 'Keuangan', 'SDM', 'Logistik', 'IT', 'PGA', 'Umum'] as $d)
                                <option value="{{ $d }}" {{ old('divisi', 'Pemasaran') === $d ? 'selected' : '' }}>Divisi {{ $d }}</option>
                            @endforeach
                        </select>
                        <i class="bi bi-chevron-down caret"></i>
                        @error('divisi') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <label for="password">Kata sandi <span class="req">*</span></label>
            <div class="field">
                <i class="bi bi-lock icon"></i>
                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                       autocomplete="new-password" class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                <button type="button" class="toggle" onclick="togglePassword('password', 'eye1')" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye-slash" id="eye1"></i>
                </button>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <label for="password_confirmation">Ulangi kata sandi <span class="req">*</span></label>
            <div class="field">
                <i class="bi bi-shield-lock icon"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                       autocomplete="new-password" required>
                <button type="button" class="toggle" onclick="togglePassword('password_confirmation', 'eye2')" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye-slash" id="eye2"></i>
                </button>
            </div>

            <button type="submit" class="btn"><i class="bi bi-person-plus"></i> Kirim Pendaftaran</button>

            <p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </form>

        <div class="help">
            <span><i class="bi bi-headset"></i>Bantuan verifikasi? Hubungi Admin PGA</span>
            <strong>(021) 555-0142</strong>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    </script>
</body>
</html>