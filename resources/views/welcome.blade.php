<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Sistem Informasi Peminjaman Kendaraan dan Driver</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #F5A04C;
            --orange-dark: #E8892B;
            --orange-soft: #FFF6EB;
            --text: #1c1c1e;
            --muted: #6b7280;
            --line: #ececec;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 80px; }
        body { font-family: 'Inter', sans-serif; color: var(--text); background: #fff; line-height: 1.5; -webkit-font-smoothing: antialiased; }
        a { text-decoration: none; color: inherit; }
        .container { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 28px; }

        /* ===== NAVBAR ===== */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            background: var(--orange);
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }
        .navbar .container {
            display: flex; align-items: center; justify-content: space-between;
            height: 68px;
            max-width: none;
            padding: 0 40px;
        }
        .nav-left { display: flex; align-items: center; gap: 44px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; color: #fff; font-size: 20px; }
        .brand .logo {
            width: 40px; height: 40px; border-radius: 12px; background: #fff;
            color: var(--orange-dark); display: grid; place-items: center; font-weight: 800; font-size: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
        }
        .nav-links { display: flex; gap: 30px; }
        .nav-links a { color: #fff; font-weight: 600; font-size: 15px; position: relative; padding: 6px 0; }
        .nav-links a::after {
            content: ''; position: absolute; left: 0; bottom: 0; width: 0; height: 2px; background: #fff; transition: width .25s;
        }
        .nav-links a:hover::after { width: 100%; }
        .nav-login {
            background: #fff; color: var(--orange-dark); font-weight: 700; font-size: 14px;
            padding: 10px 26px; border-radius: 10px; transition: .2s;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
        }
        .nav-login:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,0,0,.15); }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            padding: 110px 0 170px;
            text-align: center;
            background:
                linear-gradient(180deg, rgba(255,255,255,.86) 0%, rgba(255,255,255,.80) 55%, #fff 100%),
                url('{{ asset('images/hero.jpg') }}') center bottom/cover no-repeat,
                linear-gradient(135deg, #fdebd3, #f5d6ad);
        }
        .hero-inner { max-width: 800px; margin: 0 auto; }
        .badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--orange-soft); color: var(--orange-dark);
            border: 1px solid #fde0bd; border-radius: 999px;
            padding: 7px 18px; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
            margin-bottom: 26px;
        }
        .badge::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--orange); }
        .hero h1 { font-size: clamp(34px, 5.4vw, 56px); font-weight: 800; line-height: 1.12; letter-spacing: -.02em; margin-bottom: 22px; }
        .hero h1 span { color: var(--orange-dark); }
        .hero p { color: #3f3f46; font-size: 18px; max-width: 580px; margin: 0 auto 38px; }
        .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .btn {
            display: inline-block; padding: 15px 38px; border-radius: 12px;
            font-weight: 700; font-size: 16px; transition: .2s;
        }
        .btn-primary { background: var(--orange); color: #fff; border: 2px solid var(--orange); box-shadow: 0 8px 20px rgba(245,160,76,.4); }
        .btn-primary:hover { background: var(--orange-dark); border-color: var(--orange-dark); transform: translateY(-2px); }
        .btn-outline { background: #fff; color: var(--orange-dark); border: 2px solid var(--orange); }
        .btn-outline:hover { background: var(--orange-soft); transform: translateY(-2px); }

        /* ===== STATISTIK ===== */
        .stats-wrap { margin-top: -90px; position: relative; z-index: 5; }
        .stats {
            background: #fff; border-radius: 20px; border: 1px solid var(--line);
            box-shadow: 0 20px 50px rgba(0,0,0,.10);
            display: grid; grid-template-columns: repeat(4, 1fr);
            padding: 32px 12px;
        }
        .stat { display: flex; align-items: center; justify-content: center; gap: 16px; padding: 4px 16px; border-right: 1px solid var(--line); }
        .stat:last-child { border-right: none; }
        .stat .icon {
            width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
            background: var(--orange-soft); color: var(--orange-dark);
            display: grid; place-items: center;
        }
        .stat .icon svg { width: 26px; height: 26px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .stat .num { font-size: 34px; font-weight: 800; line-height: 1; letter-spacing: -.02em; }
        .stat .label { font-size: 13px; color: var(--muted); margin-top: 6px; font-weight: 500; }

        /* ===== CARA KERJA ===== */
        .how { padding: 110px 0 100px; }
        .section-head { text-align: center; max-width: 620px; margin: 0 auto 56px; }
        .section-head .bar { width: 44px; height: 4px; border-radius: 4px; background: var(--orange); margin: 0 auto 18px; }
        .section-head h2 { font-size: 36px; font-weight: 800; letter-spacing: -.02em; margin-bottom: 12px; }
        .section-head p { color: var(--muted); font-size: 16px; }
        .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
        .step {
            background: #fff; border: 1px solid var(--line); border-radius: 18px;
            padding: 30px 26px; transition: .25s; position: relative;
        }
        .step:hover { transform: translateY(-6px); box-shadow: 0 16px 36px rgba(0,0,0,.08); border-color: #fde0bd; }
        .step .no {
            width: 46px; height: 46px; border-radius: 14px; background: var(--orange); color: #fff;
            display: grid; place-items: center; font-weight: 800; font-size: 17px; margin-bottom: 20px;
            box-shadow: 0 6px 14px rgba(245,160,76,.4);
        }
        .step h3 { font-size: 18px; font-weight: 700; margin-bottom: 10px; }
        .step p { font-size: 14.5px; color: var(--muted); line-height: 1.7; }

        /* ===== CTA ===== */
        .cta-wrap { padding: 0 0 100px; }
        .cta {
            background: linear-gradient(135deg, var(--orange) 0%, var(--orange-dark) 100%);
            border-radius: 28px; text-align: center; color: #fff;
            padding: 72px 28px; position: relative; overflow: hidden;
        }
        .cta::before, .cta::after { content: ''; position: absolute; border-radius: 50%; background: rgba(255,255,255,.12); }
        .cta::before { width: 280px; height: 280px; top: -110px; left: -80px; }
        .cta::after { width: 220px; height: 220px; bottom: -90px; right: -50px; }
        .cta > * { position: relative; z-index: 1; }
        .cta h2 { font-size: 36px; font-weight: 800; letter-spacing: -.02em; margin-bottom: 14px; }
        .cta p { font-size: 17px; opacity: .95; margin-bottom: 32px; }
        .cta .btn { background: #fff; color: var(--orange-dark); box-shadow: 0 10px 24px rgba(0,0,0,.15); }
        .cta .btn:hover { transform: translateY(-2px); }

        /* ===== FOOTER ===== */
        footer { background: #1f1f23; color: #a1a1aa; padding: 28px 0; font-size: 14px; }
        footer .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        footer strong { color: #fff; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1000px) {
            .steps { grid-template-columns: repeat(2, 1fr); }
            .stats { grid-template-columns: repeat(2, 1fr); row-gap: 24px; }
            .stat:nth-child(2) { border-right: none; }
        }
        @media (max-width: 640px) {
            .container { padding: 0 18px; }
            .navbar .container { padding: 0 18px; }
            .nav-links { display: none; }
            .hero { padding: 70px 0 140px; }
            .hero p { font-size: 16px; }
            .btn { padding: 14px 30px; }
            .stats { grid-template-columns: 1fr 1fr; padding: 24px 6px; }
            .stat { flex-direction: column; text-align: center; gap: 10px; border-right: none !important; }
            .steps { grid-template-columns: 1fr; }
            .section-head h2, .cta h2 { font-size: 28px; }
            .how { padding: 80px 0 70px; }
            .cta { padding: 54px 20px; }
            footer .container { justify-content: center; text-align: center; }
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="container">
            <div class="nav-left">
                <a href="#beranda" class="brand">
                    <span class="logo">S</span> SiPinjam
                </a>
                <div class="nav-links">
                    <a href="#beranda">Beranda</a>
                    <a href="#cara-kerja">Cara Kerja</a>
                </div>
            </div>
            <a href="{{ route('login') }}" class="nav-login">Login</a>
        </div>
    </nav>

    {{-- HERO --}}
    <header class="hero" id="beranda">
        <div class="container">
            <div class="hero-inner">
                <div class="badge">Sistem Informasi Peminjaman Kendaraan dan Driver</div>
                <h1>Peminjaman Kendaraan Lebih <span>Mudah, Teratur,</span> dan Transparan</h1>
                <p>Kelola pengajuan, persetujuan, jadwal kendaraan, dan pengembalian dalam satu sistem.</p>
                <div class="hero-btns">
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                    <a href="{{ url('/ajukan') }}" class="btn btn-outline">Ajukan Peminjaman</a>
                </div>
            </div>
        </div>
    </header>

    {{-- STATISTIK --}}
    <section class="stats-wrap">
        <div class="container">
            <div class="stats">
                <div class="stat">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </div>
                    <div>
                        <div class="num">{{ $totalKendaraan ?? 128 }}</div>
                        <div class="label">Total Kendaraan</div>
                    </div>
                </div>
                <div class="stat">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <div class="num">{{ $tersedia ?? 94 }}</div>
                        <div class="label">Kendaraan Tersedia</div>
                    </div>
                </div>
                <div class="stat">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <div class="num">{{ $dipinjam ?? 21 }}</div>
                        <div class="label">Sedang Dipinjam</div>
                    </div>
                </div>
                <div class="stat">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    </div>
                    <div>
                        <div class="num">{{ $perawatan ?? 13 }}</div>
                        <div class="label">Dalam Perawatan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section class="how" id="cara-kerja">
        <div class="container">
            <div class="section-head">
                <div class="bar"></div>
                <h2>Cara Kerja SiPinjam</h2>
                <p>Empat langkah sederhana, dari pengajuan sampai kendaraan kembali ke garasi.</p>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="no">01</div>
                    <h3>Ajukan Peminjaman</h3>
                    <p>Pemohon masuk ke sistem, lalu mengisi kendaraan atau driver yang dibutuhkan, jadwal, tujuan, dan keperluan.</p>
                </div>
                <div class="step">
                    <div class="no">02</div>
                    <h3>Persetujuan Atasan</h3>
                    <p>Atasan meninjau pengajuan lalu memberi keputusan setuju atau tolak beserta alasannya.</p>
                </div>
                <div class="step">
                    <div class="no">03</div>
                    <h3>Verifikasi Admin PGA</h3>
                    <p>Admin PGA memeriksa ketersediaan armada, menugaskan kendaraan dan driver, lalu menerbitkan jadwal.</p>
                </div>
                <div class="step">
                    <div class="no">04</div>
                    <h3>Pengembalian &amp; Laporan</h3>
                    <p>Pemohon mengisi formulir pengembalian dan pemakaian aktual, sistem menyimpan riwayat serta laporan PDF.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-wrap">
        <div class="container">
            <div class="cta">
                <h2>Siap mengajukan peminjaman kendaraan?</h2>
                <p>Mulai ajukan sekarang, prosesnya cepat dan bisa dipantau kapan saja.</p>
                <a href="{{ url('/ajukan') }}" class="btn">Ajukan Peminjaman</a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer>
        <div class="container">
            <span><strong>SiPinjam</strong> - Sistem Peminjaman Kendaraan dan Driver</span>
            <span>&copy; {{ date('Y') }} PT Ciomas Adisatwa</span>
        </div>
    </footer>

</body>
</html>