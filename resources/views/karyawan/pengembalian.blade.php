<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengembalian Kendaraan - SiPinjam</title>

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
    $user    = auth()->user();
    $nama    = $user->name ?? 'Budi Santoso';
    $inisial = collect(preg_split('/\s+/', trim($nama)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $tanggal = now()->locale('id')->translatedFormat('l, d F Y');

    /* ====== HELPER ROUTE AMAN ====== */
    $safeRoute = function (array $names, string $fallbackPath) {
        foreach ($names as $name) {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                return route($name);
            }
        }
        return url($fallbackPath);
    };

    $urlDashboard = $safeRoute(['karyawan.dashboard'], '/karyawan/dashboard');
    $urlAjukan    = $safeRoute(['karyawan.peminjaman.create'], '/karyawan/peminjaman/ajukan');
    $urlKembali   = $safeRoute(['karyawan.pengembalian'], '/karyawan/pengembalian');
    $urlRiwayat   = $safeRoute(['karyawan.peminjaman'], '/karyawan/peminjaman');
    $urlLogout    = $safeRoute(['logout'], '/logout');
    $urlStore     = $safeRoute(['karyawan.pengembalian.store'], '/karyawan/pengembalian');

    /* ====== DATA DASAR & PENGAJUAN DARI SESSION ====== */
    $divisi      = 'Pemasaran';
    $jumlahNotif = count(session('pengajuan_saya', []));

    $menu = [
        ['label' => 'Dasbor Saya',        'icon' => 'bi-grid-1x2',      'href' => $urlDashboard, 'active' => false],
        ['label' => 'Ajukan Peminjaman',  'icon' => 'bi-plus-square',   'href' => $urlAjukan,    'active' => false],
        ['label' => 'Pengembalian',       'icon' => 'bi-laptop',        'href' => $urlKembali,   'active' => true],
        ['label' => 'Riwayat Peminjaman', 'icon' => 'bi-clock-history', 'href' => $urlRiwayat,   'active' => false],
    ];

    $antreanPengembalian = collect(session('pengajuan_saya', []))->map(function ($p) use ($nama, $divisi) {
        $unitMentah = (string) ($p['unit'] ?? 'Kendaraan operasional');
        $partsUnit  = preg_split('/\s*[•\-]\s*/', $unitMentah, 2);
        $namaUnit   = trim($partsUnit[0] ?? 'Kendaraan operasional');
        $platUnit   = trim($partsUnit[1] ?? ($p['kode'] ?? '-'));

        $kembaliMentah = (string) ($p['kembali'] ?? '');
        $kembaliPlan   = str_starts_with($kembaliMentah, 'Kembali ')
            ? 'Rencana kembali ' . substr($kembaliMentah, strlen('Kembali '))
            : ($kembaliMentah !== '' ? 'Rencana kembali ' . $kembaliMentah : 'Rencana kembali belum diatur');

        $divisiBersih = preg_replace('/^Divisi\s+/i', '', (string) ($p['divisi'] ?? $divisi));

        return [
            'kode'           => $p['kode'] ?? ('PMJ-' . now()->format('Y') . '-NEW'),
            'kendaraan'      => $namaUnit !== '' ? $namaUnit : 'Kendaraan operasional',
            'plat'           => $platUnit !== '' ? $platUnit : '-',
            'peminjam'       => $p['pemohon'] ?? $nama,
            'peminjam_prev'  => 'Divisi ' . ($divisiBersih !== '' ? $divisiBersih : $divisi),
            'unit_kerja'     => $divisiBersih !== '' ? $divisiBersih : $divisi,
            'driver'         => $p['driver'] ?? 'Tanpa driver',
            'berangkat'      => $p['berangkat'] ?? now()->locale('id')->translatedFormat('d M Y • H:i'),
            'kembali_plan'   => $kembaliPlan,
            'kembali_aktual' => '—',
            'tujuan'         => $p['tujuan'] ?? 'Operasional Dinas',
            'keperluan'      => $p['keperluan'] ?? '',
            'status_label'   => $p['status'] ?? 'Menunggu Atasan',
            'badge_top'      => 'BARU',
            'badge_cls'      => 'bg-orange-50 text-[#A85A14] border-orange-200',
            'alert_text'     => 'Baru diajukan • Formulir belum diisi',
            'alert_cls'      => 'border-amber-200 bg-amber-50/70 text-amber-800',
            'filter_tags'    => 'semua baru',
            'odo_awal'       => '',
            'odo_akhir'      => '',
            'bbm_awal'       => 'Penuh',
            'bbm_akhir'      => '3/4',
            'catatan'        => $p['keperluan'] ?? '',
        ];
    })->values()->all();

    $defaultItem            = $antreanPengembalian[0] ?? null;
    $pengingatKeterlambatan = [];
    $menungguVerifikasiPga  = [];

    $riwayatPengembalian = collect($antreanPengembalian)->map(function ($item) {
        return [
            'kode'           => $item['kode'],
            'peminjam'       => $item['peminjam'],
            'peminjam_prev'  => 'Divisi ' . $item['unit_kerja'],
            'kendaraan'      => $item['kendaraan'] . ' • ' . $item['plat'],
            'driver'         => str_replace('Driver: ', '', $item['driver']),
            'jadwal_rencana' => $item['berangkat'] . ' – ' . str_replace('Rencana kembali ', '', $item['kembali_plan']),
            'kembali_aktual' => $item['kembali_aktual'],
            'status'         => 'Belum diisi',
            'status_cls'     => 'bg-orange-50 text-[#A85A14] border-orange-200',
            'cat'            => 'belum_diisi',
        ];
    })->values()->all();

    $cntRiwayatSemua   = count($riwayatPengembalian);
    $cntMenungguVerif = collect($riwayatPengembalian)->where('cat', 'menunggu_verifikasi')->count();
    $cntTerverifikasi  = collect($riwayatPengembalian)->where('cat', 'terverifikasi')->count();
    $cntDitolak        = collect($riwayatPengembalian)->where('cat', 'ditolak')->count();
    $cntBelumDiisi     = collect($riwayatPengembalian)->where('cat', 'belum_diisi')->count();
@endphp

<div class="flex min-h-screen">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="relative z-30 sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-gradient-to-b from-brand-dark to-[#C9731C] text-white lg:flex">
        <div class="flex items-center gap-3 border-b border-white/20 px-5 py-5">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-white/25 text-xl"><i class="bi bi-car-front-fill"></i></div>
            <div>
                <p class="text-base font-extrabold">SiPinjam</p>
                <p class="text-[11px] font-medium text-white/90">Peminjaman Kendaraan</p>
            </div>
        </div>

        <p class="px-5 pb-2 pt-5 text-[10px] font-bold tracking-widest text-white/80">MENU UTAMA</p>
        <nav class="pointer-events-auto relative z-30 space-y-1 px-3">
            @foreach ($menu as $m)
                <a href="{{ $m['href'] }}"
                   class="pointer-events-auto relative z-30 flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold transition
                          {{ $m['active'] ? 'bg-white text-[#A85A14] shadow-sm' : 'text-white/95 hover:bg-white/15' }}">
                    <i class="bi {{ $m['icon'] }} text-base"></i> {{ $m['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="mx-3 mt-6 rounded-xl border border-white/20 bg-black/10 p-4">
            <p class="flex items-center gap-2 text-xs font-bold"><i class="bi bi-person-badge"></i> Peran Anda</p>
            <p class="mt-2 text-xs leading-relaxed text-white/90">
                Mengajukan peminjaman, memantau persetujuan, dan mengisi formulir pengembalian.
            </p>
        </div>

        <div class="mt-auto space-y-1.5 border-t border-white/20 p-3">
            <div class="flex items-center gap-3 rounded-xl bg-black/10 px-3 py-2.5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-xs font-extrabold text-[#A85A14]">{{ $inisial }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold">{{ $nama }}</p>
                    <p class="text-[11px] font-medium text-white/85">Peminjam</p>
                </div>
            </div>
            <form method="POST" action="{{ $urlLogout }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] font-semibold text-white/95 transition hover:bg-white/15">
                    <i class="bi bi-box-arrow-left text-base"></i> Keluar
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
                    <i class="bi bi-calendar3 text-brand-dark"></i> {{ $tanggal }}
                </span>
                <button type="button" aria-label="Notifikasi"
                        class="relative grid h-10 w-10 place-items-center rounded-xl border border-orange-200 bg-white text-gray-700 transition hover:bg-orange-50">
                    <i class="bi bi-bell"></i>
                    @if ($jumlahNotif)
                        <span class="absolute -right-1.5 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">{{ $jumlahNotif }}</span>
                    @endif
                </button>
                <div class="flex items-center gap-2.5 border-l border-orange-100 pl-3">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-dark text-xs font-extrabold text-white">{{ $inisial }}</span>
                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-gray-900">{{ $nama }}</p>
                        <p class="text-[11px] font-medium text-gray-500">Peminjam</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="space-y-5 px-5 py-6 sm:px-8">

            {{-- Judul halaman + pill waktu acuan --}}
            <section class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h1 class="text-2xl font-extrabold text-gray-900">Pengembalian Kendaraan &amp; Pemakaian Aktual</h1>
                <div class="inline-flex shrink-0 items-center gap-3 rounded-xl border border-orange-200 bg-white px-4 py-2.5 shadow-sm">
                    <i class="bi bi-clock text-lg text-brand-dark"></i>
                    <div class="leading-tight">
                        <p class="text-[11px] text-gray-500">Waktu acuan sistem</p>
                        <p class="text-xs font-bold text-gray-900">{{ now()->locale('id')->translatedFormat('d M Y • H.i') }}</p>
                    </div>
                </div>
            </section>

            {{-- 4 Kartu Statistik --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="flex items-center gap-3.5 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-orange-50 text-lg text-[#C9731C]">
                        <i class="bi bi-file-earmark-text"></i>
                    </span>
                    <div>
                        <p class="text-[11px] font-medium text-gray-500">Formulir belum diisi</p>
                        <p class="mt-0.5 text-base font-extrabold text-gray-900">
                            <span class="text-lg text-[#C9731C]">{{ count($antreanPengembalian) }}</span> <span class="text-xs font-semibold text-gray-600">unit</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-rose-50 text-lg text-rose-600">
                        <i class="bi bi-alarm"></i>
                    </span>
                    <div>
                        <p class="text-[11px] font-medium text-gray-500">Terlambat dikembalikan</p>
                        <p class="mt-0.5 text-base font-extrabold text-gray-900">
                            <span class="text-lg text-rose-600">{{ count($pengingatKeterlambatan) }}</span> <span class="text-xs font-semibold text-gray-600">unit</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-orange-50 text-lg text-[#A85A14]">
                        <i class="bi bi-shield-check"></i>
                    </span>
                    <div>
                        <p class="text-[11px] font-medium text-gray-500">Menunggu verifikasi PGA</p>
                        <p class="mt-0.5 text-base font-extrabold text-gray-900">
                            <span class="text-lg text-[#A85A14]">{{ count($menungguVerifikasiPga) }}</span> <span class="text-xs font-semibold text-gray-600">formulir</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-50 text-lg text-emerald-600">
                        <i class="bi bi-check-circle"></i>
                    </span>
                    <div>
                        <p class="text-[11px] font-medium text-gray-500">Terverifikasi &amp; tersedia</p>
                        <p class="mt-0.5 text-base font-extrabold text-gray-900">
                            <span class="text-lg text-emerald-600">0</span> <span class="text-xs font-semibold text-gray-600">unit</span>
                        </p>
                    </div>
                </div>
            </section>

            {{-- Banner Profil Peminjam --}}
            <section class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-[#C9731C] text-sm font-extrabold text-white">{{ $inisial }}</span>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $nama }}</p>
                        <p class="text-xs text-gray-500">
                            Bertindak sebagai <strong class="text-[#A85A14]">Peminjam</strong> • Divisi {{ $divisi }}
                        </p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3 py-1.5 text-[11px] font-bold text-[#A85A14]">
                    <i class="bi bi-lock"></i> Hak akses sesuai akun Anda
                </span>
            </section>

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div class="flex items-center gap-2.5 rounded-2xl border border-green-200 bg-green-50 px-4 py-3.5 text-sm font-semibold text-green-800 shadow-sm">
                    <i class="bi bi-check-circle-fill text-base text-green-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm font-medium text-red-700 shadow-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Bar Tab Utama --}}
            <section class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex flex-wrap gap-1 rounded-full border border-orange-100 bg-white p-1 shadow-sm" role="tablist">
                    <button type="button" data-main-tab="form" role="tab"
                            class="main-tab inline-flex items-center gap-2 rounded-full bg-[#C9731C] px-4 py-2 text-xs font-bold text-white shadow-sm transition sm:text-sm">
                        <i class="bi bi-file-earmark-check"></i> Formulir Pengembalian
                        <span class="rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-extrabold">{{ count($antreanPengembalian) }}</span>
                    </button>
                    <button type="button" data-main-tab="verifikasi" role="tab"
                            class="main-tab inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold text-gray-600 transition hover:bg-orange-50 sm:text-sm">
                        <i class="bi bi-shield-check"></i> Verifikasi PGA
                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-[10px] font-extrabold text-[#A85A14]">{{ count($menungguVerifikasiPga) }}</span>
                    </button>
                    <button type="button" data-main-tab="riwayat" role="tab"
                            class="main-tab inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold text-gray-600 transition hover:bg-orange-50 sm:text-sm">
                        <i class="bi bi-clock-history"></i> Riwayat Peminjaman
                    </button>
                </div>

                <p class="flex items-center gap-1.5 text-xs text-gray-500">
                    <i class="bi bi-lock"></i> Unit ditahan sampai formulir pengembalian diverifikasi.
                </p>
            </section>

            {{-- ================= TAB 1: FORMULIR PENGEMBALIAN (3 KOLOM) ================= --}}
            <section id="tab-panel-form" class="grid grid-cols-1 gap-5 lg:grid-cols-12">

                {{-- Kolom Kiri (3 col): Menunggu formulir --}}
                <div class="space-y-3 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm lg:col-span-3">
                    <div class="flex items-center justify-between">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                            <i class="bi bi-file-earmark-text text-brand-dark"></i> Menunggu formulir
                        </h2>
                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-[11px] font-extrabold text-[#A85A14]">{{ count($antreanPengembalian) }}</span>
                    </div>

                    <div class="relative">
                        <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                        <input id="cariAntrean" type="search" placeholder="Cari ID, pemohon, atau kendaraan..."
                               class="w-full rounded-xl border border-orange-200 bg-white py-2 pl-8 pr-3 text-xs text-gray-800 placeholder-gray-400 focus:border-brand-dark focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-1.5 rounded-xl bg-orange-50/70 p-1 text-[11px] font-bold">
                        <button type="button" data-qfilter="semua" class="qf-btn rounded-lg bg-white py-1.5 text-[#A85A14] shadow-sm">
                            Semua {{ count($antreanPengembalian) }}
                        </button>
                        <button type="button" data-qfilter="terlambat" class="qf-btn rounded-lg py-1.5 text-gray-500 hover:text-gray-800">
                            Terlambat {{ count($pengingatKeterlambatan) }}
                        </button>
                        <button type="button" data-qfilter="perbaikan" class="qf-btn col-span-2 rounded-lg py-1.5 text-gray-500 hover:text-gray-800">
                            Perlu perbaikan 0
                        </button>
                    </div>

                    <div id="listAntrean" class="max-h-[760px] space-y-2.5 overflow-y-auto pr-0.5">
                        @forelse ($antreanPengembalian as $idx => $a)
                            <button type="button"
                                    data-qtags="{{ $a['filter_tags'] ?? 'semua' }}"
                                    data-qtext="{{ strtolower(($a['kode'] ?? '') . ' ' . ($a['kendaraan'] ?? '') . ' ' . ($a['plat'] ?? '') . ' ' . ($a['peminjam'] ?? '') . ' ' . ($a['unit_kerja'] ?? '')) }}"
                                    data-payload="{{ base64_encode(json_encode($a, JSON_UNESCAPED_UNICODE)) }}"
                                    class="antrean-item w-full cursor-pointer rounded-xl border p-3 text-left transition hover:border-brand-dark {{ $idx === 0 ? 'border-[#C9731C] bg-orange-50/50 ring-1 ring-[#C9731C]/30' : 'border-orange-100 bg-white' }}">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-mono text-[10px] font-bold text-[#A85A14]">{{ $a['kode'] }}</p>
                                        <p class="mt-0.5 text-xs font-extrabold text-gray-900">{{ $a['kendaraan'] }}</p>
                                        <span class="mt-1 inline-block rounded bg-orange-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-gray-700">{{ $a['plat'] }}</span>
                                    </div>
                                    @if (!empty($a['badge_top']))
                                        <span class="rounded border px-1.5 py-0.5 text-[9px] font-extrabold tracking-wide {{ $a['badge_cls'] ?? '' }}">{{ $a['badge_top'] }}</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-[11px] text-gray-500">{{ $a['peminjam'] }} • Divisi {{ $a['unit_kerja'] }}</p>
                                <p class="mt-1 flex items-center gap-1 text-[11px] text-gray-400">
                                    <i class="bi bi-box-arrow-in-left"></i> {{ $a['kembali_plan'] }}
                                </p>
                                <div class="mt-2 rounded-lg border px-2 py-1 text-[11px] font-semibold {{ $a['alert_cls'] ?? '' }}">
                                    {{ $a['alert_text'] ?? '' }}
                                </div>
                            </button>
                        @empty
                            <div class="rounded-xl border border-dashed border-orange-200 p-6 text-center text-xs text-gray-400">
                                Belum ada antrean formulir pengembalian.
                            </div>
                        @endforelse
                    </div>

                    <p class="border-t border-orange-100 pt-2.5 text-[11px] leading-relaxed text-gray-400">
                        <i class="bi bi-info-circle"></i> Formulir wajib sebelum kendaraan dilepas ke peminjam berikutnya.
                    </p>
                </div>

                {{-- Kolom Tengah (6 col): Formulir Pengembalian & Pemakaian Aktual --}}
                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm lg:col-span-6">
                    <div class="flex flex-wrap items-start justify-between gap-2 border-b border-orange-100 pb-4">
                        <div>
                            <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                                <i class="bi bi-laptop text-brand-dark"></i> Formulir Pengembalian &amp; Pemakaian Aktual
                            </h2>
                            <p id="form-subtitle" class="mt-1 text-xs text-gray-500">
                                Wajib diisi untuk pengajuan <strong id="sub-kode" class="font-mono text-gray-800">{{ $defaultItem['kode'] ?? '—' }}</strong> sebelum kendaraan dapat dipinjam kembali.
                            </p>
                        </div>
                        <span id="form-status-pill" class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> {{ $defaultItem['status_label'] ?? 'Formulir belum diisi' }}
                        </span>
                    </div>

                    {{-- Ringkasan Unit Terpilih (2 baris x 4 kolom) --}}
                    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl border border-orange-100 bg-orange-50/40 p-3.5 text-xs sm:grid-cols-4">
                        <div>
                            <dt class="text-[10px] text-gray-500">Kendaraan</dt>
                            <dd id="sum-kendaraan" class="mt-0.5 truncate font-bold text-gray-900">{{ $defaultItem['kendaraan'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Plat nomor</dt>
                            <dd id="sum-plat" class="mt-0.5 font-mono font-bold text-gray-900">{{ $defaultItem['plat'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Peminjam</dt>
                            <dd id="sum-peminjam" class="mt-0.5 truncate font-bold text-gray-900">{{ $defaultItem['peminjam'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Driver</dt>
                            <dd id="sum-driver" class="mt-0.5 truncate font-bold text-gray-900">{{ $defaultItem['driver'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Rencana berangkat</dt>
                            <dd id="sum-berangkat" class="mt-0.5 font-semibold text-gray-800">{{ $defaultItem['berangkat'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Rencana kembali</dt>
                            <dd id="sum-kembali" class="mt-0.5 font-semibold text-gray-800">{{ isset($defaultItem['kembali_plan']) ? str_replace('Rencana kembali ', '', $defaultItem['kembali_plan']) : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Tujuan / Keperluan</dt>
                            <dd id="sum-tujuan" class="mt-0.5 truncate font-semibold text-gray-800">{{ $defaultItem['tujuan'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] text-gray-500">Unit kerja</dt>
                            <dd id="sum-unitkerja" class="mt-0.5 truncate font-semibold text-gray-800">{{ isset($defaultItem['unit_kerja']) ? 'Divisi ' . $defaultItem['unit_kerja'] : '—' }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ $urlStore }}" class="mt-5 space-y-5">
                        @csrf
                        <input type="hidden" id="inp-peminjaman" name="peminjaman" value="{{ old('peminjaman', $defaultItem['kode'] ?? '') }}">

                        {{-- Waktu Pemakaian Aktual --}}
                        <div>
                            <p class="mb-2.5 flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-500">
                                <i class="bi bi-clock text-brand-dark"></i> WAKTU PEMAKAIAN AKTUAL
                            </p>
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label for="f-brg-aktual" class="lbl">Keberangkatan aktual <span class="text-red-600">*</span></label>
                                    <input id="f-brg-aktual" name="berangkat_aktual" type="datetime-local" step="60"
                                           value="{{ old('berangkat_aktual', '') }}" class="inp">
                                    <p id="hint-brg" class="mt-1 text-[11px] text-gray-400">Rencana: {{ $defaultItem['berangkat'] ?? '—' }}</p>
                                </div>
                                <div>
                                    <label for="f-tgl-kembali" class="lbl">Kembali aktual <span class="text-red-600">*</span></label>
                                    <input id="f-tgl-kembali" name="tanggal_kembali" type="datetime-local" step="60" required
                                           value="{{ old('tanggal_kembali', '') }}" class="inp">
                                    <p id="hint-kbl" class="mt-1 text-[11px] text-gray-400">Rencana: {{ isset($defaultItem['kembali_plan']) ? str_replace('Rencana kembali ', '', $defaultItem['kembali_plan']) : '—' }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Odometer --}}
                        <div>
                            <p class="mb-2.5 flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-500">
                                <i class="bi bi-speedometer2 text-brand-dark"></i> ODOMETER
                            </p>
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label for="f-odo-awal" class="lbl">Odometer berangkat (km) <span class="text-red-600">*</span></label>
                                    <input id="f-odo-awal" name="odometer_berangkat" type="number" min="0"
                                           value="{{ old('odometer_berangkat', $defaultItem['odo_awal'] ?? '') }}" placeholder="Contoh: 38400" class="inp">
                                </div>
                                <div>
                                    <label for="f-odo-akhir" class="lbl">Odometer kembali (km) <span class="text-red-600">*</span></label>
                                    <input id="f-odo-akhir" name="odometer_kembali" type="number" min="0"
                                           value="{{ old('odometer_kembali', $defaultItem['odo_akhir'] ?? '') }}" placeholder="Contoh: 38540" class="inp">
                                </div>
                            </div>
                            <div class="mt-2.5 flex items-center justify-between rounded-xl border border-orange-100 bg-orange-50/40 px-3.5 py-2 text-xs">
                                <span class="text-gray-500">Jarak tempuh tercatat</span>
                                <span id="jarakTempuh" class="font-bold text-gray-900">— km</span>
                            </div>
                        </div>

                        {{-- Level Bahan Bakar --}}
                        <div>
                            <p class="mb-2.5 flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-500">
                                <i class="bi bi-fuel-pump text-brand-dark"></i> LEVEL BAHAN BAKAR
                            </p>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="f-bbm-awal" class="lbl">BBM saat berangkat <span class="text-red-600">*</span></label>
                                    <select id="f-bbm-awal" name="bbm_berangkat" class="inp">
                                        @foreach (['Penuh' => 100, '3/4' => 75, '1/2' => 50, '1/4' => 25] as $lbl => $pct)
                                            <option value="{{ $lbl }}" data-pct="{{ $pct }}" {{ old('bbm_berangkat', $defaultItem['bbm_awal'] ?? 'Penuh') === $lbl ? 'selected' : '' }}>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-orange-100">
                                            <div id="bar-bbm-awal" class="h-full rounded-full bg-emerald-500 transition-all" style="width: 100%"></div>
                                        </div>
                                        <span id="pct-bbm-awal" class="text-[11px] font-semibold text-gray-500">100%</span>
                                    </div>
                                </div>
                                <div>
                                    <label for="f-bbm-akhir" class="lbl">BBM saat kembali <span class="text-red-600">*</span></label>
                                    <select id="f-bbm-akhir" name="bbm_kembali" class="inp">
                                        @foreach (['Penuh' => 100, '3/4' => 75, '1/2' => 50, '1/4' => 25] as $lbl => $pct)
                                            <option value="{{ $lbl }}" data-pct="{{ $pct }}" {{ old('bbm_akhir', $defaultItem['bbm_akhir'] ?? '3/4') === $lbl ? 'selected' : '' }}>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-orange-100">
                                            <div id="bar-bbm-akhir" class="h-full rounded-full bg-brand-dark transition-all" style="width: 75%"></div>
                                        </div>
                                        <span id="pct-bbm-akhir" class="text-[11px] font-semibold text-gray-500">75%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kondisi Kendaraan Saat Dikembalikan --}}
                        <div>
                            <p class="mb-2.5 flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-500">
                                <i class="bi bi-wrench-adjustable text-brand-dark"></i> KONDISI KENDARAAN SAAT DIKEMBALIKAN
                            </p>
                            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                                @foreach ([
                                    ['val' => 'baik',  'label' => 'Baik'],
                                    ['val' => 'lecet', 'label' => 'Perlu Perhatian'],
                                    ['val' => 'rusak', 'label' => 'Rusak Ringan'],
                                    ['val' => 'rusak', 'label' => 'Rusak Berat'],
                                ] as $idx => $opt)
                                    <label class="relative block cursor-pointer">
                                        <input type="radio" name="kondisi" value="{{ $opt['val'] }}"
                                               class="kondisi-radio peer sr-only"
                                               {{ $idx === 0 ? 'checked' : '' }}>
                                        <div class="rounded-xl border border-orange-200 bg-white px-3 py-2.5 text-center text-xs font-bold text-gray-700 transition
                                                    hover:border-brand-dark peer-checked:border-[#C9731C] peer-checked:bg-orange-50 peer-checked:text-[#A85A14] peer-checked:ring-1 peer-checked:ring-[#C9731C]">
                                            {{ $opt['label'] }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-3">
                                <div class="mb-1 flex items-center justify-between">
                                    <label for="f-catatan" class="lbl !mb-0">Catatan kondisi <span class="font-normal text-gray-400">(opsional)</span></label>
                                    <span id="cntCatatan" class="text-[11px] text-gray-400">0/500</span>
                                </div>
                                <textarea id="f-catatan" name="catatan" rows="3" maxlength="500"
                                          placeholder="Contoh: bodi lecet di pintu belakang, ban cadangan sudah dipakai."
                                          class="inp">{{ old('catatan', $defaultItem['catatan'] ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- Insiden Selama Pemakaian --}}
                        <div class="border-t border-orange-100 pt-4">
                            <p class="flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-500">
                                <i class="bi bi-exclamation-triangle text-brand-dark"></i> INSIDEN SELAMA PEMAKAIAN
                            </p>
                            <div class="mt-2.5 flex items-center gap-2">
                                <button type="button" id="btnInsidenTidak"
                                        class="rounded-xl border border-[#C9731C] bg-[#C9731C] px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                                    Tidak ada insiden
                                </button>
                                <button type="button" id="btnInsidenYa"
                                        class="rounded-xl border border-orange-200 bg-white px-4 py-1.5 text-xs font-bold text-gray-600 hover:bg-orange-50">
                                    Ada insiden
                                </button>
                            </div>
                            <div id="boxInsiden" class="mt-3 hidden">
                                <input type="text" name="detail_insiden"
                                       placeholder="Uraikan singkat insiden (lokasi, waktu, dan pihak terkait)..."
                                       class="inp">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t border-orange-100 pt-4">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-[#C9731C] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#B5601A] sm:text-sm">
                                <i class="bi bi-send"></i> Kirim Formulir Pengembalian
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Kolom Kanan (3 col): Pengingat & Aturan --}}
                <aside class="space-y-4 lg:col-span-3">

                    {{-- Pengingat Keterlambatan --}}
                    <div class="rounded-2xl border border-rose-200/80 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-rose-700">
                                <i class="bi bi-exclamation-circle"></i> Pengingat Keterlambatan
                            </h3>
                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold text-rose-700">{{ count($pengingatKeterlambatan) }}</span>
                        </div>

                        <div class="mt-3 space-y-2.5">
                            @forelse ($pengingatKeterlambatan as $pk)
                                <div class="rounded-xl border border-rose-100 bg-rose-50/40 p-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold text-gray-900">{{ $pk['kendaraan'] }}</p>
                                        <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">{{ $pk['kode'] }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-gray-500">{{ $pk['peminjam'] }} • {{ $pk['plat'] }}</p>
                                    <p class="mt-1.5 flex items-center gap-1 text-[11px] font-semibold text-rose-600">
                                        <i class="bi bi-alarm"></i> {{ $pk['kembali_plan'] }}
                                    </p>
                                </div>
                            @empty
                                <p class="rounded-xl border border-dashed border-rose-200 p-3 text-center text-[11px] text-gray-400">
                                    Tidak ada pengingat keterlambatan.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Formulir Belum Lengkap --}}
                    <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                        <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-gray-900">
                            <i class="bi bi-file-earmark-break text-brand-dark"></i> Formulir Belum Lengkap
                        </h3>
                        <p class="mt-1 text-[11px] leading-relaxed text-gray-500">
                            {{ count($antreanPengembalian) }} pengajuan tercatat pada daftar pengembalian dan menunggu pengisian formulir aktual.
                        </p>

                        <div class="mt-3 space-y-2">
                            @forelse (array_slice($antreanPengembalian, 0, 3) as $bl)
                                <div class="flex items-center justify-between rounded-xl border border-orange-100 bg-orange-50/40 px-3 py-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-gray-900">{{ $bl['kendaraan'] }}</p>
                                        <p class="text-[10px] font-medium text-[#A85A14]">
                                            {{ $bl['kode'] }} • {{ $bl['peminjam'] }}
                                        </p>
                                    </div>
                                    <i class="bi bi-chevron-right shrink-0 text-xs text-gray-400"></i>
                                </div>
                            @empty
                                <p class="rounded-xl border border-dashed border-orange-200 p-3 text-center text-[11px] text-gray-400">
                                    Tidak ada formulir belum lengkap.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Menunggu Verifikasi PGA --}}
                    <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                        <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-gray-900">
                            <i class="bi bi-shield-check text-brand-dark"></i> Menunggu Verifikasi PGA
                        </h3>
                        <div class="mt-3 space-y-2">
                            @forelse ($menungguVerifikasiPga as $mv)
                                <div class="flex items-center justify-between rounded-xl border border-orange-100 bg-orange-50/40 px-3 py-2">
                                    <div>
                                        <p class="text-xs font-bold text-gray-900">{{ $mv['unit'] }}</p>
                                        <p class="text-[10px] text-gray-500">{{ $mv['pemohon'] }}</p>
                                    </div>
                                    <i class="bi bi-chevron-right text-xs text-gray-400"></i>
                                </div>
                            @empty
                                <p class="rounded-xl border border-dashed border-orange-200 p-3 text-center text-[11px] text-gray-400">
                                    Tidak ada data menunggu verifikasi PGA.
                                </p>
                            @endforelse
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <div class="rounded-xl bg-orange-50 p-2.5">
                                <p class="text-[10px] font-medium text-[#9C5210]">Menunggu verifikasi</p>
                                <p class="text-sm font-extrabold text-[#A85A14]">{{ count($menungguVerifikasiPga) }}</p>
                            </div>
                            <div class="rounded-xl bg-emerald-50 p-2.5">
                                <p class="text-[10px] font-medium text-emerald-700">Kendaraan siap</p>
                                <p class="text-sm font-extrabold text-emerald-900">0</p>
                            </div>
                        </div>
                    </div>

                    {{-- Aturan Penahanan Kendaraan --}}
                    <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                        <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-gray-900">
                            <i class="bi bi-shield-lock text-brand-dark"></i> Aturan Penahanan Kendaraan
                        </h3>
                        <ul class="mt-3 space-y-2 text-xs font-medium text-gray-700">
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Formulir pengembalian wajib diisi peminjam</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Admin PGA memverifikasi odometer &amp; kondisi</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Unit baru tersedia setelah terverifikasi</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Keterlambatan otomatis memicu pengingat</li>
                        </ul>
                    </div>
                </aside>
            </section>

            {{-- ================= TAB 2: VERIFIKASI PGA (2 KOLOM) ================= --}}
            <section id="tab-panel-verifikasi" class="hidden grid-cols-1 gap-5 lg:grid-cols-12">

                {{-- Kolom Kiri (9 col): Kartu Pembatasan Akses Admin PGA --}}
                <div class="flex min-h-[360px] items-center justify-center rounded-2xl border border-orange-100 bg-white p-6 text-center shadow-sm lg:col-span-9">
                    <div class="max-w-md space-y-3">
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-orange-50 text-2xl text-[#C9731C] ring-1 ring-orange-200/70">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h2 class="text-base font-extrabold text-gray-900">Verifikasi dilakukan oleh Admin PGA</h2>
                        <p class="text-xs leading-relaxed text-gray-500">
                            Hanya Admin PGA yang dapat memverifikasi pengembalian dan melepas kendaraan kembali ke pool. Anda saat ini bertindak sebagai <strong class="font-bold text-[#A85A14]">Peminjam</strong>.
                        </p>
                        <div class="pt-1">
                            <span class="inline-flex items-center gap-1.5 rounded-xl border border-orange-200 bg-orange-50/60 px-4 py-2 text-xs font-bold text-gray-700">
                                <i class="bi bi-lock text-[#A85A14]"></i> Verifikasi hanya dapat dilakukan oleh akun Admin PGA.
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan (3 col): Pengingat & Formulir Belum Lengkap --}}
                <aside class="space-y-4 lg:col-span-3">
                    <div class="rounded-2xl border border-rose-200/80 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-rose-700">
                                <i class="bi bi-exclamation-circle"></i> Pengingat Keterlambatan
                            </h3>
                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold text-rose-700">{{ count($pengingatKeterlambatan) }}</span>
                        </div>
                        <div class="mt-3">
                            <p class="rounded-xl border border-dashed border-rose-200 p-3 text-center text-[11px] text-gray-400">
                                Tidak ada pengingat keterlambatan.
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                        <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-gray-900">
                            <i class="bi bi-file-earmark-break text-brand-dark"></i> Formulir Belum Lengkap
                        </h3>
                        <p class="mt-1 text-[11px] leading-relaxed text-gray-500">
                            {{ count($antreanPengembalian) }} pengajuan tercatat pada daftar pengembalian dan menunggu pengisian formulir aktual.
                        </p>
                        <div class="mt-3 space-y-2">
                            @forelse (array_slice($antreanPengembalian, 0, 2) as $bl)
                                <div class="flex items-center justify-between rounded-xl border border-orange-100 bg-orange-50/40 px-3 py-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-gray-900">{{ $bl['kendaraan'] }}</p>
                                        <p class="text-[10px] font-medium text-[#A85A14]">{{ $bl['kode'] }} • {{ $bl['peminjam'] }}</p>
                                    </div>
                                    <i class="bi bi-chevron-right shrink-0 text-xs text-gray-400"></i>
                                </div>
                            @empty
                                <p class="rounded-xl border border-dashed border-orange-200 p-3 text-center text-[11px] text-gray-400">
                                    Tidak ada formulir belum lengkap.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </section>

            {{-- ================= TAB 3: RIWAYAT PEMINJAMAN KENDARAAN ================= --}}
            <section id="tab-panel-riwayat" class="hidden grid-cols-1 gap-5 lg:grid-cols-12">

                {{-- Kolom Kiri (9 col): Riwayat Peminjaman Kendaraan --}}
                <div class="space-y-4 rounded-2xl border border-orange-100 bg-white p-5 shadow-sm lg:col-span-9">
                    <div>
                        <h2 class="flex items-center gap-2 text-base font-extrabold text-gray-900">
                            <i class="bi bi-clock-history text-[#C9731C]"></i> Riwayat Peminjaman Kendaraan
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Menampilkan peminjam saat ini, peminjam sebelumnya, driver, jadwal, dan status verifikasi setiap unit.
                        </p>
                    </div>

                    {{-- Pencarian --}}
                    <div class="relative max-w-xs">
                        <i class="bi bi-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                        <input id="cariRiwayat" type="search" placeholder="Cari kendaraan, peminjam, driver..."
                               class="w-full rounded-xl border border-orange-200 bg-white py-2 pl-9 pr-3 text-xs text-gray-800 placeholder-gray-400 focus:border-brand-dark focus:outline-none">
                    </div>

                    {{-- Filter Status Sub-Tab --}}
                    <div class="flex flex-wrap items-center gap-1.5 rounded-2xl bg-orange-50/70 p-1.5 text-xs font-bold">
                        <button type="button" data-rfilter="semua"
                                class="rf-btn inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-[#A85A14] shadow-sm">
                            <span>Semua</span>
                            <span class="rounded-full bg-orange-100 px-2 py-0.5 text-[10px] font-extrabold text-[#A85A14]">{{ $cntRiwayatSemua }}</span>
                        </button>
                        <button type="button" data-rfilter="menunggu_verifikasi"
                                class="rf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Menunggu verifikasi</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntMenungguVerif }}</span>
                        </button>
                        <button type="button" data-rfilter="terverifikasi"
                                class="rf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Terverifikasi</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntTerverifikasi }}</span>
                        </button>
                        <button type="button" data-rfilter="ditolak"
                                class="rf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Ditolak</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntDitolak }}</span>
                        </button>
                        <button type="button" data-rfilter="belum_diisi"
                                class="rf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Belum diisi</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntBelumDiisi }}</span>
                        </button>
                    </div>

                    {{-- Tabel Riwayat Peminjaman --}}
                    <div class="overflow-x-auto rounded-xl border border-orange-100">
                        <table class="min-w-full divide-y divide-orange-100 text-left text-xs">
                            <thead class="bg-orange-50/50 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-3.5 py-3">ID / PENGAJUAN</th>
                                    <th class="px-3.5 py-3">PEMINJAM SAAT INI</th>
                                    <th class="px-3.5 py-3">KENDARAAN</th>
                                    <th class="px-3.5 py-3">DRIVER</th>
                                    <th class="px-3.5 py-3">JADWAL RENCANA</th>
                                    <th class="px-3.5 py-3">KEMBALI AKTUAL</th>
                                    <th class="px-3.5 py-3">STATUS</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyRiwayat" class="divide-y divide-orange-100 bg-white">
                                @forelse ($riwayatPengembalian as $rk)
                                    <tr class="riwayat-row transition hover:bg-orange-50/30"
                                        data-rcat="{{ $rk['cat'] ?? 'semua' }}"
                                        data-rtext="{{ strtolower(($rk['kode'] ?? '') . ' ' . ($rk['peminjam'] ?? '') . ' ' . ($rk['peminjam_prev'] ?? '') . ' ' . ($rk['kendaraan'] ?? '') . ' ' . ($rk['driver'] ?? '') . ' ' . ($rk['status'] ?? '')) }}">
                                        <td class="whitespace-nowrap px-3.5 py-3 font-mono text-[11px] font-bold text-gray-900">
                                            {{ $rk['kode'] ?? '-' }}
                                        </td>
                                        <td class="px-3.5 py-3">
                                            <p class="font-bold text-gray-900">{{ $rk['peminjam'] ?? '-' }}</p>
                                            <p class="text-[10px] text-gray-400">{{ $rk['peminjam_prev'] ?? '' }}</p>
                                        </td>
                                        <td class="px-3.5 py-3 font-semibold text-gray-800">
                                            {{ $rk['kendaraan'] ?? '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3.5 py-3 text-gray-600">
                                            {{ $rk['driver'] ?? '-' }}
                                        </td>
                                        <td class="px-3.5 py-3 text-[11px] text-gray-600">
                                            {{ $rk['jadwal_rencana'] ?? '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3.5 py-3 text-[11px] font-semibold text-gray-700">
                                            {{ $rk['kembali_aktual'] ?? '—' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3.5 py-3">
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-[10px] font-bold {{ $rk['status_cls'] ?? 'bg-orange-50 text-[#A85A14] border-orange-200' }}">
                                                {{ $rk['status'] ?? 'Belum diisi' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-3.5 py-8 text-center text-xs text-gray-400">
                                            Belum ada riwayat pengembalian.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Kolom Kanan (3 col): Pengingat & Aturan --}}
                <aside class="space-y-4 lg:col-span-3">
                    <div class="rounded-2xl border border-rose-200/80 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-rose-700">
                                <i class="bi bi-exclamation-circle"></i> Pengingat Keterlambatan
                            </h3>
                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold text-rose-700">{{ count($pengingatKeterlambatan) }}</span>
                        </div>
                        <div class="mt-3">
                            <p class="rounded-xl border border-dashed border-rose-200 p-3 text-center text-[11px] text-gray-400">
                                Tidak ada pengingat keterlambatan.
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                        <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-gray-900">
                            <i class="bi bi-shield-lock text-brand-dark"></i> Aturan Penahanan Kendaraan
                        </h3>
                        <ul class="mt-3 space-y-2 text-xs font-medium text-gray-700">
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Formulir pengembalian wajib diisi peminjam</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Admin PGA memverifikasi odometer &amp; kondisi</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Unit baru tersedia setelah terverifikasi</li>
                            <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill text-green-600"></i> Keterlambatan otomatis memicu pengingat</li>
                        </ul>
                    </div>
                </aside>
            </section>

        </main>
    </div>
</div>

<style>
    .lbl { display:block; margin-bottom:.375rem; font-size:.75rem; font-weight:700; color:#374151; }
    .inp { width:100%; border:1px solid #fed7aa; border-radius:.75rem; background:#fff; padding:.65rem .9rem; font-size:.875rem; color:#111827; }
    .inp:focus { outline:2px solid #E08A2E; outline-offset:0; border-color:#E08A2E; }
    #tab-panel-verifikasi:not(.hidden),
    #tab-panel-riwayat:not(.hidden) { display:grid; }
</style>

<script>
    (function () {
        const $  = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

        function decodeB64Utf8(b64) {
            const bin = atob(b64);
            const bytes = new Uint8Array(bin.length);
            for (let i = 0; i < bin.length; i++) bytes[i] = bin.charCodeAt(i);
            return new TextDecoder('utf-8').decode(bytes);
        }

        /* Tab Utama */
        $$('.main-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.dataset.mainTab;
                $$('.main-tab').forEach(function (b) {
                    const active = b.dataset.mainTab === target;
                    b.className = 'main-tab inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition sm:text-sm ' +
                        (active ? 'bg-[#C9731C] text-white shadow-sm' : 'text-gray-600 hover:bg-orange-50');
                });
                $('#tab-panel-form').classList.toggle('hidden', target !== 'form');
                $('#tab-panel-verifikasi').classList.toggle('hidden', target !== 'verifikasi');
                $('#tab-panel-riwayat').classList.toggle('hidden', target !== 'riwayat');
            });
        });

        /* Filter & Pencarian Antrean Kiri */
        let activeQFilter = 'semua';
        function filterAntrean() {
            const q = ($('#cariAntrean')?.value || '').trim().toLowerCase();
            $$('.antrean-item').forEach(function (item) {
                const tags = item.dataset.qtags || '';
                const text = item.dataset.qtext || '';
                const matchFilter = activeQFilter === 'semua' || tags.includes(activeQFilter);
                const matchSearch = !q || text.includes(q);
                item.classList.toggle('hidden', !(matchFilter && matchSearch));
            });
        }

        $$('.qf-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeQFilter = btn.dataset.qfilter;
                $$('.qf-btn').forEach(function (b) {
                    const on = b.dataset.qfilter === activeQFilter;
                    b.className = b.className.replace(/bg-white text-\[#A85A14\] shadow-sm|text-gray-500 hover:text-gray-800/g, '').trim() +
                        ' ' + (on ? 'bg-white text-[#A85A14] shadow-sm' : 'text-gray-500 hover:text-gray-800');
                });
                filterAntrean();
            });
        });
        $('#cariAntrean')?.addEventListener('input', filterAntrean);

        /* Filter & Pencarian Riwayat Peminjaman */
        let activeRFilter = 'semua';
        function filterRiwayat() {
            const q = ($('#cariRiwayat')?.value || '').trim().toLowerCase();
            $$('.riwayat-row').forEach(function (row) {
                const cat = row.dataset.rcat || '';
                const text = row.dataset.rtext || '';
                const matchCat = activeRFilter === 'semua' || cat === activeRFilter;
                const matchSearch = !q || text.includes(q);
                row.classList.toggle('hidden', !(matchCat && matchSearch));
            });
        }

        $$('.rf-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeRFilter = btn.dataset.rfilter;
                $$('.rf-btn').forEach(function (b) {
                    const on = b.dataset.rfilter === activeRFilter;
                    b.className = 'rf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition ' +
                        (on ? 'bg-white text-[#A85A14] shadow-sm' : 'text-gray-600 hover:bg-white/70 hover:text-gray-900');
                });
                filterRiwayat();
            });
        });
        $('#cariRiwayat')?.addEventListener('input', filterRiwayat);

        /* Hitung Jarak Tempuh Odometer */
        function hitungJarak() {
            const awal = parseFloat($('#f-odo-awal')?.value);
            const akhir = parseFloat($('#f-odo-akhir')?.value);
            const out = $('#jarakTempuh');
            if (!out) return;
            if (!Number.isNaN(awal) && !Number.isNaN(akhir) && akhir >= awal) {
                out.textContent = `${(akhir - awal).toLocaleString('id-ID')} km`;
            } else {
                out.textContent = '— km';
            }
        }
        $('#f-odo-awal')?.addEventListener('input', hitungJarak);
        $('#f-odo-akhir')?.addEventListener('input', hitungJarak);

        /* Sinkronisasi Bar BBM */
        function syncBbm() {
            const selAwal = $('#f-bbm-awal');
            const selAkhir = $('#f-bbm-akhir');
            if (selAwal) {
                const pct = selAwal.options[selAwal.selectedIndex]?.dataset.pct || 100;
                $('#bar-bbm-awal').style.width = pct + '%';
                $('#pct-bbm-awal').textContent = pct + '%';
            }
            if (selAkhir) {
                const pct = selAkhir.options[selAkhir.selectedIndex]?.dataset.pct || 75;
                $('#bar-bbm-akhir').style.width = pct + '%';
                $('#pct-bbm-akhir').textContent = pct + '%';
            }
        }
        $('#f-bbm-awal')?.addEventListener('change', syncBbm);
        $('#f-bbm-akhir')?.addEventListener('change', syncBbm);

        /* Counter Catatan */
        function syncCatatanCount() {
            const ta = $('#f-catatan');
            const cnt = $('#cntCatatan');
            if (ta && cnt) cnt.textContent = `${ta.value.length}/500`;
        }
        $('#f-catatan')?.addEventListener('input', syncCatatanCount);

        /* Toggle Insiden */
        $('#btnInsidenTidak')?.addEventListener('click', function () {
            this.className = 'rounded-xl border border-[#C9731C] bg-[#C9731C] px-4 py-1.5 text-xs font-bold text-white shadow-sm';
            $('#btnInsidenYa').className = 'rounded-xl border border-orange-200 bg-white px-4 py-1.5 text-xs font-bold text-gray-600 hover:bg-orange-50';
            $('#boxInsiden').classList.add('hidden');
        });
        $('#btnInsidenYa')?.addEventListener('click', function () {
            this.className = 'rounded-xl border border-[#C9731C] bg-[#C9731C] px-4 py-1.5 text-xs font-bold text-white shadow-sm';
            $('#btnInsidenTidak').className = 'rounded-xl border border-orange-200 bg-white px-4 py-1.5 text-xs font-bold text-gray-600 hover:bg-orange-50';
            $('#boxInsiden').classList.remove('hidden');
        });

        /* Klik Item Antrean untuk Memuat Data ke Form */
        $$('.antrean-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                $$('.antrean-item').forEach(function (el) {
                    el.classList.remove('border-[#C9731C]', 'bg-orange-50/50', 'ring-1', 'ring-[#C9731C]/30');
                    el.classList.add('border-orange-100', 'bg-white');
                });
                btn.classList.remove('border-orange-100', 'bg-white');
                btn.classList.add('border-[#C9731C]', 'bg-orange-50/50', 'ring-1', 'ring-[#C9731C]/30');

                try {
                    const d = JSON.parse(decodeB64Utf8(btn.dataset.payload || ''));
                    $('#sub-kode').textContent = d.kode || '—';
                    $('#inp-peminjaman').value = d.kode || '';
                    $('#sum-kendaraan').textContent = d.kendaraan || '—';
                    $('#sum-plat').textContent = d.plat || '—';
                    $('#sum-peminjam').textContent = d.peminjam || '—';
                    $('#sum-driver').textContent = d.driver || '—';
                    $('#sum-berangkat').textContent = d.berangkat || '—';
                    $('#sum-kembali').textContent = (d.kembali_plan || '—').replace('Rencana kembali ', '');
                    $('#sum-tujuan').textContent = d.tujuan || '—';
                    $('#sum-unitkerja').textContent = d.unit_kerja ? ('Divisi ' + d.unit_kerja) : '—';
                    $('#hint-brg').textContent = 'Rencana: ' + (d.berangkat || '—');
                    $('#hint-kbl').textContent = 'Rencana: ' + (d.kembali_plan || '—').replace('Rencana kembali ', '');
                    $('#f-odo-awal').value = d.odo_awal || '';
                    $('#f-odo-akhir').value = d.odo_akhir || '';
                    $('#f-bbm-awal').value = d.bbm_awal || 'Penuh';
                    $('#f-bbm-akhir').value = d.bbm_akhir || '3/4';
                    $('#f-catatan').value = d.catatan || '';
                    hitungJarak();
                    syncBbm();
                    syncCatatanCount();
                } catch (err) {
                    console.error(err);
                }
            });
        });

        hitungJarak();
        syncBbm();
        syncCatatanCount();
    })();
</script>
</body>
</html>