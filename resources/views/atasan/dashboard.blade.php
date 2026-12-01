@extends('layouts.app')

@section('title', 'Dashboard Atasan')

@section('content')
@php
    // Data contoh. Ganti dengan data dari database.
    $stats = [
        ['label' => 'Menunggu Persetujuan Saya', 'value' => 3,  'icon' => 'bi-hourglass-split'],
        ['label' => 'Disetujui Bulan Ini',       'value' => 14, 'icon' => 'bi-check-circle'],
        ['label' => 'Ditolak Bulan Ini',         'value' => 1,  'icon' => 'bi-x-circle'],
    ];

    $permohonan = [
        ['kode' => 'PJ-0012', 'pemohon' => 'Budi Santoso', 'jenis' => 'Kendaraan + Driver', 'tanggal' => '25 Nov 2026', 'keperluan' => 'Kunjungan ke kebun'],
        ['kode' => 'PJ-0013', 'pemohon' => 'Rina Marlina', 'jenis' => 'Kendaraan saja',     'tanggal' => '26 Nov 2026', 'keperluan' => 'Rapat di kantor pusat'],
        ['kode' => 'PJ-0014', 'pemohon' => 'Andi Wijaya',  'jenis' => 'Driver saja',        'tanggal' => '27 Nov 2026', 'keperluan' => 'Penjemputan tamu'],
    ];
@endphp

<div class="mb-6">
    <h2 class="text-lg font-bold">Halo, {{ auth()->user()->name }}</h2>
    <p class="text-sm text-gray-500">Tinjau dan setujui permohonan anggota tim Anda (tahap 1).</p>
</div>

<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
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
        <h3 class="font-semibold">Menunggu Persetujuan Anda</h3>
        <a href="{{ route('atasan.persetujuan') }}" class="text-sm text-brand-dark hover:underline">Lihat semua</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3">Kode</th>
                    <th class="px-6 py-3">Pemohon</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Keperluan</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($permohonan as $p)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $p['kode'] }}</td>
                        <td class="px-6 py-3">{{ $p['pemohon'] }}</td>
                        <td class="px-6 py-3">{{ $p['jenis'] }}</td>
                        <td class="px-6 py-3">{{ $p['tanggal'] }}</td>
                        <td class="px-6 py-3">{{ $p['keperluan'] }}</td>
                        <td class="px-6 py-3">
                            <div class="flex gap-2">
                                <button type="button" class="rounded-lg bg-brand px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-dark">
                                    <i class="bi bi-pen"></i> Setujui &amp; TTD
                                </button>
                                <button type="button" class="rounded-lg border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                    Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection