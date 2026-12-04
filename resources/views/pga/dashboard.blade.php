@extends('layouts.app')

@section('title', 'Dashboard PGA')

@section('content')
@php
    use App\Models\Peminjaman;

    $now = now();

    // Query yang SAMA dengan halaman Pengembalian (scope belumDikembalikan)
    $aktif = Peminjaman::belumDikembalikan()
        ->orderBy('waktu_kembali')
        ->get();

    $jumlahBelumKembali = $aktif->count();
    $sedangDigunakan    = $aktif->where('waktu_kembali', '>=', $now);
    $jumlahMenunggu     = $antreanMenunggu ?? Peminjaman::menunggu()->count();

    // Kendaraan Tersedia: pakai angka dari ArmadaStats bila ada.
    // Jika kuncinya belum ada, hitung dari total armada dikurangi unit yang sedang keluar.
    $tersedia = data_get($stats ?? [], 'tersedia');
    if ($tersedia === null && is_numeric(data_get($stats ?? [], 'total'))) {
        $unitKeluar = $aktif->pluck('kendaraan')->filter()->unique()->count();
        $tersedia   = max((int) data_get($stats, 'total') - $unitKeluar, 0);
    }

    $kartu = [
        [
            'label' => 'Menunggu Persetujuan PGA',
            'value' => $jumlahMenunggu,
            'icon'  => 'bi-hourglass-split',
            'warna' => 'from-amber-300 to-amber-500',
            'url'   => route('pga.peminjaman.index', ['status' => 'menunggu']),
        ],
        [
            'label' => 'Sedang Digunakan',
            'value' => $sedangDigunakan->count(),
            'icon'  => 'bi-broadcast',
            'warna' => 'from-orange-300 to-orange-500',
            'url'   => route('pga.pengembalian'),
        ],
        [
            'label' => 'Kendaraan Tersedia',
            'value' => $tersedia ?? '-',
            'icon'  => 'bi-car-front',
            'warna' => 'from-emerald-300 to-emerald-500',
            'url'   => route('pga.kendaraan'),
        ],
        [
            'label' => 'Belum Dikembalikan',
            'value' => $jumlahBelumKembali,
            'icon'  => 'bi-exclamation-circle',
            'warna' => 'from-rose-300 to-rose-500',
            'url'   => route('pga.pengembalian'),
        ],
    ];

    $pantauan = $aktif->map(fn ($p) => [
        'model'          => $p,
        'kode'           => $p->kode,
        'kendaraan'      => $p->kendaraan ?? '-',
        'peminjam'       => $p->nama,
        'pemegang_kunci' => $p->nama,
        'status'         => $p->waktu_kembali < $now ? 'Menunggu Pengembalian' : 'Sedang Digunakan',
    ]);

    $badge = [
        'Sedang Digunakan'      => 'bg-orange-100 text-orange-700',
        'Menunggu Pengembalian' => 'bg-red-100 text-red-700',
        'Tersedia'              => 'bg-green-100 text-green-700',
    ];
@endphp

{{-- Sapaan + aksi cepat --}}
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-xl font-extrabold tracking-tight">Halo, {{ auth()->user()->name }} 👋</h2>
        <p class="text-sm text-gray-500">Pantau status kendaraan, pemegang kunci, dan persetujuan peminjaman.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pga.peminjaman.index', ['status' => 'menunggu']) }}"
           class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-300/50 transition hover:-translate-y-0.5"
           style="background:linear-gradient(135deg,#FFAA4F,#FF8F3A)">
            <i class="bi bi-check2-square"></i> Setujui pengajuan
            @if ($jumlahMenunggu > 0)
                <span class="rounded-full bg-white/30 px-2 text-xs">{{ $jumlahMenunggu }}</span>
            @endif
        </a>
        <a href="{{ route('pga.pengembalian') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-orange-200 bg-white px-4 py-2.5 text-sm font-bold text-brand-dark transition hover:-translate-y-0.5 hover:bg-orange-50">
            <i class="bi bi-arrow-return-left"></i> Konfirmasi pengembalian
            @if ($jumlahBelumKembali > 0)
                <span class="rounded-full bg-red-100 px-2 text-xs text-red-600">{{ $jumlahBelumKembali }}</span>
            @endif
        </a>
    </div>
</div>

{{-- Kartu statistik (semua bisa diklik) --}}
<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($kartu as $s)
        <a href="{{ $s['url'] }}"
           class="group flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $s['warna'] }} text-2xl text-white shadow-md">
                <i class="bi {{ $s['icon'] }}"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-3xl font-extrabold leading-none tracking-tight" data-count="{{ is_numeric($s['value']) ? $s['value'] : '' }}">{{ $s['value'] }}</p>
                <p class="mt-1.5 text-sm font-medium text-gray-500">{{ $s['label'] }}</p>
            </div>
            <i class="bi bi-arrow-right-short text-2xl text-gray-300 transition group-hover:translate-x-1 group-hover:text-brand-dark"></i>
        </a>
    @endforeach
</div>

{{-- Tabel pemantauan terkini --}}
<div class="rounded-xl bg-white shadow-sm">
    <div class="flex items-center justify-between border-b px-6 py-4">
        <h3 class="font-bold">Status Kendaraan &amp; Pemegang Kunci Terkini</h3>
        <a href="{{ route('pga.peminjaman.index') }}" class="text-sm font-bold text-brand-dark hover:underline">Kelola persetujuan →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3">Kode</th>
                    <th class="px-6 py-3">Kendaraan</th>
                    <th class="px-6 py-3">Peminjam</th>
                    <th class="px-6 py-3">Pemegang Kunci</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pantauan as $row)
                    <tr>
                        <td class="px-6 py-3"><span class="rounded-lg bg-orange-50 px-2.5 py-1 font-mono text-xs font-bold text-brand-dark">{{ $row['kode'] }}</span></td>
                        <td class="px-6 py-3 font-semibold">{{ $row['kendaraan'] }}</td>
                        <td class="px-6 py-3">{{ $row['peminjam'] }}</td>
                        <td class="px-6 py-3">{{ $row['pemegang_kunci'] }}</td>
                        <td class="px-6 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$row['status']] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $row['status'] }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('pga.peminjaman.show', $row['model']) }}"
                                   class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-gray-200">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('pga.pengembalian') }}"
                                   class="rounded-lg bg-orange-500 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-orange-600">
                                    <i class="bi bi-arrow-return-left"></i> Konfirmasi
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                            <i class="mb-2 block text-3xl text-orange-300 bi bi-check2-circle"></i>
                            Belum ada kendaraan yang sedang digunakan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // Angka statistik menghitung naik dari 0
    document.querySelectorAll('[data-count]').forEach(el => {
        const to = parseInt(el.dataset.count, 10);
        if (!to) return;
        let i = 0;
        el.textContent = 0;
        const t = setInterval(() => { el.textContent = ++i; if (i >= to) clearInterval(t); }, Math.min(80, 600 / to));
    });
</script>
@endsection