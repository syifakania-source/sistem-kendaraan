<x-nav-link :href="route('atasan.dashboard')" icon="bi-grid" :active="request()->routeIs('atasan.dashboard')">Dashboard</x-nav-link>
<x-nav-link :href="route('atasan.persetujuan')" icon="bi-check2-square" :active="request()->routeIs('atasan.persetujuan')">Persetujuan</x-nav-link>
<x-nav-link :href="route('atasan.riwayat')" icon="bi-clock-history" :active="request()->routeIs('atasan.riwayat')">Riwayat</x-nav-link>
<x-nav-link :href="route('atasan.ttd')" icon="bi-pen" :active="request()->routeIs('atasan.ttd')">Tanda Tangan Digital</x-nav-link>