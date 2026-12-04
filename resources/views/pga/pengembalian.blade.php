@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')
@php
    $nowTs = now()->timestamp;

    $tema = [
        'telat'    => ['label' => 'Terlambat',            'ikon' => 'bi-exclamation-triangle-fill', 'bar' => 'bg-rose-500',    'pill' => 'bg-rose-50 text-rose-700 border-rose-200',       'edge' => 'border-l-rose-500'],
        'hari-ini' => ['label' => 'Jatuh tempo hari ini', 'ikon' => 'bi-clock-fill',                'bar' => 'bg-amber-500',   'pill' => 'bg-amber-50 text-amber-800 border-amber-200',   'edge' => 'border-l-amber-500'],
        'nanti'    => ['label' => 'Sesuai jadwal',        'ikon' => 'bi-check-circle-fill',         'bar' => 'bg-emerald-500', 'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'edge' => 'border-l-emerald-500'],
    ];

    // Status dibaca dari accessor model (Peminjaman::status_jadwal) supaya sama dengan dashboard
    $peta = ['terlambat' => 'telat', 'jatuh_tempo' => 'hari-ini', 'sesuai_jadwal' => 'nanti'];

    // Angka GLOBAL dari controller (tidak terpengaruh pencarian) untuk banner & kartu statistik
    $totalAktif   = $totalBelumKembali;
    $hitungGlobal = [
        'telat'    => $hitung['terlambat'],
        'hari-ini' => $hitung['jatuh_tempo'],
        'nanti'    => $hitung['sesuai_jadwal'],
    ];

    // Angka yang sedang TAMPIL (setelah pencarian) untuk badge tab
    $hitungTampil = ['telat' => 0, 'hari-ini' => 0, 'nanti' => 0];

    $kartu = $aktif->map(function ($p) use ($nowTs, $peta, &$hitungTampil) {
        $s = $p->waktu_berangkat->timestamp;
        $e = $p->waktu_kembali->timestamp;

        $status = $peta[$p->status_jadwal];
        $hitungTampil[$status]++;

        [$namaK, $platK] = array_pad(explode(' · ', (string) $p->kendaraan, 2), 2, null);

        return [
            'p'       => $p,
            'status'  => $status,
            'persen'  => (int) max(0, min(100, round(($nowTs - $s) / max(1, $e - $s) * 100))),
            'sisa'    => $p->waktu_kembali->copy()->locale('id')->diffForHumans(null, true),
            'namaK'   => $namaK ?: 'Kendaraan operasional',
            'platK'   => $platK,
            'inisial' => mb_strtoupper(collect(explode(' ', trim($p->nama)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')),
        ];
    });

    $totalSemua  = $totalAktif + $totalSelesai;
    $pctSelesai  = $totalSemua > 0 ? (int) round($totalSelesai / $totalSemua * 100) : 0;
    $keliling    = 2 * pi() * 40;
    $tepatWaktu  = $riwayat->filter(fn ($r) => $r->dikembalikan_at && $r->dikembalikan_at->lte($r->waktu_kembali))->count();
@endphp

<style>
    @@keyframes naik { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
    @@keyframes muncul { from { opacity: 0; transform: scale(.96); } to { opacity: 1; transform: scale(1); } }
    .anim-naik { opacity: 0; animation: naik .5s ease forwards; }
    #modal-kembali.flex > form { animation: muncul .22s ease; }
    .ring-bar { transition: stroke-dashoffset 1s ease; }
    @@media (prefers-reduced-motion: reduce) {
        .anim-naik { animation: none; opacity: 1; }
        #modal-kembali.flex > form { animation: none; }
        .ring-bar { transition: none; }
    }
</style>

<div class="space-y-6">

    {{-- ============ BANNER ============ --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F4B97A] via-[#F0A862] to-[#E08A2E] p-6 text-white shadow-lg shadow-orange-300/40 sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full bg-white/20 blur-2xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-1/3 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
        <i class="bi bi-arrow-return-left pointer-events-none absolute -bottom-8 right-40 hidden text-[9rem] leading-none text-white/10 lg:block"></i>

        <div class="relative flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-[11px] font-semibold uppercase tracking-widest ring-1 ring-white/30">
                    <i class="bi bi-shield-check"></i> Admin PGA
                </span>
                <h2 class="mt-3 text-2xl font-extrabold leading-tight sm:text-3xl">Pengembalian Kendaraan</h2>
                <p class="mt-2 text-sm text-white/90">
                    @if ($hitungGlobal['telat'] > 0)
                        <i class="bi bi-exclamation-triangle-fill mr-1"></i>
                        {{ $hitungGlobal['telat'] }} kendaraan melewati jadwal kembali dan perlu segera ditindaklanjuti.
                    @elseif ($totalAktif > 0)
                        <i class="bi bi-check-circle-fill mr-1"></i>
                        Semua peminjaman yang sudah di-ACC masih sesuai jadwal kembali.
                    @else
                        <i class="bi bi-stars mr-1"></i>
                        Semua kendaraan sudah kembali. Armada siap dipinjam.
                    @endif
                </p>
                <p class="mt-1 text-xs text-white/75">Peminjaman yang di-ACC langsung masuk daftar ini. Status dibaca otomatis dari waktu rencana kembali.</p>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white/15 p-4 ring-1 ring-white/30 backdrop-blur">
                <div class="relative h-24 w-24">
                    <svg viewBox="0 0 100 100" class="h-24 w-24 -rotate-90">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,.28)" stroke-width="10"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#fff" stroke-width="10" stroke-linecap="round"
                                class="ring-bar"
                                stroke-dasharray="{{ $keliling }}"
                                stroke-dashoffset="{{ $keliling * (1 - $pctSelesai / 100) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xl font-extrabold leading-none">{{ $pctSelesai }}%</span>
                    </div>
                </div>
                <div class="text-sm leading-tight">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-white/80">Sudah kembali</div>
                    <div class="mt-1 text-lg font-bold">{{ $totalSelesai }} <span class="text-sm font-medium text-white/80">dari {{ $totalSemua }}</span></div>
                    <div class="text-xs text-white/80">peminjaman</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STATISTIK ============ --}}
    <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ([
            ['Belum dikembalikan',   $totalAktif,             'bi-key-fill',                 'from-amber-400 to-orange-500'],
            ['Terlambat',            $hitungGlobal['telat'],    'bi-exclamation-triangle-fill','from-rose-400 to-rose-600'],
            ['Jatuh tempo hari ini', $hitungGlobal['hari-ini'], 'bi-clock-fill',               'from-sky-400 to-blue-500'],
            ['Sudah dikembalikan',   $totalSelesai,           'bi-check-circle-fill',        'from-emerald-400 to-emerald-600'],
        ] as $i => [$label, $angka, $ikon, $grad])
            <div class="anim-naik flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:shadow-md" style="animation-delay: {{ $i * 70 }}ms">
                <div class="flex h-12 w-12 flex-none items-center justify-center rounded-xl bg-gradient-to-br {{ $grad }} text-xl text-white shadow-sm"><i class="bi {{ $ikon }}"></i></div>
                <div class="min-w-0">
                    <div class="text-2xl font-extrabold leading-none text-slate-800">{{ $angka }}</div>
                    <div class="mt-1 truncate text-[11px] font-medium text-slate-500">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- ============ NOTIFIKASI ============ --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <i class="bi bi-check-circle-fill mt-0.5 text-emerald-500"></i><span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <i class="bi bi-x-circle-fill mt-0.5 text-rose-500"></i><span>{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <i class="bi bi-x-circle-fill mt-0.5 text-rose-500"></i><span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- ============ TAB FILTER + PENCARIAN ============ --}}
    <section class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2" id="tab-filter">
            @foreach ([
                ['semua',    'Semua',                $kartu->count()],
                ['telat',    'Terlambat',            $hitungTampil['telat']],
                ['hari-ini', 'Jatuh tempo hari ini', $hitungTampil['hari-ini']],
                ['nanti',    'Sesuai jadwal',        $hitungTampil['nanti']],
            ] as [$kode, $label, $jumlah])
                <button type="button" data-filter="{{ $kode }}"
                        class="tab-btn inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition
                               {{ $kode === 'semua' ? 'border-[#F0A862] bg-[#F0A862] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-[#F0A862] hover:bg-[#FEF3E6]' }}">
                    {{ $label }}
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $kode === 'semua' ? 'bg-white/25' : 'bg-slate-100' }}">{{ $jumlah }}</span>
                </button>
            @endforeach
        </div>

        <form method="GET" class="flex items-center gap-2">
            <div class="relative">
                <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                <input type="text" name="q" value="{{ $q }}" autocomplete="off" placeholder="Cari kode, nama, NIP, kendaraan, tujuan"
                       class="w-64 rounded-full border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs outline-none transition focus:border-[#F0A862] focus:ring-4 focus:ring-[#F0A862]/25">
            </div>
            <button class="rounded-full bg-[#F0A862] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#E08A2E]">Cari</button>
            @if ($q !== '')
                <a href="{{ route('pga.pengembalian') }}" class="rounded-full px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Reset</a>
            @endif
        </form>
    </section>

    {{-- ============ KARTU PEMINJAMAN AKTIF (urut: Terlambat > hari ini > sesuai jadwal) ============ --}}
    @if ($kartu->isEmpty())
        <section class="flex flex-col items-center rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-[#FEF3E6] to-orange-100 text-4xl text-[#E08A2E]"><i class="bi bi-check2-all"></i></div>
            <p class="text-lg font-bold text-slate-800">{{ $q !== '' ? 'Tidak ada hasil yang cocok' : 'Semua kendaraan sudah kembali' }}</p>
            <p class="mt-1 max-w-sm text-sm text-slate-500">
                {{ $q !== '' ? 'Coba kata kunci lain atau tekan Reset.' : 'Peminjaman yang di-ACC dan belum kembali akan langsung muncul di sini.' }}
            </p>
        </section>
    @else
        <section id="daftar-kartu" class="grid gap-4 xl:grid-cols-2">
            @foreach ($kartu as $i => $k)
                @php $p = $k['p']; $t = $tema[$k['status']]; @endphp
                <article data-status="{{ $k['status'] }}"
                         class="kartu anim-naik overflow-hidden rounded-2xl border-l-4 bg-white shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:shadow-lg {{ $t['edge'] }}"
                         style="animation-delay: {{ 120 + $i * 60 }}ms">
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 flex-none items-center justify-center rounded-full bg-gradient-to-br from-[#F4B97A] to-[#E08A2E] text-sm font-bold text-white">{{ $k['inisial'] }}</div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-bold text-slate-800">{{ $p->nama }}</div>
                                    <div class="truncate text-[11px] text-slate-500">NIP {{ $p->nip }} · Divisi {{ $p->unit_kerja }}</div>
                                </div>
                            </div>
                            <span class="inline-flex flex-none items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold {{ $t['pill'] }}">
                                <i class="bi {{ $t['ikon'] }}"></i>{{ $t['label'] }}
                            </span>
                        </div>

                        <div class="mt-4 flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                            <div class="flex h-11 w-11 flex-none items-center justify-center rounded-xl bg-[#FEF3E6] text-xl text-[#E08A2E]"><i class="bi bi-car-front-fill"></i></div>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm font-bold text-slate-800">{{ $k['namaK'] }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $p->kode }}</div>
                            </div>
                            @if ($k['platK'])
                                <span class="flex-none rounded-md border-2 border-slate-800 bg-white px-2 py-0.5 font-mono text-[11px] font-bold tracking-wider text-slate-800">{{ $k['platK'] }}</span>
                            @endif
                        </div>

                        <div class="mt-3 flex items-start gap-2 text-xs text-slate-600">
                            <i class="bi bi-geo-alt-fill mt-0.5 text-[#E08A2E]"></i>
                            <span class="min-w-0 break-words">{{ $p->lokasi }}</span>
                        </div>

                        {{-- Bar progres waktu --}}
                        <div class="mt-4">
                            <div class="mb-1.5 flex items-center justify-between text-[10px] font-medium text-slate-400">
                                <span>{{ $p->waktu_berangkat->copy()->locale('id')->translatedFormat('d M, H:i') }}</span>
                                <span class="font-semibold {{ $k['status'] === 'telat' ? 'text-rose-600' : 'text-slate-600' }}">
                                    {{ $k['status'] === 'telat' ? 'Terlambat ' . $k['sisa'] : 'Sisa ' . $k['sisa'] }}
                                </span>
                                <span>{{ $p->waktu_kembali->copy()->locale('id')->translatedFormat('d M, H:i') }}</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $t['bar'] }}" style="width: {{ $k['persen'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-3">
                        <span class="text-[11px] text-slate-500">{{ $p->keperluan ? \Illuminate\Support\Str::limit($p->keperluan, 48) : 'Tanpa keterangan keperluan' }}</span>

                        <div class="flex flex-none items-center gap-2">
                            <a href="{{ route('pga.peminjaman.show', $p) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-2 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-100">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            @if ($p->sudah_berangkat)
                                <button type="button"
                                        class="btn-kembali inline-flex items-center gap-1.5 rounded-xl bg-[#F0A862] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#E08A2E]"
                                        data-id="{{ $p->id }}"
                                        data-action="{{ route('pga.pengembalian.store', $p) }}"
                                        data-nama-kendaraan="{{ $k['namaK'] }}"
                                        data-plat="{{ $k['platK'] }}"
                                        data-peminjam="{{ $p->nama }}"
                                        data-berangkat="{{ $p->waktu_berangkat->format('Y-m-d\TH:i') }}"
                                        data-telat="{{ $k['status'] === 'telat' ? $k['sisa'] : '' }}">
                                    <i class="bi bi-check2-circle"></i> Konfirmasi kembali
                                </button>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-xl bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-700 ring-1 ring-sky-100"
                                      title="Konfirmasi baru bisa dilakukan setelah waktu berangkat">
                                    <i class="bi bi-hourglass-split"></i> Berangkat {{ $p->waktu_berangkat->copy()->locale('id')->translatedFormat('d M, H:i') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <div id="kosong-filter" class="hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-sm text-slate-500">
            Tidak ada peminjaman pada kategori ini.
        </div>
    @endif

    {{-- ============ SUDAH DIKEMBALIKAN ============ --}}
    <section id="riwayat" class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800">
                <i class="bi bi-clock-history text-[#E08A2E]"></i> Sudah dikembalikan
                <span class="text-xs font-medium text-slate-400">10 terakhir dari {{ $totalSelesai }}</span>
            </h3>
            @if ($riwayat->count() > 0)
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700">
                    {{ $tepatWaktu }} dari {{ $riwayat->count() }} tepat waktu
                </span>
            @endif
        </div>

        @forelse ($riwayat as $r)
            @php
                $tepat = $r->dikembalikan_at && $r->dikembalikan_at->lte($r->waktu_kembali);
                $lamaTelat = (! $tepat && $r->dikembalikan_at)
                    ? $r->waktu_kembali->copy()->locale('id')->diffForHumans($r->dikembalikan_at, ['parts' => 2, 'join' => ' ', 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE])
                    : null;
                [$namaR, $platR] = array_pad(explode(' · ', (string) $r->kendaraan, 2), 2, null);
            @endphp
            <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 px-5 py-3.5 last:border-b-0 hover:bg-[#FFF9F2]">
                <div class="flex h-10 w-10 flex-none items-center justify-center rounded-full {{ $tepat ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} text-lg">
                    <i class="bi {{ $tepat ? 'bi-check-lg' : 'bi-hourglass-bottom' }}"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-bold text-slate-800">{{ $namaR ?: 'Kendaraan operasional' }}</span>
                        @if ($platR)
                            <span class="rounded border border-slate-700 px-1.5 font-mono text-[10px] font-bold text-slate-700">{{ $platR }}</span>
                        @endif
                        <span class="font-mono text-[10px] text-slate-400">{{ $r->kode }}</span>
                    </div>
                    <div class="mt-0.5 text-xs text-slate-500">
                        {{ $r->nama }} · dipinjam {{ $r->waktu_berangkat->copy()->locale('id')->diffForHumans($r->dikembalikan_at ?? $r->waktu_kembali, true) }}
                    </div>
                    @if ($r->catatan_kondisi)
                        <div class="mt-1 text-xs italic text-slate-500"><i class="bi bi-chat-left-text mr-1"></i>{{ $r->catatan_kondisi }}</div>
                    @endif
                </div>
                <div class="text-right">
                    <span class="inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $tepat ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                        {{ $tepat ? 'Tepat waktu' : 'Terlambat ' . $lamaTelat }}
                    </span>
                    <div class="mt-1 text-[11px] text-slate-400">{{ $r->dikembalikan_at?->copy()->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center px-6 py-12 text-center">
                <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl text-slate-400"><i class="bi bi-inbox"></i></div>
                <p class="text-sm font-semibold text-slate-600">Belum ada pengembalian yang dicatat</p>
                <p class="mt-1 text-xs text-slate-400">Setelah dikonfirmasi, peminjaman otomatis pindah ke daftar ini.</p>
            </div>
        @endforelse
    </section>
</div>

{{-- ============ MODAL KONFIRMASI ============ --}}
<div id="modal-kembali" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <form id="form-kembali" method="POST" class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        @csrf
        <input type="hidden" name="_id" id="kembali-id" value="">

        <div class="bg-gradient-to-br from-[#F4B97A] to-[#E08A2E] px-5 py-4 text-white">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 text-xl ring-1 ring-white/30"><i class="bi bi-arrow-return-left"></i></div>
                <div>
                    <h3 class="text-sm font-bold">Konfirmasi pengembalian</h3>
                    <p class="text-[11px] text-white/85">Status kendaraan akan kembali menjadi Tersedia.</p>
                </div>
            </div>
        </div>

        <div class="space-y-4 p-5">
            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                <div class="flex h-10 w-10 flex-none items-center justify-center rounded-lg bg-[#FEF3E6] text-lg text-[#E08A2E]"><i class="bi bi-car-front-fill"></i></div>
                <div class="min-w-0 flex-1">
                    <div id="m-kendaraan" class="truncate text-sm font-bold text-slate-800"></div>
                    <div id="m-peminjam" class="truncate text-[11px] text-slate-500"></div>
                </div>
                <span id="m-plat" class="hidden rounded-md border-2 border-slate-800 bg-white px-2 py-0.5 font-mono text-[11px] font-bold tracking-wider text-slate-800"></span>
            </div>

            <div id="m-telat" class="hidden items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                <i class="bi bi-exclamation-triangle-fill mt-0.5"></i><span id="m-telat-teks"></span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700" for="dikembalikan_at">Waktu kembali aktual</label>
                <input id="dikembalikan_at" type="datetime-local" name="dikembalikan_at" required
                       value="{{ old('dikembalikan_at', now()->format('Y-m-d\TH:i')) }}"
                       max="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}"
                       class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-[#F0A862] focus:ring-4 focus:ring-[#F0A862]/25">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700" for="catatan_kondisi">
                    Catatan kondisi kendaraan <span class="font-normal text-slate-400">(opsional)</span>
                </label>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach (['Kondisi baik', 'Bahan bakar penuh', 'Ada lecet', 'Perlu servis'] as $chip)
                        <button type="button" class="chip rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-medium text-slate-600 transition hover:border-[#F0A862] hover:bg-[#FEF3E6]" data-teks="{{ $chip }}">+ {{ $chip }}</button>
                    @endforeach
                </div>
                <textarea id="catatan_kondisi" name="catatan_kondisi" rows="3" maxlength="500"
                          placeholder="Contoh: kondisi baik, lecet kecil di bumper kiri."
                          class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-[#F0A862] focus:ring-4 focus:ring-[#F0A862]/25">{{ old('catatan_kondisi') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50/70 px-5 py-3">
            <button type="button" id="batal-kembali" class="rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-[#F0A862] px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#E08A2E]">
                <i class="bi bi-check2-circle"></i> Simpan pengembalian
            </button>
        </div>
    </form>
</div>

<script>
(function () {
    const modal  = document.getElementById('modal-kembali');
    const form   = document.getElementById('form-kembali');
    const waktu  = document.getElementById('dikembalikan_at');
    const catat  = document.getElementById('catatan_kondisi');
    const plat   = document.getElementById('m-plat');
    const telat  = document.getElementById('m-telat');
    const open   = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); };
    const close  = () => { modal.classList.add('hidden');    modal.classList.remove('flex'); };

    document.querySelectorAll('.btn-kembali').forEach(btn => btn.addEventListener('click', () => {
        form.action = btn.dataset.action;
        document.getElementById('kembali-id').value = btn.dataset.id;
        document.getElementById('m-kendaraan').textContent = btn.dataset.namaKendaraan;
        document.getElementById('m-peminjam').textContent  = 'Dipinjam oleh ' + btn.dataset.peminjam;
        waktu.min = btn.dataset.berangkat;

        if (btn.dataset.plat) { plat.textContent = btn.dataset.plat; plat.classList.remove('hidden'); }
        else { plat.classList.add('hidden'); }

        if (btn.dataset.telat) {
            document.getElementById('m-telat-teks').textContent = 'Kendaraan ini terlambat ' + btn.dataset.telat + ' dari jadwal kembali.';
            telat.classList.remove('hidden'); telat.classList.add('flex');
        } else {
            telat.classList.add('hidden'); telat.classList.remove('flex');
        }
        open();
    }));

    document.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => {
        const t = c.dataset.teks;
        catat.value = catat.value.trim() ? catat.value.trim().replace(/[.,]$/, '') + ', ' + t.toLowerCase() : t;
        catat.focus();
    }));

    document.getElementById('batal-kembali').addEventListener('click', close);
    modal.addEventListener('click', e => { if (e.target === modal) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    // Tab filter tanpa muat ulang halaman
    const tabs   = document.querySelectorAll('.tab-btn');
    const kartu  = document.querySelectorAll('.kartu');
    const kosong = document.getElementById('kosong-filter');
    const aktifKelas = ['border-[#F0A862]', 'bg-[#F0A862]', 'text-white', 'shadow-sm'];
    const pasifKelas = ['border-slate-200', 'bg-white', 'text-slate-600'];

    tabs.forEach(tab => tab.addEventListener('click', () => {
        const f = tab.dataset.filter;
        tabs.forEach(t => {
            const on = t === tab;
            aktifKelas.forEach(k => t.classList.toggle(k, on));
            pasifKelas.forEach(k => t.classList.toggle(k, !on));
        });
        let tampil = 0;
        kartu.forEach(k => {
            const cocok = f === 'semua' || k.dataset.status === f;
            k.classList.toggle('hidden', !cocok);
            if (cocok) tampil++;
        });
        if (kosong) kosong.classList.toggle('hidden', tampil > 0);
    }));

    // Buka kembali modal yang sama jika validasi gagal
    const lama = @json(old('_id'));
    if (lama) {
        const tombol = document.querySelector('.btn-kembali[data-id="' + lama + '"]');
        if (tombol) tombol.click();
    }
})();
</script>
@endsection