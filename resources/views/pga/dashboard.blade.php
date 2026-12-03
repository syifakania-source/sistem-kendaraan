@extends('layouts.app')

@section('title', 'Dashboard PGA')

@section('content')
@php
    use App\Models\Peminjaman;

    $now = now();

    // Peminjaman yang sudah disetujui dan sudah mulai berjalan
    $aktif = Peminjaman::disetujui()
        ->where('waktu_berangkat', '<=', $now)
        ->orderBy('waktu_kembali')
        ->get();

    $sedangDigunakan = $aktif->where('waktu_kembali', '>=', $now);
    $belumKembali    = $aktif->where('waktu_kembali', '<', $now);

    $kartu = [
        [
            'label' => 'Menunggu Persetujuan PGA',
            'value' => $antreanMenunggu ?? Peminjaman::menunggu()->count(),
            'icon'  => 'bi-hourglass-split',
            'url'   => route('pga.peminjaman.index', ['status' => 'menunggu']),
        ],
        ['label' => 'Sedang Digunakan',  'value' => $sedangDigunakan->count(), 'icon' => 'bi-broadcast'],
        // $stats datang dari ArmadaStats::ringkasan() lewat route. Sesuaikan kunci 'tersedia' dengan isinya.
        ['label' => 'Kendaraan Tersedia', 'value' => data_get($stats ?? [], 'tersedia', '-'), 'icon' => 'bi-car-front'],
        ['label' => 'Belum Dikembalikan', 'value' => $belumKembali->count(), 'icon' => 'bi-exclamation-circle'],
    ];

    $pantauan = $aktif->map(fn ($p) => [
        'kode'           => $p->kode,
        'kendaraan'      => $p->kendaraan ?? '-',
        'peminjam'       => $p->nama,
        'driver'         => $p->driver ?? '-',
        'pemegang_kunci' => $p->nama,
        'status'         => $p->waktu_kembali < $now ? 'Menunggu Pengembalian' : 'Sedang Digunakan',
    ]);

    $badge = [
        'Sedang Digunakan'      => 'bg-orange-100 text-orange-700',
        'Menunggu Pengembalian' => 'bg-red-100 text-red-700',
        'Tersedia'              => 'bg-green-100 text-green-700',
    ];
@endphp

<div class="mb-6">
    <h2 class="text-lg font-bold">Halo, {{ auth()->user()->name }}</h2>
    <p class="text-sm text-gray-500">Pantau status kendaraan, pemegang kunci, dan persetujuan peminjaman.</p>
</div>

<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($kartu as $s)
        @if (isset($s['url']))
            <a href="{{ $s['url'] }}" class="flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm transition hover:shadow-md">
        @else
            <div class="flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm">
        @endif
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand/20 text-2xl text-brand-dark">
                    <i class="bi {{ $s['icon'] }}"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $s['value'] }}</p>
                    <p class="text-sm text-gray-500">{{ $s['label'] }}</p>
                </div>
        @if (isset($s['url']))
            </a>
        @else
            </div>
        @endif
    @endforeach
</div>

<div class="rounded-xl bg-white shadow-sm">
    <div class="flex items-center justify-between border-b px-6 py-4">
        <h3 class="font-semibold">Status Kendaraan &amp; Pemegang Kunci Terkini</h3>
        <a href="{{ route('pga.peminjaman.index') }}" class="text-sm text-brand-dark hover:underline">Kelola persetujuan</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3">Kode</th>
                    <th class="px-6 py-3">Kendaraan</th>
                    <th class="px-6 py-3">Peminjam</th>
                    <th class="px-6 py-3">Driver</th>
                    <th class="px-6 py-3">Pemegang Kunci</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pantauan as $row)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $row['kode'] }}</td>
                        <td class="px-6 py-3">{{ $row['kendaraan'] }}</td>
                        <td class="px-6 py-3">{{ $row['peminjam'] }}</td>
                        <td class="px-6 py-3">{{ $row['driver'] }}</td>
                        <td class="px-6 py-3">{{ $row['pemegang_kunci'] }}</td>
                        <td class="px-6 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$row['status']] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $row['status'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada kendaraan yang sedang digunakan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection