@extends('layouts.app')

@section('title', 'Peminjaman & Persetujuan')

@section('content')
@php
    $badge = [
        'menunggu'  => 'bg-amber-100 text-amber-700',
        'disetujui' => 'bg-green-100 text-green-700',
        'ditolak'   => 'bg-red-100 text-red-700',
    ];
    $label = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua'];
    $jenisLabel = ['kendaraan' => 'Kendaraan', 'driver' => 'Driver', 'keduanya' => 'Kendaraan + Driver'];
@endphp

<div class="mb-6 flex flex-wrap gap-2 text-sm">
    @foreach (['menunggu', 'disetujui', 'ditolak', 'semua'] as $s)
        <a href="{{ route('pga.peminjaman.index', ['status' => $s]) }}"
           class="rounded-full px-4 py-1.5 font-medium {{ $status === $s ? 'bg-brand text-white' : 'bg-white text-gray-600 shadow-sm hover:bg-gray-50' }}">
            {{ $label[$s] }}@if ($s !== 'semua') ({{ $hitung[$s] ?? 0 }})@endif
        </a>
    @endforeach
</div>

<div class="rounded-xl bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3">Kode</th>
                    <th class="px-6 py-3">Pemohon</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Kendaraan / Driver</th>
                    <th class="px-6 py-3">Jadwal</th>
                    <th class="px-6 py-3">Tujuan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($peminjamans as $p)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $p->kode }}</td>
                        <td class="px-6 py-3">
                            {{ $p->nama }}
                            <span class="block text-xs text-gray-400">{{ $p->nip }} · {{ $p->unit_kerja }}</span>
                        </td>
                        <td class="px-6 py-3">{{ $jenisLabel[$p->jenis] ?? $p->jenis }}</td>
                        <td class="px-6 py-3">
                            {{ $p->kendaraan ?? '-' }}
                            <span class="block text-xs text-gray-400">Driver: {{ $p->driver ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap">
                            {{ $p->waktu_berangkat->format('d M Y H:i') }}
                            <span class="block text-xs text-gray-400">s/d {{ $p->waktu_kembali->format('d M Y H:i') }}</span>
                        </td>
                        <td class="px-6 py-3">{{ $p->lokasi }}</td>
                        <td class="px-6 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$p->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('pga.peminjaman.show', $p) }}"
                                   class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-gray-50">Detail</a>

                                @if ($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('pga.peminjaman.setujui', $p) }}">
                                        @csrf
                                        <button class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">
                                            ACC
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-gray-400">Tidak ada pengajuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($peminjamans->hasPages())
        <div class="border-t px-6 py-4">{{ $peminjamans->links() }}</div>
    @endif
</div>
@endsection