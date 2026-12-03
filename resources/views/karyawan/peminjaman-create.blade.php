<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajukan Peminjaman - SiPinjam</title>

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
    $user    = auth()->user();
    $nama    = $user->name ?? 'Budi Santoso';
    $nip     = $user->nip ?? '199011252020121001';
    $email   = $user->email ?? 'budi.santoso@example.com';
    $inisial = collect(preg_split('/\s+/', trim($nama)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $tanggal = now()->locale('id')->translatedFormat('l, d F Y');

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
    $urlStore     = $safeRoute(['karyawan.peminjaman.store'], '/karyawan/peminjaman/ajukan');
    $urlLogout    = $safeRoute(['logout'], '/logout');

    $divisi      = 'Pemasaran';
    $jumlahNotif = 2;

    $menu = [
        ['label' => 'Dasbor Saya',       'icon' => 'bi-grid-1x2',    'href' => $urlDashboard, 'active' => false],
        ['label' => 'Ajukan Peminjaman', 'icon' => 'bi-plus-square', 'href' => $urlAjukan,    'active' => true],
        ['label' => 'Pengembalian',      'icon' => 'bi-laptop',      'href' => $urlKembali,   'active' => false],
    ];

    $kendaraanList = [
        'Mitsubishi Pajero Sport • B 1901 PGF',
        'Mitsubishi Pajero Sport • B 1902 PGF',
        'Suzuki Ertiga • B 4455 PGH',
        'Toyota Hiace Commuter • B 7781 PGA',
        'Toyota Innova Zenix • B 1245 PGA',
        'Toyota Avanza • B 1123 PGB',
    ];

    $driverList = [
        'Joko Susilo',
        'Dedi Kurniawan',
        'Agus Setiawan',
        'Agus Prasetyo',
    ];

    $riwayatSesi = session('pengajuan_saya', []);

    $daftarPengajuan = collect($riwayatSesi)->map(function ($p) use ($nama, $nip, $email, $divisi) {
        $statusRaw   = (string) ($p['status'] ?? 'Menunggu Atasan');
        $statusLower = strtolower($statusRaw);

        if (str_contains($statusLower, 'setuju') || str_contains($statusLower, 'approved') || str_contains($statusLower, 'terverifikasi')) {
            $cat      = 'disetujui';
            $badgeCls = 'bg-emerald-50 text-emerald-700 border-emerald-200';
            $dotCls   = 'bg-emerald-500';
        } elseif (str_contains($statusLower, 'tolak') || str_contains($statusLower, 'rejected')) {
            $cat      = 'ditolak';
            $badgeCls = 'bg-rose-50 text-rose-700 border-rose-200';
            $dotCls   = 'bg-rose-500';
        } else {
            $cat      = 'menunggu';
            $badgeCls = 'bg-amber-50 text-amber-800 border-amber-200';
            $dotCls   = 'bg-amber-500';
        }

        $jenisLabel = match ($p['jenis'] ?? 'keduanya') {
            'kendaraan' => 'Kendaraan saja',
            'driver'    => 'Driver saja',
            default     => 'Kendaraan dan driver',
        };

        $kembaliText    = (string) ($p['kembali'] ?? '');
        $kembaliSingkat = str_starts_with($kembaliText, 'Kembali ')
            ? substr($kembaliText, strlen('Kembali '))
            : $kembaliText;

        $divisiBersih = preg_replace('/^Divisi\s+/i', '', (string) ($p['divisi'] ?? $divisi)) ?: $divisi;
        $pemohonNama  = $p['pemohon'] ?? $nama;
        $emailSlug    = strtolower(preg_replace('/[^a-z0-9]+/i', '.', trim($pemohonNama)));

        return [
            'kode'          => $p['kode'] ?? ('PMJ-' . now()->format('Y') . '-0000'),
            'diajukan_pada' => $p['diajukan_pada'] ?? now()->locale('id')->translatedFormat('d M Y • H:i'),
            'jenis'         => $jenisLabel,
            'pemohon'       => $pemohonNama,
            'nip'           => $p['nip'] ?? $nip,
            'divisi'        => $divisiBersih,
            'unit_kerja'    => $p['unit_kerja'] ?? ('Divisi ' . $divisiBersih),
            'telepon'       => $p['telepon'] ?? '0812-7788-4455',
            'email'         => $p['email'] ?? ($emailSlug . '@perusahaan.co.id'),
            'unit'          => $p['unit'] ?? 'Kendaraan operasional',
            'driver'        => $p['driver'] ?? 'Tanpa driver',
            'berangkat'     => $p['berangkat'] ?? '-',
            'kembali'       => $kembaliSingkat !== '' ? $kembaliSingkat : '-',
            'tujuan'        => $p['tujuan'] ?? '-',
            'keperluan'     => $p['keperluan'] ?? '-',
            'status'        => $statusRaw,
            'cat'           => $cat,
            'badge_cls'     => $badgeCls,
            'dot_cls'       => $dotCls,
        ];
    })->values()->all();

    $cntPerluTindakan = 0;
    $cntSemuaPengajuan = count($daftarPengajuan);
    $cntDisetujui      = collect($daftarPengajuan)->where('cat', 'disetujui')->count();
    $cntDitolak        = collect($daftarPengajuan)->where('cat', 'ditolak')->count();
@endphp

<div class="flex min-h-screen">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-gradient-to-b from-brand-dark to-[#C9731C] text-white lg:flex">
        <div class="flex items-center gap-3 border-b border-white/20 px-5 py-5">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-white/25 text-xl"><i class="bi bi-car-front-fill"></i></div>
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

            {{-- Breadcrumb & Judul Halaman --}}
            <section class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="mb-1 text-[11px] font-semibold text-gray-400">
                        SiPinjam <span class="mx-1">&gt;</span> <span class="text-gray-600">Pengajuan Peminjaman</span>
                    </p>
                    <h1 class="text-2xl font-extrabold text-gray-900">Pengajuan Peminjaman</h1>
                    <p class="mt-0.5 text-xs text-gray-500">Formulir pengajuan, alur persetujuan, dan pencegahan bentrok jadwal.</p>
                </div>

                <a href="{{ $urlKembali }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-orange-200 bg-white px-4 py-2.5 text-xs font-bold text-[#A85A14] shadow-sm transition hover:bg-orange-50">
                    <i class="bi bi-laptop"></i> Ke Halaman Pengembalian
                </a>
            </section>

            {{-- Banner Profil Peminjam --}}
            <section class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-orange-100 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-[#C9731C] text-sm font-extrabold text-white">{{ $inisial }}</span>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $nama }}</p>
                        <p class="text-xs text-gray-500">
                            Bertindak sebagai <strong class="font-bold text-[#A85A14]">Peminjam</strong> • Divisi {{ $divisi }}
                        </p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-orange-200/80 bg-orange-50/70 px-3.5 py-1.5 text-[11px] font-bold text-gray-700">
                    <i class="bi bi-lock text-[#A85A14]"></i> Hak akses sesuai akun Anda
                </span>
            </section>

            {{-- Bar Tab Utama + Catatan Aturan --}}
            <section class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex flex-wrap items-center gap-1 rounded-full border border-orange-100 bg-white p-1 shadow-sm" role="tablist">
                    <button type="button" data-ajukan-tab="form" role="tab"
                            class="ajukan-tab inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold text-gray-600 transition hover:bg-orange-50 sm:text-sm">
                        <i class="bi bi-plus-square"></i>
                        <span>Formulir Pengajuan</span>
                    </button>
                    <button type="button" data-ajukan-tab="daftar" role="tab"
                            class="ajukan-tab inline-flex items-center gap-2 rounded-full bg-[#C9731C] px-4 py-2 text-xs font-bold text-white shadow-sm transition sm:text-sm">
                        <i class="bi bi-box-arrow-in-down"></i>
                        <span>Daftar &amp; Persetujuan</span>
                        <span class="grid h-5 min-w-5 place-items-center rounded-full bg-white/20 px-1.5 text-[11px] font-extrabold leading-none text-white">
                            {{ $cntSemuaPengajuan }}
                        </span>
                    </button>
                </div>

                <p class="flex items-center gap-1.5 text-xs text-gray-500">
                    <i class="bi bi-lock"></i> Data pengajuan hanya dapat diubah sebelum disetujui Atasan.
                </p>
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
                    <p class="font-bold">Periksa kembali isian formulir:</p>
                    <ul class="mt-1 list-inside list-disc text-xs">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ================= PANEL TAB 1: FORMULIR PENGAJUAN ================= --}}
            <section id="panel-ajukan-form" class="hidden grid-cols-1 gap-5 lg:grid-cols-12">

                {{-- Form Pengajuan (8 col) --}}
                <form method="POST" action="{{ $urlStore }}"
                      class="space-y-5 rounded-2xl border border-orange-100 bg-white p-6 shadow-sm lg:col-span-8">
                    @csrf

                    @php $jenisLama = old('jenis', 'keduanya'); @endphp

                    {{-- Jenis Peminjaman --}}
                    <div>
                        <label class="lbl">Jenis peminjaman <span class="text-red-600">*</span></label>
                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                            @foreach ([
                                ['val' => 'kendaraan', 'icon' => 'bi-car-front',      'label' => 'Kendaraan saja'],
                                ['val' => 'driver',    'icon' => 'bi-person-badge',   'label' => 'Driver saja'],
                                ['val' => 'keduanya',  'icon' => 'bi-car-front-fill', 'label' => 'Kendaraan dan driver'],
                            ] as $j)
                                <label class="cursor-pointer">
                                    <input type="radio" name="jenis" value="{{ $j['val'] }}"
                                           class="jenis-radio peer sr-only"
                                           {{ $jenisLama === $j['val'] ? 'checked' : '' }}>
                                    <div class="flex items-center gap-2.5 rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-xs font-bold text-gray-700 transition
                                                hover:border-brand-dark peer-checked:border-[#C9731C] peer-checked:bg-orange-50 peer-checked:text-[#A85A14] peer-checked:ring-1 peer-checked:ring-[#C9731C]">
                                        <i class="bi {{ $j['icon'] }} text-base"></i>
                                        <span>{{ $j['label'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Data Pemohon --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama" class="lbl">Nama lengkap <span class="text-red-600">*</span></label>
                            <input id="nama" name="nama" type="text" required value="{{ old('nama', $nama) }}" class="inp">
                        </div>
                        <div>
                            <label for="nip" class="lbl">NIP <span class="text-red-600">*</span></label>
                            <input id="nip" name="nip" type="text" required value="{{ old('nip', $nip) }}" class="inp">
                        </div>
                        <div>
                            <label for="unit_kerja" class="lbl">Unit kerja / divisi <span class="text-red-600">*</span></label>
                            <input id="unit_kerja" name="unit_kerja" type="text" required value="{{ old('unit_kerja', $divisi) }}" class="inp">
                        </div>
                        <div>
                            <label for="telepon" class="lbl">No. telepon / WA <span class="text-red-600">*</span></label>
                            <input id="telepon" name="telepon" type="text" required value="{{ old('telepon', '081234567890') }}" class="inp">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="email" class="lbl">Email <span class="text-red-600">*</span></label>
                            <input id="email" name="email" type="email" required value="{{ old('email', $email) }}" class="inp">
                        </div>
                    </div>

                    {{-- Waktu Berangkat & Kembali --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="waktu_berangkat" class="lbl">Waktu berangkat <span class="text-red-600">*</span></label>
                            <input id="waktu_berangkat" name="waktu_berangkat" type="datetime-local" required
                                   value="{{ old('waktu_berangkat', now()->addHour()->format('Y-m-d\TH:00')) }}" class="inp">
                        </div>
                        <div>
                            <label for="waktu_kembali" class="lbl">Waktu kembali <span class="text-red-600">*</span></label>
                            <input id="waktu_kembali" name="waktu_kembali" type="datetime-local" required
                                   value="{{ old('waktu_kembali', now()->addHours(5)->format('Y-m-d\TH:00')) }}" class="inp">
                        </div>
                    </div>

                    {{-- Pilihan Kendaraan & Driver --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div id="wrap-kendaraan">
                            <label for="kendaraan" class="lbl">Kendaraan</label>
                            <select id="kendaraan" name="kendaraan" class="inp">
                                <option value="">-- Pilih kendaraan --</option>
                                @foreach ($kendaraanList as $k)
                                    <option value="{{ $k }}" {{ old('kendaraan', $kendaraanList[0]) === $k ? 'selected' : '' }}>{{ $k }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="wrap-driver">
                            <label for="driver" class="lbl">Driver</label>
                            <select id="driver" name="driver" class="inp">
                                <option value="">-- Pilih driver --</option>
                                @foreach ($driverList as $d)
                                    <option value="{{ $d }}" {{ old('driver', $driverList[0]) === $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Lokasi Tujuan & Keperluan --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="lokasi" class="lbl">Lokasi tujuan <span class="text-red-600">*</span></label>
                            <input id="lokasi" name="lokasi" type="text" required value="{{ old('lokasi') }}"
                                   placeholder="Contoh: Kantor Cabang / Lokasi Klien" class="inp">
                        </div>
                        <div>
                            <label for="keperluan" class="lbl">Keperluan <span class="text-red-600">*</span></label>
                            <input id="keperluan" name="keperluan" type="text" required value="{{ old('keperluan') }}"
                                   placeholder="Contoh: Kunjungan operasional & koordinasi" class="inp">
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 text-xs font-medium text-gray-700">
                        <input type="checkbox" name="persetujuan_data" value="1" required
                               class="mt-0.5 rounded border-orange-300 text-[#C9731C] focus:ring-[#C9731C]"
                               {{ old('persetujuan_data') ? 'checked' : '' }}>
                        <span>Saya menyatakan data peminjaman yang diisi benar dan siap mengikuti ketentuan penggunaan kendaraan operasional.</span>
                    </label>

                    <div class="flex items-center justify-end gap-3 border-t border-orange-100 pt-4">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#C9731C] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#B5601A] sm:text-sm">
                            <i class="bi bi-send"></i> Kirim Pengajuan Peminjaman
                        </button>
                    </div>
                </form>

                {{-- Panel Samping Form: Pengajuan Terkirim (Sesi Ini) (4 col) --}}
                <aside class="space-y-4 lg:col-span-4">
                    <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                            <i class="bi bi-list-check text-brand-dark"></i> Pengajuan Terkirim (Sesi Ini)
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">Pengajuan yang dikirim akan otomatis muncul di antrean Pengembalian.</p>

                        <div class="mt-4 space-y-3">
                            @forelse ($riwayatSesi as $item)
                                <div class="rounded-xl border border-orange-100 bg-orange-50/40 p-3 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono font-bold text-[#A85A14]">{{ $item['kode'] }}</span>
                                        <span class="rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $item['warna'] ?? 'bg-amber-50 text-amber-800 border-amber-200' }}">{{ $item['status'] ?? 'Menunggu Atasan' }}</span>
                                    </div>
                                    <p class="mt-1 font-bold text-gray-900">{{ $item['unit'] }}</p>
                                    <p class="text-[11px] text-gray-600">{{ $item['driver'] }} • {{ $item['tujuan'] }}</p>
                                    <p class="mt-1 text-[11px] text-gray-500">{{ $item['berangkat'] }} — {{ str_replace('Kembali ', '', $item['kembali']) }}</p>
                                </div>
                            @empty
                                <p class="rounded-xl border border-dashed border-orange-200 p-4 text-center text-xs text-gray-400">
                                    Belum ada pengajuan yang dikirim pada sesi ini.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </section>

            {{-- ================= PANEL TAB 2: DAFTAR & PERSETUJUAN ================= --}}
            <section id="panel-ajukan-daftar" class="grid grid-cols-1 gap-5 lg:grid-cols-12">

                <div class="space-y-4 rounded-2xl border border-orange-100 bg-white p-5 shadow-sm lg:col-span-12">
                    <div>
                        <h2 class="flex items-center gap-2 text-base font-extrabold text-gray-900">
                            <i class="bi bi-box-arrow-in-down text-[#C9731C]"></i> Daftar Pengajuan &amp; Persetujuan
                        </h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Anda melihat daftar ini sebagai <strong class="font-bold text-[#A85A14]">Peminjam</strong>. Klik pengajuan untuk memeriksa detail dan memberi keputusan.
                        </p>
                    </div>

                    {{-- Pencarian --}}
                    <div class="relative max-w-xs">
                        <i class="bi bi-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                        <input id="cariDaftarPengajuan" type="search" placeholder="Cari ID, pemohon, atau kendaraan..."
                               class="w-full rounded-xl border border-orange-200 bg-white py-2 pl-9 pr-3 text-xs text-gray-800 placeholder-gray-400 focus:border-brand-dark focus:outline-none">
                    </div>

                    {{-- Filter Status Sub-Tab --}}
                    <div class="flex flex-wrap items-center gap-1.5 rounded-2xl bg-orange-50/70 p-1.5 text-xs font-bold">
                        <button type="button" data-pfilter="perlu_tindakan"
                                class="pf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Perlu Tindakan Saya</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntPerluTindakan }}</span>
                        </button>
                        <button type="button" data-pfilter="semua"
                                class="pf-btn inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-[#A85A14] shadow-sm">
                            <span>Semua Pengajuan</span>
                            <span class="rounded-full bg-orange-100 px-2 py-0.5 text-[10px] font-extrabold text-[#A85A14]">{{ $cntSemuaPengajuan }}</span>
                        </button>
                        <button type="button" data-pfilter="disetujui"
                                class="pf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Disetujui</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntDisetujui }}</span>
                        </button>
                        <button type="button" data-pfilter="ditolak"
                                class="pf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-gray-600 hover:bg-white/70 hover:text-gray-900">
                            <span>Ditolak</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-gray-600">{{ $cntDitolak }}</span>
                        </button>
                    </div>

                    {{-- List Item Pengajuan --}}
                    <div id="listDaftarPengajuan" class="divide-y divide-orange-100 rounded-xl border border-orange-100 bg-white">
                        @forelse ($daftarPengajuan as $dp)
                            <button type="button"
                                    data-pcat="{{ $dp['cat'] }}"
                                    data-ptext="{{ strtolower($dp['kode'] . ' ' . $dp['pemohon'] . ' ' . $dp['divisi'] . ' ' . $dp['unit'] . ' ' . $dp['driver'] . ' ' . $dp['tujuan'] . ' ' . $dp['keperluan'] . ' ' . $dp['status']) }}"
                                    data-payload="{{ base64_encode(json_encode($dp, JSON_UNESCAPED_UNICODE)) }}"
                                    class="pengajuan-row grid w-full grid-cols-1 items-center gap-3 px-4 py-3.5 text-left transition hover:bg-orange-50/40 sm:grid-cols-12">
                                <div class="sm:col-span-3">
                                    <p class="font-mono text-xs font-bold text-gray-900">{{ $dp['kode'] }}</p>
                                    <p class="mt-0.5 flex items-center gap-1 text-[11px] text-gray-500">
                                        <i class="bi bi-car-front text-gray-400"></i> {{ $dp['jenis'] }}
                                    </p>
                                </div>

                                <div class="sm:col-span-3">
                                    <p class="text-xs font-bold text-gray-900">{{ $dp['pemohon'] }}</p>
                                    <p class="mt-0.5 text-[11px] text-gray-500">Divisi {{ $dp['divisi'] }}</p>
                                </div>

                                <div class="sm:col-span-3">
                                    <p class="truncate text-xs font-semibold text-gray-800">{{ $dp['unit'] }}</p>
                                    <p class="mt-0.5 truncate text-[11px] text-gray-500">{{ $dp['driver'] }} • {{ $dp['tujuan'] }}</p>
                                </div>

                                <div class="sm:col-span-2">
                                    <p class="text-[11px] font-semibold text-gray-700">{{ $dp['berangkat'] }}</p>
                                    <p class="mt-0.5 truncate text-[11px] text-gray-400">Kembali {{ $dp['kembali'] }}</p>
                                </div>

                                <div class="flex items-center justify-between gap-2 sm:col-span-1 sm:justify-end">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-1 text-[10px] font-bold {{ $dp['badge_cls'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dp['dot_cls'] }}"></span>
                                        {{ $dp['status'] }}
                                    </span>
                                    <i class="bi bi-chevron-right text-xs text-gray-400"></i>
                                </div>
                            </button>
                        @empty
                            <div class="px-4 py-10 text-center text-xs text-gray-400">
                                Belum ada pengajuan peminjaman. Klik tab <strong class="text-[#A85A14]">Formulir Pengajuan</strong> untuk membuat pengajuan baru.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

        </main>
    </div>
</div>

{{-- ================= CENTERED MODAL DETAIL PENGAJUAN ================= --}}
<div id="modalDetailPengajuan"
     role="dialog"
     aria-modal="true"
     aria-hidden="true"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 backdrop-blur-[2px]">

    <div id="modalDetailCard"
         class="flex max-h-[90vh] w-full max-w-xl flex-col overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-2xl">

        {{-- Header Modal --}}
        <div class="border-b border-orange-100 bg-[#FBF6F1] px-6 py-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-[#A85A14]">DETAIL PENGAJUAN</p>
                    <p id="mdl-kode" class="mt-0.5 font-mono text-lg font-extrabold text-gray-900">—</p>
                    <p id="mdl-diajukan" class="mt-0.5 text-[11px] text-gray-500">—</p>
                </div>
                <button type="button" id="mdl-close-x" aria-label="Tutup detail pengajuan"
                        class="grid h-8 w-8 place-items-center rounded-xl border border-orange-200/80 bg-white text-gray-500 transition hover:bg-orange-100 hover:text-gray-800">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span id="mdl-status" class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800">
                    <span id="mdl-status-dot" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    <span id="mdl-status-text">Menunggu Atasan</span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-orange-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-gray-700">
                    <i class="bi bi-car-front text-[#C9731C]"></i>
                    <span id="mdl-jenis">Kendaraan dan driver</span>
                </span>
            </div>
        </div>

        {{-- Isi Modal --}}
        <div class="flex-1 space-y-4 overflow-y-auto px-6 py-5 text-xs">

            {{-- DATA PEMOHON --}}
            <div>
                <p class="mb-2 text-[10px] font-extrabold uppercase tracking-widest text-gray-400">DATA PEMOHON</p>
                <dl class="divide-y divide-orange-100/80 rounded-xl border border-orange-100 bg-white px-4">
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Nama</dt>
                        <dd id="mdl-nama" class="text-right font-bold text-gray-900">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">NIP / NIK</dt>
                        <dd id="mdl-nip" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Unit kerja</dt>
                        <dd id="mdl-unit-kerja" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Telepon</dt>
                        <dd id="mdl-telepon" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Email</dt>
                        <dd id="mdl-email" class="truncate text-right font-semibold text-gray-800">—</dd>
                    </div>
                </dl>
            </div>

            {{-- SUMBER DAYA --}}
            <div>
                <p class="mb-2 text-[10px] font-extrabold uppercase tracking-widest text-gray-400">SUMBER DAYA</p>
                <dl class="divide-y divide-orange-100/80 rounded-xl border border-orange-100 bg-white px-4">
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Kendaraan</dt>
                        <dd id="mdl-kendaraan" class="text-right font-bold text-gray-900">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Driver</dt>
                        <dd id="mdl-driver" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                </dl>
            </div>

            {{-- JADWAL & TUJUAN --}}
            <div>
                <p class="mb-2 text-[10px] font-extrabold uppercase tracking-widest text-gray-400">JADWAL &amp; TUJUAN</p>
                <dl class="divide-y divide-orange-100/80 rounded-xl border border-orange-100 bg-white px-4">
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Keberangkatan</dt>
                        <dd id="mdl-berangkat" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Kembali</dt>
                        <dd id="mdl-kembali" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Tujuan</dt>
                        <dd id="mdl-tujuan" class="text-right font-bold text-gray-900">—</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Keperluan</dt>
                        <dd id="mdl-keperluan" class="text-right font-semibold text-gray-800">—</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Footer Modal --}}
        <div class="flex items-center justify-between gap-3 border-t border-orange-100 bg-[#FBF6F1]/60 px-6 py-3.5 text-xs">
            <p id="mdl-catatan" class="text-[11px] text-gray-500">Menunggu keputusan Atasan. Anda hanya dapat melihat detail.</p>
            <button type="button" id="mdl-close-btn"
                    class="shrink-0 rounded-xl bg-[#C9731C] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#B5601A]">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
    .lbl { display:block; margin-bottom:.375rem; font-size:.75rem; font-weight:700; color:#374151; }
    .inp { width:100%; border:1px solid #fed7aa; border-radius:.75rem; background:#fff; padding:.65rem .9rem; font-size:.875rem; color:#111827; }
    .inp:focus { outline:2px solid #E08A2E; outline-offset:0; border-color:#E08A2E; }
    #panel-ajukan-form:not(.hidden),
    #panel-ajukan-daftar:not(.hidden) { display:grid; }
    #modalDetailPengajuan:not(.hidden) { display:flex; }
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

        /* Toggle field Kendaraan / Driver di Formulir Pengajuan */
        const radios = $$('.jenis-radio');
        const wrapKendaraan = $('#wrap-kendaraan');
        const wrapDriver = $('#wrap-driver');

        function toggleFields() {
            const selected = radios.find(r => r.checked)?.value || 'keduanya';
            wrapKendaraan?.classList.toggle('hidden', selected === 'driver');
            wrapDriver?.classList.toggle('hidden', selected === 'kendaraan');
        }
        radios.forEach(r => r.addEventListener('change', toggleFields));
        toggleFields();

        /* Tab Utama: Formulir Pengajuan <-> Daftar & Persetujuan */
        function setAjukanTab(target) {
            $$('.ajukan-tab').forEach(function (btn) {
                const active = btn.dataset.ajukanTab === target;
                btn.className = 'ajukan-tab inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition sm:text-sm ' +
                    (active ? 'bg-[#C9731C] text-white shadow-sm' : 'text-gray-600 hover:bg-orange-50');
            });
            $('#panel-ajukan-form')?.classList.toggle('hidden', target !== 'form');
            $('#panel-ajukan-daftar')?.classList.toggle('hidden', target !== 'daftar');
        }

        $$('.ajukan-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setAjukanTab(btn.dataset.ajukanTab);
            });
        });

        /* Filter & Pencarian Daftar Pengajuan  */
        let activePFilter = 'semua';
        function filterDaftarPengajuan() {
            const q = ($('#cariDaftarPengajuan')?.value || '').trim().toLowerCase();
            $$('.pengajuan-row').forEach(function (row) {
                const cat = row.dataset.pcat || '';
                const text = row.dataset.ptext || '';
                const matchCat = activePFilter === 'semua'
                    || (activePFilter === 'perlu_tindakan' && cat === 'menunggu')
                    || cat === activePFilter;
                const matchSearch = !q || text.includes(q);
                row.classList.toggle('hidden', !(matchCat && matchSearch));
            });
        }

        $$('.pf-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activePFilter = btn.dataset.pfilter;
                $$('.pf-btn').forEach(function (b) {
                    const on = b.dataset.pfilter === activePFilter;
                    b.className = 'pf-btn inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition ' +
                        (on ? 'bg-white text-[#A85A14] shadow-sm' : 'text-gray-600 hover:bg-white/70 hover:text-gray-900');
                });
                filterDaftarPengajuan();
            });
        });
        $('#cariDaftarPengajuan')?.addEventListener('input', filterDaftarPengajuan);

        /* Centered Modal Detail Pengajuan */
        const modal = $('#modalDetailPengajuan');

        function openModal(d) {
            $('#mdl-kode').textContent        = d.kode || '—';
            $('#mdl-diajukan').textContent    = 'Diajukan ' + (d.diajukan_pada || '-');
            $('#mdl-status-text').textContent = d.status || 'Menunggu Atasan';
            $('#mdl-jenis').textContent       = d.jenis || 'Kendaraan dan driver';

            const badge = $('#mdl-status');
            const dot   = $('#mdl-status-dot');
            badge.className = 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold ' + (d.badge_cls || 'bg-amber-50 text-amber-800 border-amber-200');
            dot.className   = 'h-1.5 w-1.5 rounded-full ' + (d.dot_cls || 'bg-amber-500');

            $('#mdl-nama').textContent       = d.pemohon || '—';
            $('#mdl-nip').textContent        = d.nip || '—';
            $('#mdl-unit-kerja').textContent = d.unit_kerja || (d.divisi ? ('Divisi ' + d.divisi) : '—');
            $('#mdl-telepon').textContent    = d.telepon || '—';
            $('#mdl-email').textContent      = d.email || '—';

            $('#mdl-kendaraan').textContent  = d.unit || '—';
            $('#mdl-driver').textContent     = d.driver || '—';

            $('#mdl-berangkat').textContent  = d.berangkat || '—';
            $('#mdl-kembali').textContent    = d.kembali || '—';
            $('#mdl-tujuan').textContent     = d.tujuan || '—';
            $('#mdl-keperluan').textContent  = d.keperluan || '—';

            $('#mdl-catatan').textContent = d.cat === 'disetujui'
                ? 'Pengajuan telah disetujui. Anda dapat memantau pengembalian.'
                : (d.cat === 'ditolak'
                    ? 'Pengajuan ditolak. Anda hanya dapat melihat detail.'
                    : 'Menunggu keputusan Atasan. Anda hanya dapat melihat detail.');

            modal?.classList.remove('hidden');
            modal?.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            modal?.classList.add('hidden');
            modal?.setAttribute('aria-hidden', 'true');
        }

        $$('.pengajuan-row').forEach(function (row) {
            row.addEventListener('click', function () {
                try {
                    const d = JSON.parse(decodeB64Utf8(row.dataset.payload || ''));
                    openModal(d);
                } catch (err) {
                    console.error(err);
                }
            });
        });

        $('#mdl-close-x')?.addEventListener('click', closeModal);
        $('#mdl-close-btn')?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });
    })();
</script>
</body>
</html>