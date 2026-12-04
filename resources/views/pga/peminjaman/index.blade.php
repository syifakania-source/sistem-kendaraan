@extends('layouts.app')

@section('title', 'Peminjaman & Persetujuan')

@section('content')
@php
    $badge = [
        'menunggu'  => 'st-wait',
        'disetujui' => 'st-ok',
        'ditolak'   => 'st-no',
    ];
    $label = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua'];
    $jenisLabel = ['kendaraan' => 'Kendaraan', 'driver' => 'Driver', 'keduanya' => 'Kendaraan + Driver'];
    $total = ($hitung['menunggu'] ?? 0) + ($hitung['disetujui'] ?? 0) + ($hitung['ditolak'] ?? 0);
    $stats = [
        ['Menunggu persetujuan', $hitung['menunggu'] ?? 0,  'i-wait', 'M12 7v5l3 2|circle'],
        ['Disetujui',            $hitung['disetujui'] ?? 0, 'i-ok',   'M8 12.5l2.7 2.7L16 9.5|circle'],
        ['Ditolak',              $hitung['ditolak'] ?? 0,   'i-no',   'M9 9l6 6M15 9l-6 6|circle'],
        ['Total pengajuan',      $total,                    'i-all',  'M3 3v18h18M7 15l4-4 3 3 5-6'],
    ];
@endphp

<style>
    .sp-up{animation:spUp .55s both}
    @keyframes spUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
    @keyframes spFloat{50%{transform:translateY(-8px)}}
    .sp-stat{transition:.25s}
    .sp-stat:hover{transform:translateY(-4px);box-shadow:0 18px 36px -14px rgba(232,131,58,.35)}
    .sp-ic{width:48px;height:48px;border-radius:15px;display:grid;place-items:center;flex:none}
    .sp-ic svg,.sp-btn svg{fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    .sp-ic svg{width:22px;height:22px}
    .i-wait{background:#FEF3C7;color:#B45309}.i-ok{background:#DCFCE7;color:#16A34A}
    .i-no{background:#FEE2E2;color:#DC2626}.i-all{background:#E0ECFF;color:#2563EB}
    .sp-tabs{display:inline-flex;flex-wrap:wrap;gap:6px;background:#fff;padding:5px;border-radius:16px;box-shadow:0 1px 2px rgba(30,41,59,.06)}
    .sp-tab{display:inline-flex;gap:8px;align-items:center;padding:9px 16px;border-radius:12px;font-weight:600;font-size:14px;color:#8A94A6;transition:.2s}
    .sp-tab:hover{color:#E8833A}
    .sp-tab.on{background:linear-gradient(135deg,#F2A65A,#E8833A);color:#fff;box-shadow:0 8px 18px -6px rgba(232,131,58,.6)}
    .sp-search{display:flex;align-items:center;gap:8px;background:#fff;border-radius:14px;padding:0 14px;color:#8A94A6;border:1px solid transparent;box-shadow:0 1px 2px rgba(30,41,59,.06);transition:.2s}
    .sp-search:focus-within{border-color:#F2A65A;box-shadow:0 0 0 4px rgba(242,166,90,.18)}
    .sp-search input{border:0;outline:0;padding:11px 0;width:250px;background:none;font-size:14px;color:#1E293B}
    .sp-card{border-radius:22px;background:#fff;overflow:hidden;box-shadow:0 1px 2px rgba(30,41,59,.04),0 14px 40px -18px rgba(30,41,59,.18)}
    .sp-card thead th{background:#FBF9F7;color:#8A94A6;font-size:11px;letter-spacing:1.1px;font-weight:700;padding:16px 20px;border-bottom:1px solid #EEE9E3}
    .sp-card tbody td{padding:16px 20px;vertical-align:middle}
    .sp-card tbody tr{transition:.2s}.sp-card tbody tr:hover{background:#FFFAF4}
    .sp-kode{font:700 12px ui-monospace,monospace;color:#E8833A;background:#FFF3E3;padding:4px 10px;border-radius:8px;white-space:nowrap}
    .sp-av{width:36px;height:36px;border-radius:12px;display:grid;place-items:center;flex:none;font-size:13px;font-weight:800;color:#fff;background:linear-gradient(135deg,#FFC98B,#E8833A)}
    .sp-chip{display:inline-block;font-size:12px;font-weight:600;padding:4px 10px;border-radius:99px;background:#EEF2FF;color:#4F46E5}
    .sp-st{display:inline-flex;gap:6px;align-items:center;font-size:12px;font-weight:700;padding:5px 12px;border-radius:99px}
    .sp-st::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
    .st-wait{background:#FEF3C7;color:#B45309}.st-ok{background:#DCFCE7;color:#16A34A}.st-no{background:#FEE2E2;color:#DC2626}
    .sp-btn{display:inline-flex;gap:6px;align-items:center;font-size:12.5px;font-weight:600;padding:8px 12px;border-radius:10px;border:0;cursor:pointer;transition:.2s}
    .sp-btn svg{width:15px;height:15px}
    .sp-btn.d{background:#F3F4F6;color:#475569}.sp-btn.d:hover{background:#E2E8F0}
    .sp-btn.y{background:linear-gradient(135deg,#22C55E,#16A34A);color:#fff;box-shadow:0 8px 16px -8px rgba(22,163,74,.7)}
    .sp-btn.y:hover{transform:translateY(-1px);filter:brightness(1.05)}
    .sp-empty{text-align:center;padding:56px 20px}
    .sp-empty .art{width:96px;height:96px;margin:0 auto 18px;border-radius:30px;background:linear-gradient(135deg,#FFF1DC,#FFD9A8);display:grid;place-items:center;color:#E8833A;animation:spFloat 3s ease-in-out infinite}
    .sp-empty .art svg{width:44px;height:44px;fill:none;stroke:currentColor;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
</style>

{{-- Kartu statistik --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $i => [$judul, $angka, $kelas, $path])
        <div class="sp-stat sp-up flex items-center gap-4 rounded-[20px] bg-white p-5 shadow-sm" style="animation-delay: {{ $i * 0.07 }}s">
            <div class="sp-ic {{ $kelas }}">
                <svg viewBox="0 0 24 24">
                    @if (str_contains($path, '|circle'))
                        <circle cx="12" cy="12" r="9"/><path d="{{ str_replace('|circle', '', $path) }}"/>
                    @else
                        <path d="{{ $path }}"/>
                    @endif
                </svg>
            </div>
            <div>
                <div class="text-[26px] font-extrabold leading-none tracking-tight" data-count="{{ $angka }}">{{ $angka }}</div>
                <div class="mt-1 text-[12.5px] font-medium text-gray-400">{{ $judul }}</div>
            </div>
        </div>
    @endforeach
</div>

{{-- Tab filter + pencarian --}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <div class="sp-tabs">
        @foreach (['menunggu', 'disetujui', 'ditolak', 'semua'] as $s)
            <a href="{{ route('pga.peminjaman.index', ['status' => $s]) }}" class="sp-tab {{ $status === $s ? 'on' : '' }}">
                {{ $label[$s] }}@if ($s !== 'semua') <span class="rounded-full px-2 text-[11px] {{ $status === $s ? 'bg-white/30' : 'bg-gray-100' }}">{{ $hitung[$s] ?? 0 }}</span>@endif
            </a>
        @endforeach
    </div>

    <label class="sp-search">
        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <input id="spCari" type="text" placeholder="Cari kode, pemohon, tujuan...">
    </label>
</div>

<div class="sp-card sp-up" style="animation-delay:.2s">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[960px] text-left text-sm">
            <thead class="text-xs uppercase">
                <tr>
                    <th>Kode</th>
                    <th>Pemohon</th>
                    <th>Jenis</th>
                    <th>Kendaraan / Driver</th>
                    <th>Jadwal</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="spBody" class="divide-y divide-[#EEE9E3]">
                @forelse ($peminjamans as $p)
                    <tr>
                        <td><span class="sp-kode">{{ $p->kode }}</span></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="sp-av">{{ strtoupper(collect(explode(' ', trim($p->nama)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) }}</div>
                                <div>
                                    <div class="font-semibold">{{ $p->nama }}</div>
                                    <span class="block text-xs text-gray-400">{{ $p->nip }} · {{ $p->unit_kerja }}</span>
                                </div>
                            </div>
                        </td>
                        <td><span class="sp-chip">{{ $jenisLabel[$p->jenis] ?? $p->jenis }}</span></td>
                        <td>
                            <div class="font-semibold">{{ $p->kendaraan ?? '-' }}</div>
                            <span class="block text-xs text-gray-400">Driver: {{ $p->driver ?? '-' }}</span>
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="font-semibold">{{ $p->waktu_berangkat->format('d M Y H:i') }}</div>
                            <span class="block text-xs text-gray-400">s/d {{ $p->waktu_kembali->format('d M Y H:i') }}</span>
                        </td>
                        <td>{{ $p->lokasi }}</td>
                        <td>
                            <span class="sp-st {{ $badge[$p->status] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('pga.peminjaman.show', $p) }}" class="sp-btn d">
                                    <svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>Detail
                                </a>

                                @if ($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('pga.peminjaman.setujui', $p) }}">
                                        @csrf
                                        <button class="sp-btn y">
                                            <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>ACC
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="sp-empty">
                                <div class="art"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
                                <h3 class="text-[17px] font-extrabold">Semua beres! 🎉</h3>
                                <p class="mt-1 text-gray-400">Tidak ada pengajuan pada kategori ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($peminjamans->hasPages())
        <div class="border-t px-6 py-4">{{ $peminjamans->links() }}</div>
    @endif
</div>

<script>
    // Pencarian cepat pada baris yang tampil di halaman ini
    (function () {
        const cari = document.getElementById('spCari');
        const rows = [...document.querySelectorAll('#spBody tr')].filter(r => r.children.length > 1);
        cari.addEventListener('input', () => {
            const t = cari.value.toLowerCase();
            rows.forEach(r => r.style.display = r.textContent.toLowerCase().includes(t) ? '' : 'none');
        });
    })();

    // Animasi angka statistik naik dari 0
    document.querySelectorAll('[data-count]').forEach(el => {
        const to = +el.dataset.count; let i = 0;
        if (!to) return;
        el.textContent = 0;
        const t = setInterval(() => { el.textContent = ++i; if (i >= to) clearInterval(t); }, Math.min(80, 600 / to));
    });
</script>
@endsection