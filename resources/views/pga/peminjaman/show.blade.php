@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $peminjaman->kode)

@section('content')
@php
    $badge = [
        'menunggu'  => 'bg-amber-100 text-amber-700',
        'disetujui' => 'bg-green-100 text-green-700',
        'ditolak'   => 'bg-red-100 text-red-700',
    ];
    $jenisLabel = ['kendaraan' => 'Kendaraan saja', 'driver' => 'Driver saja', 'keduanya' => 'Kendaraan dan driver'];
    $baris = [
        'Pemohon'          => $peminjaman->nama,
        'NIP'              => $peminjaman->nip,
        'Unit kerja'       => $peminjaman->unit_kerja,
        'Telepon'          => $peminjaman->telepon,
        'Email'            => $peminjaman->email,
        'Jenis'            => $jenisLabel[$peminjaman->jenis] ?? $peminjaman->jenis,
        'Kendaraan'        => $peminjaman->kendaraan ?? '-',
        'Driver'           => $peminjaman->driver ?? '-',
        'Berangkat'        => $peminjaman->waktu_berangkat->format('d M Y H:i'),
        'Kembali'          => $peminjaman->waktu_kembali->format('d M Y H:i'),
        'Lokasi tujuan'    => $peminjaman->lokasi,
        'Keperluan'        => $peminjaman->keperluan,
        'Diajukan pada'    => $peminjaman->created_at->format('d M Y H:i'),
    ];
@endphp

<a href="{{ route('pga.peminjaman.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm text-brand-dark hover:underline">
    <i class="bi bi-arrow-left"></i> Kembali ke daftar
</a>

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
@endif

<div class="grid gap-6 lg:grid-cols-3">
    <div class="rounded-xl bg-white p-6 shadow-sm lg:col-span-2">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold">{{ $peminjaman->kode }}</h2>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$peminjaman->status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ ucfirst($peminjaman->status) }}
            </span>
        </div>

        <dl class="grid grid-cols-3 gap-y-3 text-sm">
            @foreach ($baris as $k => $v)
                <dt class="text-gray-500">{{ $k }}</dt>
                <dd class="col-span-2">{{ $v }}</dd>
            @endforeach

            @if ($peminjaman->status !== 'menunggu')
                <dt class="text-gray-500">Diproses oleh</dt>
                <dd class="col-span-2">
                    {{ $peminjaman->pemroses->name ?? '-' }}
                    @if ($peminjaman->diproses_at) · {{ $peminjaman->diproses_at->format('d M Y H:i') }} @endif
                </dd>
                <dt class="text-gray-500">Catatan PGA</dt>
                <dd class="col-span-2">{{ $peminjaman->catatan_pga ?? '-' }}</dd>
            @endif
        </dl>
    </div>

    @if ($peminjaman->status === 'menunggu')
        <div class="space-y-4">
            <form method="POST" action="{{ route('pga.peminjaman.setujui', $peminjaman) }}"
                  class="space-y-3 rounded-xl bg-white p-5 shadow-sm">
                @csrf
                <h3 class="font-semibold">Setujui</h3>
                <textarea name="catatan_pga" rows="3" placeholder="Catatan (opsional)"
                          class="w-full rounded-lg border p-2 text-sm"></textarea>
                <button class="w-full rounded-lg bg-green-600 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                    <i class="bi bi-check-lg"></i> Setujui
                </button>
            </form>

            <form method="POST" action="{{ route('pga.peminjaman.tolak', $peminjaman) }}"
                  class="space-y-3 rounded-xl bg-white p-5 shadow-sm">
                @csrf
                <h3 class="font-semibold">Tolak</h3>
                <textarea name="catatan_pga" rows="3" required placeholder="Alasan penolakan (wajib)"
                          class="w-full rounded-lg border p-2 text-sm"></textarea>
                <button class="w-full rounded-lg bg-red-600 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    <i class="bi bi-x-lg"></i> Tolak
                </button>
            </form>
        </div>
    @endif
</div>
@endsection