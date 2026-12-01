<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SiPinjam</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Untuk pengembangan. Jika proyek memakai Vite, ganti dengan @vite(['resources/css/app.css']) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: { brand: { DEFAULT: '#F0A862', dark: '#E08A2E' } }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-[#FBF6F1] font-sans text-gray-800 antialiased">
@php
    /* ====== DATA USER (dinamis) ====== */
    $user      = auth()->user();
    $nama      = $user->name ?? 'Budi Santoso';
    $namaDepan = explode(' ', trim($nama))[0];
    $inisial   = collect(preg_split('/\s+/', trim($nama)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $nip       = $user->nip ?? '100001';
    $tanggal   = now()->locale('id')->translatedFormat('l, d F Y');

    /* ====== DATA DUMMY (ganti dengan query database) ====== */
    $divisi      = 'Pemasaran';
    $atasan      = 'Hendra Kusuma';
    $jumlahNotif = 2;

    $menu = [
        ['label' => 'Dashboard',         'icon' => 'bi-grid-1x2',    'href' => route('karyawan.dashboard'),         'active' => request()->routeIs('karyawan.dashboard')],
        ['label' => 'Ajukan Peminjaman', 'icon' => 'bi-plus-square', 'href' => route('karyawan.peminjaman.create'), 'active' => request()->routeIs('karyawan.peminjaman*')],
        ['label' => 'Pengembalian',      'icon' => 'bi-laptop',      'href' => route('karyawan.pengembalian'),      'active' => request()->routeIs('karyawan.pengembalian*')],
    ];

    $stats = [
        ['jumlah' => 1, 'satuan' => 'pengajuan', 'judul' => 'Pengajuan aktif',       'ket' => 'Seluruh pengajuan atas nama Anda', 'icon' => 'bi-file-earmark-text',  'bg' => 'bg-sky-100',   'fg' => 'text-sky-700'],
        ['jumlah' => 1, 'satuan' => 'pengajuan', 'judul' => 'Menunggu persetujuan',  'ket' => 'Sedang diproses Atasan atau PGA',  'icon' => 'bi-clock',              'bg' => 'bg-amber-100', 'fg' => 'text-amber-700'],
        ['jumlah' => 0, 'satuan' => 'pengajuan', 'judul' => 'Disetujui',             'ket' => 'Jadwal kendaraan sudah terkunci',  'icon' => 'bi-check-circle',       'bg' => 'bg-green-100', 'fg' => 'text-green-700'],
        ['jumlah' => 1, 'satuan' => 'formulir',  'judul' => 'Pengembalian tertunda', 'ket' => 'Wajib dilengkapi hari ini',        'icon' => 'bi-exclamation-circle', 'bg' => 'bg-red-100',   'fg' => 'text-red-700'],
    ];

    $pengajuan = [
        [
            'kode'   => 'PMJ-2026-1046',
            'status' => 'Menunggu Atasan',
            'unit'   => 'Suzuki Ertiga • B 4455 PGH',
            'waktu'  => '03 Nov 2026, 08:00',
            'lokasi' => 'Tangerang, Banten',
            'url'    => '#',
        ],
    ];

    $alur = [
        ['no' => '01', 'judul' => 'Peminjam',  'ket' => 'Anda mengirim formulir pengajuan', 'icon' => 'bi-person'],
        ['no' => '02', 'judul' => 'Atasan',    'ket' => $atasan,                           'icon' => 'bi-shield-check'],
        ['no' => '03', 'judul' => 'Admin PGA', 'ket' => 'Verifikasi unit dan driver',      'icon' => 'bi-patch-check'],
    ];
@endphp

<div class="flex min-h-screen">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-gradient-to-b from-brand-dark to-[#C9731C] text-white lg:flex">
        <div class="flex items-center gap-3 border-b border-white/20 px-5 py-5">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-white/25 text-xl">
                <i class="bi bi-car-front-fill"></i>
            </div>
            <div>
                <p class="text-base font-extrabold">SiPinjam</p>
                <p class="text-[11px] font-medium text-white/90">Peminjaman Kendaraan</p>
            </div>
        </div>

        <p class="px-5 pb-2 pt-5 text-[10px] font-bold tracking-widest text-white/80">MENU UTAMA</p>
        <nav class="space-y-1 px-3">
            @foreach ($menu as $m)
                <a href="{{ $m['href'] }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold transition
                          {{ $m['active'] ? 'bg-white text-[#A85A14] shadow-sm' : 'text-white/95 hover:bg-white/15' }}">
                    <i class="bi {{ $m['icon'] }} text-base"></i>
                    {{ $m['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="mx-3 mt-6 rounded-xl border border-white/20 bg-black/10 p-4">
            <p class="flex items-center gap-2 text-xs font-bold">
                <i class="bi bi-person-badge"></i> Peran Anda
            </p>
            <p class="mt-2 text-xs leading-relaxed text-white/90">
                Mengajukan peminjaman, memantau persetujuan, dan mengisi formulir pengembalian.
            </p>
        </div>

        <div class="mt-auto space-y-1.5 border-t border-white/20 p-3">
            <div class="flex items-center gap-3 rounded-xl bg-black/10 px-3 py-2.5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-xs font-extrabold text-[#A85A14]">
                    {{ $inisial }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold">{{ $nama }}</p>
                    <p class="text-[11px] font-medium text-white/85">Peminjam</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold text-white/95 transition hover:bg-white/15">
                    <i class="bi bi-box-arrow-left text-base"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ================= KONTEN ================= --}}
    <div class="min-w-0 flex-1">

        {{-- Topbar --}}
        <header class="flex flex-wrap items-center justify-end gap-3 border-b border-orange-100 bg-white px-5 py-3.5 sm:px-8">
            <div class="flex items-center gap-3">
                <span class="hidden items-center gap-2 rounded-xl border border-orange-200 bg-orange-50 px-3 py-2 text-xs font-medium text-gray-700 md:inline-flex">
                    <i class="bi bi-calendar3 text-brand-dark"></i>
                    {{ $tanggal }}
                </span>
                <button type="button" aria-label="Notifikasi"
                        class="relative grid h-10 w-10 place-items-center rounded-xl border border-orange-200 bg-white text-gray-700 transition hover:bg-orange-50">
                    <i class="bi bi-bell"></i>
                    @if ($jumlahNotif)
                        <span class="absolute -right-1.5 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                            {{ $jumlahNotif }}
                        </span>
                    @endif
                </button>
                <div class="flex items-center gap-2.5 border-l border-orange-100 pl-3">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-dark text-xs font-extrabold text-white">
                        {{ $inisial }}
                    </span>
                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-gray-900">{{ $nama }}</p>
                        <p class="text-[11px] font-medium text-gray-500">Peminjam</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="space-y-5 px-5 py-6 sm:px-8">

            {{-- Banner sambutan --}}
            <section class="rounded-2xl bg-gradient-to-br from-[#D9802A] via-[#C9731C] to-[#A85E14] p-6 text-white shadow-md sm:p-7">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl font-extrabold sm:text-3xl">Selamat datang, {{ $namaDepan }}</h2>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('karyawan.peminjaman.create') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-[#A85A14] shadow-sm transition hover:bg-orange-50">
                            <i class="bi bi-plus-lg"></i> Ajukan Peminjaman
                        </a>
                        <a href="{{ route('karyawan.pengembalian') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/60 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-white/15">
                            <i class="bi bi-laptop"></i> Formulir Pengembalian
                        </a>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-white/95">
                    <span class="inline-flex items-center gap-2 rounded-full bg-black/20 py-1 pl-1 pr-3 font-semibold text-white">
                        <span class="grid h-6 w-6 place-items-center rounded-full bg-white text-[10px] font-extrabold text-[#A85A14]">{{ $inisial }}</span>
                        {{ $nama }}
                    </span>
                    <span class="inline-flex items-center gap-1.5"><i class="bi bi-building text-orange-200"></i> Divisi {{ $divisi }}</span>
                    <span class="inline-flex items-center gap-1.5"><i class="bi bi-person-vcard text-orange-200"></i> NIP {{ $nip }}</span>
                    <span class="inline-flex items-center gap-1.5"><i class="bi bi-shield-check text-orange-200"></i> Atasan: <strong>{{ $atasan }}</strong></span>
                </div>
            </section>

            {{-- Statistik --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as $s)
                    <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                        <span class="grid h-10 w-10 place-items-center rounded-xl {{ $s['bg'] }} {{ $s['fg'] }}">
                            <i class="bi {{ $s['icon'] }} text-base"></i>
                        </span>
                        <p class="mt-4 flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-gray-900">{{ $s['jumlah'] }}</span>
                            <span class="text-xs font-medium text-gray-500">{{ $s['satuan'] }}</span>
                        </p>
                        <p class="mt-1.5 text-sm font-bold text-gray-900">{{ $s['judul'] }}</p>
                        <p class="mt-0.5 text-xs text-gray-500">{{ $s['ket'] }}</p>
                    </div>
                @endforeach
            </section>

            {{-- Bagian bawah --}}
            <section class="grid grid-cols-1 gap-5 lg:grid-cols-3">

                {{-- Pengajuan Saya --}}
                <div class="rounded-2xl border border-orange-100 bg-white shadow-sm lg:col-span-2">
                    <div class="flex items-start justify-between gap-3 p-5 pb-4">
                        <div>
                            <h3 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                                <i class="bi bi-file-earmark-text text-brand-dark"></i> Pengajuan Saya
                            </h3>
                            <p class="mt-1 text-xs text-gray-500">Pembaruan status terakhir pengajuan kendaraan dan driver Anda.</p>
                        </div>
                        <a href="{{ route('karyawan.peminjaman.create') }}"
                           class="inline-flex shrink-0 items-center gap-1 text-sm font-bold text-[#A85A14] hover:underline">
                            Buka formulir <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="divide-y divide-orange-100 border-t border-orange-100">
                        @forelse ($pengajuan as $p)
                            <div class="flex items-center gap-3.5 p-4 sm:px-5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-orange-100 bg-orange-50 text-lg text-[#A85A14]">
                                    <i class="bi bi-car-front"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-semibold text-gray-600">{{ $p['kode'] }}</span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-orange-200 bg-orange-50 px-2.5 py-0.5 text-[11px] font-bold text-[#9C5210]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-brand-dark"></span>
                                            {{ $p['status'] }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-sm font-bold text-gray-900">{{ $p['unit'] }}</p>
                                    <p class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-gray-500">
                                        {{ $p['waktu'] }}
                                        <i class="bi bi-arrow-right text-[10px] text-gray-400"></i>
                                        {{ $p['lokasi'] }}
                                    </p>
                                </div>
                                <a href="{{ $p['url'] }}"
                                   class="inline-flex shrink-0 items-center gap-1 rounded-xl border border-orange-200 bg-white px-3 py-2 text-xs font-bold text-gray-800 transition hover:bg-orange-50">
                                    Detail <i class="bi bi-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        @empty
                            <p class="p-6 text-center text-sm text-gray-500">
                                Belum ada pengajuan. Klik &ldquo;Buka formulir&rdquo; untuk mengajukan peminjaman.
                            </p>
                        @endforelse
                    </div>
                </div>

                {{-- Alur Persetujuan --}}
                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <i class="bi bi-diagram-3 text-brand-dark"></i> Alur Persetujuan
                    </h3>
                    <ol class="mt-4 space-y-4">
                        @foreach ($alur as $a)
                            <li class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-orange-200 bg-orange-50 text-[#A85A14]">
                                    <i class="bi {{ $a['icon'] }}"></i>
                                </span>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-gray-900">{{ $a['judul'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $a['ket'] }}</p>
                                </div>
                                <span class="font-mono text-xs font-semibold text-gray-400">{{ $a['no'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        </main>
    </div>
</div>
</body>
</html>