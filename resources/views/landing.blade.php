@php
    // Angka armada dikirim dari route (App\Support\ArmadaStats).
    // Jika belum dikirim, dipakai data cadangan di bawah.
    $stats = $stats ?? [
        ['value' => 128, 'label' => 'Total kendaraan'],
        ['value' => 94,  'label' => 'Kendaraan tersedia'],
        ['value' => 21,  'label' => 'Sedang dipinjam'],
        ['value' => 13,  'label' => 'Dalam perawatan'],
    ];

    $layanan = [
        ['icon' => 'bi-person-badge',     'title' => 'Dasbor Peminjam', 'desc' => 'Ajukan kendaraan atau driver, pantau status, dan lihat riwayat peminjaman pribadi.'],
        ['icon' => 'bi-patch-check',      'title' => 'Atasan',          'desc' => 'Tinjau pengajuan tim, lalu setujui atau tolak lengkap dengan alasannya.'],
        ['icon' => 'bi-clipboard2-check', 'title' => 'Admin PGA',       'desc' => 'Periksa ketersediaan armada, tugaskan kendaraan dan driver, terbitkan jadwal.'],
        ['icon' => 'bi-file-earmark-pdf', 'title' => 'Pelaporan',       'desc' => 'Riwayat pemakaian tersimpan rapi dan dapat diunduh sebagai laporan PDF.'],
    ];

    $langkah = [
        ['no' => '01', 'title' => 'Ajukan peminjaman',      'desc' => 'Peminjam masuk ke sistem, lalu mengisi kendaraan atau driver yang dibutuhkan, jadwal, tujuan, dan keperluan.'],
        ['no' => '02', 'title' => 'Persetujuan atasan',     'desc' => 'Atasan meninjau pengajuan timnya dan memberi keputusan setuju atau tolak beserta alasannya.'],
        ['no' => '03', 'title' => 'Verifikasi Admin PGA',   'desc' => 'Admin PGA memeriksa ketersediaan armada, menugaskan kendaraan dan driver, lalu menerbitkan jadwal.'],
        ['no' => '04', 'title' => 'Pengembalian & laporan', 'desc' => 'Peminjam mengisi formulir pengembalian dan pemakaian aktual, sistem menyimpan riwayat serta laporan PDF.'],
    ];

    $faq = [
        ['q' => 'Siapa saja yang dapat menggunakan SiPinjam?',  'a' => 'Seluruh pegawai PT Ciomas Adisatwa. Peminjam masuk lewat NIP, sedangkan atasan dan Admin PGA masuk dengan akun masing-masing.'],
        ['q' => 'Bagaimana alur persetujuannya?',               'a' => 'Pengajuan diteruskan ke atasan, lalu ke Admin PGA. Status dapat dipantau kapan saja dari dasbor Anda.'],
        ['q' => 'Bisakah meminjam driver saja tanpa kendaraan?', 'a' => 'Bisa. Anda dapat memilih kendaraan saja, driver saja, atau keduanya saat mengisi pengajuan.'],
        ['q' => 'Di mana saya mengunduh laporan pemakaian?',     'a' => 'Setelah pengembalian dicatat, riwayat dan laporan PDF tersedia pada menu riwayat peminjaman.'],
    ];

    $loginUrl = route('login');  // Atasan & PGA
    $masukUrl = route('masuk');  // Peminjam (cukup NIP)
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Peminjaman Kendaraan dan Driver PT Ciomas Adisatwa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Jika proyek memakai Vite, pindahkan config warna ke tailwind.config.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    brand: {
                        DEFAULT: '#F0A862',  // oranye utama (navbar, tombol)
                        dark:    '#E08A2E',  // oranye sedang (hover, garis)
                        text:    '#B45F0C',  // oranye tua untuk teks kecil
                        deep:    '#7A3E0C',  // cokelat oranye (banner, kartu gelap)
                        ink:     '#2E1A0B',  // cokelat sangat tua (teks, footer)
                        soft:    '#FDEBD3',  // latar lembut
                    },
                    sun:   '#FFC888',        // oranye terang di atas latar gelap
                    cream: '#FFF9F2',
                },
                fontFamily: {
                    sans:  ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    serif: ['Fraunces', 'Georgia', 'serif'],
                },
            } }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        ::selection { background: #F0A862; color: #2E1A0B; }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.show { opacity: 1; transform: none; }
        details > summary::-webkit-details-marker { display: none; }
        @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; transition: none; } }
    </style>
</head>
<body class="bg-cream font-sans text-brand-ink antialiased">

    {{-- ===== NAVBAR (lebar penuh: logo di kiri, tombol di kanan, menu di tengah) ===== --}}
    <header id="site-header" class="sticky top-0 z-50 bg-brand transition-shadow duration-300">
        <div class="relative flex h-[76px] w-full items-center justify-between px-5 lg:px-10 xl:px-14">

            {{-- Kiri: logo --}}
            <a href="#beranda" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/90 font-serif text-xl font-bold text-brand-text shadow-sm">S</span>
                <span class="leading-none">
                    <span class="block font-serif text-xl font-bold tracking-tight text-brand-ink">SiPinjam</span>
                    <span class="mt-1.5 block text-[10px] font-semibold uppercase tracking-[0.16em] text-brand-ink/70">PT Ciomas Adisatwa</span>
                </span>
            </a>

            {{-- Tengah: menu --}}
            <nav class="hidden items-center gap-9 text-sm font-semibold text-brand-ink/85 lg:absolute lg:left-1/2 lg:flex lg:-translate-x-1/2">
                @foreach ([['#beranda','Beranda'],['#layanan','Layanan'],['#cara-kerja','Cara Kerja'],['#faq','FAQ']] as [$href, $text])
                    <a href="{{ $href }}" class="relative py-1 transition hover:text-brand-ink after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-0 after:rounded-full after:bg-brand-ink after:transition-all after:duration-300 hover:after:w-full">{{ $text }}</a>
                @endforeach
            </nav>

            {{-- Kanan: telepon + tombol --}}
            <div class="hidden items-center gap-5 lg:flex">
                <a href="tel:+6281253123477" class="flex items-center gap-2 text-sm font-semibold text-brand-ink">
                    <i class="bi bi-telephone-fill"></i> 0812-5312-3477
                </a>
                <span class="h-6 w-px bg-brand-ink/25"></span>
                <div class="flex items-center gap-3">
                    <a href="{{ $loginUrl }}" class="rounded-full border border-brand-ink/60 px-5 py-2 text-sm font-semibold text-brand-ink transition hover:bg-white/40">Login</a>
                    <a href="{{ $masukUrl }}" class="rounded-full bg-white px-5 py-2 text-sm font-bold text-brand-ink shadow-sm transition hover:bg-brand-ink hover:text-white">Ajukan Peminjaman</a>
                </div>
            </div>

            {{-- Hamburger (mobile) --}}
            <button id="menu-btn" type="button" aria-label="Buka menu" aria-expanded="false"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-brand-ink/40 text-2xl text-brand-ink lg:hidden">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-brand-ink/10 bg-brand-soft lg:hidden">
            <div class="flex flex-col gap-1 px-5 py-4 text-sm font-medium">
                <a href="#beranda" class="rounded-lg px-3 py-2.5 hover:bg-white/70">Beranda</a>
                <a href="#layanan" class="rounded-lg px-3 py-2.5 hover:bg-white/70">Layanan</a>
                <a href="#cara-kerja" class="rounded-lg px-3 py-2.5 hover:bg-white/70">Cara Kerja</a>
                <a href="#faq" class="rounded-lg px-3 py-2.5 hover:bg-white/70">FAQ</a>
                <a href="tel:+6281253123477" class="flex items-center gap-2 rounded-lg px-3 py-2.5 hover:bg-white/70">
                    <i class="bi bi-telephone-fill text-brand-text"></i> 0812-5312-3477
                </a>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    <a href="{{ $loginUrl }}" class="rounded-full border border-brand-ink/50 px-4 py-2.5 text-center font-semibold text-brand-ink">Login</a>
                    <a href="{{ $masukUrl }}" class="rounded-full bg-brand px-4 py-2.5 text-center font-bold text-brand-ink">Ajukan</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        {{-- ===== HERO ===== --}}
        <section id="beranda" class="relative overflow-hidden bg-cream">
            {{-- Foto armada: public/images/hero.jpg --}}
            <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('{{ asset('images/hero.jpg') }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-white/85 via-white/60 to-white/20"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(255,255,255,.7),transparent_62%)]"></div>
            <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-b from-transparent to-cream"></div>

            <div class="relative mx-auto max-w-4xl px-5 pb-44 pt-20 text-center lg:pb-56 lg:pt-28">
                <p class="inline-flex items-center gap-3 rounded-full border border-brand-dark/30 bg-white/80 px-6 py-2.5 text-[13px] font-bold uppercase tracking-[0.18em] text-brand-text shadow-sm backdrop-blur sm:text-sm">
                    <span class="h-2 w-2 rounded-full bg-brand-dark"></span>
                    Sistem Informasi Peminjaman Kendaraan dan Driver
                </p>

                <h1 class="mt-7 text-balance font-serif text-[2.4rem] font-semibold leading-[1.12] tracking-[-0.025em] text-brand-ink [text-shadow:0_2px_24px_rgba(255,255,255,.85)] sm:text-5xl lg:text-[3.6rem]">
                    Peminjaman Kendaraan Lebih
                    <em class="font-medium text-brand-text underline decoration-brand-dark/50 decoration-[3px] underline-offset-[8px]">Mudah</em>
                    Teratur dan Transparan
                </h1>

                <p class="mx-auto mt-7 max-w-lg text-[1.05rem] font-medium leading-[1.75] text-brand-ink/80 [text-shadow:0_1px_14px_rgba(255,255,255,.95)] sm:text-lg">
                    Kelola pengajuan, persetujuan, jadwal kendaraan, dan pengembalian dalam satu sistem.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ $loginUrl }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand px-8 py-3.5 text-[0.95rem] font-bold tracking-wide text-brand-ink shadow-lg shadow-brand-dark/30 transition hover:bg-brand-dark">
                        <i class="bi bi-box-arrow-in-right"></i> Login / Daftar Akun
                    </a>
                    <a href="{{ $masukUrl }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-brand-ink/40 bg-white/80 px-8 py-3.5 text-[0.95rem] font-semibold tracking-wide text-brand-ink backdrop-blur transition hover:bg-white">
                        Ajukan Peminjaman <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[13px] font-semibold text-brand-ink/70 [text-shadow:0_1px_10px_rgba(255,255,255,.95)]">
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-brand-dark"></i> Pengajuan online</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-brand-dark"></i> Persetujuan berjenjang</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-brand-dark"></i> Laporan PDF</li>
                </ul>
            </div>
        </section>

        {{-- ===== STATS ===== --}}
        <section class="relative z-10 -mt-12 px-5 lg:px-8">
            <div class="reveal mx-auto max-w-6xl rounded-3xl border border-brand-dark/15 bg-white shadow-xl shadow-brand-dark/10">
                <dl class="grid grid-cols-2 lg:grid-cols-4">
                    @foreach ($stats as $i => $s)
                        <div class="px-6 py-8 text-center
                                    {{ $i % 2 === 0 ? 'border-r border-brand-dark/15' : '' }}
                                    {{ $i < 2 ? 'border-b border-brand-dark/15 lg:border-b-0' : '' }}
                                    {{ $i < 3 ? 'lg:border-r lg:border-brand-dark/15' : 'lg:border-r-0' }}">
                            <dd class="font-serif text-5xl font-semibold text-brand-text">{{ $s['value'] }}</dd>
                            <dt class="mt-3 text-[11px] font-bold uppercase tracking-[0.16em] text-brand-ink/55">{{ $s['label'] }}</dt>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- ===== LAYANAN ===== --}}
        <section id="layanan" class="mx-auto max-w-7xl scroll-mt-24 px-5 py-24 lg:px-8">
            <div class="reveal max-w-2xl">
                <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-text"><span class="h-px w-8 bg-brand-dark"></span>Layanan</p>
                <h2 class="mt-4 text-balance font-serif text-4xl font-semibold tracking-tight sm:text-5xl">Layanan dalam satu sistem</h2>
                <p class="mt-4 text-lg leading-relaxed text-brand-ink/65">Setiap peran melihat dasbor, data, dan izin yang sesuai dengan tanggung jawabnya.</p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <div class="reveal relative overflow-hidden rounded-3xl bg-brand-deep p-9 text-white md:col-span-2 lg:col-span-1 lg:row-span-2">
                    <i class="bi bi-diagram-3 absolute -bottom-8 -right-6 text-[10rem] text-white/5"></i>
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand text-2xl text-brand-ink"><i class="bi bi-shield-check"></i></span>
                    <h3 class="mt-7 text-balance font-serif text-3xl font-semibold leading-tight">Satu alur, semua tercatat</h3>
                    <p class="mt-4 leading-relaxed text-white/75">Dari pengajuan, persetujuan, penugasan, hingga pengembalian, setiap tahap tersimpan sebagai riwayat yang dapat ditelusuri kapan saja.</p>
                    <ul class="mt-7 space-y-3 text-sm text-white/90">
                        <li class="flex items-center gap-3"><i class="bi bi-check-circle-fill text-sun"></i> Status pengajuan terpantau</li>
                        <li class="flex items-center gap-3"><i class="bi bi-check-circle-fill text-sun"></i> Jadwal armada tanpa bentrok</li>
                        <li class="flex items-center gap-3"><i class="bi bi-check-circle-fill text-sun"></i> Hak akses sesuai peran</li>
                    </ul>
                </div>

                @foreach ($layanan as $l)
                    <div class="reveal group rounded-3xl border border-brand-dark/15 bg-white p-7 transition hover:-translate-y-1 hover:border-brand-dark/50 hover:shadow-xl hover:shadow-brand-dark/10">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-soft text-2xl text-brand-text transition group-hover:bg-brand group-hover:text-brand-ink">
                            <i class="bi {{ $l['icon'] }}"></i>
                        </span>
                        <h3 class="mt-5 font-serif text-xl font-semibold">{{ $l['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-ink/65">{{ $l['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ===== CARA KERJA ===== --}}
        <section id="cara-kerja" class="scroll-mt-20 bg-brand-soft/70 py-24">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="reveal max-w-2xl">
                    <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-text"><span class="h-px w-8 bg-brand-dark"></span>Cara kerja</p>
                    <h2 class="mt-4 text-balance font-serif text-4xl font-semibold tracking-tight sm:text-5xl">Cara kerja SiPinjam</h2>
                    <p class="mt-4 text-lg leading-relaxed text-brand-ink/65">Empat langkah sederhana, dari pengajuan sampai kendaraan kembali ke garasi.</p>
                </div>

                <div class="mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($langkah as $step)
                        <div class="reveal border-t-2 border-brand-dark pt-6">
                            <span class="font-serif text-5xl font-semibold text-brand-text">{{ $step['no'] }}</span>
                            <h3 class="mt-4 font-serif text-xl font-semibold">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-brand-ink/65">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== FAQ ===== --}}
        <section id="faq" class="mx-auto max-w-3xl scroll-mt-24 px-5 py-24">
            <div class="reveal text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-text">FAQ</p>
                <h2 class="mt-4 text-balance font-serif text-4xl font-semibold tracking-tight">Pertanyaan yang sering diajukan</h2>
            </div>
            <div class="reveal mt-10 divide-y divide-brand-dark/15 rounded-3xl border border-brand-dark/15 bg-white">
                @foreach ($faq as $f)
                    <details class="group px-6 py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                            {{ $f['q'] }}
                            <i class="bi bi-plus-lg text-brand-text transition group-open:rotate-45"></i>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-brand-ink/65">{{ $f['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- ===== CTA ===== --}}
        <section class="px-5 pb-24 lg:px-8">
            <div class="reveal relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-deep via-brand-text to-brand-dark px-6 py-16 text-center sm:px-14">
                <div class="pointer-events-none absolute -left-20 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-12 h-72 w-72 rounded-full bg-brand/30"></div>
                <div class="relative">
                    <h2 class="text-balance font-serif text-3xl font-semibold leading-tight text-white sm:text-5xl">Siap mengajukan peminjaman kendaraan?</h2>
                    <p class="mx-auto mt-5 max-w-2xl text-lg leading-relaxed text-white/85">Masuk dengan akun pegawai Anda, ajukan permintaan, dan pantau persetujuannya sampai kendaraan kembali.</p>
                    <a href="{{ $masukUrl }}" class="mt-9 inline-flex items-center gap-2 rounded-full bg-white px-8 py-3.5 font-bold text-brand-deep shadow-lg transition hover:bg-brand-soft">
                        Masuk ke SiPinjam <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-brand-ink text-white/70">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr_1fr] lg:px-8">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand font-serif text-xl font-bold text-brand-ink">S</span>
                    <span class="font-serif text-xl font-semibold text-white">SiPinjam</span>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-relaxed">SiPinjam &mdash; Sistem informasi peminjaman kendaraan dan driver untuk pegawai PT Ciomas Adisatwa.</p>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-sun">Tautan Cepat</h4>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="#beranda" class="hover:text-white">Beranda</a></li>
                    <li><a href="#layanan" class="hover:text-white">Layanan</a></li>
                    <li><a href="#cara-kerja" class="hover:text-white">Cara Kerja</a></li>
                    <li><a href="{{ $loginUrl }}" class="hover:text-white">Login</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-sun">Kontak</h4>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li class="flex items-center gap-2"><i class="bi bi-telephone-fill text-sun"></i> 0812-5312-3477</li>
                    <li class="flex items-center gap-2"><i class="bi bi-building text-sun"></i> Bagian PGA, PT Ciomas Adisatwa</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-white/50">
            &copy; {{ date('Y') }} PT Ciomas Adisatwa. Hak cipta dilindungi.
        </div>
    </footer>

    <script>
        // Menu hamburger
        const btn = document.getElementById('menu-btn'), menu = document.getElementById('mobile-menu');
        const setMenu = open => {
            menu.classList.toggle('hidden', !open);
            btn.setAttribute('aria-expanded', open);
            btn.innerHTML = open ? '<i class="bi bi-x-lg"></i>' : '<i class="bi bi-list"></i>';
        };
        btn.addEventListener('click', () => setMenu(menu.classList.contains('hidden')));
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setMenu(false)));

        // Bayangan navbar muncul saat halaman di-scroll
        const header = document.getElementById('site-header');
        const onScroll = () => header.classList.toggle('shadow-lg', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        // Animasi muncul saat scroll
        const io = new IntersectionObserver((es) => es.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('show'); io.unobserve(e.target); }
        }), { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));
    </script>
</body>
</html>