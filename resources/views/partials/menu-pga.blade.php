<x-nav-link :href="route('pga.dashboard')" icon="bi-grid" :active="request()->routeIs('pga.dashboard')">Dashboard</x-nav-link>
<x-nav-link :href="route('pga.peminjaman.index')" icon="bi-check2-square" :active="request()->routeIs('pga.peminjaman.*')">
    Peminjaman &amp; Persetujuan
    @if (($antreanMenunggu ?? 0) > 0)
        <span class="ml-auto rounded-full bg-white px-2 py-0.5 text-xs font-bold text-brand-dark">{{ $antreanMenunggu }}</span>
    @endif
</x-nav-link>
<x-nav-link :href="route('pga.kendaraan')" icon="bi-car-front" :active="request()->routeIs('pga.kendaraan*')">Kendaraan</x-nav-link>
<x-nav-link :href="route('pga.pengembalian')" icon="bi-arrow-return-left" :active="request()->routeIs('pga.pengembalian*')">Pengembalian</x-nav-link>
<x-nav-link :href="route('pga.laporan')" icon="bi-file-earmark-bar-graph" :active="request()->routeIs('pga.laporan')">Laporan</x-nav-link>

<p class="px-3 pb-1 pt-5 text-[11px] font-semibold uppercase tracking-wider text-white/70">Administrasi</p>
<x-nav-link :href="route('pga.pengguna')" icon="bi-people" :active="request()->routeIs('pga.pengguna*')">Pengguna &amp; Peran</x-nav-link>