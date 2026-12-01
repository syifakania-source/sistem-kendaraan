@extends('layouts.app')

@section('title', 'Dashboard PGA')

@section('content')
@php
    // Data contoh. Ganti dengan data dari database.
    $stats = [
        ['label' => 'Menunggu Persetujuan PGA', 'value' => 2, 'icon' => 'bi-hourglass-split'],
        ['label' => 'Sedang Digunakan',        'value' => 3, 'icon' => 'bi-broadcast'],
        ['label' => 'Kendaraan Tersedia',       'value' => 5, 'icon' => 'bi-car-front'],
        ['label' => 'Belum Dikembalikan',       'value' => 1, 'icon' => 'bi-exclamation-circle'],
    ];

    $pantauan = [
        [
            'kode'           => 'PJ-0011',
            'kendaraan'      => 'Avanza B 5678 EF',
            'peminjam'       => 'Andi Pratama',
            'driver'         => 'Pak Joko',
            'pemegang_kunci' => 'Andi Pratama',
            'status'         => 'Sedang Digunakan',
        ],
        [
            'kode'           => 'PJ-0009',
            'kendaraan'      => 'Innova B 1234 CD',
            'peminjam'       => 'Rina Marlina',
            'driver'         => '-',
            'pemegang_kunci' => 'Rina Marlina',
            'status'         => 'Menunggu Pengembalian',
        ],
    ];

    $badge = [
        'Sedang Digunakan'      => 'bg-orange-100 text-orange-700',
        'Menunggu Pengembalian' => 'bg-red-100 text-red-700',
        'Tersedia'              => 'bg-green-100 text-green-700',
    ];
@endphp

<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-lg font-bold">Halo, {{ auth()->user()->name }}</h2>
        <p class="text-sm text-gray-500">Pantau status kendaraan, pemegang kunci, dan persetujuan tahap 2.</p>
    </div>
    <a href="{{ route('pga.monitoring') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">
        <i class="bi bi-broadcast"></i> Pantauan Real-time
    </a>
</div>

<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $s)
        <div class="flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand/20 text-2xl text-brand-dark">
                <i class="bi {{ $s['icon'] }}"></i>
            </div>
            <div>
                <p class="text-2xl font-bold">{{ $s['value'] }}</p>
                <p class="text-sm text-gray-500">{{ $s['label'] }}</p>
            </div>
        </div>
    @endforeach
</div>

<div class="rounded-xl bg-white shadow-sm">
    <div class="flex items-center justify-between border-b px-6 py-4">
        <h3 class="font-semibold">Status Kendaraan &amp; Pemegang Kunci Terkini</h3>
        <a href="{{ route('pga.persetujuan') }}" class="text-sm text-brand-dark hover:underline">Kelola persetujuan</a>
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
                @foreach ($pantauan as $row)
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
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection